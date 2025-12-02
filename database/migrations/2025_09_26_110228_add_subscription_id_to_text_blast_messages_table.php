<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubscriptionIdToTextBlastMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('text_blast_messages', function (Blueprint $table) {
            $table->dropColumn('subscription_id');
            $table->bigInteger('subscription_id')->after('user_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('text_blast_messages', function (Blueprint $table) {
            $table->dropColumn('subscription_id');
        });
    }
}
