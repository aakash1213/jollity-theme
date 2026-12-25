<?php
/**
 * Starter courses, categories and FAQ groups.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Course categories.
 */
function jec_demo_course_categories() {
	return array(
		'computer-basics'     => array(
			'name'        => 'Computer Basics & Office',
			'icon'        => 'monitor',
			'faq'         => 'basics',
			'description' => 'Beginner computer courses in Veraval — CCC, office automation and data entry — for students, job seekers, homemakers and government job aspirants.',
		),
		'accounting'          => array(
			'name'        => 'Accounting & Tally',
			'icon'        => 'calculator',
			'faq'         => 'accounting',
			'description' => 'Practical Tally with GST, digital finance and computerised accounting courses in Veraval for commerce students, accountants and business owners.',
		),
		'programming'         => array(
			'name'        => 'Programming & Web',
			'icon'        => 'code',
			'faq'         => 'programming',
			'description' => 'Learn C, C++, Python, Java, PHP and WordPress with project-based practice at our Veraval lab — ideal for school, college and engineering students.',
		),
		'diploma'             => array(
			'name'        => 'Diploma Programmes',
			'icon'        => 'graduation',
			'faq'         => 'diploma',
			'description' => 'Six-month to one-year C-DAC diploma programmes in computer applications and office automation with financial accounting.',
		),
		'design-multimedia'   => array(
			'name'        => 'Design & Multimedia',
			'icon'        => 'palette',
			'faq'         => '',
			'description' => 'Graphic design, video editing and animation courses for creative careers in print, social media and digital content.',
		),
		'hardware-networking' => array(
			'name'        => 'Hardware & Networking',
			'icon'        => 'cpu',
			'faq'         => '',
			'description' => 'Hands-on computer hardware, troubleshooting and networking training for technician and IT support careers.',
		),
		'emerging-tech'       => array(
			'name'        => 'AI, Cyber Security & Marketing',
			'icon'        => 'sparkles',
			'faq'         => '',
			'description' => 'Future-ready courses in artificial intelligence tools, cyber security and digital marketing.',
		),
	);
}

/**
 * Category-level and page-level FAQ groups.
 */
