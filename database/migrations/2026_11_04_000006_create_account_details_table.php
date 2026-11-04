<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('roblox_username');
            $table->unsignedInteger('account_age_days')->nullable();
            $table->unsignedInteger('robux_balance')->default(0);
            $table->boolean('has_premium')->default(false);
            $table->boolean('has_email_access')->default(false);
            // Pakai cast 'encrypted' di model AccountDetail
            $table->text('credentials_encrypted')->nullable();
            $table->text('limited_items_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_details');
    }
};
