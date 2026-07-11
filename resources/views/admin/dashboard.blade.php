@php
    use Illuminate\Support\Str;

    // admin/page.tsx status → label/color map for the today list
    $statusDisplay = [
        'confirmed' => ['label' => 'مؤكد', 'class' => 'bg-green-100 text-green-700'],
        'waiting' => ['label' => 'في الانتظار', 'class' => 'bg-yellow-100 text-yellow-700'],
    ];

    $ivfBoxes = [
        ['label' => 'دورات نشطة', 'value' => $ivfStats['active_cycles'], 'icon' => 'lucide-activity', 'color' => 'text-blue-500'],
        ['label' => 'سحب بويضات اليوم', 'value' => $ivfStats['retrievals_today'], 'icon' => 'lucide-baby', 'color' => 'text-pink-500'],
        ['label' => 'زرع أجنة اليوم', 'value' => $ivfStats['transfers_today'], 'icon' => 'lucide-trending-up', 'color' => 'text-green-500'],
        ['label' => 'نسبة النجاح الشهرية', 'value' => $ivfStats['success_rate'], 'icon' => 'lucide-arrow-up-right', 'color' => 'text-purple-500'],
    ];
@endphp

<x-layouts.admin>
    <div class="space-y-6">
        {{-- Welcome --}}
        <div class="bg-gradient-to-r from-medical-blue to-medical-blue-dark rounded-2xl p-6 text-white">
            <h1 class="text-2xl font-bold mb-2">مرحباً بك في لوحة التحكم</h1>
            <p class="text-white/80">هذا ملخص نشاط العيادة اليوم</p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($stats as $stat)
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-md">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl {{ $stat['color'] }} flex items-center justify-center">
                            <x-dynamic-component :component="$stat['icon']" width="24" height="24" class="text-white" />
                        </div>
                        <div class="flex items-center gap-1 text-sm {{ $stat['trend'] === 'up' ? 'text-green-500' : 'text-red-500' }}">
                            @if($stat['trend'] === 'up')
                                <x-lucide-trending-up width="16" height="16" />
                            @else
                                <x-lucide-trending-down width="16" height="16" />
                            @endif
                            {{ $stat['change'] }}
                        </div>
                    </div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm mb-1">{{ $stat['title'] }}</h3>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">
                        {{ $stat['value'] }}
                        @if(isset($stat['currency']))<span class="text-sm font-normal mr-1">{{ $stat['currency'] }}</span>@endif
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Main Grid --}}
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Today's Appointments --}}
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-md">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">مواعيد اليوم</h2>
                    <a href="/admin/appointments" class="text-medical-blue text-sm hover:underline">
                        عرض الكل
                    </a>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($todayAppointments as $appointment)
                            @php
                                $name = trim($appointment->patient->first_name_ar . ' ' . $appointment->patient->last_name_ar);
                                $time = substr($appointment->appointment_time, 0, 5) . ((int) substr($appointment->appointment_time, 0, 2) < 12 ? ' ص' : ' م');
                                $status = $statusDisplay[$appointment->status->value] ?? ['label' => 'معلق', 'class' => 'bg-gray-100 text-gray-700'];
                            @endphp
                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-medical-blue/10 flex items-center justify-center text-medical-blue font-bold">
                                        {{ Str::substr($name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-white">{{ $name }}</p>
                                        <p class="text-sm text-gray-500">{{ $appointment->type }}</p>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $time }}</p>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $status['class'] }}">
                                        {{ $status['label'] }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- IVF Center Stats --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">مركز الحقن المجهري</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($ivfBoxes as $stat)
                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <x-dynamic-component :component="$stat['icon']" width="20" height="20" class="{{ $stat['color'] }}" />
                                    <span class="text-gray-600 dark:text-gray-300">{{ $stat['label'] }}</span>
                                </div>
                                <span class="text-xl font-bold text-gray-800 dark:text-white">{{ $stat['value'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['label' => 'إضافة مريضة', 'href' => '/admin/patients/new', 'icon' => 'lucide-users'],
                ['label' => 'حجز جديد', 'href' => '/admin/appointments/new', 'icon' => 'lucide-calendar'],
                ['label' => 'بدء دورة علاج', 'href' => '/admin/ivf/new', 'icon' => 'lucide-baby'],
                ['label' => 'إضافة تقرير', 'href' => '/admin/reports/new', 'icon' => 'lucide-activity'],
            ] as $action)
                <a
                    href="{{ $action['href'] }}"
                    class="flex items-center gap-3 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-shadow group"
                >
                    <div class="w-10 h-10 rounded-lg bg-medical-blue/10 flex items-center justify-center group-hover:bg-medical-blue group-hover:text-white transition-colors">
                        <x-dynamic-component :component="$action['icon']" width="20" height="20" class="text-medical-blue group-hover:text-white" />
                    </div>
                    <span class="font-medium text-gray-700 dark:text-gray-300">{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
