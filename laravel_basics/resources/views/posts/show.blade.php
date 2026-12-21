
@extends('layouts.portfolio')

@section('title', 'View Post')

@section('content')

    <h1>Post Details</h1>

    <h2>{{ $post->title }}</h2>

    <p>{{ $post->description }}</p>

    <a href="{{ route('posts.edit', $post) }}">Edit Post</a>

    <br><br>

    <a href="{{ route('posts.index') }}">Back to All Posts</a>

@endsection


