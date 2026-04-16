@extends('layouts.app')
@section('title', 'Welcome page')
@section('content')
    @include('components.hero')
    @include('components.featured')
    @include('components.banner')
@endsection