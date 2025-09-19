<x-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <h3>Register an Account</h3>

        <div class="mb-6">
            <label for="name" class="inline-block text-lg mb-2"
                >name</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                name="name"
                value="{{ old('name') }}"
                required
            />
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="email" class="inline-block text-lg mb-2"
                >Email</label
            >
            <input
                type="email"
                class="border border-gray-200 rounded p-2 w-full"
                name="email"
                value="{{ old('email') }}"
                required
            />
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="password" class="inline-block text-lg mb-2"
                >Password</label
            >
            <input
                type="password"
                class="border border-gray-200 rounded p-2 w-full"
                name="password"
                required
            />
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="password_confirmation" class="inline-block text-lg mb-2"
                >Confirm Password</label
            >
            <input
                type="password"
                class="border border-gray-200 rounded p-2 w-full"
                name="password_confirmation"
                required
            />
        </div>

        <div class="mb-6">
            <button
                type="submit"
                class="btn bg-black rounded py-2 px-4 "
            >
                Register
            </button>
        </div>
        <div class="mt-8">
            <p>
                Already have an account?
                <x-anchor href="{{route('show.login')}}" class=""
                    >Log in
                </x-anchor>
            </p>
        </div>
        @if($errors->any())
            <ul class="px-4 my-2 bg-red-100">
                @foreach($errors->all() as $error)
                    <li class="my-2 text-red-600">{{ $error }}</li>
                @endforeach
            </ul>

        @endif
    </form>
</x-layout>