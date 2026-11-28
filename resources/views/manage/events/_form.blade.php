<div class="form-row">
    <label for="title">Titre de l'événement</label>
    <input id="title" type="text" name="title" value="{{ old('title', $event->title) }}" required maxlength="200">
    @error('title')<p class="form-error">{{ $message }}</p>@enderror
</div>
<div class="grid grid-2" style="gap: 1rem;">
    <div class="form-row">
        <label for="starts_at">Début</label>
        <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required>
        @error('starts_at')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-row">
        <label for="ends_at">Fin (facultatif)</label>
        <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}">
        @error('ends_at')<p class="form-error">{{ $message }}</p>@enderror
    </div>
</div>
<div class="form-row">
    <label for="location">Lieu</label>
    <input id="location" type="text" name="location" value="{{ old('location', $event->location) }}" required maxlength="150" placeholder="ex. Amphi A, ENSAJ">
    @error('location')<p class="form-error">{{ $message }}</p>@enderror
</div>
<div class="form-row">
    <label for="description">Description</label>
    <textarea id="description" name="description" required maxlength="5000">{{ old('description', $event->description) }}</textarea>
    @error('description')<p class="form-error">{{ $message }}</p>@enderror
</div>
