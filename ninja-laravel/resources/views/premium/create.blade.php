<x-layout>
    <form action="{{ route('premium.store') }}" method="POST">
        @csrf
        <h2>Create a New Ninja</h2>

        {{-- ninja name --}}
        <label for="name">Ninja Name:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        {{-- Ninja Strength --}}
        <label for="skill">Ninja Skill (0-100):</label>
        <input type="number" id="skill" name="skill" value="{{ old('skill') }}" required>

        {{-- Ninja Bio --}}
        <label for="bio">Biography:</label>
        <textarea name="bio" id="bio" rows="5">{{ old('bio') }}</textarea>

        {{-- select a Doja --}}
        <label for="dojo_id">Dojo:</label>
        <select name="dojo_id" id="dojo_id" required>
            <option value="" disabled selected>Select a Dojo</option>
            @foreach($dojos as $dojo)
                <option value="{{ $dojo->id }}" {{ old('dojo_id') == $dojo->id ? 'selected' : '' }}>
                    {{ $dojo->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn mt-4">Create Ninja</button>

        {{-- Validation Errors --}}

        @if($errors->any())
            <ul class="px-4 py-2 bg-red-100">
                @foreach($errors->all() as $error)
                    <li class="my-2 text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
</x-layout>