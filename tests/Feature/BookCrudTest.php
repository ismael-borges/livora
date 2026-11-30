<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Books\Domain\AuthorModel;
use App\Modules\Books\Domain\BookModel;
use App\Modules\Books\Domain\SubjectModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCrudTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        $author = AuthorModel::firstOrCreate(['name' => 'Autor Teste']);
        $subject = SubjectModel::firstOrCreate(['description' => 'Assunto Teste']);

        return array_merge([
            'title' => 'Livro de Teste',
            'publisher' => 'Editora Teste',
            'edition' => 2,
            'publication_year' => '2024',
            'price' => '1.234,56',
            'authors' => [$author->id],
            'subjects' => [$subject->id],
        ], $override);
    }

    private function createBook(string $title = 'Livro Existente'): BookModel
    {
        $book = BookModel::create([
            'title' => $title,
            'publisher' => 'Editora',
            'edition' => 1,
            'publication_year' => '2020',
            'price' => 50,
        ]);
        $book->authors()->sync([AuthorModel::create(['name' => 'Autor '.$title])->id]);

        return $book;
    }

    public function test_index_lists_books_with_formatted_value(): void
    {
        $this->createBook('Livro Listado');

        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee('Livro Listado')
            ->assertSee('R$ 50,00');
    }

    public function test_store_creates_book_with_authors_subjects_and_brazilian_value(): void
    {
        $data = $this->payload();

        $this->post(route('books.store'), $data)
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $book = BookModel::firstOrFail();
        $this->assertSame('Livro de Teste', $book->title);
        $this->assertSame('1234.56', $book->price);
        $this->assertDatabaseHas('book_author', ['book_id' => $book->id, 'author_id' => $data['authors'][0]]);
        $this->assertDatabaseHas('book_subject', ['book_id' => $book->id, 'subject_id' => $data['subjects'][0]]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->post(route('books.store'), [])
            ->assertSessionHasErrors(['title', 'publisher', 'edition', 'publication_year', 'price', 'authors']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_store_validates_field_limits_and_formats(): void
    {
        $this->post(route('books.store'), $this->payload([
            'title' => str_repeat('a', 41),
            'publication_year' => '20x4',
            'price' => '10,999',
        ]))->assertSessionHasErrors(['title', 'publication_year', 'price']);
    }

    public function test_store_rejects_unknown_author(): void
    {
        $this->post(route('books.store'), $this->payload(['authors' => [9999]]))
            ->assertSessionHasErrors('authors.0');
    }

    public function test_failed_validation_keeps_old_input(): void
    {
        $this->from(route('books.create'))
            ->post(route('books.store'), $this->payload(['title' => '', 'publisher' => 'Editora Mantida']))
            ->assertRedirect(route('books.create'));

        $this->get(route('books.create'))->assertSee('value="Editora Mantida"', false);
    }

    public function test_show_displays_book(): void
    {
        $book = $this->createBook('Livro Detalhe');

        $this->get(route('books.show', $book->id))
            ->assertOk()
            ->assertSee('Livro Detalhe');
    }

    public function test_edit_form_is_filled_with_current_values(): void
    {
        $book = $this->createBook('Livro Edicao');

        $this->get(route('books.edit', $book->id))
            ->assertOk()
            ->assertSee('value="Livro Edicao"', false)
            ->assertSee('value="50,00"', false);
    }

    public function test_update_changes_book_and_replaces_relations(): void
    {
        $book = $this->createBook();
        $newAuthor = AuthorModel::create(['name' => 'Novo Autor']);

        $this->put(route('books.update', $book->id), $this->payload([
            'title' => 'Titulo Alterado',
            'price' => '99,90',
            'authors' => [$newAuthor->id],
            'subjects' => [],
        ]))->assertRedirect(route('books.index'));

        $book->refresh();
        $this->assertSame('Titulo Alterado', $book->title);
        $this->assertSame('99.90', $book->price);
        $this->assertSame([$newAuthor->id], $book->authors()->pluck('id')->all());
        $this->assertCount(0, $book->subjects);
    }

    public function test_destroy_removes_book_and_its_links(): void
    {
        $book = $this->createBook();

        $this->delete(route('books.destroy', $book->id))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertDatabaseMissing('book_author', ['book_id' => $book->id]);
    }

    public function test_unknown_book_redirects_to_index_with_error(): void
    {
        $this->get(route('books.show', 9999))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('error');

        $this->delete(route('books.destroy', 9999))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('error');
    }

    public function test_non_numeric_id_is_not_found(): void
    {
        $this->get('/books/abc')->assertNotFound();
    }
}
