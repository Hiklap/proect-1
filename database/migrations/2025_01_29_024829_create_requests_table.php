<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('address');
            $table->string('contact_details');
            $table->date('desired_date');
            $table->time('desired_time');
            $table->enum('service_type', ['общий клининг', 'генеральная уборка', 'послестроительная уборка', 'химчистка ковров и мебели', 'Иная услуга']);
            $table->text('other_service_description')->nullable();
            $table->enum('payment_type', ['наличные', 'банковская карта']);
            $table->enum('status', ['новая заявка', 'услуга оказана', 'услуга отменена']);
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
