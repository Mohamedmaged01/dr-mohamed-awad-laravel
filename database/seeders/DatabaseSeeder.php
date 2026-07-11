<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Content;
use App\Models\IvfCycle;
use App\Models\IvfFollowup;
use App\Models\Patient;
use App\Models\Permission;
use App\Models\Review;
use App\Models\RolePermission;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Reproduces — verbatim — the demo data hardcoded in the Next.js source pages,
 * so every ported page renders identically while reading from PostgreSQL.
 *
 * UUIDs are hardcoded so FKs are stable across re-seeds.
 */
class DatabaseSeeder extends Seeder
{
    private const DR_STAFF_ID = '00000000-0000-4000-8000-000500000001';

    public function run(): void
    {
        $this->seedBranches();
        $this->seedServiceCategories();
        $this->seedServices();
        $this->seedUsersAndStaff();
        $this->seedPatients();
        $this->seedAppointments();
        $this->seedIvfCycles();
        $this->seedContents();
        $this->seedReviews();
        $this->seedPermissions();
        $this->seedSettings();
    }

    /** contact/page.tsx + booking/page.tsx branch data. working_hours carries the
     *  per-page display strings ('short' = admin pages, 'display' = contact hours). */
    private function seedBranches(): void
    {
        $branches = [
            [
                'id' => '00000000-0000-4000-8000-000100000001',
                'name_ar' => 'فرع الدقي - القاهرة',
                'address_ar' => 'شارع التحرير، الدقي، الجيزة',
                'phone' => '+20 123 456 7890',
                'whatsapp' => '+20 123 456 7890',
                'email' => 'dokki@dr-awad.com',
                'google_maps_url' => 'https://maps.google.com/?q=30.0444,31.2357',
                'working_hours' => ['display' => 'السبت - الخميس: 9 ص - 9 م', 'short' => 'فرع الدقي'],
                'is_main' => true,
            ],
            [
                'id' => '00000000-0000-4000-8000-000100000002',
                'name_ar' => 'فرع المعادي - القاهرة',
                'address_ar' => 'شارع 9، المعادي، القاهرة',
                'phone' => '+20 123 456 7891',
                'whatsapp' => '+20 123 456 7891',
                'email' => 'maadi@dr-awad.com',
                'google_maps_url' => 'https://maps.google.com/?q=29.9626,31.2497',
                'working_hours' => ['display' => 'السبت - الخميس: 10 ص - 8 م', 'short' => 'فرع المعادي'],
                'is_main' => false,
            ],
            [
                'id' => '00000000-0000-4000-8000-000100000003',
                'name_ar' => 'فرع الإسكندرية',
                'address_ar' => 'سان ستيفانو، الإسكندرية',
                'phone' => '+20 123 456 7892',
                'whatsapp' => '+20 123 456 7892',
                'email' => 'alex@dr-awad.com',
                'google_maps_url' => 'https://maps.google.com/?q=31.2435,29.9619',
                'working_hours' => ['display' => 'السبت - الأربعاء: 10 ص - 6 م', 'short' => 'فرع الإسكندرية'],
                'is_main' => false,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch + ['is_active' => true]);
        }
    }

