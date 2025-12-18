<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('upazila_thana');
            $table->string('district');
            $table->text('order_note')->nullable();

            $table->enum('payment_method', ['cod', 'online']);
            $table->enum('delivery_method', ['home', 'express']);
            $table->decimal('delivery_charge', 8, 2)->default(0);

            
            $table->unsignedBigInteger('user_id')->nullable();

            $table->decimal('total_amount', 12, 2)->default(0);     
            $table->string('status')->default('pending');           

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};