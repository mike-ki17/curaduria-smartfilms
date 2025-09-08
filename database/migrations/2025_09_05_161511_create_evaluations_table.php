<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluationsTable extends Migration
{
    public function up()
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('corto_id')->constrained()->onDelete('cascade');
            $table->foreignId('subcategory_id')->constrained()->onDelete('cascade');
            $table->foreignId('curator_id')->constrained('users')->onDelete('cascade');
            $table->integer('score');
            $table->text('comments')->nullable();
            $table->timestamps();
            
            $table->unique(['corto_id', 'subcategory_id', 'curator_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluations');
    }
}