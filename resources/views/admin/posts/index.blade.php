
<u>
@foreach($posts as $post)
    <li>{{$post->title}}</li>
    <form action="{{route('admin.posts.destroy', $post)}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">حدف پست</button>
    </form>
@endforeach
</u>
