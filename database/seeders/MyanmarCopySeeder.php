<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Pathway;
use App\Models\TrainingFormat;
use Illuminate\Database\Seeder;

class MyanmarCopySeeder extends Seeder
{
    public function run(): void
    {
        $this->categories();
        $this->courses();
        $this->pathways();
        $this->formats();
        $this->faqs();
    }

    private function categories(): void
    {
        $rows = [
            'Information Security & Cybersecurity' => ['သတင်းအချက်အလက် လုံခြုံရေးနှင့် ဆိုက်ဘာလုံခြုံရေး', 'လုပ်ငန်းသတင်းအချက်အလက်၊ စနစ်များနှင့် ဒစ်ဂျစ်တယ်ဝန်ဆောင်မှုများကို စနစ်တကျ ကာကွယ်သော သင်တန်းများ။'],
            'Continuity, Resilience and Recovery' => ['ဆက်လက်လည်ပတ်မှု၊ ခံနိုင်ရည်နှင့် ပြန်လည်ထူထောင်ရေး', 'အနှောင့်အယှက်ဖြစ်ချိန်တွင် လူနှင့် လုပ်ငန်းကို ဆက်လည်ပတ်ရန်နှင့် အစီအစဉ်ဖြင့် ပြန်ထူထောင်ရန် ပြင်ဆင်ခြင်း။'],
            'Privacy and Data Protection' => ['ကိုယ်ရေးအချက်အလက်နှင့် ဒေတာကာကွယ်မှု', 'လုံခြုံရေးနှင့် ယှဉ်တွဲသော ကိုယ်ရေးအချက်အလက် စီမံခန့်ခွဲမှုစနစ်။'],
            'AI and Digital Transformation' => ['ဉာဏ်ရည်တုနှင့် ဒစ်ဂျစ်တယ်အသွင်ကူးပြောင်းမှု', 'ဉာဏ်ရည်တု၊ ဒစ်ဂျစ်တယ်ပြောင်းလဲမှုနှင့် ၎င်းတို့ပါလာသော အန္တရာယ်အတွက် ဆုံးဖြတ်ချက်။'],
            'Governance, Risk and Compliance' => ['အုပ်ချုပ်မှု၊ အန္တရာယ်နှင့် လိုက်နာမှု', 'ဆုံးဖြတ်ချက်၊ အုပ်ချုပ်မှု၊ လာဘ်ပေးလာဘ်ယူမှု တားဆီးရေးနှင့် လိုက်နာမှုတာဝန်များကို ခိုင်မာစေခြင်း။'],
            'Quality, Health, Safety and Sustainability' => ['အရည်အသွေး၊ ကျန်းမာရေး၊ ဘေးကင်းရေးနှင့် ရေရှည်တည်တံ့မှု', 'အရည်အသွေး၊ ပရောဂျက်၊ လုပ်ငန်းခွင်ဘေးကင်းရေး၊ ပတ်ဝန်းကျင်နှင့် အခြားစီမံခန့်ခွဲမှုစနစ်များ။'],
        ];

        foreach ($rows as $name => [$nameMy, $summaryMy]) {
            Category::query()->where('name', $name)->update([
                'name_my' => $nameMy,
                'summary_my' => $summaryMy,
            ]);
        }
    }

