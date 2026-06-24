<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('address_books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
              $table->string('address');
            $table->string('email');
            $table->string('workphone');
              $table->string('cellphone');
                $table->string('dateofbirth');
                  $table->string('category');

          
            $table->string('city');
           
            $table->string('country')->default('Pakistan');
              $table->string('remarks');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('address_books');
    }
};