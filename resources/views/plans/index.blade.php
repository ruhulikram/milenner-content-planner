<x-app-layout>
    <div x-data="{ showPlanPanel: false }">
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Content Planning') }}
                </h2>
                <button @click="showPlanPanel = true" type="button"
                    class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white px-5 py-2.5 rounded-lg font-semibold shadow-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Plan
                </button>
            </div>
        </x-slot>

        <div class="py-6">
            <div class="w-full mx-auto px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Plan Type Tabs -->
                <div class="mb-6 flex gap-2 bg-gray-100 p-1 rounded-xl w-fit">
                    <a href="{{ route('plans.index', ['type' => 'daily']) }}"
                        class="px-6 py-2 rounded-lg font-medium transition-all {{ $type === 'daily' ? 'bg-white shadow text-green-700' : 'text-gray-600 hover:text-gray-800' }}">
                        📅 Daily
                    </a>
                    <a href="{{ route('plans.index', ['type' => 'weekly']) }}"
                        class="px-6 py-2 rounded-lg font-medium transition-all {{ $type === 'weekly' ? 'bg-white shadow text-green-700' : 'text-gray-600 hover:text-gray-800' }}">
                        📆 Weekly
                    </a>
                    <a href="{{ route('plans.index', ['type' => 'monthly']) }}"
                        class="px-6 py-2 rounded-lg font-medium transition-all {{ $type === 'monthly' ? 'bg-white shadow text-green-700' : 'text-gray-600 hover:text-gray-800' }}">
                        🗓️ Monthly
                    </a>
                    <a href="{{ route('plans.index', ['type' => 'yearly']) }}"
                        class="px-6 py-2 rounded-lg font-medium transition-all {{ $type === 'yearly' ? 'bg-white shadow text-green-700' : 'text-gray-600 hover:text-gray-800' }}">
                        📊 Yearly
                    </a>
                </div>

                <!-- Current Period Header -->
                <div class="mb-6 bg-gradient-to-r from-green-500 to-teal-500 rounded-xl p-6 text-white">
                    @if($type === 'daily')
                        <h3 class="text-2xl font-bold">{{ $today->format('l, d F Y') }}</h3>
                        <p class="text-white/80">Today's Planning</p>
                    @elseif($type === 'weekly')
                        <h3 class="text-2xl font-bold">Week {{ $today->weekOfYear }} - {{ $today->format('F Y') }}</h3>
                        <p class="text-white/80">{{ $currentWeekStart->format('d M') }} -
                            {{ $currentWeekStart->copy()->endOfWeek()->format('d M Y') }}
                        </p>
                    @elseif($type === 'monthly')
                        <h3 class="text-2xl font-bold">{{ $today->format('F Y') }}</h3>
                        <p class="text-white/80">Monthly Planning</p>
                    @else
                        <h3 class="text-2xl font-bold">{{ $today->format('Y') }}</h3>
                        <p class="text-white/80">Yearly Planning & Timeline</p>
                    @endif
                </div>

                <!-- Plans Grid -->
                @if($plans->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($plans as $plan)
                            <div
                                class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between mb-3">
                                    <span
                                        class="text-xs px-2 py-1 rounded-full 
                                                        {{ $plan->plan_type === 'daily' ? 'bg-blue-100 text-blue-700' : '' }}
                                                        {{ $plan->plan_type === 'weekly' ? 'bg-purple-100 text-purple-700' : '' }}
                                                        {{ $plan->plan_type === 'monthly' ? 'bg-green-100 text-green-700' : '' }}
                                                        {{ $plan->plan_type === 'yearly' ? 'bg-orange-100 text-orange-700' : '' }}">
                                        {{ \App\Models\Plan::PLAN_TYPES[$plan->plan_type] ?? $plan->plan_type }}
                                    </span>
                                    <a href="{{ route('plans.edit', $plan) }}" class="p-1 text-gray-400 hover:text-indigo-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">{{ $plan->title }}</h4>
                                @if($plan->description)
                                    <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $plan->description }}</p>
                                @endif
                                <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $plan->start_date->format('d M') }} - {{ $plan->end_date->format('d M Y') }}</span>
                                </div>
                                @if($plan->goals && count($plan->goals) > 0)
                                    <div class="space-y-1">
                                        @foreach(array_slice($plan->goals, 0, 3) as $goal)
                                            <div class="flex items-center gap-2 text-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                <span class="text-gray-600">{{ $goal }}</span>
                                            </div>
                                        @endforeach
                                        @if(count($plan->goals) > 3)
                                            <span class="text-xs text-gray-400">+{{ count($plan->goals) - 3 }} more</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs text-gray-400">
                                    <span>By {{ $plan->user->name ?? 'Unknown' }}</span>
                                    <span>{{ $plan->contents->count() }} contents</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No {{ $type }} plans yet</h3>
                        <p class="text-gray-500 mb-4">Start planning your content</p>
                        <button @click="showPlanPanel = true" type="button"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create {{ ucfirst($type) }} Plan
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Slide-over Panel -->
        <div x-show="showPlanPanel" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-hidden" x-cloak>

            <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" @click="showPlanPanel = false"></div>

            <div class="absolute inset-y-0 right-0 flex max-w-full">
                <div x-show="showPlanPanel" x-transition:enter="transform transition ease-out duration-300"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in duration-200"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-lg">

                    <div class="h-full bg-white shadow-2xl overflow-y-auto">
                        <div
                            class="sticky top-0 bg-gradient-to-r from-green-600 to-teal-600 px-6 py-4 flex justify-between items-center z-10">
                            <h3 class="text-xl font-semibold text-white flex items-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Create New Plan
                            </h3>
                            <button @click="showPlanPanel = false" type="button"
                                class="text-white/80 hover:text-white p-1 rounded-full hover:bg-white/10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-6">
                            <form action="{{ route('plans.store') }}" method="POST">
                                @csrf

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Plan Type *</label>
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach(\App\Models\Plan::PLAN_TYPES as $key => $label)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="plan_type" value="{{ $key }}" class="peer sr-only"
                                                    {{ $key === $type ? 'checked' : '' }}>
                                                <div
                                                    class="p-3 text-center border rounded-lg peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 hover:bg-gray-50">
                                                    <span class="text-sm font-medium">{{ $label }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                                    <input type="text" name="title"
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                        placeholder="e.g., Week 1 Content Plan" required>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea name="description" rows="2"
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                        placeholder="Brief description..."></textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                                        <input type="date" name="start_date" value="{{ $today->format('Y-m-d') }}"
                                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                            required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
                                        <input type="date" name="end_date" value="{{ $today->format('Y-m-d') }}"
                                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                            required>
                                    </div>
                                </div>

                                <div class="mb-6" x-data="{ goals: [''] }">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Goals</label>
                                    <template x-for="(goal, index) in goals" :key="index">
                                        <div class="flex gap-2 mb-2">
                                            <input type="text" :name="'goals[' + index + ']'" x-model="goals[index]"
                                                class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 text-sm"
                                                placeholder="Enter a goal...">
                                            <button type="button" @click="goals.splice(index, 1)"
                                                x-show="goals.length > 1"
                                                class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="goals.push('')"
                                        class="text-sm text-green-600 hover:text-green-700 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                        Add Goal
                                    </button>
                                </div>

                                <div class="flex gap-3 pt-4 border-t">
                                    <button type="button" @click="showPlanPanel = false"
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">Cancel</button>
                                    <button type="submit"
                                        class="flex-1 px-4 py-3 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-lg hover:from-green-700 hover:to-teal-700 font-semibold shadow-lg">✨
                                        Create Plan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>