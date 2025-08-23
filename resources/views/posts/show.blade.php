<x-app-layout>
<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Post Details') }}
        </h2>
    </x-slot>

@if(session('success'))
    <div class="bg-green-400 text-white">
        {{ session('success') }}
    </div>
@endif
<div class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100">
    <div class="card-body">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $post->title}}</h5>
        <div class="mb-4 flex flex-row justify-between">
            <p class="font-normal text-gray-700"> {{ $post->user->name }}</p>
            <p class="font-normal text-gray-700"> {{ $post->created_at }}</p>
        </div>
        
        
        @if($post->image_url )
            <img src="{{ $post->image_url }}" alt="Post Image" class="mb-4 rounded-lg">
             <p><strong>Original Image Name:</strong> {{ $post->original_image_name }}</p>
        @endif
        <p class="font-normal text-gray-700">{{ $post->description }}</p>
    </div>
    
    <form action="{{ route('comments.store', $post->slug) }}" method="POST">
        @csrf
         <div class="mb-5">
            <label class="block mb-2 mt-2 text-sm font-medium text-gray-700">Users:</label>
            <select name="post_creator" class="form-control">
                @foreach($creators as $creator)
                    <option value="{{ $creator->id }}">{{ $creator->name }}</option>
                @endforeach
            </select>
        </div>
        <input type="text" name="content" placeholder="Add a comment"  class="mt-4 p-2 border border-gray-300 rounded-lg w-full" />
        <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Add Comment</button>
    </form>
    <h3 class="mt-6 text-lg font-semibold">Comments</h3>
    @foreach($post->comments as $comment)
        <div class="mt-4 p-4 bg-gray-100 rounded-lg">
            <p class="text-gray-800">{{ $comment->content }}</p>
            <p class="text-sm text-gray-500">Commented by {{ $comment->user->name }} on {{ $comment->created_at }}</p>
        </div>
    @endforeach
    <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <x-button type="submit" class="bg-red-600 hover:bg-red-700">
            Delete Post
            
        </x-button>
       
    </form>
</div>

</x-app-layout>
