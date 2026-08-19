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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('queue_number')->nullable();
            $table->foreignId('outlet_id')->constrained('outlets')->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->foreignId('shift_id')->constrained('shifts')->onDelete('cascade');
            $table->string('order_type'); // WALK_IN, PRE_ORDER
            $table->date('pickup_date')->nullable();
            $table->time('pickup_time')->nullable();
            $table->string('status')->default('WAITING'); // SCHEDULED, WAITING, READY, COMPLETED, CANCELLED
            $table->string('payment_status')->default('UNPAID'); // UNPAID, PARTIAL, PAID
            $table->decimal('total_amount', 15, 2);
            $table->timestamp('ordered_at')->useCurrent();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('completed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
