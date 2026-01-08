@extends('admin.layouts.app')

@section('title', 'Permissions')
@section('page-title', 'Create Permission')

@section('content')
    <div class="mt-4 flex flex-col bg-gray-900 rounded-lg p-4 shadow-sm">
        <h2 class="text-white font-bold text-lg">ایجاد مجوز جدید</h2>
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{route('admin.permissions.store')}}" method="post">
            @csrf
            <div class="mt-4">
                <label class="text-white" for="name">نام</label>
                <input placeholder="نام مجوز" name="name"
                       class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1" type="text">
            </div>
{{--            <div class="mt-4">
                <label class="text-white" for="slug">slug</label>
                <input placeholder="slug" name="slug"
                       class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1" type="text">
            </div>

            <div class="mt-4">
                <label class="text-white" for="content">محتوا</label>
                <textarea placeholder="محتوای پست" name="content"
                          class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1"
                          id="content"></textarea>
            </div>

            <div class="mt-4 flex flex-row gap-2">

                <div class="flex flex-row space-x-2">
                    <div class="flex-1">
                        <label class="text-white" for="status">وضعیت</label>
                        <select name="status" class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1"
                                id="status">
                            <option value="">یک وضعیت را انتخاب کنید</option>
                            <option value="draft">پیش نویس</option>
                            <option value="published">منتشر شده</option>
                            <option value="archived">آرشیو</option>
                            <option value="pending_review">در انتظار باز بینی</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-row space-x-2">
                    <div class="flex-1">
                        <label class="text-white" for="visibility">قابلیت مشاهده</label>
                        <select name="visibility"
                                class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1"
                                id="visibility">
                            <option value="">یک حالت را انتخاب کنید</option>
                            <option value="public">عمومی</option>
                            <option value="private">خصوصی</option>
                            <option value="password_protected">محافظت شده با پسورد</option>
                        </select>
                    </div>
                </div>

            </div>--}}
            <div class="mt-4 flex justify-end">
                <button
                    class="bg-green-500 text-black rounded-md px-4 py-1 hover:bg-blue-500 hover:text-white transition-all duration-200"
                    type="submit">ثبت
                </button>
            </div>
        </form>
    </div>
@endsection


