<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTicketsTableAddNewColumnsAndDropOld extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'responded_by', 'open_date', 'close_date', 'is_read']);
            $table->string('type')->nullable();
            $table->text('remarks')->nullable();
            $table->bigInteger('assign_to')->nullable();
            $table->bigInteger('issued_by')->nullable();
            $table->dateTime('date_issued')->nullable();
            $table->dateTime('date_completed')->nullable();
            $table->bigInteger('client_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('responded_by')->nullable();
            $table->dateTime('open_date')->nullable();
            $table->dateTime('close_date')->nullable();
            $table->string('is_read')->default('0');
            $table->dropColumn([
                'type', 'remarks', 'assign_to', 'issued_by', 'date_issued', 'date_completed', 'client_id'
            ]);
        });
    }
}
