
@extends('layouts.portfolio')

@section('title', 'All Posts')

@section('content')

    <h1>All Posts</h1>

    <a href="{{ route('posts.create') }}">Create New Post</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($posts as $post)
        <div>
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->description }}</p>

            <a href="{{ route('posts.show', $post) }}">View</a>
            <a href="{{ route('posts.edit', $post) }}">Edit</a>

            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No posts available.</p>
    @endforelse

    {{ $posts->links() }}

@endsection


