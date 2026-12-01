<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'how-mis-enrols-kyc-lookup-courses',
                'title' => 'How MIS enrols KYC Lookup courses in Myanmar',
                'title_my' => 'မြန်မာနိုင်ငံတွင် MIS က KYC Lookup သင်တန်းများကို ဘယ်လို စာရင်းသွင်းပေးသလဲ',
                'excerpt' => 'MIS sells KYC Lookup AML and KYC courses as a representative. Here is what the learner gets, and what MIS confirms before you pay.',
                'excerpt_my' => 'MIS သည် KYC Lookup ၏ AML နှင့် KYC သင်တန်းများကို ကိုယ်စားလှယ်အဖြစ် ရောင်းသည်။ သင်ယူသူ ဘာရမလဲ၊ ငွေမပေးမီ MIS က ဘာအတည်ပြုမလဲ။',
                'body' => <<<'TXT'
Banks, fintech teams, law firms, and property businesses in Myanmar are being asked harder questions about customers, beneficial owners, and the source of funds. KYC Lookup publishes CPD-accredited online courses for that work. MIS Company Limited offers those courses as a KYC Lookup representative.

The course content, assessment, and CPD certificate come from KYC Lookup. MIS helps you choose a course, confirm the fee, and complete enrolment for an individual or a team. The prices shown on this website are KYC Lookup's published list prices in pounds. MIS confirms the amount payable in Myanmar before any payment.

A useful starting point is Introduction to Anti-Money Laundering, Introduction to Know Your Customer, or the senior-management course if you oversee the programme rather than operate it. Sector courses, including legal, accountancy, credit, and real estate, are for teams that need the obligation explained in the language of their work.

Send an enquiry with your role, the course name, and whether the seats are for one person or a group. MIS will reply with the current intake, access method, and fee.
TXT,
                'body_my' => <<<'TXT'
မြန်မာနိုင်ငံရှိ ဘဏ်၊ fintech၊ ဥပဒေရုံးနှင့် အိမ်ခြံမြေလုပ်ငန်းများကို ဖောက်သည်၊ အကျိုးခံစားခွင့်ပိုင်ရှင်နှင့် ငွေကြေးရင်းမြစ်အကြောင်း ပိုပြင်းထန်သော မေးခွန်းများ မေးလာသည်။ KYC Lookup က ထိုလုပ်ငန်းအတွက် CPD အသိအမှတ်ပြု အွန်လိုင်းသင်တန်းများ ထုတ်သည်။ MIS Company Limited သည် ထိုသင်တန်းများကို KYC Lookup ကိုယ်စားလှယ်အဖြစ် ပေးသည်။

သင်ခန်းစာ၊ စစ်ဆေးမှုနှင့် CPD လက်မှတ်သည် KYC Lookup မှ ဖြစ်သည်။ သင်တန်းရွေးခြင်း၊ ကြေးအတည်ပြုခြင်းနှင့် တစ်ဦးချင်း သို့မဟုတ် အဖွဲ့ စာရင်းသွင်းခြင်းကို MIS က ကူညီသည်။ ဤဝက်ဘ်ဆိုက်တွင် ဖော်ပြသော ဈေးနှုန်းများသည် KYC Lookup က ပေါင်ဖြင့် ထုတ်ပြန်ထားသော စာရင်းဈေးများ ဖြစ်သည်။ မြန်မာနိုင်ငံတွင် ပေးချေရမည့် ပမာဏကို ငွေမပေးမီ MIS က အတည်ပြုသည်။

အစပြုရန် သင့်တော်သည်မှာ ငွေကြေးခဝါချမှု တားဆီးရေး မိတ်ဆက်၊ ဖောက်သည်ကို သိရှိခြင်း မိတ်ဆက်၊ သို့မဟုတ် အစီအစဉ်ကို ကြီးကြပ်သူများအတွက် အကြီးတန်းစီမံခန့်ခွဲမှုသင်တန်း ဖြစ်သည်။ ဥပဒေ၊ စာရင်းကိုင်၊ ချေးငွေနှင့် အိမ်ခြံမြေသင်တန်းများသည် မိမိလုပ်ငန်းဘာသာစကားဖြင့် တာဝန်ကို နားလည်လိုသော အဖွဲ့များအတွက် ဖြစ်သည်။

