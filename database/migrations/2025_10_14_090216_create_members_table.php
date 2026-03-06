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
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('gender', ['Male','Female']);
        $table->date('registration_date');
        $table->string('contact_number');
        $table->text('address');
        $table->string('plan');
        $table->string('service');
        $table->decimal('total_amount', 8, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('members');
}

};