    /**
     * Active categories = the 4 service sections (services/page.tsx + home ServicesSection).
     * Inactive categories = blog/video topic tags (contents.category_id targets
     * service_categories in the original schema).
     */
    private function seedServiceCategories(): void
    {
        $active = [
            [
                'id' => '00000000-0000-4000-8000-000200000001',
                'slug' => 'obstetrics-gynecology',
                'name_ar' => 'النساء والتوليد',
                'description_ar' => 'رعاية شاملة للمرأة خلال فترة الحمل والولادة ومتابعة ما بعد الولادة مع أحدث التقنيات الطبية والمعدات المتطورة.',
                'icon' => 'lucide-baby',
                'image_url' => '/images/services/obstetrics.jpg',
                'sort_order' => 1,
            ],
            [
                'id' => '00000000-0000-4000-8000-000200000002',
                'slug' => 'ivf-icsi',
                'name_ar' => 'الحقن المجهري وأطفال الأنابيب',
                'description_ar' => 'أحدث تقنيات علاج العقم والإخصاب المساعد بنسب نجاح عالية تصل إلى 70%، مع متابعة دقيقة لكل مرحلة من مراحل العلاج.',
                'icon' => 'lucide-microscope',
                'image_url' => '/images/services/ivf.jpg',
                'sort_order' => 2,
            ],
            [
                'id' => '00000000-0000-4000-8000-000200000003',
                'slug' => 'laparoscopy',
                'name_ar' => 'جراحات المناظير',
                'description_ar' => 'جراحات متقدمة بأقل تدخل جراحي وتعافي سريع باستخدام أحدث أجهزة المناظير الألمانية والسويسرية.',
                'icon' => 'lucide-activity',
                'image_url' => '/images/services/laparoscopy.jpg',
                'sort_order' => 3,
            ],
            [
                'id' => '00000000-0000-4000-8000-000200000004',
                'slug' => 'gynecology',
                'name_ar' => 'علاج أمراض النساء',
                'description_ar' => 'تشخيص وعلاج جميع أمراض النساء بأحدث الأساليب العلاجية والجراحية مع متابعة دورية لكل حالة.',
                'icon' => 'lucide-stethoscope',
                'image_url' => '/images/services/gynecology.jpg',
                'sort_order' => 4,
            ],
        ];

        foreach ($active as $category) {
            ServiceCategory::create($category + ['is_active' => true]);
        }

        $topics = [
            ['id' => '00000000-0000-4000-8000-000200000011', 'slug' => 'topic-ivf', 'name_ar' => 'الحقن المجهري'],
            ['id' => '00000000-0000-4000-8000-000200000012', 'slug' => 'topic-pregnancy', 'name_ar' => 'متابعة الحمل'],
            ['id' => '00000000-0000-4000-8000-000200000013', 'slug' => 'topic-laparoscopy', 'name_ar' => 'جراحات المناظير'],
            ['id' => '00000000-0000-4000-8000-000200000014', 'slug' => 'topic-gynecology', 'name_ar' => 'أمراض النساء'],
            ['id' => '00000000-0000-4000-8000-000200000015', 'slug' => 'topic-fertility', 'name_ar' => 'الخصوبة'],
            ['id' => '00000000-0000-4000-8000-000200000016', 'slug' => 'topic-infertility', 'name_ar' => 'علاج العقم'],
        ];

        foreach ($topics as $i => $topic) {
            ServiceCategory::create($topic + ['is_active' => false, 'sort_order' => $i + 1]);
        }
    }

    /**
     * booking/page.tsx — the 7 priced services (name_ar + price shown in the wizard).
     * The 5 with is_featured=true are the home quick-booking options;
     * short_desc_ar carries the (shorter) home label.
     */
    private function seedServices(): void
    {
        $services = [
            ['id' => '00000000-0000-4000-8000-000300000001', 'name_ar' => 'كشف طبي عام', 'short_desc_ar' => 'كشف طبي', 'price' => 500, 'is_featured' => true, 'sort_order' => 1],
            ['id' => '00000000-0000-4000-8000-000300000002', 'name_ar' => 'متابعة', 'short_desc_ar' => 'متابعة', 'price' => 300, 'is_featured' => true, 'sort_order' => 2],
            ['id' => '00000000-0000-4000-8000-000300000003', 'name_ar' => 'متابعة حمل', 'short_desc_ar' => 'متابعة حمل', 'price' => 400, 'is_featured' => true, 'sort_order' => 3],
            ['id' => '00000000-0000-4000-8000-000300000004', 'name_ar' => 'متابعة حمل + سونار رباعي الأبعاد', 'short_desc_ar' => null, 'price' => 600, 'is_featured' => false, 'sort_order' => 4],
            ['id' => '00000000-0000-4000-8000-000300000005', 'name_ar' => 'استشارة حقن مجهري', 'short_desc_ar' => 'استشارة حقن مجهري', 'price' => 700, 'is_featured' => true, 'sort_order' => 5],
            ['id' => '00000000-0000-4000-8000-000300000006', 'name_ar' => 'استشارة جراحية', 'short_desc_ar' => 'استشارة جراحية', 'price' => 600, 'is_featured' => true, 'sort_order' => 6],
            ['id' => '00000000-0000-4000-8000-000300000007', 'name_ar' => 'استشارة أونلاين', 'short_desc_ar' => null, 'price' => 400, 'is_featured' => false, 'sort_order' => 7],
        ];

        foreach ($services as $service) {
            Service::create($service + ['is_active' => true]);
        }
    }

