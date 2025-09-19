<nav>
    <h1>PREMIUM GROUP</h1>
    @auth
        <span class="border-r-2 pr-2">
           Hi there, {{ Auth::user()->name }}
        </span>
    @endauth
    {{$slot}}
</nav>