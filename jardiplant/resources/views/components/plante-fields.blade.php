@props(['types', 'plante' => null])

<div>
    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" value="{{ old('nom', $plante?->nom) }}" class="field" required maxlength="255">
    @error('nom')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="type_id">Type</label>
    <select name="type_id" id="type_id" class="field" required>
        <option value="">Choisir un type</option>
        @foreach ($types as $type)
            <option value="{{ $type->id }}" @if ($type->id == old('type_id', $plante?->type_id)) selected @endif>{{ $type->nom }}</option>
        @endforeach
    </select>
    @error('type_id')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description">Description</label>
    <textarea name="description" id="description" rows="4" class="field" required>{{ old('description', $plante?->description) }}</textarea>
    @error('description')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="exposition">Exposition</label>
    <input type="text" name="exposition" id="exposition" value="{{ old('exposition', $plante?->exposition) }}" class="field" required maxlength="255" placeholder="Soleil, mi-ombre, ombre…">
    @error('exposition')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="frequence_arrosage">Fréquence d’arrosage</label>
    <input type="text" name="frequence_arrosage" id="frequence_arrosage" value="{{ old('frequence_arrosage', $plante?->frequence_arrosage) }}" class="field" required maxlength="255" placeholder="Une fois par semaine…">
    @error('frequence_arrosage')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
