<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advertisement_packages', function (Blueprint $table) {
            $table->unsignedSmallInteger('slots')->default(1);
        });

        Schema::table('dealer_profiles', function (Blueprint $table) {
            $table->unsignedInteger('advertisement_slots')->default(0);
        });

        $now = now();

        $packages = [
            [5, 500, 'Advertise 5 cars for 500 AED. Upload your transfer receipt. An administrator verifies it before the cars can go live.'],
            [10, 1000, 'Advertise 10 cars for 1000 AED. Upload your transfer receipt. An administrator verifies it before the cars can go live.'],
            [15, 1300, 'Advertise 15 cars for 1300 AED. Upload your transfer receipt. An administrator verifies it before the cars can go live.'],
        ];

        foreach ($packages as [$slots, $price, $description]) {
            $name = $slots.' cars';
            $values = [
                'price' => $price,
                'duration_days' => 30,
                'slots' => $slots,
                'description' => $description,
                'is_active' => true,
                'updated_at' => $now,
            ];

            $existing = DB::table('advertisement_packages')->where('name', $name)->first();

            if ($existing) {
                DB::table('advertisement_packages')->where('id', $existing->id)->update($values);
            } else {
                DB::table('advertisement_packages')->insert($values + [
                    'name' => $name,
                    'created_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('dealer_profiles', function (Blueprint $table) {
            $table->dropColumn('advertisement_slots');
        });

        Schema::table('advertisement_packages', function (Blueprint $table) {
            $table->dropColumn('slots');
        });
    }
};
