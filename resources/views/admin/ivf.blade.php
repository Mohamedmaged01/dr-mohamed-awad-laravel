@php
    $stageConfig = config('clinic.ivf_stages');

    $statBoxes = [
        ['label' => 'دورات نشطة', 'value' => $stats['active_cycles'], 'icon' => 'lucide-activity', 'color' => 'bg-blue-500'],
        ['label' => 'سحب بويضات اليوم', 'value' => $stats['retrievals_today'], 'icon' => 'lucide-flask-conical', 'color' => 'bg-purple-500'],
        ['label' => 'زرع أجنة اليوم', 'value' => $stats['transfers_today'], 'icon' => 'lucide-baby', 'color' => 'bg-pink-500'],
        ['label' => 'نسبة النجاح', 'value' => $stats['success_rate'], 'icon' => 'lucide-trending-up', 'color' => 'bg-green-500'],
    ];

    $taskTypeLabels = [
        'follow-up' => 'متابعة',
        'retrieval' => 'سحب بويضات',
        'transfer' => 'زرع أجنة',
        'test' => 'تحليل حمل',
    ];
@endphp

<x-layouts.admin>
    <div class="space-y-6" x-data="{ q: '' }">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">مركز الحقن المجهري</h1>
                <p class="text-gray-500">{{ $cycles->count() }} دورة علاج نشطة</p>
            </div>
            <x-ui.button variant="primary">
                <x-slot:leftIcon><x-lucide-plus width="18" height="18" /></x-slot:leftIcon>
                بدء دورة جديدة
            </x-ui.button>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($statBoxes as $stat)
                <x-ui.card>
                    <x-ui.card-content class="p-4 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl {{ $stat['color'] }} flex items-center justify-center">
                            <x-dynamic-component :component="$stat['icon']" width="24" height="24" class="text-white" />
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stat['value'] }}</p>
                            <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        </div>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>

        {{-- Filters --}}
        <x-ui.card>
            <x-ui.card-content class="p-4">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <x-ui.input
                            placeholder="بحث بالاسم..."
                            x-model="q"
                        >
                            <x-slot:leftIcon><x-lucide-search width="18" height="18" /></x-slot:leftIcon>
                        </x-ui.input>
                    </div>
                    <x-ui.button variant="outline">
                        <x-slot:leftIcon><x-lucide-filter width="18" height="18" /></x-slot:leftIcon>
                        تصفية حسب المرحلة
                    </x-ui.button>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        {{-- Cycles Grid --}}
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($cycles as $cycle)
                @php
                    $stageInfo = $stageConfig[$cycle->current_stage->value];
                    $followup = $cycle->followups->first();
                    $patientName = trim($cycle->patient->first_name_ar . ' ' . $cycle->patient->last_name_ar);
                @endphp
                <x-ui.card class="overflow-hidden">
                    <div class="h-2 {{ $stageInfo['color'] }}" style="width: {{ $stageInfo['progress'] }}%"></div>
                    <x-ui.card-content class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $patientName }}</h3>
                                <p class="text-sm text-gray-500">
                                    {{ strtoupper($cycle->cycle_type) }} - الدورة #{{ $cycle->cycle_number }}
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $stageInfo['color'] }} text-white">
                                {{ $stageInfo['label'] }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-xs text-gray-500 mb-1">البروتوكول</p>
                                <p class="font-medium text-gray-800 dark:text-white">{{ $cycle->protocol }}</p>
                            </div>
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-xs text-gray-500 mb-1">يوم الدورة</p>
                                <p class="font-medium text-gray-800 dark:text-white">اليوم {{ $followup?->day_of_cycle }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2 text-gray-500">
                                <x-lucide-calendar width="16" height="16" />
                                <span>الموعد القادم: {{ $followup?->next_appointment?->locale('ar')->isoFormat('OD/OM/OY') }}</span>
                            </div>
                            <div class="flex gap-2">
                                <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                    <x-lucide-eye width="18" height="18" class="text-gray-500" />
                                </button>
                                <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                    <x-lucide-more-vertical width="18" height="18" class="text-gray-500" />
                                </button>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="mt-4">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>تقدم الدورة</span>
                                <span>{{ $stageInfo['progress'] }}%</span>
                            </div>
                            <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                <div
                                    class="h-full {{ $stageInfo['color'] }} rounded-full transition-all duration-500"
                                    style="width: {{ $stageInfo['progress'] }}%"
                                ></div>
                            </div>
                        </div>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>

        {{-- Today's Tasks --}}
        <x-ui.card>
            <x-ui.card-header>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">مهام اليوم</h2>
            </x-ui.card-header>
            <x-ui.card-content>
                <div class="space-y-3">
                    @foreach($tasks as $task)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                            <div class="flex items-center gap-4">
                                <div class="text-lg font-bold text-medical-blue">{{ $task['time'] }}</div>
                                <div class="w-px h-8 bg-gray-200 dark:bg-gray-600"></div>
                                <div>
                                    <p class="font-medium text-gray-800 dark:text-white">{{ $task['task'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $taskTypeLabels[$task['type']] ?? '' }}</p>
                                </div>
                            </div>
                            <x-ui.button variant="outline" size="sm">
                                <x-slot:rightIcon><x-lucide-chevron-left width="16" height="16" /></x-slot:rightIcon>
                                عرض
                            </x-ui.button>
                        </div>
                    @endforeach
                </div>
            </x-ui.card-content>
        </x-ui.card>
    </div>
</x-layouts.admin>