    private function courses(): void
    {
        $rows = [
            'ISO/IEC 27001 Information Security Management Systems' => ['ISO/IEC 27001 သတင်းအချက်အလက် လုံခြုံရေး စီမံခန့်ခွဲမှုစနစ်', 'လုပ်ငန်းသတင်းအချက်အလက်ကို ကာကွယ်သော သတင်းအချက်အလက် လုံခြုံရေး စီမံခန့်ခွဲမှုစနစ်ကို တည်ဆောက်ပြီး တိုးတက်အောင် လုပ်ခြင်း။'],
            'ISO/IEC 27002 Information Security Controls' => ['ISO/IEC 27002 သတင်းအချက်အလက် လုံခြုံရေး ထိန်းချုပ်မှုများ', 'အဖွဲ့အစည်း၏ အန္တရာယ်နှင့် ကိုက်ညီသော လုံခြုံရေးထိန်းချုပ်မှုများကို ရွေးချယ် အသုံးပြုခြင်း။'],
            'PECB Chief Information Security Risk Manager' => ['PECB သတင်းအချက်အလက် လုံခြုံရေး အန္တရာယ်မန်နေဂျာချုပ်', 'အဖွဲ့အစည်းတစ်ခုလုံး၏ သတင်းအချက်အလက် လုံခြုံရေးအန္တရာယ်ကို ဦးဆောင်နိုင်စွမ်း တည်ဆောက်ခြင်း။'],
            'ISO/IEC 27005 Information Security Risk Management' => ['ISO/IEC 27005 သတင်းအချက်အလက် လုံခြုံရေး အန္တရာယ်စီမံခန့်ခွဲမှု', 'သတင်းအချက်အလက် လုံခြုံရေးအန္တရာယ်ကို စနစ်တကျ အကဲဖြတ်ပြီး ကုသခြင်း။'],
            'ISO/IEC 27035 Information Security Incident Management' => ['ISO/IEC 27035 သတင်းအချက်အလက် လုံခြုံရေး ဖြစ်ရပ်စီမံခန့်ခွဲမှု', 'လုံခြုံရေးဖြစ်ရပ်များအတွက် ပြင်ဆင်၊ တုံ့ပြန်ပြီး သင်ခန်းစာယူခြင်း။'],
            'ISO/IEC 27034 Application Security' => ['ISO/IEC 27034 အပလီကေးရှင်း လုံခြုံရေး', 'အပလီကေးရှင်းကို သတ်မှတ်၊ တည်ဆောက်၊ ထိန်းသိမ်းရာတွင် လုံခြုံရေးကို ထည့်သွင်းခြင်း။'],
            'ISO/IEC 27400 IoT Security and Privacy' => ['ISO/IEC 27400 IoT လုံခြုံရေးနှင့် ကိုယ်ရေးအချက်အလက်', 'အင်တာနက်ချိတ်ဆက်ပစ္စည်းစနစ်များ၏ လုံခြုံရေးနှင့် ကိုယ်ရေးအချက်အလက် အန္တရာယ်ကို ကိုင်တွယ်ခြင်း။'],
            'Cybersecurity Management' => ['ဆိုက်ဘာလုံခြုံရေး စီမံခန့်ခွဲမှု', 'ဆိုက်ဘာလုံခြုံရေး ဦးဆောင်မှု၊ ထိန်းချုပ်မှုနှင့် နေ့စဉ်လုပ်ငန်းကို စီစဉ်ခြင်း။'],
            'Cloud Security' => ['ကလောက်လုံခြုံရေး', 'ကလောက်ပေါ်တွင် လည်ပတ်သော ဒေတာ၊ အထောက်အထားနှင့် ဝန်ဆောင်မှုများကို ကာကွယ်ခြင်း။'],
            'ISO/IEC 27022 Networking Security' => ['ISO/IEC 27022 ကွန်ရက်လုံခြုံရေး', 'ISO/IEC 27022 နှင့် ယှဉ်၍ MIS စာရင်းတွင် ဖော်ပြထားသော ကွန်ရက်လုံခြုံရေးသင်တန်း။'],
            'ISO 22301 Business Continuity Management' => ['ISO 22301 လုပ်ငန်းဆက်လက်လည်ပတ်မှု စီမံခန့်ခွဲမှု', 'လုပ်ငန်းအကျိုးသက်ရောက်မှု ဆန်းစစ်မှု၊ ဆက်လက်လည်ပတ်မည့် နည်းလမ်းနှင့် ပြန်လည်ထူထောင်ရေး အစီအစဉ်ဖြင့် အနှောင့်အယှက်အတွက် ပြင်ဆင်ခြင်း။'],
            'Disaster Recovery' => ['ဘေးအန္တရာယ်မှ ပြန်လည်ထူထောင်ရေး', 'အနှောင့်အယှက်ဖြစ်ပြီးနောက် နည်းပညာနှင့် လုပ်ငန်းကို ဘယ်လို ပြန်ထားမလဲ စီစဉ်ခြင်း။'],
            'Crisis Management' => ['အကျပ်အတည်း စီမံခန့်ခွဲမှု', 'အဖွဲ့အစည်း အကျပ်အတည်းဖြစ်ချိန်တွင် ဆက်သွယ်ရေးနှင့် ဆုံးဖြတ်ချက်ကို ဦးဆောင်ခြင်း။'],
            'Operational Resilience Management' => ['လုပ်ငန်းလည်ပတ်မှု ခံနိုင်ရည် စီမံခန့်ခွဲမှု', 'အရေးကြီးဝန်ဆောင်မှုများကို အနှောင့်အယှက်ဖြစ်ပြီးမှ မဟုတ်ဘဲ ဖြစ်နေစဉ်တွင် ဆက်လည်ပတ်အောင် ထားခြင်း။'],
            'ISO/IEC 27701 Privacy Information Management System' => ['ISO/IEC 27701 ကိုယ်ရေးအချက်အလက် စီမံခန့်ခွဲမှုစနစ်', 'သတင်းအချက်အလက် လုံခြုံရေးအလေ့အကျင့်ကို ကိုယ်ရေးအချက်အလက် စီမံခန့်ခွဲမှုအထိ တိုးချဲ့ခြင်း။'],
            'AI Risk Management' => ['ဉာဏ်ရည်တု အန္တရာယ်စီမံခန့်ခွဲမှု', 'ဉာဏ်ရည်တုကို သုံးရာတွင် ပါလာသော အန္တရာယ်ကို ရှာဖွေပြီး ကုသခြင်း။'],
            'Certified AI Manager (CAIM)' => ['Certified AI Manager (CAIM)', 'အဖွဲ့အစည်းထဲက ဉာဏ်ရည်တုကို စီမံသူများအတွက် ပရော်ဖက်ရှင်နယ်သင်တန်း။'],
            'Certified Digital Transformation Officer (CDTO)' => ['Certified Digital Transformation Officer (CDTO)', 'ဒစ်ဂျစ်တယ်အသွင်ကူးပြောင်းမှုကို ဦးဆောင်သူများအတွက် ပရော်ဖက်ရှင်နယ်သင်တန်း။'],
            'ISO 31000 Risk Management' => ['ISO 31000 အန္တရာယ်စီမံခန့်ခွဲမှု', 'ပိုမိုကောင်းမွန်သော ဆုံးဖြတ်ချက်များ ချမှတ်နိုင်ရန် Risk Management ၏ အခြေခံမူများ၊ မူဘောင်၊ အကဲဖြတ်မှုနှင့် အန္တရာယ်ကို တုံ့ပြန်ကိုင်တွယ်ခြင်း (Risk Treatment) တို့ကို နားလည်စေခြင်း။'],
            'ISO/IEC 38500 IT Governance' => ['ISO/IEC 38500 အိုင်တီ အုပ်ချုပ်မှု', 'အဖွဲ့အစည်းက အိုင်တီကို ဘယ်လို အကဲဖြတ်၊ ညွှန်ကြား၊ စောင့်ကြည့်သည်ကို အုပ်ချုပ်ခြင်း။'],
            'ISO 37000 Corporate Governance' => ['ISO 37000 ကော်ပိုရိတ်အုပ်ချုပ်မှု', 'အဖွဲ့အစည်းကို ဦးဆောင်သော အုပ်ချုပ်မှုအလေ့အကျင့်များကို ခိုင်မာစေခြင်း။'],
            'ISO 37001 Anti-Bribery Management System' => ['ISO 37001 လာဘ်ပေးလာဘ်ယူမှု တားဆီးရေး စီမံခန့်ခွဲမှုစနစ်', 'လာဘ်ပေးလာဘ်ယူမှု တားဆီးရေး ထိန်းချုပ်မှု၊ စစ်ဆေးမှုနှင့် ကျင့်ဝတ်ဆိုင်ရာ လုပ်ငန်းအလေ့အကျင့်။'],
            'ISO 37301 Compliance Management System' => ['ISO 37301 လိုက်နာမှု စီမံခန့်ခွဲမှုစနစ်', 'လိုက်နာရမည့် တာဝန်၊ စောင့်ကြည့်မှု၊ အစီရင်ခံမှုနှင့် တိုးတက်အောင် လုပ်ခြင်း။'],
            'Certified Management System Consultant' => ['စီမံခန့်ခွဲမှုစနစ် အကြံပေး အသိအမှတ်ပြုသင်တန်း', 'စီမံခန့်ခွဲမှုစနစ်ကို ရေးဆွဲ အကောင်အထည်ဖော်ရာတွင် သုံးသော အကြံပေးကျွမ်းကျင်မှု။'],
            'ISO 9001 Quality Management Systems' => ['ISO 9001 အရည်အသွေး စီမံခန့်ခွဲမှုစနစ်', 'လုပ်ငန်းစဉ်စည်းကမ်း၊ ဖောက်သည်အာရုံ၊ စွမ်းဆောင်ရည်အကဲဖြတ်မှုနှင့် ဆက်တိုက်တိုးတက်မှု။'],
            'ISO 21502 Project Management' => ['ISO 21502 ပရောဂျက်စီမံခန့်ခွဲမှု', 'ပရောဂျက်ကို စတင်ချိန်မှ ပေးအပ်ပြီး ပိတ်သိမ်းချိန်အထိ လမ်းညွှန်ခြင်း။'],
            'ISO 28000 Supply Chain Security Management System' => ['ISO 28000 ထောက်ပံ့ရေးကွင်းဆက် လုံခြုံရေး စီမံခန့်ခွဲမှုစနစ်', 'ထောက်ပံ့ရေးကွင်းဆက်တစ်လျှောက် လုံခြုံရေးအန္တရာယ်ကို စီမံခြင်း။'],
            'ISO 13485 Medical Devices Quality Management System' => ['ISO 13485 ဆေးဘက်ဆိုင်ရာပစ္စည်း အရည်အသွေး စီမံခန့်ခွဲမှုစနစ်', 'ဆေးဘက်ဆိုင်ရာပစ္စည်း၏ ဘဝစက်ဝန်းတွင် အရည်အသွေးစီမံခန့်ခွဲမှုကို အသုံးပြုခြင်း။'],
            'ISO/IEC 17025 Laboratory Management System' => ['ISO/IEC 17025 ဓာတ်ခွဲခန်း စီမံခန့်ခွဲမှုစနစ်', 'စမ်းသပ်မှုနှင့် ချိန်ညှိဓာတ်ခွဲခန်းများ၏ စွမ်းရည်ကို ပြသခြင်း။'],
            'ISO/IEC 20000 IT Service Management System' => ['ISO/IEC 20000 အိုင်တီ ဝန်ဆောင်မှု စီမံခန့်ခွဲမှုစနစ်', 'အိုင်တီဝန်ဆောင်မှုကို တစ်သမတ်တည်းသော စနစ်ဖြင့် စီမံခြင်း။'],
            'ISO 21001 Educational Organizations Management System' => ['ISO 21001 ပညာရေးအဖွဲ့အစည်း စီမံခန့်ခွဲမှုစနစ်', 'သင်ယူသူအတွက် တည်ဆောက်ထားသော စနစ်ဖြင့် ပညာရေးအဖွဲ့အစည်းကို လည်ပတ်ခြင်း။'],
            'ISO 55001 Asset Management System' => ['ISO 55001 ပိုင်ဆိုင်မှု စီမံခန့်ခွဲမှုစနစ်', 'ပိုင်ဆိုင်မှုများက တန်ဖိုးပေးအောင် ၎င်းတို့၏ ဘဝတစ်လျှောက် စီမံခြင်း။'],
            'ISO 45001 Occupational Health and Safety Management Systems' => ['ISO 45001 လုပ်ငန်းခွင် ကျန်းမာရေးနှင့် ဘေးကင်းရေး စနစ်', 'စနစ်တကျ ဘေးကင်းရေးစနစ်ဖြင့် အလုပ်နှင့်ဆိုင်သော ထိခိုက်မှုနှင့် နာမကျန်းမှုကို လျှော့ချခြင်း။'],
            'ISO 22000 Food Safety Management System' => ['ISO 22000 အစားအစာဘေးကင်းရေး စနစ်', 'အစားအစာကွင်းဆက်တစ်လျှောက် အန္တရာယ်များကို ထိန်းချုပ်ခြင်း။'],
            'ISO 18788 Security Operations Management System' => ['ISO 18788 လုံခြုံရေးလုပ်ငန်း စီမံခန့်ခွဲမှုစနစ်', 'ကျင့်ဝတ်၊ ကြီးကြပ်မှုနှင့် တာဝန်ခံမှု ရှင်းလင်းစွာဖြင့် လုံခြုံရေးလုပ်ငန်းကို စီမံခြင်း။'],
            'ISO 50001 Energy Management System' => ['ISO 50001 စွမ်းအင် စီမံခန့်ခွဲမှုစနစ်', 'စီမံခန့်ခွဲမှုစနစ်ဖြင့် စွမ်းအင်စွမ်းဆောင်ရည်ကို တိုးတက်စေခြင်း။'],
            'ISO 26000 Social Responsibility' => ['ISO 26000 လူမှုတာဝန်ယူမှု', 'အဖွဲ့အစည်းလည်ပတ်ပုံတွင် လူမှုတာဝန်ယူမှု လမ်းညွှန်ကို သုံးခြင်း။'],
            'ISO 56001 Innovation Management System' => ['ISO 56001 ဆန်းသစ်တီထွင်မှု စီမံခန့်ခွဲမှုစနစ်', 'ဆန်းသစ်တီထွင်မှုကို ကံစမ်းခြင်းမဟုတ်ဘဲ စီမံနိုင်သော အခြေအနေ ဖန်တီးခြင်း။'],
            'ISO 14001 Environmental Management Systems' => ['ISO 14001 ပတ်ဝန်းကျင် စီမံခန့်ခွဲမှုစနစ်', 'ပတ်ဝန်းကျင်တာဝန်ကို စီမံပြီး ပတ်ဝန်းကျင်စွမ်းဆောင်ရည်ကို တိုးတက်စေခြင်း။'],
        ];

        foreach ($rows as $name => [$nameMy, $summaryMy]) {
            Course::query()->where('name', $name)->where('provider', 'mis')->update([
                'name_my' => $nameMy,
                'summary_my' => $summaryMy,
            ]);
        }
    }

