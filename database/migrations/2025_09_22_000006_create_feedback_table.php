<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id('feedback_id');
            $table->foreignId('job_id')
                  ->constrained('jobs', 'job_id')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1..5
            $table->text('comments')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();

            // If you want one feedback per job, uncomment next line:
            // $table->unique('job_id');
        });
    }

    public function down(): void {
        Schema::dropIfExists('feedback');
    }
};
