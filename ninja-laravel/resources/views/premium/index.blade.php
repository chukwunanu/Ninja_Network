<x-layout>
    {{-- <h1>{{ $greeting }}</h1> --}}
    <h2>
        Currently available Products and Services
    </h2>

    <ul>
       @foreach($ninjas as $ninja)
            <li>
                <x-card href="{{ route('premium.show', $ninja->id) }}" :highlight="$ninja['skill'] > 70">
                    <div>
                        <h3>{{ $ninja->name }}</h3>
                        <p>{{ $ninja->dojo->name }}</p>
                    </div>
                </x-card>
            </li>
       @endforeach
    </ul>

    {{ $ninjas->links() }}
</x-layout>