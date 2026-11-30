<?php

use App\Modules\Books\Domain\Exceptions\AuthorNotFoundException;
use App\Modules\Books\Domain\Exceptions\BookNotFoundException;
use App\Modules\Books\Domain\Exceptions\ReportNotFoundException;
use App\Modules\Books\Domain\Exceptions\SubjectNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Registros inexistentes: volta para a listagem com uma mensagem amigável.
        $exceptions->render(fn (BookNotFoundException $e) => redirect()->route('books.index')->with('error', $e->getMessage()));
        $exceptions->render(fn (AuthorNotFoundException $e) => redirect()->route('authors.index')->with('error', $e->getMessage()));
        $exceptions->render(fn (SubjectNotFoundException $e) => redirect()->route('subjects.index')->with('error', $e->getMessage()));

        $exceptions->render(function (ReportNotFoundException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 404);
            }

            return redirect()->route('reports.index')->with('error', $e->getMessage());
        });

        // Erros de banco (conexão, constraint, etc.) em operações de escrita.
        // O handler padrao continua registrando o erro no log.
        $exceptions->render(function (QueryException $e, Request $request) {
            if ($request->isMethod('GET') || $request->expectsJson()) {
                return null;
            }

            return back()
                ->withInput()
                ->with('error', 'Não foi possível concluir a operação no banco de dados. Tente novamente.');
        });
    })->create();
