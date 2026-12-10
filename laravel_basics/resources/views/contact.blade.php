@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <h1>{{ $title }}</h1>
    <p>{{ $message }}</p>
    <form action="/contact" method="POST">
    @csrf

    <label>Your Name:</label>
    <input type="text" name="name" required>

    <button type="submit">Submit</button>
</form>
@endsection