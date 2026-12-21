<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('country_states', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('source_id')->unique(); // id from source dataset
            $table->string('name');
            $table->unsignedBigInteger('country_source_id')->index();
            $table->string('country_code', 2)->index();
            $table->string('country_name');
            $table->string('state_code', 20)->nullable();
            $table->string('type', 50)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();

            $table->unique(['country_code', 'state_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_states');
    }
};