    private function seedUsersAndStaff(): void
    {
        $users = [
            ['id' => '00000000-0000-4000-8000-000400000001', 'email' => 'admin@dr-awad.com', 'role' => 'admin'],
            ['id' => '00000000-0000-4000-8000-000400000002', 'email' => 'doctor@dr-awad.com', 'role' => 'doctor'],
            ['id' => '00000000-0000-4000-8000-000400000003', 'email' => 'nurse@dr-awad.com', 'role' => 'nurse'],
            ['id' => '00000000-0000-4000-8000-000400000004', 'email' => 'reception@dr-awad.com', 'role' => 'receptionist'],
            ['id' => '00000000-0000-4000-8000-000400000005', 'email' => 'lab@dr-awad.com', 'role' => 'lab_technician'],
        ];

        foreach ($users as $user) {
            User::create($user + ['password' => 'password', 'is_active' => true, 'email_verified' => true]);
        }

        Staff::create([
            'id' => self::DR_STAFF_ID,
            'user_id' => '00000000-0000-4000-8000-000400000002',
            'branch_id' => '00000000-0000-4000-8000-000100000001',
            'first_name_ar' => 'د. محمد',
            'last_name_ar' => 'عوض',
            'first_name_en' => 'Mohamed',
            'last_name_en' => 'Awad',
            'title' => 'استشاري النساء والتوليد والحقن المجهري وجراحات المناظير',
            'specialization' => 'النساء والتوليد',
            'phone' => '+20 123 456 7890',
            'image_url' => '/images/dr-mohamed-awad.jpg',
            'consultation_fee' => 500,
            'is_available' => true,
        ]);
    }

    /**
     * admin/patients/page.tsx — the 5 file-numbered patients (admin list).
     * medical_history jsonb carries the display-only mock fields that have no
     * dedicated column (case type, last visit, active/archived status).
     *
     * The 5 extra patients WITHOUT a file number are the display names used by
     * the dashboard's today list and the IVF cycle cards (the source mock used
     * shorter 2-part names there). The admin patients page filters on file_number.
     */
    private function seedPatients(): void
    {
        $filed = [
            ['id' => '00000000-0000-4000-8000-000600000001', 'file_number' => 'P2024001', 'first_name_ar' => 'سارة', 'last_name_ar' => 'أحمد محمد', 'phone' => '01012345678', 'email' => 'sara@email.com', 'age' => 32, 'type' => 'حقن مجهري', 'last_visit' => '2024-01-15', 'status' => 'active'],
            ['id' => '00000000-0000-4000-8000-000600000002', 'file_number' => 'P2024002', 'first_name_ar' => 'منى', 'last_name_ar' => 'خالد إبراهيم', 'phone' => '01098765432', 'email' => 'mona@email.com', 'age' => 28, 'type' => 'متابعة حمل', 'last_visit' => '2024-01-14', 'status' => 'active'],
            ['id' => '00000000-0000-4000-8000-000600000003', 'file_number' => 'P2024003', 'first_name_ar' => 'هالة', 'last_name_ar' => 'محمد عبدالله', 'phone' => '01234567890', 'email' => 'hala@email.com', 'age' => 35, 'type' => 'جراحات مناظير', 'last_visit' => '2024-01-10', 'status' => 'active'],
            ['id' => '00000000-0000-4000-8000-000600000004', 'file_number' => 'P2024004', 'first_name_ar' => 'نورا', 'last_name_ar' => 'أحمد سعيد', 'phone' => '01111222333', 'email' => 'noura@email.com', 'age' => 30, 'type' => 'علاج تكيس', 'last_visit' => '2024-01-08', 'status' => 'archived'],
            ['id' => '00000000-0000-4000-8000-000600000005', 'file_number' => 'P2024005', 'first_name_ar' => 'ريم', 'last_name_ar' => 'محمود علي', 'phone' => '01555666777', 'email' => 'reem@email.com', 'age' => 27, 'type' => 'متابعة حمل', 'last_visit' => '2024-01-12', 'status' => 'active'],
        ];

        foreach ($filed as $p) {
            Patient::create([
                'id' => $p['id'],
                'file_number' => $p['file_number'],
                'first_name_ar' => $p['first_name_ar'],
                'last_name_ar' => $p['last_name_ar'],
                'phone' => $p['phone'],
                'email' => $p['email'],
                // dob chosen so the rendered age matches the mock exactly
                'date_of_birth' => Carbon::now()->subYears($p['age'])->subMonth()->toDateString(),
                'medical_history' => [
                    'type' => $p['type'],
                    'last_visit' => $p['last_visit'],
                    'status' => $p['status'],
                ],
            ]);
        }

        $display = [
            ['id' => '00000000-0000-4000-8000-000600000011', 'first_name_ar' => 'سارة', 'last_name_ar' => 'أحمد', 'phone' => '01012345678'],
            ['id' => '00000000-0000-4000-8000-000600000012', 'first_name_ar' => 'منى', 'last_name_ar' => 'خالد', 'phone' => '01098765432'],
            ['id' => '00000000-0000-4000-8000-000600000013', 'first_name_ar' => 'هالة', 'last_name_ar' => 'محمد', 'phone' => '01234567890'],
            ['id' => '00000000-0000-4000-8000-000600000014', 'first_name_ar' => 'نورا', 'last_name_ar' => 'أحمد', 'phone' => '01111222333'],
            ['id' => '00000000-0000-4000-8000-000600000015', 'first_name_ar' => 'ريم', 'last_name_ar' => 'سعيد', 'phone' => '01555666777'],
        ];

        foreach ($display as $p) {
            Patient::create($p);
        }
    }

