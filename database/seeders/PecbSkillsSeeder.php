<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PecbSkillsSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            'Implementing ISO/IEC 27001 Annex A Controls' => 'ISO/IEC 27001 နောက်ဆက်တွဲ A ထိန်းချုပ်မှုများ အကောင်အထည်ဖော်ခြင်း',
            'Information Security' => 'သတင်းအချက်အလက် လုံခြုံရေး',
            'Auditing ISO/IEC 27001 Annex A Controls' => 'ISO/IEC 27001 နောက်ဆက်တွဲ A ထိန်းချုပ်မှုများ စစ်ဆေးခြင်း',
            'Governance, Risk, and Compliance' => 'အုပ်ချုပ်မှု၊ အန္တရာယ်နှင့် လိုက်နာမှု',
            'Cybersecurity' => 'ဆိုက်ဘာလုံခြုံရေး',
            'Artificial Intelligence' => 'ဉာဏ်ရည်တု',
            'Data Privacy and Protection' => 'ဒေတာ ကိုယ်ရေးအချက်အလက်နှင့် ကာကွယ်မှု',
            'IT Service Management' => 'အိုင်တီ ဝန်ဆောင်မှု စီမံခန့်ခွဲမှု',
            'CMMC Compliance' => 'CMMC လိုက်နာမှု',
            'NIST Cybersecurity Framework' => 'NIST ဆိုက်ဘာလုံခြုံရေး မူဘောင်',
            'Anti-bribery Management' => 'လာဘ်ပေးလာဘ်ယူမှု တားဆီးရေး စီမံခန့်ခွဲမှု',
            'Management Systems Auditing' => 'စီမံခန့်ခွဲမှုစနစ် စစ်ဆေးခြင်း',
        ];

        $featuredTopics = [
            'Information Security',
            'Cybersecurity',
            'Artificial Intelligence',
            'Governance, Risk, and Compliance',
            'Data Privacy and Protection',
            'Implementing ISO/IEC 27001 Annex A Controls',
        ];
        $featuredUsed = [];

        $topicCopy = [
            'Governance, Risk, and Compliance' => [
                'name_my' => 'Governance, Risk & Compliance (GRC) ကျွမ်းကျင်မှုများကို မြှင့်တင်ပါ။',
                'summary_my' => 'PECB Skills သင်တန်းတိုများဖြင့် အဖွဲ့အစည်းအုပ်ချုပ်မှု၊ စွန့်စားမှုစီမံခန့်ခွဲမှုနှင့် စည်းမျဉ်းလိုက်နာမှုဆိုင်ရာ လက်တွေ့ကျွမ်းကျင်မှုများကို မြှင့်တင်ပါ။',
            ],
            'Management Systems Auditing' => [
                'name_my' => 'စီမံခန့်ခွဲမှုစနစ် စာရင်းစစ်ဆေးခြင်း (Management Systems Auditing)',
                'summary_my' => 'စီမံခန့်ခွဲမှုစနစ်များကို စစ်ဆေးအကဲဖြတ်ရာတွင် လိုအပ်သော လက်တွေ့ကျွမ်းကျင်မှုများ မြှင့်တင်နိုင်ရန် PECB Skills သင်တန်းတိုများကို MIS မှ မြန်မာနိုင်ငံရှိ ပညာရှင်များနှင့် အဖွဲ့အစည်းများအတွက် ပံ့ပိုးပေးပါသည်။',
            ],
            'CMMC Compliance' => [
                'name_my' => 'CMMC လိုက်နာမှု (CMMC Compliance)',
                'summary_my' => 'Cybersecurity Maturity Model Certification (CMMC) ဆိုင်ရာ လိုက်နာမှုလိုအပ်ချက်များနှင့် ဆိုက်ဘာလုံခြုံရေး ကျွမ်းကျင်မှုများကို မြှင့်တင်ရန် PECB Skills သင်တန်းတိုများကို MIS မှ မြန်မာနိုင်ငံရှိ ပညာရှင်များနှင့် အဖွဲ့အစည်းများအတွက် ပံ့ပိုးပေးပါသည်။',
            ],
            'NIST Cybersecurity Framework' => [
                'name_my' => 'NIST ဆိုက်ဘာလုံခြုံရေး မူဘောင် (NIST Cybersecurity Framework)',
                'summary_my' => 'NIST Cybersecurity Framework (NIST CSF) ဆိုင်ရာ အသိပညာနှင့် လက်တွေ့ကျွမ်းကျင်မှုများ မြှင့်တင်နိုင်ရန် PECB Skills သင်တန်းတိုများကို MIS မှ မြန်မာနိုင်ငံရှိ ပညာရှင်များနှင့် အဖွဲ့အစည်းများအတွက် ပံ့ပိုးပေးပါသည်။',
            ],
        ];

        $rows = json_decode(file_get_contents(database_path('data/pecb_skills.json')), true);
        $categories = [];

        foreach ($rows as $index => $row) {
            $topic = $row['topic'];
            $topicMy = $topics[$topic] ?? $topic;

            if (! isset($categories[$topic])) {
                $categories[$topic] = Category::query()->updateOrCreate(
                    ['slug' => 'skills-'.Str::slug($topic)],
                    [
                        'provider' => 'pecb_skills',
                        'name' => $topic,
                        'name_my' => $topicCopy[$topic]['name_my'] ?? $topicMy,
                        'summary' => 'Short PECB Skills courses in this field. Each course is sold by MIS for learners and teams in Myanmar.',
                        'summary_my' => $topicCopy[$topic]['summary_my'] ?? 'ဤနယ်ပယ်ရှိ PECB Skills သင်တန်းတိုများ။ သင်တန်းတစ်ခုစီကို မြန်မာနိုင်ငံရှိ သင်ယူသူနှင့် အဖွဲ့များအတွက် MIS မှ ရောင်းချသည်။',
                        'sort_order' => count($categories),
                    ]
                );
            }

            $hours = $row['hours'] ? rtrim(rtrim(number_format((float) $row['hours'], 1), '0'), '.') : null;
            $lessons = (int) $row['lessons'];
            $featured = in_array($topic, $featuredTopics, true) && ! isset($featuredUsed[$topic]);
            if ($featured) {
                $featuredUsed[$topic] = true;
            }

            $course = Course::query()->firstOrNew([
                'source_url' => 'https://pecb.com/en/skills/course?id='.$row['id'],
            ]);
            if (! $course->exists) {
                $course->slug = 'skills-'.Str::slug($row['title']);
            }
            $course->fill([
                    'category_id' => $categories[$topic]->id,
                    'provider' => 'pecb_skills',
                    'name' => $row['title'],
                    'name_my' => $row['title'],
                    'standard_code' => 'PECB Skills',
                    'summary' => "A short PECB Skills course in {$topic}. About {$hours} hours across {$lessons} lessons, taught as a skills pathway and offered by MIS in Myanmar.",
                    'summary_my' => "{$topicMy} ဆိုင်ရာ PECB Skills သင်တန်းတို။ သင်ခန်းစာ {$lessons} ခု၊ ခန့်မှန်း {$hours} နာရီ။ MIS စာရင်းသွင်းတက်ရောက်နိုင်ပါသည်။",
                    'is_featured' => $featured,
                    'sort_order' => $index + 1,
                    'price_amount' => $row['price'],
                    'price_currency' => $row['currency'] ?: 'USD',
                    'lessons' => $lessons,
                    'duration_hours' => $row['hours'],
                    'source_url' => 'https://pecb.com/en/skills/course?id='.$row['id'],
            ]);
            $course->save();
        }
    }
}
