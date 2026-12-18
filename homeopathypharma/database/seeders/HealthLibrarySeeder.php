<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Services\HealthLibraryContentBuilder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HealthLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $builder = new HealthLibraryContentBuilder;

        $categories = [
            [
                'name' => 'Understanding Your Health',
                'slug' => 'understanding-your-health',
                'description' => 'General health education, body functions and common health-related questions.',
                'icon' => 'heart',
                'sort_order' => 1,
            ],
            [
                'name' => "Women's & Men's Wellness",
                'slug' => 'womens-mens-wellness',
                'description' => 'Articles addressing gender-specific health, reproductive health and hormonal wellness.',
                'icon' => 'users',
                'sort_order' => 2,
            ],
            [
                'name' => 'Everyday Wellness',
                'slug' => 'everyday-wellness',
                'description' => 'Practical articles about daily habits, nutrition, sleep and mental well-being.',
                'icon' => 'leaf',
                'sort_order' => 3,
            ],
            [
                'name' => 'Seasonal & Preventive Health',
                'slug' => 'seasonal-preventive-health',
                'description' => 'Articles about seasonal changes, preventive measures and maintaining good health throughout the year.',
                'icon' => 'shield',
                'sort_order' => 4,
            ],
        ];

        $categoryIds = [];
        foreach ($categories as $data) {
            $category = ArticleCategory::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'icon' => $data['icon'],
                    'status' => 'published',
                    'sort_order' => $data['sort_order'],
                ]
            );
            $categoryIds[$data['slug']] = $category->id;
        }

        $spotlight = $this->spotlightArticles();
        $spotlightTitles = [];
        foreach ($spotlight as $index => $item) {
            $spotlightTitles[] = $item['title'];
            $this->upsertArticle($builder, $item, $categoryIds[$item['category']], featured: true, sort: $index + 1);
        }

        foreach ($this->categoryArticles() as $categorySlug => $articles) {
            foreach ($articles as $index => $item) {
                $item['category'] = $categorySlug;
                // Keep topic lists after the featured/view-all block in sort order.
                $this->upsertArticle($builder, $item, $categoryIds[$categorySlug], featured: false, sort: 100 + $index + 1);
            }
        }

        // Keep only the curated View-all set marked featured (older demo posts stay published under topics).
        Article::query()
            ->where('is_featured', true)
            ->whereNotIn('title', $spotlightTitles)
            ->update(['is_featured' => false, 'show_on_homepage' => false]);
    }

    /**
     * @param  array{title:string,topic:string,category:string,excerpt:string,focus:string,points:list<string>}  $item
     */
    private function upsertArticle(
        HealthLibraryContentBuilder $builder,
        array $item,
        int $categoryId,
        bool $featured,
        int $sort,
    ): void {
        $body = $builder->build(
            $item['title'],
            $item['excerpt'].' Understanding the basics helps you notice patterns early and ask clearer questions during a consult.',
            [
                'What this topic usually covers' => [
                    $item['focus'],
                    'People often notice overlapping signs rather than one single clue. Keeping a short note of timing, triggers, sleep, stress, diet and medicines already in use makes a clinical conversation more useful.',
                ],
                'Practical points to remember' => array_map(
                    fn (string $point) => '• '.$point,
                    $item['points']
                ),
                'When to seek medical attention' => [
                    'Seek urgent care for sudden severe pain, breathing difficulty, chest pain, fainting, uncontrolled bleeding, confusion, high fever, or rapidly worsening symptoms. Laboratory tests and physician review remain essential whenever red flags appear.',
                ],
                'How homeopathy may approach this' => [
                    'A homeopath studies the full picture — physical details plus emotional and lifestyle context — rather than matching one label to one remedy. Two people with a similar search term can need different support. Educational reading prepares you for that conversation; it does not replace an individualised case.',
                ],
            ],
            'Small, consistent habits — sleep, hydration, balanced meals, movement, and stress recovery — often support the same goals you bring to a consult.'
        );

        Article::query()->updateOrCreate(
            ['slug' => Str::slug($item['title'])],
            [
                'article_category_id' => $categoryId,
                'title' => $item['title'],
                'content_type' => 'article',
                'excerpt' => $item['excerpt'],
                'topic_label' => $item['topic'],
                'body' => $body,
                'author_name' => 'HOMEOPATHY PHARMA Editorial',
                'seo_title' => $item['title'].' | Health Library',
                'seo_description' => Str::limit($item['excerpt'], 155, ''),
                'is_featured' => $featured,
                'show_on_homepage' => false,
                'reading_time_minutes' => $builder->estimateMinutes($body),
                'sort_order' => $sort,
                'status' => 'published',
                'published_at' => now()->subDays(max(1, 60 - $sort)),
            ]
        );
    }

    /** @return list<array{title:string,topic:string,category:string,excerpt:string,focus:string,points:list<string>}> */
    private function spotlightArticles(): array
    {
        return [
            [
                'title' => 'Thyroid Problems: Signs You Should Know',
                'topic' => 'Hormone Health',
                'category' => 'womens-mens-wellness',
                'excerpt' => 'A clear overview of common thyroid-related signs and when to get checked.',
                'focus' => 'The thyroid helps regulate energy, temperature, mood and metabolism. Both underactive and overactive patterns can change how you feel day to day.',
                'points' => [
                    'Unusual tiredness, weight change, hair thinning or feeling too hot/cold can be clues.',
                    'Blood tests ordered by a clinician confirm thyroid status — do not self-diagnose from a list of symptoms.',
                    'Share family history, medicines and recent stress during your consult.',
                ],
            ],
            [
                'title' => 'Vitamin B12 Deficiency: Common Signs and Symptoms',
                'topic' => 'Nutrition Basics',
                'category' => 'understanding-your-health',
                'excerpt' => 'Learn how low B12 may show up and why diet, absorption and testing matter.',
                'focus' => 'Vitamin B12 supports nerves and red blood cell formation. Low levels may develop slowly, especially with limited animal foods or absorption issues.',
                'points' => [
                    'Fatigue, tingling, pale look or low mood can appear — but many causes overlap.',
                    'Vegetarian and older adults may need dietary planning or clinical advice.',
                    'Confirm deficiency with appropriate tests before starting high-dose supplements.',
                ],
            ],
            [
                'title' => 'Understanding PCOS: What Every Woman Should Know',
                'topic' => 'Women’s Health',
                'category' => 'womens-mens-wellness',
                'excerpt' => 'A practical explainer of PCOS patterns, cycle changes and supportive next steps.',
                'focus' => 'PCOS is a hormonal pattern that can affect cycles, skin, hair and metabolism. It is diagnosed clinically, not from a single symptom alone.',
                'points' => [
                    'Irregular periods, acne, excess hair growth or weight around the midsection are commonly discussed signs.',
                    'Lifestyle foundations — sleep, protein-rich meals, movement — often sit alongside medical care.',
                    'A doctor can guide investigations and personalised support; avoid crash diets.',
                ],
            ],
            [
                'title' => 'Why Do You Experience Frequent Headaches?',
                'topic' => 'Everyday Symptoms',
                'category' => 'everyday-wellness',
                'excerpt' => 'Common headache triggers and red flags that need prompt medical care.',
                'focus' => 'Headaches can relate to stress, posture, dehydration, screen time, sleep debt, hormones or sinus issues. Pattern tracking helps.',
                'points' => [
                    'Note time of day, food, screens, sleep and stress around each episode.',
                    'Hydration, breaks from screens and regular meals help many people.',
                    'Sudden “worst ever” headache, neurological changes or fever need urgent care.',
                ],
            ],
            [
                'title' => 'Causes of Constipation and Ways to Prevent It',
                'topic' => 'Digestive Health',
                'category' => 'understanding-your-health',
                'excerpt' => 'Everyday reasons stools become hard to pass — and gentle prevention habits.',
                'focus' => 'Constipation often links to low fibre, low fluids, inactivity, travel, medicines or ignoring the urge to go.',
                'points' => [
                    'Aim for fibre-rich meals, steady water intake and daily walking when possible.',
                    'A regular bathroom routine after breakfast can help the gut’s natural rhythm.',
                    'See a clinician for blood in stool, severe pain, unexplained weight loss or persistent change.',
                ],
            ],
            [
                'title' => 'Understanding Migraine and Its Triggers',
                'topic' => 'Nervous System',
                'category' => 'everyday-wellness',
                'excerpt' => 'How migraine differs from ordinary headache and what often sets episodes off.',
                'focus' => 'Migraine is a neurological condition that may include throbbing pain, light/sound sensitivity, nausea or aura. Triggers vary by person.',
                'points' => [
                    'Sleep change, skipped meals, stress peaks, certain foods or screens can trigger attacks.',
                    'A simple diary of triggers and relief measures supports clinical care.',
                    'New neurological symptoms, fever or sudden onset need urgent assessment.',
                ],
            ],
            [
                'title' => 'Why Are You Always Feeling Tired?',
                'topic' => 'Energy & Recovery',
                'category' => 'understanding-your-health',
                'excerpt' => 'A structured look at everyday fatigue — sleep, stress, nutrition and when to test.',
                'focus' => 'Persistent tiredness can reflect sleep debt, low iron, thyroid change, stress load, illness recovery or poor recovery habits.',
                'points' => [
                    'Protect a consistent sleep window and reduce late caffeine when possible.',
                    'Balanced meals with protein and iron-rich foods support daytime energy.',
                    'Unexplained fatigue with weight change, breathlessness or low mood deserves a medical review.',
                ],
            ],
            [
                'title' => 'Common Causes of Acne in Adults',
                'topic' => 'Skin Health',
                'category' => 'everyday-wellness',
                'excerpt' => 'Why adult acne appears and how hormones, stress and routines play a role.',
                'focus' => 'Adult acne may relate to hormones, stress, occlusive products, diet patterns or friction from masks and helmets.',
                'points' => [
                    'Gentle cleansing and non-comedogenic products usually beat harsh scrubbing.',
                    'Hormonal cycles and PCOS-related patterns may need clinician input.',
                    'Painful cysts, scarring or sudden widespread rash should be reviewed.',
                ],
            ],
            [
                'title' => 'Understanding Insulin Resistance',
                'topic' => 'Metabolic Health',
                'category' => 'understanding-your-health',
                'excerpt' => 'What insulin resistance means in everyday language and why lifestyle matters.',
                'focus' => 'Insulin helps move glucose into cells. When sensitivity falls, the body may need more insulin — often linked with central weight, inactivity or family history.',
                'points' => [
                    'Movement after meals and protein-forward plates support steadier energy.',
                    'Sleep and stress management influence metabolic signals.',
                    'Diagnosis and medicines belong with a qualified clinician — do not self-start potent supplements.',
                ],
            ],
            [
                'title' => "Sleep Problems: Why Can't You Fall Asleep?",
                'topic' => 'Sleep Health',
                'category' => 'everyday-wellness',
                'excerpt' => 'Common reasons sleep onset is delayed — and practical wind-down habits.',
                'focus' => 'Difficulty falling asleep often links to late screens, caffeine, irregular schedules, worry loops or an overstimulating evening routine.',
                'points' => [
                    'Keep a consistent bedtime and dim lights in the last hour before sleep.',
                    'Move intense work and bright screens earlier when you can.',
                    'Loud snoring, breath pauses or daytime microsleeps need medical evaluation.',
                ],
            ],
        ];
    }

    /** @return array<string, list<array{title:string,topic:string,excerpt:string,focus:string,points:list<string>}>> */
    private function categoryArticles(): array
    {
        return [
            'understanding-your-health' => [
                $this->a('Why Does Your Body Feel Tired All the Time?', 'Energy Basics', 'Tiredness is a message — sleep, recovery, nutrition and stress all matter.', 'Ongoing fatigue is common when sleep is short, meals are irregular, stress stays high or recovery after illness is incomplete.', ['Protect 7–9 hours of sleep when possible.', 'Pair carbohydrates with protein at meals.', 'Get checked if fatigue is sudden, severe or paired with other red flags.']),
                $this->a("Understanding Your Body's Immune System", 'Body Systems', 'How your immune defences work and what supports everyday resilience.', 'The immune system recognises and responds to infections. Sleep, nutrition, vaccination history and hygiene all influence day-to-day resilience.', ['Sleep and protein intake support immune repair.', 'Hand hygiene and food safety reduce preventable infections.', 'Persistent fever or recurrent infections need clinical review.']),
                $this->a('Why Is Gut Health Important?', 'Digestive Health', 'Your gut influences digestion, comfort and more than you might expect.', 'The gut digests food, absorbs nutrients and hosts a large microbial community that interacts with immunity and comfort.', ['Fibre diversity from plants supports gut rhythm.', 'Chew well and eat without constant rushing.', 'Blood in stool or unexplained weight loss needs prompt care.']),
                $this->a("Understanding Your Body's Hormonal Signals", 'Hormone Health', 'Hormones coordinate energy, mood, cycles and metabolism.', 'Hormones are chemical messengers. Small shifts can change sleep, appetite, mood and cycle regularity.', ['Track patterns across weeks, not single days.', 'Sleep and stress strongly influence hormonal rhythm.', 'Discuss unusual bleeding, rapid weight change or severe mood shifts with a clinician.']),
                $this->a("What Happens to Your Body When You Don't Sleep Enough?", 'Sleep Health', 'Short sleep affects mood, focus, immunity and appetite signals.', 'Sleep is active recovery for brain and body. Chronic short sleep can raise stress hormones and reduce daytime clarity.', ['Keep a steady sleep and wake time.', 'Limit late caffeine and bright screens.', 'Seek care for suspected sleep apnoea or depression with insomnia.']),
                $this->a('Why Does Your Body Need Different Vitamins?', 'Nutrition Basics', 'Vitamins support energy pathways, immunity, bone and nerve health.', 'Vitamins are needed in small amounts for many cellular processes. Different foods cover different vitamins.', ['Aim for colourful plates across the week.', 'Ask before high-dose supplements if you take medicines.', 'Deficiency symptoms deserve testing, not guesswork.']),
                $this->a('Understanding the Connection Between Gut and Brain', 'Mind–Body', 'Why digestion and mood often travel together.', 'The gut and brain communicate through nerves, hormones and immune signals — stress can change gut comfort and vice versa.', ['Breathing breaks before meals can ease rush-eating.', 'Regular meals help some people with stress-linked gut symptoms.', 'Severe anxiety with gut pain still needs proper medical assessment.']),
                $this->a('What Your Hair Can Tell You About Your Health', 'Hair & Scalp', 'Hair changes can reflect stress, nutrition, hormones or scalp care.', 'Hair growth cycles respond to illness, nutrient gaps, hormones and tight styling. Sudden shedding after fever or stress is common.', ['Gentle care beats aggressive daily treatments.', 'Look at diet, thyroid history and recent illness with your clinician.', 'Patchy bald spots or scalp pain need review.']),
                $this->a('Why Is Maintaining Bone Health Important?', 'Bone Health', 'Bones remodel throughout life — load, protein and vitamin D matter.', 'Bone strength depends on minerals, protein, hormones and weight-bearing activity across decades.', ['Include walking or resistance activity if cleared by your doctor.', 'Calcium-rich foods and vitamin D status matter.', 'Fractures after mild falls need evaluation.']),
                $this->a("Understanding Your Body's Metabolism", 'Metabolic Health', 'Metabolism is your body’s energy use — more than “fast or slow”.', 'Metabolism covers converting food into energy. Muscle mass, sleep, hormones and activity all influence day-to-day energy use.', ['Build habits you can sustain rather than extreme restriction.', 'Protein and movement support lean mass.', 'Unintended weight change deserves medical attention.']),
                $this->a('Why Does Your Body Need Protein?', 'Nutrition Basics', 'Protein repairs tissues and supports satiety and immune proteins.', 'Amino acids from protein help build and repair tissues, enzymes and immune factors.', ['Spread protein across meals.', 'Include legumes, dairy, eggs, fish or other preferred sources.', 'Kidney disease needs clinician-guided protein planning.']),
                $this->a('What Happens When Your Body Is Dehydrated?', 'Hydration', 'Even mild dehydration can affect focus, headache risk and energy.', 'Water supports temperature control, digestion and circulation. Thirst, dark urine and fatigue can appear when intake is low.', ['Sip water through the day, more in heat or illness.', 'Oral fluids matter during diarrhoea or fever.', 'Confusion or inability to keep fluids down needs urgent care.']),
            ],
            'womens-mens-wellness' => [
                $this->a('Understanding Irregular Menstrual Cycles', 'Women’s Health', 'What cycle irregularity can mean and when to seek advice.', 'Cycle length can vary with stress, weight change, thyroid issues, PCOS or perimenopause. Track for a few months before concluding a pattern.', ['Note cycle length, flow and pain.', 'Sudden very heavy bleeding needs prompt care.', 'A clinician can guide tests when cycles stay irregular.']),
                $this->a('What Happens During Different Phases of Your Menstrual Cycle?', 'Women’s Health', 'A simple map of follicular, ovulatory and luteal phases.', 'Hormone levels shift across the cycle, influencing energy, skin and mood for many people.', ['Learning your phase pattern can reduce self-blame for “random” changes.', 'Pain that stops daily life deserves assessment.', 'Use cycle-aware planning for sleep and training when helpful.']),
                $this->a('Understanding PCOS and Hormonal Health', 'Women’s Health', 'How PCOS relates to cycles, skin, hair and metabolic health.', 'PCOS is a clinical pattern. Support often includes lifestyle foundations plus medical care tailored to goals such as cycles or fertility.', ['Avoid extreme dieting cycles.', 'Discuss skin, hair and metabolic concerns together.', 'Work with a qualified clinician for diagnosis.']),
                $this->a('What Is PMS and Why Does It Happen?', 'Women’s Health', 'Premenstrual changes are common — severe symptoms need support.', 'PMS reflects sensitivity to hormonal shifts before periods. Symptoms range from mild to disruptive.', ['Sleep, caffeine timing and gentle movement may help some people.', 'Track severity across cycles.', 'Debilitating mood or pain needs clinical care.']),
                $this->a('Understanding Menopause and Its Changes', 'Women’s Health', 'What menopause transition can feel like and why check-ins matter.', 'Menopause is a natural transition with possible hot flushes, sleep change, mood shifts and bone considerations.', ['Prioritise sleep and strength-friendly activity.', 'Discuss vaginal dryness, mood or bleeding patterns with a clinician.', 'Bone and heart health conversations become more important.']),
                $this->a("Why Is Iron Important for Women's Health?", 'Nutrition Basics', 'Iron supports oxygen delivery — menstrual losses raise needs for many women.', 'Low iron can contribute to tiredness and reduced exercise tolerance. Testing guides treatment.', ['Iron-rich foods help; tea/coffee near meals can reduce absorption.', 'Do not start high-dose iron without advice if levels are unknown.', 'Heavy periods with fatigue need evaluation.']),
                $this->a('Understanding Thyroid Health in Women', 'Hormone Health', 'Why thyroid issues are often discussed in women’s health visits.', 'Thyroid disorders can influence cycles, energy, weight and mood. Women are more frequently diagnosed.', ['Share family history and medicine lists.', 'Testing is the reliable way to confirm thyroid status.', 'New neck swelling or voice change needs review.']),
                $this->a("Understanding Testosterone and Men's Health", 'Men’s Health', 'Testosterone supports energy, muscle and reproductive health — context matters.', 'Levels vary with age, sleep, body weight and illness. Symptoms alone do not confirm low testosterone.', ['Sleep and resistance training support healthy physiology.', 'Avoid unregulated “boosters”.', 'Discuss persistent low libido, fatigue or mood change with a clinician.']),
                $this->a('Common Reasons Behind Hair Loss in Men', 'Men’s Health', 'Pattern hair loss and other shedding causes explained simply.', 'Male pattern hair loss is common and genetic. Stress, illness, scalp conditions or medicines can also cause shedding.', ['Gentle scalp care helps comfort.', 'Sudden patchy loss needs dermatology input.', 'Be cautious with unverified online treatments.']),
                $this->a('Why Is Prostate Health Important?', 'Men’s Health', 'Basic prostate awareness for adult men — without fear-based messaging.', 'The prostate can affect urinary flow with age. Screening decisions are individual and clinician-guided.', ['Note urinary hesitancy, night frequency or pain.', 'Hydration and timely bathroom habits help comfort.', 'Blood in urine or bone pain needs prompt care.']),
                $this->a('Understanding Reproductive Health', 'Reproductive Wellness', 'Reproductive health covers cycles, fertility awareness and infection prevention.', 'Open conversations about contraception, fertility timing and sexual health support safer decisions.', ['Use reliable contraception guidance from clinicians.', 'STI testing matters with new or multiple partners.', 'Severe pelvic pain needs urgent assessment.']),
                $this->a('How Hormones Influence Mood and Energy', 'Hormone Health', 'Hormones, sleep and stress chemistry shape how steady you feel.', 'Cortisol, thyroid hormones, sex hormones and blood sugar all influence mood and energy across the day.', ['Protect sleep as a foundation.', 'Steady meals reduce energy crashes for many people.', 'Suicidal thoughts or severe depression need immediate professional help.']),
            ],
            'everyday-wellness' => [
                $this->a('7 Everyday Habits That Support Better Health', 'Daily Habits', 'Small routines that compound: sleep, movement, meals, water and recovery.', 'Consistency beats intensity. Seven simple habits cover most foundations of everyday wellness.', ['Fixed sleep window', 'Daily walking', 'Protein at meals', 'Water bottle within reach', 'Short stress breaks', 'Less late screens', 'Regular meal timing']),
                $this->a('How Stress Affects Your Physical Health', 'Mind–Body', 'Stress is not “just mental” — muscles, sleep and digestion respond too.', 'Short stress is adaptive; chronic stress can disturb sleep, appetite, immunity and pain sensitivity.', ['Name stressors you can change vs accept.', 'Breathing or brief walks lower physiological arousal.', 'Persistent panic or burnout needs support.']),
                $this->a('Why Is Quality Sleep Important?', 'Sleep Health', 'Quality sleep restores attention, mood and metabolic balance.', 'Deep and REM sleep support memory and emotional regulation. Fragmented sleep reduces next-day resilience.', ['Cool, dark, quiet rooms help.', 'Keep caffeine earlier in the day.', 'Loud snoring with daytime sleepiness needs evaluation.']),
                $this->a('The Importance of Drinking Enough Water', 'Hydration', 'Hydration supports focus, temperature control and digestion.', 'Needs vary with climate, activity and health conditions. Pale yellow urine is a practical guide for many people.', ['Sip through the day rather than large rare gulps.', 'Increase fluids in heat or illness if advised.', 'Certain heart/kidney conditions need tailored fluid plans.']),
                $this->a('How Does Physical Inactivity Affect Your Body?', 'Movement', 'Sitting too much affects circulation, mood and metabolic health.', 'Regular movement supports muscles, bones, mood and insulin sensitivity — even short bouts help.', ['Break long sitting every 30–60 minutes.', 'Aim for enjoyable movement most days.', 'Chest pain on exertion needs urgent care.']),
                $this->a('Understanding Emotional Exhaustion', 'Mental Wellness', 'When tiredness is emotional, recovery looks different from “more coffee”.', 'Emotional exhaustion often follows prolonged caregiving, work load or unresolved stress.', ['Protect rest without guilt.', 'Share load where possible.', 'Seek professional help if hopelessness persists.']),
                $this->a('How to Build a Balanced Daily Routine', 'Daily Habits', 'A realistic routine anchors sleep, meals and recovery.', 'Balance means enough structure to reduce decision fatigue without rigidity that breaks on busy days.', ['Anchor wake time and one consistent meal.', 'Schedule recovery like any meeting.', 'Adjust routines seasonally.']),
                $this->a('Understanding Mindful Eating', 'Nutrition Basics', 'Eating with attention improves satisfaction and digestion cues.', 'Mindful eating means noticing hunger, pace and fullness without harsh food rules.', ['Put devices aside for main meals when you can.', 'Chew thoroughly.', 'Disordered eating needs specialist support.']),
                $this->a('Why Is Mental Relaxation Important?', 'Mental Wellness', 'Relaxation is a skill that lowers baseline tension.', 'Nervous systems need off-switches. Without them, sleep and patience erode.', ['Try brief daily downshifts — breath, nature, music.', 'Limit doom-scrolling before bed.', 'Ongoing anxiety disorders deserve clinical care.']),
                $this->a('How Does Excessive Screen Time Affect Your Health?', 'Digital Habits', 'Screens affect sleep light cues, posture and attention spans.', 'Late blue light, neck strain and endless scrolling can disturb sleep and mood.', ['Use night mode and distance breaks.', 'Keep phones out of bed when possible.', 'Eye pain with vision change needs an eye check.']),
                $this->a('Understanding the Importance of a Balanced Diet', 'Nutrition Basics', 'Balance means variety across food groups more than perfection.', 'A balanced plate usually includes vegetables/fruit, protein, whole grains and healthy fats in proportions that fit your health needs.', ['Cook more meals at home when feasible.', 'Limit ultra-processed defaults.', 'Medical diets should be clinician-guided.']),
                $this->a('How Does Your Lifestyle Influence Your Health?', 'Lifestyle', 'Daily choices accumulate into long-term resilience or strain.', 'Sleep, movement, relationships, substances and work stress interact. Improving one area often helps others.', ['Pick one leverage habit for 30 days.', 'Celebrate consistency over intensity.', 'Substance dependence needs professional pathways.']),
            ],
            'seasonal-preventive-health' => [
                $this->a('Staying Healthy During Monsoon', 'Seasonal Care', 'Monsoon raises infection and slip risks — prevention is practical.', 'Humidity and waterlogging increase mosquito, water-borne and fungal concerns.', ['Drink safe water and keep food covered.', 'Dry feet and skin folds to reduce fungal irritation.', 'High fever with severe weakness needs care.']),
                $this->a('Common Health Concerns During Winter', 'Seasonal Care', 'Cold air, dry skin and respiratory irritants are more common in winter.', 'Winter can worsen dry skin, joint stiffness feeling and respiratory sensitivity for some people.', ['Layer clothing and moisturise skin.', 'Keep rooms ventilated safely.', 'Breathing difficulty needs urgent help.']),
                $this->a('How to Protect Your Skin During Summer', 'Skin Health', 'Heat, sweat and sun exposure change skin needs.', 'Summer care focuses on sun protection, sweat hygiene and hydration.', ['Use shade and sunscreen as advised.', 'Wear breathable fabrics.', 'Heat exhaustion symptoms need cooling and medical help if severe.']),
                $this->a('Understanding Seasonal Allergies', 'Allergies', 'Seasonal allergies often follow pollen or dust patterns.', 'Sneezing, itchy eyes and runny nose can track seasons. Distinguishing allergy from infection matters.', ['Track timing across months.', 'Reduce indoor dust where possible.', 'Wheeze or facial swelling needs urgent care.']),
                $this->a('Why Does Your Body Need Vitamin D?', 'Nutrition Basics', 'Vitamin D supports bone and muscle function; sun and diet both matter.', 'Many people have low vitamin D depending on lifestyle and skin covering. Testing guides supplementation.', ['Safe sunlight habits vary by person and location.', 'Do not megadose without advice.', 'Bone pain or muscle weakness deserves evaluation.']),
                $this->a('Importance of Regular Health Checkups', 'Prevention', 'Checkups catch risk trends before crises.', 'Blood pressure, sugar, lipids and age-appropriate screens help long-term planning.', ['Keep a simple health file of past reports.', 'Share family history.', 'Acute symptoms still need timely care between checkups.']),
                $this->a('Understanding Preventive Healthcare', 'Prevention', 'Prevention includes vaccines, habits and early reviews.', 'Preventive care reduces complications by acting early — lifestyle, immunisation and screening.', ['Stay current on recommended vaccines with your clinician.', 'Build sustainable habits.', 'Prevention does not replace emergency care.']),
                $this->a('Why Is Hand Hygiene Important?', 'Hygiene', 'Hands spread many everyday infections — washing breaks the chain.', 'Soap and water remove microbes effectively. Alcohol rubs help when hands are not visibly dirty.', ['Wash before eating and after toilets.', 'Teach children a 20-second wash.', 'Wound care still needs clean technique.']),
                $this->a('How to Maintain Food Hygiene at Home', 'Food Safety', 'Kitchen habits prevent many stomach infections.', 'Separate raw and cooked foods, cook thoroughly and refrigerate leftovers promptly.', ['Wash produce and utensils properly.', 'Reheat leftovers until steaming hot.', 'Severe food poisoning needs medical care.']),
                $this->a('Understanding Food Safety and Storage', 'Food Safety', 'Storage temperature and time decide safety as much as cooking.', 'The danger zone for bacterial growth is roughly room-warm temperatures over time.', ['Cool leftovers quickly.', 'Check expiry and packaging integrity.', 'When in doubt, throw it out.']),
                $this->a('When Should You Seek Medical Attention?', 'Safety', 'A practical checklist of symptoms that should not wait.', 'Some symptoms are emergencies. Knowing them reduces dangerous delays.', ['Chest pain, stroke signs, severe breathlessness: emergency services.', 'Uncontrolled bleeding or high fever in infants: urgent care.', 'Trust rapid worsening as a reason to seek help.']),
                $this->a('Essential Health Checkups at Different Ages', 'Prevention', 'Screening priorities change from young adulthood through older age.', 'Age, sex and risk factors shape which tests are useful. Personalise with a clinician.', ['Know your baseline BP and sugar.', 'Update screens as you age.', 'Do not ignore new symptoms between annual visits.']),
            ],
        ];
    }

    /**
     * @param  list<string>  $points
     * @return array{title:string,topic:string,excerpt:string,focus:string,points:list<string>}
     */
    private function a(string $title, string $topic, string $excerpt, string $focus, array $points): array
    {
        return compact('title', 'topic', 'excerpt', 'focus', 'points');
    }
}
