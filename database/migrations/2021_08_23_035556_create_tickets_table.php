<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();//remain
            $table->string('ticket_number');//remain
            $table->string('subject');//remain
            $table->bigInteger('user_id');//drop column
            $table->bigInteger('responded_by');//drop column
            $table->dateTime('open_date');//drop column
            $table->dateTime('close_date')->nullable();//drop column
            $table->string('status')->default('1');//remain
            $table->string('is_read')->default('0');//drop column
            $table->softDeletes();//remain
            $table->timestamps();//remain
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
