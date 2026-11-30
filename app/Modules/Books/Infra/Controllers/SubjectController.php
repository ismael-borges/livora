<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Books\Application\CommandHandler\CreateSubjectCommandHandler;
use App\Modules\Books\Application\CommandHandler\DeleteSubjectCommandHandler;
use App\Modules\Books\Application\CommandHandler\UpdateSubjectCommandHandler;
use App\Modules\Books\Application\DTOs\Inputs\DeleteSubjectInputDTO;
use App\Modules\Books\Application\QueryHandler\GetSubjectByIdQueryHandler;
use App\Modules\Books\Application\QueryHandler\ListSubjectsQueryHandler;
use App\Modules\Books\Infra\FormRequest\StoreSubjectFormRequest;
use App\Modules\Books\Infra\FormRequest\UpdateSubjectFormRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SubjectController extends Controller
{
    public function __construct(
        private readonly ListSubjectsQueryHandler $list,
        private readonly GetSubjectByIdQueryHandler $getById,
        private readonly CreateSubjectCommandHandler $create,
        private readonly UpdateSubjectCommandHandler $update,
        private readonly DeleteSubjectCommandHandler $delete,
    ) {
    }

    public function index(): View
    {
        return view('subjects.index', ['list' => $this->list->handle()]);
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function store(StoreSubjectFormRequest $request): RedirectResponse
    {
        $this->create->handle($request->toInput());

        return redirect()->route('subjects.index')->with('success', 'Assunto cadastrado com sucesso.');
    }

    public function edit(int $subject): View
    {
        return view('subjects.edit', ['subject' => $this->getById->handle($subject)]);
    }

    public function update(UpdateSubjectFormRequest $request, int $subject): RedirectResponse
    {
        $this->update->handle($request->toUpdateInput($subject));

        return redirect()->route('subjects.index')->with('success', 'Assunto atualizado com sucesso.');
    }

    public function destroy(int $subject): RedirectResponse
    {
        $this->delete->handle(new DeleteSubjectInputDTO($subject));

        return redirect()->route('subjects.index')->with('success', 'Assunto excluído com sucesso.');
    }
}
