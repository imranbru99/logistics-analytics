<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0465_record', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code');
            $table->string('plate_no');
            $table->boolean('delivered')->default(false);
            $table->string('reference_code');
            $table->string('priority_band');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0465_record');
    }
};
