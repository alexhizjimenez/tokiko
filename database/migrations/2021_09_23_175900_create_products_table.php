<?php

use App\Models\Area;
use App\Models\Category;
use App\Models\Mark;
use App\Models\Statu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      $table->string('name')->unique()->index();
      $table->text('description')->nullable();
      $table->unsignedBigInteger('count');
      $table->timestamp('last_updated')->nullable();
      $table->foreignIdFor(Area::class)->constrained();
      $table->foreignIdFor(Statu::class)->constrained();
      $table->foreignIdFor(Category::class)->constrained();
      $table->foreignIdFor(Mark::class)->constrained();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('products');
  }
}
