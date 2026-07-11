@php
    // Shape rows exactly like the source mock (name, age, type, lastVisit, status)
    $rows = $patients->map(fn ($p) => [
        'id' => $p->id,
        'fileNumber' => $p->file_number,
        'name' => trim($p->first_name_ar . ' ' . $p->last_name_ar),
        'phone' => $p->phone,
        'email' => $p->email,
        'age' => $p->date_of_birth?->age,
        'type' => $p->medical_history['type'] ?? '',
        'lastVisit' => isset($p->medical_history['last_visit'])
            ? \Illuminate\Support\Carbon::parse($p->medical_history['last_visit'])->locale('ar')->isoFormat('OD/OM/OY')
            : '',
        'status' => $p->medical_history['status'] ?? 'active',
    ])->values();
@endphp

<x-layouts.admin>
    <div
        class="space-y-6"
        x-data="{
            q: '',
            showAddModal: false,
            saving: false,
            patients: {{ Js::from($rows) }},
            get filtered() {
                return this.patients.filter(p =>
                    p.name.includes(this.q) ||
                    p.fileNumber.includes(this.q) ||
                    p.phone.includes(this.q)
                );
            },
            async save(event) {
                this.saving = true;
                await window.api('/api/patients', Object.fromEntries(new FormData(event.target).entries()));
                location.reload();
            }
        }"
    >
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">إدارة المريضات</h1>
                <p class="text-gray-500">إجمالي {{ $patients->count() }} مريضة</p>
            </div>
            <div class="flex gap-3">
                <x-ui.button variant="outline">
                    <x-slot:leftIcon><x-lucide-download width="18" height="18" /></x-slot:leftIcon>
                    تصدير Excel
                </x-ui.button>
                <x-ui.button variant="primary" @click="showAddModal = true">
                    <x-slot:leftIcon><x-lucide-plus width="18" height="18" /></x-slot:leftIcon>
                    إضافة مريضة
                </x-ui.button>
            </div>
        </div>

        {{-- Filters --}}
        <x-ui.card>
            <x-ui.card-content class="p-4">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <x-ui.input
                            placeholder="بحث بالاسم أو رقم الملف أو الهاتف..."
                            x-model="q"
                        >
                            <x-slot:leftIcon><x-lucide-search width="18" height="18" /></x-slot:leftIcon>
                        </x-ui.input>
                    </div>
                    <div class="flex gap-3">
                        <x-ui.button variant="outline">
                            <x-slot:leftIcon><x-lucide-filter width="18" height="18" /></x-slot:leftIcon>
                            تصفية
                        </x-ui.button>
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        {{-- Table --}}
        <x-ui.card>
            <x-ui.card-content class="p-0">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">رقم الملف</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">الاسم</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">الهاتف</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">العمر</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">نوع الحالة</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">آخر زيارة</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">الحالة</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <template x-for="patient in filtered" :key="patient.id">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <td class="px-6 py-4">
                                        <span class="font-mono text-medical-blue" x-text="patient.fileNumber"></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-medical-blue/10 flex items-center justify-center text-medical-blue font-bold" x-text="patient.name.charAt(0)"></div>
                                            <div>
                                                <p class="font-medium text-gray-800 dark:text-white" x-text="patient.name"></p>
                                                <p class="text-sm text-gray-500" x-text="patient.email"></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a :href="'tel:' + patient.phone" class="text-gray-600 dark:text-gray-300 hover:text-medical-blue" x-text="patient.phone"></a>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                        <span x-text="patient.age"></span> سنة
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300" x-text="patient.type"></span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300" x-text="patient.lastVisit"></td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-medium"
                                            :class="patient.status === 'active'
                                                ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300'
                                                : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'"
                                            x-text="patient.status === 'active' ? 'نشط' : 'مؤرشف'"
                                        ></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg" title="عرض">
                                                <x-lucide-eye width="18" height="18" class="text-gray-500" />
                                            </button>
                                            <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg" title="تعديل">
                                                <x-lucide-edit width="18" height="18" class="text-gray-500" />
                                            </button>
                                            <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg" title="حذف">
                                                <x-lucide-trash-2 width="18" height="18" class="text-red-500" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <p class="text-sm text-gray-500">عرض 1-{{ $patients->count() }} من {{ $patients->count() }}</p>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-800">
                            السابق
                        </button>
                        <button class="px-4 py-2 bg-medical-blue text-white rounded-lg text-sm">1</button>
                        <button class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-800">2</button>
                        <button class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-800">
                            التالي
                        </button>
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        {{-- Add Modal (wired to /api/patients — the source's save button was a no-op) --}}
        <div x-show="showAddModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <x-ui.card class="w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <x-ui.card-header class="flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white">إضافة مريضة جديدة</h2>
                    <button @click="showAddModal = false" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        ✕
                    </button>
                </x-ui.card-header>
                <x-ui.card-content>
                    <form class="space-y-4" @submit.prevent="save($event)">
                        <div class="grid md:grid-cols-2 gap-4">
                            <x-ui.input label="الاسم الأول (عربي)" name="firstNameAr" required />
                            <x-ui.input label="اسم العائلة (عربي)" name="lastNameAr" required />
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <x-ui.input label="رقم الهاتف" name="phone" type="tel" required />
                            <x-ui.input label="هاتف بديل" name="phoneAlt" type="tel" />
                        </div>
                        <x-ui.input label="البريد الإلكتروني" name="email" type="email" />
                        <div class="grid md:grid-cols-2 gap-4">
                            <x-ui.input label="تاريخ الميلاد" name="dateOfBirth" type="date" />
                            <x-ui.input label="الرقم القومي" name="nationalId" />
                        </div>
                        <x-ui.input label="العنوان" name="address" />
                        <div class="grid md:grid-cols-2 gap-4">
                            <x-ui.input label="فصيلة الدم" name="bloodType" />
                            <x-ui.input label="جهة الطوارئ" name="emergencyContact" />
                        </div>
                        <div class="flex justify-end gap-3 pt-4">
                            <x-ui.button variant="outline" type="button" @click="showAddModal = false">
                                إلغاء
                            </x-ui.button>
                            <x-ui.button variant="primary" type="submit" loading="saving">
                                حفظ المريضة
                            </x-ui.button>
                        </div>
                    </form>
                </x-ui.card-content>
            </x-ui.card>
        </div>
    </div>
</x-layouts.admin>
