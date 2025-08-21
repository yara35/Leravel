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
        <h4 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $post->title}}</h4>
        <p class="font-normal text-gray-700">{{ $post->description }}</p>
        <p class="font-normal text-gray-700"><strong>Post Creator:</strong> {{ $post->user->name }}</p>
        <p class="font-normal text-gray-700"><strong>Created At:</strong> {{ $post->created_at }}</p>
    </div>
    
    <form action="{{ route('comments.store', $post->slug) }}" method="POST">
        @csrf
         <div class="mb-5">
            <label class="block mb-2 text-sm font-medium text-gray-900">Post Creator</label>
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
        <button type="submit" 
                class="px-3 py-1 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">
            Delete
        </button>
    </form>
</div>

</x-app-layout>
