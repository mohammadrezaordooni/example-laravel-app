@extends('admin.layouts.app')

@section('title', 'Roles')
@section('page-title', 'Create Role')

@section('content')
    <div class="mt-4 flex flex-col bg-gray-900 rounded-lg p-4 shadow-sm">
        <h2 class="text-white font-bold text-lg">ایجاد نقش جدید</h2>
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{route('admin.roles.store')}}" method="post">
            @csrf
            <div class="mt-4">
                <label class="text-white" for="name">نام نقش</label>
                <input placeholder="نام نقش" name="name"
                       class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1" type="text">
            </div>

            <div class="mt-4 flex flex-row gap-2">

                <div class="flex flex-row space-x-2">
                    <div class="flex-1">
                        <label class="text-white" for="permissions">مجوزها</label>
                        <select name="permissions[]"
                                class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1"
                                id="permissions" multiple>
                            <option value="">مجوز ها را انتخاب کنید</option>
                            @forelse($permissions as $permission)
                                <option value="{{$permission->name}}">{{$permission->name}}</option>
                            @empty
                                <span>not found any permissions</span>
                            @endforelse
                        </select>
                    </div>
                </div>

            </div>
            <div class="mt-4 flex justify-end">
                <button
                    class="bg-green-500 text-black rounded-md px-4 py-1 hover:bg-blue-500 hover:text-white transition-all duration-200"
                    type="submit">ثبت
                </button>
            </div>
        </form>
    </div>
@endsection


