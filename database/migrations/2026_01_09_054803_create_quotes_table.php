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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('mode')->nullable();
            $table->string('origin');
            $table->string('destination');
            $table->string('cargo_type');
            $table->date('cargo_ready_by');
            $table->integer('pieces');
            $table->decimal('weight', 10, 2);
            $table->boolean('dangerous_goods')->default(false);
            $table->boolean('cargo_aircraft_only')->default(false);
            $table->boolean('screened_cargo')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
