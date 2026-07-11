@php
    $statusConfig = config('clinic.appointment_statuses');
    $appointmentDates = $appointments->map(fn ($a) => $a->appointment_date->toDateString())->values();
@endphp

<x-layouts.admin>
    <div
        class="space-y-6"
        x-data="{
            q: '',
            view: 'list',
            date: new Date().toISOString().split('T')[0],
            dates: {{ Js::from($appointmentDates) }},
        }"
    >
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">إدارة المواعيد</h1>
                <p class="text-gray-500">مواعيد اليوم: <span x-text="dates.filter(d => d === date).length"></span></p>
            </div>
            <div class="flex gap-3">
                <div class="flex rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <button
                        @click="view = 'list'"
                        class="px-4 py-2 text-sm"
                        :class="view === 'list' ? 'bg-medical-blue text-white' : 'bg-white dark:bg-gray-800'"
                    >
                        قائمة
                    </button>
                    <button
                        @click="view = 'calendar'"
                        class="px-4 py-2 text-sm"
                        :class="view === 'calendar' ? 'bg-medical-blue text-white' : 'bg-white dark:bg-gray-800'"
                    >
                        تقويم
                    </button>
                </div>
                <x-ui.button variant="primary">
                    <x-slot:leftIcon><x-lucide-plus width="18" height="18" /></x-slot:leftIcon>
                    حجز جديد
                </x-ui.button>
            </div>
        </div>

        {{-- Filters --}}
        <x-ui.card>
            <x-ui.card-content class="p-4">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <x-ui.input
                            placeholder="بحث بالاسم أو الهاتف..."
                            x-model="q"
                        >
                            <x-slot:leftIcon><x-lucide-search width="18" height="18" /></x-slot:leftIcon>
                        </x-ui.input>
                    </div>
                    <x-ui.input
                        type="date"
                        x-model="date"
                        class="w-auto"
                    />
                    <x-ui.button variant="outline">
                        <x-slot:leftIcon><x-lucide-filter width="18" height="18" /></x-slot:leftIcon>
                        تصفية
                    </x-ui.button>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        {{-- List View --}}
        <div x-show="view === 'list'">
            <x-ui.card>
                <x-ui.card-content class="p-0">
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($appointments as $appointment)
                            @php
                                $statusInfo = $statusConfig[$appointment->status->value];
                                $name = trim($appointment->patient->first_name_ar . ' ' . $appointment->patient->last_name_ar);
                            @endphp
                            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-center min-w-[60px]">
                                        <div class="text-2xl font-bold text-medical-blue">{{ substr($appointment->appointment_time, 0, 5) }}</div>
                                    </div>
                                    <div class="w-px h-12 bg-gray-200 dark:bg-gray-700"></div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-medium text-gray-800 dark:text-white">{{ $name }}</h3>
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusInfo['color'] }}">
                                                <x-dynamic-component :component="$statusInfo['icon']" width="12" height="12" class="inline mr-1" />
                                                {{ $statusInfo['label'] }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-4 mt-1 text-sm text-gray-500">
                                            <span>{{ $appointment->type }}</span>
                                            <span>•</span>
                                            <span>{{ $appointment->branch->working_hours['short'] ?? $appointment->branch->name_ar }}</span>
                                            <span>•</span>
                                            <span>{{ $appointment->patient->phone }}</span>
                                        </div>
                                        @if($appointment->notes)
                                            <p class="text-sm text-gray-400 mt-1">📝 {{ $appointment->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($appointment->status->value === 'pending')
                                        <x-ui.button variant="outline" size="sm">
                                            تأكيد
                                        </x-ui.button>
                                        <x-ui.button variant="ghost" size="sm" class="text-red-500">
                                            إلغاء
                                        </x-ui.button>
                                    @endif
                                    @if($appointment->status->value === 'confirmed')
                                        <x-ui.button variant="primary" size="sm">
                                            بدء الكشف
                                        </x-ui.button>
                                    @endif
                                    <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                        <x-lucide-more-vertical width="18" height="18" class="text-gray-500" />
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card-content>
            </x-ui.card>
        </div>

        {{-- Calendar View (static January 2024 demo grid, as in the source) --}}
        <div x-show="view === 'calendar'" x-cloak>
            <x-ui.card>
                <x-ui.card-header class="flex flex-row items-center justify-between">
                    <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <x-lucide-chevron-right width="20" height="20" />
                    </button>
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">يناير 2024</h3>
                    <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <x-lucide-chevron-left width="20" height="20" />
                    </button>
                </x-ui.card-header>
                <x-ui.card-content>
                    <div class="grid grid-cols-7 gap-1">
                        @foreach(['سبت', 'أحد', 'اثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة'] as $day)
                            <div class="text-center text-sm font-medium text-gray-500 py-2">
                                {{ $day }}
                            </div>
                        @endforeach
                        @for($i = 0; $i < 35; $i++)
                            @php
                                $day = $i - 5; // Offset for starting day
                                $isCurrentMonth = $day >= 1 && $day <= 31;
                                $isToday = $day === 20;
                                $hasAppointments = in_array($day, [15, 18, 20, 22, 25, 28]);
                            @endphp
                            <div
                                class="aspect-square p-2 rounded-lg {{ !$isCurrentMonth ? 'text-gray-300' : ($isToday ? 'bg-medical-blue text-white' : ($hasAppointments ? 'bg-blue-50 dark:bg-blue-900/20' : '')) }} {{ $isCurrentMonth ? 'hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer' : '' }}"
                            >
                                @if($isCurrentMonth)
                                    <div class="text-center">
                                        <div class="text-sm font-medium">{{ $day }}</div>
                                        @if($hasAppointments && !$isToday)
                                            <div class="w-1.5 h-1.5 bg-medical-blue rounded-full mx-auto mt-1"></div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endfor
                    </div>
                </x-ui.card-content>
            </x-ui.card>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($stats as $stat)
                <x-ui.card>
                    <x-ui.card-content class="p-4 flex items-center gap-4">
                        <div class="w-3 h-12 rounded-full {{ $stat['color'] }}"></div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stat['value'] }}</p>
                            <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        </div>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
