<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('contact_email');
            $table->string('phone', 30)->nullable();
            $table->string('industry', 80)->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'contact_email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};