
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('name');
            $table->string('slug')->unique(); // 'unique()' kısıtlaması eklendi
            $table->text('content')->nullable();
            $table->integer('cat_ust')->nullable();
            $table->enum('status', ['0', '1'])->default('1');
            $table->string('thumbnail')->nullable(); // 'thumbnall' düzeltilmiş


            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};

