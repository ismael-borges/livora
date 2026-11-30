@csrf

<div class="field">
    <label for="title">Título</label>
    <input type="text" id="title" name="title" maxlength="40"
           value="{{ old('title', $book?->title) }}" required>
    @error('title')<span class="field-error">{{ $message }}</span>@enderror
</div>

<div class="field">
    <label for="publisher">Editora</label>
    <input type="text" id="publisher" name="publisher" maxlength="40"
           value="{{ old('publisher', $book?->publisher) }}" required>
    @error('publisher')<span class="field-error">{{ $message }}</span>@enderror
</div>

<div class="row">
    <div class="field">
        <label for="edition">Edição</label>
        <input type="number" id="edition" name="edition" min="1"
               value="{{ old('edition', $book?->edition) }}" required>
        @error('edition')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="publication_year">Ano de publicação</label>
        <input type="text" id="publication_year" name="publication_year" maxlength="4" inputmode="numeric"
               placeholder="AAAA" value="{{ old('publication_year', $book?->publicationYear) }}" required>
        @error('publication_year')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="price">Valor (R$)</label>
        <input type="text" id="price" name="price" inputmode="decimal" placeholder="0,00"
               value="{{ old('price', $book?->priceInput) }}" required>
        <small>Use vírgula para os centavos. Ex.: 1.234,56</small>
        @error('price')<span class="field-error">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row">
    <div class="field">
        <label>Autores</label>
        <div class="checklist">
            @php
                $selectedAuthors = array_map('intval', (array) old('authors', array_keys($book?->authors ?? [])));
            @endphp
            @forelse ($options->authors as $id => $name)
                <label class="check">
                    <input type="checkbox" name="authors[]" value="{{ $id }}" @checked(in_array($id, $selectedAuthors, true))>
                    {{ $name }}
                </label>
            @empty
                <em>Nenhum autor cadastrado. <a href="{{ route('authors.create') }}">Cadastrar autor</a></em>
            @endforelse
        </div>
        @error('authors')<span class="field-error">{{ $message }}</span>@enderror
        @error('authors.*')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label>Assuntos</label>
        <div class="checklist">
            @php
                $selectedSubjects = array_map('intval', (array) old('subjects', array_keys($book?->subjects ?? [])));
            @endphp
            @forelse ($options->subjects as $id => $description)
                <label class="check">
                    <input type="checkbox" name="subjects[]" value="{{ $id }}" @checked(in_array($id, $selectedSubjects, true))>
                    {{ $description }}
                </label>
            @empty
                <em>Nenhum assunto cadastrado. <a href="{{ route('subjects.create') }}">Cadastrar assunto</a></em>
            @endforelse
        </div>
        @error('subjects')<span class="field-error">{{ $message }}</span>@enderror
        @error('subjects.*')<span class="field-error">{{ $message }}</span>@enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('books.index') }}" class="btn">Cancelar</a>
</div>
