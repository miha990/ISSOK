@php
    $selectedDifficulty = old('difficulty', isset($trail) ? $trail->difficulty->value : null);
    $selectedMountain = old('mountain_id', $trail->mountain_id ?? null);
@endphp

<div>
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $trail->name ?? '') }}">
    @error('name')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" cols="40">{{ old('description', $trail->description ?? '') }}</textarea>
    @error('description')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty">
        <option value="">-- Select difficulty --</option>
        @foreach (\App\Enums\TrailDifficultyEnum::cases() as $difficulty)
            <option value="{{ $difficulty->value }}" @selected($selectedDifficulty === $difficulty->value)>
                {{ ucfirst($difficulty->value) }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="mountain_id">Mountain</label>
    <select id="mountain_id" name="mountain_id">
        <option value="">-- Select mountain --</option>
        @foreach ($mountains as $mountain)
            <option value="{{ $mountain->id }}" @selected((string) $selectedMountain === (string) $mountain->id)>
                {{ $mountain->name }}
            </option>
        @endforeach
    </select>
    @error('mountain_id')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="recommended_equipment">Recommended Equipment</label>
    <textarea id="recommended_equipment" name="recommended_equipment" rows="3" cols="40">{{ old('recommended_equipment', $trail->recommended_equipment ?? '') }}</textarea>
    @error('recommended_equipment')
    <div style="color: red;">{{ $message }}</div>
    @enderror
</div>