function jec_demo_faq_groups() {
	return array(
		'general'     => array(
			'name' => 'General (home page)',
			'faqs' => array(
				'Which is the best computer institute in Veraval?' => 'Jollity Education Center has been teaching computer courses on 60 Feet Road, Veraval since 2013. It is an authorised C-DAC (GIST PACE) training centre, rated {rating}/5 from {reviews}+ Google reviews, with small batches, a practical computer lab and C-DAC certificates on completion.',
				'Is Jollity Education Center authorised by C-DAC?' => 'Yes. Jollity Education Center is an Authorised Training Centre (ATC) of C-DAC’s GIST PACE programme. Students who complete a C-DAC course and pass the exam receive a C-DAC certificate.',
				'Which computer courses can I join?' => 'We offer {courses} courses: CCC, office automation, data entry, Tally with GST, digital finance, C & C++, Python, Java, PHP & WordPress, diploma programmes in computer applications, multimedia, hardware & networking, artificial intelligence, cyber security and digital marketing.',
				'What are your timings and is there a Sunday batch?' => 'The centre is open Monday to Saturday from 9:00 AM to 9:00 PM, with multiple batches through the day so school students, college students and working people can all find a slot. The centre is closed on Sunday.',
				'Do you offer a free demo class?' => 'Yes. Visit the centre or send an enquiry and we will arrange a free counselling session and a demo class so you can see the lab and teaching style before you enrol.',
				'Where is Jollity Education Center located?' => 'We are at "Shivoham", 2nd Floor, 60 Feet Road, near Ankur Apartment, Veraval, Gujarat 362265 — easy to reach from Prabhas Patan, Somnath, Sutrapada and nearby areas of Gir Somnath district.',
			),
		),
		'about'       => array(
			'name' => 'About page',
			'faqs' => array(
				'Since when has Jollity Education Center been teaching?' => 'Jollity Education Center was started in 2013 and has been training students in Veraval for {years}+ years.',
				'What is C-DAC GIST PACE?' => 'C-DAC (Centre for Development of Advanced Computing) is the premier R&D organisation of the Ministry of Electronics and Information Technology (MeitY), Government of India. Its PACE (Programme for Advancing Computer Education) was started in 1996 to provide computer education through authorised training centres, with teaching designed around the language of each state.',
				'What makes your teaching different?' => 'Small batches, patient faculty who explain every concept simply, regular theory classes plus lab practice, and project work in most courses. Students regularly mention the friendly environment in their Google reviews.',
				'Do you hold certificate distribution ceremonies?' => 'Yes. We celebrate our students’ achievements with certificate distribution ceremonies — the most recent one was held on 4 October 2026, along with the launch of our new Tally with GST and AI courses.',
			),
		),
		'courses'     => array(
			'name' => 'Courses page',
			'faqs' => array(
				'Which computer course is best after 10th or 12th?' => 'For most students we recommend starting with CCC or Office Automation, then adding Tally with GST (commerce) or Python/C programming (science). Book a free counselling session and we will suggest a path based on your goal.',
				'How long are the courses?' => 'Certificate courses run for 1.5 to 4 months, diplomas for 6 to 8 months and advanced/post-graduate diplomas for 12 months. Each course page lists its exact duration.',
				'Will I get a certificate?' => 'Yes. C-DAC courses end with an examination, and successful students receive a C-DAC certificate. As per C-DAC, these certificates are registered with the Employment Exchange and accepted in government recruitment.',
				'Can I join two courses together?' => 'Yes. Many students combine courses — for example CCC with Tally, or Python with Java. We will plan your batch timings so both fit your schedule.',
			),
		),
		'basics'      => array(
			'name' => 'Category: Computer Basics',
			'faqs' => array(
				'I have never used a computer. Can I join?' => 'Absolutely. Our basic courses start from switching on the computer, using the mouse and keyboard, and move step by step to MS Office, internet and digital payments.',
				'Is CCC required for government jobs in Gujarat?' => 'Many Gujarat government recruitments require basic computer knowledge such as CCC. Our Certificate in Computer Concepts course prepares you for this requirement — always check the latest recruitment notification for the exact rule.',
			),
		),
		'accounting'  => array(
			'name' => 'Category: Accounting',
			'faqs' => array(
				'Do I need a commerce background for Tally?' => 'No. A commerce background helps, but we teach accounting basics first, so traders, homemakers and students from any stream can learn Tally with GST.',
				'Will I learn GST return filing practically?' => 'Yes. Our Tally with GST course includes practical training on GST registration, the GST portal, input tax credit and filing GSTR-1 and GSTR-3B.',
			),
		),
		'programming' => array(
			'name' => 'Category: Programming',
			'faqs' => array(
				'Which programming language should I learn first?' => 'C is the best foundation for logic building, while Python is the easiest to start with and is used in AI and data science. Our counsellors will help you decide based on your studies and career goal.',
				'Do programming courses include projects?' => 'Yes. Most programming courses include a project component so you can apply what you learn and build confidence for interviews.',
			),
		),
		'diploma'     => array(
			'name' => 'Category: Diploma',
			'faqs' => array(
				'What is the difference between a certificate and a diploma?' => 'Certificate courses (1.5–4 months) focus on one skill. Diplomas (6–12 months) combine several subjects — for example office automation, accounting, programming and databases — and prepare you for a wider range of jobs.',
				'Can I do a diploma along with my college?' => 'Yes. With flexible batches between 9 AM and 9 PM, many college students complete a diploma alongside their degree.',
			),
		),
		'admissions'  => array(
			'name' => 'Admissions page',
			'faqs' => array(
				'How do I take admission?' => 'Visit the centre or fill in the enquiry form. After a free counselling session you choose your course and batch, submit your documents and fees, and start classes in the next batch.',
				'What documents are needed for admission?' => 'Usually a copy of an identity proof (such as Aadhaar), passport-size photographs and your latest mark sheet. Our team will confirm the exact list for your course.',
				'When do new batches start?' => 'New batches start every month for most courses. Call {phone} or send a WhatsApp message to know the next start date.',
				'Can I pay the fees in instalments?' => 'Please speak to our counsellor about fee options for your course — we will explain the fee structure clearly before admission.',
				'Is there an age limit?' => 'There is no upper age limit for most courses. School students, college students, job seekers, working professionals and homemakers all learn with us.',
			),
		),
		'corporate'   => array(
			'name' => 'Corporate training page',
			'faqs' => array(
				'Do you train staff of businesses and institutions?' => 'Yes. We design client-specific modules — for example MS Office, Tally with GST, AI tools or cyber safety — to upgrade the skills of employees in the areas you need.',
				'Can training be scheduled around office hours?' => 'Yes. Batches can be planned between 9 AM and 9 PM, Monday to Saturday, to suit your team.',
				'Do employees receive certificates?' => 'Where the training follows a C-DAC course, employees who pass the exam receive a C-DAC certificate. Custom short programmes receive a certificate of participation from the centre.',
			),
		),
		'contact'     => array(
			'name' => 'Contact page',
			'faqs' => array(
				'What is the phone number of Jollity Education Center?' => 'Call or WhatsApp us on {phone}. Our team responds between 9 AM and 9 PM, Monday to Saturday.',
				'How do I reach the centre?' => 'We are on the 2nd floor of "Shivoham", 60 Feet Road, near Ankur Apartment, Veraval 362265. Tap "Get directions" on this page to open Google Maps.',
				'Can I visit without an appointment?' => 'Yes, walk in any time during working hours for counselling. Calling ahead helps us make sure a counsellor is free for you.',
			),
		),
	);
}

