<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-8">My Profile</h1>

        <div class="max-w-2xl">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-6">
                    <h2 class="text-lg font-bold mb-6">Personal Information</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Avatar</label>
                            <input type="file" name="avatar" accept="image/*"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        </div>
                    </div>
                </div>

                <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                    Update Profile
                </button>
            </form>

            <!-- Change Password -->
            <form action="{{ route('profile.change-password') }}" method="POST" class="mt-8">
                @csrf
                <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-6">
                    <h2 class="text-lg font-bold mb-6">Change Password</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Current Password</label>
                            <input type="password" name="current_password"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">New Password</label>
                            <input type="password" name="password"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black">
                        </div>
                    </div>
                </div>

                <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                    Change Password
                </button>
            </form>

            <!-- Delete Account -->
            <div class="mt-8">
                <div class="bg-white border border-red-200 rounded-2xl p-6">
                    <h2 class="text-lg font-bold mb-4 text-red-600">Delete Account</h2>
                    <p class="text-gray-600 text-sm mb-4">Once you delete your account, there is no going back. Please be certain.</p>
                    <form action="{{ route('profile.destroy') }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Enter your password to confirm</label>
                            <input type="password" name="password"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-black" required>
                        </div>
                        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-red-700 transition-colors">
                            Delete Account
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
