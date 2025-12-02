<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTeamIdToTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->bigInteger('team_id')->nullable()->after('subscription_id');
            $table->string('type')->nullable()->after('status');
            $table->text('remarks')->nullable()->after('type');
            $table->bigInteger('issued_by')->nullable()->after('team_id');
            $table->dateTime('date_issued')->nullable()->after('remarks');
            $table->dateTime('date_completed')->nullable()->after('date_issued');
            $table->bigInteger('client_id')->nullable()->after('issued_by');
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
            $table->dropColumn([
                'team_id',
                'type',
                'remarks',
                'issued_by',
                'date_issued',
                'date_completed',
                'client_id'
            ]);
        });
    }
}
