@csrf

<div class="field">
    <label for="name">Nome</label>
    <input type="text" id="name" name="name" maxlength="40"
           value="{{ old('name', $author?->name) }}" required>
    @error('name')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('authors.index') }}" class="btn">Cancelar</a>
</div>
