@php
    $menuItems = config('dashboard.menu_items');
    $roleLabels = config('dashboard.role_labels');
    $roles = config('dashboard.switchable_roles');
@endphp

<x-layouts.admin>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">جدول صلاحيات الوصول</h1>
                <p class="text-gray-500">نظرة عامة على الميزات المتاحة لكل دور وظيفي</p>
            </div>
        </div>

        <x-ui.card class="overflow-hidden">
            <x-ui.card-header class="bg-gray-50 dark:bg-gray-800/50">
                <div class="flex items-center gap-2">
                    <x-lucide-shield class="text-medical-blue" />
                    <h2 class="text-lg font-bold">مصفوفة الصلاحيات</h2>
                </div>
            </x-ui.card-header>
            <x-ui.card-content class="p-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <th class="p-4 border-b border-gray-200 dark:border-gray-600 font-bold">الميزة / الصفحة</th>
                                @foreach($roles as $role)
                                    <th class="p-4 border-b border-gray-200 dark:border-gray-600 text-center font-bold">
                                        {{ $roleLabels[$role] }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menuItems as $index => $item)
                                <tr class="{{ $index % 2 === 0 ? 'bg-white dark:bg-gray-800' : 'bg-gray-50/50 dark:bg-gray-800/50' }}">
                                    <td class="p-4 border-b border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center gap-3">
                                            <x-dynamic-component :component="$item['icon']" width="18" height="18" class="text-gray-400" />
                                            <span class="font-medium">{{ $item['name'] }}</span>
                                        </div>
                                    </td>
                                    @foreach($roles as $role)
                                        <td class="p-4 border-b border-gray-200 dark:border-gray-700 text-center">
                                            @if(in_array($role, $item['roles']))
                                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600">
                                                    <x-lucide-unlock width="16" height="16" />
                                                </div>
                                            @else
                                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100 dark:bg-red-900/30 text-red-400">
                                                    <x-lucide-lock width="16" height="16" />
                                                </div>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        {{-- Role Descriptions --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($roles as $role)
                @php $roleItems = collect($menuItems)->filter(fn ($item) => in_array($role, $item['roles'])); @endphp
                <x-ui.card class="border-t-4 border-t-medical-blue">
                    <x-ui.card-header>
                        <h3 class="font-bold text-lg">{{ $roleLabels[$role] }}</h3>
                    </x-ui.card-header>
                    <x-ui.card-content>
                        <ul class="space-y-2">
                            @foreach($roleItems->take(5) as $item)
                                <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <x-lucide-check width="14" height="14" class="text-green-500" />
                                    {{ $item['name'] }}
                                </li>
                            @endforeach
                            @if($roleItems->count() > 5)
                                <li class="text-xs text-medical-blue font-medium">+ ميزات أخرى</li>
                            @endif
                        </ul>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
