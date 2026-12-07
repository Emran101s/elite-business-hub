<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('depends_on_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->string('title');
            $table->string('workstream')->nullable();
            $table->string('tags')->nullable();
            $table->string('status')->default('To do');
            $table->string('priority')->default('Medium');
            $table->date('start_on')->nullable();
            $table->date('due_on')->nullable();
            $table->boolean('is_milestone')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('calendar_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('category');
            $table->date('date');
            $table->string('starts_at', 5)->nullable();
            $table->string('ends_at', 5)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('opportunities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('stage')->default('Qualified');
            // Money is stored in fils (1 JOD = 1000 fils) to avoid rounding errors.
            $table->unsignedBigInteger('amount_fils')->default(0);
            $table->unsignedTinyInteger('confidence')->default(0);
            $table->string('next_action')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('calendar_entries');
        Schema::dropIfExists('tasks');
    }
};
