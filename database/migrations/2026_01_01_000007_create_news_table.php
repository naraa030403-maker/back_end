<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('News', function (Blueprint $table) {
            $table->increments('NewsID');
            $table->string('Title', 250);
            $table->text('Content');
            $table->string('Image', 500)->nullable();
            $table->unsignedInteger('DepartmentID');
            $table->unsignedInteger('ProfessionID')->nullable();
            $table->unsignedInteger('NewsTypeID');
            $table->unsignedInteger('CreatedBy');
            $table->dateTime('CreatedAt')->useCurrent();
            $table->dateTime('UpdatedAt')->nullable()->useCurrentOnUpdate();
            $table->tinyInteger('Status')->default(1);

            $table->foreign('DepartmentID', 'fk_news_department')
                ->references('DepartmentID')->on('Department')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('ProfessionID', 'fk_news_profession')
                ->references('ProfessionID')->on('Profession')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('NewsTypeID', 'fk_news_type')
                ->references('NewsTypeID')->on('NewsType')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('CreatedBy', 'fk_news_user')
                ->references('UserID')->on('User')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index('DepartmentID', 'idx_news_department');
            $table->index('ProfessionID', 'idx_news_profession');
            $table->index('NewsTypeID', 'idx_news_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('News');
    }
};
