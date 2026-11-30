<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Books\Domain\AuthorModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_authors(): void
    {
        AuthorModel::create(['name' => 'Autora Listada']);

        $this->get(route('authors.index'))->assertOk()->assertSee('Autora Listada');
    }

    public function test_store_creates_author(): void
    {
        $this->post(route('authors.store'), ['name' => '  Novo Autor  '])
            ->assertRedirect(route('authors.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('authors', ['name' => 'Novo Autor']);
    }

    public function test_store_validates_name(): void
    {
        $this->post(route('authors.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->post(route('authors.store'), ['name' => str_repeat('a', 41)])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('authors', 0);
    }

    public function test_update_changes_author(): void
    {
        $author = AuthorModel::create(['name' => 'Antigo']);

        $this->put(route('authors.update', $author->id), ['name' => 'Atualizado'])
            ->assertRedirect(route('authors.index'));

        $this->assertDatabaseHas('authors', ['id' => $author->id, 'name' => 'Atualizado']);
    }

    public function test_destroy_removes_author(): void
    {
        $author = AuthorModel::create(['name' => 'Excluir']);

        $this->delete(route('authors.destroy', $author->id))->assertRedirect(route('authors.index'));

        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }

    public function test_unknown_author_redirects_with_error(): void
    {
        $this->get(route('authors.edit', 9999))
            ->assertRedirect(route('authors.index'))
            ->assertSessionHas('error');
    }
}
