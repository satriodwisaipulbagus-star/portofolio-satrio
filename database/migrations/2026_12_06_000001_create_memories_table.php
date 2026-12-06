<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memories', function (Blueprint $table) {
            $table->id();
            $table->string('caption')->nullable();
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Pindahkan foto yang sudah terdaftar di config/portfolio.php (hanya yang filenya benar-benar ada)
        $now = now();
        $order = 1;

        foreach (config('portfolio.memories', []) as $memory) {
            $image = $memory['image'] ?? null;

            if (blank($image) || ! file_exists(public_path($image))) {
                continue;
            }

            DB::table('memories')->insert([
                'caption' => $memory['caption'] ?? null,
                'image' => $image,
                'sort_order' => $order++,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('memories');
    }
};
