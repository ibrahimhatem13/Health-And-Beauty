<?php

namespace Database\Seeders\Episodes;

use App\Models\Episodes\Presenter;
use Illuminate\Database\Seeder;

class PresenterSeeder extends Seeder
{
    public function run(): void
    {
        $presenters = [
            [
                'name' => 'أحمد ياسر',
                'title' => 'المدير التنفيذي',
                'bio' => 'خبير في مجال الصحة والتغذية',
            ],
            [
                'name' => 'محمد علي',
                'title' => 'رجل أعمال',
                'bio' => 'متخصص في اللياقة البدنية',
            ],
        ];

        foreach ($presenters as $presenter) {
            Presenter::create($presenter);
        }
    }
}