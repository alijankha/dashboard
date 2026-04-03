<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('seos', function (Blueprint $table) {
        $table->id();
        $table->string('title');              // ✅ Ye column zaruri hai
        $table->text('meta_description');    // ✅ Ye column zaruri hai
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
   public function down()
{
    Schema::table('seos', function (Blueprint $table) {
        $table->dropColumn(['title', 'meta_description']);
    });
}
};
