<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $table) {
            $table->id('msg_id');

            $table->foreignId('sender_id')
                  ->constrained('users', 'user_id')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreignId('receiver_id')
                  ->constrained('users', 'user_id')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreignId('job_id')
                  ->nullable()
                  ->constrained('jobs', 'job_id')
                  ->cascadeOnUpdate()
                  ->nullOnDelete(); // keep DM history even if job is deleted

            $table->text('content');
            $table->timestamp('timestamp')->useCurrent();
            $table->timestamps();

            $table->index(['sender_id', 'receiver_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('messages');
    }
};
