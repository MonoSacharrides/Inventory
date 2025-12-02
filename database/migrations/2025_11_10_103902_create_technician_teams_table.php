<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTechnicianTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('technician_teams', function (Blueprint $table) {
            $table->id();
            // Basic team info
            $table->string('name');
            $table->date('date');
            $table->string('shift');
            $table->string('status')->default('open');

            //used resources
            $table->text('resources')->nullable();
            
            // Work and performance
            $table->text('works_done')->nullable();
            $table->text('comments')->nullable();
            $table->string('remarks')->nullable();

            // Records of members for record keeping since team member can be change every day // teams is created every day or every shift if changes on members 
            $table->string('members')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('technician_teams');
    }
}
