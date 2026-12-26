@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Name *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" maxlength="255" required
               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
    </div>
    <div>
        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" maxlength="255" required
               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">{{ isset($user) ? 'New Password' : 'Password *' }}</label>
        <input type="password" id="password" name="password" autocomplete="new-password" @required(! isset($user))
               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
    </div>
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">{{ isset($user) ? 'Confirm New Password' : 'Confirm Password *' }}</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" @required(! isset($user))
               class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
    </div>
</div>

<p class="text-sm text-gray-400">
    At least 8 characters.
    @isset($user)
        Leave both password fields blank to keep the current password.
    @endisset
</p>

<div class="flex space-x-4">
    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.users.index') }}"
       class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
        Cancel
    </a>
</div>
