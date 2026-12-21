@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>{{ $name }}</h1>
    <p>{{ $message }}</p>
@endsection