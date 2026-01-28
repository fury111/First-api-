<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Safety check: Only seed if table exists
        if (!Schema::hasTable('categories')) {
            $this->command->error('Categories table does not exist. Run migrations first!');
            return;
        }

        // Disable foreign key checks temporarily for safe truncation
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🌱 Seeding hierarchical categories...');

        // Create parent categories first
        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'All electronic devices and gadgets',
            'is_active' => true,
        ]);

        $fashion = Category::create([
            'name' => 'Fashion',
            'description' => 'Clothing, footwear, and accessories',
            'is_active' => true,
        ]);

        $home = Category::create([
            'name' => 'Home & Kitchen',
            'description' => 'Furniture, decor, and kitchen essentials',
            'is_active' => true,
        ]);

        // Create child categories with explicit parent references
        $mobiles = $electronics->children()->create([
            'name' => 'Mobile Phones',
            'description' => 'Smartphones and feature phones',
            'is_active' => true,
        ]);

        $electronics->children()->create([
            'name' => 'Laptops & Tablets',
            'description' => 'Portable computing devices',
            'is_active' => true,
        ]);

        $electronics->children()->create([
            'name' => 'Cameras',
            'description' => 'Digital cameras and accessories',
            'is_active' => true,
        ]);

        $fashion->children()->create([
            'name' => "Men's Clothing",
            'description' => 'Shirts, pants, jackets, and more',
            'is_active' => true,
        ]);

        $fashion->children()->create([
            'name' => "Women's Clothing",
            'description' => 'Dresses, tops, skirts, and more',
            'is_active' => true,
        ]);

        $home->children()->create([
            'name' => 'Furniture',
            'description' => 'Living room, bedroom, and office furniture',
            'is_active' => true,
        ]);

        $home->children()->create([
            'name' => 'Kitchen Appliances',
            'description' => 'Refrigerators, microwaves, blenders, etc.',
            'is_active' => true,
        ]);

        // Create grandchild category example
        $mobiles->children()->create([
            'name' => 'Smartphones',
            'description' => 'Latest Android and iOS devices',
            'is_active' => true,
        ]);

        $this->command->success('✅ Categories seeded successfully with hierarchy!');
        $this->command->table(
            ['ID', 'Name', 'Slug', 'Parent', 'Active'],
            Category::with('parent')->get()->map(function ($cat) {
                return [
                    $cat->id,
                    $cat->name,
                    $cat->slug,
                    $cat->parent?->name ?: 'ROOT',
                    $cat->is_active ? '✅' : '❌'
                ];
            })
        );
    }
}