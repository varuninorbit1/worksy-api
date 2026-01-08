<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->bigIncrements('job_id');

            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('worker_id')->nullable();

            // category stored as JSON (as per screenshot)
            $table->json('category');

            $table->string('status', 255);

            $table->timestamps();

            // Indexes (as shown)
            $table->index('customer_id');
            $table->index('worker_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
