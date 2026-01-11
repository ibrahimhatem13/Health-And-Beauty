<?php

namespace Database\Seeders;

use App\Models\FitnessCategory\FitnessClub;
use App\Models\FitnessCategory\FitnessExercise;
use App\Models\FitnessCategory\FitnessExerciseCategory;
use App\Models\FitnessCategory\FitnessMeal;
use App\Models\FitnessCategory\FitnessMealCategory;
use App\Models\FitnessCategory\FitnessPlan;
use App\Models\FitnessCategory\FitnessPlanWeek;
use App\Models\FitnessCategory\FitnessPlanWeekExercise;
use Illuminate\Database\Seeder;

class FitnessCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Create Exercise Categories
        $exerciseCategories = [
            ['name' => 'القوة', 'icon' => null],
            ['name' => 'كارديو', 'icon' => null],
            ['name' => 'يوجا', 'icon' => null],
            ['name' => 'الإحماء', 'icon' => null],
            ['name' => 'الاستشفاء', 'icon' => null],
        ];
        foreach ($exerciseCategories as $category) {
            FitnessExerciseCategory::create($category);
        }

        // Create Exercises
        $exercises = [
            [
                'name' => 'القرفصاء',
                'description' => 'تمرين القرفصاء هو حركة طبيعية يقوم بها جسم الإنسان بشكل يومي (مثل الجلوس والوقوف).',
                'video_url' => 'https://example.com/squat-video',
                'duration' => 30,
                'sets' => 3,
                'reps' => 12,
                'level' => 'beginner',
                'category_id' => 1,
                'calories_burned' => 50,
                'image' => null,
            ],
            [
                'name' => 'تجديف بالدمبل',
                'description' => 'تمرين ممتاز لعضلات الظهر والذراعين',
                'video_url' => 'https://example.com/row-video',
                'duration' => 30,
                'sets' => 3,
                'reps' => 10,
                'level' => 'beginner',
                'category_id' => 1,
                'calories_burned' => 45,
                'image' => null,
            ],
            [
                'name' => 'الالتفاف الروسي',
                'description' => 'تمرين لعضلات البطن الجانبية',
                'video_url' => 'https://example.com/russian-twist-video',
                'duration' => 30,
                'sets' => 3,
                'reps' => 20,
                'level' => 'intermediate',
                'category_id' => 1,
                'calories_burned' => 40,
                'image' => null,
            ],
            [
                'name' => 'الجري في المكان',
                'description' => 'تمرين كارديو بسيط وفعال',
                'video_url' => 'https://example.com/running-video',
                'duration' => 60,
                'sets' => 1,
                'reps' => null,
                'level' => 'beginner',
                'category_id' => 2,
                'calories_burned' => 80,
                'image' => null,
            ],
        ];

        foreach ($exercises as $exercise) {
            FitnessExercise::create($exercise);
        }

        // Create Plans
        $plans = [
            [
                'name' => 'بداية بناء العضلات والقوة',
                'description' => 'خطة تدريبية للمبتدئين لبناء القوة والعضلات',
                'duration_weeks' => 5,
                'type' => 'mixed',
                'level' => 'beginner',
                'success_rate' => 92.5,
                'image' => null,
                'goals' => [
                    'الحصول على العضلات',
                    'فهم مبادئ بناء العضلات',
                    'ابدأ ببطء، ابنِ عادة ثابتة وابق متحفزاً',
                    'كن قويا، عش قويا'
                ],
            ],
            [
                'name' => 'التدريب الدائري',
                'description' => 'تدريب دائري عالي الكثافة لحرق الدهون',
                'duration_weeks' => 4,
                'type' => 'cardio',
                'level' => 'intermediate',
                'success_rate' => 88.0,
                'image' => null,
                'goals' => [
                    'حرق الدهون',
                    'تحسين اللياقة القلبية',
                    'زيادة القدرة على التحمل'
                ],
            ],
        ];

        foreach ($plans as $planData) {
            $plan = FitnessPlan::create($planData);

            // Create Weeks for each plan
            for ($weekNum = 1; $weekNum <= $plan->duration_weeks; $weekNum++) {
                $weekTitle = $weekNum === 1 ? 'أسبوع التقييم' : ($weekNum === $plan->duration_weeks ? 'الأسبوع القاسي' : 'المرحلة الأساسية');

                $week = FitnessPlanWeek::create([
                    'plan_id' => $plan->id,
                    'week_number' => $weekNum,
                    'title' => $weekTitle,
                    'description' => 'سيقوم المدرب بتقييم أدائك لبناء خطة التدريب المثالية',
                ]);

                // Add exercises to each week (3 exercises per week for example)
                for ($day = 1; $day <= 3; $day++) {
                    FitnessPlanWeekExercise::create([
                        'plan_week_id' => $week->id,
                        'exercise_id' => rand(1, 4), // Random exercise from our seeded exercises
                        'day_number' => $day,
                        'order' => 1,
                    ]);
                }
            }
        }

        // Create Meal Categories
        $mealCategories = [
            ['name' => 'الفطور', 'icon' => null],
            ['name' => 'الغداء', 'icon' => null],
            ['name' => 'العشاء', 'icon' => null],
            ['name' => 'سكر حر', 'icon' => null],
            ['name' => 'نباتي', 'icon' => null],
            ['name' => 'سعرات حرارية منخفضة', 'icon' => null],
            ['name' => 'مقبلات', 'icon' => null],
            ['name' => 'سلطة', 'icon' => null],
            ['name' => 'حساء', 'icon' => null],
        ];

        foreach ($mealCategories as $category) {
            FitnessMealCategory::create($category);
        }

        // Create Meals
        $meals = [
            [
                'name' => 'سلطة متنوعة',
                'description' => 'سلطة صحية ومتنوعة غنية بالخضروات والبروتين',
                'image' => null,
                'prep_time' => 5,
                'calories' => 221.15,
                'serving_size' => 240,
                'protein' => 15.13,
                'carbs' => 18.40,
                'sugar' => 4.88,
                'magnesium' => 5.18,
                'category_id' => 8, // سلطة
                'tags' => ['صحي', 'سعرات منخفضة', '150 كالوري'],
            ],
            [
                'name' => 'دجاج مشوي مع أرز بني',
                'description' => 'وجبة غنية بالبروتين والكربوهيدرات المعقدة',
                'image' => null,
                'prep_time' => 25,
                'calories' => 450,
                'serving_size' => 350,
                'protein' => 35,
                'carbs' => 45,
                'sugar' => 2,
                'magnesium' => 8,
                'category_id' => 2, // الغداء
                'tags' => ['بروتين عالي', 'غني بالمغذيات'],
            ],
            [
                'name' => 'شوفان بالفواكه',
                'description' => 'وجبة فطور صحية ومشبعة',
                'image' => null,
                'prep_time' => 10,
                'calories' => 320,
                'serving_size' => 200,
                'protein' => 12,
                'carbs' => 55,
                'sugar' => 15,
                'magnesium' => 6,
                'category_id' => 1, // الفطور
                'tags' => ['نباتي', 'غني بالألياف'],
            ],
        ];

        foreach ($meals as $meal) {
            FitnessMeal::create($meal);
        }

        // Create Clubs
        $clubs = [
            [
                'name' => 'نادي الأهلي المصري',
                'location' => 'القاهرة',
                'rating' => 4.7,
                'description' => 'النادي الأهلي المصري، الذي تأسس عام 1907، هو أعرق وأنجح الأندية في تاريخ كرة القدم المصرية والأفريقية.',
                'image' => null,
                'subscribers_count' => 100000,
                'trainers_count' => 20000,
                'experience_years' => 120,
            ],
            [
                'name' => 'نادي الزمالك المصري',
                'location' => 'القاهرة',
                'rating' => 4.7,
                'description' => 'نادي الزمالك المصري من أكبر الأندية الرياضية في مصر',
                'image' => null,
                'subscribers_count' => 95000,
                'trainers_count' => 18000,
                'experience_years' => 110,
            ],
            [
                'name' => 'نادي الهلال السعودي',
                'location' => 'القاهرة',
                'rating' => 4.7,
                'description' => 'نادي الهلال السعودي من أكبر الأندية في الوطن العربي',
                'image' => null,
                'subscribers_count' => 120000,
                'trainers_count' => 25000,
                'experience_years' => 70,
            ],
        ];

        foreach ($clubs as $club) {
            FitnessClub::create($club);
        }
    }
}
