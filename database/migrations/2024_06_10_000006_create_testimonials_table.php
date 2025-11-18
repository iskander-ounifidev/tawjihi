<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('student_name', 100);
            $table->string('student_photo', 255)->nullable();
            $table->string('title', 150)->nullable();
            $table->text('content');
            $table->string('orientation_field', 150)->nullable();
            $table->string('level', 100)->nullable();
            $table->boolean('published')->default(false);
            $table->timestamp('submitted_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('testimonials');
    }
};