    /**
     * Two seed sets:
     * 1. admin/appointments/page.tsx — 5 appointments (kept on their mock date 2024-01-20).
     * 2. admin/page.tsx (dashboard "مواعيد اليوم") — 5 appointments dated today.
     * `type` carries the displayed service label (the mock's `service` string).
     */
    private function seedAppointments(): void
    {
        $dokki = '00000000-0000-4000-8000-000100000001';
        $maadi = '00000000-0000-4000-8000-000100000002';

        $adminList = [
            ['id' => '00000000-0000-4000-8000-000700000001', 'patient_id' => '00000000-0000-4000-8000-000600000001', 'branch_id' => $dokki, 'type' => 'متابعة حمل', 'time' => '09:00', 'status' => 'confirmed', 'notes' => null],
            ['id' => '00000000-0000-4000-8000-000700000002', 'patient_id' => '00000000-0000-4000-8000-000600000002', 'branch_id' => $dokki, 'type' => 'كشف طبي', 'time' => '09:30', 'status' => 'waiting', 'notes' => null],
            ['id' => '00000000-0000-4000-8000-000700000003', 'patient_id' => '00000000-0000-4000-8000-000600000003', 'branch_id' => $dokki, 'type' => 'استشارة حقن مجهري', 'time' => '10:00', 'status' => 'confirmed', 'notes' => 'مراجعة التحاليل'],
            ['id' => '00000000-0000-4000-8000-000700000004', 'patient_id' => '00000000-0000-4000-8000-000600000004', 'branch_id' => $maadi, 'type' => 'متابعة', 'time' => '10:30', 'status' => 'pending', 'notes' => null],
            ['id' => '00000000-0000-4000-8000-000700000005', 'patient_id' => '00000000-0000-4000-8000-000600000005', 'branch_id' => $dokki, 'type' => 'سونار 4D', 'time' => '11:00', 'status' => 'cancelled', 'notes' => 'تم الإلغاء بطلب المريضة'],
        ];

        foreach ($adminList as $a) {
            Appointment::create([
                'id' => $a['id'],
                'patient_id' => $a['patient_id'],
                'staff_id' => self::DR_STAFF_ID,
                'branch_id' => $a['branch_id'],
                'appointment_date' => '2024-01-20',
                'appointment_time' => $a['time'],
                'status' => $a['status'],
                'type' => $a['type'],
                'notes' => $a['notes'],
            ]);
        }

        $todayList = [
            ['id' => '00000000-0000-4000-8000-000700000011', 'patient_id' => '00000000-0000-4000-8000-000600000011', 'type' => 'متابعة حمل', 'time' => '09:00', 'status' => 'confirmed'],
            ['id' => '00000000-0000-4000-8000-000700000012', 'patient_id' => '00000000-0000-4000-8000-000600000012', 'type' => 'كشف طبي', 'time' => '09:30', 'status' => 'waiting'],
            ['id' => '00000000-0000-4000-8000-000700000013', 'patient_id' => '00000000-0000-4000-8000-000600000013', 'type' => 'استشارة حقن مجهري', 'time' => '10:00', 'status' => 'confirmed'],
            ['id' => '00000000-0000-4000-8000-000700000014', 'patient_id' => '00000000-0000-4000-8000-000600000014', 'type' => 'متابعة', 'time' => '10:30', 'status' => 'pending'],
            ['id' => '00000000-0000-4000-8000-000700000015', 'patient_id' => '00000000-0000-4000-8000-000600000015', 'type' => 'سونار', 'time' => '11:00', 'status' => 'confirmed'],
        ];

        foreach ($todayList as $a) {
            Appointment::create([
                'id' => $a['id'],
                'patient_id' => $a['patient_id'],
                'staff_id' => self::DR_STAFF_ID,
                'branch_id' => $dokki,
                'appointment_date' => Carbon::today()->toDateString(),
                'appointment_time' => $a['time'],
                'status' => $a['status'],
                'type' => $a['type'],
            ]);
        }
    }

