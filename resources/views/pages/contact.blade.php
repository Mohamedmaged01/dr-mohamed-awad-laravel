<x-layouts.app>
    <main class="min-h-screen" dir="rtl">
        <x-layout.header />

        {{-- Hero --}}
        <section class="pt-32 pb-16 gradient-medical">
            <div class="container-custom text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">تواصل معنا</h1>
                <p class="text-xl text-white/80 max-w-2xl mx-auto">
                    نحن هنا للإجابة على استفساراتك ومساعدتك. تواصلي معنا عبر أي من الطرق التالية
                </p>
            </div>
        </section>

        {{-- Contact Info & Form --}}
        <section class="py-16">
            <div class="container-custom">
                <div class="grid lg:grid-cols-2 gap-12">
                    {{-- Contact Form --}}
                    <x-ui.card class="shadow-xl">
                        <x-ui.card-content
                            class="p-8"
                            x-data="{
                                submitting: false,
                                sent: false,
                                async submit(event) {
                                    this.submitting = true;
                                    await window.api('/api/contact', Object.fromEntries(new FormData(event.target).entries()));
                                    this.submitting = false;
                                    this.sent = true;
                                }
                            }"
                        >
                            <div x-show="sent" x-cloak class="text-center py-12">
                                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <x-lucide-check-circle width="48" height="48" class="text-green-500" />
                                </div>
                                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">
                                    تم إرسال رسالتك بنجاح!
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-6">
                                    شكراً لتواصلك معنا. سيقوم فريقنا بالرد عليك في أقرب وقت ممكن.
                                </p>
                                <x-ui.button variant="primary" @click="sent = false">
                                    إرسال رسالة أخرى
                                </x-ui.button>
                            </div>

                            <div x-show="!sent">
                                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
                                    أرسلي لنا رسالة
                                </h2>
                                <form @submit.prevent="submit($event)" class="space-y-5">
                                    <x-ui.input
                                        label="الاسم الكامل"
                                        name="name"
                                        placeholder="أدخلي اسمك الكامل"
                                        required
                                    />
                                    <div class="grid md:grid-cols-2 gap-5">
                                        <x-ui.input
                                            label="رقم الهاتف"
                                            name="phone"
                                            type="tel"
                                            placeholder="01xxxxxxxxx"
                                            required
                                        />
                                        <x-ui.input
                                            label="البريد الإلكتروني"
                                            name="email"
                                            type="email"
                                            placeholder="example@email.com"
                                        />
                                    </div>
                                    <x-ui.input
                                        label="الموضوع"
                                        name="subject"
                                        placeholder="موضوع الرسالة"
                                        required
                                    />
                                    <x-ui.textarea
                                        label="الرسالة"
                                        name="message"
                                        rows="5"
                                        placeholder="اكتبي رسالتك هنا..."
                                        required
                                    ></x-ui.textarea>
                                    <x-ui.button
                                        type="submit"
                                        variant="primary"
                                        size="lg"
                                        class="w-full"
                                        loading="submitting"
                                    >
                                        <x-slot:leftIcon><x-lucide-send width="18" height="18" /></x-slot:leftIcon>
                                        إرسال الرسالة
                                    </x-ui.button>
                                </form>
                            </div>
                        </x-ui.card-content>
                    </x-ui.card>

                    {{-- Quick Contact --}}
                    <div class="space-y-6">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
                            طرق التواصل السريع
                        </h2>

                        <div class="grid gap-4">
                            <a
                                href="tel:+201234567890"
                                class="flex items-center gap-4 p-5 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-shadow"
                            >
                                <div class="w-14 h-14 rounded-full bg-medical-blue/10 flex items-center justify-center">
                                    <x-lucide-phone width="24" height="24" class="text-medical-blue" />
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-white">اتصل بنا</p>
                                    <p class="text-medical-blue">+20 123 456 7890</p>
                                </div>
                            </a>

                            <a
                                href="https://wa.me/201234567890"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center gap-4 p-5 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-shadow"
                            >
                                <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center">
                                    <x-lucide-message-circle width="24" height="24" class="text-green-600" />
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-white">واتساب</p>
                                    <p class="text-green-600">+20 123 456 7890</p>
                                </div>
                            </a>

                            <a
                                href="mailto:info@dr-awad.com"
                                class="flex items-center gap-4 p-5 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-shadow"
                            >
                                <div class="w-14 h-14 rounded-full bg-light-gold/10 flex items-center justify-center">
                                    <x-lucide-mail width="24" height="24" class="text-light-gold" />
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-white">البريد الإلكتروني</p>
                                    <p class="text-light-gold">info@dr-awad.com</p>
                                </div>
                            </a>
                        </div>

                        <div class="p-5 bg-gray-50 dark:bg-gray-800 rounded-xl">
                            <div class="flex items-center gap-3 mb-3">
                                <x-lucide-clock width="20" height="20" class="text-medical-blue" />
                                <h3 class="font-semibold text-gray-800 dark:text-white">ساعات العمل</h3>
                            </div>
                            <div class="space-y-2 text-gray-600 dark:text-gray-400">
                                <p>السبت - الخميس: 9 صباحاً - 9 مساءً</p>
                                <p>الجمعة: مغلق</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Branches --}}
        <section class="py-16 bg-gray-50 dark:bg-gray-900">
            <div class="container-custom">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white text-center mb-12">
                    فروعنا
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($branches as $branch)
                        <x-ui.card class="overflow-hidden">
                            <x-ui.card-content class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">
                                    {{ $branch->name_ar }}
                                </h3>
                                <div class="space-y-3 text-gray-600 dark:text-gray-400">
                                    <div class="flex items-start gap-3">
                                        <x-lucide-map-pin width="18" height="18" class="text-medical-blue flex-shrink-0 mt-1" />
                                        <span>{{ $branch->address_ar }}</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <x-lucide-phone width="18" height="18" class="text-medical-blue" />
                                        <a href="tel:{{ $branch->phone }}" class="hover:text-medical-blue">
                                            {{ $branch->phone }}
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <x-lucide-mail width="18" height="18" class="text-medical-blue" />
                                        <a href="mailto:{{ $branch->email }}" class="hover:text-medical-blue">
                                            {{ $branch->email }}
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <x-lucide-clock width="18" height="18" class="text-medical-blue" />
                                        <span>{{ $branch->working_hours['display'] ?? '' }}</span>
                                    </div>
                                </div>
                                <div class="mt-6 flex gap-3">
                                    <a
                                        href="{{ $branch->google_maps_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex-1 text-center py-2 bg-medical-blue text-white rounded-lg hover:bg-medical-blue-dark transition-colors"
                                    >
                                        الخريطة
                                    </a>
                                    <a
                                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $branch->whatsapp) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex-1 text-center py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors"
                                    >
                                        واتساب
                                    </a>
                                </div>
                            </x-ui.card-content>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>
        </section>

        <x-layout.footer />
        <x-whatsapp-button />
    </main>
</x-layouts.app>
