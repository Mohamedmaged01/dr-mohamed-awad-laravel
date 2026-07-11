<x-layouts.app>
    <main class="min-h-screen" dir="rtl">
        <x-layout.header />

        {{-- Hero Section --}}
        <section class="pt-32 pb-16 gradient-medical">
            <div class="container-custom text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">خدماتنا الطبية</h1>
                <p class="text-xl text-white/80 max-w-3xl mx-auto">
                    نقدم مجموعة شاملة من الخدمات الطبية المتخصصة في مجالات النساء والتوليد وعلاج العقم وجراحات المناظير
                </p>
            </div>
        </section>

        {{-- Services Grid --}}
        <section class="py-16">
            <div class="container-custom">
                <div class="space-y-16">
                    @foreach($categories as $index => $category)
                        @php $cfg = config('clinic.service_categories.' . $category->slug); @endphp
                        <div class="grid lg:grid-cols-2 gap-12 items-center {{ $index % 2 === 1 ? 'lg:flex-row-reverse' : '' }}">
                            <div class="{{ $index % 2 === 1 ? 'lg:order-2' : '' }}">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-r {{ $cfg['color'] }} flex items-center justify-center mb-6">
                                    <x-dynamic-component :component="$cfg['icon']" width="32" height="32" class="text-white" />
                                </div>
                                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">
                                    {{ $category->name_ar }}
                                </h2>
                                <p class="text-gray-600 dark:text-gray-400 text-lg mb-6 leading-relaxed">
                                    {{ $category->description_ar }}
                                </p>
                                <ul class="space-y-3 mb-8">
                                    @foreach($cfg['page_features'] as $feature)
                                        <li class="flex items-center gap-3">
                                            <x-lucide-check-circle width="20" height="20" class="text-green-500 flex-shrink-0" />
                                            <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <a
                                    href="/booking"
                                    class="inline-flex items-center gap-2 bg-medical-blue text-white px-6 py-3 rounded-lg font-semibold hover:bg-medical-blue-dark transition-colors"
                                >
                                    احجزي موعد الآن
                                    <x-lucide-arrow-left width="18" height="18" />
                                </a>
                            </div>
                            <div class="{{ $index % 2 === 1 ? 'lg:order-1' : '' }}">
                                <div class="relative aspect-square rounded-3xl overflow-hidden shadow-2xl">
                                    <img
                                        src="{{ $category->image_url }}"
                                        alt="{{ $category->name_ar }}"
                                        class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
                                    />
                                    <div class="absolute inset-0 bg-gradient-to-br {{ $cfg['color'] }} opacity-20"></div>
                                    <div class="absolute top-6 right-6 bg-white/90 backdrop-blur-sm p-4 rounded-2xl shadow-lg">
                                        <x-dynamic-component :component="$cfg['icon']" width="32" height="32" class="text-medical-blue" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA Section --}}
        <section class="py-16 bg-gray-50 dark:bg-gray-900">
            <div class="container-custom text-center">
                <x-lucide-heart width="48" height="48" class="mx-auto text-pink-500 mb-6" />
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">هل لديكِ استفسار؟</h2>
                <p class="text-gray-600 dark:text-gray-400 text-lg mb-8 max-w-2xl mx-auto">
                    فريقنا الطبي جاهز للرد على جميع استفساراتك ومساعدتك في اختيار العلاج المناسب
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a
                        href="/booking"
                        class="bg-medical-blue text-white px-8 py-4 rounded-lg font-semibold hover:bg-medical-blue-dark transition-colors"
                    >
                        احجزي موعد
                    </a>
                    <a
                        href="https://wa.me/201234567890"
                        class="bg-green-500 text-white px-8 py-4 rounded-lg font-semibold hover:bg-green-600 transition-colors"
                    >
                        تواصلي عبر واتساب
                    </a>
                </div>
            </div>
        </section>

        <x-layout.footer />
        <x-whatsapp-button />
    </main>
</x-layouts.app>
