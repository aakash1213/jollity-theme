<?php
/**
 * Starter blog posts (long-form, search-intent articles) and their FAQ groups.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

/**
 * FAQ groups used by the starter articles.
 */
function jec_demo_blog_faq_groups() {
	return array(
		'blog-ccc'     => array(
			'name' => 'Article: CCC course guide',
			'faqs' => array(
				'Is CCC compulsory for Gujarat government jobs?' => 'Many Gujarat government recruitments ask for basic computer knowledge such as CCC, and some allow it to be completed within a probation period. Always read the exact rule in the recruitment notification you are applying for.',
				'How long does it take to complete CCC?' => 'Our Certificate in Computer Concepts course takes 2 months with daily classes and lab practice.',
				'Can a beginner pass the CCC exam?' => 'Yes. The course starts from the basics, and regular lab practice plus practice tests prepare beginners well for the exam.',
			),
		),
		'blog-tally'   => array(
			'name' => 'Article: Tally with GST guide',
			'faqs' => array(
				'Is Tally still in demand in 2026?' => 'Yes. Most small and medium businesses in Gujarat still use Tally for accounting, inventory and GST, so practical Tally skills remain in steady demand.',
				'Can I file GST returns after learning Tally?' => 'Our Tally with GST course includes practical training on GSTR-1 and GSTR-3B filing on the GST portal, so you learn the complete workflow.',
				'Who should learn Tally with GST?' => 'Commerce students, accounts staff, traders and shop owners who want to manage their own books and GST compliance.',
			),
		),
		'blog-courses' => array(
			'name' => 'Article: Best courses after 10th/12th',
			'faqs' => array(
				'Which computer course is best after 10th?' => 'CCC or Office Automation is the best first step after 10th. Students interested in programming can then move to C and Python.',
				'Which computer course is best after 12th commerce?' => 'Tally with GST, followed by Digital Finance or the Diploma in Office Automation & Financial Accounting.',
				'Which computer course is best after 12th science?' => 'C & C++ for strong logic, then Python, Java or Artificial Intelligence depending on your interest.',
				'Is a diploma better than a short course?' => 'A short course is ideal when you need one skill quickly. A 6–12 month diploma suits you if you want a broader qualification covering several subjects.',
			),
		),
	);
}

/**
 * Posts.
 *
 * @param array $groups  FAQ group key => term id.
 * @param array $courses Course slug => post id.
 */
