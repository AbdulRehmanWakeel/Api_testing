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
        Schema::create('group_master', function (Blueprint $table) {
            $table->id();
            $table->string('group_id',10)->nullable();
            $table->string('Description',30)->nullable();
            $table->char('Selected',1)->nullable();
            $table->integer('CreatedBy')->nullable();
            $table->dateTime('CreatedOn')->nullable();
            $table->integer('LastChangedBy')->nullable();
            $table->dateTime('LastChangedOn')->nullable();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('third_party_id')->nullable();
            $table->unsignedBigInteger('store_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_master');
    }
};
