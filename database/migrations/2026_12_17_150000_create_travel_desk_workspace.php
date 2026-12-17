<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTravelDeskWorkspace extends Migration
{
    public function up()
    {
        Schema::create('travel_desk_workspace', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->unsignedInteger('revision');
            $table->longText('records');
        });

        DB::table('travel_desk_workspace')->insert([
            'id' => 1,
            'revision' => 0,
            'records' => json_encode(['packages' => [], 'quotes' => [], 'destinations' => ['Malaysia', 'Thailand', 'Bali', 'Singapore', 'Vietnam']]),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('travel_desk_workspace');
    }
}
