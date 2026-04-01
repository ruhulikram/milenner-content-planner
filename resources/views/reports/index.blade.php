<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Reports & Analytics') }}
            </h2>
            <a href="{{ route('reports.export', ['type' => $type]) }}"
                class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export CSV
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto px-6 lg:px-8">
            <!-- Filters -->
            <div class="mb-6 flex flex-wrap gap-4 items-center">
                <!-- Period Filter -->
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <a href="{{ route('reports.index', ['period' => 'week', 'type' => $type]) }}"
                        class="px-4 py-2 rounded-lg {{ $period === 'week' ? 'bg-white shadow' : '' }}">
                        Week
                    </a>
                    <a href="{{ route('reports.index', ['period' => 'month', 'type' => $type]) }}"
                        class="px-4 py-2 rounded-lg {{ $period === 'month' ? 'bg-white shadow' : '' }}">
                        Month
                    </a>
                    <a href="{{ route('reports.index', ['period' => 'year', 'type' => $type]) }}"
                        class="px-4 py-2 rounded-lg {{ $period === 'year' ? 'bg-white shadow' : '' }}">
                        Year
                    </a>
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="flex bg-gray-100 p-1 rounded-lg">
                        <a href="{{ route('reports.index', ['period' => $period, 'type' => 'personal']) }}"
                            class="px-4 py-2 rounded-lg {{ $type === 'personal' ? 'bg-white shadow' : '' }}">
                            My Report
                        </a>
                        <a href="{{ route('reports.index', ['period' => $period, 'type' => 'team']) }}"
                            class="px-4 py-2 rounded-lg {{ $type === 'team' ? 'bg-white shadow' : '' }}">
                            Team Report
                        </a>
                    </div>
                @endif

                <div class="text-sm text-gray-500 ml-auto">
                    {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow p-6 text-center">
                    <div class="text-4xl font-bold text-gray-900">{{ $stats['total_contents'] }}</div>
                    <div class="text-sm text-gray-500">Total Contents</div>
                </div>
                <div class="bg-green-50 rounded-xl shadow p-6 text-center border-2 border-green-200">
                    <div class="text-4xl font-bold text-green-700">{{ $stats['published'] }}</div>
                    <div class="text-sm text-green-600">Published</div>
                </div>
                <div class="bg-yellow-50 rounded-xl shadow p-6 text-center border-2 border-yellow-200">
                    <div class="text-4xl font-bold text-yellow-700">{{ $stats['pending'] }}</div>
                    <div class="text-sm text-yellow-600">Pending</div>
                </div>
                <div class="bg-indigo-50 rounded-xl shadow p-6 text-center border-2 border-indigo-200">
                    <div class="text-4xl font-bold text-indigo-700">
                        {{ $stats['total_contents'] > 0 ? round(($stats['published'] / $stats['total_contents']) * 100) : 0 }}%
                    </div>
                    <div class="text-sm text-indigo-600">Completion Rate</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- By Status -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📊 By Status</h3>
                    <div class="space-y-3">
                        @foreach(\App\Models\Content::STATUSES as $key => $label)
                            @php
                                $count = $stats['by_status'][$key] ?? 0;
                                $percentage = $stats['total_contents'] > 0 ? ($count / $stats['total_contents']) * 100 : 0;
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">{{ $label }}</span>
                                    <span class="font-medium">{{ $count }}</span>
                                </div>
                                <div class="w-full h-2 bg-gray-200 rounded-full">
                                    <div class="h-2 rounded-full 
                                                {{ $key === 'draft' ? 'bg-yellow-500' : '' }}
                                                {{ $key === 'on_progress' ? 'bg-blue-500' : '' }}
                                                {{ $key === 'review' ? 'bg-purple-500' : '' }}
                                                {{ $key === 'published' ? 'bg-green-500' : '' }}
                                                {{ $key === 'delayed' ? 'bg-red-500' : '' }}
                                                {{ $key === 'cancelled' ? 'bg-gray-500' : '' }}"
                                        style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- By Platform -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📱 By Platform</h3>
                    <div class="space-y-3">
                        @foreach(\App\Models\Content::PLATFORMS as $key => $label)
                            @php
                                $count = $stats['by_platform'][$key] ?? 0;
                                $percentage = $stats['total_contents'] > 0 ? ($count / $stats['total_contents']) * 100 : 0;
                            @endphp
                            <div class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50">
                                <span class="text-gray-600">{{ $label }}</span>
                                <div class="flex items-center gap-3">
                                    <div class="w-24 h-2 bg-gray-200 rounded-full">
                                        <div class="h-2 rounded-full bg-indigo-500" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="font-medium text-sm w-8 text-right">{{ $count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- By Format -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📋 By Format</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(\App\Models\Content::FORMATS as $key => $label)
                            @php $count = $stats['by_format'][$key] ?? 0; @endphp
                            <div class="p-3 bg-gray-50 rounded-lg text-center">
                                <div class="text-xl font-bold text-gray-900">{{ $count }}</div>
                                <div class="text-xs text-gray-500">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($type === 'team' && isset($stats['users']))
                    <!-- Top Contributors -->
                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">🏆 Top Contributors</h3>
                        <div class="space-y-3">
                            @foreach($stats['users']->sortByDesc('contents_count')->take(5) as $index => $user)
                                <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50">
                                    <span
                                        class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-bold">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="flex-1 text-gray-700">{{ $user->name }}</span>
                                    <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium">
                                        {{ $user->contents_count }} contents
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>