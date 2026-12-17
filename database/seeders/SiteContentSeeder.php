<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Pathway;
use App\Models\TrainingFormat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Information Security & Cybersecurity',
                'summary' => 'Protect business information, systems, and digital services with structured security training.',
                'courses' => [
                    ['ISO/IEC 27001 Information Security Management Systems', 'ISO/IEC 27001', 'Build and improve an information security management system that protects business information.', true],
                    ['ISO/IEC 27002 Information Security Controls', 'ISO/IEC 27002', 'Select and apply information security controls that match organisational risk.', false],
                    ['PECB Chief Information Security Risk Manager', null, 'Develop the capability to lead information security risk across the organisation.', false],
                    ['ISO/IEC 27005 Information Security Risk Management', 'ISO/IEC 27005', 'Assess and treat information security risk in a structured way.', false],
                    ['ISO/IEC 27035 Information Security Incident Management', 'ISO/IEC 27035', 'Prepare for, respond to, and learn from information security incidents.', false],
                    ['ISO/IEC 27034 Application Security', 'ISO/IEC 27034', 'Build security into the way applications are specified, built, and maintained.', false],
                    ['ISO/IEC 27400 IoT Security and Privacy', 'ISO/IEC 27400', 'Address security and privacy risks in Internet of Things systems.', false],
                    ['Cybersecurity Management', null, 'Organise cybersecurity leadership, controls, and day-to-day operations.', false],
                    ['Cloud Security', null, 'Protect data, identities, and services that run in the cloud.', false],
                    ['ISO/IEC 27022 Networking Security', 'ISO/IEC 27022', 'MIS catalogue programme on networking security, listed against ISO/IEC 27022.', false],
                ],
            ],
            [
                'name' => 'Continuity, Resilience and Recovery',
                'summary' => 'Prepare people and operations to continue through disruption and recover with a plan.',
                'courses' => [
                    ['ISO 22301 Business Continuity Management', 'ISO 22301', 'Prepare for disruption through business impact analysis, continuity strategies, and recovery planning.', true],
                    ['Disaster Recovery', null, 'Plan how technology and operations are restored after a disruptive event.', false],
                    ['Crisis Management', null, 'Lead communication and decisions when the organisation is in a crisis.', false],
                    ['Operational Resilience Management', null, 'Keep important services running through disruption, not only after it.', false],
                ],
            ],
            [
                'name' => 'Privacy and Data Protection',
                'summary' => 'Manage personal information with a privacy management system that sits alongside security.',
                'courses' => [
                    ['ISO/IEC 27701 Privacy Information Management System', 'ISO/IEC 27701', 'Extend information security practice into the management of privacy information.', false],
                ],
            ],
            [
                'name' => 'AI and Digital Transformation',
                'summary' => 'Build judgement for artificial intelligence, digital change, and the risks that come with both.',
                'courses' => [
                    ['AI Risk Management', null, 'Identify and treat the risks that come with using artificial intelligence.', false],
                    ['Certified AI Manager (CAIM)', 'CAIM', 'A professional programme for people who manage artificial intelligence in an organisation.', false],
                    ['Certified Digital Transformation Officer (CDTO)', 'CDTO', 'A professional programme for people leading digital transformation.', false],
                ],
            ],
            [
                'name' => 'Governance, Risk and Compliance',
                'summary' => 'Strengthen decisions, governance, anti-bribery practice, and compliance obligations.',
                'courses' => [
                    ['ISO 31000 Risk Management', 'ISO 31000', 'Understand risk principles, the framework, assessment, and treatment so decisions are better supported.', true],
                    ['ISO/IEC 38500 IT Governance', 'ISO/IEC 38500', 'Govern how the organisation evaluates, directs, and monitors its use of IT.', false],
                    ['ISO 37000 Corporate Governance', 'ISO 37000', 'Strengthen the governance practices that guide the organisation.', false],
                    ['ISO 37001 Anti-Bribery Management System', 'ISO 37001', 'Understand anti-bribery controls, due diligence, and ethical business practice.', true],
                    ['ISO 37301 Compliance Management System', 'ISO 37301', 'Develop compliance obligations, monitoring, reporting, and improvement practices.', true],
                    ['Certified Management System Consultant', null, 'Build consulting skills used to design and deploy management systems.', false],
                ],
            ],
            [
                'name' => 'Quality, Health, Safety and Sustainability',
                'summary' => 'Improve quality, project work, workplace safety, the environment, and other management systems.',
                'courses' => [
                    ['ISO 9001 Quality Management Systems', 'ISO 9001', 'Build process discipline, customer focus, performance evaluation, and continual improvement.', true],
                    ['ISO 21502 Project Management', 'ISO 21502', 'Guide projects from initiation through delivery and close.', false],
                    ['ISO 28000 Supply Chain Security Management System', 'ISO 28000', 'Manage security risks across the supply chain.', false],
                    ['ISO 13485 Medical Devices Quality Management System', 'ISO 13485', 'Apply quality management to the medical device lifecycle.', false],
                    ['ISO/IEC 17025 Laboratory Management System', 'ISO/IEC 17025', 'Demonstrate competence in testing and calibration laboratories.', false],
                    ['ISO/IEC 20000 IT Service Management System', 'ISO/IEC 20000', 'Manage IT services with a consistent service management system.', false],
                    ['ISO 21001 Educational Organizations Management System', 'ISO 21001', 'Run an educational organisation with a management system built for learners.', false],
                    ['ISO 55001 Asset Management System', 'ISO 55001', 'Manage assets across their life so they deliver value.', false],
                    ['ISO 45001 Occupational Health and Safety Management Systems', 'ISO 45001', 'Reduce work-related injury and ill health through a structured safety system.', false],
                    ['ISO 22000 Food Safety Management System', 'ISO 22000', 'Control food safety hazards across the food chain.', false],
                    ['ISO 18788 Security Operations Management System', 'ISO 18788', 'Manage security operations with clear conduct, oversight, and accountability.', false],
                    ['ISO 50001 Energy Management System', 'ISO 50001', 'Improve energy performance with a management system.', false],
                    ['ISO 26000 Social Responsibility', 'ISO 26000', 'Use social responsibility guidance in the way the organisation operates.', false],
                    ['ISO 56001 Innovation Management System', 'ISO 56001', 'Create the conditions for innovation to be managed, not left to chance.', false],
                    ['ISO 14001 Environmental Management Systems', 'ISO 14001', 'Manage environmental responsibilities and improve environmental performance.', false],
                ],
            ],
        ];

        foreach ($categories as $index => $categoryData) {
            $category = Category::query()->updateOrCreate(
                ['slug' => Str::slug($categoryData['name'])],
                [
                    'name' => $categoryData['name'],
                    'summary' => $categoryData['summary'],
                    'sort_order' => $index + 1,
                ]
            );

            foreach ($categoryData['courses'] as $courseIndex => [$name, $code, $summary, $featured]) {
                Course::query()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'standard_code' => $code,
                        'summary' => $summary,
                        'is_featured' => $featured,
                        'sort_order' => $courseIndex + 1,
                    ]
                );
            }
        }

        $pathways = [
            [
                'name' => 'Internal Auditor Course',
                'duration' => '2 days',
                'certification' => 'Exemplar Global certified',
                'summary' => 'Develop auditing skills and practical knowledge for conducting effective internal audits.',
                'highlight' => null,
            ],
            [
                'name' => 'Lead Auditor Course',
                'duration' => '5 days',
                'certification' => 'PECB certified (IAS approved)',
                'summary' => 'Build the expertise required to perform and lead management system audits based on international standards.',
                'highlight' => 'Lead Auditor courses from USD 150 per day, including a 10% discount on the standard course fee.',
            ],
            [
                'name' => 'Document Implementer Course',
                'duration' => null,
                'certification' => null,
                'summary' => 'Learn ISO documentation, implementation methods, and consulting techniques used to deploy a management system.',
                'highlight' => null,
            ],
        ];

        foreach ($pathways as $index => $pathway) {
            Pathway::query()->updateOrCreate(
                ['slug' => Str::slug($pathway['name'])],
                $pathway + ['sort_order' => $index + 1]
            );
        }

        $formats = [
            ['Classroom Training', 'Learn with a trainer and other participants in a scheduled classroom.'],
            ['Live Online Training', 'Join instructor-led sessions remotely, including while you are working full-time.'],
            ['Self-Paced Learning', 'Study on your own schedule with structured course access.'],
        ];

        foreach ($formats as $index => [$name, $summary]) {
            TrainingFormat::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'summary' => $summary, 'sort_order' => $index + 1]
            );
        }

        $faqs = [
            [
                'How do I attend, and can I study while working?',
                'Most courses are arranged for working professionals. Depending on the course, you can join live online or study at your own pace. Ask MIS about the current intake and timetable.',
            ],
            [
                'Which routes are available for ISO and PECB courses?',
                'There are two main routes. The Implementer route is for putting a management system in place, and the Auditor route is for assessing it. The choice depends on your role and goal.',
            ],
            [
                'Are course fees published as a final price?',
                'Course fees are not published as a final price on this website. MIS confirms the amount payable before you pay.',
            ],
            [
                'Can you arrange corporate training?',
                'Yes. In-house courses can be arranged for an organisation, based on the number of participants and the topics to be covered.',
            ],
            [
                'Will I receive an internationally recognised certificate?',
                'Depending on the programme, you may receive a certificate of attendance, or an official certificate from an organisation such as PECB or KYC Lookup if you pass the relevant examination. Enrolment alone does not guarantee a certificate.',
            ],
        ];

        foreach ($faqs as $index => [$question, $answer]) {
            Faq::query()->updateOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'sort_order' => $index + 1]
            );
        }
    }
}
