@extends('layouts.app')

@section('content')
<h2>Post Details</h2>
@php
    use Carbon\Carbon;
@endphp
<div class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
    <div class="card-body">
        <h4 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $post->title}}</h4>
        <p class="font-normal text-gray-700 dark:text-gray-400">{{ $post->description }}</p>
        <p class="font-normal text-gray-700 dark:text-gray-400"><strong>Post Creator:</strong> {{ $post->user->name }}</p>
        <p class="font-normal text-gray-700 dark:text-gray-400"><strong>Created At:</strong> {{ Carbon::parse($post->created_at)->isoFormat('dddd, MMMM Do YYYY') }}</p>
    </div>
</div>

@endsection
