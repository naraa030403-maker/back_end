<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('Department', function (Blueprint $table) {
            $table->increments('DepartmentID');
            $table->string('DepartmentName', 250);
            $table->unsignedInteger('SchoolID');
            $table->string('Logo', 500)->nullable();
            $table->text('Description')->nullable();

            $table->foreign('SchoolID', 'fk_department_school')
                ->references('SchoolID')->on('School')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->index('SchoolID', 'idx_department_school');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Department');
    }
};
