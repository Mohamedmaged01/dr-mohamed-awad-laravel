@php
    $timeSlots = [
        '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '14:00', '14:30', '15:00', '15:30',
        '16:00', '16:30', '17:00', '17:30', '18:00', '18:30',
        '19:00', '19:30', '20:00', '20:30',
    ];

    $branchOptions = $branches->map(fn ($b) => [
        'value' => $b->id,
        'label' => $b->name_ar,
        'address' => $b->address_ar,
    ])->values();

    $serviceOptions = $services->map(fn ($s) => [
        'value' => $s->id,
        'label' => $s->name_ar,
        'price' => (int) $s->price,
    ])->values();
@endphp

<x-layouts.app>
    <main
        class="min-h-screen"
        dir="rtl"
        x-data="{
            step: 1,
            submitting: false,
            done: false,
            branches: {{ Js::from($branchOptions) }},
            services: {{ Js::from($serviceOptions) }},
            f: { branch: '', service: '', date: '', time: '', name: '', phone: '', email: '', notes: '' },
            get selBranch() { return this.branches.find(b => b.value === this.f.branch) },
            get selService() { return this.services.find(s => s.value === this.f.service) },
            async submit() {
                this.submitting = true;
                await window.api('/api/appointments', { ...this.f });
                this.submitting = false;
                this.done = true;
            },
            reset() {
                this.done = false;
                this.step = 1;
                this.f = { branch: '', service: '', date: '', time: '', name: '', phone: '', email: '', notes: '' };
            }
        }"
    >
        <x-layout.header />

        {{-- Success screen (replaces the whole page body, like the source) --}}
        <template x-if="done">
            <section class="pt-32 pb-16 min-h-[80vh] flex items-center">
                <div class="container-custom">
                    <x-ui.card class="max-w-2xl mx-auto text-center">
                        <x-ui.card-content class="py-16">
                            <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                                <x-lucide-check-circle width="56" height="56" class="text-green-500" />
                            </div>
                            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">
                                تم استلام طلب الحجز بنجاح!
                            </h2>
                            <p class="text-gray-600 dark:text-gray-400 text-lg mb-6">
                                شكراً لك، سيتواصل معك فريقنا خلال ساعات العمل لتأكيد موعدك.
                            </p>
                            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 mb-8 text-start">
                                <h3 class="font-bold text-gray-800 dark:text-white mb-4">تفاصيل الحجز:</h3>
                                <div class="space-y-2 text-gray-600 dark:text-gray-400">
                                    <p><strong>الفرع:</strong> <span x-text="selBranch?.label"></span></p>
                                    <p><strong>الخدمة:</strong> <span x-text="selService?.label"></span></p>
                                    <p><strong>التاريخ:</strong> <span x-text="f.date"></span></p>
                                    <p><strong>الوقت:</strong> <span x-text="f.time"></span></p>
                                    <p><strong>الاسم:</strong> <span x-text="f.name"></span></p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <x-ui.button variant="primary" @click="reset()">
                                    حجز موعد آخر
                                </x-ui.button>
                                <a href="/">
                                    <x-ui.button variant="outline">
                                        العودة للرئيسية
                                    </x-ui.button>
                                </a>
                            </div>
                        </x-ui.card-content>
                    </x-ui.card>
                </div>
            </section>
        </template>

        <div x-show="!done">
            {{-- Hero --}}
            <section class="pt-32 pb-8 gradient-medical">
                <div class="container-custom text-center text-white">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">احجز موعدك</h1>
                    <p class="text-xl text-white/80">
                        احجزي موعدك بسهولة في خطوات بسيطة
                    </p>
                </div>
            </section>

            {{-- Progress Steps --}}
            <section class="py-8 bg-white dark:bg-gray-800 shadow-sm sticky top-20 z-30">
                <div class="container-custom">
                    <div class="flex justify-center items-center gap-4">
                        @foreach([1, 2, 3] as $s)
                            <div class="flex items-center gap-2" :class="step >= {{ $s }} ? 'text-medical-blue' : 'text-gray-400'">
                                <div
                                    class="w-10 h-10 rounded-full flex items-center justify-center font-bold"
                                    :class="step >= {{ $s }} ? 'bg-medical-blue text-white' : 'bg-gray-200 text-gray-500'"
                                >
                                    <template x-if="step > {{ $s }}">
                                        <span><x-lucide-check-circle width="20" height="20" /></span>
                                    </template>
                                    <template x-if="step <= {{ $s }}">
                                        <span>{{ $s }}</span>
                                    </template>
                                </div>
                                <span class="hidden sm:inline font-medium">
                                    @if($s === 1) الخدمة والموعد @elseif($s === 2) البيانات @else التأكيد @endif
                                </span>
                            </div>
                            @if($s < 3)
                                <div class="w-16 h-1 rounded" :class="step > {{ $s }} ? 'bg-medical-blue' : 'bg-gray-200'"></div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Form --}}
            <section class="py-12">
                <div class="container-custom">
                    <x-ui.card class="max-w-3xl mx-auto shadow-xl">
                        <x-ui.card-content class="p-8">
                            <form @submit.prevent="submit()">
                                {{-- Step 1: Service & Time --}}
                                <div x-show="step === 1" class="space-y-6">
                                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
                                        اختاري الخدمة والموعد
                                    </h2>

                                    <x-ui.select
                                        label="الفرع"
                                        name="branch"
                                        x-model="f.branch"
                                        :options="$branchOptions->map(fn ($b) => ['value' => $b['value'], 'label' => $b['label']])->all()"
                                        placeholder="اختاري الفرع"
                                        required
                                    />

                                    <x-ui.select
                                        label="نوع الخدمة"
                                        name="service"
                                        x-model="f.service"
                                        :options="$serviceOptions->map(fn ($s) => ['value' => $s['value'], 'label' => $s['label'] . ' - ' . $s['price'] . ' جنيه'])->all()"
                                        placeholder="اختاري الخدمة"
                                        required
                                    />

                                    <x-ui.input
                                        label="التاريخ"
                                        name="date"
                                        type="date"
                                        x-model="f.date"
                                        min="{{ now()->toDateString() }}"
                                        required
                                    />

                                    <div x-show="f.date">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                            اختاري الوقت المناسب
                                        </label>
                                        <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                            @foreach($timeSlots as $time)
                                                <button
                                                    type="button"
                                                    @click="f.time = '{{ $time }}'"
                                                    class="py-2 px-3 rounded-lg text-sm font-medium transition-colors"
                                                    :class="f.time === '{{ $time }}'
                                                        ? 'bg-medical-blue text-white'
                                                        : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-medical-blue/10'"
                                                >
                                                    {{ $time }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="flex justify-end pt-6">
                                        <x-ui.button
                                            type="button"
                                            variant="primary"
                                            size="lg"
                                            ::disabled="!f.branch || !f.service || !f.date || !f.time"
                                            @click="step = 2"
                                        >
                                            <x-slot:rightIcon><x-lucide-arrow-left width="18" height="18" /></x-slot:rightIcon>
                                            التالي
                                        </x-ui.button>
                                    </div>
                                </div>

                                {{-- Step 2: Personal Info --}}
                                <div x-show="step === 2" x-cloak class="space-y-6">
                                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
                                        بياناتك الشخصية
                                    </h2>

                                    <x-ui.input
                                        label="الاسم الكامل"
                                        name="name"
                                        x-model="f.name"
                                        placeholder="أدخلي اسمك الكامل"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-user width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>

                                    <x-ui.input
                                        label="رقم الهاتف"
                                        name="phone"
                                        type="tel"
                                        x-model="f.phone"
                                        placeholder="01xxxxxxxxx"
                                        required
                                    >
                                        <x-slot:leftIcon><x-lucide-phone width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>

                                    <x-ui.input
                                        label="البريد الإلكتروني (اختياري)"
                                        name="email"
                                        type="email"
                                        x-model="f.email"
                                        placeholder="example@email.com"
                                    >
                                        <x-slot:leftIcon><x-lucide-mail width="18" height="18" /></x-slot:leftIcon>
                                    </x-ui.input>

                                    <x-ui.textarea
                                        label="ملاحظات إضافية (اختياري)"
                                        name="notes"
                                        x-model="f.notes"
                                        rows="3"
                                        placeholder="أي ملاحظات أو استفسارات تودين إضافتها..."
                                    ></x-ui.textarea>

                                    <div class="flex justify-between pt-6">
                                        <x-ui.button
                                            type="button"
                                            variant="outline"
                                            size="lg"
                                            @click="step = 1"
                                        >
                                            <x-slot:leftIcon><x-lucide-arrow-right width="18" height="18" /></x-slot:leftIcon>
                                            السابق
                                        </x-ui.button>
                                        <x-ui.button
                                            type="button"
                                            variant="primary"
                                            size="lg"
                                            ::disabled="!f.name || !f.phone"
                                            @click="step = 3"
                                        >
                                            <x-slot:rightIcon><x-lucide-arrow-left width="18" height="18" /></x-slot:rightIcon>
                                            مراجعة الحجز
                                        </x-ui.button>
                                    </div>
                                </div>

                                {{-- Step 3: Confirmation --}}
                                <div x-show="step === 3" x-cloak class="space-y-6">
                                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
                                        تأكيد الحجز
                                    </h2>

                                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 space-y-4">
                                        <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700">
                                            <x-lucide-map-pin width="20" height="20" class="text-medical-blue" />
                                            <div>
                                                <p class="font-medium text-gray-800 dark:text-white" x-text="selBranch?.label"></p>
                                                <p class="text-sm text-gray-500" x-text="selBranch?.address"></p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700">
                                            <x-lucide-calendar width="20" height="20" class="text-medical-blue" />
                                            <div>
                                                <p class="font-medium text-gray-800 dark:text-white" x-text="f.date"></p>
                                                <p class="text-sm text-gray-500">التاريخ المحدد</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700">
                                            <x-lucide-clock width="20" height="20" class="text-medical-blue" />
                                            <div>
                                                <p class="font-medium text-gray-800 dark:text-white" x-text="f.time"></p>
                                                <p class="text-sm text-gray-500">الوقت المحدد</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3 pb-4 border-b border-gray-200 dark:border-gray-700">
                                            <x-lucide-user width="20" height="20" class="text-medical-blue" />
                                            <div>
                                                <p class="font-medium text-gray-800 dark:text-white" x-text="f.name"></p>
                                                <p class="text-sm text-gray-500" x-text="f.phone"></p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between pt-2">
                                            <div>
                                                <p class="font-medium text-gray-800 dark:text-white" x-text="selService?.label"></p>
                                                <p class="text-sm text-gray-500">الخدمة المطلوبة</p>
                                            </div>
                                            <div class="text-2xl font-bold text-medical-blue">
                                                <span x-text="selService?.price"></span> جنيه
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-sm text-gray-500 text-center">
                                        بالضغط على "تأكيد الحجز" سيتم إرسال طلبك وسيتواصل معك فريقنا للتأكيد
                                    </p>

                                    <div class="flex justify-between pt-6">
                                        <x-ui.button
                                            type="button"
                                            variant="outline"
                                            size="lg"
                                            @click="step = 2"
                                        >
                                            <x-slot:leftIcon><x-lucide-arrow-right width="18" height="18" /></x-slot:leftIcon>
                                            السابق
                                        </x-ui.button>
                                        <x-ui.button
                                            type="submit"
                                            variant="gold"
                                            size="lg"
                                            loading="submitting"
                                        >
                                            <x-slot:leftIcon><x-lucide-check-circle width="18" height="18" /></x-slot:leftIcon>
                                            تأكيد الحجز
                                        </x-ui.button>
                                    </div>
                                </div>
                            </form>
                        </x-ui.card-content>
                    </x-ui.card>
                </div>
            </section>
        </div>

        <x-layout.footer />
        <x-whatsapp-button />
    </main>
</x-layouts.app>
