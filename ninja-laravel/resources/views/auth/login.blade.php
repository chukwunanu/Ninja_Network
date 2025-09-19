<x-layout>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <h3>Log in to your Account</h3>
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
            <button
                type="submit"
                class="btn bg-black rounded py-2 px-4 "
            >
                Login In
            </button>
        </div>
        <div class="mt-8">
            <p>
                Don't have an account?
                <x-anchor href="{{route('show.register')}}" class=""
                    >Register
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