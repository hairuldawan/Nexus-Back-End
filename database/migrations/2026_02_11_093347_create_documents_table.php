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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            //File information
            /**
             * 1. file_name
             * 2. file_path
             * 3. file_type
             */
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->unsignedInteger('file_size');

            //FK Category
            $table->foreignId('category_id')
            ->constrained('document_categories')->cascadeOnDelete();

            //FK department
            $table->foreignId('department_id')
            ->constrained('departments')->cascadeOnDelete();

            //FK Upload_by
            $table->foreignId('uploaded_by')
            ->constrained('users')->cascadeOnDelete();

            //Siapa boleh tengok document - Public(all) | Departmen(Department Member) | Private(admin $ uploader)
            $table->enum('access_level', [
                'public', 
                'department',
                'private'
            ])->default('public');

            //Track berapa kali document download
            $table->unsignedInteger('download_count')->default(0);
            
            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
