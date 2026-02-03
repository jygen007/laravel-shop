<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarquesTable extends Migration
{
    public function up()
    {
        Schema::create('marques', function (Blueprint $table) {
            $table->id(); // clé primaire auto-incrémentée
            $table->string('nom', 100); // nom de la marque
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marques');
    }
}
