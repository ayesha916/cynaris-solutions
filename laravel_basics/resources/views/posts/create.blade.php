
@extends('layouts.portfolio')

@section('title', 'Create Post')

@section('content')

    <h1>Create New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Post Title:
            @error('title')
    <div style="color: red;">{{ $message }}</div>
@enderror
        </label>
        <input type="text" name="title" value="{{ old('title') }}" required>

        <br><br>

        <label>Description:
            @error('description')
    <div style="color: red;">{{ $message }}</div>
@enderror
        </label>
        <textarea name="description" required>{{ old('description') }}</textarea>

        <br><br>

        <button type="submit">Save Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>

@endsection


