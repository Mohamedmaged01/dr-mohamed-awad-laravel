<section class="section-padding bg-gray-50 dark:bg-gray-900" dir="rtl">
    <div class="container-custom">
        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-medical-blue dark:text-light-gold font-semibold mb-4">خدماتنا الطبية</span>
            <h2 class="heading-primary mb-6">نقدم أفضل الخدمات الطبية المتخصصة</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg">
                نقدم مجموعة شاملة من الخدمات الطبية المتخصصة في مجالات النساء والتوليد وعلاج العقم وجراحات المناظير بأحدث التقنيات العالمية.
            </p>
        </div>

        {{-- Services Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($categories as $category)
                @php $cfg = config('clinic.service_categories.' . $category->slug); @endphp
                <x-ui.card hover class="group overflow-hidden">
                    <x-ui.card-content class="p-0">
                        {{-- Icon Header --}}
                        <div class="bg-gradient-to-r {{ $cfg['color'] }} p-6">
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-4">
                                <x-dynamic-component :component="$cfg['icon']" width="32" height="32" class="text-white" />
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ $category->name_ar }}</h3>
                        </div>

                        {{-- Content --}}
                        <div class="p-6">
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                                {{ $cfg['home_description'] }}
                            </p>

                            {{-- Features --}}
                            <ul class="space-y-2 mb-6">
                                @foreach($cfg['home_features'] as $feature)
                                    <li class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-medical-blue"></span>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Link --}}
                            <a href="/services/{{ $category->slug }}">
                                <x-ui.button variant="ghost" class="w-full group-hover:bg-medical-blue group-hover:text-white transition-all">
                                    <x-slot:rightIcon><x-lucide-arrow-left width="18" height="18" /></x-slot:rightIcon>
                                    اعرف المزيد
                                </x-ui.button>
                            </a>
                        </div>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="text-center mt-12">
            <a href="/services">
                <x-ui.button variant="primary" size="lg">
                    <x-slot:rightIcon><x-lucide-arrow-left width="20" height="20" /></x-slot:rightIcon>
                    عرض جميع الخدمات
                </x-ui.button>
            </a>
        </div>
    </div>
</section>