    /**
     * admin/ivf/page.tsx — 4 active cycles. The mock's dayOfCycle/nextAppointment
     * live on the latest ivf_followup (their natural home in the schema).
     */
    private function seedIvfCycles(): void
    {
        $cycles = [
            ['id' => '00000000-0000-4000-8000-000800000001', 'patient_id' => '00000000-0000-4000-8000-000600000011', 'cycle_number' => 1, 'cycle_type' => 'icsi', 'protocol' => 'Long Protocol', 'start_date' => '2024-01-05', 'current_stage' => 'stimulation', 'day' => 8, 'next' => '2024-01-20'],
            ['id' => '00000000-0000-4000-8000-000800000002', 'patient_id' => '00000000-0000-4000-8000-000600000012', 'cycle_number' => 2, 'cycle_type' => 'ivf', 'protocol' => 'Antagonist', 'start_date' => '2024-01-03', 'current_stage' => 'egg_retrieval', 'day' => 12, 'next' => '2024-01-15'],
            ['id' => '00000000-0000-4000-8000-000800000003', 'patient_id' => '00000000-0000-4000-8000-000600000013', 'cycle_number' => 1, 'cycle_type' => 'icsi', 'protocol' => 'Short Protocol', 'start_date' => '2024-01-10', 'current_stage' => 'consultation', 'day' => 3, 'next' => '2024-01-18'],
            ['id' => '00000000-0000-4000-8000-000800000004', 'patient_id' => '00000000-0000-4000-8000-000600000014', 'cycle_number' => 1, 'cycle_type' => 'iui', 'protocol' => 'Natural', 'start_date' => '2024-01-08', 'current_stage' => 'embryo_transfer', 'day' => 15, 'next' => '2024-01-25'],
        ];

        foreach ($cycles as $i => $c) {
            IvfCycle::create([
                'id' => $c['id'],
                'patient_id' => $c['patient_id'],
                'staff_id' => self::DR_STAFF_ID,
                'cycle_number' => $c['cycle_number'],
                'cycle_type' => $c['cycle_type'],
                'protocol' => $c['protocol'],
                'start_date' => $c['start_date'],
                'current_stage' => $c['current_stage'],
            ]);

            IvfFollowup::create([
                'id' => '00000000-0000-4000-8000-00090000000' . ($i + 1),
                'cycle_id' => $c['id'],
                'followup_date' => $c['start_date'],
                'day_of_cycle' => $c['day'],
                'next_appointment' => $c['next'],
            ]);
        }
    }

