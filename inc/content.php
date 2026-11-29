<?php
/**
 * Front-page copy. Edit the arrays below, or filter them from a child theme or plugin:
 *
 *     add_filter( 'voyage_content_cases', function ( $cases ) { ... return $cases; } );
 *
 * Text wrapped in {braces} renders in the accent colour (titles and stat values).
 * Card icons are names from voyage_icon() in functions.php (plug, cart, server, workflow, sparkles, shield, quote).
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get one block of front-page content.
 *
 * @param string $key nav|hero|stats|stack|sections|expertise|experience|project|cases|testimonials.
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
		),

		'hero'           => array(
			'prompt'      => '~/nexs-origin',
			'command'     => 'whoami',
			'title'       => 'I engineer {PHP, WordPress & AI} systems businesses run on every day.',
			'lede'        => 'Over a decade of custom plugins and themes, WooCommerce, Laravel backends, API integrations and AI workflow automation — shipped and maintained in production.',
			'primary'     => 'Start a project',
			'secondary'   => 'View projects',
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
				'eyebrow' => '03 — projects',
				'title'   => "Projects I've worked on",
				'intro'   => 'The problem, the build, and what changed.',
			),
			'testimonials'   => array(
				'eyebrow' => '04 — testimonials',
				'title'   => 'Clients & colleagues',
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

		// Featured project above the cards, with a screenshot gallery. Set to an empty array to hide it.
		// shots[].image: theme-relative path, attachment ID or URL; shots[].thumb: optional small version for the strip.
		'project'        => array(
			'badge'      => 'featured',
			'meta'       => 'wordpress plugin · ai · 2026',
			'status'     => 'live',
			'title'      => 'Nexs AI Chatbot for Booking',
			'summary'    => 'A WordPress plugin that puts an AI booking assistant on any site. Visitors chat, ask questions from a knowledge base and book appointments — while the plugin, not the model, decides which actions actually run.',
			'tags'       => array( 'PHP', 'WordPress', 'REST API', 'React', 'Groq', 'OpenAI', 'Claude', 'Gemini', 'Ollama', 'Google Calendar' ),
			'highlights' => array(
				array( 'title' => 'Bring-your-own-key AI', 'text' => 'six LLM providers, switchable without touching booking setup.' ),
				array( 'title' => 'Guarded tool calling', 'text' => 'seven booking tools, each validated server-side before it runs.' ),
				array( 'title' => 'Built-in calendar or Google', 'text' => 'real availability, buffers, notice rules and OTP-verified changes.' ),
				array( 'title' => 'Full observability', 'text' => 'transcripts, tool traces, token usage and a booking funnel.' ),
			),
			'shots'      => array(
				array(
					'image'  => 'assets/images/nexs-ai/overview.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/overview.jpg',
					'group'  => 'Dashboard',
					'title'  => 'Overview',
					'desc'   => 'A morning snapshot of how the assistant is performing — conversations, confirmed bookings, conversion rate and live status, over 7, 30 or 90 days.',
					'points' => array(
						'Conversations vs. bookings chart by day',
						'Connection health for the AI provider and calendar',
						'Upcoming appointments, recent chats, tool success rate and LLM latency',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/activity.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/activity.jpg',
					'group'  => 'Dashboard',
					'title'  => 'Conversations & bookings',
					'desc'   => 'Every chat in one inbox, with the full transcript, what the assistant did, and the appointment that resulted.',
					'points' => array(
						'Filter by Booked, Collecting, Handoff, Failed or test chats',
						'Toggle tool-call traces inline with the transcript',
						'Customer panel with booking state and one-click GDPR export',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/analytics.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/analytics.jpg',
					'group'  => 'Dashboard',
					'title'  => 'Logs & analytics',
					'desc'   => 'Operational health at a glance, with plain-English explanations when something goes wrong.',
					'points' => array(
						'LLM requests, tool executions, API errors, failed bookings and tokens',
						'Response time, conversation funnel and token usage by model',
						'Filterable event log — sandbox activity is kept out',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/calendar.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/calendar.jpg',
					'group'  => 'Dashboard',
					'title'  => 'Appointments calendar',
					'desc'   => 'Every appointment the assistant books lands in a built-in WordPress calendar, colour-coded by service.',
					'points' => array(
						'Month and week views with a service legend',
						'Upcoming, pending, past and cancelled lists with booking references',
						'Booked slots are blocked for other visitors automatically',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/ai-model.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/ai-model.jpg',
					'group'  => 'Assistant',
					'title'  => 'AI model',
					'desc'   => 'Bring your own API key. The model writes replies and requests tools — the plugin decides what actually runs.',
					'points' => array(
						'Groq, Gemini, Ollama, OpenAI, Claude and DeepSeek',
						'Model tiers with capability badges: tool calling, structured output, streaming, reasoning',
						'Encrypted key storage, connection and tool-calling tests, fallback behaviour',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/conversation.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/conversation.jpg',
					'group'  => 'Assistant',
					'title'  => 'Conversation design',
					'desc'   => 'Shape how the assistant talks, what it collects and when it hands off to a person — with a live widget preview.',
					'points' => array(
						'Name, greeting, tone presets and a variable-aware system prompt',
						'Required customer fields, confirmation emails and fallback replies',
						'Human handoff by trigger phrase, farewell rules and transcript retention',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/variables.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/variables.jpg',
					'group'  => 'Assistant',
					'title'  => 'Variables',
					'desc'   => 'Typed, structured memory the assistant carries through a conversation and reuses in prompts and tool calls.',
					'points' => array(
						'System, customer and booking scopes with clear sources',
						'Per-variable control over what the AI can see and set',
						'Resolved-context preview with sensitive values redacted',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/faq.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/faq.jpg',
					'group'  => 'Knowledge base',
					'title'  => 'FAQs',
					'desc'   => 'Curated answers the assistant can quote — informing replies without ever overriding booking rules.',
					'points' => array(
						'Categorised FAQs with search and filters',
						'Enable or disable individual answers',
						'Usage count shows which answers actually get used',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/documents.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/documents.jpg',
					'group'  => 'Knowledge base',
					'title'  => 'Documents & sources',
					'desc'   => 'Upload price lists, policies and service guides so the assistant can answer from your own material.',
					'points' => array(
						'PDF, DOCX, TXT and Markdown uploads',
						'Source list with per-document management',
						'Website-content indexing planned as an add-on',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/retrieval.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/retrieval.jpg',
					'group'  => 'Knowledge base',
					'title'  => 'Retrieval test',
					'desc'   => 'Ask a question a visitor might ask and see exactly which FAQs and passages the assistant would use.',
					'points' => array(
						'Tune passages per answer',
						'Minimum relevance threshold — below it, the assistant says it doesn’t know',
						'Selectable search method',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/tools.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/tools.jpg',
					'group'  => 'Tools',
					'title'  => 'Tools & functions',
					'desc'   => 'The actions the AI can request mid-conversation. Every request is validated, and only enabled, approved tools run.',
					'points' => array(
						'Seven built-in tools: services, details, open times, book, look up, reschedule, cancel',
						'Read-only vs. changes-bookings labels on every tool',
						'Rules set in plain fields — no code or JSON schema editing',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/integrations.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/integrations.jpg',
					'group'  => 'Booking',
					'title'  => 'Calendar & integrations',
					'desc'   => 'The booking provider is decoupled from the AI provider, so either can change without reconfiguring the other.',
					'points' => array(
						'Built-in calendar or Google Calendar with busy-time sync',
						'API connections so custom tools can call a CRM',
						'HTTPS-only, private-network blocking and server-side encrypted credentials',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/hours.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/hours.jpg',
					'group'  => 'Booking',
					'title'  => 'Hours & services',
					'desc'   => 'The rules that decide which slots exist — the AI can only offer times that pass them and are free.',
					'points' => array(
						'Visual weekly hours with split shifts',
						'Services with duration, buffer and price',
						'Notice, horizon, timezone, OTP-verified changes and optional staff approval',
					),
				),
				array(
					'image'  => 'assets/images/nexs-ai/widget.jpg',
					'thumb'  => 'assets/images/nexs-ai/thumbs/widget.jpg',
					'group'  => 'Booking',
					'title'  => 'Widget designer',
					'desc'   => 'A full-screen editor for the chat widget with an interactive desktop and mobile preview.',
					'points' => array(
						'Brand colour, avatar, launcher icon, size, position and theme',
						'Visibility rules: pages, mobile, auto-open, business hours only',
						'Shortcode for embedding the chat inline in any page or post',
					),
				),
			),
		),

		// Case-study cards, styled like the expertise cards. icon: see voyage_icon(); stack: the mono line at the bottom.
		'cases'          => array(
			array(
				'icon'     => 'cart',
				'category' => 'woocommerce',
				'year'     => '2025',
				'title'    => 'Subscription store migration for a D2C coffee brand',
				'summary'  => 'Moved failing legacy subscriptions to WooCommerce Subscriptions with a custom renewal-retry plugin and Stripe webhooks — zero-downtime cutover.',
				'stack'    => array( 'woocommerce', 'stripe', 'custom plugin' ),
			),
			array(
				'icon'     => 'sparkles',
				'category' => 'ai automation',
				'year'     => '2025',
				'title'    => 'Inbound lead triage with an LLM pipeline',
				'summary'  => 'A Laravel service that classifies, enriches and routes leads into the CRM with drafted replies — removing hours of weekly manual triage.',
				'stack'    => array( 'laravel', 'openai', 'hubspot' ),
			),
			array(
				'icon'     => 'plug',
				'category' => 'wordpress plugin',
				'year'     => '2024',
				'title'    => 'Booking & ERP sync for a multi-site clinic group',
				'summary'  => 'A multisite plugin with two-way ERP sync, queued retries and an audit log — one source of truth across every location.',
				'stack'    => array( 'multisite', 'rest-api', 'action scheduler' ),
			),
		),

		// Quote cards, styled like the expertise cards. source: the pill in the top-right corner.
		'testimonials'   => array(
			array(
				'quote'  => "Our checkout had been fragile for years. Nexs Origin rebuilt it in weeks — and it simply hasn't broken since.",
				'name'   => 'Client name',
				'title'  => 'Founder, Company',
				'source' => 'client review',
			),
			array(
				'quote'  => 'The developer you want on a production system — careful, communicative, and fast when something is on fire.',
				'name'   => 'Colleague name',
				'title'  => 'Engineering Lead, Company',
				'source' => 'linkedin',
			),
			array(
				'quote'  => 'The AI workflow paid for itself in the first month. Clear scoping, clean handover, zero surprises.',
				'name'   => 'Client name',
				'title'  => 'Operations Director, Company',
				'source' => 'client review',
			),
		),
	);
}
