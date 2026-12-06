<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('booking_code', 30)->unique();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->dateTime('actual_returned_date')->nullable();
            $table->unsignedInteger('total_days');
            $table->decimal('base_price', 12, 2)->default(0);
            $table->decimal('extra_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('pickup_location')->nullable();
            $table->enum('status', ['pending_payment', 'confirmed', 'ongoing', 'completed', 'cancelled', 'expired'])->default('pending_payment');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index([
                'vehicle_id',
                'start_date',
                'end_date',
            ]);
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