    /**
     * contents: blog articles (blog/page.tsx), videos (videos/page.tsx),
     * FAQs (FAQSection.tsx). Display metadata without dedicated columns is kept in
     * the seo_* fields: articles → seo_description = read time;
     * videos → seo_title = duration, seo_keywords = views.
     */
    private function seedContents(): void
    {
        $cat = fn (string $name) => match ($name) {
            'الحقن المجهري' => '00000000-0000-4000-8000-000200000011',
            'متابعة الحمل' => '00000000-0000-4000-8000-000200000012',
            'جراحات المناظير' => '00000000-0000-4000-8000-000200000013',
            'أمراض النساء' => '00000000-0000-4000-8000-000200000014',
            'الخصوبة' => '00000000-0000-4000-8000-000200000015',
            'علاج العقم' => '00000000-0000-4000-8000-000200000016',
        };

        $articles = [
            ['n' => 1, 'title' => 'كل ما تحتاجين معرفته عن الحقن المجهري', 'excerpt' => 'الحقن المجهري (ICSI) هو أحد أكثر تقنيات الإخصاب المساعد تقدماً وفعالية. تعرفي على مراحل العملية ونسب النجاح والعوامل المؤثرة.', 'image' => '/images/blog/ivf.jpg', 'category' => 'الحقن المجهري', 'date' => '2024-01-15', 'read' => '8 دقائق'],
            ['n' => 2, 'title' => 'متابعة الحمل: دليلك الشامل للأشهر التسعة', 'excerpt' => 'متابعة الحمل المنتظمة ضرورية لصحة الأم والجنين. تعرفي على الفحوصات المطلوبة في كل مرحلة ونصائح للحفاظ على حمل صحي.', 'image' => '/images/blog/pregnancy.jpg', 'category' => 'متابعة الحمل', 'date' => '2024-01-12', 'read' => '10 دقائق'],
            ['n' => 3, 'title' => 'جراحات المناظير النسائية: تقنية متقدمة بأقل تدخل', 'excerpt' => 'جراحات المناظير توفر بديلاً آمناً وفعالاً للجراحات التقليدية. تعرفي على أنواعها ومميزاتها وفترة التعافي المتوقعة.', 'image' => '/images/blog/laparoscopy.jpg', 'category' => 'جراحات المناظير', 'date' => '2024-01-10', 'read' => '6 دقائق'],
            ['n' => 4, 'title' => 'تكيس المبايض: الأسباب والأعراض وطرق العلاج', 'excerpt' => 'متلازمة تكيس المبايض من أكثر اضطرابات الغدد الصماء شيوعاً. تعرفي على أحدث طرق التشخيص والعلاج.', 'image' => '/images/blog/pcos.jpg', 'category' => 'أمراض النساء', 'date' => '2024-01-08', 'read' => '7 دقائق'],
            ['n' => 5, 'title' => 'الأورام الليفية الرحمية: كل ما تحتاجين معرفته', 'excerpt' => 'الأورام الليفية شائعة ولكن معظمها حميد. تعرفي على الأعراض وخيارات العلاج المتاحة بما في ذلك العلاج بالمنظار.', 'image' => '/images/blog/fibroids.jpg', 'category' => 'أمراض النساء', 'date' => '2024-01-05', 'read' => '8 دقائق'],
            ['n' => 6, 'title' => 'تجميد البويضات: الحفاظ على الخصوبة للمستقبل', 'excerpt' => 'تجميد البويضات خيار متاح للنساء اللواتي يرغبن في تأجيل الإنجاب. تعرفي على العملية والعمر المناسب ونسب النجاح.', 'image' => '/images/blog/egg-freezing.jpg', 'category' => 'الخصوبة', 'date' => '2024-01-02', 'read' => '6 دقائق'],
        ];

        foreach ($articles as $a) {
            Content::create([
                'id' => '00000000-0000-4000-8000-000a0000000' . $a['n'],
                'type' => 'article',
                'title_ar' => $a['title'],
                'slug' => 'article-' . $a['n'],
                'excerpt_ar' => $a['excerpt'],
                'image_url' => $a['image'],
                'author_id' => self::DR_STAFF_ID,
                'category_id' => $cat($a['category']),
                'is_published' => true,
                'published_at' => $a['date'],
                'seo_description' => $a['read'],
            ]);
        }

        $videos = [
            ['n' => 1, 'yt' => 'vtSX64QP7ts', 'title' => 'معلومات مهمة عن الحقن المجهري', 'desc' => 'شرح تفصيلي عن عملية الحقن المجهري ومراحلها وأهم النصائح للنجاح', 'category' => 'الحقن المجهري', 'duration' => '10:25', 'views' => '15K', 'date' => '2024-01-15'],
            ['n' => 2, 'yt' => 'y02Pagf4lZ0', 'title' => 'متابعة الحمل - نصائح مهمة', 'desc' => 'كل ما تحتاجين معرفته عن متابعة الحمل والفحوصات الدورية المطلوبة', 'category' => 'متابعة الحمل', 'duration' => '08:30', 'views' => '12K', 'date' => '2024-01-10'],
            ['n' => 3, 'yt' => 'ykDMhc2Ma-0', 'title' => 'جراحات المناظير النسائية', 'desc' => 'شرح عن جراحات المناظير ومميزاتها وفترة التعافي المتوقعة', 'category' => 'جراحات المناظير', 'duration' => '12:15', 'views' => '8K', 'date' => '2024-01-05'],
            ['n' => 4, 'yt' => 'ZcqhfPNRZS4', 'title' => 'علاج تأخر الإنجاب', 'desc' => 'أسباب تأخر الإنجاب وطرق العلاج المتاحة ونسب النجاح', 'category' => 'علاج العقم', 'duration' => '15:40', 'views' => '20K', 'date' => '2024-01-01'],
        ];

        foreach ($videos as $v) {
            Content::create([
                'id' => '00000000-0000-4000-8000-000a0000001' . $v['n'],
                'type' => 'video',
                'title_ar' => $v['title'],
                'slug' => 'video-' . $v['n'],
                'excerpt_ar' => $v['desc'],
                'video_url' => $v['yt'],
                'author_id' => self::DR_STAFF_ID,
                'category_id' => $cat($v['category']),
                'is_published' => true,
                'published_at' => $v['date'],
                'seo_title' => $v['duration'],
                'seo_keywords' => $v['views'],
            ]);
        }

        $faqs = [
            ['q' => 'ما هي نسبة نجاح الحقن المجهري لديكم؟', 'a' => 'تصل نسب النجاح لدينا إلى 70% وهي من أعلى النسب في المنطقة. تعتمد النسبة على عدة عوامل منها: عمر الزوجة، جودة البويضات والحيوانات المنوية، وسبب العقم. نقوم بتقييم كل حالة بشكل فردي لتحديد أفضل خطة علاجية.'],
            ['q' => 'كم تستغرق دورة الحقن المجهري؟', 'a' => 'تستغرق دورة الحقن المجهري الكاملة من 4 إلى 6 أسابيع تقريباً. تبدأ بالتحضير والفحوصات، ثم تنشيط المبايض لمدة 10-14 يوماً، يليها سحب البويضات وعملية الحقن في المختبر، ثم زرع الأجنة وانتظار نتيجة تحليل الحمل.'],
            ['q' => 'هل جراحات المناظير آمنة؟', 'a' => 'نعم، جراحات المناظير تعتبر من أكثر الجراحات أماناً. نستخدم أحدث الأجهزة العالمية وتتميز بشقوق صغيرة جداً (5-10 ملم)، ألم أقل بعد العملية، تعافي سريع، وإقامة قصيرة بالمستشفى. معظم المريضات يعدن لنشاطهن الطبيعي خلال أيام قليلة.'],
            ['q' => 'ما هي خطوات متابعة الحمل لديكم؟', 'a' => 'نقدم برنامج متابعة حمل شامل يتضمن: زيارات دورية شهرية (وأكثر في الأشهر الأخيرة)، سونار دوري لمتابعة نمو الجنين، تحاليل دورية للاطمئنان على صحة الأم والجنين، متابعة خاصة للحمل عالي الخطورة، ونصائح غذائية وصحية مستمرة.'],
            ['q' => 'هل تقدمون استشارات عن بعد؟', 'a' => 'نعم، نقدم خدمة الاستشارات الإلكترونية عبر مكالمات الفيديو للحالات التي لا تستدعي فحصاً سريرياً. يمكنك حجز موعد استشارة عن بعد من خلال الموقع أو التواصل معنا عبر الواتساب.'],
            ['q' => 'كيف يمكنني حجز موعد؟', 'a' => 'يمكنك حجز موعدك بسهولة عبر: نموذج الحجز على الموقع، الاتصال بنا على أرقام العيادة، التواصل عبر الواتساب، أو الحضور شخصياً لأحد فروعنا. سيتم التأكيد معك على الموعد المناسب.'],
        ];

        foreach ($faqs as $i => $faq) {
            Content::create([
                'id' => '00000000-0000-4000-8000-000a0000002' . ($i + 1),
                'type' => 'faq',
                'title_ar' => $faq['q'],
                'content_ar' => $faq['a'],
                'slug' => 'faq-' . ($i + 1),
                'is_published' => true,
                'published_at' => Carbon::parse('2024-01-01')->addDays($i),
            ]);
        }
    }

