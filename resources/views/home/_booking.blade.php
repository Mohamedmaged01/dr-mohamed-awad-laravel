<div
    x-data="{
        submitting: false,
        sent: false,
        async submit(event) {
            this.submitting = true;
            const form = new FormData(event.target);
            await window.api('/api/appointments', Object.fromEntries(form.entries()));
            this.submitting = false;
            this.sent = true;
        }
    }"
>
    {{-- Success state (mirrors the source's full-section swap) --}}
    <section x-show="sent" x-cloak class="section-padding" dir="rtl">
        <div class="container-custom">
            <x-ui.card class="max-w-2xl mx-auto text-center">
                <x-ui.card-content class="py-16">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                        <x-lucide-check-circle width="48" height="48" class="text-green-500" />
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">
                        تم استلام طلب الحجز بنجاح!
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-8">
                        سيتواصل معك فريقنا خلال ساعات العمل لتأكيد موعدك.
                    </p>
                    <x-ui.button variant="primary" @click="sent = false">
                        حجز موعد آخر
                    </x-ui.button>
                </x-ui.card-content>
            </x-ui.card>
        </div>
    </section>

    <section x-show="!sent" class="section-padding bg-gray-50 dark:bg-gray-900" dir="rtl">
        <div class="container-custom">
            <div class="grid lg:grid-cols-2 gap-12">
                {{-- Info Section --}}
                <div>
                    <span class="inline-block text-medical-blue dark:text-light-gold font-semibold mb-4">احجز موعدك</span>
                    <h2 class="heading-primary mb-6">نحن هنا لمساعدتك</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                        احجزي موعدك الآن واستمتعي برعاية طبية متميزة. فريقنا جاهز للرد على استفساراتك ومساعدتك في اختيار الموعد المناسب.
                    </p>

                    {{-- Contact Cards --}}
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                            <div class="w-12 h-12 rounded-full bg-medical-blue/10 flex items-center justify-center">
                                <x-lucide-phone width="24" height="24" class="text-medical-blue" />
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">اتصل بنا</p>
                                <a href="tel:+201234567890" class="text-medical-blue">+20 123 456 7890</a>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                                <x-lucide-message-square width="24" height="24" class="text-green-600" />
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">واتساب</p>
                                <a href="https://wa.me/201234567890" class="text-green-600">+20 123 456 7890</a>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                            <div class="w-12 h-12 rounded-full bg-light-gold/10 flex items-center justify-center">
                                <x-lucide-clock width="24" height="24" class="text-light-gold" />
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">ساعات العمل</p>
                                <p class="text-gray-600 dark:text-gray-400">السبت - الخميس: 9 ص - 9 م</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                            <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                                <x-lucide-map-pin width="24" height="24" class="text-pink-600" />
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">الموقع</p>
                                <p class="text-gray-600 dark:text-gray-400">شارع التحرير، الدقي، الجيزة</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Booking Form --}}
                <x-ui.card class="shadow-xl">
                    <x-ui.card-header>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white">نموذج الحجز السريع</h3>
                    </x-ui.card-header>
                    <x-ui.card-content>
                        <form @submit.prevent="submit($event)" class="space-y-5">
                            <x-ui.input
                                label="الاسم الكامل"
                                name="name"
                                placeholder="أدخلي اسمك الكامل"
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
                            >
                                <x-slot:leftIcon><x-lucide-mail width="18" height="18" /></x-slot:leftIcon>
                            </x-ui.input>

                            <x-ui.select
                                label="الفرع"
                                name="branch"
                                :options="$branches->map(fn ($b) => ['value' => $b->id, 'label' => $b->name_ar])->all()"
                                placeholder="اختاري الفرع"
                                required
                            />

                            <x-ui.select
                                label="نوع الخدمة"
                                name="service"
                                :options="$featuredServices->map(fn ($s) => ['value' => $s->id, 'label' => $s->short_desc_ar ?? $s->name_ar])->all()"
                                placeholder="اختاري الخدمة"
                                required
                            />

                            <div class="grid grid-cols-2 gap-4">
                                <x-ui.input
                                    label="التاريخ المفضل"
                                    name="date"
                                    type="date"
                                    required
                                />
                                <x-ui.input
                                    label="الوقت المفضل"
                                    name="time"
                                    type="time"
                                />
                            </div>

                            <x-ui.textarea
                                label="ملاحظات إضافية"
                                name="notes"
                                rows="3"
                                placeholder="أي ملاحظات أو استفسارات..."
                            ></x-ui.textarea>

                            <x-ui.button
                                type="submit"
                                variant="gold"
                                size="lg"
                                class="w-full"
                                loading="submitting"
                            >
                                <x-slot:leftIcon><x-lucide-calendar width="20" height="20" /></x-slot:leftIcon>
                                تأكيد الحجز
                            </x-ui.button>

                            <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                                سيتم التواصل معك لتأكيد الموعد
                            </p>
                        </form>
                    </x-ui.card-content>
                </x-ui.card>
            </div>
        </div>
    </section>
</div>
