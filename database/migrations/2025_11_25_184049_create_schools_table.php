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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('name');           // School name
            $table->text('address');          // School address
            $table->string('city');           // City
            $table->string('province');       // Province/State
            $table->string('postal_code');    // ZIP code
            $table->string('phone_number');   // Contact number
            $table->string('email');          // Official email
            $table->string('principal_name'); // Principal name
            $table->year('established_year'); // Established year
            $table->string('website');        // Website URL
            $table->tinyInteger('status')->default(1); // 1 = Active, 0 = Inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
