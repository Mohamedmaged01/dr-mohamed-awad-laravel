<?php

/**
 * Presentational config that has no DB columns in the ported schema:
 * gradient colors, feature bullet lists, and icons per service category —
 * exactly as hardcoded in the Next.js source components.
 * Keyed by service_categories.slug.
 */
return [

    'service_categories' => [
        'obstetrics-gynecology' => [
            'icon' => 'lucide-baby',
            'color' => 'from-pink-500 to-rose-500',
            // ServicesSection.tsx (home)
            'home_description' => 'رعاية شاملة للمرأة خلال فترة الحمل والولادة ومتابعة ما بعد الولادة مع أحدث التقنيات الطبية.',
            'home_features' => ['متابعة الحمل', 'الولادة الطبيعية', 'الولادة القيصرية', 'الحمل عالي الخطورة'],
            // services/page.tsx
            'page_features' => [
                'متابعة الحمل الدورية',
                'الحمل عالي الخطورة',
                'الولادة الطبيعية',
                'الولادة القيصرية',
                'متابعة ما بعد الولادة',
                'متابعة سن اليأس',
                'علاج اضطرابات الدورة الشهرية',
            ],
        ],
        'ivf-icsi' => [
            'icon' => 'lucide-microscope',
            'color' => 'from-blue-500 to-cyan-500',
            'home_description' => 'أحدث تقنيات علاج العقم والإخصاب المساعد بنسب نجاح عالية تصل إلى 70%.',
            'home_features' => ['الحقن المجهري ICSI', 'أطفال الأنابيب IVF', 'التلقيح الصناعي', 'تجميد الأجنة'],
            'page_features' => [
                'الحقن المجهري (ICSI)',
                'أطفال الأنابيب (IVF)',
                'التلقيح الصناعي (IUI)',
                'متابعة التبويض',
                'تجميد الأجنة',
                'تجميد البويضات',
                'الفحوصات الوراثية للأجنة (PGS)',
                'برامج علاج العقم المتكاملة',
            ],
        ],
        'laparoscopy' => [
            'icon' => 'lucide-activity',
            'color' => 'from-emerald-500 to-teal-500',
            'home_description' => 'جراحات متقدمة بأقل تدخل جراحي وتعافي سريع باستخدام أحدث أجهزة المناظير.',
            'home_features' => ['منظار الرحم', 'منظار البطن', 'إزالة الألياف', 'علاج البطانة المهاجرة'],
            'page_features' => [
                'منظار الرحم التشخيصي',
                'منظار الرحم العلاجي',
                'منظار البطن النسائي',
                'إزالة الألياف الرحمية',
                'استئصال أكياس المبيض',
                'علاج بطانة الرحم المهاجرة',
                'فك الالتصاقات',
                'الجراحات المحافظة على الخصوبة',
            ],
        ],
        'gynecology' => [
            'icon' => 'lucide-stethoscope',
            'color' => 'from-purple-500 to-violet-500',
            'home_description' => 'تشخيص وعلاج جميع أمراض النساء بأحدث الأساليب العلاجية والجراحية.',
            'home_features' => ['تكيس المبايض', 'الأورام الليفية', 'اضطرابات الدورة', 'سن اليأس'],
            'page_features' => [
                'تكيس المبايض',
                'الأورام الليفية الرحمية',
                'اضطرابات الدورة الشهرية',
                'بطانة الرحم المهاجرة',
                'التهابات الجهاز التناسلي',
                'أكياس المبيض',
                'متلازمة ما قبل الحيض',
                'مشاكل سن اليأس',
            ],
        ],
    ],

    // admin/ivf/page.tsx — stage → label/color/progress map
    'ivf_stages' => [
        'consultation' => ['label' => 'استشارة', 'color' => 'bg-gray-500', 'progress' => 10],
        'stimulation' => ['label' => 'تنشيط', 'color' => 'bg-blue-500', 'progress' => 30],
        'egg_retrieval' => ['label' => 'سحب البويضات', 'color' => 'bg-purple-500', 'progress' => 50],
        'fertilization' => ['label' => 'التخصيب', 'color' => 'bg-pink-500', 'progress' => 60],
        'embryo_transfer' => ['label' => 'زرع الأجنة', 'color' => 'bg-green-500', 'progress' => 80],
        'pregnancy_test' => ['label' => 'تحليل الحمل', 'color' => 'bg-yellow-500', 'progress' => 95],
        'completed' => ['label' => 'مكتملة', 'color' => 'bg-emerald-500', 'progress' => 100],
    ],

    // admin/appointments/page.tsx — status → label/color/icon map
    'appointment_statuses' => [
        'confirmed' => ['label' => 'مؤكد', 'color' => 'bg-green-100 text-green-700', 'icon' => 'lucide-check-circle'],
        'waiting' => ['label' => 'في الانتظار', 'color' => 'bg-yellow-100 text-yellow-700', 'icon' => 'lucide-clock'],
        'pending' => ['label' => 'معلق', 'color' => 'bg-blue-100 text-blue-700', 'icon' => 'lucide-alert-circle'],
        'cancelled' => ['label' => 'ملغي', 'color' => 'bg-red-100 text-red-700', 'icon' => 'lucide-x-circle'],
        'completed' => ['label' => 'مكتمل', 'color' => 'bg-gray-100 text-gray-700', 'icon' => 'lucide-check-circle'],
    ],

    'whatsapp' => '201234567890',
    'phone_display' => '+20 123 456 7890',
];
