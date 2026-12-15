<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\RestaurantTable;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['Your morning cup, brewed to order', 'Pick your size, milk and sweetness, then collect it hot at the counter.', 'Order now', '#menu'],
            ['Cold brew steeped for 18 hours', 'Smooth, low in acidity and poured over ice.', 'See cold brews', '#menu'],
            ['Reserve a table for the weekend', 'Choose a time and we hold your seat.', 'Book a table', '#reservations'],
        ];

        foreach ($banners as $index => [$title, $subtitle, $button, $url]) {
            Banner::create([
                'title' => $title,
                'subtitle' => $subtitle,
                'button_text' => $button,
                'button_url' => $url,
                'sort_order' => $index + 1,
            ]);
        }

        $tables = [
            ['Window 1', 2], ['Window 2', 2], ['Window 3', 2],
            ['Corner 1', 4], ['Corner 2', 4], ['Sofa 1', 4],
            ['Sofa 2', 6], ['Long table', 8],
        ];

        foreach ($tables as [$name, $capacity]) {
            RestaurantTable::create(['name' => $name, 'capacity' => $capacity]);
        }

        
        $testimonials = [
            ['Nusrat Jahan', 'Graphic designer', 'I order the oat milk latte before I leave my flat and it is ready when I walk in.', 5],
            ['Md. Shifaul Hasan', 'Software engineer', 'Booking a table took ten seconds and my team had a quiet corner for our meeting.', 5],
            ['Mehnaz Rahman', 'University student', 'I collected enough points for a free cold brew after three weeks.', 4],
            ['Imran Hossain', 'Freelance photographer', 'The cold brew is smooth and the croissants are baked fresh every morning.', 5],
        ];

        foreach ($testimonials as [$name, $title, $quote, $rating]) {
            Testimonial::create(compact('name', 'title', 'quote', 'rating'));
        }
    }
}