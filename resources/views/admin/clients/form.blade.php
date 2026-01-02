@csrf

<div>

    <div>
        <label>Name</label>
        <input type="text" name="name" 
               value="{{ old('name', $client->name ?? '') }}">
        @error('name') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" 
               value="{{ old('email', $client->email ?? '') }}">
        @error('email') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Contact</label>
        <input type="text" name="contact" 
               value="{{ old('contact', $client->contact ?? '') }}">
        @error('contact') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Registration Date</label>
        <input type="date" name="registration_date" 
               value="{{ old('registration_date', isset($client->registration_date) ? $client->registration_date->format('Y-m-d') : '') }}">
        @error('registration_date') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <button type="submit">💾 Save</button>
        <a href="{{ route('clients.index') }}">← Back</a>
    </div>

</div>
