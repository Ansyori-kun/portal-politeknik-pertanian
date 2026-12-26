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
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 150)->unique();
            $table->enum('degree', ['D3', 'D4'])->default('D3');
            $table->string('accreditation', 50)->default('Baik Sekali');
            $table->unsignedTinyInteger('duration_semesters')->default(6);
            $table->text('description');
            $table->string('image', 2048)->nullable();
            $table->string('icon', 50)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_featured', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
