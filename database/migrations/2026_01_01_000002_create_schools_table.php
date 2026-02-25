<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('School', function (Blueprint $table) {
            $table->increments('SchoolID');
            $table->string('SchoolName', 250);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('School');
    }
};
