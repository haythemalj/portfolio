<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// People who asked for a free download (the Found quick start) and agreed to be emailed.
class CreateLeadsTable extends Migration
{
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('email', 180);
            $table->string('name', 120)->nullable();
            $table->string('source', 60)->default('found-quick-start');
            $table->timestamp('consented_at');
            $table->unsignedInteger('downloads')->default(0);
            $table->timestamps();
            $table->unique(['email', 'source']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('leads');
    }
}
