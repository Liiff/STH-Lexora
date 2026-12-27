<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon', 100)->default('gavel');
            $table->text('short_description')->nullable();
            $table->longText('description');
            $table->text('hero_description')->nullable();
            $table->text('scope')->nullable();
            $table->text('requirements')->nullable();
            $table->text('schedule')->nullable();
            $table->text('contact')->nullable();
            $table->text('notes')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_services');
    }
};
