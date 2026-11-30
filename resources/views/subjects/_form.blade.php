@csrf

<div class="field">
    <label for="description">Descrição</label>
    <input type="text" id="description" name="description" maxlength="20"
           value="{{ old('description', $subject?->description) }}" required>
    @error('description')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('subjects.index') }}" class="btn">Cancelar</a>
</div>
