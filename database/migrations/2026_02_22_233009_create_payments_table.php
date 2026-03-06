<?php

use App\Models\Order;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{ 
   
    public function up(): void
    {

        Schema::create('payments', function (Blueprint $table) {
             $table->id();
            $table->foreignIdFor(Order::class);
            $table->string('reference');
            $table->string('provider');
            $table->string('method');
            $table->decimal('amount', 10, 2);
            $table->string('currency');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

