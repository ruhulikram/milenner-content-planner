<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('plans.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $plan->title }}
                </h2>
            </div>
            <a href="{{ route('plans.edit', $plan) }}"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                Edit
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-xl">
                <!-- Header with type badge -->
                <div class="px-6 py-4 bg-gradient-to-r from-green-500 to-teal-500 text-white">
                    <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                        {{ \App\Models\Plan::PLAN_TYPES[$plan->plan_type] ?? $plan->plan_type }}
                    </span>
                    <div class="mt-3 flex items-center gap-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $plan->start_date->format('d M Y') }} - {{ $plan->end_date->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="p-6">
                    @if($plan->description)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Description</h3>
                            <p class="text-gray-800">{{ $plan->description }}</p>
                        </div>
                    @endif

                    <!-- Goals -->
                    @if($plan->goals && count($plan->goals) > 0)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">🎯 Goals</h3>
                            <ul class="space-y-2">
                                @foreach($plan->goals as $goal)
                                    <li class="flex items-start gap-3 p-3 bg-green-50 rounded-lg">
                                        <svg class="w-5 h-5 text-green-500 mt-0.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="text-gray-700">{{ $goal }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Linked Contents -->
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-500 mb-3">📝 Linked Contents
                            ({{ $plan->contents->count() }})</h3>
                        @if($plan->contents->count() > 0)
                            <div class="space-y-2">
                                @foreach($plan->contents as $content)
                                    <a href="{{ route('contents.index', ['edit_id' => $content->id]) }}"
                                        class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="w-2 h-2 rounded-full
                                                                {{ $content->status === 'draft' ? 'bg-yellow-500' : '' }}
                                                                {{ $content->status === 'on_progress' ? 'bg-blue-500' : '' }}
                                                                {{ $content->status === 'review' ? 'bg-purple-500' : '' }}
                                                                {{ $content->status === 'published' ? 'bg-green-500' : '' }}"></span>
                                            <span class="font-medium text-gray-900">{{ $content->title }}</span>
                                        </div>
                                        <span class="text-xs text-gray-500">
                                            {{ \App\Models\Content::STATUSES[$content->status] ?? $content->status }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No contents linked to this plan</p>
                        @endif
                    </div>

                    <!-- Meta Info -->
                    <div class="pt-6 border-t grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Created by:</span>
                            <span class="text-gray-900 ml-2">{{ $plan->user->name ?? 'Unknown' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Created:</span>
                            <span class="text-gray-900 ml-2">{{ $plan->created_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>