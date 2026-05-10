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
      Schema::create('course', function (Blueprint $table) {
    $table->id();
    $table->string('Course_Title')->nullable();
    $table->string('Category')->nullable();
    $table->string('Level')->nullable();
    $table->string('Price')->nullable();
    $table->string('Short_Description')->nullable();
    $table->string('Original_Price')->nullable(); // not always required
    $table->string('What_Students_Will_Learn')->nullable();
    $table->string('Course_Thumbnail')->nullable();
    $table->string('Lessons & Video Upload')->nullable(); // videos added separately
    $table->enum('Language', ['English', 'Arabic', 'French'])->default('English');
    $table->enum('Certificate', ['Yes', 'No'])->default('No');
    $table->enum('Visibility', ['Public', 'Private', 'Unlisted'])->default('Public');
    $table->enum('STATUS', ['Draft', 'Published', 'Scheduled'])->default('Draft');
    $table->string('Duration')->nullable();
    // In your migration — update these columns to nullable:
    $table->string('Instructor_Name')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course');
    }
};
