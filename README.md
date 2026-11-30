# Livora – Seu universo literário

CRUD de **Livros**, **Autores** e **Assuntos** em Laravel 13 (Sail + PostgreSQL), organizado com Clean Architecture + DDD
(o Domain é representado pelas Models). Inclui relatório "Livros por autor" gerado em background pela fila `database`,
com barra de progresso e link para o arquivo gerado.

## Como executar (WSL + Docker)

Pré-requisitos: Docker rodando e acessível no WSL.

```bash
cd livora

# 1) Instala as dependências (usa um container só para isso, não precisa de PHP/Composer no WSL)
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
    laravelsail/php84-composer:latest composer install --ignore-platform-reqs

# 2) Sobe os containers (app, postgres e o worker da fila)
./vendor/bin/sail up -d

# 3) Cria as tabelas, a view do relatório e popula com dados de exemplo
./vendor/bin/sail artisan migrate --seed
```

Acesse: <http://localhost> (porta definida em `APP_PORT` no `.env`).

Observações:
- O `.env` já acompanha o projeto com `APP_KEY` definido (o `.env.example` é o modelo, sem chave).
- O serviço `queue` do `docker-compose.yml` roda `php artisan queue:work`. Se ele subir antes do `migrate`, ele
  reinicia sozinho até a tabela `jobs` existir.
- `REPORT_STEP_DELAY_MS=400` (no `.env`) adiciona uma pausa entre as etapas da geração do relatório **apenas** para
  que a barra de progresso seja visível com poucos dados. Use `0` para gerar sem pausa.

### Testes

```bash
./vendor/bin/sail artisan test
```

Os testes usam SQLite em memória (definido no `phpunit.xml`), portanto não tocam no PostgreSQL.

### Comandos úteis

```bash
./vendor/bin/sail artisan migrate:fresh --seed   # recria o banco do zero
./vendor/bin/sail logs -f queue                   # acompanha o worker da fila
./vendor/bin/sail down                            # para os containers
```

## Funcionalidades

| Tela | Rota |
|------|------|
| Livros (listar, ver, criar, editar, excluir) | `/books` |
| Autores (listar, ver, criar, editar, excluir) | `/authors` |
| Assuntos (listar, ver, criar, editar, excluir) | `/subjects` |
| Relatório (gerar, acompanhar, abrir) | `/reports` |

## Relatório

- A geração de relatórios é realizada em segundo plano, permitindo que o usuário continue utilizando o sistema enquanto o processamento acontece.
- Os livros são organizados por autor. Quando um livro possui mais de um autor, ele aparece em cada grupo correspondente aos seus autores.

## Arquitetura

```
app/Modules/Books/
├── Domain/                      # Regras/entidades (Models Eloquent), exceções e value objects
│   ├── BookModel, AuthorModel, SubjectModel, ReportModel
│   ├── ValueObjects/Money.php
│   └── Exceptions/              # *NotFoundException, ReportFileException
├── Application/                 # Casos de uso; só depende do Domain e de interfaces
│   ├── Repositories/            # Interfaces (Book, Author, Subject, Report, BooksReportView)
│   ├── Contracts/               # ReportFileWriterInterface
│   ├── DTOs/Inputs|Outputs/
│   ├── CommandHandler/          # Create/Update/Delete + geração do relatório
│   └── QueryHandler/            # GetById, List, FormOptions
└── Infra/                       # Framework e detalhes técnicos
    ├── Controllers/             # Book, Author, Subject, Report
    ├── FormRequest/             # Validação + conversão para DTO de entrada
    ├── Repositories/            # Implementações Eloquent / consulta à view
    ├── Services/                # PublicReportFileWriter (grava em /public)
    ├── Jobs/                    # GenerateBooksReportJob
    └── Providers/               # Binding interface -> implementação
```

As views recebem apenas DTOs de saída.

## Banco de dados

- PostgreSQL
- Chaves estrangeiras das tabelas de ligação com `ON DELETE CASCADE` e índices nas colunas de FK.
- Seeders: `AuthorSeeder`, `SubjectSeeder`, `BookSeeder`.
