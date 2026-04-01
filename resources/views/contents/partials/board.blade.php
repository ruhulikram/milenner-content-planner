<!-- Enhanced Collaborative Kanban for Social Media Teams -->
<div class="h-full flex flex-col bg-gray-50/50" x-data="kanbanBoard()" x-init="init()">
    
    <!-- Board Scroll Container -->
    <div class="flex-1 overflow-x-auto overflow-y-hidden custom-scrollbar-x">
        <div class="inline-flex h-full items-start gap-5 px-6 pb-6 pt-2 min-w-full">

            @php
                $statuses = \App\Models\Content::STATUSES;
                $statusStyles = [
                    'draft' => [
                        'border' => 'border-gray-200', 
                        'bg_header' => 'bg-gray-100', 
                        'text' => 'text-gray-600',
                        'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>'
                    ],
                    'on_progress' => [
                        'border' => 'border-blue-200', 
                        'bg_header' => 'bg-blue-50', 
                        'text' => 'text-blue-600',
                        'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>'
                    ],
                    'review' => [
                        'border' => 'border-purple-200', 
                        'bg_header' => 'bg-purple-50', 
                        'text' => 'text-purple-600',
                        'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>'
                    ],
                    'published' => [
                        'border' => 'border-green-200', 
                        'bg_header' => 'bg-green-50', 
                        'text' => 'text-green-600',
                        'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'
                    ],
                    'delayed' => [
                        'border' => 'border-red-200', 
                        'bg_header' => 'bg-red-50', 
                        'text' => 'text-red-600',
                        'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'
                    ],
                    'cancelled' => [
                        'border' => 'border-slate-200', 
                        'bg_header' => 'bg-slate-100', 
                        'text' => 'text-slate-500',
                        'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>'
                    ]
                ];
            @endphp

            @foreach($statuses as $status => $label)
                @php 
                    $style = $statusStyles[$status] ?? $statusStyles['draft'];
                    $items = $contentsByStatus[$status] ?? collect([]);
                @endphp

                <!-- Column Container -->
                <div class="flex-shrink-0 w-[340px] flex flex-col max-h-full transition-colors duration-300 rounded-2xl bg-gray-100/50"
                     data-status="{{ $status }}"
                     @dragover.prevent="onDragOver($event)" 
                     @drop="onDrop($event, '{{ $status }}')">

                    <!-- Column Header -->
                    <div class="p-3 mb-1 sticky top-0 z-10">
                        <div class="flex items-center justify-between px-3 py-3 rounded-xl bg-white shadow-sm border border-gray-200/60 {{ $style['border'] }}">
                            <div class="flex items-center gap-3">
                                <div class="p-1.5 rounded-lg {{ $style['bg_header'] }} {{ $style['text'] }}">
                                    {!! $style['icon'] !!}
                                </div>
                                <span class="font-bold text-gray-700 text-sm tracking-wide">{{ $label }}</span>
                            </div>
                            <span data-count-status="{{ $status }}" 
                                  class="text-xs font-bold text-gray-500 bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-100">
                                {{ $items->count() }}
                            </span>
                        </div>
                    </div>

                    <!-- Cards Area -->
                    <div class="flex-1 overflow-y-auto custom-scrollbar px-3 pb-4 space-y-3" id="column-{{ $status }}">
                        @foreach($items as $content)
                            <!-- Collaborative Card -->
                            <div class="bg-white group rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-indigo-300/50 cursor-grab active:cursor-grabbing relative transition-all duration-300 overflow-hidden"
                                draggable="true" 
                                data-id="{{ $content->id }}"
                                data-parent-status="{{ $status }}" 
                                @dragstart="onDragStart($event, {{ $content->id }})"
                                @click="openEditPanel({{ $content->id }})" 
                                x-data="{ 
                                    showTooltip: false, 
                                    top: 0, 
                                    left: 0,
                                    calculatePosition() {
                                        const rect = $el.getBoundingClientRect();
                                        const spaceRight = window.innerWidth - rect.right;
                                        const tooltipMaxWidth = 320; // Max width referensi
                                        
                                        this.top = rect.top;
                                        
                                        // Logika sederhana: jika sempit di kanan, taruh kiri
                                        if (spaceRight < tooltipMaxWidth + 20) {
                                            this.left = rect.left - tooltipMaxWidth - 12;
                                        } else {
                                            this.left = rect.right + 12;
                                        }
                                    }
                                }"
                                @mouseenter="calculatePosition(); showTooltip = true" 
                                @mouseleave="showTooltip = false">

                                <!-- TOOLTIP (Teleported to Body) -->
                                <template x-teleport="body">
                                    <div x-show="showTooltip" 
                                         class="fixed z-[9999] w-auto max-w-[320px] bg-white/95 backdrop-blur-xl rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-gray-200 p-5 pointer-events-none ring-1 ring-black/5 flex flex-col gap-3"
                                         :style="`top: ${top}px; left: ${left}px; min-width: 200px;`"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 scale-100" 
                                         x-transition:leave-end="opacity-0 scale-95"
                                         style="display: none;">
                                        
                                        <!-- Header: Format & Priority -->
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-gray-100 text-gray-500 border border-gray-200">
                                                {{ $content->format }}
                                            </span>
                                            <span class="text-[10px] font-bold {{ $content->priority === 'urgent' ? 'text-red-600 bg-red-50 px-2 py-0.5 rounded' : 'text-gray-400' }}">
                                                {{ ucfirst($content->priority) }}
                                            </span>
                                        </div>

                                        <!-- Tooltip Title (Max 2 Lines) -->
                                        <h4 class="font-bold text-gray-800 text-base leading-snug line-clamp-2 break-words">
                                            {{ $content->title }}
                                        </h4>
                                        
                                        <!-- Tooltip Caption (Max 15 Lines) -->
                                        @if($content->caption)
                                        <div class="bg-gray-50/80 p-3 rounded-xl border border-gray-100">
                                            <p class="text-xs text-gray-600 italic leading-relaxed break-words" style="display: -webkit-box; -webkit-line-clamp: 10; -webkit-box-orient: vertical; overflow: hidden;">
                                                "{{ $content->caption }}"
                                            </p>
                                        </div>
                                        @endif

                                        <!-- Footer Info -->
                                        <div class="pt-2 border-t border-gray-100 flex items-center gap-2 text-[10px] text-gray-400 font-mono">
                                            <span>ID: #{{ $content->id }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $content->user->name ?? 'Unknown' }}</span>
                                        </div>
                                    </div>
                                </template>

                                <!-- Visual Media Header -->
                                @if($content->source_image_file || $content->source_image_url)
                                    <div class="h-36 w-full relative group-hover:h-40 transition-all duration-300">
                                        @if($content->source_image_file)
                                            <img src="{{ asset('storage/' . $content->source_image_file) }}" class="w-full h-full object-cover object-top">
                                        @elseif($content->source_image_url)
                                            <img src="{{ $content->source_image_url }}" class="w-full h-full object-cover object-top" onerror="this.style.display='none'">
                                        @endif
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    </div>
                                @endif

                                <!-- Content Body -->
                                <div class="p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full border 
                                                {{ $content->format == 'video' ? 'bg-pink-50 text-pink-600 border-pink-100' : 
                                                  ($content->format == 'image' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'bg-gray-50 text-gray-600 border-gray-100') }}">
                                                {{ $content->format }}
                                            </span>
                                        </div>
                                        @if($content->priority === 'urgent' || $content->priority === 'high')
                                            <div class="flex h-2 w-2 relative">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- CARD TITLE (Max 2 Lines) -->
                                    <h4 class="text-sm font-bold text-gray-800 leading-snug mb-1 line-clamp-2 group-hover:text-indigo-600 transition-colors"
                                        title="{{ $content->title }}">
                                        {{ $content->title }}
                                    </h4>

                                    <div class="flex items-center gap-1.5 text-xs text-gray-400 mb-3">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        <span class="{{ $content->scheduled_at && $content->scheduled_at->isPast() && $status !== 'published' ? 'text-red-500 font-medium' : '' }}">
                                            {{ $content->scheduled_at ? $content->scheduled_at->format('D, d M') : 'No Date' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between pt-3 border-t border-gray-50">
                                        <div class="flex -space-x-2 overflow-hidden py-0.5 pl-0.5">
                                            <div class="inline-block h-6 w-6 rounded-full ring-2 ring-white bg-indigo-100 flex items-center justify-center text-[9px] font-bold text-indigo-600 uppercase" 
                                                 title="Creator: {{ $content->user->name ?? 'Unknown' }}">
                                                {{ substr($content->user->name ?? 'U', 0, 1) }}
                                            </div>
                                            @if($content->executor)
                                                <div class="inline-block h-6 w-6 rounded-full ring-2 ring-white bg-teal-100 flex items-center justify-center text-[9px] font-bold text-teal-600 uppercase"
                                                     title="Executor: {{ $content->executor->name }}">
                                                    {{ substr($content->executor->name, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <span class="text-[9px] font-mono text-gray-300">#{{ $content->id }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($items->count() === 0)
                            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 flex flex-col items-center justify-center text-center group hover:border-gray-300 transition-colors bg-white/50">
                                <span class="text-xs font-medium text-gray-500">Drop here</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: #94a3b8; }

    .custom-scrollbar-x::-webkit-scrollbar { height: 6px; }
    .custom-scrollbar-x::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar-x::-webkit-scrollbar-thumb { background-color: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar-x:hover::-webkit-scrollbar-thumb { background-color: #cbd5e1; }
</style>

<script>
    function kanbanBoard() {
        return {
            draggedId: null,
            sourceStatus: null,
            init() {},
            onDragStart(event, id) {
                this.draggedId = id;
                this.sourceStatus = event.target.closest('[data-status]').getAttribute('data-status');
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', id);
                event.target.classList.add('opacity-40', 'rotate-2', 'scale-95', 'ring-2', 'ring-indigo-400');
            },
            onDragOver(event) { event.preventDefault(); event.dataTransfer.dropEffect = 'move'; },
            onDrop(event, targetStatus) {
                event.preventDefault();
                const draggedElement = document.querySelector(`[data-id="${this.draggedId}"]`);
                if (draggedElement) {
                    draggedElement.classList.remove('opacity-40', 'rotate-2', 'scale-95', 'ring-2', 'ring-indigo-400');
                    const dropZone = event.currentTarget.querySelector('[id^="column-"]');
                    dropZone.appendChild(draggedElement);
                    if (this.sourceStatus !== targetStatus) {
                        this.updateCounter(this.sourceStatus, -1);
                        this.updateCounter(targetStatus, 1);
                        draggedElement.setAttribute('data-parent-status', targetStatus);
                    }
                    this.updateStatus(this.draggedId, targetStatus);
                }
                this.draggedId = null;
                this.sourceStatus = null;
            },
            updateCounter(status, change) {
                const counterEl = document.querySelector(`[data-count-status="${status}"]`);
                if (counterEl) {
                    let currentCount = parseInt(counterEl.innerText.trim());
                    counterEl.innerText = Math.max(0, currentCount + change);
                }
            },
            updateStatus(id, status) {
                fetch(`/contents/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                    body: JSON.stringify({ status: status, _inline: true })
                });
            }
        }
    }
</script>