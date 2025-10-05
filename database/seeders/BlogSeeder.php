<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Category, Tag, Post, Comment};
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        
        Comment::truncate();
        \DB::table('post_tag')->truncate();
        Post::truncate();
        User::truncate();
        Category::truncate();
        Tag::truncate();
        
        
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        
        $categories = collect([
            'Новини' => 'Свіжі новини з світу ігор',
            'Огляди' => 'Детальні огляди нових ігор',
            'Гіди' => 'Корисні поради та гіди',
            'Анонси' => 'Анонси майбутніх ігор'
        ])->map(function ($description, $name) {
            return Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description
            ]);
        });

        
        $tags = collect([
            'FPS', 'RPG', 'Стратегії', 'Інді', 'VR', 'Мультиплеєр', 
            'Сінгл-плеєр', 'Пригоди', 'Симулятор', 'Хоррор', 'Аркада', 'Спорт'
        ])->map(function ($name) {
            return Tag::create([
                'name' => $name,
                'slug' => Str::slug($name)
            ]);
        });

        
        $admin = User::create([
            'name' => 'GameMaster',
            'email' => 'admin@gameblog.com',
            'password' => bcrypt('password'),
            'is_admin' => true
        ]);

        $users = collect([
            ['name' => 'ProGamer_UA', 'email' => 'progamer@gmail.com'],
            ['name' => 'CasualPlayer', 'email' => 'casual@gmail.com'],
            ['name' => 'RPG_Lover', 'email' => 'rpg@gmail.com'],
            ['name' => 'FPS_Master', 'email' => 'fps@gmail.com'],
            ['name' => 'IndieHunter', 'email' => 'indie@gmail.com'],
            ['name' => 'StrategyKing', 'email' => 'strategy@gmail.com'],
        ])->map(function ($userData) {
            return User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => bcrypt('password'),
                'is_admin' => false
            ]);
        });

        $allUsers = $users->push($admin);

        
        $postsData = [
            [
                'title' => 'Cyberpunk 2077: Phantom Liberty - Огляд доповнення',
                'content' => "Після довгоочікуваного виходу доповнення Phantom Liberty, фанати Cyberpunk 2077 нарешті отримали те, на що сподівалися. CD Projekt RED зробили висновки з попередніх помилок і створили справді якісний контент.\n\nДоповнення додає нову сюжетну лінію з участю Кіану Рівза та Ідріса Ельби. Історія розповідає про президента NUSA та таємну операцію в серці Night City.\n\nГеймплей значно покращений - виправлені баги, додані нові механіки та покращена система прокачки. Графіка стала ще більш вражаючою, особливо з ray tracing.\n\nВисновок: Phantom Liberty - це саме те доповнення, яке потрібно було Cyberpunk 2077. Обов'язково до проходження!",
                'category' => 'Огляди',
                'tags' => ['RPG', 'Сінгл-плеєр'],
                'user' => 'ProGamer_UA'
            ],
            [
                'title' => 'Baldur\'s Gate 3 отримала нагороду \"Гра року\"',
                'content' => "На церемонії The Game Awards 2023 RPG від Larian Studios здобула головну нагороду року. Це заслужена перемога для однієї з найкращих рольових ігор останнього десятиліття.\n\nГра вражає своєю глибиною сюжету, проробкою персонажів та свободою вибору. Кожне рішення гравця має наслідки, що робить кожне проходження унікальним.\n\nСистема бою базується на правилах D&D 5e, що додає стратегічної глибини. Мультиплеєр дозволяє грати з друзями у кооперативі до 4 гравців.\n\nЯкщо ви фан RPG - це must-have покупка цього року!",
                'category' => 'Новини',
                'tags' => ['RPG', 'Мультиплеєр', 'Стратегії'],
                'user' => 'RPG_Lover'
            ],
            [
                'title' => 'Гід: Як стати кращим у Counter-Strike 2',
                'content' => "Counter-Strike 2 принесла багато змін у порівнянні з CS:GO. Ось основні поради для покращення вашої гри:\n\n1. **Налаштування миші та сенсітивності**\nВикористовуйте низьку сенсітивність (400-800 DPI, 1-3 in-game).\n\n2. **Вивчення карт**\nПочніть з Dust2, Mirage та Inferno. Знайте всі позиції та кути.\n\n3. **Тренування прицілювання**\nПроводьте 15-20 хвилин щодня в Aim Lab або подібних тренажерах.\n\n4. **Економіка**\nВивчіть систему покупок зброї та не витрачайте гроші даремно.\n\n5. **Командна гра**\nГрайте з командою, використовуйте мікрофон та давайте інформацію.\n\nПам'ятайте: майстерність приходить з практикою!",
                'category' => 'Гіди',
                'tags' => ['FPS', 'Мультиплеєр'],
                'user' => 'FPS_Master'
            ],
            [
                'title' => 'Найкращі інді-ігри 2024 року',
                'content' => "Незалежні розробники продовжують дивувати креативністю та інноваціями. Ось найкращі інді-ігри цього року:\n\n**1. Pizza Tower**\nШалена платформерна гра з унікальним арт-стилем та божевільним геймплеєм.\n\n**2. Cocoon**\nАтмосферна пригодницька гра з головоломками та приголомшливою візуальною складовою.\n\n**3. Sea of Stars**\nНостальгічна JRPG від творців The Messenger з чудовою музикою та сюжетом.\n\n**4. Moonstone Island**\nМікс життєвої симуляції, покемоноподібних битв та досліджень.\n\nІнді-ігри доводять, що не потрібен величезний бюджет для створення справжніх шедеврів!",
                'category' => 'Огляди',
                'tags' => ['Інді', 'Пригоди', 'RPG'],
                'user' => 'IndieHunter'
            ],
            [
                'title' => 'Age of Empires IV: Season 7 - Що нового?',
                'content' => "Microsoft випустила новий сезон популярної стратегії в реальному часі. Основні нововведення:\n\n**Нова цивілізація - Японці**\nУнікальні юніти: самураї, асігару та могутні замки.\n\n**Оновлена система рангової гри**\nНові ранги та більш збалансована система підбору супротивників.\n\n**Нові карти**\n- Nagari\n- Watercourse\n- Gorge\n\n**Баланс змін**\nПослаблені китайці та французи, посилені англійці та абасиди.\n\nСезон стартує 25 жовтня, не пропустіть!",
                'category' => 'Новини',
                'tags' => ['Стратегії', 'Мультиплеєр'],
                'user' => 'StrategyKing'
            ],
            [
                'title' => 'Meta Quest 3: Революція у VR-гейміні',
                'content' => "Новий шолом від Meta встановлює нові стандарти віртуальної реальності.\n\n**Технічні характеристики:**\n- Роздільність: 2064x2208 на око\n- Частота оновлення: до 120 Гц\n- Процесор: Snapdragon XR2 Gen 2\n\n**Найкращі VR-ігри для Quest 3:**\n1. Half-Life: Alyx\n2. Beat Saber\n3. Superhot VR\n4. The Walking Dead: Saints & Sinners\n\nMixed Reality функції дозволяють поєднувати віртуальні об'єкти з реальним світом. Це справді майбутнє гейміну!",
                'category' => 'Огляди',
                'tags' => ['VR', 'Інді'],
                'user' => 'CasualPlayer'
            ],
            [
                'title' => 'Тренди гейм-індустрії 2024: Що нас чекає?',
                'content' => "Аналіз основних трендів, які визначатимуть ігрову індустрію найближчими роками:\n\n**1. Хмарний гейминг**\nXbox Cloud Gaming та GeForce Now стають все популярнішими.\n\n**2. Штучний інтелект**\nAI використовується для генерації контенту та покращення NPC.\n\n**3. Блокчейн та NFT**\nНезважаючи на критику, деякі розробники продовжують експерименти.\n\n**4. Мобільний гейминг**\nСмартфони стають все потужнішими, якість ігор зростає.\n\n**5. Інклюзивність**\nБільше уваги доступності для людей з обмеженими можливостями.\n\nІндустрія розвивається швидкими темпами!",
                'category' => 'Анонси',
                'tags' => ['Мультиплеєр', 'VR'],
                'user' => 'GameMaster'
            ],
            [
                'title' => 'Гід по налаштуванню ПК для ігор у 2024',
                'content' => "Збираєте новий гейминговий ПК? Ось рекомендації для різних бюджетів:\n\n**Бюджетна збірка ($800-1000):**\n- CPU: AMD Ryzen 5 5600X\n- GPU: RTX 4060 / RX 7600\n- RAM: 16GB DDR4-3200\n- SSD: 500GB NVMe\n\n**Середня збірка ($1500-2000):**\n- CPU: Intel i5-13600K / AMD Ryzen 7 5800X3D\n- GPU: RTX 4070 / RX 7700 XT\n- RAM: 32GB DDR4-3600\n- SSD: 1TB NVMe Gen4\n\n**Топова збірка ($3000+):**\n- CPU: Intel i7-13700K / AMD Ryzen 9 7900X\n- GPU: RTX 4080 / RTX 4090\n- RAM: 32GB DDR5-5600\n- SSD: 2TB NVMe Gen4\n\nНе забувайте про якісний блок живлення!",
                'category' => 'Гіди',
                'tags' => ['Симулятор'],
                'user' => 'ProGamer_UA'
            ],
            [
                'title' => 'Resident Evil 4 Remake: Ностальгія у новому обличчі',
                'content' => "Capcom знову вдалося створити чудовий ремейк класичної гри. RE4 Remake зберігає дух оригіналу, додаючи сучасну графіку та покращений геймплей.\n\n**Що покращили:**\n- Графіка та анімації персонажів\n- Система бою та керування\n- Баланс складності\n- Додаткові сюжетні деталі\n\n**Що залишили:**\n- Атмосферу та настрій оригіналу\n- Культові моменти та фрази\n- Основну сюжетну лінію\n\nЯкщо ви пропустили оригінал - це ідеальна можливість познайомитися з серією. Фанатам оригіналу теж сподобається!",
                'category' => 'Огляди',
                'tags' => ['Хоррор', 'Сінгл-плеєр', 'Пригоди'],
                'user' => 'CasualPlayer'
            ],
            [
                'title' => 'Найочікуваніші ігри кінця 2024 року',
                'content' => "Останній квартал року обіцяє бути насиченим на релізи:\n\n**Листопад:**\n- Call of Duty: Modern Warfare III\n- Spider-Man 2 (ексклюзив PS5)\n- Super Mario Bros. Wonder\n\n**Грудень:**\n- Avatar: Frontiers of Pandora\n- The Day Before\n- Granblue Fantasy Relink\n\n**Найбільше очікування:**\nSpider-Man 2 обіцяє стати найкращою супергеройською грою року з новими костюмами, ворогами та можливістю грати за двох павуків.\n\nCall of Duty повертається до коренів Modern Warfare з оновленим мультиплеєром.\n\nГотуйте гаманці та вільний час!",
                'category' => 'Анонси',
                'tags' => ['FPS', 'Пригоди', 'Мультиплеєр'],
                'user' => 'GameMaster'
            ]
        ];

        
        foreach ($postsData as $postData) {
            $user = $allUsers->where('name', $postData['user'])->first();
            $category = $categories->where('name', $postData['category'])->first();
            
            $post = Post::create([
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'body' => $postData['content'],
                'user_id' => $user->id,
                'category_id' => $category->id,
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30))
            ]);

            
            $postTags = $tags->whereIn('name', $postData['tags']);
            $post->tags()->attach($postTags->pluck('id'));
        }

        
        $posts = Post::all();
        $commentTexts = [
            'Дуже корисна стаття, дякую за інформацію!',
            'Повністю згоден з автором, чудовий огляд.',
            'А я думав інакше, але ваші аргументи переконливі.',
            'Вже встиг спробувати, все працює як написано!',
            'Чекаю продовження цієї теми.',
            'Можна більше деталей про це питання?',
            'Класний гайд, збережу собі в закладки.',
            'Нарешті хтось нормально все пояснив!',
            'А що думаєте про альтернативи?',
            'Спасибо за роботу, дуже якісний матеріал.',
            'Треба буде обов\'язково спробувати.',
            'Гра справді варта уваги, рекомендую.',
            'А на консолях як з цим справами?',
            'Давно шукав таку інформацію, дякую!',
            'Можливо варто додати ще кілька порад?',
            'Повністю підтримую думку автора.',
            'Цікаво, а як це порівняти з конкурентами?',
            'Обов\'язково поділюся з друзями.',
            'Чудова стаття, все по суті!',
            'А коли очікувати оновлення?'
        ];

        foreach ($posts as $post) {
            $commentsCount = rand(2, 6);
            for ($i = 0; $i < $commentsCount; $i++) {
                Comment::create([
                    'content' => $commentTexts[array_rand($commentTexts)],
                    'user_id' => $allUsers->random()->id,
                    'post_id' => $post->id,
                    'created_at' => $post->created_at->addHours(rand(1, 48)),
                    'updated_at' => $post->created_at->addHours(rand(1, 48))
                ]);
            }
        }

    }
}
