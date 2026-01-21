@extends('layouts.app')

@section('title', 'Nuzla Nawshad - Portfolio')

@section('content')
    <div class="app">
        @include('components.header')
        @include('components.hero', ['profile' => $profile])
        @include('components.experience', ['experiences' => $experiences])
        @include('components.projects', ['projects' => $projects])
        @include('components.skills', ['skills' => $skills])
        @include('components.education', ['education' => $education])
        @include('components.contact', ['profile' => $profile])
        @include('components.footer', ['profile' => $profile])
    </div>
@endsection

