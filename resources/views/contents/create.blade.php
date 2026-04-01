<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Content') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-xl p-6">
                <form action="{{ route('contents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Format & Platform Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="format" class="block text-sm font-medium text-gray-700 mb-1">Format *</label>
                            <select name="format" id="format"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach(\App\Models\Content::FORMATS as $key => $label)
                                    <option value="{{ $key }}" {{ old('format', 'feed') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="platform" class="block text-sm font-medium text-gray-700 mb-1">Platform
                                *</label>
                            <select name="platform" id="platform"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach(\App\Models\Content::PLATFORMS as $key => $label)
                                    <option value="{{ $key }}" {{ old('platform', 'instagram') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Source Image Section -->
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <label class="block text-sm font-medium text-gray-700 mb-3">📷 Source Image</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="source_image_url" class="block text-xs text-gray-500 mb-1">Image
                                    URL/Link</label>
                                <input type="url" name="source_image_url" id="source_image_url"
                                    value="{{ old('source_image_url') }}" placeholder="https://example.com/image.jpg"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="source_image_file" class="block text-xs text-gray-500 mb-1">Upload
                                    Image</label>
                                <input type="file" name="source_image_file" id="source_image_file" accept="image/*"
                                    class="w-full text-sm border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">* Pilih salah satu: upload file atau masukkan link URL</p>
                    </div>

                    <!-- Caption -->
                    <div class="mb-4">
                        <label for="caption" class="block text-sm font-medium text-gray-700 mb-1">📝 Caption</label>
                        <textarea name="caption" id="caption" rows="4"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Tulis caption untuk postingan...">{{ old('caption') }}</textarea>
                    </div>

                    <!-- Executor & Created Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="executor_id" class="block text-sm font-medium text-gray-700 mb-1">👤
                                Eksekutor</label>
                            <select name="executor_id" id="executor_id"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih Eksekutor --</option>
                                @foreach(\App\Models\User::all() as $user)
                                    <option value="{{ $user->id }}" {{ old('executor_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->role->name ?? 'User' }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1">User yang akan mengeksekusi/posting konten</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">📋 Created By</label>
                            <input type="text" value="{{ auth()->user()->name }}" disabled
                                class="w-full bg-gray-100 border-gray-300 rounded-lg text-gray-600">
                            <p class="text-xs text-gray-400 mt-1">Otomatis tercatat sebagai pembuat</p>
                        </div>
                    </div>

                    <!-- Status & Priority Row -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                            <select name="status" id="status"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach(\App\Models\Content::STATUSES as $key => $label)
                                    <option value="{{ $key }}" {{ old('status', 'draft') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority
                                *</label>
                            <select name="priority" id="priority"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach(\App\Models\Content::PRIORITIES as $key => $label)
                                    <option value="{{ $key }}" {{ old('priority', 'medium') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-1">📅
                                Schedule</label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                                value="{{ old('scheduled_at') }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- Note -->
                    <div class="mb-6">
                        <label for="note" class="block text-sm font-medium text-gray-700 mb-1">📌 Note / Catatan</label>
                        <textarea name="note" id="note" rows="3"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Catatan tambahan untuk konten ini...">{{ old('note') }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4 border-t">
                        <a href="{{ route('contents.index') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            ← Cancel
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold text-lg shadow-lg transform hover:scale-105 transition-all">
                            ✨ Create Content
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>