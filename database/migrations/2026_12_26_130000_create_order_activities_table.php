<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_activities', function (Blueprint $table) {
            $table->id();
            // No foreign key: entries must outlive the order they describe.
            $table->unsignedBigInteger('order_id')->index();
            $table->string('order_number')->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Copied, so the name survives if the account is deleted.
            $table->string('user_name');
            $table->string('action', 20);
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_activities');
    }
};
