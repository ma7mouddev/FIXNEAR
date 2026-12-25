<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the report categories with English presentation text.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Garbage',
                'label' => 'Garbage and Waste',
                'description' => 'Accumulated garbage and waste in streets or public spaces.',
            ],
            [
                'name' => 'Roads',
                'label' => 'Roads and Paving',
                'description' => 'Potholes, cracks, or damaged road surfaces.',
            ],
            [
                'name' => 'Lighting',
                'label' => 'Street Lighting',
                'description' => 'Street lights or public lighting fixtures that are damaged or not working.',
            ],
            [
                'name' => 'Water',
                'label' => 'Water Supply',
                'description' => 'Water leaks, supply interruptions, or damaged water pipes.',
            ],
            [
                'name' => 'Drainage',
                'label' => 'Drainage and Sewers',
                'description' => 'Blocked drains, sewer problems, or unpleasant odors.',
            ],
            [
                'name' => 'Other',
                'label' => 'Other Issues',
                'description' => 'Any community issue that does not fit another category.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
