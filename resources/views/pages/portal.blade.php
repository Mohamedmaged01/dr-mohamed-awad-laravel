<x-layouts.app>
    <div x-data="{ loggedIn: false, showLogin: true }">
        {{-- Demo login / register (fake, like the source: submit just flips state) --}}
        <main x-show="!loggedIn" class="min-h-screen" dir="rtl">
            <x-layout.header />

            <section class="pt-32 pb-16 min-h-[80vh] flex items-center gradient-soft">
                <div class="container-custom">
                    <div class="max-w-md mx-auto">
                        <x-ui.card class="shadow-xl">
                            <x-ui.card-content class="p-8">
                                <div class="text-center mb-8">
                                    <div class="w-20 h-20 mx-auto mb-4 rounded-full gradient-medical flex items-center justify-center">
                                        <x-lucide-user width="40" height="40" class="text-white" />
                                    </div>
                                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">
                                        بوابة المريضات
                                    </h1>
                                    <p class="text-gray-500" x-text="showLogin ? 'تسجيل الدخول للوصول لملفك الطبي' : 'إنشاء حساب جديد'"></p>
                                </div>

                                <div class="flex rounded-lg border border-gray-200 dark:border-gray-700 mb-6 overflow-hidden">
                                    <button
                                        @click="showLogin = true"
                                        class="flex-1 py-2 text-sm font-medium"
                                        :class="showLogin ? 'bg-medical-blue text-white' : ''"
                                    >
                                        تسجيل الدخول
                                    </button>
                                    <button
                                        @click="showLogin = false"
                                        class="flex-1 py-2 text-sm font-medium"
                                        :class="!showLogin ? 'bg-medical-blue text-white' : ''"
                                    >
                                        حساب جديد
                                    </button>
                                </div>

                                <form x-show="showLogin" @submit.prevent="loggedIn = true" class="space-y-5">
                                    <x-ui.input
                                        label="البريد الإلكتروني أو رقم الهاتف"
                                        name="email"
                                        placeholder="example@email.com"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-mail width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <x-ui.input
                                        label="كلمة المرور"
                                        name="password"
                                        type="password"
                                        placeholder="••••••••"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-lock width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <div class="flex items-center justify-between">
                                        <label class="flex items-center gap-2 text-sm">
                                            <input type="checkbox" class="rounded" />
                                            <span class="text-gray-600 dark:text-gray-400">تذكرني</span>
                                        </label>
                                        <a href="#" class="text-sm text-medical-blue hover:underline">
                                            نسيت كلمة المرور؟
                                        </a>
                                    </div>
                                    <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                                        <x-slot:leftIcon><x-lucide-log-in width="18" height="18" /></x-slot:leftIcon>
                                        تسجيل الدخول
                                    </x-ui.button>
                                </form>

                                <form x-show="!showLogin" x-cloak @submit.prevent class="space-y-5">
                                    <x-ui.input
                                        label="الاسم الكامل"
                                        name="name"
                                        placeholder="أدخلي اسمك"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-user width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <x-ui.input
                                        label="رقم الهاتف"
                                        name="phone"
                                        type="tel"
                                        placeholder="01xxxxxxxxx"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-phone width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <x-ui.input
                                        label="البريد الإلكتروني"
                                        name="email"
                                        type="email"
                                        placeholder="example@email.com"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-mail width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <x-ui.input
                                        label="كلمة المرور"
                                        name="password"
                                        type="password"
                                        placeholder="••••••••"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-lock width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <x-ui.input
                                        label="رقم الملف (إن وجد)"
                                        name="fileNumber"
                                        placeholder="P2024XXXXX"
                                    >
                                        <x-slot:leftIcon><x-lucide-file-text width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>
                                    <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                                        إنشاء حساب
                                    </x-ui.button>
                                </form>

                                <p class="text-center text-sm text-gray-500 mt-6">
                                    بالتسجيل، أوافق على
                                    <a href="/terms" class="text-medical-blue hover:underline">الشروط والأحكام</a>
                                    و
                                    <a href="/privacy" class="text-medical-blue hover:underline">سياسة الخصوصية</a>
                                </p>
                            </x-ui.card-content>
                        </x-ui.card>
                    </div>
                </div>
            </section>

            <x-layout.footer />
            <x-whatsapp-button />
        </main>

        {{-- Demo patient dashboard --}}
        <main x-show="loggedIn" x-cloak class="min-h-screen bg-gray-50 dark:bg-gray-900" dir="rtl">
            <x-layout.header />

            <section class="pt-32 pb-16">
                <div class="container-custom">
                    {{-- Welcome --}}
                    <div class="bg-gradient-to-r from-medical-blue to-medical-blue-dark rounded-2xl p-8 text-white mb-8">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold">
                                س
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold">مرحباً سارة</h1>
                                <p class="text-white/80">آخر زيارة: 15 يناير 2024</p>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        @foreach([
                            ['label' => 'حجز موعد', 'icon' => 'lucide-calendar', 'href' => '/booking', 'color' => 'bg-blue-500'],
                            ['label' => 'السجل الطبي', 'icon' => 'lucide-file-text', 'href' => '#records', 'color' => 'bg-green-500'],
                            ['label' => 'متابعة الحمل', 'icon' => 'lucide-baby', 'href' => '#pregnancy', 'color' => 'bg-pink-500'],
                            ['label' => 'رسالة للطبيب', 'icon' => 'lucide-message-square', 'href' => '#messages', 'color' => 'bg-purple-500'],
                        ] as $action)
                            <a
                                href="{{ $action['href'] }}"
                                class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md hover:shadow-lg transition-shadow flex flex-col items-center gap-3"
                            >
                                <div class="w-12 h-12 rounded-xl {{ $action['color'] }} flex items-center justify-center">
                                    <x-dynamic-component :component="$action['icon']" width="24" height="24" class="text-white" />
                                </div>
                                <span class="font-medium text-gray-800 dark:text-white">{{ $action['label'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="grid lg:grid-cols-3 gap-8">
                        {{-- Main Content --}}
                        <div class="lg:col-span-2 space-y-6">
                            {{-- Upcoming Appointments --}}
                            <x-ui.card>
                                <x-ui.card-header class="flex justify-between items-center">
                                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">المواعيد القادمة</h2>
                                    <a href="/booking" class="text-medical-blue text-sm hover:underline">
                                        حجز جديد
                                    </a>
                                </x-ui.card-header>
                                <x-ui.card-content>
                                    <div class="space-y-4">
                                        @foreach([
                                            ['date' => '20 يناير 2024', 'time' => '10:00 ص', 'service' => 'متابعة حمل', 'branch' => 'فرع الدقي'],
                                            ['date' => '27 يناير 2024', 'time' => '11:30 ص', 'service' => 'سونار 4D', 'branch' => 'فرع الدقي'],
                                        ] as $appointment)
                                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-12 h-12 rounded-xl bg-medical-blue/10 flex items-center justify-center">
                                                        <x-lucide-calendar width="24" height="24" class="text-medical-blue" />
                                                    </div>
                                                    <div>
                                                        <p class="font-medium text-gray-800 dark:text-white">{{ $appointment['service'] }}</p>
                                                        <p class="text-sm text-gray-500">{{ $appointment['branch'] }}</p>
                                                    </div>
                                                </div>
                                                <div class="text-left">
                                                    <p class="font-medium text-gray-800 dark:text-white">{{ $appointment['date'] }}</p>
                                                    <p class="text-sm text-gray-500">{{ $appointment['time'] }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </x-ui.card-content>
                            </x-ui.card>

                            {{-- Pregnancy Tracking (Demo) --}}
                            <x-ui.card>
                                <x-ui.card-header class="flex justify-between items-center">
                                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">متابعة الحمل</h2>
                                    <span class="px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-sm">الأسبوع 24</span>
                                </x-ui.card-header>
                                <x-ui.card-content>
                                    <div class="text-center mb-6">
                                        <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-pink-100 flex items-center justify-center">
                                            <x-lucide-baby width="64" height="64" class="text-pink-500" />
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-800 dark:text-white">طفلك الآن بحجم ثمرة الذرة!</h3>
                                        <p class="text-gray-500">الوزن التقريبي: 600 جرام</p>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4 mb-6">
                                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                            <p class="text-2xl font-bold text-medical-blue">24</p>
                                            <p class="text-xs text-gray-500">أسبوع</p>
                                        </div>
                                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                            <p class="text-2xl font-bold text-pink-500">112</p>
                                            <p class="text-xs text-gray-500">يوم متبقي</p>
                                        </div>
                                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                            <p class="text-2xl font-bold text-green-500">60%</p>
                                            <p class="text-xs text-gray-500">اكتمل</p>
                                        </div>
                                    </div>
                                    <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full w-3/5 bg-gradient-to-r from-pink-500 to-medical-blue rounded-full"></div>
                                    </div>
                                </x-ui.card-content>
                            </x-ui.card>

                            {{-- Medical Records --}}
                            <x-ui.card>
                                <x-ui.card-header>
                                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">السجل الطبي</h2>
                                </x-ui.card-header>
                                <x-ui.card-content>
                                    <div class="space-y-3">
                                        @foreach([
                                            ['type' => 'تحاليل', 'name' => 'تحليل CBC', 'date' => '10 يناير 2024'],
                                            ['type' => 'سونار', 'name' => 'سونار الأسبوع 20', 'date' => '5 يناير 2024'],
                                            ['type' => 'وصفة', 'name' => 'فيتامينات الحمل', 'date' => '1 يناير 2024'],
                                            ['type' => 'تقرير', 'name' => 'تقرير المتابعة', 'date' => '25 ديسمبر 2023'],
                                        ] as $record)
                                            <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-gray-700 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer">
                                                <div class="flex items-center gap-3">
                                                    <x-lucide-file-text width="20" height="20" class="text-medical-blue" />
                                                    <div>
                                                        <p class="font-medium text-gray-800 dark:text-white">{{ $record['name'] }}</p>
                                                        <p class="text-xs text-gray-500">{{ $record['type'] }} - {{ $record['date'] }}</p>
                                                    </div>
                                                </div>
                                                <button class="text-medical-blue text-sm hover:underline">عرض</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </x-ui.card-content>
                            </x-ui.card>
                        </div>

                        {{-- Sidebar --}}
                        <div class="space-y-6">
                            {{-- Profile Card --}}
                            <x-ui.card>
                                <x-ui.card-content class="p-6">
                                    <div class="text-center">
                                        <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-medical-blue/10 flex items-center justify-center text-3xl font-bold text-medical-blue">
                                            س
                                        </div>
                                        <h3 class="font-bold text-gray-800 dark:text-white">سارة أحمد</h3>
                                        <p class="text-sm text-gray-500 mb-4">رقم الملف: P2024001</p>
                                        <div class="text-left space-y-2 text-sm">
                                            <p class="text-gray-600 dark:text-gray-400">📱 01012345678</p>
                                            <p class="text-gray-600 dark:text-gray-400">✉️ sara@email.com</p>
                                        </div>
                                    </div>
                                </x-ui.card-content>
                            </x-ui.card>

                            {{-- Notifications --}}
                            <x-ui.card>
                                <x-ui.card-header>
                                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                                        <x-lucide-bell width="18" height="18" />
                                        الإشعارات
                                    </h3>
                                </x-ui.card-header>
                                <x-ui.card-content>
                                    <div class="space-y-3">
                                        <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                            <p class="text-sm text-gray-700 dark:text-gray-300">تذكير: موعدك غداً الساعة 10 صباحاً</p>
                                            <p class="text-xs text-gray-500 mt-1">منذ ساعة</p>
                                        </div>
                                        <div class="p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                            <p class="text-sm text-gray-700 dark:text-gray-300">نتائج تحاليلك جاهزة للمراجعة</p>
                                            <p class="text-xs text-gray-500 mt-1">منذ 3 ساعات</p>
                                        </div>
                                    </div>
                                </x-ui.card-content>
                            </x-ui.card>

                            {{-- Quick Links --}}
                            <x-ui.card>
                                <x-ui.card-content class="p-4">
                                    <div class="space-y-2">
                                        <a href="#" class="flex items-center gap-3 p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg">
                                            <x-lucide-settings width="18" height="18" class="text-gray-500" />
                                            <span class="text-gray-700 dark:text-gray-300">إعدادات الحساب</span>
                                        </a>
                                        <a href="#" class="flex items-center gap-3 p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg">
                                            <x-lucide-lock width="18" height="18" class="text-gray-500" />
                                            <span class="text-gray-700 dark:text-gray-300">تغيير كلمة المرور</span>
                                        </a>
                                        <button
                                            @click="loggedIn = false"
                                            class="w-full flex items-center gap-3 p-3 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg text-red-500"
                                        >
                                            <x-lucide-log-in width="18" height="18" />
                                            <span>تسجيل الخروج</span>
                                        </button>
                                    </div>
                                </x-ui.card-content>
                            </x-ui.card>
                        </div>
                    </div>
                </div>
            </section>

            <x-layout.footer />
            <x-whatsapp-button />
        </main>
    </div>
</x-layouts.app>
