<?php
/**
 * Starter pages (built from editable blocks) and menus.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages.
 *
 * @param array $groups  FAQ group key => term id.
 * @param array $courses Course slug => post id.
 * @param array $cats    Category slug => term id.
 */
function jec_demo_pages( $groups, $courses, $cats ) {
	$b    = 'jec_demo_block';
	$g    = function ( $key ) use ( $groups ) {
		return isset( $groups[ $key ] ) ? (string) $groups[ $key ] : '';
	};
	$wa   = jec_whatsapp_url( jec_mod( 'whatsapp_message' ) );

	$enquiry = function ( $title, $subtitle, $anchor = 'enquiry' ) use ( $b ) {
		return $b(
			'jec/inquiry',
			array(
				'eyebrow'      => 'Free counselling',
				'title'        => $title,
				'subtitle'     => $subtitle,
				'align'        => 'left',
				'form_title'   => 'Get fees & batch timings',
				'button_label' => 'Send enquiry',
				'success'      => 'Thank you! Our counsellor will call you shortly. For a faster reply, message us on WhatsApp.',
				'consent'      => 'We only use your details to contact you about courses. No spam.',
				'points'       => "Free counselling and demo class\nNew batches every month\nFlexible timings: 9 AM – 9 PM, Mon–Sat\nC-DAC certificate on completion",
				'show_contact' => true,
				'background'   => 'soft',
				'anchor_id'    => $anchor,
			)
		);
	};

	$faq = function ( $key, $title, $subtitle = '', $bg = 'none' ) use ( $b, $g, $wa ) {
		return $b(
			'jec/faq',
			array(
				'eyebrow'    => 'FAQs',
				'title'      => $title,
				'subtitle'   => $subtitle,
				'align'      => 'left',
				'group'      => $g( $key ),
				'layout'     => 'split',
				'btn_label'  => 'Ask us on WhatsApp',
				'btn_url'    => $wa,
				'background' => $bg,
			)
		);
	};

	$cta = function ( $title, $text ) use ( $b, $wa ) {
		return $b(
			'jec/cta',
			array(
				'eyebrow'    => 'Admissions open',
				'title'      => $title,
				'text'       => $text,
				'btn1_label' => 'Book free counselling',
				'btn1_url'   => '%%page:contact-us%%#enquiry',
				'btn2_label' => 'Chat on WhatsApp',
				'btn2_url'   => $wa,
				'scene'      => true,
			)
		);
	};

	/* ---------------------------------------------------------------- Home */
	$home_content = $b(
		'jec/hero',
		array(
			'eyebrow'            => 'Authorised C-DAC Training Centre · Since 2013',
			'title'              => "Veraval’s trusted *computer institute* for job-ready skills",
			'subtitle'           => 'Learn CCC, Tally with GST, Python, Java, AI and cyber security in small batches with a practical lab, patient faculty and a C-DAC certificate that is recognised for government jobs.',
			'btn1_label'         => 'Explore courses',
			'btn1_url'           => '%%page:courses%%',
			'btn2_label'         => 'Book a free demo',
			'btn2_url'           => '#enquiry',
			'show_search'        => true,
			'search_placeholder' => 'Search a course, e.g. Tally, Python, CCC…',
			'trust_text'         => 'Rated {rating}/5 by {reviews}+ students on Google',
			'chips'              => array(
				array( 'icon' => 'award', 'label' => 'C-DAC certified', 'sub' => 'GIST PACE ATC' ),
				array( 'icon' => 'star', 'label' => '{rating} ★ Google', 'sub' => '{reviews}+ reviews' ),
				array( 'icon' => 'sparkles', 'label' => 'New: AI & GST', 'sub' => 'Batches every month' ),
			),
			'scene'              => 'hero',
		)
	)
	. $b( 'jec/marquee', array( 'source' => 'courses', 'style' => 'brand' ) )
	. $b(
		'jec/stats',
		array(
			'items'      => array(
				array( 'value' => '{years}', 'suffix' => '+', 'label' => 'Years teaching in Veraval', 'icon' => 'calendar' ),
				array( 'value' => '{courses}', 'suffix' => '+', 'label' => 'Certificate & diploma courses', 'icon' => 'book-open' ),
				array( 'value' => '{rating}', 'suffix' => '★', 'label' => 'Average Google rating', 'icon' => 'star' ),
				array( 'value' => '{reviews}', 'suffix' => '+', 'label' => 'Google reviews from students', 'icon' => 'users' ),
			),
			'scene'      => true,
			'background' => 'dark',
		)
	)
	. $b(
		'jec/categories',
		array(
			'eyebrow'     => 'Course categories',
			'title'       => 'Find the *right course* for your goal',
			'subtitle'    => 'From your first computer class to programming, accounting and AI — every course is taught hands-on in our Veraval lab.',
			'count_label' => 'courses',
			'count_label_one' => 'course',
		)
	)
	. $b(
		'jec/about',
		array(
			'eyebrow'     => 'About Jollity Education Center',
			'title'       => 'Where Veraval learns *computers with confidence*',
			'content'     => "Since 2013, Jollity Education Center has helped students, job seekers, homemakers and professionals across Gir Somnath build practical computer skills.\n\nAs an authorised training centre of C-DAC’s GIST PACE programme, we follow a government-designed syllabus, teach in small batches and give every learner daily time on a computer — so theory turns into real skill.",
			'points'      => "C-DAC (GIST PACE) authorised training centre\nSmall batches and individual attention\nRegular theory classes plus daily lab practice\nFlexible timings from 9 AM to 9 PM",
			'badge_value' => '{years}+',
			'badge_label' => 'Years of trusted teaching',
			'btn_label'   => 'Know more about us',
			'btn_url'     => '%%page:about-us%%',
		)
	)
	. $b(
		'jec/courses',
		array(
			'eyebrow'       => 'Popular courses',
			'title'         => 'Job-oriented *computer courses* in Veraval',
			'subtitle'      => 'Short certificate courses and in-depth diplomas, each ending with a C-DAC certificate.',
			'number'        => 6,
			'featured_only' => true,
			'show_filter'   => false,
			'btn_label'     => 'View all courses',
			'btn_url'       => '%%page:courses%%',
			'background'    => 'soft',
		)
	)
	. $b(
		'jec/features',
		array(
			'eyebrow'  => 'Why choose us',
			'title'    => 'Why students pick *Jollity*',
			'subtitle' => 'The value of a C-DAC certificate, combined with teaching that students describe as simple, friendly and practical.',
			'columns'  => '3',
			'style'    => 'cards',
			'items'    => array(
				array( 'icon' => 'certificate', 'title' => 'Government-recognised certificate', 'text' => 'As per C-DAC, its certificates are registered with the Employment Exchange and accepted in government recruitment.' ),
				array( 'icon' => 'users', 'title' => 'Experienced, patient faculty', 'text' => 'Every concept is explained in a simple, easy-to-understand way — a point our students repeat in their reviews.' ),
				array( 'icon' => 'monitor', 'title' => 'Practical computer lab', 'text' => 'Daily hands-on practice on a computer for every student, alongside regular theory classes.' ),
				array( 'icon' => 'clock', 'title' => 'Flexible batch timings', 'text' => 'Morning, afternoon and evening batches from 9 AM to 9 PM, Monday to Saturday.' ),
				array( 'icon' => 'briefcase', 'title' => 'Project-based learning', 'text' => 'Projects and real-world tasks in most courses help you build confidence for jobs and interviews.' ),
				array( 'icon' => 'book', 'title' => 'Structured course material', 'text' => 'A C-DAC designed syllabus with regular updates so you learn what the industry needs.' ),
			),
		)
	)
	. $b(
		'jec/process',
		array(
			'eyebrow'    => 'How to join',
			'title'      => 'Start learning in *4 simple steps*',
			'items'      => array(
				array( 'icon' => 'phone', 'title' => 'Call or visit', 'text' => 'Call, WhatsApp or walk in to our 60 Feet Road centre.' ),
				array( 'icon' => 'lightbulb', 'title' => 'Free counselling', 'text' => 'Tell us your goal and we suggest the right course and batch.' ),
				array( 'icon' => 'file-text', 'title' => 'Simple admission', 'text' => 'Submit your documents and fees to confirm your seat.' ),
				array( 'icon' => 'award', 'title' => 'Learn & get certified', 'text' => 'Attend classes, practise in the lab and earn your certificate.' ),
			),
			'background' => 'soft',
		)
	)
	. $b(
		'jec/testimonials',
		array(
			'eyebrow'    => 'Student reviews',
			'title'      => 'What our *students say*',
			'subtitle'   => 'Real reviews from our Google Business Profile.',
			'number'     => 6,
			'show_badge' => true,
			'badge_text' => '{rating}/5 from {reviews}+ Google reviews',
			'badge_link' => 'Read all reviews',
		)
	)
	. $cta( 'Your computer career starts with *one visit*', 'Meet our counsellor, see the lab and attend a free demo class. New batches start every month.' )
	. $faq( 'general', 'Questions parents & students *ask us*', 'Everything you need to know before choosing a computer institute in Veraval.' )
	. $b(
		'jec/facts',
		array(
			'eyebrow'    => 'Quick facts',
			'title'      => 'Jollity Education Center *at a glance*',
			'auto'       => true,
			'items'      => array(
				array( 'label' => 'Popular courses', 'value' => 'CCC, Tally with GST, Python, AI, Office Automation' ),
				array( 'label' => 'Certification', 'value' => 'C-DAC certificate on passing the exam' ),
			),
			'background' => 'soft',
		)
	)
	. $b(
		'jec/posts',
		array(
			'eyebrow'   => 'Career guides',
			'title'     => 'Tips from our *blog*',
			'number'    => 3,
			'btn_label' => 'Read more articles',
			'btn_url'   => '%%page:blog%%',
		)
	)
	. $enquiry( 'Ask about a course — *we’ll call you back*', 'Share your name and number. Our counsellor will help you choose the right course, explain the fees and book your free demo class.' );

	/* --------------------------------------------------------------- About */
	$about = $b(
		'jec/about',
		array(
			'eyebrow'     => 'Our story',
			'title'       => 'Teaching Veraval computers *since 2013*',
			'content'     => "Jollity Education Center began in 2013 with a simple goal: make good-quality computer education available in Veraval, so students do not have to travel to bigger cities to learn job-ready skills.\n\nToday we are an authorised training centre of C-DAC’s GIST PACE programme, teaching certificate and diploma courses in computer basics, accounting, programming, multimedia, hardware & networking, artificial intelligence and cyber security.\n\nOur students range from school children and college students to job seekers, working professionals and homemakers — and every one of them gets practical time on a computer in every class.",
			'points'      => "Friendly, disciplined learning environment\nTheory classes plus daily lab practice\nCertificate distribution ceremonies to celebrate success\nRegularly updated courses such as Tally with GST and AI",
			'badge_value' => '{years}+',
			'badge_label' => 'Years in Veraval',
			'btn_label'   => 'Explore our courses',
			'btn_url'     => '%%page:courses%%',
		)
	)
	. $b(
		'jec/stats',
		array(
			'items'      => array(
				array( 'value' => '{years}', 'suffix' => '+', 'label' => 'Years of teaching', 'icon' => 'calendar' ),
				array( 'value' => '{courses}', 'suffix' => '+', 'label' => 'Courses offered', 'icon' => 'book-open' ),
				array( 'value' => '{rating}', 'suffix' => '★', 'label' => 'Google rating', 'icon' => 'star' ),
				array( 'value' => '{reviews}', 'suffix' => '+', 'label' => 'Student reviews', 'icon' => 'users' ),
			),
			'scene'      => true,
			'background' => 'dark',
		)
	)
	. $b(
		'jec/rich',
		array(
			'eyebrow'   => 'Our affiliation',
			'title'     => 'An authorised *C-DAC GIST PACE* training centre',
			'align'     => 'left',
			'content'   => "C-DAC (Centre for Development of Advanced Computing) is the premier R&D organisation of the Ministry of Electronics and Information Technology (MeitY), Government of India. Its PACE programme — Programme for Advancing Computer Education — was started in January 1996 to take quality computer education to every part of the country through authorised training centres.\n\nAs a PACE centre, Jollity Education Center follows the C-DAC syllabus and examination system. Successful students receive C-DAC certificates which, as per C-DAC, are registered with the Employment Exchange and accepted for government job recruitment.",
			'points'    => "C-DAC designed syllabus with regular updates\nCertified faculty and structured course material\nClient-specific modules for organisations\nCertificates valued by employers and in government recruitment",
			'btn_label' => 'Learn about C-DAC PACE',
			'btn_url'   => 'https://www.cdac.in/index.aspx?id=edu_pace',
		)
	)
	. $b(
		'jec/features',
		array(
			'eyebrow'    => 'Our values',
			'title'      => 'How we *teach*',
			'columns'    => '4',
			'style'      => 'glass',
			'items'      => array(
				array( 'icon' => 'heart', 'title' => 'Care', 'text' => 'Small batches so every student gets attention and encouragement.' ),
				array( 'icon' => 'target', 'title' => 'Practice', 'text' => 'Learning by doing — every class includes hands-on computer time.' ),
				array( 'icon' => 'flag', 'title' => 'Discipline', 'text' => 'Regular attendance, conduct and progress tracking for real results.' ),
				array( 'icon' => 'rocket', 'title' => 'Future-ready', 'text' => 'New courses such as AI and GST added as the job market changes.' ),
			),
			'background' => 'dark',
		)
	)
	. $b(
		'jec/testimonials',
		array(
			'eyebrow'    => 'Reviews',
			'title'      => 'Trusted by *students & parents*',
			'number'     => 6,
			'show_badge' => true,
			'badge_text' => '{rating}/5 from {reviews}+ Google reviews',
			'badge_link' => 'Read all reviews',
		)
	)
	. $faq( 'about', 'About Jollity — *common questions*', '', 'soft' )
	. $b( 'jec/facts', array( 'eyebrow' => 'Quick facts', 'title' => 'Centre *details*', 'auto' => true ) )
	. $cta( 'Visit our *Veraval centre*', 'See the lab, meet the faculty and get free guidance on the right course for you.' );

	/* ------------------------------------------------------------- Courses */
	$courses_page = $b(
		'jec/categories',
		array(
			'eyebrow'     => 'Browse by category',
			'title'       => 'Course *categories*',
			'count_label' => 'courses',
			'count_label_one' => 'course',
		)
	)
	. $b(
		'jec/courses',
		array(
			'eyebrow'     => 'All courses',
			'title'       => 'C-DAC certified *computer courses* in Veraval',
			'subtitle'    => 'Filter by category to compare duration, level and certificate. Open any course to see the full syllabus, career options and FAQs.',
			'number'      => 0,
			'show_filter' => true,
			'all_label'   => 'All courses',
			'background'  => 'soft',
		)
	)
	. $b(
		'jec/rich',
		array(
			'eyebrow' => 'Course guidance',
			'title'   => 'Not sure *which course* to choose?',
			'align'   => 'left',
			'content' => "Start with your goal. If you need computer knowledge for a government job, CCC or Office Automation is the right first step. Commerce students and shop owners benefit most from Tally with GST and Digital Finance. Science and engineering students should build logic with C, then add Python or Java.\n\nIf you want one qualification that covers many skills, choose a 6-month diploma — or the 12-month PG Diploma if you are a graduate.",
			'points'  => "Government job aspirants: CCC → Office Automation\nCommerce & business: Tally with GST → Digital Finance\nProgramming: C & C++ → Python → Java / PHP\nCreative careers: Diploma in Multimedia\nFuture skills: Artificial Intelligence, Cyber Security",
			'btn_label' => 'Get free counselling',
			'btn_url'   => '#enquiry',
		)
	)
	. $faq( 'courses', 'Course *FAQs*', '', 'soft' )
	. $enquiry( 'Get the *fees & next batch* date', 'Tell us which course interests you and we will share fees, timings and the next start date.' );

	/* ---------------------------------------------------------- Admissions */
	$admissions = $b(
		'jec/process',
		array(
			'eyebrow'  => 'Admission process',
			'title'    => 'How to take *admission*',
			'subtitle' => 'Admissions are open all year. New batches for most courses start every month.',
			'items'    => array(
				array( 'icon' => 'phone', 'title' => 'Enquire', 'text' => 'Call {phone}, send a WhatsApp message or fill in the enquiry form.' ),
				array( 'icon' => 'lightbulb', 'title' => 'Counselling & demo', 'text' => 'Meet our counsellor, attend a free demo class and choose your course.' ),
				array( 'icon' => 'file-text', 'title' => 'Documents & fees', 'text' => 'Submit your ID proof, photographs and mark sheet with the course fee.' ),
				array( 'icon' => 'calendar', 'title' => 'Join your batch', 'text' => 'Pick a convenient timing between 9 AM and 9 PM and start learning.' ),
			),
		)
	)
	. $b(
		'jec/features',
		array(
			'eyebrow'    => 'Who can join',
			'title'      => 'Courses for *every learner*',
			'columns'    => '3',
			'style'      => 'minimal',
			'items'      => array(
				array( 'icon' => 'book', 'title' => 'School students', 'text' => 'Build computer and programming skills early, after 8th, 10th or 12th.' ),
				array( 'icon' => 'graduation', 'title' => 'College students', 'text' => 'Add a C-DAC certificate or diploma alongside your degree.' ),
				array( 'icon' => 'briefcase', 'title' => 'Job seekers', 'text' => 'Get CCC, Tally or office skills that employers and government jobs ask for.' ),
				array( 'icon' => 'building', 'title' => 'Working professionals', 'text' => 'Upskill in Excel, GST, AI tools or programming with evening batches.' ),
				array( 'icon' => 'heart', 'title' => 'Homemakers', 'text' => 'Learn computers, digital payments and online services at your own pace.' ),
				array( 'icon' => 'wallet', 'title' => 'Business owners', 'text' => 'Manage accounts, GST and online marketing for your own business.' ),
			),
			'background' => 'soft',
		)
	)
	. $b(
		'jec/rich',
		array(
			'eyebrow' => 'Checklist',
			'title'   => 'Documents to *bring*',
			'align'   => 'left',
			'content' => 'Our team will confirm the exact list for your course. Usually you will need:',
			'points'  => "Copy of identity proof (e.g. Aadhaar card)\nRecent passport-size photographs\nLatest mark sheet / qualification proof\nCourse fee (our team will explain the fee structure)",
		)
	)
	. $faq( 'admissions', 'Admission *FAQs*', '', 'soft' )
	. $enquiry( 'Reserve your seat in the *next batch*', 'Leave your details and our admissions team will call you with batch timings and fees.' );

	/* ----------------------------------------------------------- Corporate */
	$corporate = $b(
		'jec/about',
		array(
			'eyebrow'     => 'For organisations',
			'title'       => 'Corporate & *institutional training*',
			'content'     => "Upgrade the computer skills of your staff without sending them out of town. We design client-specific training modules for businesses, schools, cooperatives, hospitals and government offices in and around Veraval.\n\nTraining can be delivered at our lab in flexible batches, with practical exercises built around the work your team does every day.",
			'points'      => "Client-specific modules based on your needs\nFlexible scheduling, Monday to Saturday\nPractical, job-focused exercises\nC-DAC certification where applicable",
			'badge_value' => '{years}+',
			'badge_label' => 'Years of training experience',
			'reverse'     => true,
			'btn_label'   => 'Discuss your requirement',
			'btn_url'     => '#enquiry',
		)
	)
	. $b(
		'jec/features',
		array(
			'eyebrow'    => 'Training areas',
			'title'      => 'Popular *training modules*',
			'columns'    => '3',
			'style'      => 'cards',
			'items'      => array(
				array( 'icon' => 'file-text', 'title' => 'MS Office productivity', 'text' => 'Word, Excel and PowerPoint skills for faster, error-free office work.' ),
				array( 'icon' => 'calculator', 'title' => 'Tally with GST', 'text' => 'Accounting, invoicing, GST compliance and return filing for accounts teams.' ),
				array( 'icon' => 'brain', 'title' => 'AI tools at work', 'text' => 'Use modern AI tools for writing, research, presentations and ideas.' ),
				array( 'icon' => 'shield', 'title' => 'Cyber safety', 'text' => 'Protect accounts, devices and customer data from online fraud.' ),
				array( 'icon' => 'megaphone', 'title' => 'Digital marketing', 'text' => 'Social media, Google Business Profile and online promotion basics.' ),
				array( 'icon' => 'cpu', 'title' => 'IT support basics', 'text' => 'Everyday troubleshooting and networking for in-house support staff.' ),
			),
			'background' => 'soft',
		)
	)
	. $b(
		'jec/process',
		array(
			'eyebrow' => 'How it works',
			'title'   => 'From requirement to *results*',
			'items'   => array(
				array( 'icon' => 'search', 'title' => 'Understand needs', 'text' => 'We discuss your team’s roles, current skills and goals.' ),
				array( 'icon' => 'layers', 'title' => 'Design the module', 'text' => 'A custom syllabus and schedule are prepared for your team.' ),
				array( 'icon' => 'monitor', 'title' => 'Hands-on training', 'text' => 'Practical sessions in our lab with real-work exercises.' ),
				array( 'icon' => 'certificate', 'title' => 'Assess & certify', 'text' => 'Assessment and certificates for successful participants.' ),
			),
		)
	)
	. $faq( 'corporate', 'Corporate training *FAQs*', '', 'soft' )
	. $enquiry( 'Plan training for *your team*', 'Tell us about your organisation and the skills you need. We will get back to you with a proposal.' );

	/* ------------------------------------------------------------- Gallery */
	$gallery = $b(
		'jec/gallery',
		array(
			'eyebrow'    => 'Life at Jollity',
			'title'      => 'Our *centre, lab & events*',
			'subtitle'   => 'A look at our computer lab, classes and certificate distribution ceremonies.',
			'items'      => array(),
			'empty_text' => 'Add photos to this gallery from the block settings (Jollity → Photo gallery). Until photos are added, this page is hidden from visitors and search engines.',
		)
	)
	. $cta( 'Want to see the lab *in person*?', 'Visit our 60 Feet Road centre any day from Monday to Saturday, 9 AM to 9 PM.' );

	/* ------------------------------------------------------------- Contact */
	$contact = $b(
		'jec/contact',
		array(
			'eyebrow'       => 'Get in touch',
			'title'         => 'Visit, call or *WhatsApp us*',
			'subtitle'      => 'We are happy to answer your questions about courses, fees and batch timings.',
			'label_phone'   => 'Call / WhatsApp',
			'label_email'   => 'Email',
			'label_address' => 'Visit the centre',
			'label_hours'   => 'Opening hours',
			'directions'    => 'Get directions',
			'show_map'      => true,
		)
	)
	. $enquiry( 'Send us an *enquiry*', 'Fill in the form and our counsellor will call you back during working hours.' )
	. $faq( 'contact', 'Contact *FAQs*' )
	. $b( 'jec/facts', array( 'eyebrow' => 'Business details', 'title' => 'Jollity Education Center *contact facts*', 'auto' => true, 'background' => 'soft' ) );

	/* ------------------------------------------------------------- Privacy */
	$h       = 'jec_demo_h';
	$p       = 'jec_demo_p';
	$privacy = $p( 'This privacy policy explains how Jollity Education Center (“we”, “us”) collects and uses information when you visit this website or contact us.' )
		. $h( 'Information we collect' )
		. $p( 'When you submit the enquiry form we collect your name, phone number, optional email address, the course you are interested in and your message. Like most websites, our server may also record basic technical information such as your IP address and browser type.' )
		. $h( 'How we use your information' )
		. $p( 'We use your details only to respond to your enquiry, provide course information such as fees and batch timings, and manage admissions. We do not sell or rent your personal information to anyone.' )
		. $h( 'Cookies and third-party services' )
		. $p( 'This website may use essential cookies to work properly. Pages that show our location use an embedded Google Map, which is provided by Google and subject to Google’s privacy policy.' )
		. $h( 'Data retention and your rights' )
		. $p( 'Enquiries are kept only as long as needed to respond to you and for our admission records. You may ask us to access, correct or delete your information at any time by calling or visiting the centre.' )
		. $h( 'Contact' )
		. $p( 'For any privacy question, contact Jollity Education Center, "Shivoham", 2nd Floor, 60 Feet Road, near Ankur Apartment, Veraval, Gujarat 362265.' );

	return array(
		'home'               => array(
			'title'   => 'Home',
			'excerpt' => 'C-DAC authorised computer institute in Veraval since 2013 — CCC, Tally with GST, Python, Java, AI and cyber security courses with a practical lab.',
			'content' => $home_content,
			'order'   => 0,
			'meta'    => array( 'hide_banner' => 1 ),
		),
		'about-us'           => array(
			'title'   => 'About Us',
			'excerpt' => 'Since 2013, Jollity Education Center has been an authorised C-DAC (GIST PACE) training centre teaching practical computer courses in Veraval.',
			'content' => $about,
			'order'   => 1,
			'meta'    => array(
				'seo_title'   => 'About Jollity Education Center | C-DAC Centre in Veraval',
				'seo_desc'    => 'Since 2013, Jollity Education Center has taught practical computer courses in Veraval as an authorised C-DAC (GIST PACE) training centre. Meet our story.',
				'schema_type' => 'AboutPage',
			),
		),
		'courses'            => array(
			'title'   => 'Courses',
			'excerpt' => 'Compare all C-DAC certified computer courses in Veraval: CCC, Office Automation, Tally with GST, programming, diplomas, AI and more.',
			'content' => $courses_page,
			'order'   => 2,
			'meta'    => array(
				'seo_title'   => 'Computer Courses in Veraval | C-DAC Certificate & Diploma',
				'seo_desc'    => 'Explore C-DAC certified computer courses in Veraval: CCC, MS Office, Tally with GST, Python, Java, PHP, AI, cyber security and diplomas. Fees on enquiry.',
				'schema_type' => 'CollectionPage',
			),
		),
		'admissions'         => array(
			'title'   => 'Admissions',
			'excerpt' => 'How to take admission at Jollity Education Center, Veraval: eligibility, documents, batch timings and FAQs. New batches every month.',
			'content' => $admissions,
			'order'   => 3,
			'meta'    => array(
				'seo_title' => 'Admissions Open | Computer Classes in Veraval – Jollity',
				'seo_desc'  => 'Admissions open at Jollity Education Center, Veraval. Free counselling and demo class, new batches every month, flexible 9 AM–9 PM timings. Enquire now.',
			),
		),
		'corporate-training' => array(
			'title'   => 'Corporate Training',
			'excerpt' => 'Client-specific computer training for businesses and institutions in Veraval: MS Office, Tally with GST, AI tools, cyber safety and more.',
			'content' => $corporate,
			'order'   => 4,
			'meta'    => array(
				'seo_title' => 'Corporate Computer Training in Veraval | Staff Upskilling',
				'seo_desc'  => 'Custom computer training for businesses and institutions in Veraval & Gir Somnath: MS Office, Tally with GST, AI tools and cyber safety for your staff.',
			),
		),
		'gallery'            => array(
			'title'   => 'Gallery',
			'excerpt' => 'Photos of the Jollity Education Center computer lab, classes and certificate distribution ceremonies in Veraval.',
			'content' => $gallery,
			'order'   => 5,
			'meta'    => array(
				'seo_title' => 'Gallery | Jollity Education Center Veraval',
				'seo_desc'  => 'See our computer lab, classrooms and certificate distribution ceremonies at Jollity Education Center, 60 Feet Road, Veraval.',
				'noindex'   => 1,
			),
		),
		'contact-us'         => array(
			'title'   => 'Contact Us',
			'excerpt' => 'Contact Jollity Education Center, 60 Feet Road, Veraval. Call or WhatsApp +91 94273 77890. Open Mon–Sat, 9 AM – 9 PM.',
			'content' => $contact,
			'order'   => 6,
			'meta'    => array(
				'seo_title'   => 'Contact Jollity Education Center, Veraval | Call & Directions',
				'seo_desc'    => 'Visit Jollity Education Center, 60 Feet Road, near Ankur Apartment, Veraval 362265. Call/WhatsApp +91 94273 77890. Open Mon–Sat 9 AM–9 PM.',
				'schema_type' => 'ContactPage',
			),
		),
		'blog'               => array(
			'title'   => 'Blog',
			'excerpt' => 'Career guides and course tips for students in Veraval and Gir Somnath.',
			'content' => '',
			'order'   => 7,
			'meta'    => array(
				'seo_title' => 'Computer Career Guides & Course Tips | Jollity Blog',
				'seo_desc'  => 'Guides on CCC, Tally with GST, programming and choosing the right computer course in Veraval — from the team at Jollity Education Center.',
			),
		),
		'privacy-policy'     => array(
			'title'   => 'Privacy Policy',
			'excerpt' => 'How Jollity Education Center collects and uses information submitted through this website.',
			'content' => $privacy,
			'order'   => 8,
			'meta'    => array(
				'seo_desc' => 'Read how Jollity Education Center, Veraval collects, uses and protects the information you share through our website and enquiry form.',
			),
		),
	);
}

