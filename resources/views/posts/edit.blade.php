@extends('layouts.app')

@section('content')
<h2>Edit Post</h2>

<form action="{{ route('posts.update', $post->id) }}" method="POST" class="max-w-sm mx-auto">
     @csrf
    @method('PUT')
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-black">Title</label>
    <input type="text" name="title" value="{{ $post->title }}" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-xs-light" placeholder="name@flowbite.com" required />
  </div>
  <div class="mb-5">
    <label  class="block mb-2 text-sm font-medium text-gray-900 dark:text-black">Description</label>
    <textarea type="text" name="description" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-xs-light" required >{{ $post->description }} </textarea>
  </div>
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-black">Post Creator</label>
        <select name="post_creator" class="form-control">
            @foreach($creators as $creator)
                <option value="{{ $creator->id }}" @if($creator->id == $post->user_id) selected @endif>{{ $creator->name }}</option>
            @endforeach
        </select>
      </div>
  
  <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
  focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 
  dark:focus:ring-blue-800">Update</button>
</form>
@endsection




