<?php
/**
 * Starter content for Jollity Education Center (imported into the database by Jollity Setup).
 * Business facts come from the centre's Google Business Profile; the course catalogue follows
 * the C-DAC GIST PACE programme offered through Authorised Training Centres in Gujarat.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Starter content.
 */
function jec_demo_content() {
	$cdac  = 'C-DAC certificate (GIST PACE)';
	$mode  = 'Classroom + hands-on lab';
	$sched = 'Flexible batches, Mon–Sat, 9 AM – 9 PM';

	require __DIR__ . '/courses.php';
	require __DIR__ . '/pages.php';
	require __DIR__ . '/posts.php';

	return array(
		'options'           => array(
			'blogname'        => 'Jollity Education Center',
			'blogdescription' => 'C-DAC Authorised Computer Training Centre in Veraval',
			'timezone_string' => 'Asia/Kolkata',
			'date_format'     => 'j F Y',
			'time_format'     => 'g:i a',
			'start_of_week'   => 1,
		),
		'mods'              => array(
			'biz_name'             => 'Jollity Education Center',
			'biz_alt_name'         => 'Jollity Education Centre Veraval',
			'biz_description'      => 'Jollity Education Center is an authorised C-DAC training centre in Veraval, Gujarat, teaching job-oriented computer courses — CCC, Tally with GST, programming, AI, cyber security and multimedia — since 2013.',
			'affiliation'          => 'Authorised Training Centre of C-DAC (GIST PACE)',
			'affiliation_url'      => 'https://www.cdac.in/index.aspx?id=edu_pace',
			'founded'              => 2013,
			'founder'              => 'Yogesh Sharma',
			'knows_about'          => "Computer fundamentals\nCCC (Course on Computer Concepts)\nMS Office and office automation\nTally accounting with GST\nC and C++ programming\nPython programming\nJava programming\nPHP and WordPress web development\nArtificial intelligence tools\nCyber security\nGraphic design and multimedia\nComputer hardware and networking\nDigital marketing",
			'phone'                => '+91 94273 77890',
			'whatsapp'             => '919427377890',
			'street'               => '"Shivoham", 2nd Floor, 60 Feet Road, Near Ankur Apartment',
			'locality'             => 'Veraval',
			'district'             => 'Gir Somnath',
			'region'               => 'Gujarat',
			'region_code'          => 'IN-GJ',
			'postal'               => '362265',
			'country'              => 'IN',
			'lat'                  => '20.9199375',
			'lng'                  => '70.3600625',
			'area_served'          => "Veraval\nPrabhas Patan\nSomnath\nSutrapada\nTalala\nKodinar\nUna\nGir Somnath district",
			'hours'                => 'Mo-Sa 09:00-21:00',
			'hours_display'        => 'Mon – Sat: 9:00 AM – 9:00 PM (Sunday closed)',
			'map_embed'            => 'https://www.google.com/maps?q=Jollity+Education+Center,+60+Feet+Road,+Veraval,+Gujarat+362265&output=embed',
			'gbp_url'              => 'https://maps.app.goo.gl/jS6nTNjdz2XVVMUg8',
			'review_url'           => 'https://maps.app.goo.gl/jS6nTNjdz2XVVMUg8',
			'rating'               => '4.8',
			'review_count'         => 114,
			'topbar'               => 1,
			'topbar_notice'        => 'Admissions open: Tally with GST & AI courses — new batches every month',
			'header_cta'           => 'Enquire Now',
			'footer_contact_title' => 'Visit our centre',
			'footer_cta_title'     => 'Ready to start your *career in computers*?',
			'footer_cta_text'      => 'Walk in to our Veraval centre for free counselling and a demo class, or message us on WhatsApp.',
			'footer_cta_label'     => 'Book free counselling',
			'copyright'            => '© {year} Jollity Education Center, Veraval. All rights reserved.',
			'whatsapp_message'     => 'Hello Jollity Education Center, I would like details about your computer courses.',
			'label_call'           => 'Call',
			'label_whatsapp'       => 'WhatsApp',
			'label_enquire'        => 'Enquire',
			'course_cta_title'     => 'Get fees & batch timings',
			'course_cta_text'      => 'Leave your number and our counsellor will call you with fees, batch timings and the next start date.',
			'course_cta_label'     => 'Request a call back',
			'course_syllabus_title' => 'What you will learn',
			'course_highlights_title' => 'Why take this course',
			'course_careers_title' => 'Career & job options',
			'course_faq_title'     => 'Frequently asked questions',
			'course_related_title' => 'Explore related courses',
			'course_card_cta'      => 'View course',
			'title_sep'            => '|',
			'home_title'           => 'Computer Classes in Veraval | C-DAC Centre – Jollity Education',
			'home_description'     => 'C-DAC authorised computer institute in Veraval since 2013. Learn CCC, Tally with GST, Python, Java, AI & cyber security. Rated 4.8★ on Google. Enquire today!',
			'llms_summary'         => 'Jollity Education Center (since 2013) is an authorised C-DAC (GIST PACE) computer training centre on 60 Feet Road, Veraval, Gir Somnath, Gujarat. It teaches certificate and diploma courses in computer basics, CCC, Tally with GST, programming (C, C++, Python, Java, PHP), artificial intelligence, cyber security, multimedia, hardware & networking and digital marketing, with small batches, a practical lab and C-DAC certification. Rated 4.8/5 from 114 Google reviews.',
		),
		'faq_groups'        => array_merge( jec_demo_faq_groups(), jec_demo_blog_faq_groups() ),
		'course_categories' => jec_demo_course_categories(),
		'courses'           => jec_demo_courses( $cdac, $mode, $sched ),
		'testimonials'      => array(
			array(
				'name'   => 'Shyam Kuhada',
				'role'   => 'Student',
				'rating' => 5,
				'source' => 'Google review',
				'url'    => 'https://maps.app.goo.gl/jS6nTNjdz2XVVMUg8',
				'text'   => 'In my opinion, Jollity Education Center is an excellent place for learning and gaining knowledge. The instructors provide good guidance and explain every concept in a simple and easy-to-understand manner.',
			),
			array(
				'name'   => 'Shreya Bagthariya',
				'role'   => 'Student',
				'rating' => 5,
				'source' => 'Google review',
				'url'    => 'https://maps.app.goo.gl/jS6nTNjdz2XVVMUg8',
				'text'   => 'I am very satisfied with the progress and all the teachers, as they explain everything clearly. The centre is very good and the infrastructure is excellent. This class is the best source for learning computers.',
			),
			array(
				'name'   => 'Riya Gadhvana',
				'role'   => 'Student',
				'rating' => 5,
				'source' => 'Google review',
				'url'    => 'https://maps.app.goo.gl/jS6nTNjdz2XVVMUg8',
				'text'   => 'Here everyone is really nice and the environment is very friendly. Sir and ma’am are helpful and teach us really well. They are very careful about our conduct and learning, and they are very sympathetic and efficient. The lab is also very good and they maintain theory classes too. I am having the best experience here.',
			),
		),
		'pages'             => 'jec_demo_pages',
		'posts'             => 'jec_demo_posts',
		'menus'             => 'jec_demo_menus',
	);
}