/**
 * Menus.
 *
 * @param array $pages   Page slug => id.
 * @param array $courses Course slug => id.
 * @param array $cats    Category slug => term id.
 */
function jec_demo_menus( $pages, $courses, $cats ) {
	$page = function ( $slug, $title ) use ( $pages ) {
		return array( 'title' => $title, 'page' => $pages[ $slug ] ?? 0 );
	};
	$course = function ( $slug, $title ) use ( $courses ) {
		return array( 'title' => $title, 'page' => $courses[ $slug ] ?? 0 );
	};

	$cat_items = array();
	foreach ( jec_demo_course_categories() as $slug => $cat ) {
		if ( ! empty( $cats[ $slug ] ) ) {
			$cat_items[] = array( 'title' => $cat['name'], 'term' => $cats[ $slug ], 'tax' => 'course_category' );
		}
	}
	$courses_item             = $page( 'courses', 'Courses' );
	$courses_item['children'] = array_merge( array( $page( 'courses', 'All Courses' ) ), $cat_items );

	return array(
		array(
			'name'     => 'Main menu',
			'location' => 'primary',
			'items'    => array(
				$page( 'home', 'Home' ),
				$page( 'about-us', 'About' ),
				$courses_item,
				$page( 'admissions', 'Admissions' ),
				$page( 'corporate-training', 'Corporate Training' ),
				$page( 'gallery', 'Gallery' ),
				$page( 'blog', 'Blog' ),
				$page( 'contact-us', 'Contact' ),
			),
		),
		array(
			'name'     => 'Popular Courses',
			'location' => 'footer_1',
			'items'    => array(
				$course( 'ccc-course-veraval', 'CCC Course' ),
				$course( 'tally-gst-course-veraval', 'Tally with GST' ),
				$course( 'python-course-veraval', 'Python Programming' ),
				$course( 'artificial-intelligence-course', 'Artificial Intelligence' ),
				$course( 'office-automation-course', 'MS Office' ),
				$course( 'moa-financial-accounting-diploma', 'Office & Accounting Diploma' ),
			),
		),
		array(
			'name'     => 'Quick Links',
			'location' => 'footer_2',
			'items'    => array(
				$page( 'about-us', 'About Us' ),
				$page( 'courses', 'All Courses' ),
				$page( 'admissions', 'Admissions' ),
				$page( 'corporate-training', 'Corporate Training' ),
				$page( 'blog', 'Blog' ),
				$page( 'contact-us', 'Contact Us' ),
			),
		),
		array(
			'name'     => 'Legal',
			'location' => 'legal',
			'items'    => array(
				$page( 'privacy-policy', 'Privacy Policy' ),
				array( 'title' => 'Sitemap', 'url' => home_url( '/wp-sitemap.xml' ) ),
			),
		),
	);
}
