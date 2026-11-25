<?php

use App\Enums\DealerVerificationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dealer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('business_name');
            $table->string('contact_person');
            $table->string('business_phone', 45);
            $table->string('business_email');
            $table->string('business_address');
            $table->foreignId('city_id')->nullable()->constrained('cities');
            $table->text('description')->nullable();
            $table->string('verification_status', 20)->default(DealerVerificationStatus::Pending->value);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dealer_profiles');
    }
};