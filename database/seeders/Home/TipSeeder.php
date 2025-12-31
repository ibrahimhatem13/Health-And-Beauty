<?php

namespace Database\Seeders\Home;

use App\Models\Home\Tip;
use Illuminate\Database\Seeder;

class TipSeeder extends Seeder
{
    public function run(): void
    {
        Tip::create([
            'title' => 'تناول الفواكه يومياً يساعد على نضارة البشرة',
            'description' => 'تعرف على أهم الفواكه التي تساعد على نضارة البشرة',
            'content' => 'تُعد نضارة البشرة حلماً تسعى إليه الكثير من النساء والرجال على حد سواء...',
            'image' => 'tips/tip1.jpg',
            'doctor_id' => 1, // احمد ياسر
            'is_active' => true,
            'order' => 1,
            'published_at' => now(),
        ]);

        Tip::create([
            'title' => 'ممارسة الرياضة يومياً تساعد على شباب دائم',
            'description' => 'أهمية ممارسة الرياضة للحفاظ على الصحة',
            'content' => 'تُعد ممارسة الرياضة من الأساس الصحي مع الأساس الغذائي الصحي...',
            'image' => 'tips/tip2.jpg',
            'doctor_id' => 2,
            'is_active' => true,
            'order' => 2,
            'published_at' => now()->subDays(1),
        ]);
    }
}