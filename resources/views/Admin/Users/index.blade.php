<x-app-layout>
<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Users') }}
        </h2>
</x-slot>
@if(session('success'))
    <div class="bg-green-400 text-white">
        {{ session('success') }}
    </div>
@endif

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">IsAdmin</th>
                    <th class="px-4 py-2 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2" >{{ $user->is_admin }}</td>
                        <td class="px-4 py-2 flex justify-center gap-2">
                            <form action="{{ route('admin.users.changeRole', $user)}}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="{{ $user->is_admin? 'px-3 py-1 text-white rounded-lg text-sm bg-red-600': 'px-3 py-1 text-white rounded-lg text-sm bg-yellow-500 hover:bg-yellow-600' }} transition">
                                    {{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>

