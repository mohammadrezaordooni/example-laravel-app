<!doctype html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/admin/app.css', 'resources/js/admin/app.js'])
</head>
<body>

<div class="admin-wrapper flex w-full">

    @include('admin.layouts.sidebar')
    <div class="main-content flex flex-col w-full">
        {{--Header--}}
        @include('admin.layouts.header')

        {{--Page Content--}}
        <main class="w-full flex justify-center">
            @yield('content')
        </main>
    </div>
    {{--Footer--}}
    @include('admin.layouts.footer')


</div>

</body>
</html>
