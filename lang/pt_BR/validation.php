<?php

return [
    'array' => 'O campo :attribute deve ser uma lista.',
    'between' => [
        'numeric' => 'O campo :attribute deve estar entre :min e :max.',
        'string' => 'O campo :attribute deve ter entre :min e :max caracteres.',
    ],
    'decimal' => 'O campo :attribute deve ter no máximo :decimal casas decimais.',
    'digits' => 'O campo :attribute deve ter :digits dígitos.',
    'exists' => 'O valor selecionado para :attribute é inválido.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'max' => [
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
        'array' => 'O campo :attribute não pode ter mais de :max itens.',
    ],
    'min' => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string' => 'O campo :attribute deve ter no mínimo :min caracteres.',
        'array' => 'Selecione ao menos :min item em :attribute.',
    ],
    'numeric' => 'O campo :attribute deve ser um número válido.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',

    'attributes' => [
        'title' => 'título',
        'publisher' => 'editora',
        'edition' => 'edição',
        'publication_year' => 'ano de publicação',
        'price' => 'valor',
        'authors' => 'autores',
        'authors.*' => 'autor',
        'subjects' => 'assuntos',
        'subjects.*' => 'assunto',
        'name' => 'nome',
        'description' => 'descrição',
    ],
];
