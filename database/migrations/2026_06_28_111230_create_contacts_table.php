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
        Schema::create('contacts', function (Blueprint $table) {

            $table->id();

            $table->uuid('uuid')->unique();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('first_name');

            $table->string('last_name')->nullable();

            $table->string('designation')->nullable();

            $table->string('department')->nullable();

            $table->string('email')->nullable();

            $table->string('phone',30)->nullable();

            $table->string('mobile',30)->nullable();

            $table->string('whatsapp',30)->nullable();

            $table->boolean('is_primary')->default(false);

            $table->text('notes')->nullable();

            $table->boolean('status')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
