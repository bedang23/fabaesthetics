<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "Trusted by celebrities" on the home page, managed in Admin → Celebrities (was hard-coded in config/clinic.php).
 * Seeds the three existing photos so the home page looks the same after migrating.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('celebrities')) {
            Schema::create('celebrities', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('image');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();
            });
        }
        if (DB::table('celebrities')->count() === 0) {
            $seed = [
                ['Dixita Patel', 'assets/images/celebs/dixita-patel.jpg'],
                ['Richa Rathore', 'assets/images/celebs/richa-rathore.jpg'],
                ['Sonam Arora', 'assets/images/celebs/sonam-arora.jpg'],
            ];
            foreach ($seed as $i => [$name, $image]) {
                DB::table('celebrities')->insert([
                    'name' => $name, 'image' => $image, 'sort_order' => ($i + 1) * 10, 'is_visible' => true,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('celebrities');
    }
};
