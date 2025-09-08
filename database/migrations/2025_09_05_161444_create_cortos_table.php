<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCortosTable extends Migration
{
    public function up()
    {
        Schema::create('cortos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_url');
            $table->string('director');
            $table->integer('duration'); // en segundos
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('curator_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('evaluation_status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->text('curator_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cortos');
    }
}