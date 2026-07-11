<section class="section-padding" dir="rtl">
    <div class="container-custom">
        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-medical-blue dark:text-light-gold font-semibold mb-4">الأسئلة الشائعة</span>
            <h2 class="heading-primary mb-6">أسئلة متكررة</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg">
                إجابات على أكثر الأسئلة شيوعاً حول خدماتنا وعلاجاتنا
            </p>
        </div>

        {{-- FAQ Accordion (first item open by default, like the source) --}}
        <div class="max-w-3xl mx-auto space-y-4" x-data="{ open: 0 }">
            @foreach($faqs as $index => $faq)
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-all duration-300"
                    :class="open === {{ $index }} && 'ring-2 ring-medical-blue'"
                >
                    <button
                        @click="open = open === {{ $index }} ? null : {{ $index }}"
                        class="w-full flex items-center justify-between p-6 text-start"
                    >
                        <div class="flex items-center gap-4">
                            <div
                                class="w-10 h-10 rounded-full flex items-center justify-center transition-colors"
                                :class="open === {{ $index }} ? 'bg-medical-blue text-white' : 'bg-gray-100 dark:bg-gray-700 text-medical-blue'"
                            >
                                <x-lucide-help-circle width="20" height="20" />
                            </div>
                            <h3 class="font-semibold text-gray-800 dark:text-white">
                                {{ $faq->title_ar }}
                            </h3>
                        </div>
                        <x-lucide-chevron-down
                            width="24"
                            height="24"
                            class="text-gray-400 transition-transform duration-300 flex-shrink-0"
                            ::class="open === {{ $index }} && 'rotate-180 text-medical-blue'"
                        />
                    </button>
                    <div
                        class="overflow-hidden transition-all duration-300"
                        :class="open === {{ $index }} ? 'max-h-96' : 'max-h-0'"
                    >
                        <div class="px-6 pb-6 pt-0">
                            <div class="ps-14">
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                                    {{ $faq->content_ar }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="text-center mt-12">
            <p class="text-gray-600 dark:text-gray-400 mb-4">لم تجدي إجابة سؤالك؟</p>
            <a
                href="https://wa.me/201234567890"
                class="inline-flex items-center gap-2 text-medical-blue dark:text-light-gold font-semibold hover:underline"
            >
                تواصلي معنا عبر الواتساب
            </a>
        </div>
    </div>
</section>
