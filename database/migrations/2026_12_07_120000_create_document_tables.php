<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->string('type');
            // Unique across soft-deleted rows too, so a number is never issued twice.
            $table->string('number')->unique();
            $table->foreignId('client_id')->constrained();
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('Draft');
            $table->date('issued_on')->nullable();
            $table->date('due_on')->nullable();
            $table->text('terms')->nullable();
            // Client details as they were when the document left Draft.
            $table->json('client_snapshot')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('document_lines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->string('description');
            // Thousandths of a unit, and fils per unit.
            $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('rate_fils');
            // [{name, rate (thousandths of a percent), compound}]
            $table->json('taxes');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_lines');
        Schema::dropIfExists('documents');
    }
};
