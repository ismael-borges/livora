-- Script SQL equivalente às migrations (PostgreSQL).
-- No projeto o schema é criado por `php artisan migrate`; este arquivo serve para demonstrar o modelo.

CREATE TABLE books (
    id               SERIAL PRIMARY KEY,
    title            VARCHAR(40)   NOT NULL,
    publisher        VARCHAR(40)   NOT NULL,
    edition          INTEGER       NOT NULL,
    publication_year VARCHAR(4)    NOT NULL,
    price            NUMERIC(10,2) NOT NULL DEFAULT 0 -- campo adicional (R$)
);
CREATE INDEX books_title_index ON books (title);

CREATE TABLE authors (
    id   SERIAL PRIMARY KEY,
    name VARCHAR(40) NOT NULL
);
CREATE INDEX authors_name_index ON authors (name);

CREATE TABLE subjects (
    id          SERIAL PRIMARY KEY,
    description VARCHAR(20) NOT NULL
);
CREATE INDEX subjects_description_index ON subjects (description);

CREATE TABLE book_author (
    book_id   INTEGER NOT NULL REFERENCES books (id)   ON DELETE CASCADE,
    author_id INTEGER NOT NULL REFERENCES authors (id) ON DELETE CASCADE,
    PRIMARY KEY (book_id, author_id)
);
CREATE INDEX book_author_author_id_index ON book_author (author_id);

CREATE TABLE book_subject (
    book_id    INTEGER NOT NULL REFERENCES books (id)    ON DELETE CASCADE,
    subject_id INTEGER NOT NULL REFERENCES subjects (id) ON DELETE CASCADE,
    PRIMARY KEY (book_id, subject_id)
);
CREATE INDEX book_subject_subject_id_index ON book_subject (subject_id);

-- View utilizada pelo relatório "Livros por autor".
CREATE OR REPLACE VIEW vw_books_by_author_report AS
SELECT
    a.id               AS author_id,
    a.name             AS author_name,
    b.id               AS book_id,
    b.title            AS book_title,
    b.publisher        AS publisher,
    b.edition          AS edition,
    b.publication_year AS publication_year,
    b.price            AS price,
    s.description      AS subject
FROM authors a
INNER JOIN book_author ba ON ba.author_id = a.id
INNER JOIN books b        ON b.id = ba.book_id
LEFT JOIN book_subject bs ON bs.book_id = b.id
LEFT JOIN subjects s      ON s.id = bs.subject_id;
