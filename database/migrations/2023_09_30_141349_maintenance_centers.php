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
        Schema::create('maintenance_center', function (Blueprint $table) {
            $table->comment('جدول مراكز الصيانة');
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->integer('phone_num');
            $table->tinyInteger('active')->comment('1 active 0 deactivated');
            $table->integer('added_by');
            $table->integer('updated_by')->nullable();
            $table->datetimes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_center');

    }
};
