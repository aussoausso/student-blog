@extends('layouts.app')

@section('content')
    <h1>Welcome to Student Blog!</h1>
    <p>A simple blog built with Laravel.</p>
    <a href="{{ route('posts.index') }}">View all posts →</a>
@endsection