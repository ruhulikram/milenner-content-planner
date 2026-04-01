<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifications') }}
            </h2>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Tabs -->
            <div class="flex gap-1 mb-6 bg-gray-100 p-1 rounded-lg w-fit">
                <a href="{{ route('notifications.index', ['type' => 'all']) }}"
                    class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ $type === 'all' ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                    All
                </a>
                <a href="{{ route('notifications.index', ['type' => 'mentions']) }}"
                    class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ $type === 'mentions' ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Mentioned
                </a>
                <a href="{{ route('notifications.index', ['type' => 'assignments']) }}"
                    class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ $type === 'assignments' ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Assigned to Me
                </a>
            </div>

            <!-- Notifications List -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                @forelse($notifications as $notification)
                    <div
                        class="border-b border-gray-100 last:border-0 {{ $notification->is_read ? 'bg-white' : 'bg-indigo-50/50' }}">
                        <form action="{{ route('notifications.read', $notification) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left p-4 hover:bg-gray-50 transition-colors flex items-start gap-4">
                                <!-- Actor Avatar -->
                                <div class="flex-shrink-0">
                                    @if($notification->actor)
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-medium">
                                            {{ strtoupper(substr($notification->actor->name, 0, 1)) }}
                                        </div>
                                    @else
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900 {{ $notification->is_read ? '' : 'font-medium' }}">
                                        {{ $notification->message }}
                                    </p>
                                    <div class="flex items-center gap-3 mt-1">
                                        <!-- Type Badge -->
                                        <span
                                            class="text-xs px-2 py-0.5 rounded-full font-medium
                                                {{ $notification->type === 'assignment' ? 'bg-blue-100 text-blue-700' : '' }}
                                                {{ $notification->type === 'mention' ? 'bg-purple-100 text-purple-700' : '' }}
                                                {{ $notification->type === 'status_change' ? 'bg-green-100 text-green-700' : '' }}
                                                {{ $notification->type === 'comment' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                        </span>
                                        <!-- Time -->
                                        <span class="text-xs text-gray-400">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Unread Indicator -->
                                @if(!$notification->is_read)
                                    <div class="flex-shrink-0">
                                        <div class="w-2.5 h-2.5 bg-indigo-500 rounded-full"></div>
                                    </div>
                                @endif
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">No notifications</h3>
                        <p class="text-sm text-gray-500">You're all caught up! Check back later.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
                <div class="mt-6">
                    {{ $notifications->appends(['type' => $type])->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>