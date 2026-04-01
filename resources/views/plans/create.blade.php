<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Plan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-xl p-6">
                <form action="{{ route('plans.store') }}" method="POST">
                    @csrf

                    <!-- Plan Type -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Plan Type *</label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach(\App\Models\Plan::PLAN_TYPES as $key => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="plan_type" value="{{ $key }}" 
                                           class="peer sr-only" {{ old('plan_type', 'daily') === $key ? 'checked' : '' }}>
                                    <div class="p-3 text-center border rounded-lg peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 hover:bg-gray-50">
                                        <span class="text-sm font-medium">{{ $label }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('plan_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                            placeholder="e.g., Week 1 Content Plan" required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                            placeholder="Brief description of this plan...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Date Range -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                            <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
                            <input type="date" name="end_date" value="{{ old('end_date', now()->format('Y-m-d')) }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500" required>
                            @error('end_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Goals -->
                    <div class="mb-6" x-data="{ goals: {{ json_encode(old('goals', [''])) }} }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Goals</label>
                        <template x-for="(goal, index) in goals" :key="index">
                            <div class="flex gap-2 mb-2">
                                <input type="text" :name="'goals[' + index + ']'" x-model="goals[index]"
                                    class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                    placeholder="Enter a goal...">
                                <button type="button" @click="goals.splice(index, 1)" x-show="goals.length > 1"
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="goals.push('')"
                            class="text-sm text-green-600 hover:text-green-700 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Goal
                        </button>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-4 pt-4 border-t">
                        <a href="{{ route('plans.index') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-lg hover:from-green-700 hover:to-teal-700 font-semibold shadow-lg">
                            ✨ Create Plan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
