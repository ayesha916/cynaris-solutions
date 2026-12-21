
@extends('layouts.portfolio')

@section('title', 'Edit Post')

@section('content')

    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Post Title:
            @error('title')
    <div style="color: red;">{{ $message }}</div>
@enderror
        </label>
        <input type="text" name="title" value="{{ old('title', $post->title) }}" required>

        <br><br>

        <label>Description:
            @error('description')
    <div style="color: red;">{{ $message }}</div>
@enderror
        </label>
        <textarea name="description" required>{{ old('description', $post->description) }}</textarea>

        <br><br>

        <button type="submit">Update Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>

@endsection


