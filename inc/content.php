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

		// The first role gets the glowing "current" dot. stack: the mono tech line under the summary.
		'experience'     => array(
			array(
				'dates'   => 'Aug 2024 — Nov 2026',
				'role'    => 'Software Engineer',
				'org'     => 'ProNexis · Contract · Remote',
				'summary' => 'Built AI-powered workflow automation for inbound BPO operations with ConnexAI and Laravel — intelligent routing, AI endpoints, Twilio voice integrations, and migration of legacy PHP apps to Laravel.',
				'stack'   => 'laravel · connexai · twilio · rest apis · mysql',
			),
			array(
				'dates'   => 'Nov 2019 — Nov 2026',
				'role'    => 'Senior PHP | WordPress Plugin Developer',
				'org'     => 'Tickera · Contract · Remote',
				'summary' => 'Owned development of Tickera, a WordPress event-ticketing platform and its add-on ecosystem — seating charts, Gutenberg blocks, barcode validation, custom checkout, and integrations with WooCommerce, Mailchimp, Firebase and 15+ payment gateways.',
				'stack'   => 'php · wordpress · woocommerce · stripe · paypal · react',
			),
			array(
				'dates'   => 'Sep 2016 — Aug 2024',
				'role'    => 'Full Stack PHP Developer',
				'org'     => 'Freelance',
				'summary' => 'Full-stack e-commerce and CMS builds on Magento, WooCommerce, Laravel, HubSpot, Joomla and Drupal — data migrations, Laravel system development and Linux DevOps.',
				'stack'   => 'magento · laravel · vue · hubspot · aws · docker',
			),
			array(
				'dates'   => 'Feb 2019 — Aug 2019',
				'role'    => 'Ecommerce Web Development Team Lead',
				'org'     => 'Cryllis Inc. · Metro Davao',
				'summary' => 'Led Magento 1.9x & 2.x development across three teams, introduced Agile, integrated Mailchimp, Mandrill and Neto, and automated reseller datafeeds with Laravel on AWS.',
				'stack'   => 'magento · laravel · aws · agile',
			),
			array(
				'dates'   => 'Sep 2016 — Feb 2019',
				'role'    => 'Magento Developer',
				'org'     => 'Cryllis Inc. · Philippines',
				'summary' => 'Magento modules and themes, marketplace integrations with Neto, eBay, Catch, Kogan and CrazySales, plus Redis and Varnish performance tuning and AWS server maintenance.',
				'stack'   => 'magento · php · ebay api · redis · varnish',
			),
			array(
				'dates'   => 'Oct 2015 — Sep 2016',
				'role'    => 'PHP Developer',
				'org'     => 'Sharesource · Philippines',
				'summary' => 'Recovered and hardened hacked WordPress, Drupal, CodeIgniter and Joomla sites, and built WordPress plugins and themes.',
				'stack'   => 'wordpress · drupal · joomla · security',
			),
			array(
				'dates'   => 'Jun 2013 — Jun 2018',
				'role'    => 'Game Hardware / Software Engineer',
				'org'     => 'ABS-CBN · Davao, Philippines',
				'summary' => 'Microcontroller programming, logic-circuit design and game software upgrades (VB 6.0 to .NET), integrating software with circuitry, sensors and stage lighting.',
				'stack'   => 'microc · .net · proteus · flash',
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
