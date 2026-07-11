<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Field-by-field port of src/db/schema.ts (Drizzle → Laravel).
 * Enum columns are stored as strings and cast to PHP backed enums on the models.
 * Table order is FK-safe (fixes the Drizzle forward references
 * staff→branches and pregnancies→ivf_cycles).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_ar', 200);
            $table->string('name_en', 200)->nullable();
            $table->text('address_ar');
            $table->text('address_en')->nullable();
            $table->string('phone', 20);
            $table->string('phone_alt', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('google_maps_url', 500)->nullable();
            $table->jsonb('working_hours')->nullable();
            $table->boolean('is_main')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('service_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_ar', 200);
            $table->string('name_en', 200)->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('slug', 200)->unique()->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('category_id')->nullable()->constrained('service_categories');
            $table->string('name_ar', 200);
            $table->string('name_en', 200)->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->text('short_desc_ar')->nullable();
            $table->text('short_desc_en')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('duration')->nullable(); // in minutes
            $table->string('icon', 100)->nullable();
            $table->string('image_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('seo_title', 100)->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->foreignUuid('branch_id')->nullable()->constrained('branches');
            $table->string('first_name_ar', 100);
            $table->string('last_name_ar', 100);
            $table->string('first_name_en', 100)->nullable();
            $table->string('last_name_en', 100)->nullable();
            $table->string('title', 100)->nullable();
            $table->string('specialization', 200)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('bio')->nullable();
            $table->text('bio_en')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->decimal('consultation_fee', 10, 2)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('patients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained('users');
            $table->string('file_number', 50)->unique()->nullable();
            $table->string('first_name_ar', 100);
            $table->string('last_name_ar', 100);
            $table->string('first_name_en', 100)->nullable();
            $table->string('last_name_en', 100)->nullable();
            $table->string('phone', 20);
            $table->string('phone_alt', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('national_id', 20)->nullable();
            $table->string('gender', 10)->default('female'); // gender enum
            $table->string('blood_type', 5)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('emergency_contact', 100)->nullable();
            $table->string('emergency_phone', 20)->nullable();
            $table->jsonb('medical_history')->nullable();
            $table->text('allergies')->nullable();
            $table->text('chronic_diseases')->nullable();
            $table->text('current_medications')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_vip')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients');
            $table->foreignUuid('staff_id')->nullable()->constrained('staff');
            $table->foreignUuid('branch_id')->constrained('branches');
            $table->foreignUuid('service_id')->nullable()->constrained('services');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->time('end_time')->nullable();
            $table->string('status', 20)->default('pending'); // appointment_status enum
            $table->string('type', 50)->nullable(); // consultation, follow-up, procedure
            $table->text('notes')->nullable();
            $table->text('patient_notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->boolean('reminder_sent')->default(false);
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('medical_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients');
            $table->foreignUuid('staff_id')->nullable()->constrained('staff');
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments');
            $table->string('record_type', 50); // consultation, lab, imaging, prescription
            $table->string('title', 200)->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('symptoms')->nullable();
            $table->text('treatment')->nullable();
            $table->jsonb('prescription')->nullable();
            $table->jsonb('vitals')->nullable();
            $table->jsonb('attachments')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_confidential')->default(false);
            $table->timestamps();
        });

        Schema::create('ivf_cycles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients');
            $table->foreignUuid('staff_id')->nullable()->constrained('staff');
            $table->integer('cycle_number');
            $table->string('cycle_type', 20); // ivf, icsi, iui
            $table->string('protocol', 100)->nullable();
            $table->date('start_date');
            $table->string('current_stage', 30)->default('consultation'); // ivf_stage enum
            $table->date('stimulation_start_date')->nullable();
            $table->date('egg_retrieval_date')->nullable();
            $table->date('embryo_transfer_date')->nullable();
            $table->date('pregnancy_test_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('eggs_retrieved')->nullable();
            $table->integer('eggs_mature')->nullable();
            $table->integer('eggs_fertilized')->nullable();
            $table->integer('embryos_formed')->nullable();
            $table->integer('embryos_transferred')->nullable();
            $table->integer('embryos_frozen')->nullable();
            $table->boolean('is_pregnant')->nullable();
            $table->string('outcome', 50)->nullable();
            $table->jsonb('medications')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('ivf_followups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cycle_id')->constrained('ivf_cycles');
            $table->date('followup_date');
            $table->integer('day_of_cycle')->nullable();
            $table->integer('follicle_count')->nullable();
            $table->jsonb('follicle_details')->nullable();
            $table->decimal('endometrium_thickness', 5, 2)->nullable();
            $table->decimal('e2_level', 10, 2)->nullable();
            $table->decimal('lh_level', 10, 2)->nullable();
            $table->decimal('progesterone_level', 10, 2)->nullable();
            $table->jsonb('medications')->nullable();
            $table->jsonb('ultrasound_images')->nullable();
            $table->text('instructions')->nullable();
            $table->date('next_appointment')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('embryos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cycle_id')->constrained('ivf_cycles');
            $table->integer('embryo_number');
            $table->string('quality', 20)->nullable();
            $table->string('grade', 20)->nullable();
            $table->integer('cell_count')->nullable();
            $table->integer('fragmentation_percent')->nullable();
            $table->string('status', 50)->default('fresh'); // fresh, frozen, transferred, discarded
            $table->date('freeze_date')->nullable();
            $table->date('thaw_date')->nullable();
            $table->date('transfer_date')->nullable();
            $table->string('storage_location', 100)->nullable();
            $table->string('pgs_result', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('pregnancies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients');
            $table->date('lmp_date')->nullable(); // Last Menstrual Period
            $table->date('edd_date')->nullable(); // Expected Delivery Date
            $table->date('conception_date')->nullable();
            $table->string('conception_method', 50)->nullable(); // natural, ivf, icsi, iui
            $table->foreignUuid('ivf_cycle_id')->nullable()->constrained('ivf_cycles');
            $table->boolean('is_high_risk')->default(false);
            $table->jsonb('risk_factors')->nullable();
            $table->string('status', 50)->default('ongoing'); // ongoing, delivered, miscarriage, terminated
            $table->date('delivery_date')->nullable();
            $table->string('delivery_type', 50)->nullable();
            $table->text('delivery_notes')->nullable();
            $table->string('baby_gender', 10)->nullable();
            $table->decimal('baby_weight', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('pregnancy_followups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('pregnancy_id')->constrained('pregnancies');
            $table->foreignUuid('staff_id')->nullable()->constrained('staff');
            $table->date('followup_date');
            $table->integer('gestational_week')->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->string('blood_pressure', 20)->nullable();
            $table->integer('fetal_heart_rate')->nullable();
            $table->decimal('fundal_height', 5, 2)->nullable();
            $table->text('ultrasound_notes')->nullable();
            $table->jsonb('ultrasound_images')->nullable();
            $table->jsonb('lab_results')->nullable();
            $table->text('symptoms')->nullable();
            $table->text('recommendations')->nullable();
            $table->date('next_appointment')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('surgeries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients');
            $table->foreignUuid('staff_id')->nullable()->constrained('staff');
            $table->foreignUuid('branch_id')->nullable()->constrained('branches');
            $table->string('surgery_type', 30); // surgery_type enum
            $table->string('surgery_name', 200);
            $table->timestamp('scheduled_date')->nullable();
            $table->timestamp('actual_date')->nullable();
            $table->integer('duration')->nullable(); // in minutes
            $table->string('anesthesia_type', 100)->nullable();
            $table->text('pre_op_diagnosis')->nullable();
            $table->text('post_op_diagnosis')->nullable();
            $table->text('procedure')->nullable();
            $table->text('findings')->nullable();
            $table->text('complications')->nullable();
            $table->string('status', 50)->default('scheduled');
            $table->text('operative_notes')->nullable();
            $table->jsonb('attachments')->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('invoice_number', 50)->unique();
            $table->foreignUuid('patient_id')->constrained('patients');
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments');
            $table->foreignUuid('surgery_id')->nullable()->constrained('surgeries');
            $table->foreignUuid('ivf_cycle_id')->nullable()->constrained('ivf_cycles');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->string('status', 20)->default('pending'); // payment_status enum
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->jsonb('items')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained('invoices');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method', 50);
            $table->string('transaction_id', 100)->nullable();
            $table->string('status', 20)->default('pending'); // payment_status enum
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('contents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 30); // content_type enum
            $table->string('title_ar', 300);
            $table->string('title_en', 300)->nullable();
            $table->string('slug', 300)->unique()->nullable();
            $table->text('content_ar')->nullable();
            $table->text('content_en')->nullable();
            $table->text('excerpt_ar')->nullable();
            $table->text('excerpt_en')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->foreignUuid('author_id')->nullable()->constrained('staff');
            $table->foreignUuid('category_id')->nullable()->constrained('service_categories');
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->integer('view_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title', 100)->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->nullable()->constrained('patients');
            $table->string('patient_name', 100)->nullable();
            $table->integer('rating');
            $table->string('title_ar', 200)->nullable();
            $table->string('title_en', 200)->nullable();
            $table->text('content_ar')->nullable();
            $table->text('content_en')->nullable();
            $table->foreignUuid('service_id')->nullable()->constrained('services');
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_success_story')->default(false);
            $table->text('reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->string('email', 255)->nullable();
            $table->string('phone', 20);
            $table->string('subject', 200)->nullable();
            $table->text('message');
            $table->string('source', 50)->nullable(); // website, whatsapp, phone
            $table->string('status', 20)->default('unread'); // message_status enum
            $table->foreignUuid('assigned_to')->nullable()->constrained('staff');
            $table->text('reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('email', 255)->unique();
            $table->string('name', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('subscribed_at')->useCurrent();
            $table->timestamp('unsubscribed_at')->nullable();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained('users');
            $table->string('action', 100);
            $table->string('entity_type', 100)->nullable();
            $table->uuid('entity_id')->nullable();
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->string('ip_address', 50)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 50)->default('string');
            $table->string('group', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100)->unique(); // e.g., 'view_patients', 'edit_medical_records'
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('group', 100)->nullable(); // e.g., 'patients', 'appointments'
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('role', 50); // user_role enum
            $table->foreignUuid('permission_id')->constrained('permissions');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('contents');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('surgeries');
        Schema::dropIfExists('pregnancy_followups');
        Schema::dropIfExists('pregnancies');
        Schema::dropIfExists('embryos');
        Schema::dropIfExists('ivf_followups');
        Schema::dropIfExists('ivf_cycles');
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
        Schema::dropIfExists('branches');
    }
};
