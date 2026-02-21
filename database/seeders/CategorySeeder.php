<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categroies = [
            [
                'title' => 'Policy',
                'description' => 'Company policies and reguilators'
            ],
            [
                'title' => 'Report',
                'description' => 'Business and financial reports'
            ],
            [
                'title' => 'Template',
                'description' => 'Document templates for employees'
            ],
            [
                'title' => 'Guide',
                'description' => 'How-to guides and manuals'
            ],
            [
                'title' => 'Form',
                'description' => 'Forms for various processes'
            ],
            [
                'title' => 'Other',
                'description' => 'Miscellaneous documents'
            ],
        ];

        foreach ($categroies as $category) {
            Category::create($category);
        }
    }
}
