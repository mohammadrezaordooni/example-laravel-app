@extends('admin.layouts.app')

@section('title','Permissions')
@section('page-title', 'Permissions List')

@section('content')
<div>
    <strong>this is permissins list page</strong><hr>
    <u>
        @forelse($permissions as $permission)
            <li>{{$permission->name}}</li>
        @empty
            <span>not found any permissions</span>
        @endforelse
    </u>
</div>

@endsection
