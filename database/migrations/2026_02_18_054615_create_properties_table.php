<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->longText('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);

            $table->string('location')->nullable();
            $table->string('address')->nullable();

            $table->string('image')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['active','inactive'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
