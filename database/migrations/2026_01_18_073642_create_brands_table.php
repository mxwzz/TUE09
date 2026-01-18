<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('brands', function (Blueprint $table) {
        $table->id(); // bigint (Auto ID) [cite: 8]
        $table->string('brd_name', 100); // Varchar(100) [cite: 8]
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('brands');
    }
};