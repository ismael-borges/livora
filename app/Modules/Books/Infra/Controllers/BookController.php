<?php

declare(strict_types=1);

namespace App\Modules\Books\Infra\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Books\Application\CommandHandler\CreateBookCommandHandler;
use App\Modules\Books\Application\CommandHandler\DeleteBookCommandHandler;
use App\Modules\Books\Application\CommandHandler\UpdateBookCommandHandler;
use App\Modules\Books\Application\DTOs\Inputs\DeleteBookInputDTO;
use App\Modules\Books\Application\QueryHandler\GetBookByIdQueryHandler;
use App\Modules\Books\Application\QueryHandler\GetBookFormOptionsQueryHandler;
use App\Modules\Books\Application\QueryHandler\ListBooksQueryHandler;
use App\Modules\Books\Infra\FormRequest\StoreBookFormRequest;
use App\Modules\Books\Infra\FormRequest\UpdateBookFormRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    public function __construct(
        private readonly ListBooksQueryHandler $list,
        private readonly GetBookByIdQueryHandler $getById,
        private readonly GetBookFormOptionsQueryHandler $formOptions,
        private readonly CreateBookCommandHandler $create,
        private readonly UpdateBookCommandHandler $update,
        private readonly DeleteBookCommandHandler $delete,
    ) {
    }

    public function index(): View
    {
        return view('books.index', ['list' => $this->list->handle()]);
    }

    public function create(): View
    {
        return view('books.create', ['options' => $this->formOptions->handle()]);
    }

    public function store(StoreBookFormRequest $request): RedirectResponse
    {
        $this->create->handle($request->toInput());

        return redirect()->route('books.index')->with('success', 'Livro cadastrado com sucesso.');
    }

    public function show(int $book): View
    {
        return view('books.show', ['book' => $this->getById->handle($book)]);
    }

    public function edit(int $book): View
    {
        return view('books.edit', [
            'book' => $this->getById->handle($book),
            'options' => $this->formOptions->handle(),
        ]);
    }

    public function update(UpdateBookFormRequest $request, int $book): RedirectResponse
    {
        $this->update->handle($request->toUpdateInput($book));

        return redirect()->route('books.index')->with('success', 'Livro atualizado com sucesso.');
    }

    public function destroy(int $book): RedirectResponse
    {
        $this->delete->handle(new DeleteBookInputDTO($book));

        return redirect()->route('books.index')->with('success', 'Livro excluído com sucesso.');
    }
}
