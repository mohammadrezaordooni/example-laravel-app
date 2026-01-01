<header class="header">
    <h1>@yield('page-title', 'Dashboard')</h1>
    <div>
        {{auth()->user()->name}}
        <form method="post" action="{{route('logout')}}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>
