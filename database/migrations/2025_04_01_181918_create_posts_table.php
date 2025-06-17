<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
     Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("created_by");
            $table->string("description")->max(255)->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign("created_by")->references("id")->on("users")->onDelete("cascade");
        });   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');

        // Schema::table('posts', function (Blueprint $table) {
        //     $table->dropForeign(['created_by']);
        //     $table->dropColumn('created_by');
        // });
    }
};