    private function pathways(): void
    {
        Pathway::query()->where('name', 'Internal Auditor Course')->update([
            'name_my' => 'အတွင်းပိုင်း စာရင်းစစ်သင်တန်း',
            'duration_my' => '၂ ရက်',
            'certification_my' => 'Exemplar Global အသိအမှတ်ပြု',
            'summary_my' => 'ထိရောက်သော အတွင်းပိုင်းစာရင်းစစ်အတွက် စာရင်းစစ်ကျွမ်းကျင်မှုနှင့် လက်တွေ့အသိကို တည်ဆောက်ခြင်း။',
        ]);
        Pathway::query()->where('name', 'Lead Auditor Course')->update([
            'name_my' => 'ဦးဆောင် စာရင်းစစ်သင်တန်း',
            'duration_my' => '၅ ရက်',
            'certification_my' => 'PECB အသိအမှတ်ပြု (IAS အတည်ပြု)',
            'summary_my' => 'နိုင်ငံတကာစံများအပေါ် အခြေခံပြီး စီမံခန့်ခွဲမှုစနစ် စာရင်းစစ်ကို လုပ်ဆောင်၊ ဦးဆောင်နိုင်သော ကျွမ်းကျင်မှု။',
            'highlight_my' => 'ဦးဆောင်စာရင်းစစ်သင်တန်းကို တစ်ရက်လျှင် အမေရိကန်ဒေါ်လာ ၁၅၀ မှ စတင်ပြီး စံသင်တန်းကြေးတွင် ၁၀ ရာခိုင်နှုန်း လျှော့ဈေး ပါဝင်သည်။',
        ]);
        Pathway::query()->where('name', 'Document Implementer Course')->update([
            'name_my' => 'စီမံခန့်ခွဲမှုစနစ် အကောင်အထည်ဖော်သူ (Implementer) သင်တန်း',
            'summary_my' => 'စီမံခန့်ခွဲမှုစနစ် တပ်ဆင်ရာတွင် သုံးသော ISO စာရွက်စာတမ်း၊ အကောင်အထည်ဖော်နည်းနှင့် အကြံပေးနည်းလမ်းများ။',
        ]);
    }

