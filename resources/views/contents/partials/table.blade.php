<!-- Spreadsheet-like Table View with Inline Editing -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden" x-data="inlineEdit()">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider w-80">
                        Content Details
                    </th>
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        Format
                    </th>
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        Platform
                    </th>
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        Priority
                    </th>
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        Executor
                    </th>
                    <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        Schedule
                    </th>
                    @if(auth()->user()->isAdmin())
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                            Author
                        </th>
                    @endif
                    <th class="px-6 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-wider w-24">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-50">
                @forelse($contents as $content)
                    <tr class="hover:bg-gray-50 group transition-all duration-200 ease-in-out"
                        data-content-id="{{ $content->id }}">
                        <!-- Title (Click to edit) -->
                        <td class="px-6 py-5">
                            <div class="flex flex-col gap-1">
                                <div class="cursor-pointer group/title" @click="openEditPanel({{ $content->id }})">
                                    <div
                                        class="text-sm font-bold text-gray-900 group-hover/title:text-indigo-600 transition-colors line-clamp-2">
                                        {{ $content->title }}
                                    </div>
                                </div>
                                @if($content->caption)
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="text-xs text-gray-500 truncate max-w-[180px]">
                                            {{ Str::limit($content->caption, 40) }}
                                        </div>
                                        <button @click="copyToClipboard(@js($content->caption))"
                                            class="text-gray-300 hover:text-indigo-500 transition-colors p-1 rounded-md hover:bg-indigo-50 opacity-0 group-hover:opacity-100"
                                            title="Copy Caption">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </td>

                        <!-- Format (Inline Dropdown) -->
                        <td class="px-6 py-5">
                            <select
                                class="inline-select text-sm font-medium text-gray-600 border border-gray-200 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 rounded-xl py-2 px-3 cursor-pointer hover:border-gray-300 transition-all min-w-[130px]"
                                @change="updateField({{ $content->id }}, 'format', $event.target.value)">
                                @foreach(\App\Models\Content::FORMATS as $key => $label)
                                    <option value="{{ $key }}" {{ $content->format === $key ? 'selected' : '' }}>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <!-- Platform (Display as badges) -->
                        <td class="px-6 py-5">
                            <div class="flex flex-wrap gap-1.5">
                                @php
                                    $platforms = is_array($content->platform) ? $content->platform : [$content->platform];
                                @endphp
                                @foreach($platforms as $platform)
                                    @if($platform)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                            {{ \App\Models\Content::PLATFORMS[$platform] ?? ucfirst($platform) }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </td>

                        <!-- Status (Inline Dropdown with Color) -->
                        <td class="px-6 py-5">
                            <select
                                class="text-xs font-bold uppercase tracking-wide border-0 rounded-full py-2 px-4 cursor-pointer shadow-sm transition-transform hover:scale-105
                                                        {{ $content->status === 'draft' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                        {{ $content->status === 'on_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                                                        {{ $content->status === 'review' ? 'bg-purple-100 text-purple-700' : '' }}
                                                        {{ $content->status === 'published' ? 'bg-green-100 text-green-700' : '' }}
                                                        {{ $content->status === 'delayed' ? 'bg-red-100 text-red-700' : '' }}
                                                        {{ $content->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}"
                                @change="updateField({{ $content->id }}, 'status', $event.target.value); updateStatusColor($event.target)">
                                @foreach(\App\Models\Content::STATUSES as $key => $label)
                                    <option value="{{ $key }}" {{ $content->status === $key ? 'selected' : '' }}>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <!-- Priority (Inline Dropdown with Color) -->
                        <td class="px-6 py-5">
                            <select
                                class="text-xs font-bold border-0 rounded-full py-2 px-4 cursor-pointer shadow-sm transition-transform hover:scale-105
                                                        {{ $content->priority === 'urgent' ? 'bg-red-50 text-red-600 ring-1 ring-red-200' : '' }}
                                                        {{ $content->priority === 'high' ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : '' }}
                                                        {{ $content->priority === 'medium' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : '' }}
                                                        {{ $content->priority === 'low' ? 'bg-gray-50 text-gray-600 ring-1 ring-gray-200' : '' }}"
                                @change="updateField({{ $content->id }}, 'priority', $event.target.value); updatePriorityColor($event.target)">
                                @foreach(\App\Models\Content::PRIORITIES as $key => $label)
                                    <option value="{{ $key }}" {{ $content->priority === $key ? 'selected' : '' }}>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <!-- Executor -->
                        <td class="px-6 py-5">
                            <select
                                class="inline-select text-sm text-gray-600 border border-gray-200 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 rounded-xl py-2 px-3 cursor-pointer hover:border-gray-300 transition-colors min-w-[120px]"
                                @change="updateField({{ $content->id }}, 'executor_id', $event.target.value)">
                                <option value="">Select...</option>
                                @foreach(\App\Models\User::all() as $user)
                                    <option value="{{ $user->id }}" {{ $content->executor_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <!-- Schedule (Inline Date) -->
                        <td class="px-6 py-5">
                            <input type="date" value="{{ $content->scheduled_at?->format('Y-m-d') }}"
                                class="text-sm font-medium text-gray-600 border border-gray-200 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 rounded-xl py-2 px-3 cursor-pointer hover:border-gray-300 transition-colors"
                                @change="updateField({{ $content->id }}, 'scheduled_at', $event.target.value)">
                        </td>

                        @if(auth()->user()->isAdmin())
                            <td class="px-6 py-5 text-sm text-gray-500">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 border border-indigo-200 flex items-center justify-center text-indigo-700 text-xs font-bold">
                                        {{ strtoupper(substr($content->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-xs font-medium">{{ $content->user->name ?? '-' }}</span>
                                </div>
                            </td>
                        @endif

                        <!-- Actions -->
                        <td class="px-6 py-5 text-center">
                            <div
                                class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-all transform translate-x-2 group-hover:translate-x-0">
                                <button type="button" @click="openEditPanel({{ $content->id }})"
                                    class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all"
                                    title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <form action="{{ route('contents.destroy', $content) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Delete this content?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all"
                                        title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-900 font-medium">No content found</p>
                                    <p class="text-sm text-gray-500 mt-1">Get started by creating your first content</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(method_exists($contents, 'hasPages') && $contents->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $contents->links() }}
        </div>
    @endif

    <!-- Save indicator -->
    <div x-show="saving" x-transition
        class="fixed bottom-6 right-6 bg-indigo-900 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 z-50 font-medium">
        <svg class="animate-spin w-4 h-4 text-indigo-300" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        Saving changes...
    </div>
    <!-- Saved Toast -->
    <div x-show="saved" x-transition
        class="fixed bottom-6 right-6 bg-green-500 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 z-50 font-medium">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        Changes saved!
    </div>
    <!-- Copy Toast -->
    <div x-show="copied" x-transition
        class="fixed bottom-6 right-6 bg-gray-900 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 z-50 font-medium"
        style="display: none;">
        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        Copied to clipboard!
    </div>
</div>

<script>
    function inlineEdit() {
        return {
            saving: false,
            saved: false,
            copied: false,

            async updateField(contentId, field, value) {
                this.saving = true;
                this.saved = false;

                try {
                    const response = await fetch(`/contents/${contentId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ [field]: value, _inline: true })
                    });

                    this.saving = false;
                    this.saved = true;
                    setTimeout(() => this.saved = false, 2000);
                } catch (error) {
                    this.saving = false;
                    alert('Failed to save. Please try again.');
                }
            },

            async copyToClipboard(text) {
                try {
                    await navigator.clipboard.writeText(text);
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                } catch (err) {
                    console.error('Failed to copy', err);
                }
            },

            updateStatusColor(select) {
                const colors = {
                    draft: 'bg-yellow-100 text-yellow-700',
                    on_progress: 'bg-blue-100 text-blue-700',
                    review: 'bg-purple-100 text-purple-700',
                    published: 'bg-green-100 text-green-700',
                    delayed: 'bg-red-100 text-red-700',
                    cancelled: 'bg-gray-100 text-gray-700'
                };

                // Remove all color classes
                Object.values(colors).forEach(c => {
                    c.split(' ').forEach(cls => select.classList.remove(cls));
                });

                // Add new color
                const newColors = colors[select.value];
                if (newColors) {
                    newColors.split(' ').forEach(cls => select.classList.add(cls));
                }
            },

            updatePriorityColor(select) {
                const colors = {
                    urgent: 'bg-red-50 text-red-600 ring-1 ring-red-200',
                    high: 'bg-orange-50 text-orange-600 ring-1 ring-orange-200',
                    medium: 'bg-blue-50 text-blue-600 ring-1 ring-blue-200',
                    low: 'bg-gray-50 text-gray-600 ring-1 ring-gray-200'
                };

                // Remove all color classes
                Object.values(colors).forEach(c => {
                    c.split(' ').forEach(cls => select.classList.remove(cls));
                });

                // Add new color
                const newColors = colors[select.value];
                if (newColors) {
                    newColors.split(' ').forEach(cls => select.classList.add(cls));
                }
            }
        }
    }
</script>