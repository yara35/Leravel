<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Post') }}
        </h2>
</x-slot>

<form action="{{ route('posts.store') }}" method="POST" class="max-w-sm mx-auto" enctype="multipart/form-data">
     @csrf
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900">Title</label>
    <input type="text" name="title" value="{{ old('title') }}" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
    @error('title')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    @enderror
  </div>
  <div class="mb-5">
    <label  class="block mb-2 text-sm font-medium text-gray-900">Description</label>
    <textarea type="text" name="description" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm 
    rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 
   "
     required > {{ old('description') }}</textarea>
     @error('description')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    @enderror
  </div>
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900">Post Creator</label>
        <select name="user_id" class="form-control">
            @foreach($creators as $creator)
                <option value="{{ $creator->id }}">{{ $creator->name }}</option>
            @endforeach
        </select>
  </div>

  
  <div class="mb-5">
    <label class="block mb-2 text-sm font-medium text-gray-900">Image</label>
    <input type="file" id="imageInput" name="image" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
    <img id="preview" class="hidden w-40 h-40 rounded border mt-3">
  </div>
  @error('image')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
      </div>
    @enderror


    
  <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center  ">
      Create
  </button>
</form>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    let file = e.target.files[0];
    if (file) {
        let preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>
</x-app-layout>




