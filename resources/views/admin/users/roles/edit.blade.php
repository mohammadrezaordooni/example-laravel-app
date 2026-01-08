@extends('admin.layouts.app')

@section('title', 'User Roles')
@section('page-title', 'User Roles Edit')

@section('content')
    <h1>Assign Roles – {{ $user->name }}</h1>

    <form method="POST" action="{{ route('admin.users.roles.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="space-y-2">
            @foreach($roles as $role)
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           name="roles[]"
                           value="{{ $role->name }}"
                        @checked($user->hasRole($role->name))>
                    {{ ucfirst($role->name) }}
                </label>
            @endforeach
        </div>

        <button class="btn-primary mt-4">Save Roles</button>
    </form>
@endsection
