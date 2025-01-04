<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_requests', function (Blueprint $table) {
            $table->id();
            $table->integer('lga_id')->unsigned();
            $table->string('class_id');
            $table->integer('session');
            $table->enum('term', ['First', 'Second', 'Third']);
            $table->boolean('ready')->default(0)->comment('0 - False, 1 - True');
            $table->string('filename')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('result_requests');
    }
}
