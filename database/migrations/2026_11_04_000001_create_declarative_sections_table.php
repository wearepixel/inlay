<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use WeArePixel\Inlay\Support\Tables;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Tables::DeclarativeSections->name(), function (Blueprint $table) {
            $table->id();
            $table->string('handle')->unique();
            $table->json('definition');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Tables::DeclarativeSections->name());
    }
};
