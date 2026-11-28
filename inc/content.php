<?php
/**
 * Front-page copy. Edit the arrays below, or filter them from a child theme or plugin:
 *
 *     add_filter( 'voyage_content_cases', function ( $cases ) { ... return $cases; } );
 *
 * Text wrapped in {braces} renders in the accent colour (titles and stat values).
 * Image fields take a Media Library attachment ID or a full URL; empty shows the hatched placeholder.
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get one block of front-page content.
 *
 * @param string $key nav|hero|stats|stack|sections|expertise|experience|cases|testimonials|certifications.
 * @return array
 */
function voyage_content( $key ) {
	static $content = null;

	if ( null === $content ) {
		$content = voyage_default_content();
	}

	$value = isset( $content[ $key ] ) ? $content[ $key ] : array();

	/**
	 * Filter a block of Voyage front-page content.
	 *
	 * @param array $value Content for this key.
	 */
	return apply_filters( "voyage_content_{$key}", $value );
}

/**
 * Default content, from the Claude Design mockup (Voyage v3).
 *
 * @return array
 */
function voyage_default_content() {
	return array(

		// Section id => menu label. Used when no Primary menu is assigned.
		'nav'            => array(
			'expertise'      => __( 'Expertise', 'nexs-voyage' ),
			'experience'     => __( 'Experience', 'nexs-voyage' ),
			'work'           => __( 'Work', 'nexs-voyage' ),
			'testimonials'   => __( 'Testimonials', 'nexs-voyage' ),
			'certifications' => __( 'Certifications', 'nexs-voyage' ),
		),

		'hero'           => array(
			'prompt'      => '~/nexs-origin',
			'command'     => 'whoami',
			'title'       => 'I engineer {PHP, WordPress & AI} systems businesses run on every day.',
			'lede'        => 'Over a decade of custom plugins and themes, WooCommerce, Laravel backends, API integrations and AI workflow automation — shipped and maintained in production.',
			'primary'     => 'Start a project',
			'secondary'   => 'View case studies',
			'visual_chip' => 'ai workflow · running',
			'status'      => 'Available for new work',
		),

		'stats'          => array(
			array( 'value' => '10{+}', 'label' => 'years in production PHP' ),
			array( 'value' => '3', 'label' => 'ecosystems: WP, Laravel, AI' ),
		),

		// Scrolling strip under the hero.
		'stack'          => array( 'php 8.3', 'laravel', 'wordpress', 'woocommerce', 'gutenberg', 'rest apis', 'livewire', 'mysql', 'redis', 'stripe', 'openai', 'claude', 'n8n', 'docker', 'ci/cd' ),

		'sections'       => array(
			'expertise'      => array(
				'eyebrow' => '01 — expertise',
				'title'   => 'What I build',
				'intro'   => 'Production-grade work across WordPress and Laravel, wired into the services a business already depends on.',
			),
			'experience'     => array(
				'eyebrow' => '02 — experience',
				'title'   => "Where I've shipped",
				'intro'   => 'A decade across WordPress, Magento and Laravel — from agency e‑commerce to AI automation.',
			),
			'work'           => array(
				'eyebrow' => '03 — selected work',
				'title'   => 'Case studies',
				'intro'   => 'The problem, the build, and what changed.',
			),
			'testimonials'   => array(
				'eyebrow' => '04 — testimonials',
				'title'   => 'Clients & colleagues',
			),
			'certifications' => array(
				'eyebrow' => '05 — certifications',
				'title'   => 'Credentials',
			),
			'contact'        => array(
				'eyebrow' => '06 — contact',
				'title'   => 'Have a system that needs building — or fixing?',
				'intro'   => "Tell me what you're working on. I reply within one business day.",
			),
		),

		// icon: plug|cart|server|workflow|sparkles|shield. featured: highlighted card with a "focus" badge.
		'expertise'      => array(
			array(
				'icon'  => 'plug',
				'title' => 'WordPress Plugin',
				'body'  => 'Custom plugins that extend WordPress cleanly — admin tools, custom post types, Gutenberg blocks and integrations, built to core coding standards.',
				'stack' => array( 'gutenberg', 'acf', 'rest-api', 'multisite' ),
			),
			array(
				'icon'  => 'cart',
				'title' => 'WooCommerce solutions',
				'body'  => "Custom checkouts, gateways, subscriptions and order automation for stores that can't go down.",
				'stack' => array( 'payments', 'subscriptions', 'hooks' ),
			),
			array(
				'icon'  => 'server',
				'title' => 'Laravel backends',
				'body'  => 'APIs, admin panels, queues and scheduled jobs — designed to be read, tested and extended.',
				'stack' => array( 'eloquent', 'queues', 'livewire' ),
			),
			array(
				'icon'  => 'workflow',
				'title' => 'API integrations',
				'body'  => "CRMs, ERPs and payment providers connected reliably — retries, logging, webhooks that don't drop data.",
				'stack' => array( 'rest', 'webhooks', 'oauth' ),
			),
			array(
				'icon'     => 'sparkles',
				'title'    => 'AI workflow automation',
				'body'     => 'LLM pipelines that classify, draft, enrich and route — replacing repetitive steps inside your existing tools.',
				'stack'    => array( 'openai', 'claude', 'n8n' ),
				'featured' => 'focus',
			),
			array(
				'icon'  => 'shield',
				'title' => 'Production maintenance',
				'body'  => 'Upgrades, performance tuning, security hardening and fast fixes for systems used every day.',
				'stack' => array( 'performance', 'security', 'ci/cd' ),
			),
		),

		// The first role gets the glowing "current" dot. points: bullet list; skills: optional chips under a divider.
		'experience'     => array(
			array(
				'dates'  => 'Aug 2024 — Nov 2026',
				'role'   => 'Software Engineer',
				'org'    => 'ProNexis · Contract · Remote',
				'points' => array(
					'Built AI-powered workflow automation for inbound BPO operations using ConnexAI and Laravel, enabling intelligent routing and backend AI processing.',
					'Development of AI endpoints to orchestrate and process AI-driven workflows.',
					'Migration of legacy native PHP applications to the Laravel framework.',
					'Integration of Twilio APIs for voice and communication workflows.',
					'Design and development of RESTful APIs and backend services.',
					'Development of custom business modules and enterprise system enhancements.',
					'Performance optimization, debugging, and maintenance of production applications.',
					'Delivery of feature enhancements based on business and client requirements.',
				),
				'skills' => array( 'PHP', 'Laravel', 'NodeJS', 'REST API', 'ReactJS', 'Tailwind', 'Bootstrap', 'CSS', 'jQuery', 'Vanilla JavaScript', 'HTML', 'Twilio Services', 'ConnexAI Athena', 'MySQL', 'AI Assistants (Codex, Claude, Junie)', 'Git' ),
			),
			array(
				'dates'  => 'Nov 2019 — Nov 2026',
				'role'   => 'Senior PHP | WordPress Plugin Developer',
				'org'    => 'Tickera · Contract · Remote',
				'points' => array(
					'Ownership of the development, maintenance, and ongoing evolution of Tickera, a WordPress event ticketing platform, including its add-on ecosystem.',
					'Designed and developed advanced ticketing features and add-ons, including interactive seating charts, ticket template/design tools, Gutenberg blocks, barcode scanning and validation, serial ticket codes, and custom checkout forms and fields.',
					'Built and maintained integrations with WooCommerce, Mailchimp, Firebase, and 15+ international payment gateways, including Stripe, PayPal, Authorize.Net, Braintree, PayU, and 2Checkout.',
					'Troubleshot and resolved complex issues across the plugin and its integrations, ensuring stability and compatibility with evolving WordPress and WooCommerce environments.',
				),
				'skills' => array( 'PHP', 'API Integration', 'REST API', 'MySQL', 'Vanilla JavaScript', 'NodeJS', 'ReactJS', 'jQuery', 'Redux', 'CSS', 'Bootstrap', 'Tailwind', 'HTML', 'AI Assistants (Claude, Codex, Junie)', 'Postman' ),
			),
			array(
				'dates'  => 'Sep 2016 — Aug 2024',
				'role'   => 'Full Stack PHP Developer',
				'org'    => 'Freelance Web Developer · Freelance',
				'points' => array(
					'Full stack PHP web development not limited to e-commerce websites using Magento, WordPress WooCommerce, Laravel, HubSpot websites, Joomla CMS, Drupal, system integration and automation.',
					'Data migration such as Magento 1.9x to 2.x and WordPress custom post types.',
					'System development using Laravel Framework, Backpack, AdminLTE, Vue.js.',
					'DevOps for any Linux-based servers.',
				),
				'skills' => array( 'PHP', 'Magento', 'Laravel', 'WooCommerce', 'HubSpot', 'Joomla', 'Drupal', 'React Native', 'ReactJS', 'VueJS', 'NodeJS', 'Knockout JS', 'jQuery', 'REST API', 'MySQL', 'Vanilla JavaScript', 'Redux', 'CSS', 'HTML', 'AI Workflows', 'AWS', 'Docker' ),
			),
			array(
				'dates'  => 'Feb 2019 — Aug 2019',
				'role'   => 'Ecommerce Web Development Team Lead',
				'org'    => 'Cryllis Inc. · Metro Davao',
				'points' => array(
					'E-commerce website development in Magento 1.9x & 2.x framework and overall server maintenance.',
					'System integrated with Mailchimp, Mandrill, and Neto.',
					'Implemented Agile development process across 3 different development teams.',
					'Increased team deliverables.',
					'Server optimization.',
					'Implemented automation process to various platforms using Laravel Framework hosted in AWS server.',
					'Provided solutions in performing auto-generated datafeeds across reseller accounts.',
					'After-sales support.',
				),
			),
			array(
				'dates'  => 'Sep 2016 — Feb 2019',
				'role'   => 'Magento Developer',
				'org'    => 'Cryllis Inc. · Philippines',
				'points' => array(
					'E-commerce website development using Magento Framework.',
					'Magento modules and theme customization.',
					'Magento integration with Neto, eBay, Catch, Kogan and CrazySales platforms.',
					'Native PHP scripting for eBay sale automation process via eBay API.',
					'Provided solution to Graphic Team in terms of automated image processing.',
					'eBay listing template revamp using Neto as 3rd party platform.',
					'Implementation of Redis, Varnish and image sprites to optimize Magento site speed.',
					'Overall server maintenance — AWS server configuration, domain name pointing, certificate installation, Elastic IP configuration, etc.',
				),
			),
			array(
				'dates'  => 'Oct 2015 — Sep 2016',
				'role'   => 'PHP Developer',
				'org'    => 'Sharesource · Philippines',
				'points' => array(
					'Recover hacked websites built in WordPress, Drupal, CodeIgniter and Joomla.',
					'Site cleanup, removing hacked/injected encoded code.',
					'Website security hardening with Sucuri and iThemes plugins.',
					'WordPress plugin and theme development.',
					'Managing WordPress, Joomla and Drupal CMS frameworks.',
					'Website backup (files and database) hosted in AWS, HostGator and GoDaddy.',
				),
			),
			array(
				'dates'  => 'Oct 2014 — Oct 2015',
				'role'   => 'Office Manager / Digital Specialist',
				'org'    => 'Sharesource · Philippines',
				'points' => array(
					'Oversees day-to-day business operations.',
					'Organizing company events, training and workshops.',
					'Enforcing office policies.',
					'Building employee relationship, management and collaboration.',
					'Employee retention strategies.',
					'Providing support in lead generation and boosting social media accounts.',
					'Liaising, coaching, and evaluations.',
				),
			),
			array(
				'dates'  => 'Jul 2013 — Oct 2014',
				'role'   => 'Administrative Support',
				'org'    => 'Sharesource · Philippines',
				'points' => array(
					'Database management.',
					'Liaising.',
					'Lead generation.',
					'Company\'s WordPress website maintenance.',
					'Basic computer network design and implementation.',
					'Data entries.',
				),
			),
			array(
				'dates'  => 'Jun 2013 — Jun 2018',
				'role'   => 'Game Hardware / Software Engineer',
				'org'    => 'ABS-CBN · Region XI – Davao, Philippines',
				'points' => array(
					'Computer interfacing using programmable integrated circuit, MicroC programming and PIC Simulator.',
					'Electronics and logic circuit designs using Proteus Designer.',
					'Game software upgrade — upgraded from VB 6.0 to .NET.',
					'External devices, computer software and hardware maintenance.',
					'Game software animated assets using Macromedia Flash.',
					'Game software integration with circuitry and sensors.',
					'Implementation of interface flooring and podium sequence lights.',
				),
			),
			array(
				'dates'  => 'Nov 2012 — Mar 2013',
				'role'   => 'Private Tutor',
				'org'    => 'Baarde\'s Learning Center · Juan Luna St., Davao City',
				'points' => array(
					'Subjects: Geometry and Chemistry.',
				),
			),
		),

		// Equal cards in a responsive grid.
		'cases'          => array(
			array(
				'category' => 'woocommerce',
				'year'     => '2025',
				'title'    => 'Subscription store migration for a D2C coffee brand',
				'summary'  => 'Moved failing legacy subscriptions to WooCommerce Subscriptions with a custom renewal-retry plugin and Stripe webhooks — zero-downtime cutover.',
				'tags'     => array( 'WooCommerce', 'Stripe', 'Custom plugin' ),
				'image'    => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1400&q=80&auto=format&fit=crop',
				'alt'      => 'Coffee subscription store',
			),
			array(
				'category' => 'ai automation',
				'year'     => '2025',
				'title'    => 'Inbound lead triage with an LLM pipeline',
				'summary'  => 'A Laravel service that classifies, enriches and routes leads into the CRM with drafted replies — removing hours of weekly manual triage.',
				'tags'     => array( 'Laravel', 'OpenAI', 'HubSpot' ),
				'image'    => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80&auto=format&fit=crop',
				'alt'      => 'Lead triage dashboard',
			),
			array(
				'category' => 'wordpress plugin',
				'year'     => '2024',
				'title'    => 'Booking & ERP sync for a multi-site clinic group',
				'summary'  => 'A multisite plugin with two-way ERP sync, queued retries and an audit log — one source of truth across every location.',
				'tags'     => array( 'Multisite', 'REST API', 'Action Scheduler' ),
				'image'    => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=1200&q=80&auto=format&fit=crop',
				'alt'      => 'Clinic booking system',
			),
		),

		// Equal cards in a responsive grid. avatar: attachment ID or URL; empty shows initials.
		'testimonials'   => array(
			array(
				'quote'  => "Our checkout had been fragile for years. Nexs Origin rebuilt it in weeks — and it simply hasn't broken since.",
				'name'   => 'Client name',
				'title'  => 'Founder, Company',
				'source' => 'client review',
				'avatar' => '',
			),
			array(
				'quote'  => 'The developer you want on a production system — careful, communicative, and fast when something is on fire.',
				'name'   => 'Colleague name',
				'title'  => 'Engineering Lead, Company',
				'source' => 'linkedin',
				'avatar' => '',
			),
			array(
				'quote'  => 'The AI workflow paid for itself in the first month. Clear scoping, clean handover, zero surprises.',
				'name'   => 'Client name',
				'title'  => 'Operations Director, Company',
				'source' => 'client review',
				'avatar' => '',
			),
		),

		// url: verification link; empty renders the row without "verify ↗".
		'certifications' => array(
			array( 'year' => '2024', 'name' => 'Laravel Certified Developer', 'issuer' => 'Laravel', 'url' => '' ),
			array( 'year' => '2023', 'name' => 'Certification name', 'issuer' => 'Issuing body', 'url' => '' ),
			array( 'year' => '2022', 'name' => 'Certification name', 'issuer' => 'Issuing body', 'url' => '' ),
			array( 'year' => '2021', 'name' => 'Certification name', 'issuer' => 'Issuing body', 'url' => '' ),
		),
	);
}
