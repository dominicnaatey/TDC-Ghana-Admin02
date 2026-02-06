<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BoardMember;
use App\Models\ManagementMember;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure the target directory exists
        Storage::disk('public')->makeDirectory('team');

        // Clear existing members
        BoardMember::truncate();
        ManagementMember::truncate();

        $boardMembers = [
            [
                'name' => 'Isaac Ashai Odamtten (MP, Tema East)',
                'position' => 'Board Chairman',
                'bio' => "Hon. Odamtten is a distinguished public servant and corporate executive with over two decades of leadership across the financial, governance and infrastructure development sectors. As the Board Chairman of TDC Ghana Ltd, he brings a powerful blend of visionary leadership and technical expertise to the Company's mandate in urban planning and regeneration. As Member of Parliament for Tema East, he continues to shape national policy, with active contributions across parliamentary committees on Health, Employment and State Enterprises.</br></br> Hon. Odamtten holds a Postgraduate Certificate in Project Management from the Ghana Institute of Management and Public Administration (GIMPA), an MBA in Accounting from the University of Ghana Business School, a Bachelor of Commerce from the University of Cape Coast, and a Master of Practical Theology from Oral Roberts University, USA. His career has spanned corporate banking, where he served as Senior Manager, Corporate Services at International Commercial Bank (now First Bank), to public sector leadership as Metropolitan Chief Executive (MCE) of the Tema Metropolitan Assembly (2013–2017), which he led to national acclaim, earning accolades including Best Performing District (2014, 2016) and significantly advancing municipal infrastructure, sanitation and international partnerships.</br></br> In both public office and corporate leadership, Hon. Odamtten has demonstrated a strategic commitment to sustainable development, stakeholder engagement and performance-based governance. His oversight of major projects, implementation of Public-Private Partnerships and advocacy for underserved communities position him as a transformational leader. As Board Chairman, he provides strategic leadership to TDC, with a focus on urban renewal, efficient service delivery and innovative infrastructure development in Tema and beyond.",
                'qualifications' => [
                    "Postgraduate Certificate in Project Management - Ghana Institute of Management and Public Administration (GIMPA)",
                    "MBA in Accounting - University of Ghana Business School",
                    "Bachelor of Commerce - University of Cape Coast",
                    "Master of Practical Theology - Oral Roberts University, USA",
                ],
                'image_source' => 'board/1.jpg', // relative to resources/images
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Courage Makafui Nunekpeku',
                'position' => 'AG Managing Director and a Member',
                'bio' => "Mr. Nunekpeku is a seasoned engineer with comprehensive expertise in Quantity Surveying and Project Management. Throughout his career, he has delivered exceptional results across complex infrastructure projects, collaborating with prestigious organisations including Regimanuel Gray Estate, Ghana Ports and Harbours Authority, Cappa D'Alberto PLC and Kelm Engineering Limited. His technical proficiency spans both domestic and international markets, supported by rigorous academic studies in Ghana and abroad, with a continued commitment to professional development.</br></br> He holds a Master of Arts degree in Public Sector Management from the University of Ghana, Legon, where he developed a strong foundation in public administration, policy formulation and institutional governance. He also earned a Bachelor of Science with Honours in Construction Engineering and Management from Liverpool John Moores University in the United Kingdom, equipping him with comprehensive technical and managerial skills in the built environment. In addition, he pursued other academic development at the Kwame Nkrumah University of Science and Technology, the University of Ulster in Northern Ireland, United Kingdom as well as the Accra and Ho Technical Universities.</br></br> Beyond his technical capabilities, Mr. Nunekpeku has proven himself as a successful entrepreneur, establishing and scaling businesses across diverse industry sectors. His strategic vision and operational expertise have enabled him to identify market opportunities and create sustainable value for stakeholders. As a leader, he combines technical precision with innovative thinking, driving results whilst maintaining the highest standards of professional integrity.",
                'qualifications' => [
                    "Master of Arts in Public Sector Management - University of Ghana, Legon",
                    "Bachelor of Science with Honours in Construction Engineering and Management - Liverpool John Moores University, UK",
                    "Academic development at Kwame Nkrumah University of Science and Technology",
                    "Academic development at University of Ulster, Northern Ireland, UK",
                    "Academic development at Accra and Ho Technical Universities",
                ],
                'image_source' => 'board/2.jpg',
                'is_board_member' => true,
                'is_management' => true, // Dual role as AG MD
                'sort_order' => 2,
            ],
            [
                'name' => 'Dorothy A. Asare-Kumah Adolf, Esq',
                'position' => 'Board Secretary',
                'bio' => "Mrs. Asare-Kumah Adolf is the Head of Corporate Planning and Communications at TDC Ghana Ltd. She holds dual Master's degrees in Communications and Law (LLM) from Grand Valley University, Michigan, USA, and the University of Law, UK, respectively. Her academic background also includes a Bachelor of Arts from the University of Ghana and a Bachelor of Laws (LLB) from the Ghana Institute of Management and Public Administration (GIMPA), as well as a Qualifying Certificate in Law from the Ghana School of Law. Additionally, she holds a Postgraduate Diploma in Education from the University of Education, Winneba, and a Diploma in Journalism from the Ghana Institute of Journalism.<br><br> Prior to joining TDC nearly two decades ago, Mrs. Asare-Kumah Adolf established her career in journalism and lectured briefly at Tarrant County Community College in Fort Worth, Texas, as well as at the Ghana Institute of Journalism. Since joining TDC, she has played a pivotal role in its transformation from a Public Corporation into a Limited Liability Company, offering strategic legal counsel to workers as a committed workers' Union leader. Her dual legal and communications expertise has been instrumental in staff welfare advocacy and institutional reform. She is a member of the Ghana Bar Association, the Ghana Journalists Association, and the Institute of Public Relations, Ghana.",
                'qualifications' => [
                    "Master's degree in Communications - Grand Valley University, Michigan, USA",
                    "Master of Laws (LLM) - University of Law, UK",
                    "Bachelor of Arts - University of Ghana",
                    "Bachelor of Laws (LLB) - Ghana Institute of Management and Public Administration (GIMPA)",
                    "Qualifying Certificate in Law - Ghana School of Law",
                    "Postgraduate Diploma in Education - University of Education, Winneba",
                    "Diploma in Journalism - Ghana Institute of Journalism",
                ],
                'image_source' => 'board/3.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Awal Adam',
                'position' => 'Member',
                'bio' => "Mr. Adam is a seasoned professional with a strong background in communication and public administration. He brings to the Board extensive experience in strategic leadership, logistics management, and stakeholder engagement across both the public and private sectors. His career reflects a consistent commitment to institutional performance, problem-solving, and results-oriented service delivery.<br><br> He holds a Master's degree in Public Administration from the Ghana Institute of Management and Public Administration (GIMPA) and a Bachelor's degree in Communication Studies from the Islamic University College, Ghana (IUCG). His academic training has equipped him with a robust foundation in policy development, organisational dynamics, and effective communication—skills he has applied across various leadership roles.<br></br> Mr. Adam has served in diverse capacities including Managing Director and Board Member of Legacy Rise Sports, Technician at Ghana Link Network Services Limited, and Sales Team Member at Stanbic Bank Ghana. As a Board Member of TDC Ghana Ltd, he is committed to enhancing institutional efficiency, promoting innovation, and strengthening stakeholder relations. His deep understanding of public sector operations and strategic focus position him as a valuable contributor to the company's ongoing transformation agenda.",
                'qualifications' => [
                    "Master's degree in Public Administration - Ghana Institute of Management and Public Administration (GIMPA)",
                    "Bachelor's degree in Communication Studies - Islamic University College, Ghana (IUCG)",
                ],
                'image_source' => 'board/4.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Abdul Gafaru Ali, Esq',
                'position' => 'Member',
                'bio' => "Mr. Ali is a legal practitioner and governance professional with a strong foundation in litigation, corporate advisory, and public policy engagement. He holds a Qualifying Certificate in Law from the Ghana School of Law, as well as a Bachelor of Laws (LLB) and a Bachelor of Arts in Political Science from the University of Ghana. His multidisciplinary background equips him with critical expertise in legal interpretation, institutional development, and regulatory compliance.<br><br> He currently serves as a Senior Associate at Sustineri Attorneys PRUC, where he leads the firm's Dispute Practice Division. His practice focuses on property acquisition, immovable property litigation, corporate transactions, trade and investment, and estate planning. Mr. Ali is a member of the Ghana Bar Association and has participated in several international leadership platforms, including the Friedrich Ebert Stiftung / You-Net Young Leaders Programme and the Socialist & Democrats (S&D Group) Africa Week Summit at the European Parliament in Brussels. <br><br> Beyond legal practice, Mr. Ali has contributed meaningfully to legal scholarship through publications and editorial work, reinforcing his commitment to thought leadership within the profession. His appointment to the Board of TDC Ghana Ltd reflects a deep dedication to strategic governance and institutional advancement. He brings to the role a wealth of expertise in legal analysis, stakeholder engagement, and governance oversight to support the company's long-term growth and compliance frameworks.",
                'qualifications' => [
                    "Qualifying Certificate in Law - Ghana School of Law",
                    "Bachelor of Laws (LLB) - University of Ghana",
                    "Bachelor of Arts in Political Science - University of Ghana",
                ],
                'image_source' => 'board/5.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Ebenezer Sam',
                'position' => 'Member',
                'bio' => "Mr. Sam is a distinguished leader in Human Resource Management and Development, committed to advancing public sector efficiency and sustainable organisational practices in Ghana. He currently serves as the Director of Human Resource Management and Development at the Ministry of Works, Housing and Water Resources, bringing over a decade of experience in public administration. He holds an MPhil in Sociology with a specialisation in Personnel and Organisational Development from the University of Ghana, alongside a Postgraduate Diploma in Public Administration from GIMPA. His international training includes certifications in Strategic Urban Planning from UTI in Cairo and Project Management from Shanghai Business School, China.<br><br> Mr. Sam's career has been marked by innovation in HR policy development, digital transformation, and institutional reform. He has spearheaded initiatives such as the Scheme of Service for key public sector institutions, gender mainstreaming frameworks, administrative writing guidelines, and performance management systems that have enhanced staff engagement and reduced absenteeism. His leadership has also introduced e-learning platforms and sustainability programmes within the Ministry, reflecting a commitment to continuous learning, inclusivity, and corporate social responsibility.<br><br> Before his appointment as Director in 2018, Mr. Sam served as Deputy Director in both the General Administration and the Policy Planning, Budgeting, Monitoring and Evaluation Directorates at the Ministry of Works and Housing and the Ministry of the Interior. He played key roles in national development frameworks, including the Ghana Poverty Reduction Strategy, the Ghana Shared Growth and Development Agenda, and the National Migration Policy. He also contributes to public sector governance as a board member of the National Commission on Small Arms and Light Weapons and the Land Use and Spatial Planning Authority. A Chartered Professional Administrator and Management Consultant, he is currently pursuing the Senior Professional in Human Resources (SPHRi) certification.",
                'qualifications' => [
                    "MPhil in Sociology with specialisation in Personnel and Organisational Development - University of Ghana",
                    "Postgraduate Diploma in Public Administration - GIMPA",
                    "Strategic Urban Planning Certification - UTI, Cairo",
                    "Project Management Certification - Shanghai Business School, China",
                    "Chartered Professional Administrator and Management Consultant",
                    "Currently pursuing Senior Professional in Human Resources (SPHRi) certification",
                ],
                'image_source' => 'board/6.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'Barbara L. Ayesu, Esq',
                'position' => 'Member',
                'bio' => "Rev. Mrs. Ayesu is a distinguished legal practitioner and governance expert with over three decades of impactful service in legal practice, public policy, and advocacy. A member of the Ghana Bar Association since 1988, she has built a career around advancing the rights of women, children, and vulnerable groups through strategic legal reform, stakeholder engagement and capacity building. Her expertise covers legal compliance, institutional development and rights-based policy advocacy. <br><br> Mrs. Ayesu holds a Master of Laws (LLM) from Georgetown University Law Center, USA, and a Bachelor of Arts in Law and Religion from the University of Ghana. Her professional work life started at the Ghana Prisons Service where she rose to the rank of Assistant Director in the Legal Department. She previously served on the Board of TDC Ghana Ltd and chaired the Audit Report Implementation Committee (ARIC), where she provided oversight in legal compliance, institutional accountability, and governance. Her leadership has driven several national and cross-border projects, including collaborations with Virginia State University and Anti-Slavery International. She also served as a consultant to reputable institutions such as the International Labour Organisation (ILO). <br><br> At present, she is the National Coordinator of LAWA (Ghana) Alumnae Inc., leading impactful programmes aimed at providing access to justice, legal empowerment, and the rehabilitation of victims of trafficking and domestic servitude. She is fluent in English, Twi, Ga and Ewe, and is widely recognised for her integrity, passion for justice, and dedication to mentoring the next generation of legal professionals. Her contribution to TDC's Board is anchored in her deep commitment to good governance, institutional accountability, and inclusive development.",
                'qualifications' => [
                    "Master of Laws (LLM) - Georgetown University Law Center, USA",
                    "Bachelor of Arts in Law and Religion - University of Ghana",
                    "Member of Ghana Bar Association since 1988",
                    "Former Assistant Director, Legal Department - Ghana Prisons Service",
                    "National Coordinator - LAWA (Ghana) Alumnae Inc.",
                ],
                'image_source' => 'board/7.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Ms. Patience Ankamah Addo',
                'position' => 'Member',
                'bio' => "Ms. Addo is a dynamic Human Resource Practitioner and education administrator with over a decade of leadership experience in education, corporate governance, and stakeholder engagement. She currently serves as the Director of El-Shadai School in Tema, where she oversees staff development, curriculum alignment, and institutional reform aimed at enhancing educational performance and outcomes. <br><br> With academic qualifications in Human Resource Management and Business Administration from Central University, Ms. Addo is currently pursuing a Bachelor of Laws (LLB) to broaden her legal and regulatory expertise. Her professional journey includes roles in public relations, stakeholder advocacy, and education management. As a former Public Relations Officer at the Ghana Industrial Trawlers Association, she led international collaboration and capacity-building initiatives that significantly influenced industry standards and practices. <br><br> Ms. Addo is also a committed civic leader, having served in senior roles within the National Democratic Congress (NDC), including Secretary of the Greater Accra Women's Working Committee and Special Aide to the 2024 Presidential Campaign Manager. Her passion for inclusive development, ethical leadership, and staff welfare drives her contributions to both the public and private sectors. She brings to the Board of TDC Ghana Ltd a well-rounded perspective grounded in governance, strategic planning, and community empowerment.",
                'qualifications' => [
                    "Human Resource Management and Business Administration - Central University",
                    "Currently pursuing Bachelor of Laws (LLB)",
                    "Former Public Relations Officer - Ghana Industrial Trawlers Association",
                    "Director - El-Shadai School in Tema",
                    "Secretary - Greater Accra Women's Working Committee (NDC)",
                    "Special Aide to 2024 Presidential Campaign Manager",
                ],
                'image_source' => 'board/8.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 8,
            ],
            [
                'name' => 'Elliot Gordor',
                'position' => 'Member',
                'bio' => "",
                'qualifications' => [],
                'image_source' => 'board/9.jpg',
                'is_board_member' => true,
                'is_management' => false,
                'sort_order' => 9,
            ],
        ];

        $managementMembers = [
            [
                'name' => 'Dr. Kwame Asante',
                'position' => 'Managing Director',
                'bio' => "Dr. Asante brings over 20 years of experience in urban development and infrastructure management to TDC Ghana.",
                'image_source' => 'leadership/1.jpg', // relative to public
                'is_board_member' => false,
                'is_management' => true,
                'sort_order' => 10,
            ],
            [
                'name' => 'Eng. Akosua Mensah',
                'position' => 'Director of Development',
                'bio' => "Eng. Mensah oversees all housing and infrastructure projects with expertise in sustainable development practices.",
                'image_source' => 'leadership/2.jpg',
                'is_board_member' => false,
                'is_management' => true,
                'sort_order' => 11,
            ],
            [
                'name' => 'Mr. Joseph Osei',
                'position' => 'Director of Operations',
                'bio' => "Mr. Osei manages day-to-day operations and ensures efficient delivery of all TDC Ghana initiatives.",
                'image_source' => 'leadership/3.jpg',
                'is_board_member' => false,
                'is_management' => true,
                'sort_order' => 12,
            ],
        ];

        // Process Board Members Array
        foreach ($boardMembers as $memberData) {
            $sourcePath = resource_path('images/' . $memberData['image_source']);
            $filename = basename($memberData['image_source']);
            $destinationPath = 'team/board-' . $filename;
            
            $imagePath = null;
            if (File::exists($sourcePath)) {
                Storage::disk('public')->put($destinationPath, File::get($sourcePath));
                $imagePath = $destinationPath;
            } else {
                $this->command->warn("Image not found: $sourcePath");
            }
            
            $commonData = [
                'name' => $memberData['name'],
                'position' => $memberData['position'],
                'bio' => $memberData['bio'],
                'qualifications' => $memberData['qualifications'],
                'image_path' => $imagePath,
                'sort_order' => $memberData['sort_order'],
                'is_active' => true,
            ];

            if ($memberData['is_board_member']) {
                BoardMember::create($commonData);
            }

            if ($memberData['is_management']) {
                ManagementMember::create($commonData);
            }
        }

        // Process Management Members Array
        foreach ($managementMembers as $memberData) {
            $sourcePath = public_path($memberData['image_source']);
            $filename = basename($memberData['image_source']);
            $destinationPath = 'team/mgmt-' . $filename;
            
            $imagePath = null;
            if (File::exists($sourcePath)) {
                Storage::disk('public')->put($destinationPath, File::get($sourcePath));
                $imagePath = $destinationPath;
            } else {
                $this->command->warn("Image not found: $sourcePath");
            }

            $commonData = [
                'name' => $memberData['name'],
                'position' => $memberData['position'],
                'bio' => $memberData['bio'],
                'qualifications' => $memberData['qualifications'] ?? [],
                'image_path' => $imagePath,
                'sort_order' => $memberData['sort_order'],
                'is_active' => true,
            ];

            if ($memberData['is_board_member']) {
                BoardMember::create($commonData);
            }
            
            if ($memberData['is_management']) {
                ManagementMember::create($commonData);
            }
        }
    }
}
