<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('genre');
            $table->string('duration'); // e.g. "129 menit"
            $table->string('rating')->default('SU'); // SU, 13+, 17+
            $table->float('score')->default(0);
            $table->text('synopsis');
            $table->string('poster_url')->nullable();
            $table->boolean('is_now_showing')->default(true);
            $table->date('release_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
