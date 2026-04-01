<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('contents.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $content->title }}
                </h2>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('contents.edit', $content) }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Edit
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-xl">
                <!-- Status Bar -->
                <div class="px-6 py-4 border-b flex flex-wrap gap-4 items-center bg-gray-50">
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        {{ $content->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $content->status === 'on_progress' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $content->status === 'review' ? 'bg-purple-100 text-purple-800' : '' }}
                        {{ $content->status === 'published' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $content->status === 'delayed' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $content->status === 'cancelled' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ \App\Models\Content::STATUSES[$content->status] ?? $content->status }}
                    </span>
                    @php
                        $platforms = is_array($content->platform) ? $content->platform : [$content->platform];
                    @endphp
                    @foreach($platforms as $platform)
                        @if($platform)
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm">
                                {{ \App\Models\Content::PLATFORMS[$platform] ?? ucfirst($platform) }}
                            </span>
                        @endif
                    @endforeach
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">
                        {{ \App\Models\Content::FORMATS[$content->format] ?? $content->format }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-sm
                        {{ $content->priority === 'urgent' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $content->priority === 'high' ? 'bg-orange-100 text-orange-700' : '' }}
                        {{ $content->priority === 'medium' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $content->priority === 'low' ? 'bg-gray-100 text-gray-700' : '' }}">
                        {{ ucfirst($content->priority) }} Priority
                    </span>
                </div>

                <div class="p-6">
                    <!-- Source Image -->
                    @if($content->source_image_file || $content->source_image_url)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">📷 Source Image</h3>
                            @if($content->source_image_file)
                                <img src="{{ asset('storage/' . $content->source_image_file) }}" alt="Source"
                                    class="rounded-lg max-h-64 object-cover">
                            @elseif($content->source_image_url)
                                <a href="{{ $content->source_image_url }}" target="_blank"
                                    class="text-indigo-600 hover:underline flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    {{ Str::limit($content->source_image_url, 50) }}
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Caption -->
                    @if($content->caption)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">📝 Caption</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="whitespace-pre-wrap text-gray-800">{{ $content->caption }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <!-- Executor -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">👤 Eksekutor</h3>
                                <p class="text-gray-900">{{ $content->executor->name ?? '-' }}</p>
                            </div>

                            <!-- Created By -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">📋 Created By</h3>
                                <p class="text-gray-900">{{ $content->user->name ?? 'Unknown' }}</p>
                            </div>

                            <!-- Schedule -->
                            @if($content->scheduled_at)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 mb-1">📅 Scheduled</h3>
                                    <p class="text-gray-900">{{ $content->scheduled_at->format('d M Y, H:i') }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <!-- Created At -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Created</h3>
                                <p class="text-gray-900">{{ $content->created_at->format('d M Y, H:i') }}</p>
                            </div>

                            <!-- Updated At -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Last Updated</h3>
                                <p class="text-gray-900">{{ $content->updated_at->format('d M Y, H:i') }}</p>
                            </div>

                            @if($content->published_at)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 mb-1">Published</h3>
                                    <p class="text-gray-900">{{ $content->published_at->format('d M Y, H:i') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Note -->
                    @if($content->note)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">📌 Note</h3>
                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100">
                                <p class="whitespace-pre-wrap text-gray-700">{{ $content->note }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t flex justify-between items-center">
                    <a href="{{ route('contents.index') }}" class="text-gray-600 hover:text-gray-800">
                        ← Back to Contents
                    </a>
                    <div class="flex gap-2">
                        <a href="{{ route('contents.edit', $content) }}"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Edit Content
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>