@csrf

<div>

    <div>
        <label>Name</label>
        <input type="text" name="name" 
               value="{{ old('name', $service->name ?? '') }}">
        @error('name') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Description</label>
        <textarea name="description">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" 
               value="{{ old('price', $service->price ?? '') }}">
        @error('price') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <button type="submit">💾 Save</button>
        <a href="{{ route('services.index') }}">← Back</a>
    </div>

</div>
