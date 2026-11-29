<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IdeasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
    // 1. Домашний киновечер
        $idea1 = \App\Models\Idea::create([
            'title' => 'Домашний киновечер',
            'description' => 'Плед, какао и интересный фильм — идеальный вечер без спешки и суеты.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
    
        // Привязываем фильтры
        $idea1->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea1->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с партнёром', 'с друзьями', 'один'])->pluck('id'));
        $idea1->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea1->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea1->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea1->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

    // 2. Велопрогулка на набережной
        $idea2 = \App\Models\Idea::create([
            'title' => 'Велопрогулка на набережной',
            'description' => 'Ветер в лицо, свежий бриз. А если нет своего велосипеда — возьми в аренду.',
            'status' => 'active',
            'location_type' => 'на улице',
            'created_at' => now(),
        ]);
    
        $idea2->seasons()->attach(\App\Models\Season::where('name', 'лето')->value('id'));
        $idea2->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с партнёром', 'с друзьями', 'один'])->pluck('id'));
        $idea2->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'активно')->value('id'));
        $idea2->budgets()->attach(\App\Models\Budget::whereIn('name', ['бесплатно', 'недорого'])->pluck('id'));
        $idea2->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea2->locationTypes()->attach(\App\Models\LocationType::where('name', 'на улице')->value('id'));

    // 3. Гончарный мастер-класс
        $idea3 = \App\Models\Idea::create([
            'title' => 'Гончарный мастер-класс',
            'description' => 'От мягкого кома глины к готовой форме.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
    
        $idea3->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea3->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с партнёром', 'с друзьями', 'один'])->pluck('id'));
        $idea3->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea3->budgets()->attach(\App\Models\Budget::where('name', 'дорого')->value('id'));
        $idea3->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea3->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

    // 4. Раскрасить картину по номерам
        $idea4 = \App\Models\Idea::create([
            'title' => 'Раскрасить картину по номерам',
            'description' => 'Собери шедевр из красочных фрагментов — без таланта художника, с душой создателя.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        
        $idea4->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea4->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с партнёром', 'с друзьями', 'один'])->pluck('id'));
        $idea4->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea4->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea4->durations()->attach(\App\Models\Duration::where('name', 'несколько дней')->value('id'));
        $idea4->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

    // 5. Прогулка в парке
        $idea5 = \App\Models\Idea::create([
            'title' => 'Прогулка в парке',
            'description' => 'Свежий воздух — то, что нужно.',
            'status' => 'active',
            'location_type' => 'на улице',
            'created_at' => now(),
        ]);
    
        $idea5->seasons()->attach(\App\Models\Season::whereIn('name', ['весна', 'лето', 'осень'])->pluck('id'));
        $idea5->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с партнёром', 'с друзьями', 'один'])->pluck('id'));
        $idea5->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea5->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea5->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea5->locationTypes()->attach(\App\Models\LocationType::where('name', 'на улице')->value('id'));

        // 6. Свидание в океанариуме
        $idea6 = \App\Models\Idea::create([
            'title' => 'Свидание в океанариуме',
            'description' => 'Атмосфера спокойствия и красивые кадры.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea6->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea6->companies()->attach(\App\Models\Company::whereIn('name', ['с партнёром', 'с семьёй'])->pluck('id'));
        $idea6->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea6->budgets()->attach(\App\Models\Budget::whereIn('name', ['недорого', 'средне'])->pluck('id'));
        $idea6->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea6->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 7. Приготовить домашнюю пиццу
        $idea7 = \App\Models\Idea::create([
            'title' => 'Приготовить домашнюю пиццу',
            'description' => 'Приготовление пиццы с нуля: от замеса теста до выбора начинки.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea7->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea7->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с партнёром', 'с друзьями'])->pluck('id'));
        $idea7->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea7->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea7->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea7->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 8. Распланировать дела на следующую неделю
        $idea8 = \App\Models\Idea::create([
            'title' => 'Распланировать дела на следующую неделю',
            'description' => 'Записать цели, распределить задачи и начать неделю с уверенности, а не с хаоса.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea8->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea8->companies()->attach(\App\Models\Company::where('name', 'один')->value('id'));
        $idea8->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea8->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea8->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea8->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 9. Посадить косточку авокадо
        $idea9 = \App\Models\Idea::create([
            'title' => 'Посадить косточку авокадо',
            'description' => 'Маленький эксперимент с природой: наблюдать, как из семечка появляется росток.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea9->seasons()->attach(\App\Models\Season::whereIn('name', ['весна', 'лето'])->pluck('id'));
        $idea9->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с семьёй'])->pluck('id'));
        $idea9->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea9->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea9->durations()->attach(\App\Models\Duration::where('name', 'несколько дней')->value('id'));
        $idea9->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 10. Устроить вечер презентаций на любые темы с друзьями
        $idea10 = \App\Models\Idea::create([
            'title' => 'Устроить вечер презентаций на любые темы с друзьями',
            'description' => 'Каждый рассказывает о том, что любит: от космоса до рецептов бабушки.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea10->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea10->companies()->attach(\App\Models\Company::where('name', 'с друзьями')->value('id'));
        $idea10->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea10->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea10->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea10->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 11. Сделать семейное древо
        $idea11 = \App\Models\Idea::create([
            'title' => 'Сделать семейное древо',
            'description' => 'Составить схему родственных связей: узнать больше о своей семье и сохранить историю.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea11->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea11->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'один'])->pluck('id'));
        $idea11->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea11->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea11->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea11->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 12. Сделать семейный фотоальбом
        $idea12 = \App\Models\Idea::create([
            'title' => 'Сделать семейный фотоальбом',
            'description' => 'Собрать самые тёплые кадры в одну книгу, которую хочется перелистывать.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea12->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea12->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'один'])->pluck('id'));
        $idea12->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea12->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea12->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea12->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 13. Сходить на оздоровительный массаж
        $idea13 = \App\Models\Idea::create([
            'title' => 'Сходить на оздоровительный массаж',
            'description' => 'Снять зажимы, расслабить мышцы и выйти как заново рождённым.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea13->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea13->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром'])->pluck('id'));
        $idea13->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea13->budgets()->attach(\App\Models\Budget::where('name', 'дорого')->value('id'));
        $idea13->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea13->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 14. Завести дневник эмоций
        $idea14 = \App\Models\Idea::create([
            'title' => 'Завести дневник эмоций',
            'description' => 'Записывать, что чувствуешь, и лучше понимать себя день за днём.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea14->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea14->companies()->attach(\App\Models\Company::where('name', 'один')->value('id'));
        $idea14->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea14->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea14->durations()->attach(\App\Models\Duration::whereIn('name', ['до 2 часов', 'несколько дней'])->pluck('id'));
        $idea14->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 15. Разобрать гардероб
        $idea15 = \App\Models\Idea::create([
            'title' => 'Разобрать гардероб',
            'description' => 'Найти забытые вещи, отдать ненужное и почувствовать лёгкость в шкафу и в голове.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea15->seasons()->attach(\App\Models\Season::whereIn('name', ['весна', 'осень'])->pluck('id'));
        $idea15->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром'])->pluck('id'));
        $idea15->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea15->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea15->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea15->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 16. Заняться йогой по видео-уроку
        $idea16 = \App\Models\Idea::create([
            'title' => 'Заняться йогой по видео-уроку',
            'description' => 'Мягкая растяжка и спокойное дыхание, чтобы снять напряжение и вернуть телу лёгкость.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea16->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea16->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром'])->pluck('id'));
        $idea16->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea16->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea16->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea16->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 17. Посетить музей города
        $idea17 = \App\Models\Idea::create([
            'title' => 'Посетить музей города',
            'description' => 'Узнать что-то новое о месте, в котором живёшь, и увидеть город глазами историков и художников.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea17->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea17->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром', 'с друзьями', 'с семьёй'])->pluck('id'));
        $idea17->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea17->budgets()->attach(\App\Models\Budget::whereIn('name', ['недорого', 'средне'])->pluck('id'));
        $idea17->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea17->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 18. Вечер боулинга
        $idea18 = \App\Models\Idea::create([
            'title' => 'Вечер боулинга',
            'description' => 'Друзья, кегли и здоровый азарт: идеальное сочетание для весёлого вечера.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea18->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea18->companies()->attach(\App\Models\Company::whereIn('name', ['с друзьями', 'с семьёй'])->pluck('id'));
        $idea18->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea18->budgets()->attach(\App\Models\Budget::whereIn('name', ['недорого', 'средне'])->pluck('id'));
        $idea18->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea18->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 19. Сходить на каток
        $idea19 = \App\Models\Idea::create([
            'title' => 'Сходить на каток',
            'description' => 'Прогулка на коньках по ледовой арене.',
            'status' => 'active',
            'location_type' => 'на улице',
            'created_at' => now(),
        ]);
        $idea19->seasons()->attach(\App\Models\Season::whereIn('name', ['зима'])->pluck('id'));
        $idea19->companies()->attach(\App\Models\Company::whereIn('name', ['с партнёром', 'с друзьями', 'с семьёй'])->pluck('id'));
        $idea19->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'активно')->value('id'));
        $idea19->budgets()->attach(\App\Models\Budget::whereIn('name', ['бесплатно', 'недорого'])->pluck('id'));
        $idea19->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea19->locationTypes()->attach(\App\Models\LocationType::where('name', 'на улице')->value('id'));

        // 20. Фотопрогулка по цветам
        $idea20 = \App\Models\Idea::create([
            'title' => 'Фотопрогулка по цветам',
            'description' => 'Взять телефон или камеру и поймать красоту города в деталях: клумбы, балконы, узоры на витринах.',
            'status' => 'active',
            'location_type' => 'на улице',
            'created_at' => now(),
        ]);
        $idea20->seasons()->attach(\App\Models\Season::whereIn('name', ['весна', 'лето'])->pluck('id'));
        $idea20->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром', 'с друзьями'])->pluck('id'));
        $idea20->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea20->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea20->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea20->locationTypes()->attach(\App\Models\LocationType::where('name', 'на улице')->value('id'));

        // 21. Приготовить домашние пельмени
        $idea21 = \App\Models\Idea::create([
            'title' => 'Приготовить домашние пельмени',
            'description' => 'Лепка пельменей вручную. Можно делать в одиночку или всей семьёй.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea21->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea21->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'с друзьями', 'один'])->pluck('id'));
        $idea21->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea21->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea21->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea21->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 22. Сходить в театр
        $idea22 = \App\Models\Idea::create([
            'title' => 'Сходить в театр',
            'description' => 'Живая игра актёров, атмосфера зала и эмоции, которые не заменит ни один фильм.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea22->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea22->companies()->attach(\App\Models\Company::whereIn('name', ['с партнёром', 'с семьёй', 'с друзьями'])->pluck('id'));
        $idea22->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea22->budgets()->attach(\App\Models\Budget::whereIn('name', ['средне', 'дорого'])->pluck('id'));
        $idea22->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea22->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 23. Домашний спа-вечер
        $idea23 = \App\Models\Idea::create([
            'title' => 'Домашний спа-вечер',
            'description' => 'Маски, свечи, приятная музыка и полное отключение от суеты.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea23->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea23->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром'])->pluck('id'));
        $idea23->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea23->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea23->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea23->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 24. Сделать коллаж из старых фотографий
        $idea24 = \App\Models\Idea::create([
            'title' => 'Сделать коллаж из старых фотографий',
            'description' => 'Улыбнуться воспоминаниям и собрать их в красивую историю.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea24->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea24->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с семьёй'])->pluck('id'));
        $idea24->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea24->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea24->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea24->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 25. Сходить на хоррор-квест
        $idea25 = \App\Models\Idea::create([
            'title' => 'Сходить на хоррор-квест',
            'description' => 'Адреналин, крики и командная работа в тёмной комнате с загадками.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea25->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea25->companies()->attach(\App\Models\Company::where('name', 'с друзьями')->value('id'));
        $idea25->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'активно')->value('id'));
        $idea25->budgets()->attach(\App\Models\Budget::whereIn('name', ['средне', 'дорого'])->pluck('id'));
        $idea25->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea25->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 26. Медитация
        $idea26 = \App\Models\Idea::create([
            'title' => 'Медитация',
            'description' => 'Десять минут тишины, чтобы успокоить мысли и вернуться в настоящий момент.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea26->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea26->companies()->attach(\App\Models\Company::where('name', 'один')->value('id'));
        $idea26->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea26->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea26->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea26->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 27. Написать письмо себе в будущее
        $idea27 = \App\Models\Idea::create([
            'title' => 'Написать письмо себе в будущее',
            'description' => 'Честно рассказать о себе сегодняшнем и открыть через год, с улыбкой или удивлением.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea27->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea27->companies()->attach(\App\Models\Company::where('name', 'один')->value('id'));
        $idea27->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea27->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea27->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea27->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 28. Сделать коллаж "Планы на следующий год"
        $idea28 = \App\Models\Idea::create([
            'title' => 'Сделать коллаж "Планы на следующий год"',
            'description' => 'Визуализировать мечты: вырезать картинки, клеить, мечтать и верить.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea28->seasons()->attach(\App\Models\Season::whereIn('name', ['зима'])->pluck('id'));
        $idea28->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром', 'с друзьями'])->pluck('id'));
        $idea28->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea28->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea28->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea28->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 29. Приготовить домашние суши
        $idea29 = \App\Models\Idea::create([
            'title' => 'Приготовить домашние суши',
            'description' => 'Рис, нори, свежая рыба и немного терпения, и получится вкуснее, чем в доставке.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea29->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea29->companies()->attach(\App\Models\Company::whereIn('name', ['с партнёром', 'с друзьями', 'с семьёй'])->pluck('id'));
        $idea29->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea29->budgets()->attach(\App\Models\Budget::whereIn('name', ['средне', 'дорого'])->pluck('id'));
        $idea29->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea29->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 30. Сделать кормушку для птиц
        $idea30 = \App\Models\Idea::create([
            'title' => 'Сделать кормушку для птиц',
            'description' => 'Простое доброе дело, которое принесёт радость и тебе, и пернатым соседям.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea30->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'осень'])->pluck('id'));
        $idea30->companies()->attach(\App\Models\Company::whereIn('name', ['с семьёй', 'один'])->pluck('id'));
        $idea30->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea30->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea30->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea30->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 31. Послушать музыку всех жанров
        $idea31 = \App\Models\Idea::create([
            'title' => 'Послушать музыку всех жанров',
            'description' => 'Составить плейлист и открыть для себя что-то новое.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea31->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea31->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с друзьями'])->pluck('id'));
        $idea31->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea31->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea31->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea31->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 32. Сходить в компьютерный клуб всей компанией
        $idea32 = \App\Models\Idea::create([
            'title' => 'Сходить в компьютерный клуб всей компанией',
            'description' => 'Совместная игра за компьютерами: турнир, кооператив или просто отдых.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea32->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea32->companies()->attach(\App\Models\Company::where('name', 'с друзьями')->value('id'));
        $idea32->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea32->budgets()->attach(\App\Models\Budget::whereIn('name', ['недорого', 'средне'])->pluck('id'));
        $idea32->durations()->attach(\App\Models\Duration::whereIn('name', ['до 2 часов', 'до 3 часов'])->pluck('id'));
        $idea32->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 33. Сходить в библиотеку за новой книгой
        $idea33 = \App\Models\Idea::create([
            'title' => 'Сходить в библиотеку за новой книгой',
            'description' => 'Запах страниц, тишина и выбор той самой истории, которую не захочется отпускать.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea33->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea33->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром'])->pluck('id'));
        $idea33->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea33->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea33->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea33->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 34. Посмотреть сериал за выходные
        $idea34 = \App\Models\Idea::create([
            'title' => 'Посмотреть сериал за выходные',
            'description' => 'Плед, чай и погружение в другую историю на два дня.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea34->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea34->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром', 'с друзьями'])->pluck('id'));
        $idea34->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea34->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea34->durations()->attach(\App\Models\Duration::whereIn('name', ['до 3 часов', 'несколько дней'])->pluck('id'));
        $idea34->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 35. Сделать уборку под музыку
        $idea35 = \App\Models\Idea::create([
            'title' => 'Сделать уборку под музыку',
            'description' => 'Совместить приятное с полезным: включить любимый плейлист и навести порядок.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea35->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea35->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром', 'с семьёй'])->pluck('id'));
        $idea35->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea35->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea35->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea35->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 36. Прогулка с аудиокнигой
        $idea36 = \App\Models\Idea::create([
            'title' => 'Прогулка с аудиокнигой',
            'description' => 'Любимый рассказ в наушниках и город вокруг: двойное удовольствие.',
            'status' => 'active',
            'location_type' => 'на улице',
            'created_at' => now(),
        ]);
        $idea36->seasons()->attach(\App\Models\Season::whereIn('name', ['весна', 'лето', 'осень'])->pluck('id'));
        $idea36->companies()->attach(\App\Models\Company::where('name', 'один')->value('id'));
        $idea36->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea36->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea36->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea36->locationTypes()->attach(\App\Models\LocationType::where('name', 'на улице')->value('id'));

        // 37. Поиграть в Алиас
        $idea37 = \App\Models\Idea::create([
            'title' => 'Поиграть в Алиас',
            'description' => 'Объяснять слова, смеяться над нелепыми описаниями и соревноваться командами.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea37->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea37->companies()->attach(\App\Models\Company::where('name', 'с друзьями')->value('id'));
        $idea37->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea37->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea37->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea37->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 38. Нарисовать картину по туториалу Боба Росса
        $idea38 = \App\Models\Idea::create([
            'title' => 'Нарисовать картину по туториалу Боба Росса',
            'description' => '«У нас нет ошибок, только счастливые случайности», своя картина за час.',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea38->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea38->companies()->attach(\App\Models\Company::whereIn('name', ['один', 'с партнёром'])->pluck('id'));
        $idea38->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea38->budgets()->attach(\App\Models\Budget::where('name', 'недорого')->value('id'));
        $idea38->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea38->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));

        // 39. Свидание в бильярде
        $idea39 = \App\Models\Idea::create([
            'title' => 'Свидание в бильярде',
            'description' => 'Уютный бар, зелёное сукно и лёгкое соревнование, которое сближает.',
            'status' => 'active',
            'location_type' => 'в ином помещении',
            'created_at' => now(),
        ]);
        $idea39->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea39->companies()->attach(\App\Models\Company::where('name', 'с партнёром')->value('id'));
        $idea39->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'умеренно')->value('id'));
        $idea39->budgets()->attach(\App\Models\Budget::whereIn('name', ['недорого', 'средне'])->pluck('id'));
        $idea39->durations()->attach(\App\Models\Duration::where('name', 'до 2 часов')->value('id'));
        $idea39->locationTypes()->attach(\App\Models\LocationType::where('name', 'в ином помещении')->value('id'));

        // 40. Мафия большой компанией
        $idea40 = \App\Models\Idea::create([
            'title' => 'Мафия большой компанией',
            'description' => 'Интриги, блеф и жаркие споры: кто же всё-таки мафия?',
            'status' => 'active',
            'location_type' => 'дома',
            'created_at' => now(),
        ]);
        $idea40->seasons()->attach(\App\Models\Season::whereIn('name', ['зима', 'весна', 'лето', 'осень'])->pluck('id'));
        $idea40->companies()->attach(\App\Models\Company::where('name', 'с друзьями')->value('id'));
        $idea40->activityLevels()->attach(\App\Models\ActivityLevel::where('name', 'пассивно')->value('id'));
        $idea40->budgets()->attach(\App\Models\Budget::where('name', 'бесплатно')->value('id'));
        $idea40->durations()->attach(\App\Models\Duration::where('name', 'до 3 часов')->value('id'));
        $idea40->locationTypes()->attach(\App\Models\LocationType::where('name', 'дома')->value('id'));
    }
}
