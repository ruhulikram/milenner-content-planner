<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow p-4">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</div>
                    <div class="text-sm text-gray-500">Total Users</div>
                </div>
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
                <!-- Top Contributors -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">🏆 Top Contributors</h3>
                        <a href="{{ route('admin.users.index') }}"
                            class="text-indigo-600 hover:text-indigo-800 text-sm">Manage Users →</a>
                    </div>
                    @if($topContributors->count() > 0)
                        <div class="space-y-3">
                            @foreach($topContributors as $index => $user)
                                <div class="flex items-center justify-between p-3 border rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                                            {{ $index + 1 }}
                                        </span>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full font-medium">
                                        {{ $user->contents_count }} contents
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No contributors yet</p>
                    @endif
                </div>

                <!-- Content by Platform -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📊 Content by Platform</h3>
                    @if(count($contentByPlatform) > 0)
                        <div class="space-y-3">
                            @php
                                $total = array_sum($contentByPlatform);
                                $colors = [
                                    'instagram' => 'bg-pink-500',
                                    'X' => 'bg-gray-900',
                                    'linkedin' => 'bg-blue-700',
                                    'facebook' => 'bg-blue-600',
                                    'tiktok' => 'bg-black',
                                    'youtube' => 'bg-red-600',
                                ];
                            @endphp
                            @foreach($contentByPlatform as $platform => $count)
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span
                                            class="font-medium text-gray-700">{{ \App\Models\Content::PLATFORMS[$platform] ?? $platform }}</span>
                                        <span class="text-gray-500">{{ $count }}</span>
                                    </div>
                                    <div class="w-full h-2 bg-gray-200 rounded-full">
                                        <div class="{{ $colors[$platform] ?? 'bg-gray-500' }} h-2 rounded-full"
                                            style="width: {{ $total > 0 ? ($count / $total * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No content data available</p>
                    @endif
                </div>
            </div>

            <!-- Recent Contents (All Users) -->
            <div class="mt-6 bg-white rounded-xl shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">📝 Recent Contents (All Users)</h3>
                    <a href="{{ route('contents.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">View
                        All →</a>
                </div>
                @if($recentContents->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Platform
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($recentContents as $content)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <a href="{{ route('contents.index', ['edit_id' => $content->id]) }}"
                                                class="font-medium text-gray-900 hover:text-indigo-600">
                                                {{ Str::limit($content->title, 40) }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $content->user->name ?? 'Unknown' }}</td>
                                        <td class="px-4 py-3">
                                            @php
                                                $platforms = is_array($content->platform) ? $content->platform : [$content->platform];
                                            @endphp
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($platforms as $platform)
                                                    @if($platform)
                                                        <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700">
                                                            {{ \App\Models\Content::PLATFORMS[$platform] ?? ucfirst($platform) }}
                                                        </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="text-xs px-2 py-1 rounded-full
                                                                        {{ $content->status === 'draft' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                                        {{ $content->status === 'on_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                                                                        {{ $content->status === 'review' ? 'bg-purple-100 text-purple-700' : '' }}
                                                                        {{ $content->status === 'published' ? 'bg-green-100 text-green-700' : '' }}">
                                                {{ \App\Models\Content::STATUSES[$content->status] ?? $content->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $content->created_at->diffForHumans() }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No contents yet</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>