<?php

namespace Database\Seeders;

use App\Enums\OptionType;
use App\Models\Category;
use App\Models\CustomizationOption;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach (['Hot Coffee', 'Cold Brew', 'Pastries'] as $index => $name) {
            $categories[$name] = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'sort_order' => $index + 1,
            ]);
        }

        // [category, name, description, price, customizable, specialPrice]
        $products = [
            ['Hot Coffee', 'Classic Espresso', 'A short and intense double shot pulled from our house blend.', 145.00, true, null],
            ['Hot Coffee', 'Cappuccino', 'Equal parts espresso, steamed milk and a thick cap of foam.', 215.00, true, null],
            ['Hot Coffee', 'Caffe Latte', 'Smooth espresso under a layer of silky steamed milk.', 235.00, true, null],
            ['Hot Coffee', 'Flat White', 'A double ristretto with velvety microfoam and a stronger coffee taste.', 225.00, true, null],
            ['Hot Coffee', 'Caramel Macchiato', 'Vanilla milk marked with espresso and finished with caramel drizzle.', 265.00, true, 229.00],
            ['Hot Coffee', 'Mocha', 'Espresso and dark chocolate sauce topped with steamed milk.', 255.00, true, null],
            ['Cold Brew', 'Signature Cold Brew', 'Steeped for 18 hours and served over ice. Smooth with low acidity.', 245.00, true, null],
            ['Cold Brew', 'Vanilla Sweet Cream Cold Brew', 'Cold brew topped with a cloud of vanilla cream.', 275.00, true, null],
            ['Cold Brew', 'Iced Spanish Latte', 'Espresso, cold milk and condensed milk poured over ice.', 265.00, true, null],
            ['Cold Brew', 'Cold Brew Tonic', 'Cold brew over tonic water with a slice of orange.', 255.00, true, null],
            ['Pastries', 'Butter Croissant', 'Flaky layers baked fresh every morning.', 135.00, false, null],
            ['Pastries', 'Chocolate Muffin', 'A soft muffin filled with melted dark chocolate.', 155.00, false, null],
            ['Pastries', 'Almond Danish', 'Crisp pastry with almond cream and toasted flakes.', 175.00, false, null],
            ['Pastries', 'Cinnamon Roll', 'Warm roll with cinnamon sugar and a light glaze.', 165.00, false, null],
        ];

        foreach ($products as [$category, $name, $description, $price, $customizable, $special]) {
            Product::create([
                'category_id' => $categories[$category]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'base_price' => $price,
                'special_price' => $special,
                'is_special' => $special !== null,
                'is_customizable' => $customizable,
                'is_sold_out' => $name === 'Almond Danish',
                'stock_note' => $name === 'Almond Danish' ? 'Sold out for today. A fresh batch is baked tomorrow morning.' : null,
                'image_path' => 'menu/' . Str::slug($name) . '.jpg',
            ]);
        }

        // [type, name, extra price, default?]
        $options = [
            [OptionType::Size, 'Small', 0, false],
            [OptionType::Size, 'Medium', 30, true],
            [OptionType::Size, 'Large', 60, false],
            [OptionType::Milk, 'Regular', 0, true],
            [OptionType::Milk, 'Almond', 45, false],
            [OptionType::Milk, 'Oat', 50, false],
            [OptionType::Sugar, 'No sugar', 0, false],
            [OptionType::Sugar, 'Low', 0, false],
            [OptionType::Sugar, 'Regular', 0, true],
            [OptionType::Sugar, 'Extra', 0, false],
        ];

        foreach ($options as $order => [$type, $name, $extra, $default]) {
            CustomizationOption::create([
                'type' => $type,
                'name' => $name,
                'price_modifier' => $extra,
                'is_default' => $default,
                'sort_order' => $order + 1,
            ]);
        }
    }
}
