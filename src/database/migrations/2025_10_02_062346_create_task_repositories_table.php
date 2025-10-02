<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    #todo delete
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_repositories', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('title');
            $table->string('description');
            $table->enum('status', ['open', 'in progress', 'completed'])->default('open');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_repositories');
    }
};
