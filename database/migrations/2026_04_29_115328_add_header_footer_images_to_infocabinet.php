<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHeaderFooterImagesToInfocabinet extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('infocabinet', function (Blueprint $table) {
            $table->string('entete_image')->nullable()->after('logo');
            $table->string('pied_image')->nullable()->after('piedPage');
        });
    }

    public function down()
    {
        Schema::table('infocabinet', function (Blueprint $table) {
            $table->dropColumn(['entete_image', 'pied_image']);
        });
    }
}
