<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Post') }}
        </h2>
  </x-slot>
<form action="{{ route('posts.update', $post->id) }}" method="POST" class="max-w-sm mx-auto" enctype="multipart/form-data">
     @csrf
    @method('PUT')
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900">Title</label>
    <input type="text" name="title" value="{{ $post->title }}" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="name@flowbite.com" required />
  @error('title')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    @enderror
  </div>
  <div class="mb-5">
    <label  class="block mb-2 text-sm font-medium text-gray-900">Description</label>
    <textarea type="text" name="description" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required >{{ $post->description }} </textarea>
  @error('description')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    @enderror
  </div>
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900">Post Creator</label>
        <select name="user_id" class="form-control">
            @foreach($creators as $creator)
                <option value="{{ $creator->id }}" @if($creator->id == $post->user_id) selected @endif>{{ $creator->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-5">
      <label class="block mb-2 text-sm font-medium text-gray-900">Image</label>
      <input type="file" name="image" value="{{ $post->image_path }} class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
    </div>
    @error('image')
      <div class="text-red-500 text-sm mt-1">
          {{ $message }}
      </div>
    @enderror
  <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
  focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center 
 ">Update</button>
</form>
</x-app-layout>





