<?php

/**
 * Port of src/lib/permissions.ts — DASHBOARD_MENU_ITEMS + role labels.
 * Drives the admin sidebar, the client-side (Alpine) role switcher,
 * and the permissions matrix page.
 * `icon` is the blade-lucide-icons component name.
 */
return [

    'menu_items' => [
        [
            'name' => 'لوحة التحكم',
            'href' => '/admin',
            'icon' => 'lucide-layout-dashboard',
            'roles' => ['admin', 'doctor', 'nurse', 'receptionist', 'lab_technician'],
        ],
        [
            'name' => 'المريضات',
            'href' => '/admin/patients',
            'icon' => 'lucide-users',
            'roles' => ['admin', 'doctor', 'nurse', 'receptionist'],
        ],
        [
            'name' => 'المواعيد',
            'href' => '/admin/appointments',
            'icon' => 'lucide-calendar',
            'roles' => ['admin', 'doctor', 'nurse', 'receptionist'],
        ],
        [
            'name' => 'العمليات',
            'href' => '/admin/surgeries',
            'icon' => 'lucide-stethoscope',
            'roles' => ['admin', 'doctor'],
        ],
        [
            'name' => 'مركز الحقن المجهري',
            'href' => '/admin/ivf',
            'icon' => 'lucide-microscope',
            'roles' => ['admin', 'doctor', 'lab_technician'],
        ],
        [
            'name' => 'المحتوى',
            'href' => '/admin/content',
            'icon' => 'lucide-file-text',
            'roles' => ['admin', 'doctor'],
        ],
        [
            'name' => 'الرسائل',
            'href' => '/admin/messages',
            'icon' => 'lucide-message-square',
            'roles' => ['admin', 'receptionist'],
        ],
        [
            'name' => 'التقييمات',
            'href' => '/admin/reviews',
            'icon' => 'lucide-star',
            'roles' => ['admin'],
        ],
        [
            'name' => 'المدفوعات',
            'href' => '/admin/payments',
            'icon' => 'lucide-credit-card',
            'roles' => ['admin', 'receptionist'],
        ],
        [
            'name' => 'التقارير',
            'href' => '/admin/reports',
            'icon' => 'lucide-bar-chart-3',
            'roles' => ['admin', 'doctor'],
        ],
        [
            'name' => 'الفروع',
            'href' => '/admin/branches',
            'icon' => 'lucide-building',
            'roles' => ['admin'],
        ],
        [
            'name' => 'الفريق الطبي',
            'href' => '/admin/staff',
            'icon' => 'lucide-user-cog',
            'roles' => ['admin'],
        ],
        [
            'name' => 'الإعدادات',
            'href' => '/admin/settings',
            'icon' => 'lucide-settings',
            'roles' => ['admin'],
        ],
    ],

    'role_labels' => [
        'admin' => 'مدير النظام',
        'doctor' => 'طبيب استشاري',
        'nurse' => 'طاقم تمريض',
        'receptionist' => 'موظف استقبال',
        'lab_technician' => 'فني معمل',
        'patient' => 'مريضة',
    ],

    'switchable_roles' => ['admin', 'doctor', 'nurse', 'receptionist', 'lab_technician'],
];
