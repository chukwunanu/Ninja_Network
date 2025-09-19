<form action="" method="">
    @csrf
    <h2>Create a New Ninja</h2>

    {{-- ninja name --}}
    <label for="name">Ninja Name:</label>
    <input 
        type="text" 
        id="name" 
        name="name" 
        required
    >

    {{-- Ninja Strength --}}
    <label for="">Ninja Skill (0-100):</label>
    <input 
        type="number" 
        id="skill" 
        nama="skill" 
        required
    >

    {{-- Ninja Bio --}}
    <lable for="bio">Biography:</label>
    <textarea 
        name="bio" 
        id="bio" 
        rows="5"
    ></textarea>

    {{-- select a Doja --}}
    <label for="doja_id">Doja:</label>
    <select name="doj0_id" id="dojo_id" required>
        <option value="" disabled selected>Select a Doja</option>
    </select>

    <button type="submit" class="btn mt-4">Create Ninja</button>

    {{-- Validation Errors --}}
</form>