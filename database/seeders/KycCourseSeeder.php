<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Database\Seeder;

class KycCourseSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::query()->updateOrCreate(
            ['slug' => 'kyc-lookup'],
            [
                'provider' => 'kyc',
                'name' => 'KYC Lookup AML & KYC',
                'name_my' => 'KYC Lookup AML နှင့် KYC',
                'summary' => 'CPD-accredited AML and KYC courses from KYC Lookup. MIS enrols learners in Myanmar as a KYC Lookup representative.',
                'summary_my' => 'KYC Lookup ၏ CPD အသိအမှတ်ပြု သင်တန်းများကို မြန်မာနိုင်ငံမှ MIS နှင့်အတူ လွယ်ကူစွာ စာရင်းသွင်းတက်ရောက်နိုင်ပါသည်။',
                'sort_order' => 1,
            ]
        );

        $copy = [
            'aml-for-senior-management-training' => [
                'AML for Senior Management and Board of Directors',
                'အကြီးတန်းစီမံခန့်ခွဲမှုနှင့် ဒါရိုက်တာဘုတ်အဖွဲ့အတွက် AML',
                'For directors and senior managers who oversee AML obligations and set the tone for the organisation.',
                'AML တာဝန်ကို ကြီးကြပ်ပြီး အဖွဲ့အစည်း၏ လမ်းကြောင်းကို ချမှတ်ရသော ဒါရိုက်တာနှင့် အကြီးတန်းမန်နေဂျာများအတွက်။',
            ],
            'aml-in-the-digital-assets-industry' => [
                'AML in the Digital Assets Industry',
                'ဒစ်ဂျစ်တယ်ပိုင်ဆိုင်မှုလုပ်ငန်းတွင် AML',
                'AML risks and customer checks for firms that deal with digital assets.',
                'ဒစ်ဂျစ်တယ်ပိုင်ဆိုင်မှုနှင့် လုပ်ကိုင်သော အဖွဲ့အစည်းများအတွက် AML အန္တရာယ်နှင့် ဖောက်သည်စစ်ဆေးမှု။',
            ],
            'aml-core-principles-refresher-course' => [
                'AML Core Principles: Refresher Course',
                'AML အခြေခံမူ ပြန်လည်သင်ကြားမှု',
                'A refresher on core AML principles for people who already apply the rules and need to stay current.',
                'AML စည်းမျဉ်းများကို လုပ်ငန်းခွင်တွင် လက်တွေ့အသုံးပြုနေပြီး နောက်ဆုံးပေါ် အသိပညာများကို ပြန်လည်မွမ်းမံလိုသူများအတွက် AML အခြေခံမူ ပြန်လည်သင်ကြားမှု။',
            ],
            'introduction-to-know-your-customer' => [
                'Introduction to Know Your Customer',
                'ဖောက်သည်စိစစ်သိရှိခြင်း (KYC) မိတ်ဆက်',
                'How customer due diligence works: who the customer is, what to collect, and when to look closer.',
                'ဖောက်သည်၏ နောက်ခံအချက်အလက်၊ ရယူရမည့် အထောက်အထားများနှင့် ထပ်မံအသေးစိတ် စိစစ်ရမည့် (EDD) အခြေအနေများကို လေ့လာခြင်း။',
            ],
            'introduction-to-beneficial-ownership' => [
                'Introduction to Beneficial Ownership',
                'အကျိုးခံစားခွင့်ရှိသော ပိုင်ရှင် (Beneficial Ownership) မိတ်ဆက်',
                'Find the people who ultimately own or control a customer, and why that matters in AML work.',
                'ဖောက်သည်ကို အမှန်တကယ် ပိုင်ဆိုင်သူ သို့မဟုတ် ထိန်းချုပ်သူကို ရှာဖွေခြင်းနှင့် AML တွင် အရေးကြီးပုံ။',
            ],
            'introduction-to-aml-cft-screening' => [
                'Introduction to AML/CFT Screening',
                'AML/CFT စစ်ဆေးခြင်း မိတ်ဆက်',
                'An introduction to screening for sanctions, politically exposed persons, and adverse information.',
                'ပိတ်ဆို့မှု၊ နိုင်ငံရေးနှင့် ဆက်နွယ်သူများနှင့် ဆိုးရွားသတင်းအတွက် စစ်ဆေးခြင်း အခြေခံ။',
            ],
            'introduction-to-anti-money-laundering' => [
                'Introduction to Anti-Money Laundering',
                'ငွေကြေးခဝါချမှု တားဆီးရေး မိတ်ဆက်',
                'How money laundering works and what an AML programme is expected to do.',
                'ငွေကြေးခဝါချမှု ဖြစ်ပေါ်ပုံနှင့် ထိရောက်သော AML အစီအစဉ်၏ လုပ်ငန်းစဉ်များ။',
            ],
            'introduction-to-customer-risk-rating' => [
                'Introduction to Customer Risk Rating',
                'ဖောက်သည်အန္တရာယ် အဆင့်သတ်မှတ်ခြင်း မိတ်ဆက်',
                'Rate customer risk and use that rating to decide how deep due diligence should go.',
                'ဖောက်သည်အန္တရာယ်ကို အဆင့်သတ်မှတ်ပြီး စစ်ဆေးမှုကို ဘယ်လောက်နက်အောင် လုပ်မလဲ ဆုံးဖြတ်ခြင်း။',
            ],
            'source-of-wealth-and-source-of-funds' => [
                'Source of Wealth and Source of Funds',
                'ကြွယ်ဝမှုရင်းမြစ်နှင့် ငွေကြေးရင်းမြစ်',
                'Separate where wealth came from and where a particular payment came from, then evidence both.',
                'ကြွယ်ဝမှုရင်းမြစ်နှင့် ငွေပေးချေမှုတစ်ခု၏ ရင်းမြစ်ကို ခွဲခြားပြီး နှစ်ခုလုံးကို အထောက်အထားပြခြင်း။',
            ],
            'introduction-to-virtual-currencies' => [
                'Introduction to Virtual Currencies',
                'အတုငွေကြေး မိတ်ဆက်',
                'A practical introduction to virtual currencies and the AML questions they raise.',
                'အတုငွေကြေးများနှင့် ၎င်းတို့က ပေါ်ပေါက်စေသော AML မေးခွန်းများ အခြေခံ။',
            ],
            'understanding-red-flags' => [
                'Understanding Red Flags',
                'သတိပေးလက္ခဏာများကို နားလည်ခြင်း',
                'Recognise warning signs in customer behaviour, documents, and transactions.',
                'ဖောက်သည်အပြုအမူ၊ စာရွက်စာတမ်းနှင့် လုပ်ငန်းစဉ်များထဲက သတိပေးလက္ခဏာများကို သိရှိခြင်း။',
            ],
            'aml-compliance-course-legal-professionals' => [
                'AML Compliance Course – Legal Professionals',
                'ဥပဒေပညာရှင်များအတွက် AML လိုက်နာမှုသင်တန်း',
                'AML duties explained for legal professionals and the matters they handle.',
                'ဥပဒေပညာရှင်များနှင့် ၎င်းတို့ကိုင်တွယ်သော ကိစ္စများအတွက် AML တာဝန်များ။',
            ],
            'aml-masterclass-training-for-senior-management' => [
                'AML Masterclass',
                'AML Masterclass',
                'A deeper course for senior people who lead AML decisions.',
                'AML ဆုံးဖြတ်ချက်ကို ဦးဆောင်သူ အကြီးတန်းများအတွက် ပိုနက်သော သင်တန်း။',
            ],
            'aml-compliance-credit-and-mortgage-sector' => [
                'AML Compliance – Credit and Mortgage Sector',
                'ချေးငွေနှင့် အိမ်ယာချေးကဏ္ဍ AML လိုက်နာမှု',
                'AML compliance for credit and mortgage businesses and the risks typical of that sector.',
                'ချေးငွေနှင့် အိမ်ယာချေးလုပ်ငန်းများ၏ ပုံမှန်အန္တရာယ်များအတွက် AML လိုက်နာမှု။',
            ],
            'aml-compliance-real-estate-property-sector-uk' => [
                'AML Compliance – Real Estate/Property Sector (UK)',
                'အိမ်ခြံမြေကဏ္ဍ AML လိုက်နာမှု (ယူကေ)',
                'AML expectations for real-estate and property work, based on the published KYC Lookup course.',
                'KYC Lookup ထုတ်ပြန်ထားသော သင်တန်းအပေါ် အခြေခံသော အိမ်ခြံမြေလုပ်ငန်း AML မျှော်မှန်းချက်။',
            ],
            'aml-compliance-accountancy-sector-uk' => [
                'AML Compliance – Accountancy Sector (UK)',
                'စာရင်းကိုင်ကဏ္ဍ AML လိုက်နာမှု (ယူကေ)',
                'AML expectations for accountancy practices, based on the published KYC Lookup course.',
                'KYC Lookup ထုတ်ပြန်ထားသော သင်တန်းအပေါ် အခြေခံသော စာရင်းကိုင်လုပ်ငန်း AML မျှော်မှန်းချက်။',
            ],
        ];

        $featured = [
            'aml-for-senior-management-training',
            'introduction-to-anti-money-laundering',
            'introduction-to-know-your-customer',
        ];

        $catalog = json_decode(file_get_contents(database_path('data/kyc_courses.json')), true);
        foreach ($catalog as $index => $row) {
            [$name, $nameMy, $summary, $summaryMy] = $copy[$row['slug']];
            Course::query()->updateOrCreate(
                ['slug' => 'kyc-'.$row['slug']],
                [
                    'category_id' => $category->id,
                    'provider' => 'kyc',
                    'name' => $name,
                    'name_my' => $nameMy,
                    'standard_code' => 'KYC Lookup',
                    'summary' => $summary,
                    'summary_my' => $summaryMy,
                    'is_featured' => in_array($row['slug'], $featured, true),
                    'sort_order' => $index + 1,
                    'price_amount' => $row['price_gbp'],
                    'price_currency' => 'GBP',
                    'source_url' => 'https://www.kyclookup.com/product/'.$row['slug'].'/',
                ]
            );
        }
    }
}