    /**
     * TestimonialsSection.tsx — 5 testimonials. Mock fields without columns:
     * title_ar = service label, title_en = location.
     */
    private function seedReviews(): void
    {
        $testimonials = [
            ['name' => 'سارة أحمد', 'location' => 'القاهرة', 'content' => 'بعد سنوات من المحاولات، رزقني الله بتوأم بفضل الله ثم بفضل خبرة الدكتور محمد عوض. كان معنا في كل خطوة وأعطانا الأمل والثقة.', 'service' => 'الحقن المجهري'],
            ['name' => 'منى خالد', 'location' => 'الجيزة', 'content' => 'تجربتي مع الدكتور محمد في متابعة الحمل كانت رائعة. المتابعة الدقيقة والاهتمام بكل التفاصيل جعلتني أشعر بالأمان.', 'service' => 'متابعة الحمل'],
            ['name' => 'نورا محمد', 'location' => 'الإسكندرية', 'content' => 'أجريت عملية منظار رحم وكانت التجربة ممتازة. الدكتور شرح لي كل شيء بوضوح والتعافي كان سريعاً.', 'service' => 'جراحات المناظير'],
            ['name' => 'هالة عبدالله', 'location' => 'المنصورة', 'content' => 'الحمد لله رزقت بطفلتي الأولى بعد علاج تكيس المبايض. الدكتور محمد طبيب ماهر وإنسان راقي.', 'service' => 'علاج تكيس المبايض'],
            ['name' => 'ريم سعيد', 'location' => 'طنطا', 'content' => 'من أفضل أطباء النساء والتوليد. متابعة ممتازة، تعامل راقي، ونتائج مبهرة. أنصح به كل سيدة.', 'service' => 'النساء والتوليد'],
        ];

        foreach ($testimonials as $i => $t) {
            Review::create([
                'id' => '00000000-0000-4000-8000-000b0000000' . ($i + 1),
                'patient_name' => $t['name'],
                'rating' => 5,
                'title_ar' => $t['service'],
                'title_en' => $t['location'],
                'content_ar' => $t['content'],
                'is_approved' => true,
                'is_featured' => true,
            ]);
        }
    }

