@php
    $menuItems = config('dashboard.menu_items');
    $roleLabels = config('dashboard.role_labels');
    $switchableRoles = config('dashboard.switchable_roles');
    $currentPath = '/' . trim(request()->path(), '/');
    $pageTitle = collect($menuItems)->firstWhere('href', $currentPath)['name'] ?? 'لوحة التحكم';
@endphp

<x-layouts.app>
    <div
        class="min-h-screen bg-gray-100 dark:bg-gray-900"
        dir="rtl"
        x-data="{
            open: true,
            role: 'admin',
            roleOpen: false,
            notifOpen: false,
            dark: document.documentElement.classList.contains('dark'),
            labels: {{ Js::from($roleLabels) }},
            toggleTheme() {
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
            }
        }"
    >
        {{-- Sidebar --}}
        <aside
            class="fixed top-0 right-0 z-40 h-full bg-white dark:bg-gray-800 shadow-xl transition-all duration-300"
            :class="open ? 'w-64' : 'w-20'"
        >
            {{-- Logo --}}
            <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200 dark:border-gray-700">
                <a href="/admin" class="flex items-center gap-3" x-show="open">
                    <div class="w-10 h-10 rounded-full gradient-medical flex items-center justify-center text-white font-bold">
                        م.ع
                    </div>
                    <span class="font-bold text-gray-800 dark:text-white">لوحة التحكم</span>
                </a>
                <button
                    @click="open = !open"
                    class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700"
                >
                    <x-lucide-x width="20" height="20" x-show="open" />
                    <x-lucide-menu width="20" height="20" x-show="!open" x-cloak />
                </button>
            </div>

            {{-- Menu --}}
            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-8rem)]">
                @foreach($menuItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        x-show="{{ Js::from($item['roles']) }}.includes(role)"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ $currentPath === $item['href'] ? 'bg-medical-blue text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}"
                    >
                        <x-dynamic-component :component="$item['icon']" width="20" height="20" />
                        <span x-show="open">{{ $item['name'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Role Switcher (Demo Only) --}}
            <div class="absolute bottom-0 w-full p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                <button
                    @click="roleOpen = !roleOpen"
                    class="flex items-center gap-2 w-full px-3 py-2 text-xs font-semibold text-medical-blue bg-white dark:bg-gray-800 border border-medical-blue/20 rounded-lg hover:bg-medical-blue hover:text-white transition-all"
                >
                    <x-lucide-shield-check width="16" height="16" />
                    <span x-show="open">تبديل الصلاحية (تجربة)</span>
                </button>

                <div
                    x-show="roleOpen && open"
                    x-cloak
                    class="absolute bottom-16 right-4 left-4 bg-white dark:bg-gray-700 shadow-2xl rounded-xl border border-gray-200 dark:border-gray-600 p-2 z-50"
                >
                    @foreach($switchableRoles as $role)
                        <button
                            @click="role = '{{ $role }}'; roleOpen = false"
                            class="w-full text-right px-4 py-2 text-sm rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600"
                            :class="role === '{{ $role }}' ? 'text-medical-blue font-bold bg-medical-blue/10' : 'text-gray-600 dark:text-gray-300'"
                        >
                            {{ $roleLabels[$role] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="transition-all duration-300" :class="open ? 'mr-64' : 'mr-20'">
            {{-- Top Bar --}}
            <header class="h-16 bg-white dark:bg-gray-800 shadow-sm flex items-center justify-between px-6 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <h1 class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $pageTitle }}
                    </h1>
                </div>

                <div class="flex items-center gap-4">
                    {{-- Theme Toggle --}}
                    <button
                        @click="toggleTheme()"
                        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300"
                    >
                        <x-lucide-sun width="20" height="20" x-show="dark" x-cloak />
                        <x-lucide-moon width="20" height="20" x-show="!dark" />
                    </button>

                    {{-- Notifications --}}
                    <div class="relative">
                        <button
                            @click="notifOpen = !notifOpen"
                            class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 relative"
                        >
                            <x-lucide-bell width="20" height="20" />
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <div
                            x-show="notifOpen"
                            x-cloak
                            class="absolute left-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50"
                        >
                            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="font-bold text-gray-800 dark:text-white">الإشعارات</h3>
                            </div>
                            <div class="p-4 space-y-3 max-h-80 overflow-y-auto">
                                <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">حجز جديد من سارة أحمد</p>
                                    <p class="text-xs text-gray-500 mt-1">منذ 5 دقائق</p>
                                </div>
                                <div class="p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">تم تأكيد موعد هالة محمد</p>
                                    <p class="text-xs text-gray-500 mt-1">منذ 15 دقيقة</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- User Menu --}}
                    <div class="flex items-center gap-3 border-r border-gray-200 dark:border-gray-700 pr-4 mr-4">
                        <div class="w-10 h-10 rounded-full bg-medical-blue text-white flex items-center justify-center font-bold" x-text="role.charAt(0).toUpperCase()"></div>
                        <div class="hidden sm:block">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">مستخدم المنصة</p>
                            <p class="text-xs text-gray-500" x-text="labels[role]"></p>
                        </div>
                    </div>

                    <a
                        href="/"
                        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300"
                    >
                        <x-lucide-log-out width="20" height="20" />
                    </a>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.app>
