@extends('layouts.app')

@section('content')
    <h1>All Posts</h1>
    <a href="{{ route('posts.create') }}">➕ Create New Post</a>

    @if(count($posts) === 0)
        <p>No posts yet.</p>
    @else
        @foreach($posts as $post)
            <div>
                <h2>{{ $post['title'] }}</h2>
                <p>{{ $post['body'] }}</p>
            </div>
        @endforeach
    @endif
@endsection