ရာထူး၊ သင်တန်းအမည်နှင့် နေရာက တစ်ဦးအတွက်လား အဖွဲ့အတွက်လားကို စုံစမ်းစာတွင် ရေးပါ။ လက်ရှိအပတ်၊ ဝင်ရောက်နည်းနှင့် ကြေးကို MIS က ပြန်ကြားပါမည်။
TXT,
                'published_at' => now()->subDays(6),
            ],
            [
                'slug' => 'what-pecb-skills-courses-are-for',
                'title' => 'What PECB Skills courses are for',
                'title_my' => 'PECB Skills သင်တန်းများက ဘာအတွက်လဲ',
                'excerpt' => 'PECB Skills courses are short, practical lessons across security, privacy, AI, and governance. They are a different path from a five-day lead auditor course.',
                'excerpt_my' => 'PECB Skills သင်တန်းများသည် လုံခြုံရေး၊ ကိုယ်ရေးအချက်အလက်၊ ဉာဏ်ရည်တုနှင့် အုပ်ချုပ်မှုဆိုင်ရာ သင်ခန်းစာတိုများ ဖြစ်သည်။ ငါးရက်ကြာ ဦးဆောင်စာရင်းစစ်သင်တန်းနှင့် မတူပါ။',
                'body' => <<<'TXT'
A full ISO lead auditor course is the right choice when someone must plan and lead an audit. Many people do not need that first. They need a precise skill: how to write an acceptable-use rule, how to audit one Annex A control, or how to look at AI risk without pretending the whole management system is already in place.

PECB Skills courses are built for that narrower job. They are short, arranged as lessons, and taught through the PECB Skills pathway. MIS lists the current catalogue and enrols learners in Myanmar. The figure shown beside a course is the published list price. MIS confirms the fee, language, and access before you pay.

Finishing a Skills course is not the same thing as holding a PECB lead auditor credential. The course page says what you receive. If you later want the longer auditor or implementer route, the Skills course is still useful preparation.

Use the catalogue search to look for a control number, a standard, or a topic such as privacy or artificial intelligence. Then send one enquiry for the course that matches the work in front of you.
TXT,
                'body_my' => <<<'TXT'
ISO ဦးဆောင်စာရင်းစစ်သင်တန်းသည် စာရင်းစစ်ကို စီစဉ်ဦးဆောင်ရမည့်သူအတွက် မှန်ကန်သည်။ လူအများစုက အဲဒါကို အရင်မလိုပါ။ သူတို့လိုသည်မှာ တိကျသော ကျွမ်းကျင်မှုဖြစ်သည်။ လက်ခံသုံးစွဲမှုစည်းကမ်း ရေးပုံ၊ နောက်ဆက်တွဲ A ထိန်းချုပ်မှုတစ်ခုကို စစ်ဆေးပုံ၊ သို့မဟုတ် စီမံခန့်ခွဲမှုစနစ်တစ်ခုလုံး ရှိပြီးသားဟု မယူဆဘဲ ဉာဏ်ရည်တုအန္တရာယ်ကို ကြည့်ပုံ။

PECB Skills သင်တန်းများသည် ထိုကျဉ်းသော အလုပ်အတွက် ဖြစ်သည်။ တိုသည်၊ သင်ခန်းစာများအဖြစ် စီထားသည်၊ PECB Skills လမ်းကြောင်းမှ သင်ကြားသည်။ MIS က လက်ရှိစာရင်းကို ဖော်ပြပြီး မြန်မာနိုင်ငံတွင် စာရင်းသွင်းပေးသည်။ သင်တန်းဘေးတွင် ဖော်ပြသော ကိန်းဂဏန်းသည် ထုတ်ပြန်ထားသော စာရင်းဈေး ဖြစ်သည်။ ကြေး၊ ဘာသာစကားနှင့် ဝင်ရောက်ခွင့်ကို ငွေမပေးမီ MIS က အတည်ပြုသည်။

Skills သင်တန်းပြီးခြင်းသည် PECB ဦးဆောင်စာရင်းစစ် အရည်အချင်းနှင့် မတူပါ။ ဘာရမလဲကို သင်တန်းစာမျက်နှာတွင် ဖော်ပြထားသည်။ နောက်မှ စာရင်းစစ် သို့မဟုတ် အကောင်အထည်ဖော်သူ လမ်းကြောင်းကို လိုချင်လျှင် Skills သင်တန်းသည် ပြင်ဆင်မှုအဖြစ် အသုံးဝင်သေးသည်။

ထိန်းချုပ်မှုနံပါတ်၊ စံသတ်မှတ်ချက်၊ သို့မဟုတ် ကိုယ်ရေးအချက်အလက်နှင့် ဉာဏ်ရည်တုကဲ့သို့ ခေါင်းစဉ်ကို စာရင်းတွင် ရှာပါ။ ပြီးရင် ရှေ့တွင် ရှိနေသော အလုပ်နှင့် ကိုက်သော သင်တန်းတစ်ခုအတွက် စုံစမ်းပါ။
TXT,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'choosing-a-first-course',
                'title' => 'Choosing a first course: ISO, KYC, or a skills lesson',
                'title_my' => 'ပထမဆုံးသင်တန်း ရွေးခြင်း။ ISO၊ KYC သို့မဟုတ် ကျွမ်းကျင်မှုသင်ခန်းစာ',
                'excerpt' => 'Three catalogues now sit on the MIS site. Pick from the job you have this quarter, not from the longest course name.',
                'excerpt_my' => 'MIS ဆိုက်တွင် စာရင်းသုံးခု ရှိသည်။ အရှည်ဆုံး သင်တန်းအမည်ကို မကြည့်ဘဲ ဤသုံးလပတ်တွင် ရှိသော အလုပ်ကို ကြည့်ပါ။',
                'body' => <<<'TXT'
If your task is to understand a customer, a beneficial owner, or a payment, start with a KYC Lookup course. Introduction to Know Your Customer and Source of Wealth and Source of Funds are the usual first pair. Senior managers who must supervise that work should look at the board and senior-management courses instead of sitting the same introduction as the analysts.

If your task is a management system, use the ISO catalogue. ISO/IEC 27001, ISO 9001, ISO 22301, ISO 31000, ISO 37001, and ISO 37301 are the pathways most organisations ask about first. Add the internal auditor, lead auditor, or document implementer route only when you know which role you are preparing for.

If your task is one control, one technique, or a new topic such as AI governance, use a PECB Skills course. It is shorter and easier to finish beside a full-time job. It does not replace the longer certification pathway.

Tell MIS the job, the deadline, and whether you are buying one seat or a team. We will reply with the course that fits, the delivery option, and the fee to confirm.
TXT,
                'body_my' => <<<'TXT'
အလုပ်က ဖောက်သည်၊ အကျိုးခံစားခွင့်ပိုင်ရှင် သို့မဟုတ် ငွေပေးချေမှုကို နားလည်ရန်ဖြစ်လျှင် KYC Lookup သင်တန်းမှ စပါ။ ဖောက်သည်ကို သိရှိခြင်း မိတ်ဆက်နှင့် ကြွယ်ဝမှုရင်းမြစ်၊ ငွေကြေးရင်းမြစ်သည် ပထမစုံတွဲအဖြစ် သုံးလေ့ရှိသည်။ ထိုလုပ်ငန်းကို ကြီးကြပ်ရသော အကြီးတန်းမန်နေဂျာများသည် လေ့လာသူများနှင့် တူညီသော မိတ်ဆက်ကို မတက်ဘဲ ဘုတ်အဖွဲ့နှင့် အကြီးတန်းစီမံခန့်ခွဲမှုသင်တန်းကို ကြည့်သင့်သည်။

အလုပ်က စီမံခန့်ခွဲမှုစနစ်ဖြစ်လျှင် ISO စာရင်းကို သုံးပါ။ အဖွဲ့အစည်းအများစုက အရင်မေးသော လမ်းကြောင်းများမှာ ISO/IEC 27001၊ ISO 9001၊ ISO 22301၊ ISO 31000၊ ISO 37001 နှင့် ISO 37301 ဖြစ်သည်။ ပြင်ဆင်မည့် ရာထူးကို သိမှသာ အတွင်းပိုင်းစာရင်းစစ်၊ ဦးဆောင်စာရင်းစစ် သို့မဟုတ် စာရွက်စာတမ်း အကောင်အထည်ဖော်သူ လမ်းကြောင်းကို ထပ်ထည့်ပါ။

အလုပ်က ထိန်းချုပ်မှုတစ်ခု၊ နည်းလမ်းတစ်ခု၊ သို့မဟုတ် ဉာဏ်ရည်တု အုပ်ချုပ်မှုကဲ့သို့ ခေါင်းစဉ်သစ်ဖြစ်လျှင် PECB Skills သင်တန်းကို သုံးပါ။ ပိုတိုပြီး အချိန်ပြည့်အလုပ်ဘေးတွင် ပြီးနိုင်သည်။ ပိုရှည်သော အသိအမှတ်ပြုလမ်းကြောင်းကို အစားမထိုးပါ။

အလုပ်၊ နောက်ဆုံးရက်နှင့် နေရာတစ်ခုလား အဖွဲ့လားကို MIS ကို ပြောပါ။ ကိုက်ညီသော သင်တန်း၊ ပို့ချနည်းနှင့် အတည်ပြုရမည့် ကြေးကို ပြန်ကြားပါမည်။
TXT,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['is_published' => true]
            );
        }
    }
}
