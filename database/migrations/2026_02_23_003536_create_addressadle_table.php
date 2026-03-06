<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends   Migration
{    

    public function up()
    {
        Schema::create('addresses', function (Blueprint $table): void {
            $table->id();
            $table->string('country')->nullable();
            $table->string('street')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip')->nullable();

           
            if (DB::getDriverName() === 'pgsql') {
              
                $table->string('full_address')->storedAs("street || ', ' || zip || ' ' || city");
            } elseif (DB::getDriverName() === 'sqlite') {
               
                $table->string('full_address')->virtualAs("street || ', ' || zip || ' ' || city");
            } else {
               
                $table->string('full_address')->virtualAs("CONCAT(street, ', ', zip, ' ', city)");
            }

            $table->timestamps();
        });

        Schema::create('addressables', function (Blueprint $table): void {
            $table->foreignId('address_id');
            $table->morphs('addressable');
        });
    }

    public function down()
    {
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('addressables');
    }
};