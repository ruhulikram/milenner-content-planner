<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow p-4">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_contents'] }}</div>
                    <div class="text-sm text-gray-500">Total Contents</div>
                </div>
                <div class="bg-yellow-50 rounded-xl shadow p-4 border-l-4 border-yellow-500">
                    <div class="text-3xl font-bold text-yellow-700">{{ $stats['draft'] }}</div>
                    <div class="text-sm text-yellow-600">Draft</div>
                </div>
                <div class="bg-blue-50 rounded-xl shadow p-4 border-l-4 border-blue-500">
                    <div class="text-3xl font-bold text-blue-700">{{ $stats['on_progress'] }}</div>
                    <div class="text-sm text-blue-600">On Progress</div>
                </div>
                <div class="bg-purple-50 rounded-xl shadow p-4 border-l-4 border-purple-500">
                    <div class="text-3xl font-bold text-purple-700">{{ $stats['review'] }}</div>
                    <div class="text-sm text-purple-600">Review</div>
                </div>
                <div class="bg-green-50 rounded-xl shadow p-4 border-l-4 border-green-500">
                    <div class="text-3xl font-bold text-green-700">{{ $stats['published'] }}</div>
                    <div class="text-sm text-green-600">Published</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Today's Tasks -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📅 Today's Schedule</h3>
                    @if($todayContents->count() > 0)
                        <div class="space-y-3">
                            @foreach($todayContents as $content)
                                <a href="{{ route('contents.index', ['edit_id' => $content->id]) }}"
                                    class="block p-3 border rounded-lg hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $content->title }}</div>
                                            <div class="text-sm text-gray-500">{{ $content->scheduled_at->format('h:i A') }}
                                            </div>
                                        </div>
                                        @php
                                            $platforms = is_array($content->platform) ? $content->platform : [$content->platform];
                                        @endphp
                                        @foreach($platforms as $platform)
                                            @if($platform)
                                                <span class="text-xs px-2 py-1 rounded-full bg-indigo-100 text-indigo-700">
                                                    {{ \App\Models\Content::PLATFORMS[$platform] ?? ucfirst($platform) }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No content scheduled for today</p>
                    @endif
                </div>

                <!-- Upcoming Deadlines -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">⏰ Upcoming Deadlines</h3>
                    @if($upcomingDeadlines->count() > 0)
                        <div class="space-y-3">
                            @foreach($upcomingDeadlines as $content)
                                            <a href="{{ route('contents.index', ['edit_id' => $content->id]) }}"
                                                class="block p-3 border rounded-lg hover:bg-gray-50">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <div class="font-medium text-gray-900">{{ $content->title }}</div>
                                                        <div class="text-sm text-gray-500">{{ $content->scheduled_at->format('M d, Y') }}
                                                        </div>
                                                    </div>
                                                    <span
                                                        class="text-xs px-2 py-1 rounded-full
                                                                                                                            {{ $content->priority === 'urgent' ? 'bg-red-100 text-red-700' :
                                ($content->priority === 'high' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700') }}">
                                                        {{ ucfirst($content->priority) }}
                                                    </span>
                                                </div>
                                            </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No upcoming deadlines</p>
                    @endif
                </div>
            </div>

            <!-- Recent Contents -->
            <div class="mt-6 bg-white rounded-xl shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">📝 Recent Contents</h3>
                    <a href="{{ route('contents.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">View
                        All →</a>
                </div>
                @if($recentContents->count() > 0)
                    <div class="space-y-2">
                        @foreach($recentContents as $content)
                            <a href="{{ route('contents.edit', $content) }}"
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
                                <span class="text-xs text-gray-500">{{ $content->created_at->diffForHumans() }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No contents yet. <a href="{{ route('contents.create') }}"
                            class="text-indigo-600 hover:underline">Create your first content</a></p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>