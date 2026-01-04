@extends('admin.layouts.app')

@section('title', 'Post')
@section('page-title', 'Edit Post')

@section('content')
    <div class="mt-4 flex flex-col bg-gray-900 rounded-lg p-4 shadow-sm">
        <h2 class="text-white font-bold text-lg">ایجاد پست جدید</h2>
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{route('admin.posts.update', $post)}}" method="POST">
            @csrf
            @method('PUT')
            <div class="mt-4">
                <label class="text-white" for="title">عنوان</label>
                <input placeholder="عنوان پست" name="title" value="{{old('title',$post->title)}}"
                       class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1" type="text">
            </div>

            <div class="mt-4">
                <label class="text-white" for="slug">slug</label>
                <input placeholder="slug" name="slug" value="{{old('slug', $post->slug)}}"
                       class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1" type="text">
            </div>

            <div class="mt-4">
                <label class="text-white" for="content">محتوا</label>
                <textarea placeholder="محتوای پست" name="content"
                          class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1"
                          id="content">{{old('content', $post->content)}}</textarea>
            </div>

            <div class="mt-4 flex flex-row gap-2">

                <div class="flex flex-row space-x-2">
                    <div class="flex-1">
                        <label class="text-white" for="status">وضعیت</label>
                        <select name="status" class="w-full bg-gray-800 rounded-md border-gray-700 text-white px-2 py-1"
                                id="status">
                            <option value="">یک وضعیت را انتخاب کنید</option>
                            <option value="draft" {{old('status', $post->status=='draft' ? 'selected' : '')}}>پیش نویس</option>
                            <option value="published" {{old('status', $post->status=='published' ? 'selected' : '')}}>منتشر شده</option>
                            <option value="archived" {{old('status', $post->status=='archived' ? 'selected' : '')}}>آرشیو</option>
                            <option value="pending_review" {{old('status', $post->status=='pending_review' ? 'selected' : '')}}>در انتظار باز بینی</option>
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
                            <option value="public" {{old('visibility', $post->visibility=='public' ? 'selected' : '')}}>عمومی</option>
                            <option value="private" {{old('visibility', $post->visibility=='private' ? 'selected' : '')}}>خصوصی</option>
                            <option value="password_protected" {{old('visibility', $post->visibility=='password_protected' ? 'selected' : '')}}>محافظت شده با پسورد</option>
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