    /** Mirrors config/dashboard.php menu items into permissions/role_permissions. */
    private function seedPermissions(): void
    {
        foreach (config('dashboard.menu_items') as $i => $item) {
            $permission = Permission::create([
                'id' => sprintf('00000000-0000-4000-8000-000c000000%02d', $i + 1),
                'name' => 'access:' . trim($item['href'], '/'),
                'description_ar' => $item['name'],
                'group' => explode('/', trim($item['href'], '/'))[1] ?? 'dashboard',
            ]);

            foreach ($item['roles'] as $role) {
                RolePermission::create([
                    'role' => $role,
                    'permission_id' => $permission->id,
                ]);
            }
        }
    }

    /** Demo dashboard/marketing stats shown on the admin + public pages. */
    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'dashboard_stats', 'type' => 'json', 'group' => 'dashboard', 'value' => json_encode([
                ['title' => 'إجمالي المريضات', 'value' => '2,543', 'change' => '+12.5%', 'trend' => 'up', 'icon' => 'lucide-users', 'color' => 'bg-blue-500'],
                ['title' => 'مواعيد اليوم', 'value' => '28', 'change' => '+5.2%', 'trend' => 'up', 'icon' => 'lucide-calendar', 'color' => 'bg-green-500'],
                ['title' => 'العمليات الشهرية', 'value' => '156', 'change' => '-2.3%', 'trend' => 'down', 'icon' => 'lucide-stethoscope', 'color' => 'bg-purple-500'],
                ['title' => 'الإيرادات الشهرية', 'value' => '485,000', 'change' => '+18.7%', 'trend' => 'up', 'icon' => 'lucide-credit-card', 'color' => 'bg-yellow-500', 'currency' => 'جنيه'],
            ], JSON_UNESCAPED_UNICODE)],
            ['key' => 'ivf_stats', 'type' => 'json', 'group' => 'ivf', 'value' => json_encode([
                'active_cycles' => 24,
                'retrievals_today' => 3,
                'transfers_today' => 2,
                'success_rate' => '68%',
            ], JSON_UNESCAPED_UNICODE)],
            ['key' => 'ivf_today_tasks', 'type' => 'json', 'group' => 'ivf', 'value' => json_encode([
                ['time' => '09:00', 'task' => 'متابعة تنشيط - سارة أحمد', 'type' => 'follow-up'],
                ['time' => '10:00', 'task' => 'سحب بويضات - منى خالد', 'type' => 'retrieval'],
                ['time' => '11:30', 'task' => 'زرع أجنة - نورا أحمد', 'type' => 'transfer'],
                ['time' => '14:00', 'task' => 'نتيجة تحليل حمل - ريم سعيد', 'type' => 'test'],
            ], JSON_UNESCAPED_UNICODE)],
            ['key' => 'appointment_stats', 'type' => 'json', 'group' => 'appointments', 'value' => json_encode([
                ['label' => 'إجمالي المواعيد', 'value' => 28, 'color' => 'bg-blue-500'],
                ['label' => 'مؤكدة', 'value' => 18, 'color' => 'bg-green-500'],
                ['label' => 'في الانتظار', 'value' => 6, 'color' => 'bg-yellow-500'],
                ['label' => 'ملغية', 'value' => 4, 'color' => 'bg-red-500'],
            ], JSON_UNESCAPED_UNICODE)],
            ['key' => 'testimonial_stats', 'type' => 'json', 'group' => 'testimonials', 'value' => json_encode([
                ['value' => '4.9', 'label' => 'تقييم المرضى'],
                ['value' => '25000+', 'label' => 'مريضة سعيدة'],
                ['value' => '98%', 'label' => 'نسبة الرضا'],
                ['value' => '5000+', 'label' => 'قصة نجاح'],
            ], JSON_UNESCAPED_UNICODE)],
            ['key' => 'whatsapp_number', 'type' => 'string', 'group' => 'contact', 'value' => '201234567890'],
            ['key' => 'phone_display', 'type' => 'string', 'group' => 'contact', 'value' => '+20 123 456 7890'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
