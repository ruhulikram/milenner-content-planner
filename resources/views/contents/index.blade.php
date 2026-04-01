<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Content Management') }}
            </h2>
            <div class="flex gap-4 items-center">
                <!-- View Toggle -->
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <a href="{{ route('contents.index', ['view' => 'board']) }}"
                        class="px-3 py-1.5 rounded text-sm font-medium transition-colors {{ $view === 'board' ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Board
                    </a>
                    <a href="{{ route('contents.index', ['view' => 'table']) }}"
                        class="px-3 py-1.5 rounded text-sm font-medium transition-colors {{ $view === 'table' ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Table
                    </a>
                    <a href="{{ route('contents.index', ['view' => 'calendar']) }}"
                        class="px-3 py-1.5 rounded text-sm font-medium transition-colors {{ $view === 'calendar' ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Calendar
                    </a>
                </div>
                <!-- Create Button - Links to slide panel below -->
                <button onclick="document.getElementById('create-panel-trigger').click()" type="button"
                    class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-5 py-2.5 rounded-lg font-semibold shadow-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Content
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="contentManager()" x-init="
        @if(request('edit_id'))
            openEditPanel({{ request('edit_id') }})
        @endif
    ">
        <div class="w-full mx-auto px-6 lg:px-8">
            <!-- Hidden trigger button for Alpine.js -->
            <button id="create-panel-trigger" @click="showCreatePanel = true" class="hidden"></button>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div
                    class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters -->
            <div class="mb-8 flex gap-3 flex-wrap">
                <select id="filter-status"
                    class="px-5 py-3 bg-white border-0 ring-1 ring-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-indigo-500 shadow-sm min-w-[140px] appearance-none"
                    onchange="filterContents()">
                    <option value="">All Status</option>
                    @foreach(\App\Models\Content::STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select id="filter-platform"
                    class="px-5 py-3 bg-white border-0 ring-1 ring-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-indigo-500 shadow-sm min-w-[140px] appearance-none"
                    onchange="filterContents()">
                    <option value="">All Platforms</option>
                    @foreach(\App\Models\Content::PLATFORMS as $key => $label)
                        <option value="{{ $key }}" {{ request('platform') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select id="filter-format"
                    class="px-5 py-3 bg-white border-0 ring-1 ring-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-indigo-500 shadow-sm min-w-[140px] appearance-none"
                    onchange="filterContents()">
                    <option value="">All Formats</option>
                    @foreach(\App\Models\Content::FORMATS as $key => $label)
                        <option value="{{ $key }}" {{ request('format') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if($view === 'board')
                @include('contents.partials.board', ['contentsByStatus' => $contentsByStatus])
            @elseif($view === 'table')
                @include('contents.partials.table', ['contents' => $contents])
            @else
                @include('contents.partials.calendar', ['contents' => $contents])
            @endif
        </div>

        <!-- Slide-over Panel for Create Content -->
        <div x-show="showCreatePanel" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-hidden" x-cloak>

            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" @click="showCreatePanel = false"></div>

            <!-- Slide Panel from Right -->
            <div class="absolute inset-y-0 right-0 flex max-w-full">
                <div x-show="showCreatePanel" x-transition:enter="transform transition ease-out duration-300"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in duration-200"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-xl lg:max-w-2xl">

                    <div class="h-full bg-white shadow-2xl overflow-y-auto">
                        <!-- Panel Header -->
                        <div
                            class="sticky top-0 bg-white/80 backdrop-blur-xl border-b border-gray-100 px-8 py-6 flex justify-between items-center z-10">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                                    ✨ Create Content
                                </h3>
                                <p class="text-sm text-gray-500 font-medium mt-1">Ready to create something magic? 🪄
                                </p>
                            </div>
                            <button @click="showCreatePanel = false" type="button"
                                class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition-all transform hover:rotate-90">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Form Content -->
                        <div class="p-6">
                            <form action="{{ route('contents.store') }}" method="POST" enctype="multipart/form-data"
                                x-data="createContentForm()">
                                @csrf

                                <!-- Title -->
                                <div class="mb-6">
                                    <label for="title"
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Title</label>
                                    <input type="text" name="title" id="title"
                                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all text-lg font-bold placeholder-gray-400"
                                        required placeholder="What's this content about? 😎">
                                </div>

                                <!-- Format -->
                                <div class="mb-6">
                                    <label for="format"
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Format</label>
                                    <select name="format" id="format"
                                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                        @foreach(\App\Models\Content::FORMATS as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Multi-Platform Selection (Checkboxes) -->
                                <div class="mb-6">
                                    <label
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Platform
                                        <span class="text-[10px] normal-case tracking-normal ml-1">(Select
                                            Multiple)</span></label>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach(\App\Models\Content::PLATFORMS as $key => $label)
                                            <label class="relative group cursor-pointer">
                                                <input type="checkbox" name="platform[]" value="{{ $key }}"
                                                    class="peer sr-only">
                                                <div
                                                    class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl transition-all peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-indigo-200 hover:bg-white hover:border-gray-200">
                                                    <span class="font-bold text-sm block text-center">{{ $label }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Source Image Dropzone -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">📷 Source Image</label>

                                    <!-- Dropzone Area -->
                                    <div class="relative" @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop($event)">

                                        <div x-show="!imagePreview"
                                            class="border-2 border-dashed rounded-xl p-6 text-center transition-all cursor-pointer"
                                            :class="isDragging ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:border-indigo-400 hover:bg-gray-50'"
                                            @click="$refs.fileInput.click()">
                                            <div class="flex flex-col items-center gap-2">
                                                <div
                                                    class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-indigo-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-gray-600">
                                                    <span class="font-medium text-indigo-600">Klik untuk upload</span>
                                                    atau drag & drop
                                                </p>
                                                <p class="text-xs text-gray-400">PNG, JPG, GIF, PDF, DOC, TXT</p>
                                            </div>
                                        </div>

                                        <!-- Image Preview -->
                                        <div x-show="imagePreview" x-cloak class="relative">
                                            <img :src="imagePreview" class="w-full h-48 object-cover rounded-xl">
                                            <button type="button" @click="removeImage()"
                                                class="absolute top-2 right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 shadow-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <input type="file" name="source_image_file"
                                            accept="image/*,.pdf,.doc,.docx,.txt" class="hidden" x-ref="fileInput"
                                            @change="handleFileSelect($event)">
                                    </div>

                                    <!-- Or URL Input -->
                                    <div class="mt-3">
                                        <div class="flex items-center gap-2 text-xs text-gray-400 mb-2">
                                            <div class="flex-1 h-px bg-gray-200"></div>
                                            <span>atau paste URL</span>
                                            <div class="flex-1 h-px bg-gray-200"></div>
                                        </div>
                                        <div class="relative">
                                            <input type="url" name="source_image_url" x-ref="createUrlInput"
                                                placeholder="https://example.com/image.jpg"
                                                class="w-full px-4 py-2 pr-10 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                            <button type="button"
                                                @click="navigator.clipboard.readText().then(text => $refs.createUrlInput.value = text)"
                                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-indigo-600"
                                                title="Paste from clipboard">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Caption -->
                                <div class="mb-6">
                                    <label for="caption"
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Caption</label>
                                    <div class="relative">
                                        <textarea name="caption" rows="5"
                                            class="w-full px-5 py-4 pb-12 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all placeholder-gray-400"
                                            placeholder="Write something catchy... ✍️"></textarea>
                                        <!-- Caption Tools -->
                                        <div class="absolute bottom-2 left-2 flex items-center gap-1">
                                            <button type="button"
                                                class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg"
                                                title="Attach file">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg"
                                                title="Add emoji">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                class="p-1.5 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg flex items-center gap-1"
                                                title="Write with AI (coming soon)">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                </svg>
                                                <span class="text-xs">AI</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Executor -->
                                <div class="mb-4">
                                    <label for="executor_id" class="block text-sm font-medium text-gray-700 mb-1">👤
                                        Eksekutor</label>
                                    <select name="executor_id"
                                        class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- Pilih Eksekutor --</option>
                                        @foreach(\App\Models\User::all() as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}
                                                ({{ $user->role->name ?? 'User' }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status & Priority Row -->
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Status</label>
                                        <select name="status"
                                            class="w-full px-4 py-3 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                            @foreach(\App\Models\Content::STATUSES as $key => $label)
                                                <option value="{{ $key }}" {{ $key === 'draft' ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Priority</label>
                                        <select name="priority"
                                            class="w-full px-4 py-3 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                            @foreach(\App\Models\Content::PRIORITIES as $key => $label)
                                                <option value="{{ $key }}" {{ $key === 'medium' ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Schedule Toggle -->
                                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="text-sm font-medium text-gray-700">📅 Jadwalkan Nanti?</label>
                                            <p class="text-xs text-gray-400 mt-0.5">Jika tidak, konten akan dianggap
                                                untuk hari ini</p>
                                        </div>
                                        <button type="button" @click="scheduleForLater = !scheduleForLater"
                                            :class="scheduleForLater ? 'bg-indigo-600' : 'bg-gray-300'"
                                            class="relative w-12 h-6 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                            <span :class="scheduleForLater ? 'translate-x-6' : 'translate-x-1'"
                                                class="absolute top-1 left-0 w-4 h-4 bg-white rounded-full shadow transition-transform"></span>
                                        </button>
                                    </div>

                                    <div x-show="scheduleForLater" x-collapse x-cloak class="mt-3">
                                        <input type="datetime-local" name="scheduled_at"
                                            class="w-full px-3 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    </div>
                                </div>

                                <!-- Note -->
                                <div class="mb-6">
                                    <label for="note" class="block text-sm font-medium text-gray-700 mb-1">📌
                                        Note</label>
                                    <textarea name="note" rows="2"
                                        class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Catatan tambahan..."></textarea>
                                </div>

                                <!-- Submit Buttons -->
                                <div class="flex gap-4 pt-6 mt-6 border-t border-gray-100 bg-white">
                                    <button type="button" @click="showCreatePanel = false"
                                        class="px-6 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 transition-colors">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="flex-1 px-6 py-4 bg-black text-white rounded-2xl font-bold hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-gray-200">
                                        🚀 Launch Content
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Content Slide-over Panel -->
        <div x-show="showEditPanel" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-hidden" x-cloak>

            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" @click="closeEditPanel()"></div>

            <!-- Slide Panel from Right -->
            <div class="absolute inset-y-0 right-0 flex max-w-full">
                <div x-show="showEditPanel" x-transition:enter="transform transition ease-out duration-300"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in duration-200"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-xl lg:max-w-2xl">

                    <div class="h-full bg-white shadow-2xl overflow-y-auto">
                        <!-- Panel Header -->
                        <div
                            class="sticky top-0 bg-white/80 backdrop-blur-xl border-b border-gray-100 px-8 py-6 flex justify-between items-center z-10">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                                    ✏️ Edit Content
                                </h3>
                                <p class="text-sm text-gray-500 font-medium mt-1">Make it perfect! ✨</p>
                            </div>
                            <button @click="closeEditPanel()" type="button"
                                class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition-all transform hover:rotate-90">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Form Content -->
                        <div class="p-6" x-show="editContent">
                            <form :action="`/contents/${editId}`" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Title -->
                                <div class="mb-6">
                                    <label
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Title</label>
                                    <input type="text" name="title" :value="editContent?.title"
                                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all text-lg font-bold placeholder-gray-400"
                                        required>
                                </div>

                                <!-- Format -->
                                <div class="mb-6">
                                    <label for="format"
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Format</label>
                                    <select name="format"
                                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                        @foreach(\App\Models\Content::FORMATS as $key => $label)
                                            <option value="{{ $key }}" :selected="editContent?.format === '{{ $key }}'">
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Multi-Platform Selection -->
                                <div class="mb-6">
                                    <label
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Platform
                                        <span class="text-[10px] normal-case tracking-normal ml-1">(Select
                                            Multiple)</span></label>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach(\App\Models\Content::PLATFORMS as $key => $label)
                                            <label class="relative group cursor-pointer">
                                                <input type="checkbox" name="platform[]" value="{{ $key }}"
                                                    :checked="isPlatformSelected('{{ $key }}')"
                                                    @change="togglePlatform('{{ $key }}')" class="peer sr-only">
                                                <div
                                                    class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl transition-all peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-indigo-200 hover:bg-white hover:border-gray-200">
                                                    <span class="font-bold text-sm block text-center">{{ $label }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Source File (Image/PDF/Doc) -->
                                <div class="mb-6">
                                    <label
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">📷
                                        Source Image</label>
                                    <div class="relative" @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop($event)">
                                        <div x-show="!imagePreview"
                                            class="border-2 border-dashed rounded-xl p-4 text-center transition-all cursor-pointer"
                                            :class="isDragging ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:border-indigo-400'"
                                            @click="$refs.editFileInput.click()">
                                            <div class="flex flex-col items-center gap-2">
                                                <div
                                                    class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-indigo-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-gray-600"><span
                                                        class="font-medium text-indigo-600">Upload</span> or drag & drop
                                                </p>
                                            </div>
                                        </div>
                                        <div x-show="imagePreview" x-cloak class="relative">
                                            <img :src="imagePreview" class="w-full h-32 object-cover rounded-xl">
                                            <button type="button" @click="removeImage()"
                                                class="absolute top-2 right-2 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        <input type="file" name="source_image_file"
                                            accept="image/*,.pdf,.doc,.docx,.txt" class="hidden" x-ref="editFileInput"
                                            @change="handleFileSelect($event)">
                                        <!-- Hidden field to indicate image removal -->
                                        <input type="hidden" name="remove_image" :value="removeServerImage ? '1' : ''">
                                    </div>
                                    <div class="mt-2 relative">
                                        <input type="url" name="source_image_url" :value="editContent?.source_image_url"
                                            placeholder="Or paste URL..." x-ref="editUrlInput"
                                            class="w-full px-3 py-2 pr-10 border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <button type="button" @click="pasteUrl('editUrlInput')"
                                            class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-indigo-600"
                                            title="Paste from clipboard">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Caption -->
                                <div class="mb-6">
                                    <label
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Caption</label>
                                    <div class="relative">
                                        <textarea name="caption" rows="5" x-text="editContent?.caption"
                                            class="w-full px-5 py-4 pb-12 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all placeholder-gray-400"
                                            placeholder="Write something catchy... ✍️"></textarea>
                                        <!-- Caption Tools -->
                                        <div class="absolute bottom-2 left-2 flex items-center gap-1">
                                            <button type="button"
                                                class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg"
                                                title="Attach file">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg"
                                                title="Add emoji">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                class="p-1.5 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg flex items-center gap-1"
                                                title="Write with AI (coming soon)">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                </svg>
                                                <span class="text-xs">AI</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Executor -->
                                <div class="mb-6">
                                    <label
                                        class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">👤
                                        Eksekutor</label>
                                    <select name="executor_id"
                                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                        <option value="">-- Pilih Eksekutor --</option>
                                        @foreach(\App\Models\User::all() as $user)
                                            <option value="{{ $user->id }}"
                                                :selected="editContent?.executor_id == {{ $user->id }}">{{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status & Priority -->
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Status</label>
                                        <select name="status"
                                            class="w-full px-4 py-3 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                            @foreach(\App\Models\Content::STATUSES as $key => $label)
                                                <option value="{{ $key }}" :selected="editContent?.status === '{{ $key }}'">
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Priority</label>
                                        <select name="priority"
                                            class="w-full px-4 py-3 bg-gray-50 border-2 border-transparent focus:bg-white focus:border-indigo-600 rounded-2xl transition-all font-medium appearance-none">
                                            @foreach(\App\Models\Content::PRIORITIES as $key => $label)
                                                <option value="{{ $key }}"
                                                    :selected="editContent?.priority === '{{ $key }}'">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Schedule Toggle -->
                                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="text-sm font-medium text-gray-700">📅 Jadwalkan</label>
                                        </div>
                                        <button type="button" @click="scheduleForLater = !scheduleForLater"
                                            :class="scheduleForLater ? 'bg-amber-600' : 'bg-gray-300'"
                                            class="relative w-12 h-6 rounded-full transition-colors">
                                            <span :class="scheduleForLater ? 'translate-x-6' : 'translate-x-1'"
                                                class="absolute top-1 left-0 w-4 h-4 bg-white rounded-full shadow transition-transform"></span>
                                        </button>
                                    </div>
                                    <div x-show="scheduleForLater" x-collapse class="mt-3">
                                        <input type="datetime-local" name="scheduled_at"
                                            :value="editContent?.scheduled_at"
                                            class="w-full px-3 py-2.5 border-gray-300 rounded-lg shadow-sm text-sm focus:border-amber-500 focus:ring-amber-500">
                                    </div>
                                </div>

                                <!-- Note -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">📌 Note</label>
                                    <textarea name="note" rows="2" x-text="editContent?.note"
                                        class="w-full px-4 py-2.5 border-gray-300 rounded-lg shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                        placeholder="Note..."></textarea>
                                </div>

                                <!-- Buttons -->
                                <div class="flex gap-4 pt-6 mt-6 border-t border-gray-100 bg-white">
                                    <button type="button" @click="closeEditPanel()"
                                        class="px-6 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 transition-colors">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="flex-1 px-6 py-4 bg-black text-white rounded-2xl font-bold hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-gray-200">
                                        💾 Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterContents() {
            const status = document.getElementById('filter-status').value;
            const platform = document.getElementById('filter-platform').value;
            const format = document.getElementById('filter-format')?.value;

            const params = new URLSearchParams(window.location.search);
            params.set('view', '{{ $view }}');

            if (status) params.set('status', status);
            else params.delete('status');

            if (platform) params.set('platform', platform);
            else params.delete('platform');

            if (format) params.set('format', format);
            else params.delete('format');

            window.location.search = params.toString();
        }

        function contentManager() {
            return {
                // Panel states
                showCreatePanel: false,
                showEditPanel: false,

                // Edit content data
                editContent: null,
                editId: null,

                // Form states
                isDragging: false,
                imagePreview: null,
                scheduleForLater: false,
                selectedPlatforms: [],
                removeServerImage: false,

                // Open edit panel with content data
                async openEditPanel(contentId) {
                    try {
                        const response = await fetch(`/contents/${contentId}/json`);
                        if (response.ok) {
                            this.editContent = await response.json();
                            this.editId = contentId;
                            this.scheduleForLater = !!this.editContent.scheduled_at;
                            this.selectedPlatforms = this.editContent.platform || [];
                            this.removeServerImage = false;
                            this.imagePreview = this.editContent.source_image_file
                                ? `/storage/${this.editContent.source_image_file}`
                                : null;
                            this.showEditPanel = true;
                        }
                    } catch (error) {
                        console.error('Failed to load content:', error);
                    }
                },

                closeEditPanel() {
                    this.showEditPanel = false;
                    this.editContent = null;
                    this.editId = null;
                    this.imagePreview = null;
                    this.selectedPlatforms = [];
                    this.removeServerImage = false;
                },

                togglePlatform(platform) {
                    const index = this.selectedPlatforms.indexOf(platform);
                    if (index > -1) {
                        this.selectedPlatforms.splice(index, 1);
                    } else {
                        this.selectedPlatforms.push(platform);
                    }
                },

                isPlatformSelected(platform) {
                    return this.selectedPlatforms.includes(platform);
                },

                async pasteUrl(refName) {
                    try {
                        const text = await navigator.clipboard.readText();
                        if (this.$refs[refName]) {
                            this.$refs[refName].value = text;
                        }
                    } catch (err) {
                        console.error('Failed to paste:', err);
                    }
                },

                handleDrop(event) {
                    this.isDragging = false;
                    const files = event.dataTransfer.files;
                    if (files.length > 0 && files[0].type.startsWith('image/')) {
                        this.previewFile(files[0]);
                        this.$refs.fileInput.files = files;
                    }
                },

                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        this.previewFile(file);
                    }
                },

                previewFile(file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imagePreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                removeImage() {
                    this.imagePreview = null;
                    this.removeServerImage = true;
                    if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                    if (this.$refs.editFileInput) this.$refs.editFileInput.value = '';
                }
            }
        }

        function createContentForm() {
            return {
                isDragging: false,
                imagePreview: null,
                scheduleForLater: false,

                handleDrop(event) {
                    this.isDragging = false;
                    const files = event.dataTransfer.files;
                    if (files.length > 0 && files[0].type.startsWith('image/')) {
                        this.previewFile(files[0]);
                        this.$refs.fileInput.files = files;
                    }
                },

                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (file && file.type.startsWith('image/')) {
                        this.previewFile(file);
                    }
                },

                previewFile(file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imagePreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                removeImage() {
                    this.imagePreview = null;
                    this.$refs.fileInput.value = '';
                }
            }
        }
    </script>
</x-app-layout>