<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/admin/app.css', 'resources/js/admin/app.js'])
</head>
<body>

<div class="admin-wrapper">
    {{--Sidebar--}}
    @include('admin.layouts.sidebar')

    <div class="main-content">

        {{--Header--}}
        @include('admin.layouts.header')

        {{--Page Content--}}
        <main>
            @yield('content')
        </main>

        {{--Footer--}}
        @include('admin.layouts.footer')

    </div>
</div>

</body>
</html>
