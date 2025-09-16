<x-layout>
    {{-- <h1>{{ $greeting }}</h1> --}}
    <h2>
        Currently available Products and Services
    </h2>

    <ul>
       @foreach($ninjas as $ninja)
            <li>
                <x-card href="/premium/{{ $ninja['id'] }}" :highlight="$ninja['skill'] > 70">
                    <h2>{{ $ninja['name'] }}</h2>
                </x-card>
            </li>
       @endforeach
    </ul>
</x-layout>