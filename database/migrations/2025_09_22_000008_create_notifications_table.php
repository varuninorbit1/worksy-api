<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notif_id');
            $table->foreignId('user_id')
                  ->constrained('users', 'user_id')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->text('message');
            $table->string('status')->default('unread')->index(); // unread/read
            $table->timestamp('created_at')->useCurrent();
            // no updated_at needed, but keep if you want:
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('notifications');
    }
};
