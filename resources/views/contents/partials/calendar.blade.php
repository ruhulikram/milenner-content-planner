<!-- Calendar View -->
<div class="bg-white rounded-xl shadow p-6" x-data="calendarView()">
    <!-- Calendar Header -->
    <div class="flex items-center justify-between mb-6">
        <button @click="previousMonth()" class="p-2 hover:bg-gray-100 rounded-full">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <h3 class="text-lg font-semibold text-gray-900" x-text="monthName + ' ' + year"></h3>
        <button @click="nextMonth()" class="p-2 hover:bg-gray-100 rounded-full">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    <!-- Day Headers -->
    <div class="grid grid-cols-7 gap-1 mb-2">
        @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
            <div class="text-center text-sm font-medium text-gray-500 py-2">{{ $day }}</div>
        @endforeach
    </div>

    <!-- Calendar Grid -->
    <div class="grid grid-cols-7 gap-1">
        @php
            $today = now();
            $startOfMonth = $today->copy()->startOfMonth();
            $endOfMonth = $today->copy()->endOfMonth();
            $startDay = $startOfMonth->dayOfWeek;
            $daysInMonth = $endOfMonth->day;

            // Group contents by scheduled date
            $contentsByDate = $contents->whereNotNull('scheduled_at')
                ->groupBy(fn($c) => $c->scheduled_at->format('Y-m-d'));
        @endphp

        <!-- Empty cells for days before month starts -->
        @for($i = 0; $i < $startDay; $i++)
            <div class="h-28 bg-gray-50 rounded"></div>
        @endfor

        <!-- Days of the month -->
        @for($day = 1; $day <= $daysInMonth; $day++)
            @php
                $date = $startOfMonth->copy()->addDays($day - 1);
                $dateKey = $date->format('Y-m-d');
                $dayContents = $contentsByDate->get($dateKey, collect());
                $isToday = $date->isToday();
            @endphp
            <div
                class="h-28 border rounded p-1 {{ $isToday ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }} hover:bg-gray-50 overflow-hidden">
                <div class="text-right text-sm {{ $isToday ? 'font-bold text-indigo-600' : 'text-gray-500' }}">
                    {{ $day }}
                </div>
                <div class="space-y-1 mt-1">
                    @foreach($dayContents->take(2) as $content)
                        <a href="{{ route('contents.edit', $content) }}" class="block text-xs p-1 rounded truncate
                                       {{ $content->status === 'draft' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                       {{ $content->status === 'on_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                                       {{ $content->status === 'review' ? 'bg-purple-100 text-purple-700' : '' }}
                                       {{ $content->status === 'published' ? 'bg-green-100 text-green-700' : '' }}
                                       hover:opacity-80">
                            {{ Str::limit($content->title, 15) }}
                        </a>
                    @endforeach
                    @if($dayContents->count() > 2)
                        <div class="text-xs text-gray-500 text-center">+{{ $dayContents->count() - 2 }} more</div>
                    @endif
                </div>
            </div>
        @endfor
    </div>
</div>

<script>
    function calendarView() {
        const months = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'];
        const now = new Date();

        return {
            month: now.getMonth(),
            year: now.getFullYear(),

            get monthName() {
                return months[this.month];
            },

            previousMonth() {
                if (this.month === 0) {
                    this.month = 11;
                    this.year--;
                } else {
                    this.month--;
                }
            },

            nextMonth() {
                if (this.month === 11) {
                    this.month = 0;
                    this.year++;
                } else {
                    this.month++;
                }
            }
        }
    }
</script>