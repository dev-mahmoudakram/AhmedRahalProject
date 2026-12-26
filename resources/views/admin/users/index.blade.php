<style>
    main .mt-6 .pagination-nav {
        background-color: #131315 !important;
    }

    .min-h-screen.bg-gray-100{
        background-color: #111827 !important;
    }
</style>
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Users</h2>
                        <a href="{{ route('admin.users.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                            Add New User
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead>
                                <tr class="text-left text-gray-300">
                                    <th class="px-4 py-2">Name</th>
                                    <th class="px-4 py-2">Email</th>
                                    <th class="px-4 py-2">Created At</th>
                                    <th class="px-4 py-2">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @foreach($users as $user)
                                    <tr>
                                        <td class="px-4 py-2">
                                            {{ $user->name }}
                                            @if(auth()->user()->is($user))
                                                <span class="text-xs text-gray-400">(you)</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2">{{ $user->email }}</td>
                                        <td class="px-4 py-2">{{ $user->created_at?->format('Y-m-d H:i') }}</td>
                                        <td class="px-4 py-2">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded">Edit</a>
                                                @unless(auth()->user()->is($user))
                                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="!mb-0" data-delete-user="{{ $user->id }}" onsubmit="return confirm('Delete this user? They will no longer be able to log in.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded">Delete</button>
                                                    </form>
                                                @endunless
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                        <div class="mt-6">
                            @include('custom-pagination', ['paginator' => $users])
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
