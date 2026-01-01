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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id(); // 1. Auto-incrementing ID
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // 2. The Relationship
        $table->dateTime('start_time'); // 3. The "When"
        $table->dateTime('end_time');
        $table->string('status')->default('confirmed'); // 4. The State
        $table->timestamps(); // Created_at, Updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
