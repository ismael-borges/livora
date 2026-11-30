<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Modules\Books\Domain\SubjectModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_subjects(): void
    {
        SubjectModel::create(['description' => 'Assunto Listado']);

        $this->get(route('subjects.index'))->assertOk()->assertSee('Assunto Listado');
    }

    public function test_store_creates_subject(): void
    {
        $this->post(route('subjects.store'), ['description' => 'Ficção'])
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('subjects', ['description' => 'Ficção']);
    }

    public function test_store_validates_description(): void
    {
        $this->post(route('subjects.store'), ['description' => ''])->assertSessionHasErrors('description');
        $this->post(route('subjects.store'), ['description' => str_repeat('a', 21)])->assertSessionHasErrors('description');

        $this->assertDatabaseCount('subjects', 0);
    }

    public function test_update_changes_subject(): void
    {
        $subject = SubjectModel::create(['description' => 'Antigo']);

        $this->put(route('subjects.update', $subject->id), ['description' => 'Atualizado'])
            ->assertRedirect(route('subjects.index'));

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'description' => 'Atualizado']);
    }

    public function test_destroy_removes_subject(): void
    {
        $subject = SubjectModel::create(['description' => 'Excluir']);

        $this->delete(route('subjects.destroy', $subject->id))->assertRedirect(route('subjects.index'));

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }

    public function test_unknown_subject_redirects_with_error(): void
    {
        $this->get(route('subjects.edit', 9999))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHas('error');
    }
}
