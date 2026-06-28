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
        Schema::create('companies', function (Blueprint $table) {

            $table->id();

            $table->uuid('uuid')->unique();

            $table->string('company_code')->unique();

            $table->string('company_name');

            $table->string('company_type')->nullable();

            $table->string('email')->nullable();

            $table->string('phone',30)->nullable();

            $table->string('website')->nullable();

            $table->string('vat_number')->nullable();

            $table->text('billing_address')->nullable();

            $table->text('delivery_address')->nullable();

            $table->string('country')->default('United Kingdom');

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
        Schema::dropIfExists('companies');
    }
};
