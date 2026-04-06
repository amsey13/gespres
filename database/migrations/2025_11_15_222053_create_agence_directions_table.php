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
        Schema::create('agence_directions', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('responsable');
            $table->string('lieu');
            $table->string('contact');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agence_directions');
    }

};
