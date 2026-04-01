<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User') }} - {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-xl p-8">
                <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data"
                    x-data="userForm()">
                    @csrf
                    @method('PUT')

                    <!-- Avatar Upload Section -->
                    <div class="mb-8 flex items-center gap-6 pb-6 border-b border-gray-200">
                        <div class="relative">
                            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-3xl font-bold overflow-hidden"
                                x-ref="avatarPreview">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover"
                                        x-show="!avatarUrl">
                                @else
                                    <span x-show="!avatarUrl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                @endif
                                <img x-show="avatarUrl" :src="avatarUrl" class="w-full h-full object-cover" x-cloak>
                            </div>
                            <label for="avatar"
                                class="absolute bottom-0 right-0 w-8 h-8 bg-white rounded-full border-2 border-gray-200 flex items-center justify-center cursor-pointer hover:bg-gray-50 shadow-md">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </label>
                            <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*"
                                @change="previewAvatar($event)">
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Profile Photo</h3>
                            <p class="text-sm text-gray-500">Update profile picture (optional)</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF up to 2MB</p>
                            @if($user->avatar)
                                <button type="button" @click="removeAvatar = true"
                                    class="text-xs text-red-500 hover:text-red-700 mt-1">Remove photo</button>
                                <input type="hidden" name="remove_avatar" :value="removeAvatar ? 1 : 0">
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column - Basic Info -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-gray-700 text-lg flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Basic Information
                            </h3>

                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name
                                    *</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address
                                    *</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone
                                    Number</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="+62 812 3456 7890">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Birth Date -->
                            <div>
                                <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">Birth
                                    Date</label>
                                <input type="date" name="birth_date" id="birth_date"
                                    value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('birth_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Right Column - Work Info -->
                        <div class="space-y-4">
                            <h3 class="font-semibold text-gray-700 text-lg flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                Work Information
                            </h3>

                            <!-- Role -->
                            <div>
                                <label for="role_id" class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                                <select name="role_id" id="role_id"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Department -->
                            <div>
                                <label for="department"
                                    class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                                <select name="department" id="department"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Select Department</option>
                                    <option value="marketing" {{ old('department', $user->department) == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                    <option value="design" {{ old('department', $user->department) == 'design' ? 'selected' : '' }}>Design</option>
                                    <option value="content" {{ old('department', $user->department) == 'content' ? 'selected' : '' }}>Content</option>
                                    <option value="social_media" {{ old('department', $user->department) == 'social_media' ? 'selected' : '' }}>Social Media</option>
                                    <option value="video" {{ old('department', $user->department) == 'video' ? 'selected' : '' }}>Video Production</option>
                                    <option value="analytics" {{ old('department', $user->department) == 'analytics' ? 'selected' : '' }}>Analytics</option>
                                    <option value="other" {{ old('department', $user->department) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('department')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Campus -->
                            <div>
                                <label for="campus" class="block text-sm font-medium text-gray-700 mb-1">Campus /
                                    Location</label>
                                <input type="text" name="campus" id="campus" value="{{ old('campus', $user->campus) }}"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Jakarta HQ">
                                @error('campus')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Employment Status -->
                            <div>
                                <label for="employment_status"
                                    class="block text-sm font-medium text-gray-700 mb-1">Employment Status</label>
                                <select name="employment_status" id="employment_status"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Select Status</option>
                                    <option value="full_time" {{ old('employment_status', $user->employment_status) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                    <option value="part_time" {{ old('employment_status', $user->employment_status) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                                    <option value="contract" {{ old('employment_status', $user->employment_status) == 'contract' ? 'selected' : '' }}>Contract</option>
                                    <option value="intern" {{ old('employment_status', $user->employment_status) == 'intern' ? 'selected' : '' }}>Intern</option>
                                    <option value="freelance" {{ old('employment_status', $user->employment_status) == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                </select>
                                @error('employment_status')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Bio Section -->
                    <div class="mt-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Bio / About</label>
                        <textarea name="bio" id="bio" rows="3"
                            class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="A brief description about the user...">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Section -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="font-semibold text-gray-700 text-lg flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            Change Password
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">Leave blank to keep current password</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New
                                    Password</label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="••••••••">
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <!-- Account Info -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>Created: {{ $user->created_at->format('M d, Y') }}</span>
                            <span>Last Updated: {{ $user->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-6 mt-6 border-t border-gray-200">
                        <!-- Delete Button -->
                        <button type="button"
                            onclick="if(confirm('Are you sure you want to delete this user? This action cannot be undone.')) { document.getElementById('delete-form').submit(); }"
                            class="px-4 py-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors font-medium flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                            Delete User
                        </button>

                        <div class="flex gap-4">
                            <a href="{{ route('admin.users.index') }}"
                                class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium">
                                Cancel
                            </a>
                            <button type="submit"
                                class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold shadow-lg transition-all hover:shadow-xl flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Hidden Delete Form -->
                <form id="delete-form" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>

    <script>
        function userForm() {
            return {
                avatarUrl: null,
                removeAvatar: false,
                previewAvatar(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.avatarUrl = URL.createObjectURL(file);
                        this.removeAvatar = false;
                    }
                }
            }
        }
    </script>
</x-app-layout>