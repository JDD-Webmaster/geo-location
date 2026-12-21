<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('source_id')->unique(); // id from source dataset
            $table->string('name');
            $table->string('iso2', 2)->unique();
            $table->string('iso3', 3)->nullable()->unique();
            $table->string('numeric_code', 3)->nullable();
            $table->string('phone_code', 20)->nullable()->index();
            $table->string('capital')->nullable();
            $table->string('currency', 10)->nullable();
            $table->string('currency_name')->nullable();
            $table->string('currency_symbol', 20)->nullable();
            $table->string('tld', 20)->nullable();
            $table->string('native')->nullable();
            $table->string('region')->nullable()->index();
            $table->string('region_id', 20)->nullable();
            $table->string('subregion')->nullable()->index();
            $table->string('subregion_id', 20)->nullable();
            $table->string('nationality')->nullable();
            $table->json('timezones')->nullable();
            $table->json('translations')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('emoji', 20)->nullable();
            $table->string('emoji_u', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
