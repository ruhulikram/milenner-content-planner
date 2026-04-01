<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Profile Card -->
            <div class="bg-white overflow-hidden shadow-xl rounded-xl">
                <!-- Header Section with Avatar -->
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-8">
                    <div class="flex items-center gap-6">
                        <!-- Avatar -->
                        <div
                            class="w-24 h-24 rounded-full bg-white flex items-center justify-center text-3xl font-bold text-indigo-600 shadow-lg">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar"
                                    class="w-full h-full rounded-full object-cover">
                            @else
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            @endif
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">{{ $user->name }}</h3>
                            <div class="flex items-center gap-2 mt-1">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $user->isAdmin() ? 'bg-yellow-400 text-yellow-900' : 'bg-white/20 text-white' }}">
                                    {{ $user->role->name ?? 'User' }}
                                </span>
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $user->employment_status === 'staff' ? 'bg-green-400 text-green-900' : 'bg-blue-400 text-blue-900' }}">
                                    {{ ucfirst($user->employment_status ?? 'Magang') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="p-6">
                    @if($user->bio)
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-600 italic">"{{ $user->bio }}"</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Information -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-4">Personal
                                Information</h4>
                            <dl class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Nama Lengkap</dt>
                                        <dd class="font-medium text-gray-900">{{ $user->name }}</dd>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Tanggal Lahir</dt>
                                        <dd class="font-medium text-gray-900">
                                            {{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d F Y') : '-' }}
                                        </dd>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Asal Kampus</dt>
                                        <dd class="font-medium text-gray-900">{{ $user->campus ?? '-' }}</dd>
                                    </div>
                                </div>
                            </dl>
                        </div>

                        <!-- Contact & Work Information -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-4">Contact & Work
                            </h4>
                            <dl class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Email</dt>
                                        <dd class="font-medium text-gray-900">{{ $user->email }}</dd>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Nomor HP</dt>
                                        <dd class="font-medium text-gray-900">{{ $user->phone ?? '-' }}</dd>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Department</dt>
                                        <dd class="font-medium text-gray-900">{{ $user->department ?? '-' }}</dd>
                                    </div>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-4">Content Statistics
                        </h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ $user->contents()->count() }}</div>
                                <div class="text-xs text-gray-500">Total Contents</div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-600">
                                    {{ $user->contents()->byStatus('published')->count() }}</div>
                                <div class="text-xs text-gray-500">Published</div>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-blue-600">
                                    {{ $user->contents()->byStatus('on_progress')->count() }}</div>
                                <div class="text-xs text-gray-500">In Progress</div>
                            </div>
                            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-yellow-600">
                                    {{ $user->contents()->byStatus('draft')->count() }}</div>
                                <div class="text-xs text-gray-500">Drafts</div>
                            </div>
                        </div>
                    </div>

                    <!-- Join Date -->
                    <div class="mt-6 text-center text-sm text-gray-500">
                        Bergabung sejak {{ $user->created_at->format('d F Y') }}
                    </div>
                </div>
            </div>

            <!-- Notice -->
            <div class="mt-4 text-center text-sm text-gray-500">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Untuk mengubah informasi profil, silakan hubungi Admin.
            </div>
        </div>
    </div>
</x-app-layout>