    private function formats(): void
    {
        TrainingFormat::query()->where('name', 'Classroom Training')->update([
            'name_my' => 'စာသင်ခန်း သင်တန်း',
            'summary_my' => 'သတ်မှတ်ထားသော စာသင်ခန်းတွင် သင်တန်းဆရာနှင့် အခြားသူများနှင့်အတူ သင်ယူခြင်း။',
        ]);
        TrainingFormat::query()->where('name', 'Live Online Training')->update([
            'name_my' => 'တိုက်ရိုက် အွန်လိုင်းသင်တန်း',
            'summary_my' => 'အချိန်ပြည့် အလုပ်လုပ်နေစဉ်အပါအဝင် အဝေးမှ သင်တန်းဆရာဦးဆောင်သည့် အစည်းအဝေးသို့ တက်ခြင်း။',
        ]);
        TrainingFormat::query()->where('name', 'Self-Paced Learning')->update([
            'name_my' => 'ကိုယ်တိုင်အချိန်ဇယားဖြင့် သင်ယူခြင်း',
            'summary_my' => 'စီစဉ်ထားသော သင်တန်းဝင်ရောက်ခွင့်ဖြင့် မိမိအချိန်ဇယားအတိုင်း လေ့လာခြင်း။',
        ]);
    }

    private function faqs(): void
    {
        $rows = [
            ['How do I attend, and can I study while working?', 'Most courses are arranged for working professionals. Depending on the course, you can join live online or study at your own pace. Ask MIS about the current intake and timetable.', 'သင်တန်းများကို မည်သို့ တက်ရောက်ရမည်နည်း။ အလုပ်တစ်ဖက်ဖြင့် တက်ရောက်နိုင်ပါသလား။', 'သင်တန်းအများစုကို လုပ်ငန်းခွင်ဝင်နေသော ပညာရှင်များအတွက် အဆင်ပြေစေရန် စီစဉ်ပေးထားပါသည်။ ရွေးချယ်ထားသည့် သင်တန်းအမျိုးအစားပေါ် မူတည်၍ Online (Live) သို့မဟုတ် Self-paced (မိမိအဆင်ပြေသည့်အချိန် လေ့လာနိုင်သော) ပုံစံဖြင့် တက်ရောက်နိုင်ပါသည်။ လက်ရှိဖွင့်လှစ်မည့် သင်တန်းအပတ်စဉ်နှင့် အချိန်ဇယားကို ဆက်သွယ်မေးမြန်းနိုင်ပါသည်။'],
            ['Which routes are available for ISO and PECB courses?', 'There are two main routes. The Implementer route is for putting a management system in place, and the Auditor route is for assessing it. The choice depends on your role and goal.', 'ISO နှင့် PECB သင်တန်းများတွင် မည်သည့်လမ်းကြောင်းများကို ရွေးချယ်နိုင်ပါသနည်း။', 'မိမိ၏ လုပ်ငန်းတာဝန်နှင့် ရည်မှန်းချက်ပေါ် မူတည်၍ စီမံခန့်ခွဲမှုစနစ်ကို အကောင်အထည်ဖော်မည့် Implementer လမ်းကြောင်းနှင့် စစ်ဆေးအကဲဖြတ်မည့် Auditor လမ်းကြောင်း ဟူ၍ အဓိကလမ်းကြောင်း (၂) ခု ခွဲခြားသင်ကြားပေးပါသည်။'],
            ['Are course fees published as a final price?', 'Course fees are not published as a final price on this website. MIS confirms the amount payable before you pay.', 'သင်တန်းကြေးကို ဝက်ဘ်ဆိုက်တွင် အပြီးအစီးဈေးအဖြစ် ဖော်ပြထားပါသလား။', 'သင်တန်းကြေးကို ဝက်ဘ်ဆိုက်တွင် အပြီးအစီးဈေးအဖြစ် မဖော်ပြထားပါ။ ငွေပေးချေမှု မပြုလုပ်မီ ကျသင့်ငွေပမာဏကို MIS မှ ပြန်လည်အတည်ပြုပေးပါမည်။'],
            ['Can you arrange corporate training?', 'Yes. In-house courses can be arranged for an organisation, based on the number of participants and the topics to be covered.', 'ကုမ္ပဏီ သို့မဟုတ် အဖွဲ့အစည်းလိုက် (Corporate Training) သီးသန့် စီစဉ်ပေးပါသလား။', 'ဟုတ်ကဲ့၊ စီစဉ်ပေးပါသည်။ အဖွဲ့အစည်းများ၏ လိုအပ်ချက်နှင့် ကိုက်ညီသော In-house သင်တန်းများကို ဝန်ထမ်းအရေအတွက်နှင့် သင်ကြားမည့် ခေါင်းစဉ်များပေါ် မူတည်၍ သီးသန့်ညှိနှိုင်း စီစဉ်ပေးလျက်ရှိပါသည်။'],
            ['Will I receive an internationally recognised certificate?', 'Depending on the programme, you may receive a certificate of attendance, or an official certificate from an organisation such as PECB or KYC Lookup if you pass the relevant examination. Enrolment alone does not guarantee a certificate.', 'သင်တန်းပြီးဆုံးပါက နိုင်ငံတကာအသိအမှတ်ပြု လက်မှတ် (Certificate) ရရှိပါမည်လား။', 'ရွေးချယ်ထားသည့် သင်တန်းအစီအစဉ်အလိုက် သင်တန်းတက်ရောက်မှု ပြီးဆုံးခြင်း လက်မှတ် (Certificate of Attendance) သို့မဟုတ် သက်ဆိုင်ရာ စာမေးပွဲအောင်မြင်ပါက PECB / KYC Lookup စသည့် နိုင်ငံတကာအဖွဲ့အစည်းများမှ ထုတ်ပေးသော တရားဝင် အသိအမှတ်ပြု လက်မှတ်များကို ရရှိမည် ဖြစ်ပါသည်။'],
        ];

        $keep = [];
        foreach ($rows as $index => [$question, $answer, $questionMy, $answerMy]) {
            Faq::query()->updateOrCreate(
                ['question' => $question],
                [
                    'answer' => $answer,
                    'question_my' => $questionMy,
                    'answer_my' => $answerMy,
                    'sort_order' => $index + 1,
                ]
            );
            $keep[] = $question;
        }

        Faq::query()->whereNotIn('question', $keep)->delete();
    }
}
