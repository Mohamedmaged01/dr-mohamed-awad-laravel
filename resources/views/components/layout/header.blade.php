@php
    $navigation = [
        ['name' => 'الرئيسية', 'href' => '/'],
        ['name' => 'عن الدكتور', 'href' => '/about'],
        ['name' => 'الخدمات', 'href' => '/services'],
        ['name' => 'فيديوهات', 'href' => '/videos'],
        ['name' => 'المدونة', 'href' => '/blog'],
        ['name' => 'تواصل معنا', 'href' => '/contact'],
    ];
    $current = request()->path() === '/' ? '/' : '/' . request()->path();

    // Button base classes (mirrors the React Button component's base + sm size)
    $btnBase = 'inline-flex items-center justify-center font-semibold rounded-lg transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed px-3 py-1.5 text-sm gap-1.5';
@endphp

<header
    x-data="{
        scrolled: window.scrollY > 50,
        menuOpen: false,
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        }
    }"
    @scroll.window="scrolled = window.scrollY > 50"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
    :class="scrolled ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-md shadow-lg' : 'bg-transparent'"
    dir="rtl"
>
    {{-- Top Bar --}}
    <div class="hidden md:block bg-medical-blue text-white py-2">
        <div class="container-custom flex justify-between items-center text-sm">
            <div class="flex items-center gap-4">
                <a href="tel:+201234567890" class="flex items-center gap-2 hover:text-light-gold transition-colors">
                    <x-lucide-phone width="14" height="14" />
                    <span>+20 123 456 7890</span>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <span>السبت - الخميس: 9 ص - 9 م</span>
            </div>
        </div>
    </div>

    {{-- Main Navigation --}}
    <div class="container-custom">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full border-2 border-white shadow-md overflow-hidden bg-white">
                    <img src="/images/dr-mohamed-awad.jpg" alt="Dr. Mohamed Awad" class="w-full h-full object-cover" />
                </div>
                <div :class="scrolled ? 'text-gray-800 dark:text-white' : 'text-white'">
                    <h1 class="font-bold text-lg leading-tight">د. محمد عوض</h1>
                    <p class="text-xs opacity-80">استشاري النساء والتوليد</p>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-8">
                @foreach($navigation as $item)
                    @if($current === $item['href'])
                        <a href="{{ $item['href'] }}" class="font-medium transition-colors relative py-2 text-light-gold">
                            {{ $item['name'] }}
                            <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-light-gold rounded-full"></span>
                        </a>
                    @else
                        <a
                            href="{{ $item['href'] }}"
                            class="font-medium transition-colors relative py-2"
                            :class="scrolled ? 'text-gray-700 dark:text-gray-200 hover:text-medical-blue dark:hover:text-light-gold' : 'text-white/90 hover:text-white'"
                        >{{ $item['name'] }}</a>
                    @endif
                @endforeach
            </nav>

            {{-- Action Buttons --}}
            <div class="hidden lg:flex items-center gap-3">
                <button
                    @click="toggleTheme()"
                    class="p-2 rounded-lg transition-colors"
                    :class="scrolled ? 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-white/80 hover:text-white hover:bg-white/10'"
                    :aria-label="dark ? 'Light mode' : 'Dark mode'"
                >
                    <x-lucide-sun width="20" height="20" x-show="dark" x-cloak />
                    <x-lucide-moon width="20" height="20" x-show="!dark" />
                </button>

                <a href="/patient-portal">
                    <button
                        type="button"
                        class="{{ $btnBase }} border-2 focus:ring-medical-blue"
                        :class="scrolled
                            ? 'border-medical-blue text-medical-blue hover:bg-medical-blue hover:text-white'
                            : 'border-white/50 text-white hover:bg-white hover:text-medical-blue'"
                    >
                        <x-lucide-user width="18" height="18" />
                        بوابة المريضات
                    </button>
                </a>

                <a href="/booking">
                    <x-ui.button variant="gold" size="sm">
                        <x-lucide-calendar width="18" height="18" />
                        احجز موعد
                    </x-ui.button>
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button
                @click="menuOpen = !menuOpen"
                class="lg:hidden p-2 rounded-lg"
                :class="scrolled ? 'text-gray-600 dark:text-gray-300' : 'text-white'"
            >
                <x-lucide-x width="24" height="24" x-show="menuOpen" x-cloak />
                <x-lucide-menu width="24" height="24" x-show="!menuOpen" />
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="menuOpen" x-cloak class="lg:hidden bg-white dark:bg-gray-900 border-t dark:border-gray-800 shadow-lg">
        <div class="container-custom py-4">
            <nav class="flex flex-col gap-2">
                @foreach($navigation as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @click="menuOpen = false"
                        class="px-4 py-3 rounded-lg font-medium transition-colors {{ $current === $item['href'] ? 'bg-medical-blue text-white' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800' }}"
                    >{{ $item['name'] }}</a>
                @endforeach
                <hr class="my-2 border-gray-200 dark:border-gray-700" />
                <a
                    href="/patient-portal"
                    @click="menuOpen = false"
                    class="px-4 py-3 rounded-lg font-medium text-medical-blue dark:text-light-gold"
                >بوابة المريضات</a>
                <a href="/booking" @click="menuOpen = false">
                    <x-ui.button variant="gold" class="w-full mt-2">
                        <x-lucide-calendar width="18" height="18" />
                        احجز موعد
                    </x-ui.button>
                </a>
                <div class="flex items-center justify-between mt-4 px-4">
                    <button
                        @click="toggleTheme()"
                        class="flex items-center gap-2 text-gray-600 dark:text-gray-300"
                    >
                        <x-lucide-sun width="20" height="20" x-show="dark" x-cloak />
                        <x-lucide-moon width="20" height="20" x-show="!dark" />
                        <span x-text="dark ? 'الوضع النهاري' : 'الوضع الليلي'"></span>
                    </button>
                </div>
            </nav>
        </div>
    </div>
</header>
