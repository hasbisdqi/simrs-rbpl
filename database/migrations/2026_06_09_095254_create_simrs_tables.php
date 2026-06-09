<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Update Users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->string('unit')->nullable();
            $table->boolean('is_active')->default(true);
        });

        // 2. Patients
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('no_rm')->unique();
            $table->string('nik')->unique()->nullable();
            $table->string('name');
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable();
            $table->text('address_details')->nullable();
            $table->text('allergies')->nullable();
            $table->timestamps();
        });

        // Items
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // Obat, Lab, Rad, Tindakan, ATK
            $table->string('code')->nullable();
            $table->string('name');
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->date('expired_date')->nullable();
            $table->timestamps();
        });

        // Beds
        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->string('ward_name');
            $table->string('class'); // VIP, 1, 2, 3
            $table->string('bed_number');
            $table->string('status')->default('Vacant'); // Vacant, Occupied, Under-cleaning
            $table->timestamps();
        });

        // 3. Visits
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('bed_id')->nullable()->constrained('beds')->nullOnDelete();
            $table->string('visit_type'); // Poli, IGD, Inap
            $table->string('queue_number')->nullable();
            $table->string('guarantor')->nullable(); // Umum, BPJS, Asuransi
            $table->string('status')->default('Waiting'); // Waiting, In-Progress, Admitted, Finished
            $table->timestamps(); 
        });

        // Medical Records
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->unique()->constrained('visits')->cascadeOnDelete(); // 1-to-1
            $table->integer('triage_esi')->nullable(); // Level 1-5
            $table->json('vitals')->nullable();
            $table->text('subjective')->nullable();
            $table->text('objective')->nullable();
            $table->text('assessment')->nullable();
            $table->text('plan')->nullable();
            $table->string('icd10_code')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        // 4. Orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits')->cascadeOnDelete();
            $table->string('order_type'); // Lab, Rad, Resep
            $table->string('status')->default('Pending'); // Pending, In-Progress, Validated, Finished
            $table->text('clinical_notes')->nullable();
            $table->text('expertise_text')->nullable();
            $table->string('file_path')->nullable(); // Khusus rontgen
            $table->timestamps();
        });

        // Order Details
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->integer('qty')->default(1);
            $table->string('dosage_rules')->nullable(); // Aturan pakai
            $table->string('result_value')->nullable(); // Angka hasil lab
            $table->string('result_flag')->nullable(); // Normal, High, Low
            $table->timestamps();
        });

        // 5. Invoices
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->unique()->constrained('visits')->cascadeOnDelete(); // 1-to-1
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('insurance_covered', 15, 2)->default(0);
            $table->decimal('patient_paid', 15, 2)->default(0);
            $table->string('payment_method')->nullable();
            $table->string('status')->default('Belum Lunas'); // Belum Lunas, Lunas
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('items');
        Schema::dropIfExists('patients');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'unit', 'is_active']);
        });
        Schema::dropIfExists('roles');
    }
};
