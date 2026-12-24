<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * New Year photo cards made on the home page (saved only when the visitor agrees).
     *
     * @return void
     */
    public function up()
    {
        Schema::create('new_year_cards', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 32)->unique();          // public, unguessable id used in the share link
            $table->unsignedSmallInteger('year');
            $table->string('design', 20);
            $table->string('name', 80);
            $table->string('designation', 120)->nullable();
            $table->text('greeting')->nullable();
            $table->string('image');                         // path under public/, like news images
            $table->boolean('is_public')->default(true);    // admin can hide a card (share page then returns 404)
            $table->unsignedInteger('downloads')->default(0);
            $table->unsignedInteger('shares')->default(0);
            $table->string('ip_hash', 64)->nullable();       // hashed, only to spot abuse
            $table->timestamps();

            $table->index(['year', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('new_year_cards');
    }
};
