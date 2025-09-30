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
        Schema::create('projects', function (Blueprint $table) {
            $table->id(); // id int PK auto increment
            $table->string('project_code')->unique(); // unieke projectcode
            $table->string('name'); // projectnaam
            $table->enum('status', ['planned', 'active', 'on_hold', 'completed', 'cancelled']); // enum status
            $table->date('start_date'); // startdatum
            $table->timestamps(); // created_at + updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

