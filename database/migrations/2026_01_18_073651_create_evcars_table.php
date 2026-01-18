<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('evcars', function (Blueprint $table) {
        $table->id(); // bigint (Auto ID) [cite: 6]
        $table->string('evc_model', 200); // Varchar(200) [cite: 6, 21]
        $table->integer('evc_year'); // Int(4) [cite: 6]
        $table->integer('evc_price'); // Int(10) [cite: 6]
        $table->integer('evc_battery'); // Int(5) [cite: 6, 21]
        $table->unsignedBigInteger('evc_brd_id'); // Bigint [cite: 6]
        
        // เชื่อม Foreign Key
        $table->foreign('evc_brd_id')->references('id')->on('brands')->onDelete('cascade');
        $table->timestamps();
    });
}
    public function down()
    {
        Schema::dropIfExists('evcars');
    }
};