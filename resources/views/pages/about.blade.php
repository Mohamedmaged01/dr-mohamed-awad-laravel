@php
    $qualifications = [
        'بكالوريوس الطب والجراحة - جامعة القاهرة',
        'ماجستير أمراض النساء والتوليد - جامعة القاهرة',
        'دكتوراه أمراض النساء والتوليد - جامعة القاهرة',
        'زمالة الكلية الملكية البريطانية للنساء والتوليد (MRCOG)',
        'دبلوم الموجات فوق الصوتية في النساء والتوليد',
        'دبلوم جراحات المناظير المتقدمة',
    ];

    $experience = [
        'استشاري النساء والتوليد بمستشفى القصر العيني',
        'استشاري الحقن المجهري بمركز الخصوبة الدولي',
        'استشاري جراحات المناظير بالمستشفيات الخاصة',
        'محاضر في الجمعية المصرية للخصوبة',
        'مدرب معتمد في جراحات المناظير',
    ];

    $memberships = [
        'الجمعية الأوروبية للتناسل البشري والأجنة (ESHRE)',
        'الجمعية الأمريكية للطب التناسلي (ASRM)',
        'الكلية الملكية البريطانية للنساء والتوليد (RCOG)',
        'الجمعية المصرية لأمراض النساء والتوليد',
        'الجمعية المصرية للخصوبة',
        'الجمعية العربية للطب التناسلي',
    ];

    $achievements = [
        ['value' => '20+', 'label' => 'سنة خبرة'],
        ['value' => '15000+', 'label' => 'عملية ناجحة'],
        ['value' => '70%', 'label' => 'نسبة نجاح الحقن'],
        ['value' => '25000+', 'label' => 'مريضة سعيدة'],
    ];

    $whyUs = [
        ['icon' => 'lucide-award', 'title' => 'خبرة واسعة', 'desc' => 'أكثر من 20 عاماً من الخبرة في المجال الطبي'],
        ['icon' => 'lucide-users', 'title' => 'فريق متكامل', 'desc' => 'فريق طبي متخصص على أعلى مستوى'],
        ['icon' => 'lucide-heart', 'title' => 'رعاية شخصية', 'desc' => 'متابعة شخصية لكل حالة بعناية فائقة'],
        ['icon' => 'lucide-calendar', 'title' => 'مواعيد مرنة', 'desc' => 'مواعيد متاحة طوال أيام الأسبوع'],
    ];
@endphp

<x-layouts.app>
    <main class="min-h-screen" dir="rtl">
        <x-layout.header />

        {{-- Hero Section --}}
        <section class="pt-32 pb-16 gradient-medical">
            <div class="container-custom">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="text-white">
                        <h1 class="text-4xl md:text-5xl font-bold mb-6">د. محمد عوض</h1>
                        <p class="text-xl text-light-gold mb-4">
                            استشاري النساء والتوليد والحقن المجهري وجراحات المناظير
                        </p>
                        <p class="text-white/80 text-lg leading-relaxed mb-8">
                            خبرة تزيد عن 20 عاماً في مجال النساء والتوليد وعلاج العقم. حاصل على درجة الدكتوراه من جامعة القاهرة وزمالة الكلية الملكية البريطانية.
                        </p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($achievements as $item)
                                <div class="text-center p-4 bg-white/10 rounded-xl backdrop-blur-sm">
                                    <div class="text-2xl md:text-3xl font-bold text-light-gold">{{ $item['value'] }}</div>
                                    <div class="text-sm text-white/70">{{ $item['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="hidden lg:block">
                        <div class="relative">
                            <div class="aspect-square rounded-3xl overflow-hidden border-8 border-white/20 shadow-2xl">
                                <img
                                    src="/images/dr-mohamed-awad.jpg"
                                    alt="Dr. Mohamed Awad"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div class="absolute -bottom-4 -right-4 bg-light-gold text-white rounded-2xl p-4 shadow-xl">
                                <div class="flex items-center gap-2">
                                    <x-lucide-star width="20" height="20" fill="white" />
                                    <span class="font-bold">4.9</span>
                                </div>
                                <p class="text-sm">تقييم المرضى</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Qualifications --}}
        <section class="py-16">
            <div class="container-custom">
                <div class="grid lg:grid-cols-2 gap-12">
                    {{-- Qualifications --}}
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-xl bg-medical-blue/10 flex items-center justify-center">
                                <x-lucide-graduation-cap width="24" height="24" class="text-medical-blue" />
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">المؤهلات العلمية</h2>
                        </div>
                        <ul class="space-y-3">
                            @foreach($qualifications as $item)
                                <li class="flex items-start gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                                    <x-lucide-check-circle width="20" height="20" class="text-green-500 flex-shrink-0 mt-0.5" />
                                    <span class="text-gray-700 dark:text-gray-300">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Experience --}}
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-xl bg-light-gold/10 flex items-center justify-center">
                                <x-lucide-building width="24" height="24" class="text-light-gold" />
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">الخبرات المهنية</h2>
                        </div>
                        <ul class="space-y-3">
                            @foreach($experience as $item)
                                <li class="flex items-start gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                                    <x-lucide-award width="20" height="20" class="text-light-gold flex-shrink-0 mt-0.5" />
                                    <span class="text-gray-700 dark:text-gray-300">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- Memberships --}}
        <section class="py-16 bg-gray-50 dark:bg-gray-900">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <div class="w-16 h-16 rounded-full bg-medical-blue/10 flex items-center justify-center mx-auto mb-4">
                        <x-lucide-globe width="32" height="32" class="text-medical-blue" />
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">العضويات الدولية والمحلية</h2>
                    <p class="text-gray-600 dark:text-gray-400">عضوية فعالة في أهم الجمعيات الطبية العالمية والمحلية</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($memberships as $item)
                        <div class="flex items-center gap-4 p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-medical-blue to-light-gold flex items-center justify-center text-white">
                                <x-lucide-award width="20" height="20" />
                            </div>
                            <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $item }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Why Choose Us --}}
        <section class="py-16">
            <div class="container-custom">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">لماذا تختارين د. محمد عوض؟</h2>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($whyUs as $item)
                        <div class="text-center p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md">
                            <div class="w-16 h-16 rounded-full bg-medical-blue/10 flex items-center justify-center mx-auto mb-4">
                                <x-dynamic-component :component="$item['icon']" width="28" height="28" class="text-medical-blue" />
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">{{ $item['title'] }}</h3>
                            <p class="text-gray-600 dark:text-gray-400">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="py-16 gradient-medical">
            <div class="container-custom text-center text-white">
                <h2 class="text-3xl font-bold mb-4">احجزي موعدك الآن</h2>
                <p class="text-white/80 text-lg mb-8 max-w-2xl mx-auto">
                    نحن هنا لمساعدتك في رحلتك نحو الأمومة أو للعناية بصحتك النسائية
                </p>
                <a
                    href="/booking"
                    class="inline-flex items-center gap-2 bg-light-gold text-white px-8 py-4 rounded-lg font-semibold hover:bg-light-gold-light transition-colors text-lg"
                >
                    <x-lucide-calendar width="20" height="20" />
                    احجزي موعد
                </a>
            </div>
        </section>

        <x-layout.footer />
        <x-whatsapp-button />
    </main>
</x-layouts.app>
