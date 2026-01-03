<header class="header flex items-center">
<div class="w-full h-20 text-white bg-gray-800 flex items-center justify-between">
    <h1>@yield('page-title', 'Dashboard')</h1>
    <div>
        {{auth()->user()->name}}
        <form method="post" action="{{route('logout')}}">
            @csrf
            <button class="text-red-500" type="submit">Logout</button>
        </form>
    </div>
</div>
</header>
