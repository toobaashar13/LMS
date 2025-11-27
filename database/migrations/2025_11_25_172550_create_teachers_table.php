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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('tenant_id');      // School / Tenant ID
            $table->string('first_name');                 // First name
            $table->string('last_name');                  // Last name
            $table->string('cnic_number')->unique();      // CNIC
            $table->string('email')->unique();            // Email
            $table->string('phone_number')->nullable();   // Phone
            $table->text('address')->nullable();          // Address
            $table->string('city')->nullable();           // City
            $table->string('province')->nullable();       // Province / State
            $table->string('postal_code')->nullable();    // ZIP code
            $table->tinyInteger('status')->default(1);   // 1=Active, 0=Inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
