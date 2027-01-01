<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingValuesToTeams extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table): void {
            // $table->unsignedInteger('type_id');
            // $table->string('type_name')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->string('identifier');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table): void {
            $table->dropColumn('created_by');
            $table->dropColumn('identifier');
        });
    }
}
