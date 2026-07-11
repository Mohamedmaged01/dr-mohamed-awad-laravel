<section class="section-padding bg-gradient-to-br from-soft-pink to-white dark:from-gray-800 dark:to-gray-900" dir="rtl">
    <div class="container-custom">
        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-medical-blue dark:text-light-gold font-semibold mb-4">آراء المريضات</span>
            <h2 class="heading-primary mb-6">قصص نجاح ملهمة</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg">
                آلاف السيدات حققن حلمهن بالأمومة وتغلبن على التحديات الصحية بفضل الله ثم بفضل خبرتنا ورعايتنا المتميزة.
            </p>
        </div>

        {{-- Testimonials Slider --}}
        <div class="relative max-w-4xl mx-auto" x-data="{ i: 0, n: {{ $testimonials->count() }} }">
            {{-- Navigation Buttons (RTL: start button advances, matching the source) --}}
            <button
                @click="i = (i + 1) % n"
                class="absolute top-1/2 -translate-y-1/2 -start-4 md:-start-12 z-10 w-12 h-12 rounded-full bg-white dark:bg-gray-800 shadow-lg flex items-center justify-center text-medical-blue hover:bg-medical-blue hover:text-white transition-colors"
            >
                <x-lucide-chevron-right width="24" height="24" />
            </button>
            <button
                @click="i = (i - 1 + n) % n"
                class="absolute top-1/2 -translate-y-1/2 -end-4 md:-end-12 z-10 w-12 h-12 rounded-full bg-white dark:bg-gray-800 shadow-lg flex items-center justify-center text-medical-blue hover:bg-medical-blue hover:text-white transition-colors"
            >
                <x-lucide-chevron-left width="24" height="24" />
            </button>

            {{-- Main Testimonial (all slides rendered; Alpine toggles visibility) --}}
            @foreach($testimonials as $index => $testimonial)
                <div x-show="i === {{ $index }}" @if($index > 0) x-cloak @endif>
                    <x-ui.card class="overflow-hidden">
                        <x-ui.card-content class="p-8 md:p-12">
                            <x-lucide-quote width="48" height="48" class="text-medical-blue/20 mb-6" />

                            <p class="text-xl md:text-2xl text-gray-700 dark:text-gray-300 leading-relaxed mb-8">
                                {{ $testimonial->content_ar }}
                            </p>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-medical-blue to-light-gold flex items-center justify-center text-white font-bold text-xl">
                                        {{ mb_substr($testimonial->patient_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 dark:text-white">
                                            {{ $testimonial->patient_name }}
                                        </h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $testimonial->title_en }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <div class="flex items-center gap-1 mb-1">
                                        @for($s = 0; $s < $testimonial->rating; $s++)
                                            <x-lucide-star width="18" height="18" class="text-yellow-400 fill-yellow-400" />
                                        @endfor
                                    </div>
                                    <span class="text-sm text-medical-blue dark:text-light-gold font-medium">
                                        {{ $testimonial->title_ar }}
                                    </span>
                                </div>
                            </div>
                        </x-ui.card-content>
                    </x-ui.card>
                </div>
            @endforeach

            {{-- Dots Navigation --}}
            <div class="flex justify-center gap-2 mt-8">
                @foreach($testimonials as $index => $testimonial)
                    <button
                        @click="i = {{ $index }}"
                        class="w-3 h-3 rounded-full transition-all"
                        :class="i === {{ $index }} ? 'bg-medical-blue w-8' : 'bg-gray-300 dark:bg-gray-600 hover:bg-gray-400'"
                    ></button>
                @endforeach
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16">
            @foreach($testimonialStats as $stat)
                <div class="text-center p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-md">
                    <div class="text-3xl md:text-4xl font-bold text-medical-blue dark:text-light-gold mb-2">
                        {{ $stat['value'] }}
                    </div>
                    <div class="text-gray-600 dark:text-gray-400">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
