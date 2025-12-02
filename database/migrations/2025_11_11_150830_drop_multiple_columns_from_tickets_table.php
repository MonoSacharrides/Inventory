<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropMultipleColumnsFromTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'remarks',
                'issued_by',
                'date_issued',
                'date_completed',
                'client_id',
                'is_read_by_staff',
                'from_email',
                'mobile_number',
                'assign_to',
                'body'
            ]);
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
            $table->string('type')->nullable();
            $table->text('remarks')->nullable();
            $table->bigInteger('issued_by')->nullable();
            $table->dateTime('date_issued')->nullable();
            $table->dateTime('date_completed')->nullable();
            $table->bigInteger('client_id')->nullable();
            $table->boolean('is_read_by_staff')->default(false);
            $table->string('from_email')->nullable();
            $table->string('mobile_number')->nullable();
            $table->bigInteger('assign_to')->nullable();
            $table->text('body')->nullable();
        });
    }
}
