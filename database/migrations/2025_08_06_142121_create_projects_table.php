<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectsTable extends Migration
{
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('client_id'); // بدون constraint هنا
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'completed', 'pending'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    
        // أضف العلاقة في ميجرشن منفصل بعد إنشاء جميع الجداول
        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('client_id')->references('id')->on('clients');
        });
    }
    public function down()
    {
        Schema::dropIfExists('projects');
    }
}