/**
 * Courses.
 *
 * @param string $cdac  Certificate label.
 * @param string $mode  Mode.
 * @param string $sched Schedule.
 */
function jec_demo_courses( $cdac, $mode, $sched ) {
	$p = 'jec_demo_p';
	$h = 'jec_demo_h';
	return array(
		'ccc-course-veraval'               => array(
			'title'   => 'CCC – Certificate in Computer Concepts',
			'cat'     => 'computer-basics',
			'excerpt' => 'Learn computer basics, MS Office, internet and digital payments in 2 months and get ready for the CCC requirement in Gujarat government jobs.',
			'content' => $p( 'The <strong>Certificate in Computer Concepts (CCC)</strong> is the most popular first computer course at our Veraval centre. In just two months you learn how to use a computer confidently — from the operating system and typing to Word, Excel, PowerPoint, email, internet banking and digital payments.' )
				. $p( 'The course is designed for students, job seekers and government job aspirants who need proof of basic computer knowledge. Classes combine short theory sessions with daily lab practice, so every student gets hands-on time on a computer.' )
				. $h( 'Who should join?' )
				. $p( 'Students after 10th or 12th, graduates preparing for government recruitment, homemakers, shop owners and anyone who wants to become comfortable with computers and smartphones for daily work.' ),
			'meta'    => array(
				'duration'    => '2 Months',
				'level'       => 'Beginner',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Open to all; basic reading skills',
				'certificate' => $cdac,
				'code'        => 'CCC',
				'icon'        => 'monitor',
				'badge'       => 'Govt. job ready',
				'featured'    => 1,
				'syllabus'    => "Introduction to computers and their parts\nGUI operating system (Windows) and file management\nWord processing with MS Word\nSpreadsheets with MS Excel\nPresentations with MS PowerPoint\nInternet, email and online safety\nDigital financial services: UPI, net banking and wallets\nPractice tests and exam preparation",
				'highlights'  => "Prepares you for the CCC requirement in government jobs\nDaily practical lab time on your own computer\nSimple, step-by-step teaching for complete beginners\nCertificate from C-DAC on passing the exam",
				'careers'     => "Government job applications\nComputer operator\nOffice assistant\nReception & front desk\nShop billing and records",
				'seo_title'   => 'CCC Course in Veraval | Certificate in Computer Concepts',
				'seo_desc'    => 'Join the CCC (Certificate in Computer Concepts) course in Veraval. 2 months, MS Office, internet & digital payments with C-DAC certificate. Govt. job ready.',
			),
			'faqs'    => array(
				'What is the duration of the CCC course?' => 'The Certificate in Computer Concepts runs for 2 months with daily classes and lab practice.',
				'Is the CCC course useful for government jobs?' => 'Yes. Many Gujarat government recruitments ask for basic computer knowledge such as CCC. This course prepares you for that requirement; always check the latest notification for the exact rule.',
				'Do I need any prior computer knowledge?' => 'No. The course starts from the absolute basics and is ideal for beginners.',
			),
		),
		'office-automation-course'         => array(
			'title'   => 'Certificate in Office Automation (MS Office)',
			'cat'     => 'computer-basics',
			'excerpt' => 'A 3-month practical MS Office course covering Word, Excel, PowerPoint, email and internet — the core skills every office job asks for.',
			'content' => $p( 'Every office, shop and school in Veraval runs on documents, spreadsheets and email. The <strong>Certificate in Office Automation</strong> gives you strong, practical command of MS Word, MS Excel and PowerPoint in three months.' )
				. $p( 'You will create letters, applications, invoices, attendance sheets, salary statements, charts and presentations — real tasks you will do at work. By the end you can work faster and with fewer mistakes.' )
				. $h( 'Who should join?' )
				. $p( 'Students, job seekers, teachers, clerks and business owners who want to become productive on a computer.' ),
			'meta'    => array(
				'duration'    => '3 Months',
				'level'       => 'Beginner',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Open to all',
				'certificate' => $cdac,
				'icon'        => 'file-text',
				'featured'    => 1,
				'syllabus'    => "Computer fundamentals and Windows\nMS Word: letters, formatting, tables and mail merge\nMS Excel: formulas, functions, charts and data handling\nMS PowerPoint: professional presentations\nInternet, email and cloud storage\nTyping speed and accuracy practice",
				'highlights'  => "Work on real office documents from day one\nExcel formulas used in accounts and HR\nTyping practice to improve speed\nC-DAC certificate on completion",
				'careers'     => "Office assistant\nData and documentation executive\nSchool or hospital clerk\nBack-office executive",
				'seo_title'   => 'MS Office Course in Veraval | Office Automation Certificate',
				'seo_desc'    => '3-month Office Automation course in Veraval: MS Word, Excel, PowerPoint, email & typing with practical lab work and a C-DAC certificate.',
			),
			'faqs'    => array(
				'Will I learn advanced Excel?' => 'You will learn the Excel formulas and functions used in everyday office work, including charts and data handling. For finance-focused Excel, see our Certificate in Digital Finance.',
				'How long is the office automation course?' => 'The course is 3 months long.',
			),
		),
		'data-entry-course'                => array(
			'title'   => 'Certificate in Data Entry',
			'cat'     => 'computer-basics',
			'excerpt' => 'Build fast, accurate typing and MS Office skills in 2 months for data entry, billing and computer operator jobs.',
			'content' => $p( 'Data entry and computer operator roles are among the quickest jobs to get after a short course. Our <strong>Certificate in Data Entry</strong> focuses on typing speed, accuracy and the MS Office tools used to enter and manage records.' )
				. $p( 'Regular speed tests track your progress so you finish the course with job-ready typing skills.' ),
			'meta'    => array(
				'duration'    => '2 Months',
				'level'       => 'Beginner',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Open to all',
				'certificate' => $cdac,
				'icon'        => 'keyboard',
				'syllabus'    => "Computer and keyboard basics\nTouch typing and speed building\nMS Word for data entry\nMS Excel for records and lists\nForms, accuracy checks and verification",
				'highlights'  => "Weekly typing speed tests\nFocus on accuracy and verification\nShort course for quick employment",
				'careers'     => "Data entry operator\nComputer operator\nBilling executive",
				'seo_title'   => 'Data Entry Course in Veraval | Typing & Computer Operator',
				'seo_desc'    => '2-month data entry course in Veraval with typing speed training, MS Word & Excel. Get ready for computer operator and billing jobs.',
			),
			'faqs'    => array(
				'What typing speed will I reach?' => 'Speed depends on daily practice. Regular lab practice and weekly speed tests help every student improve steadily through the course.',
			),
		),
		'tally-gst-course-veraval'         => array(
			'title'   => 'Tally Accounting with GST (Practical)',
			'cat'     => 'accounting',
			'excerpt' => 'Practical Tally course in Veraval with GST registration, ITC, and GSTR-1 & GSTR-3B return filing — for students, accountants and traders.',
			'content' => $p( 'Our newly launched <strong>Tally Accounting with GST</strong> course is a fully practical programme for commerce students, accountants, job seekers and business owners in Veraval and Gir Somnath.' )
				. $p( 'You learn accounting fundamentals, maintaining company data in Tally, vouchers, invoicing and reports — and then the complete GST workflow: registration and documents, using the GST portal, recording bills correctly, input tax credit (ITC) and filing GSTR-1 and GSTR-3B online.' )
				. $h( 'Who should join?' )
				. $p( 'B.Com/M.Com and 12th commerce students, accounts staff, traders and shop owners who want to manage their own books and GST compliance.' ),
			'meta'    => array(
				'duration'    => '2 Months',
				'level'       => 'Beginner to intermediate',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => '10th/12th pass; commerce background helpful',
				'certificate' => $cdac,
				'icon'        => 'calculator',
				'badge'       => 'New · GST practical',
				'featured'    => 1,
				'syllabus'    => "Principles of accounting\nCompany creation and data maintenance in Tally\nLedgers, groups and voucher entry\nInvoicing, inventory and reports\nGST registration process and documents\nUsing the GST portal and recording bills correctly\nInput Tax Credit (ITC) concepts\nFiling GSTR-1 and GSTR-3B online",
				'highlights'  => "Complete practical GST return filing\nReal business case studies and invoices\nUseful for jobs and for running your own business\nC-DAC certificate on completion",
				'careers'     => "Accountant\nAccounts assistant\nGST practitioner’s assistant\nBilling & inventory executive\nManage your own business accounts",
				'seo_title'   => 'Tally with GST Course in Veraval | GSTR-1, GSTR-3B Practical',
				'seo_desc'    => 'Learn Tally with GST in Veraval: GST registration, ITC, GSTR-1 & GSTR-3B filing, invoicing and reports. Practical course with C-DAC certificate.',
			),
			'faqs'    => array(
				'Will I learn to file GST returns?' => 'Yes. The course includes practical training on filing GSTR-1 and GSTR-3B, GST registration and input tax credit.',
				'Is this Tally course useful for shop owners?' => 'Yes. Traders and shop owners learn to maintain their own accounts, invoices and GST compliance with confidence.',
				'How long is the Tally with GST course?' => 'The course runs for about 2 months with practical sessions in our lab.',
			),
		),
		'digital-finance-course'           => array(
			'title'   => 'Certificate in Digital Finance',
			'cat'     => 'accounting',
			'excerpt' => 'A 3-month course in advanced Excel, banking and payment gateways and online compliance for modern finance and back-office work.',
			'content' => $p( 'Finance work today happens online. The <strong>Certificate in Digital Finance</strong> teaches advanced Excel for finance, digital banking, payment gateways and the online compliance tasks that businesses do every month.' )
				. $p( 'It pairs perfectly with our Tally with GST course for students who want a career in accounts and finance.' ),
			'meta'    => array(
				'duration'    => '3 Months',
				'level'       => 'Intermediate',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'icon'        => 'wallet',
				'syllabus'    => "Advanced Excel for finance\nDigital banking and payment gateways\nUPI, net banking and online transactions\nOnline compliance basics\nFinancial reports and documentation",
				'highlights'  => "Finance-focused Excel skills\nUnderstanding of digital payment systems\nGreat add-on to Tally with GST",
				'careers'     => "Accounts executive\nBanking & finance back-office\nBilling and collections",
				'seo_title'   => 'Digital Finance Course in Veraval | Advanced Excel & Banking',
				'seo_desc'    => 'Certificate in Digital Finance in Veraval: advanced Excel, digital banking, payment gateways and online compliance. 3 months with C-DAC certificate.',
			),
			'faqs'    => array(),
		),
		'c-cpp-programming-course'         => array(
			'title'   => 'C & C++ Programming',
			'cat'     => 'programming',
			'excerpt' => 'Master programming logic with C (3 months) and object-oriented programming with C++ (3 months) through hands-on lab exercises.',
			'content' => $p( 'C and C++ are the foundation of computer science. Our <strong>C & C++ Programming</strong> courses build strong logic and problem-solving skills — perfect for school students, diploma and engineering students, and anyone preparing for a software career.' )
				. $p( 'Start with C (variables, loops, functions, arrays, pointers and files) and continue to C++ for object-oriented programming. Every topic is practised with programs in the lab.' ),
			'meta'    => array(
				'duration'    => '3 Months each (C, C++)',
				'level'       => 'Beginner to intermediate',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'code'        => 'C / C++',
				'icon'        => 'code',
				'syllabus'    => "Programming logic, flowcharts and algorithms\nData types, operators and control statements\nFunctions, arrays and strings\nPointers, structures and file handling\nObject-oriented programming in C++\nClasses, inheritance and polymorphism\nMini project",
				'highlights'  => "Strong foundation for any programming language\nHelpful for board and university practical exams\nProject work to build confidence",
				'careers'     => "Further study in software development\nJunior programmer\nTechnical interview preparation",
				'seo_title'   => 'C & C++ Programming Classes in Veraval',
				'seo_desc'    => 'Learn C and C++ programming in Veraval with practical lab exercises and a mini project. 3 months each, C-DAC certificate. Ideal for students.',
			),
			'faqs'    => array(
				'Should I learn C before C++?' => 'Yes, learning C first builds strong logic and makes C++ much easier.',
				'Is this course useful for engineering students?' => 'Yes. It strengthens the programming fundamentals used in diploma and engineering syllabi and in technical interviews.',
			),
		),
		'python-course-veraval'            => array(
			'title'   => 'Python Programming',
			'cat'     => 'programming',
			'excerpt' => 'Learn Python, the most in-demand language for AI, data and automation, in a 3-month practical course in Veraval.',
			'content' => $p( 'Python is simple to learn and powers AI, data science, automation and web development. Our 3-month <strong>Python Programming</strong> course takes you from your first program to writing useful scripts and small projects.' )
				. $p( 'It is the ideal next step after computer basics and a great companion to our Artificial Intelligence course.' ),
			'meta'    => array(
				'duration'    => '3 Months',
				'level'       => 'Beginner',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'code'        => 'Python',
				'icon'        => 'code',
				'badge'       => 'Popular',
				'featured'    => 1,
				'syllabus'    => "Python setup and basic syntax\nVariables, data types and operators\nConditions and loops\nFunctions and modules\nLists, tuples, dictionaries and sets\nFile handling and exceptions\nIntroduction to object-oriented Python\nMini project",
				'highlights'  => "Beginner-friendly first programming language\nFoundation for AI and data science\nProject-based learning",
				'careers'     => "Python developer (entry level)\nAutomation and scripting\nPath to AI & data science",
				'seo_title'   => 'Python Course in Veraval | Python Programming Classes',
				'seo_desc'    => 'Join Python programming classes in Veraval. 3-month practical course: basics to OOP and a mini project, with C-DAC certificate. Beginner friendly.',
			),
			'faqs'    => array(
				'Can a beginner learn Python?' => 'Yes. Python is one of the easiest languages for beginners and our course starts from the basics.',
				'How long is the Python course?' => 'The Python Programming course is 3 months long.',
			),
		),
		'java-course'                      => array(
			'title'   => 'Core & Advanced Java',
			'cat'     => 'programming',
			'excerpt' => 'Basic Java (2 months) and Advanced Java (4 months): OOP, exception handling, collections, database connectivity and networking.',
			'content' => $p( 'Java remains one of the most widely used languages for enterprise and Android development. Start with <strong>Basic Java</strong> to learn object-oriented programming, then move to <strong>Advanced Java</strong> for database connectivity, networking and building applications.' ),
			'meta'    => array(
				'duration'    => '2 Months (Basic) / 4 Months (Advanced)',
				'level'       => 'Intermediate',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic programming knowledge recommended',
				'certificate' => $cdac,
				'code'        => 'CBJAVA / CAJAVA',
				'icon'        => 'laptop',
				'syllabus'    => "Java basics and OOP concepts\nClasses, objects, inheritance and interfaces\nException handling\nCollections framework\nJDBC database connectivity\nNetworking and multithreading\nApplication project",
				'highlights'  => "Industry-standard language\nPath to Android and enterprise development\nProject-based practice",
				'careers'     => "Java developer (entry level)\nAndroid development path\nSoftware testing",
				'seo_title'   => 'Java Course in Veraval | Core & Advanced Java Classes',
				'seo_desc'    => 'Core Java (2 months) and Advanced Java (4 months) classes in Veraval: OOP, collections, JDBC and networking. C-DAC certificate on completion.',
			),
			'faqs'    => array(),
		),
		'php-wordpress-course'             => array(
			'title'   => 'PHP & WordPress Web Development',
			'cat'     => 'programming',
			'excerpt' => 'Build real websites in 4 months: HTML, CSS, PHP, MySQL and WordPress — skills for freelancing and web jobs.',
			'content' => $p( 'Learn to build and manage websites for local businesses. The <strong>PHP & WordPress</strong> course covers HTML, CSS, PHP and MySQL, then shows you how to create professional websites with WordPress.' )
				. $p( 'You will finish with a portfolio website — useful for jobs, freelancing or promoting your own business online.' ),
			'meta'    => array(
				'duration'    => '4 Months',
				'level'       => 'Intermediate',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'code'        => 'CPHPWORDPRESS',
				'icon'        => 'globe',
				'syllabus'    => "HTML5 and CSS3 fundamentals\nResponsive web design basics\nPHP programming\nMySQL databases\nWordPress installation, themes and plugins\nBuilding and publishing a website",
				'highlights'  => "Build your own portfolio website\nSkills for freelancing\nCovers both coding and WordPress",
				'careers'     => "Web developer (entry level)\nWordPress developer\nFreelance website designer",
				'seo_title'   => 'PHP & WordPress Course in Veraval | Web Development',
				'seo_desc'    => 'Learn web development in Veraval: HTML, CSS, PHP, MySQL and WordPress in 4 months. Build a portfolio site. C-DAC certificate.',
			),
			'faqs'    => array(),
		),
		'moa-financial-accounting-diploma' => array(
			'title'   => 'Diploma in Multilingual Office Automation & Financial Accounting',
			'cat'     => 'diploma',
			'excerpt' => 'A 6-month C-DAC diploma combining MS Office, databases and Tally accounting — a complete package for office and accounts jobs.',
			'content' => $p( 'This six-month C-DAC diploma combines office automation with financial accounting in Tally, making you ready for both office administration and accounts roles.' )
				. $p( 'It is a popular choice for 12th pass and graduate students who want one qualification that covers everything an office expects.' ),
			'meta'    => array(
				'duration'    => '6 Months',
				'level'       => 'Diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => '10th/12th pass',
				'certificate' => 'C-DAC diploma (GIST PACE)',
				'icon'        => 'graduation',
				'featured'    => 1,
				'syllabus'    => "Computer fundamentals and Windows\nMS Word, Excel and PowerPoint\nInternet and email\nDatabase basics\nFinancial accounting in Tally\nGST basics\nPractical assignments",
				'highlights'  => "Two skill sets in one diploma\nStrong choice for office and accounts jobs\nC-DAC diploma certificate",
				'careers'     => "Office administrator\nAccounts assistant\nComputer operator",
				'seo_title'   => 'Office Automation & Accounting Diploma in Veraval',
				'seo_desc'    => '6-month C-DAC diploma in Veraval covering MS Office, databases and Tally accounting. Ideal for office and accounts careers.',
			),
			'faqs'    => array(),
		),
		'diploma-computer-applications'    => array(
			'title'   => 'Diploma in Multilingual Computer Applications',
			'cat'     => 'diploma',
			'excerpt' => 'A 6-month C-DAC diploma covering computer applications, MySQL databases and VB.NET programming.',
			'content' => $p( 'The <strong>Diploma in Multilingual Computer Applications</strong> is a six-month programme that builds practical skills in computer applications, MySQL databases and application programming with VB.NET.' ),
			'meta'    => array(
				'duration'    => '6 Months',
				'level'       => 'Diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => '12th pass recommended',
				'certificate' => 'C-DAC diploma (GIST PACE)',
				'icon'        => 'database',
				'syllabus'    => "Computer applications and operating systems\nMS Office\nMySQL database\nVB.NET programming\nProject work",
				'highlights'  => "Database and programming skills together\nProject-based learning\nC-DAC diploma certificate",
				'careers'     => "Computer operator\nJunior programmer\nIT support",
				'seo_title'   => 'Diploma in Computer Applications in Veraval | C-DAC',
				'seo_desc'    => '6-month C-DAC Diploma in Multilingual Computer Applications in Veraval: MS Office, MySQL and VB.NET with project work.',
			),
			'faqs'    => array(),
		),
		'pg-diploma-computer-applications' => array(
			'title'   => 'PG Diploma in Multilingual Computer Applications',
			'cat'     => 'diploma',
			'excerpt' => 'A 12-month post-graduate diploma covering programming, data structures, Oracle, system analysis and more for graduates.',
			'content' => $p( 'The one-year <strong>Post Graduate Diploma in Multilingual Computer Applications</strong> is designed for graduates who want an in-depth qualification in computing — from programming and data structures to Oracle databases and system analysis.' ),
			'meta'    => array(
				'duration'    => '12 Months',
				'level'       => 'Post graduate diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Graduate',
				'certificate' => 'C-DAC PG diploma (GIST PACE)',
				'icon'        => 'award',
				'syllabus'    => "Computer organisation and operating systems\nProgramming and data structures\nOracle database\nSystem analysis and design\nMultilingual technology\nProject work",
				'highlights'  => "One-year in-depth programme\nFor graduates from any stream\nC-DAC PG diploma",
				'careers'     => "Programmer\nDatabase assistant\nIT executive\nComputer teacher",
				'seo_title'   => 'PG Diploma in Computer Applications in Veraval | C-DAC',
				'seo_desc'    => '12-month C-DAC PG Diploma in Multilingual Computer Applications in Veraval: programming, data structures, Oracle & system analysis for graduates.',
			),
			'faqs'    => array(),
		),
		'multimedia-diploma'               => array(
			'title'   => 'Diploma in Multilingual Multimedia',
			'cat'     => 'design-multimedia',
			'excerpt' => 'A 6-month creative diploma in graphic design, web design and audio/video editing for social media and print careers.',
			'content' => $p( 'Turn creativity into a career. The six-month <strong>Diploma in Multilingual Multimedia</strong> covers graphic design, web design and audio/video editing — the skills used for posters, social media posts, wedding videos and business promotions.' ),
			'meta'    => array(
				'duration'    => '6 Months',
				'level'       => 'Diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => '10th pass',
				'certificate' => 'C-DAC diploma (GIST PACE)',
				'icon'        => 'palette',
				'syllabus'    => "Design principles and colour theory\nGraphic design (CorelDraw, image editing)\nWeb design basics\nAudio editing\nVideo editing\nPortfolio project",
				'highlights'  => "Build a creative portfolio\nSkills for social media and print\nC-DAC diploma certificate",
				'careers'     => "Graphic designer\nVideo editor\nSocial media designer\nDTP operator",
				'seo_title'   => 'Multimedia & Graphic Design Course in Veraval',
				'seo_desc'    => '6-month Diploma in Multilingual Multimedia in Veraval: graphic design, web design and video editing. Build a portfolio with a C-DAC diploma.',
			),
			'faqs'    => array(),
		),
		'hardware-networking-diploma'      => array(
			'title'   => 'Diploma in Hardware & Networking',
			'cat'     => 'hardware-networking',
			'excerpt' => 'An 8-month hands-on diploma in computer assembly, troubleshooting, maintenance and networking.',
			'content' => $p( 'Computers and networks need people who can fix them. The eight-month <strong>Diploma in Hardware & Networking</strong> teaches you to assemble, maintain and troubleshoot computers and to set up and manage networks.' ),
			'meta'    => array(
				'duration'    => '8 Months',
				'level'       => 'Diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => '10th pass',
				'certificate' => 'C-DAC diploma (GIST PACE)',
				'icon'        => 'cpu',
				'syllabus'    => "Computer hardware components\nAssembly and installation\nMaintenance and troubleshooting\nOperating system installation\nNetworking concepts and cabling\nNetwork configuration and security basics",
				'highlights'  => "Practical work on real hardware\nSkills for self-employment\nC-DAC diploma certificate",
				'careers'     => "Hardware technician\nNetwork support\nIT support executive\nComputer repair business",
				'seo_title'   => 'Hardware & Networking Course in Veraval | 8-Month Diploma',
				'seo_desc'    => '8-month Diploma in Hardware & Networking in Veraval: assembly, troubleshooting, maintenance and networking. C-DAC diploma.',
			),
			'faqs'    => array(),
		),
		'artificial-intelligence-course'   => array(
			'title'   => 'Artificial Intelligence (AI) Course',
			'cat'     => 'emerging-tech',
			'excerpt' => 'Understand AI and use modern AI tools for study, research, content writing, presentations and new ideas — a practical, beginner-friendly course.',
			'content' => $p( 'Artificial intelligence is changing how we study and work. Our newly launched <strong>AI course</strong> explains the core ideas of AI and its uses in daily life, and gives you practical experience with modern AI tools.' )
				. $p( 'You will learn to use AI smartly for studies, research, content writing, presentations and developing new ideas — responsibly and effectively. C-DAC offers AI at certificate, intermediate and diploma levels.' )
				. $h( 'Who should join?' )
				. $p( 'School and college students, teachers, professionals and business owners who want to stay ahead with AI.' ),
			'meta'    => array(
				'duration'    => '',
				'level'       => 'Certificate, Intermediate & Diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'icon'        => 'brain',
				'badge'       => 'New',
				'featured'    => 1,
				'syllabus'    => "What is AI: core concepts\nAI in daily life\nHands-on with modern AI tools\nAI for study and research\nAI for content writing and presentations\nGenerating and developing ideas with AI\nUsing AI responsibly",
				'highlights'  => "Newly launched, future-ready course\nPractical work with AI tools\nUseful for every student and profession",
				'careers'     => "AI-assisted content creation\nProductivity in any job\nPath to Python & data science",
				'seo_title'   => 'AI Course in Veraval | Artificial Intelligence Tools Training',
				'seo_desc'    => 'New AI course in Veraval: learn AI concepts and modern AI tools for study, research, content writing and presentations. Beginner friendly.',
			),
			'faqs'    => array(
				'Do I need coding knowledge for the AI course?' => 'No. The course focuses on understanding AI and using modern AI tools practically. Learners who want to go deeper can continue with Python.',
				'Who can join the AI course?' => 'Students, teachers, professionals and business owners with basic computer knowledge.',
			),
		),
		'cyber-security-course'            => array(
			'title'   => 'Cyber Security',
			'cat'     => 'emerging-tech',
			'excerpt' => 'Learn to stay safe online and understand how systems are protected — available at certificate, intermediate and diploma levels.',
			'content' => $p( 'Online fraud and data theft are rising. The <strong>Cyber Security</strong> course helps you understand threats, protect devices and accounts, and learn the foundations of securing computer systems and networks.' ),
			'meta'    => array(
				'duration'    => '',
				'level'       => 'Certificate, Intermediate & Diploma',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'icon'        => 'shield',
				'badge'       => 'In demand',
				'syllabus'    => "Cyber threats and online fraud\nPasswords, authentication and device safety\nSafe internet and social media use\nNetwork security basics\nIntroduction to securing systems",
				'highlights'  => "Protect yourself and your family online\nFoundation for security careers\nC-DAC certificate",
				'careers'     => "IT security support\nPath to network security roles",
				'seo_title'   => 'Cyber Security Course in Veraval',
				'seo_desc'    => 'Cyber Security course in Veraval at certificate, intermediate and diploma levels. Learn online safety and the basics of securing systems.',
			),
			'faqs'    => array(),
		),
		'digital-marketing-course'         => array(
			'title'   => 'Digital Marketing',
			'cat'     => 'emerging-tech',
			'excerpt' => 'Promote businesses online with social media, Google Business Profile, SEO and online ads — practical skills for jobs and your own business.',
			'content' => $p( 'Local businesses in Veraval are moving online. The <strong>Digital Marketing</strong> course teaches you to promote a business on social media and Google, create content and run online campaigns.' ),
			'meta'    => array(
				'duration'    => '',
				'level'       => 'Certificate',
				'mode'        => $mode,
				'schedule'    => $sched,
				'eligibility' => 'Basic computer knowledge',
				'certificate' => $cdac,
				'icon'        => 'megaphone',
				'syllabus'    => "Digital marketing fundamentals\nSocial media marketing\nGoogle Business Profile for local businesses\nSearch engine optimisation (SEO) basics\nContent creation\nOnline advertising basics",
				'highlights'  => "Grow your own or your family’s business\nSkills for freelancing\nPractical campaigns",
				'careers'     => "Social media executive\nDigital marketing assistant\nFreelancer",
				'seo_title'   => 'Digital Marketing Course in Veraval',
				'seo_desc'    => 'Digital Marketing course in Veraval: social media, Google Business Profile, SEO and online ads. Grow a business or start freelancing.',
			),
			'faqs'    => array(),
		),
	);
}
