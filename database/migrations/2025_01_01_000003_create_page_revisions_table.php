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
        Schema::create(Tables::PageRevisions->name(), function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained(Tables::Pages->name())->cascadeOnDelete();
            $table->json('snapshot');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Tables::PageRevisions->name());
    }
};