function jec_demo_posts( $groups, $courses ) {
	$p    = 'jec_demo_p';
	$h    = 'jec_demo_h';
	$list = 'jec_demo_list';
	$faq  = function ( $key, $title ) use ( $groups ) {
		return jec_demo_block(
			'jec/faq',
			array(
				'eyebrow' => 'FAQs',
				'title'   => $title,
				'align'   => 'left',
				'group'   => isset( $groups[ $key ] ) ? (string) $groups[ $key ] : '',
				'layout'  => 'stack',
			)
		);
	};
	$link = function ( $slug, $text ) {
		return '<a href="%%course:' . $slug . '%%">' . $text . '</a>';
	};

	return array(
		'ccc-course-veraval-government-jobs'   => array(
			'title'    => 'CCC Course in Veraval: Complete Guide for Government Job Aspirants (2026)',
			'excerpt'  => 'What CCC is, why Gujarat government jobs ask for it, the syllabus, duration and how to prepare — a practical guide for students in Veraval and Gir Somnath.',
			'category' => 'Career Guides',
			'tags'     => array( 'CCC', 'Government jobs', 'Veraval' ),
			'date'     => '2026-11-10 10:00:00',
			'content'  => $p( 'If you are preparing for a government job in Gujarat, you have probably seen the words <strong>“basic computer knowledge”</strong> or <strong>CCC</strong> in the recruitment notification. This guide explains what the CCC course is, what you will learn and how students in Veraval can complete it in just two months.' )
				. $h( 'What is the CCC course?' )
				. $p( 'CCC stands for Certificate in Computer Concepts. It is a beginner-level course that teaches you to use a computer confidently for everyday office work: the operating system, word processing, spreadsheets, presentations, internet, email and digital payments.' )
				. $h( 'Why do government jobs ask for CCC?' )
				. $p( 'Almost every government office now works on computers — from online forms and records to email and digital payments. Recruiters therefore ask for proof that candidates can use a computer. A recognised certificate such as CCC is one of the simplest ways to show this.' )
				. $p( 'Rules differ between departments and change over time, so always read the exact requirement in the notification you are applying for.' )
				. $h( 'CCC syllabus at a glance' )
				. $list( array( 'Introduction to computers', 'Windows operating system and file management', 'MS Word, Excel and PowerPoint', 'Internet, email and online safety', 'Digital financial services: UPI, net banking and wallets' ) )
				. $h( 'How long does it take?' )
				. $p( 'At Jollity Education Center the ' . $link( 'ccc-course-veraval', 'CCC course' ) . ' runs for 2 months, with flexible batches between 9 AM and 9 PM, Monday to Saturday.' )
				. $h( 'Tips to prepare well' )
				. $list( array( 'Practise on a computer every day — even 30 minutes helps.', 'Learn keyboard shortcuts; they save time in the exam and at work.', 'Take practice tests to get comfortable with the question pattern.', 'Ask your faculty to explain anything you are unsure about.' ), true )
				. $h( 'What to learn after CCC' )
				. $p( 'Once you are comfortable with the basics, add a job skill: ' . $link( 'tally-gst-course-veraval', 'Tally with GST' ) . ' for accounts jobs, ' . $link( 'office-automation-course', 'Office Automation' ) . ' for office roles, or ' . $link( 'python-course-veraval', 'Python' ) . ' if you enjoy logic and programming.' )
				. $faq( 'blog-ccc', 'CCC course FAQs' ),
			'meta'     => array(
				'seo_title' => 'CCC Course in Veraval: Guide for Gujarat Govt. Jobs (2026)',
				'seo_desc'  => 'What is CCC, why Gujarat government jobs ask for it, syllabus, duration and preparation tips. Complete guide for students in Veraval & Gir Somnath.',
			),
		),
		'tally-gst-course-jobs-gir-somnath'    => array(
			'title'    => 'Tally with GST: Skills, Jobs and Why It Matters for Businesses in Gir Somnath',
			'excerpt'  => 'Why practical Tally with GST skills are in demand among Veraval businesses, what the course covers — from ITC to GSTR-1 and GSTR-3B — and the jobs it leads to.',
			'category' => 'Course Guides',
			'tags'     => array( 'Tally', 'GST', 'Accounting' ),
			'date'     => '2026-10-20 10:00:00',
			'content'  => $p( 'From fisheries exporters and traders to shops and small manufacturers, businesses across Veraval and Gir Somnath need people who can keep accounts and handle GST correctly. That is why <strong>Tally with GST</strong> remains one of the most practical skills a commerce student — or business owner — can learn.' )
				. $h( 'What you learn in a practical Tally with GST course' )
				. $list( array( 'Accounting principles and company creation in Tally', 'Ledgers, vouchers, invoicing and inventory', 'GST registration process and required documents', 'Using the GST portal and recording bills correctly', 'Input Tax Credit (ITC) concepts', 'Filing GSTR-1 and GSTR-3B online' ) )
				. $h( 'Jobs you can apply for' )
				. $list( array( 'Accountant or accounts assistant', 'Billing and inventory executive', 'Assistant to a GST practitioner or CA office', 'Managing accounts for your own family business' ) )
				. $h( 'Who should join?' )
				. $p( 'B.Com and 12th commerce students, accounts staff who want to update their GST knowledge, and traders who want to understand their own books. A commerce background helps, but it is not required — the basics are taught first.' )
				. $h( 'Learn Tally with GST in Veraval' )
				. $p( 'Our newly launched ' . $link( 'tally-gst-course-veraval', 'Tally Accounting with GST' ) . ' course is fully practical and takes about two months. Pair it with ' . $link( 'digital-finance-course', 'Digital Finance' ) . ' for advanced Excel and digital banking skills.' )
				. $faq( 'blog-tally', 'Tally with GST FAQs' ),
			'meta'     => array(
				'seo_title' => 'Tally with GST Course & Jobs in Veraval, Gir Somnath',
				'seo_desc'  => 'Learn why Tally with GST skills are in demand in Veraval. Course topics (ITC, GSTR-1, GSTR-3B), job options and who should join.',
			),
		),
		'best-computer-courses-after-10th-12th' => array(
			'title'    => 'Best Computer Courses After 10th & 12th in Veraval (2026 Guide)',
			'excerpt'  => 'Confused about which computer course to choose after 10th or 12th? Compare short courses and diplomas by stream, duration and career goal.',
			'category' => 'Career Guides',
			'tags'     => array( 'After 10th', 'After 12th', 'Career' ),
			'date'     => '2026-09-15 10:00:00',
			'content'  => $p( 'Finishing 10th or 12th is the perfect time to add a computer skill. The right course can help you in college, make you job-ready sooner, or open a new career path. Here is a simple way to choose, based on your stream and goal.' )
				. $h( 'After 10th: build a strong base' )
				. $p( 'Start with ' . $link( 'ccc-course-veraval', 'CCC' ) . ' or ' . $link( 'office-automation-course', 'Office Automation' ) . '. If you enjoy problem-solving, add ' . $link( 'c-cpp-programming-course', 'C programming' ) . ' to build logic early. Creative students can explore the ' . $link( 'multimedia-diploma', 'Diploma in Multimedia' ) . '.' )
				. $h( 'After 12th commerce' )
				. $p( 'Choose ' . $link( 'tally-gst-course-veraval', 'Tally with GST' ) . ', then ' . $link( 'digital-finance-course', 'Digital Finance' ) . '. For one complete qualification, the ' . $link( 'moa-financial-accounting-diploma', 'Diploma in Office Automation & Financial Accounting' ) . ' covers both office and accounts skills.' )
				. $h( 'After 12th science' )
				. $p( 'Start with ' . $link( 'c-cpp-programming-course', 'C & C++' ) . ', then pick ' . $link( 'python-course-veraval', 'Python' ) . ' for AI and data, ' . $link( 'java-course', 'Java' ) . ' for software development, or ' . $link( 'php-wordpress-course', 'PHP & WordPress' ) . ' for web development.' )
				. $h( 'Future-ready options for every stream' )
				. $p( 'The new ' . $link( 'artificial-intelligence-course', 'Artificial Intelligence' ) . ' course teaches you to use modern AI tools for study and work, while ' . $link( 'cyber-security-course', 'Cyber Security' ) . ' helps you stay safe online and is a foundation for security careers.' )
				. $h( 'Short course or diploma?' )
				. $p( 'Short courses (1.5–4 months) are ideal when you need one skill quickly. Diplomas (6–12 months) suit you if you want a broader qualification. Graduates can choose the 12-month ' . $link( 'pg-diploma-computer-applications', 'PG Diploma in Computer Applications' ) . '.' )
				. $faq( 'blog-courses', 'Choosing a course: FAQs' ),
			'meta'     => array(
				'seo_title' => 'Best Computer Courses After 10th & 12th in Veraval (2026)',
				'seo_desc'  => 'Compare the best computer courses after 10th and 12th in Veraval by stream: CCC, Tally with GST, Python, Java, AI and C-DAC diplomas.',
			),
		),
	);
}
