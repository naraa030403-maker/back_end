<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('User', function (Blueprint $table) {
            $table->increments('UserID');
            $table->string('Username', 250)->unique();
            $table->string('PasswordHash', 250);
            $table->string('Email', 250)->unique();
            $table->unsignedInteger('RoleID');
            $table->unsignedInteger('DepartmentID')->nullable();
            $table->dateTime('CreatedAt')->useCurrent();
            $table->dateTime('LastLogin')->nullable();
            $table->tinyInteger('Status')->default(1);

            $table->foreign('RoleID', 'fk_user_role')
                ->references('RoleID')->on('Role')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('DepartmentID', 'fk_user_department')
                ->references('DepartmentID')->on('Department')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->index('RoleID', 'idx_user_role');
            $table->index('DepartmentID', 'idx_user_department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('User');
    }
};
