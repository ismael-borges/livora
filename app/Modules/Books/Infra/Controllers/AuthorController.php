<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Books\Application\CommandHandler\CreateAuthorCommandHandler;
use App\Modules\Books\Application\CommandHandler\DeleteAuthorCommandHandler;
use App\Modules\Books\Application\CommandHandler\UpdateAuthorCommandHandler;
use App\Modules\Books\Application\DTOs\Inputs\DeleteAuthorInputDTO;
use App\Modules\Books\Application\QueryHandler\GetAuthorByIdQueryHandler;
use App\Modules\Books\Application\QueryHandler\ListAuthorsQueryHandler;
use App\Modules\Books\Infra\FormRequest\StoreAuthorFormRequest;
use App\Modules\Books\Infra\FormRequest\UpdateAuthorFormRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AuthorController extends Controller
{
    public function __construct(
        private readonly ListAuthorsQueryHandler $list,
        private readonly GetAuthorByIdQueryHandler $getById,
        private readonly CreateAuthorCommandHandler $create,
        private readonly UpdateAuthorCommandHandler $update,
        private readonly DeleteAuthorCommandHandler $delete,
    ) {
    }

    public function index(): View
    {
        return view('authors.index', ['list' => $this->list->handle()]);
    }

    public function create(): View
    {
        return view('authors.create');
    }

    public function store(StoreAuthorFormRequest $request): RedirectResponse
    {
        $this->create->handle($request->toInput());

        return redirect()->route('authors.index')->with('success', 'Autor cadastrado com sucesso.');
    }

    public function edit(int $author): View
    {
        return view('authors.edit', ['author' => $this->getById->handle($author)]);
    }

    public function update(UpdateAuthorFormRequest $request, int $author): RedirectResponse
    {
        $this->update->handle($request->toUpdateInput($author));

        return redirect()->route('authors.index')->with('success', 'Autor atualizado com sucesso.');
    }

    public function destroy(int $author): RedirectResponse
    {
        $this->delete->handle(new DeleteAuthorInputDTO($author));

        return redirect()->route('authors.index')->with('success', 'Autor excluído com sucesso.');
    }
}
