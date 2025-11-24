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
    Schema::create('accounts', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('cnic');
        $table->string('account_no')->unique();
        $table->string('account_type');
        $table->string('city');
        $table->string('address');
        $table->string('email')->unique();
        $table->string('password');
        $table->decimal('balance', 15, 2)->default(0);
        $table->string('source')->nullable();
        $table->string('contact')->nullable();
        //$table->string('photo')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
