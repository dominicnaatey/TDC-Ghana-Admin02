<?php

namespace Database\Seeders;

use App\Models\ManagementMember;
use Illuminate\Database\Seeder;

class ManagementMembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => "Courage Makafui Nunekpeku",
                'position' => "Managing Director",
                'bio' => "Mr. Nunekpeku is a seasoned engineer with expertise in Quantity Surveying and Project Management. Throughout his career, he has delivered exceptional results across complex infrastructure projects, collaborating with prestigious organisations including Regimanuel Gray Estate, the Ghana Ports and Harbours Authority, Cappa D'Alberto PLC and Kelm Engineering Limited. His technical proficiency spans both domestic and international markets, supported by rigorous academic studies in Ghana and abroad, with a continued commitment to professional development.<br><br>He holds a Master of Arts degree in Public Sector Management from the University of Ghana, Legon, where he developed a strong foundation in public administration, policy formulation and institutional governance. He also earned a Bachelor of Science with Honours in Construction Engineering and Management from Liverpool John Moores University in the United Kingdom, equipping him with comprehensive technical and managerial skills in the built environment. In addition, he pursued other academic interests at the Kwame Nkrumah University of Science and Technology, the University of Ulster in Northern Ireland, United Kingdom as well as the Accra and Ho Technical Universities.<br><br>Beyond his technical capabilities, Mr. Nunekpeku has proven himself as a successful entrepreneur, establishing and scaling businesses across diverse industry sectors. His strategic vision and operational expertise have enabled him to identify market opportunities and create sustainable value for stakeholders. As a leader, he combines technical precision with innovative thinking, driving results whilst maintaining the highest standards of professional integrity.",
                'image_path' => "management/1.jpg",
                'qualifications' => [
                    "Master of Arts in Public Sector Management - University of Ghana, Legon",
                    "Bachelor of Science with Honours in Construction Engineering and Management - Liverpool John Moores University, UK",
                    "Studies at Kwame Nkrumah University of Science and Technology",
                    "Studies at University of Ulster, Northern Ireland, UK",
                    "Studied at Accra and Ho Technical Universities",
                ],
                'sort_order' => 1,
            ],
            [
                'name' => "Abdul Al - Mumin Yakubu, Esq",
                'position' => "General Manager, Finance & Administration",
                'bio' => "Alhaji Abdul Al-Mumin Yakubu is the General Manager in charge of Finance and Administration at TDC Ghana Ltd. He is a distinguished Fellow of both the Association of Chartered Certified Accountants (ACCA) and the Institute of Chartered Accountants, Ghana (ICAG). In addition, he is a Barrister at Law and a member of the Ghana Bar Association.<br><br>Abdul holds a Qualifying Certificate in Law from the Ghana School of Law, Makola, and a Bachelor of Laws (LLB) degree from the Ghana Institute of Management and Public Administration (GIMPA), where he focused on Labour Law, Administrative Law, Commercial Law, as well as Corporate and Public Financial Management Laws. He also earned a Master of Science (MSc) in Accounting and Finance from the University of Northampton, UK.<br><br>With nearly thirty(30) years of professional experience, Abdul has developed deep expertise in finance, auditing, internal systems review, and recovery strategies. He began his career at TDC in 1995 as an Audit Clerk and steadily progressed through roles including Audit Supervisor, Finance Manager, and Finance Director. Since 2015, he has led the Finance and Administration division as General Manager, providing strategic leadership and driving growth across the organization.",
                'image_path' => "management/2.jpg",
                'qualifications' => [
                    "Fellow of the Association of Chartered Certified Accountants (ACCA)",
                    "Fellow of the Institute of Chartered Accountants, Ghana (ICAG)",
                    "Barrister at Law - Member of Ghana Bar Association",
                    "Master of Science in Accounting and Finance - University of Northampton, UK",
                    "Bachelor of Laws (LLB) - Ghana Institute of Management and Public Administration (GIMPA)",
                    "Qualifying Certificate in Law - Ghana School of Law, Makola",
                ],
                'sort_order' => 2,
            ],
            [
                'name' => "Cynthia Lariba Zotbah Abaduri-Weseh",
                'position' => "Head of Finance",
                'bio' => "Mrs. Cynthia Lariba Zotbah Abaduri-Weseh is the Head of Finance of TDC Ghana Ltd, where she oversees corporate and project budgets, financial analysis, reporting and internal controls.<br><br>She is a Chartered Certified Accountant with over 20 years of experience spanning finance, accounting and estate management in the large-scale business, construction and real estate sectors. She has a proven track record of driving cost reduction, maximizing revenue and strengthening business continuity through expertise in budgeting, financial reporting, risk management, taxation, project evaluation, and cost control.<br><br>Cynthia holds a Post Chartered Diploma in Business Analytics, an MSc in Industrial Finance and Investment from KNUST, a BSc in Applied Accounting from Oxford Brookes University (UK). She is a fellow of the Association of Chartered Accountants (ACCA, UK) and a member of the Institute of Chartered Accountants Ghana.",
                'image_path' => "management/3.jpg",
                'qualifications' => [
                    "Fellow of the Association of Chartered Accountants (ACCA, UK)",
                    "Member of the Institute of Chartered Accountants, Ghana (ICAG)",
                    "Post Chartered Diploma in Business Analytics",
                    "MSc in Industrial Finance and Investment - Kwame Nkrumah University of Science and Technology (KNUST)",
                    "BSc in Applied Accounting - Oxford Brookes University (UK)"
                ],
                'sort_order' => 3,
            ],
            [
                'name' => "George Opoku-Ware Boateng, Esq",
                'position' => "Head of Legal",
                'bio' => "George Opoku-Ware Boateng holds a Master's Degree in Management and Administration from the University of Ghana Business School, Legon. He also earned a Bachelor of Arts in History and Religions and a Bachelor of Laws, both from the University of Ghana.<br><br>Called to the Ghana Bar in 2008, he has maintained an active membership with the Ghana Bar Association since then. Beginning his career at TDC as a Legal Officer in 2008, GEORGE OPOKU-WARE BOATENG has played an integral role in the company's legal endeavors, successfully prosecuting and defending major cases.<br><br>His extensive experience and steadfast commitment led to his appointment as Head of Legal in 2025, where he continues to provide expert legal oversight and guidance.",
                'image_path' => "management/4.jpg",
                'qualifications' => [
                    "Master's Degree in Management and Administration - University of Ghana Business School, Legon",
                    "Bachelor of Laws - University of Ghana",
                    "Bachelor of Arts in History and Religions - University of Ghana",
                    "Called to the Ghana Bar in 2008",
                    "Member of Ghana Bar Association",
                ],
                'sort_order' => 4,
            ],
            [
                'name' => "Dorothy A. Asare - Kumah Adolf ,Esq",
                'position' => "Board Secretary and Head of Corporate Planning & Communication",
                'bio' => "Mrs. Asare-Kumah Adolf is the Head of Corporate Planning and Communications at TDC Ghana Ltd. She holds dual Master's degrees in Communications and Law (LLM) from Grand Valley University, Michigan, USA, and the University of Law, UK, respectively. Additionally, she holds a Postgraduate Diploma in Education from the University of Education, Winneba, and a Diploma in Journalism from the Ghana Institute of Journalism.<br><br>Prior to joining TDC nearly two decades ago, Mrs. Asare-Kumah Adolf established her career in journalism and lectured briefly at Tarrant County Community College in Fort Worth, Texas, as well as at the Ghana Institute of Journalism. As a former workers' Union leader, she continuously utilised her dual legal and communications expertise in staff welfare advocacy and institutional reforms.<br><br>She is a member of the Ghana Bar Association, the Ghana Journalists Association and the Institute of Public Relations, Ghana.",
                'image_path' => "management/5.jpg",
                'qualifications' => [
                    "Master's Degree in Communications - Grand Valley University, Michigan, USA",
                    "Master of Laws (LLM) - University of Law, UK",
                    "Postgraduate Diploma in Education - University of Education, Winneba",
                    "Diploma in Journalism - Ghana Institute of Journalism",
                    "Member of Ghana Bar Association",
                    "Member of Ghana Journalists Association",
                    "Member of Institute of Public Relations, Ghana",
                ],
                'sort_order' => 5,
            ],
            [
                'name' => "Samuel Abutiate",
                'position' => "Chief Internal Auditor",
                'bio' => "A Chartered Accountant by profession, Mr. Samuel Abutiate is a product of University of Ghana Business School, from where he holds a Bachelor of Science (BSc) Honors Degree in Accounting.<br><br>He also holds a Masters of Business Administration (MBA) Degree in Finance also from University of Ghana Business School.<br><br>He is a good standing member of the Institute of Chartered Accountants (ICA) Ghana, membership of Institute of Internal Auditors Ghana and obtained the Professional Level of the Chartered Institute of Taxation, Ghana.<br><br>He has over 22 years varied and extensive experience in the Services, Manufacturing and Real Estates Industries. Mr. Abutiate has detailed knowledge in Auditing, Accounting, Financial Management and Real Estate Development.<br><br>Samuel commenced his career at Ghana Post Company Limited in 2003 as Assistant Audit Manager. He moved to Crystal Auto Limited, a Manufacturing Company in 2007, as an Accounts Manager and later joined TDC Ghana Ltd in 2011, as an Internal Audit Manager.<br><br>Prior to his appointment as Ag. Chief Internal Auditor, he attended many capacity building and management trainee workshops. He served in various capacities and on various committees. He was an Executive Member of the Senior Staff Association in the Company for two consecutive terms.<br><br>In his current position, he manages and oversees the activities of the Internal Audit Department.",
                'image_path' => "management/7.jpg",
                'qualifications' => [
                    "Bachelor of Science (BSc) Honours in Accounting - University of Ghana Business School",
                    "Master of Business Administration (MBA) in Finance - University of Ghana Business School",
                    "Member of Institute of Chartered Accountants (ICA) Ghana",
                    "Member of Institute of Internal Auditors Ghana",
                    "Professional Level - Chartered Institute of Taxation, Ghana",
                ],
                'sort_order' => 7,
            ],
            [
                'name' => "Sarah Donkor",
                'position' => "Head of Estates",
                'bio' => "Surveyor Sarah Donkor (Mrs) has over two decades experience in Land Administration and Management.<br><br> She joined TDC in 1999 as a National Service person and has risen through the ranks to her current position as the Head of Estates.<br><br> She is a Chartered Valuer and a professional member of the Ghana Institution of Surveyors (GhIS). She holds a BSC in Land Economy and MSc in Real Estate from the Kwame Nkrumah University of Science and Technology. Kumasi. She has attended several Capacity Building courses in Valuation, Land Administration and Management. She serves on the Board of Regency Engineering and Construction Limited (REC), a Ghanaian company which offers Engineering and Project Management services.",
                'image_path' => "management/8.jpg",
                'qualifications' => [
                    "BSc in Land Economy - Kwame Nkrumah University of Science and Technology, Kumasi",
                    "MSc in Real Estate - Kwame Nkrumah University of Science and Technology, Kumasi",
                    "Chartered Valuer",
                    "Professional Member of Ghana Institution of Surveyors (GhIS)",
                    "Board Member - Regency Engineering and Construction Limited (REC)",
                ],
                'sort_order' => 8,
            ],
            [
                'name' => "Rhoden Dogbe",
                'position' => "Head of Development",
                'bio' => "Rhoden Dzifa Komi Dogbe is a distinguished Geodetic Engineer, licensed surveyor, and an ordained Reverend Minister with over 20 years of experience in engineering, Christian ministry, and leadership development. He currently serves as Head of Development at TDC Ghana Limited, and a Reverend Minister at the Global Evangelical Church.<br><br>He holds a B.Sc. in Geodetic Engineering and an MPhil in Geographic Information Systems from KNUST. He recently earned a Master of Arts in Global Leadership and a Certificate in Christian Studies from Gordon-Conwell Theological Seminary (USA). His professional development includes multiple theological and leadership certifications from respected institutions, including the Haggai Institute, Global Theological Seminary, and Word of Faith Bible Institute.<br><br>Rhoden has progressed through various roles at TDC Ghana Ltd., from National Service Person to Supervising Geodetic Engineer, contributing significantly to urban development projects. In parallel, he has served in key church leadership roles.<br><br>His career reflects a unique integration of technical expertise, theological depth, and transformational leadership, earning him recognition in both professional and faith-based communities.",
                'image_path' => "management/9.jpg",
                'qualifications' => [
                    "Licensed Surveyor",
                    "Ordained Reverend Minister",
                    "B.Sc. in Geodetic Engineering - Kwame Nkrumah University of Science and Technology (KNUST)",
                    "MPhil in Geographic Information Systems - KNUST",
                    "Master of Arts in Global Leadership - Gordon-Conwell Theological Seminary (USA)",
                    "Certificate in Christian Studies - Gordon-Conwell Theological Seminary (USA)",
                    "Leadership and theological certifications - Haggai Institute",
                    "Leadership and theological certifications - Global Theological Seminary",
                    "Leadership and theological certifications - Word of Faith Bible Institute",
                ],
                'sort_order' => 9,
            ],
        ];

        foreach ($members as $member) {
            ManagementMember::create($member);
        }
    }
}
