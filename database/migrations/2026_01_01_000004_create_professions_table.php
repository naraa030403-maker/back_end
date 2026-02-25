<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('Profession', function (Blueprint $table) {
            $table->increments('ProfessionID');
            $table->string('ProfessionName', 250);
            $table->text('Description')->nullable();
            $table->unsignedInteger('DepartmentID');

            $table->foreign('DepartmentID', 'fk_profession_department')
                ->references('DepartmentID')->on('Department')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->index('DepartmentID', 'idx_profession_department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Profession');
    }
};
