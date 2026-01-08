<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('workers', function (Blueprint $table) {
            $table->id('worker_id');
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users', 'user_id')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete(); // deleting the user deletes worker profile
            $table->json('skills')->nullable();       // or ->text('skills')
            $table->text('experience')->nullable();   // years/description
            $table->json('availability')->nullable(); // schedule or flags
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('workers');
    }
};
