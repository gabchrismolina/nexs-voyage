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
 * @param string $key nav|hero|stack|sections|project_filters|expertise|experience|projects|reviews|completed_jobs|agents_cta|cv|nexs_ai|ereseller_hub|login_authenticator|donations|downloads|ga_dashboard|donate.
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

		// Section id => menu label. Used when no Primary menu is assigned. (The about section's id is "origin".)
		'nav'            => array(
			'origin'         => __( 'Origin', 'nexs-voyage' ),
			'expertise'      => __( 'Expertise', 'nexs-voyage' ),
			'experience'     => __( 'Experience', 'nexs-voyage' ),
			'projects'       => __( 'Projects', 'nexs-voyage' ),
			'reviews'        => __( 'Reviews', 'nexs-voyage' ),
			'agents'         => __( 'Agents', 'nexs-voyage' ),
		),

		'hero'           => array(
			'prompt'      => '~/nexs-origin',
			'command'     => 'whoami',
			// Typed out under the command: name in full colour, then the role.
			'name'        => 'Gabriel Molina',
			'role'        => 'AI Senior Software Engineer',
			'title'       => 'I engineer {PHP systems} and automate {AI workflows} that businesses run on every day.',
			'lede'        => '10+ years building and maintaining production systems: custom PHP applications and Laravel backends, third-party API integrations, LLM-driven AI workflow automation, and WordPress plugins and themes alongside WooCommerce and Magento 2 stores.',
			'primary'     => 'Download CV', // Opens the CV page, whose "Save as PDF" downloads the PDF (see voyage_cv_url()); hidden when there is none.
			'secondary'   => 'View projects',
		),

		// Scrolling strip under the hero.
		'stack'          => array( 'php 8.3', 'laravel', 'wordpress', 'woocommerce', 'gutenberg', 'rest apis', 'livewire', 'mysql', 'redis', 'stripe', 'openai', 'claude', 'n8n', 'docker', 'ci/cd' ),

		// About: the first paragraph is the lead (full ink), the rest are muted.
		'about'          => array(
			"I'm an AI Senior Software Engineer in Davao, Philippines, working as Nexs Origin, with 10+ years of building and running production systems. My focus is AI workflow automation: voice agents and LLM tool-calling pipelines on LangChain and LangGraph, wired into the CRMs, telephony, calendars and internal systems a business already uses. Underneath is a PHP core: custom Laravel applications, API integrations, and e-commerce on Magento and WooCommerce. On the application side I work with Node.js (WebSockets), TypeScript and React.js, and use Python for scripting. I also build WordPress plugins and themes.",
			"I leverage AI throughout my whole development workflow. I begin by orchestrating the infrastructure, filesystem architecture and database schema, then move on to implementation and QA testing. I also manage the infrastructure for the systems I build: Linux servers, DNS and domains, SSL/TLS certificates, caching layers and CI/CD pipelines, configured to fit what each project needs in production.",
		),

		'sections'       => array(
			'about'          => array(
				'eyebrow' => '01 - origin',
				'title'   => "Hi, I'm Gabriel",
				'intro'   => 'AI Senior Software Engineer based in Davao, Philippines.',
			),
			'expertise'      => array(
				'eyebrow' => '02 - expertise',
				'title'   => 'What I build',
				'intro'   => 'Production-grade AI workflow automation, Laravel applications and WordPress plugins, wired into the services a business already depends on.',
			),
			'experience'     => array(
				'eyebrow' => '03 - experience',
				'title'   => "Where I've shipped",
				'intro'   => 'A decade across WordPress, Magento and Laravel — from agency e‑commerce to AI automation.',
			),
			'projects'       => array(
				'eyebrow' => '04 - projects',
				'title'   => "Projects I've worked on",
				'intro'   => 'The problem, the build, and what changed.',
			),
			'reviews'        => array(
				'eyebrow' => '05 - reviews',
				'title'   => 'What clients & teams say',
				'intro'   => 'Feedback from the clients and teams I’ve shipped with.',
			),
			'agents'         => array(
				'eyebrow' => '06 - agents',
				'title'   => 'Agents at work',
				'intro'   => 'Live view of my nexs-agentic stack: a lead agent plans each request, then a researcher, a designer, a Web App Builder, a Mobile App Builder and a tester take the steps.',
			),
		),

		// Panel at the end of the Agents section. Its button opens the Nexs AI chatbot (the plugin's own launcher, see assets/js/voyage.js),
		// or an email with 'subject' to the Voyage → General address when the chatbot isn't on the page.
		'agents_cta'     => array(
			'label'   => 'build one with me',
			'title'   => 'Need an agent pipeline like this?',
			'text'    => 'Want a team of AI agents that plans and finishes work for your business? Let\'s talk about what you would like to automate.',
			'button'  => 'Schedule an appointment',
			'subject' => 'An agent pipeline for my business',
		),

		// Completed jobs, under the Agents card (not a numbered section, no nav entry): requests the nexs-agentic
		// workers finished, by job number, each linking to its landing page. Filtered with project_filters by 'kind'.
		// agent: the agent that ran the request (lead, researcher, designer, developer, tester). The description is the
		// hero lede of its landing page's content (landing: a content key such as login_authenticator), unless 'desc' is set.
		// Without 'url', 'template' links to the published page using that page template (no link while there is none).
		'completed_jobs' => array(
			'label' => 'completed jobs',
			'title' => 'Finished and shipped',
			'intro' => 'Jobs the agents have completed, each with its landing page.',
			'link'  => 'View landing page →',
			'items' => array(
				array(
					'id'      => 48,
					'agent'   => 'lead',
					'kind'    => 'WordPress plugin',
					'title'   => 'Nexs - Login Authenticator',
					'landing' => 'login_authenticator',
					'url'     => 'https://nexsorigin.com/nexs-login-authenticator-wordpress-plugin/',
				),
				array(
					'id'      => 52,
					'agent'   => 'lead',
					'kind'    => 'WordPress plugin',
					'title'   => 'Nexs - Donations',
					'landing' => 'donations',
					'url'     => 'https://nexsorigin.com/nexs-donations-wordpress-plugin/',
				),
				array(
					'id'      => 58,
					'agent'   => 'lead',
					'kind'    => 'WordPress plugin',
					'title'   => 'Nexs - Downloads',
					'landing' => 'downloads',
					'url'     => 'https://nexsorigin.com/nexs-downloads-wordpress-plugin/',
				),
				array(
					'id'       => 65,
					'agent'    => 'lead',
					'kind'     => 'WordPress plugin',
					'title'    => 'Nexs - GA Dashboard',
					'landing'  => 'ga_dashboard',
					'desc'     => 'See your Google Analytics dashboard inside WordPress. Open it from the admin and check your site’s numbers without leaving your site.',
					// No live page yet: links to the published page using this template, once there is one.
					'template' => 'page-templates/ga-dashboard.php',
				),
				array(
					'id'       => 71,
					'agent'    => 'lead',
					'kind'     => 'macOS app',
					'title'    => 'Nexs - AI Usage Tracker',
					'landing'  => 'ai_usage',
					// No live page yet: links to the published page using this template, once there is one.
					'template' => 'page-templates/ai-usage-tracker.php',
				),
			),
		),

		// Filter buttons above the projects. A project matches when its 'kind' is in 'kinds'; no 'kinds' = show all.
		'project_filters' => array(
			array( 'key' => 'all', 'label' => __( 'All', 'nexs-voyage' ) ),
			array( 'key' => 'ai', 'label' => __( 'Automation', 'nexs-voyage' ), 'kinds' => array( 'AI workflow automation', 'Workflow automation' ) ),
			array( 'key' => 'wp', 'label' => __( 'WordPress plugins', 'nexs-voyage' ), 'kinds' => array( 'WordPress plugin' ) ),
			array( 'key' => 'macos', 'label' => __( 'macOS apps', 'nexs-voyage' ), 'kinds' => array( 'macOS app' ) ),
			array( 'key' => 'magento', 'label' => __( 'Magento stores', 'nexs-voyage' ), 'kinds' => array( 'Magento 2 store' ) ),
			array( 'key' => 'hubspot', 'label' => __( 'HubSpot websites', 'nexs-voyage' ), 'kinds' => array( 'HubSpot website' ) ),
		),

		// icon: plug|cart|store|server|workflow|sparkles|shield|terminal. featured: true for a highlighted card, or a string to also show it as a badge.
		'expertise'      => array(
			array(
				'icon'     => 'sparkles',
				'title'    => 'AI workflow automation',
				'body'     => 'LLM pipelines that classify, draft, enrich and route — replacing repetitive steps inside your existing tools.',
				'stack'    => array( 'openai', 'claude', 'n8n' ),
				'featured' => true,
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
				'icon'  => 'store',
				'title' => 'Magento 2 stores',
				'body'  => 'Custom modules, theme work and Magento 1 to 2 migrations for large retail catalogs, with search, caching and API integrations built for scale.',
				'stack' => array( 'modules', 'migrations', 'graphql', 'varnish' ),
			),
			array(
				'icon'  => 'cart',
				'title' => 'WooCommerce solutions',
				'body'  => "Custom checkouts, gateways, subscriptions and order automation for stores that can't go down.",
				'stack' => array( 'payments', 'subscriptions', 'hooks' ),
			),
			array(
				'icon'  => 'plug',
				'title' => 'WordPress Plugin',
				'body'  => 'Custom plugins that extend WordPress cleanly — admin tools, custom post types, Gutenberg blocks and integrations, built to core coding standards.',
				'stack' => array( 'gutenberg', 'acf', 'rest-api', 'multisite' ),
			),
			array(
				'icon'  => 'shield',
				'title' => 'Production maintenance',
				'body'  => 'Upgrades, performance tuning, security hardening and fast fixes for systems used every day.',
				'stack' => array( 'performance', 'security', 'ci/cd' ),
			),
			array(
				'icon'  => 'terminal',
				'title' => 'Linux server management',
				'body'  => 'Servers set up and run end to end — provisioning, DNS and domains, SSL/TLS certificates, caching layers and CI/CD pipelines.',
				'stack' => array( 'linux', 'dns', 'ssl/tls', 'caching' ),
			),
		),

		// A role whose dates end in "Present" gets the glowing "current" dot. points: bullet list; skills: optional chips under a divider.
		'experience'     => array(
			array(
				'dates'  => 'Aug 2024 — Dec 2026',
				'role'   => 'Software Engineer',
				'org'    => 'Pronexis · United States',
				'points' => array(
					'Built AI-powered workflow automation for inbound BPO operations using ConnexAI, Vapi and Laravel, enabling intelligent routing and backend AI processing.',
					'Built real-time voice AI agents on Twilio ConversationRelay and Twilio APIs, using Node.js WebSocket servers with Deepgram Flux speech recognition and ElevenLabs voices.',
					'Orchestrated LLM workflows and tool-calling with LangChain and LangGraph through AI endpoints that process AI-driven workflows.',
					'Integrated Google Calendar, ServiceMinder, ServiceTitan, Housecall Pro and GoHighLevel into AI workflows.',
					'Migration of legacy native PHP applications to Laravel, with REST APIs and backend services consumed by Next.js and React.js frontends.',
					'Custom business modules and enterprise system enhancements, plus performance optimization, debugging and production maintenance.',
				),
				'skills' => array( 'PHP', 'Laravel', 'NodeJS', 'WebSockets', 'TypeScript', 'REST API', 'ReactJS', 'NextJS', 'Tailwind', 'Bootstrap', 'CSS', 'jQuery', 'Vanilla JavaScript', 'HTML', 'Twilio Services', 'Twilio ConversationRelay', 'ConnexAI Athena', 'Vapi AI', 'LangChain', 'LangGraph', 'Zapier', 'n8n', 'Deepgram Flux', 'ElevenLabs', 'Google Calendar', 'ServiceMinder', 'ServiceTitan', 'Housecall Pro', 'GoHighLevel', 'MySQL', 'AI Assistants (Codex, Claude, Junie)', 'Git' ),
			),
			array(
				'dates'  => 'Nov 2019 — Dec 2026',
				'role'   => 'Senior PHP | WordPress Plugin Developer',
				'org'    => 'WP Salad - Tickera · Srbija',
				'points' => array(
					'Ownership of the development, maintenance, and ongoing evolution of Tickera, a WordPress event ticketing platform, including its add-on ecosystem.',
					'Designed and developed advanced ticketing features and add-ons, including interactive seating charts, ticket template/design tools, Gutenberg blocks, barcode scanning and validation, serial ticket codes, and custom checkout forms and fields.',
					'Built and maintained integrations with WooCommerce, Mailchimp, Firebase, and 15+ international payment gateways, including Stripe, PayPal, Authorize.Net, Braintree, PayU, and 2Checkout.',
					'Troubleshot and resolved complex issues across the plugin and its integrations, ensuring stability and compatibility with evolving WordPress and WooCommerce environments.',
				),
				'skills' => array( 'PHP', 'WordPress', 'REST API', 'MySQL', 'Vanilla JavaScript', 'NodeJS', 'ReactJS', 'jQuery', 'Redux', 'CSS', 'Bootstrap', 'Tailwind', 'HTML', 'AI Assistants (Claude, Codex, Junie)', 'Postman', 'Git' ),
			),
			array(
				'dates'  => 'Sep 2016 — Aug 2024',
				'role'   => 'Full Stack PHP Developer',
				'org'    => 'Freelance',
				'points' => array(
					'Full stack PHP web development not limited to e-commerce websites using Magento, WordPress WooCommerce, Laravel, HubSpot websites, Joomla CMS, Drupal, system integration and automation.',
					'Data migration such as Magento 1.9x to 2.x and WordPress custom post types.',
					'System development using Laravel Framework, Backpack, AdminLTE, Vue.js.',
					'DevOps for any Linux-based servers.',
				),
				'skills' => array( 'PHP', 'Python', 'Magento', 'Laravel', 'WooCommerce', 'HubSpot', 'Joomla', 'Drupal', 'React Native', 'ReactJS', 'VueJS', 'NodeJS', 'TypeScript', 'Knockout JS', 'jQuery', 'REST API', 'MySQL', 'Vanilla JavaScript', 'Redux', 'CSS', 'HTML', 'AI Workflows', 'Zapier', 'n8n', 'AWS', 'Docker', 'CI/CD' ),
			),
			array(
				'dates'  => 'Feb 2019 — Aug 2019',
				'role'   => 'Ecommerce Web Development Team Lead',
				'org'    => 'Crylls Inc. · Davao, Philippines',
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
				'org'    => 'Crylls Inc. · Davao, Philippines',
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
				'org'    => 'Sharesource Pty Ltd · Davao, Philippines',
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
				'org'    => 'Sharesource Pty Ltd · Davao, Philippines',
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
				'org'    => 'Sharesource Pty Ltd · Davao, Philippines',
				'points' => array(
					'Database management, maintaining customer and lead records in Zoho CRM and Salesforce CRM.',
					'Liaising.',
					'Lead generation, sourcing and tracking leads through Zoho CRM and Salesforce CRM, with email campaigns in Mailchimp.',
					'Company\'s WordPress website maintenance.',
					'Basic computer network design and implementation.',
					'Data entries.',
				),
			),
			array(
				'dates'  => 'Jun 2013 — Jun 2018',
				'role'   => 'Game Hardware / Software Engineer',
				'org'    => 'ABS-CBN · Davao, Philippines',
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
				'org'    => 'Baarde\'s Learning Center · Davao, Philippines',
				'points' => array(
					'Subjects: Geometry and Chemistry.',
				),
			),
		),

		// Featured projects, each with a screenshot gallery. Remove an entry to hide it.
		// key: unique slug used for element IDs; kind: the solid badge; meta: the outlined badge.
		// note: optional line under the summary, e.g. why there is no live link.
		// site + site_label: a reference link after the summary; landing (+ landing_slug): the link is the published
		// page using that page template, or else the published page with that slug (skipped if neither exists);
		// site_break: put the link on its own line.
		// shots[].image: theme-relative path, attachment ID or URL.
		'projects'       => array(
			array(
				'key'        => 'voiceai',
				'kind'       => 'AI workflow automation',
				'meta'       => 'voice ai · bpo · 2026',
				'title'      => 'Inbound AI Voice Agent for BPO — ConnexAI',
				'note'       => 'Live project URL withheld due to a non-disclosure agreement (NDA)',
				'summary'    => 'Inbound call automation for a BPO handling many home-service brands. Every brand’s calls reach an AI agent that books appointments, answers from configured FAQs and knowledge-base documents, and escalates to a live agent — built on ConnexAI’s drag-and-drop CRM workflows, with every call tracked in its dashboard.',
				'tags'       => array( 'ConnexAI', 'Athena AI Agent', 'Drag-and-drop workflows', 'CRM', 'Laravel API', 'PHP', 'Google Calendar', 'GoHighLevel', 'Service Minder', 'Google Address Validation' ),
				'highlights' => array(
					array( 'title' => 'Drag-and-drop journeys', 'text' => 'booking, cancellation, rescheduling and out-of-coverage flows per brand.' ),
					array( 'title' => 'FAQ & knowledge base', 'text' => 'Athena answers from each brand’s configured FAQs and documents.' ),
					array( 'title' => 'Live-agent escalation', 'text' => 'transfers to a person or queue, with every outcome dispositioned in the CRM.' ),
					array( 'title' => 'Laravel API backend', 'text' => 'endpoints for calendar availability, booking to Google Calendar, GoHighLevel and Service Minder, saving contacts and Google address validation.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/voice-ai/call-flow.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'The path of a call',
						'desc'   => 'Every brand’s calls enter one shared workflow, reach the brand’s Athena agent and end in a dispositioned outcome in the CRM.',
						'points' => array(
							'The voice workflow looks up the caller and routes to the brand’s agent',
							'The agent answers from FAQs and documents, runs journeys or hands off to a live agent',
							'A Laravel API handles calendars, bookings and contacts; outcomes land in call history',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/agent-journey.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Brand agent journey',
						'desc'   => 'Each brand gets its own Athena agent and main journey — instructions, reusable tools and actions wired into one drag-and-drop flow.',
						'points' => array(
							'Per-brand agent persona and receptionist role',
							'Reusable tools: capture_contact, lead_questions, tool_trigger',
							'Actions such as transfer_to_human and not_interested',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/main-flow.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Main call flow',
						'desc'   => 'The routing behind every inbound call, from caller lookup to the outcome it ends on.',
						'points' => array(
							'Updates the conversation topic and checks for an active appointment first',
							'Agent intents branch to calendar lookup, out-of-service, bot detection and not-interested',
							'Every path ends on a tagged result for reporting',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/appointment-booking.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Appointment booking journey',
						'desc'   => 'The journey that finds an open slot and books it, with fallbacks when the requested time isn’t available.',
						'points' => array(
							'Checks availability for the requested date through the booking API',
							'Offers alternative times, or hands off to a person when something goes wrong',
							'Confirms the booking and tags the result',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/questions-intake.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Questions intake journey',
						'desc'   => 'The agent asks the brand’s intake questions, saves the answers to the contact and falls back to a person if something fails.',
						'points' => array(
							'Agent with Transfer To Human and Questions Answered intents',
							'Answers posted to the contact, then saved on the record',
							'Any error is tagged and transferred to a human',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/escalation.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Human agent escalation',
						'desc'   => 'When a caller clearly asks for a person, the journey checks for an available live agent before transferring.',
						'points' => array(
							'Triggers only on an explicit request to speak to a human',
							'Checks live agent availability before the hand-off',
							'Transfers to the agent, or to the queue when none is free',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/out-of-coverage.jpg',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Out-of-coverage handling',
						'desc'   => 'When the address falls outside the service area, Athena offers a live agent instead of a dead end.',
						'points' => array(
							'Validated address and ZIP drive the coverage branch',
							'Transfers or ends politely based on the caller’s choice',
							'Result tags record why the call ended',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/testing-recap.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Booking recap test',
						'desc'   => 'The test console runs the flow end to end and finishes with a recap the caller can correct.',
						'points' => array(
							'Service, date, time and validated address read back',
							'SMS preference recorded',
							'Contact updated in the CRM',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/call-history.jpg',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Call history dashboard',
						'desc'   => 'The CRM dashboard tracks every conversation per brand — results, journeys and durations.',
						'points' => array(
							'Top results and journeys by share of calls',
							'Conversation log with result and timestamps',
							'Filter by brand and environment',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/overall-workflow.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Voice automation workflow',
						'desc'   => 'The production workflow behind the voice agent: every brand’s inbound line enters one flow that finds the contact, routes to the right brand agent and records how the call ended.',
						'points' => array(
							'Inbound numbers for each brand feed a shared call flow',
							'Caller lookup in the CRM, then routing to the brand’s Athena agent',
							'Call outcomes and tags recorded back in the CRM',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/disposition.png',
						'group'  => 'ConnexAI · Athena',
						'title'  => 'Disposition workflow',
						'desc'   => 'After each call, the outcome is dispositioned and synced back to the CRM automatically.',
						'points' => array(
							'Success, reschedule, cancellation, voicemail and not-interested branches',
							'Transcript and conversation messages saved to the contact',
							'SMS follow-ups and CRM updates per outcome',
						),
					),
				),
			),
			array(
				'key'        => 'twilio',
				'kind'       => 'AI workflow automation',
				'meta'       => 'voice ai · custom build · 2026',
				'title'      => 'Inbound AI Voice Agent for BPO — Twilio',
				'note'       => 'Live project URL withheld due to a non-disclosure agreement (NDA)',
				'summary'    => 'An inbound AI voice agent for BPO calls, built from scratch for the same home-service brands. Twilio ConversationRelay streams each call to a Node WebSocket server, where LangChain and LangGraph drive the LLM and its tools — backed by Laravel runtime endpoints — to book appointments, answer questions and hand off to a live agent.',
				'tags'       => array( 'Twilio ConversationRelay', 'Node.js', 'WebSockets', 'LangChain', 'LangGraph', 'Claude', 'Deepgram Flux', 'ElevenLabs', 'Laravel runtime endpoints', 'PHP', 'Google Calendar', 'Google Address Validation' ),
				'highlights' => array(
					array( 'title' => 'Custom voice stack', 'text' => 'a Node WebSocket server connecting Twilio calls to the LLM in real time.' ),
					array( 'title' => 'LangChain & LangGraph', 'text' => 'agent graph handling conversation state, tools and booking steps.' ),
					array( 'title' => 'Real-time speech', 'text' => 'Deepgram Flux speech-to-text and ElevenLabs text-to-speech through ConversationRelay.' ),
					array( 'title' => 'Laravel runtime endpoints', 'text' => 'agent tools call runtime endpoints that reuse the Laravel API’s methods to check availability, book to Google Calendar and save contact details.' ),
					array( 'title' => 'Operator visibility', 'text' => 'live turns, tool calls, latency and per-call cost, plus per-brand agent setup.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/voice-ai/twilio-call-flow.png',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'The path of a call',
						'desc'   => 'Three systems, one conversation: Twilio handles speech, the voice service runs the conversation with Claude, and the business platform owns the agents, tools and customer data.',
						'points' => array(
							'Node.js and TypeScript voice service with one WebSocket per call and a LangGraph turn loop',
							'Laravel business platform answers only HMAC-signed requests',
							'Operator console fed by a live call feed',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/twilio-tools.png',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Twelve tools, in call order',
						'desc'   => 'The agent’s tools in the order a call uses them, each configurable per brand.',
						'points' => array(
							'Contact lookup and capture, address and ZIP validation',
							'Availability check, appointment booking and intake questions',
							'Hand-off to a live team member, or a clean end of call',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/operator-live-monitor.png',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Operator live monitor',
						'desc'   => 'Watch a call as it happens, or open an ended one to see what the agent said, did and collected.',
						'points' => array(
							'Call list with live, ended and error filters',
							'AI call summary and a speech-only or full tool-call transcript',
							'Collected details tracked step by step with timestamps',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/operator-call-history.png',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Operator call history',
						'desc'   => 'Every call since the server started, with cost and latency figures for each one.',
						'points' => array(
							'Filter by real, real test, load test or errors',
							'Tokens in and out, and first-word p50 and p95 latency',
							'One-click CSV download',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/operator-load-test.png',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Load test',
						'desc'   => 'Simulated callers over WebSocket, answered by Claude, to see how many calls the agent can take at once.',
						'points' => array(
							'Choose how many calls run at once',
							'Results reported stage by stage',
							'WebSocket only, so Twilio places no calls and bills nothing',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/operator-real-call-test.png',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Real call test',
						'desc'   => 'Places real calls through Twilio between two of your numbers, using a scripted test caller.',
						'points' => array(
							'Pick the agent number, test caller, script and maximum call length',
							'Estimated billed minutes shown before the run starts',
							'Results appear as each call ends',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/call-insights.jpg',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Call insights',
						'desc'   => 'A per-call page with the recording, an AI summary, the transcript and a breakdown of where the time went.',
						'points' => array(
							'Recording player with waveform, speed control and download',
							'Speaker-labelled transcript with talk-time share',
							'Script snapshot, Twilio latency by stage and a per-turn timeline',
						),
					),
					array(
						'image'  => 'assets/images/voice-ai/calls-overview.jpg',
						'group'  => 'Twilio ConversationRelay',
						'title'  => 'Calls and dropped-call review',
						'desc'   => 'A brand-level view of every call the agent answered, with the dropped ones surfaced for follow-up.',
						'points' => array(
							'Total calls, agent-ended, dropped, bookings and average length',
							'Dropped calls listed with AI summaries to review',
							'Recording playback and a link to full insights per call',
						),
					),
				),
			),
			array(
				'key'        => 'n8n',
				'kind'       => 'Workflow automation',
				'meta'       => 'bookkeeping · n8n',
				'title'      => 'AI-Powered Drive Expense Sync',
				'note'       => 'Live project URL withheld due to a non-disclosure agreement (NDA)',
				'summary'    => 'An n8n workflow that finds invoice PDFs and images in nested Google Drive folders, reads bookkeeping data from structured filenames, and keeps a Google Sheets expense ledger in sync — without duplicates, with every write verified and logged.',
				'tags'       => array( 'n8n', 'Google Drive API', 'Google Sheets API', 'OAuth2', 'JavaScript' ),
				'highlights' => array(
					array( 'title' => 'Filename parsing', 'text' => 'company, TIN, date, invoice number and amount validated from each file name.' ),
					array( 'title' => 'Duplicate prevention', 'text' => 'TIN + invoice number matching, with optional Business Registry enrichment.' ),
					array( 'title' => 'Verified writes', 'text' => 'inserted rows are read back before a success is logged to the audit sheet.' ),
					array( 'title' => 'Safe removal sync', 'text' => 'expenses missing from Drive are deleted, with bulk-deletion safeguards and verification.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/n8n/path-of-an-invoice.png',
						'group'  => 'n8n workflow',
						'title'  => 'The path of an invoice',
						'desc'   => 'Invoices in Google Drive are read from their filenames and synced into the Google Sheets ledger, with every write read back and logged.',
						'points' => array(
							'Manual trigger scans the Receipt folder’s year and month folders',
							'New expenses are inserted; duplicates and malformed files are routed away',
							'Audit log and exception queue record every outcome',
						),
					),
					array(
						'image'  => 'assets/images/n8n/ai-invoice-scanner.png',
						'group'  => 'n8n workflow',
						'title'  => 'AI Invoice Scanner',
						'desc'   => 'A sub-workflow the main sync calls for each invoice. It downloads the file from Drive, builds a scan request, sends it to the AI scanner and parses the result.',
						'points' => array(
							'Called by the sync workflow, or run by hand with a test file',
							'Invoices that are not ready to scan skip the scanner',
							'Scan results are appended and handed back to the sync',
						),
					),
					array(
						'image'  => 'assets/images/n8n/invoice-to-spreadsheet.png',
						'group'  => 'n8n workflow',
						'title'  => 'Invoice to Spreadsheet',
						'desc'   => 'The original sync: discover invoices in Drive, parse and validate each filename, insert or skip, verify every write, and remove expenses whose invoices are gone.',
						'points' => array(
							'Year → month → invoice folder discovery in Google Drive',
							'Insert, duplicate-skip and review-exception branches',
							'Read-back verification with audit and exception logs',
						),
					),
					array(
						'image'  => 'assets/images/n8n/format-probe.png',
						'group'  => 'n8n workflow',
						'title'  => 'Expense format probe',
						'desc'   => 'A small test workflow that checks how the Google Sheets expense cells handle dates and amounts before the sync writes to them.',
						'points' => array(
							'Writes a probe value, then reads it back formatted and unformatted',
							'Clears the probe cells and verifies they are empty again',
							'Run by hand with a manual trigger',
						),
					),
					array(
						'image'  => 'assets/images/n8n/ai-scanner-workflow.png',
						'group'  => 'n8n workflow',
						'title'  => 'Invoice to Spreadsheet (AI Scanner)',
						'desc'   => 'The full sync with the AI scanner added. Invoices that need it are scanned, the results are combined with the filename data, and Drive files are renamed when needed.',
						'points' => array(
							'A “Needs AI Scan?” branch calls the AI Invoice Scanner',
							'Scanned and parsed data are combined before the duplicate check',
							'Rename planning with its own audit and exception logs',
						),
					),
				),
			),
			array(
				'key'        => 'nexs',
				'kind'       => 'WordPress plugin',
				'meta'       => 'ai · booking · 2026',
				'title'      => 'AI-Powered Appointment Booking Chatbot',
				'landing'      => 'page-templates/nexs-ai.php',
				'landing_slug' => 'nexs-ai-appointment-booking-chatbot',
				'site'         => 'https://nexsorigin.com/nexs-ai-appointment-booking-chatbot/', // Used when this site has no page with that template.
				'site_label' => 'Reference: Nexs AI – Appointment Booking Chatbot',
				'site_break' => true,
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
			array(
				'key'        => 'ereseller',
				'kind'       => 'WordPress plugin',
				'meta'       => 'e-commerce · marketplaces · 2026',
				'title'      => 'EReseller Hub',
				'landing'      => 'page-templates/ereseller-hub.php',
				'landing_slug' => 'ereseller-hub',
				'site'         => 'https://nexsorigin.com/ereseller-hub/', // Used when this site has no page with that template.
				'site_label' => 'Reference: EReseller Hub',
				'site_break' => true,
				'summary'    => 'A complete e-commerce plugin for WordPress — storefront, checkout, orders, payments and shipping built in — that also publishes products to eBay and feeds resellers, with the store as the single source of truth.',
				'tags'       => array( 'PHP', 'WordPress', 'REST API', 'JavaScript', 'eBay Sell API', 'OAuth', 'Stripe', 'PayPal', 'Webhooks' ),
				'highlights' => array(
					array( 'title' => 'Full storefront', 'text' => 'filters, variable products, wishlist, cart and a five-step checkout.' ),
					array( 'title' => 'eBay integration', 'text' => 'category mapping, item specifics, pricing rules and automatic sync.' ),
					array( 'title' => 'Payments & shipping', 'text' => 'Stripe on-site or hosted, PayPal, COD, zones and store pickup.' ),
					array( 'title' => 'Reseller datafeed', 'text' => 'scheduled JSON exports delivered by webhook or fetched as files.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/ereseller/marketplaces.jpg',
						'group'  => 'Marketplaces',
						'title'  => 'Marketplaces',
						'desc'   => 'Connect the store to external sales channels — each keeps its own settings.',
						'points' => array(
							'eBay connected, with live listing health',
							'Datafeed export for resellers',
							'Amazon, Shopee and Lazada on the roadmap',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/datafeed.jpg',
						'group'  => 'Datafeed',
						'title'  => 'Reseller datafeed',
						'desc'   => 'Map product data to a file, deliver it by webhook, or let resellers fetch it.',
						'points' => array(
							'Webhook endpoints with test delivery and response timing',
							'Optional file generation per endpoint',
							'Manual, daily, weekly or monthly schedule with JSON preview',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-overview.jpg',
						'group'  => 'eBay',
						'title'  => 'eBay overview',
						'desc'   => 'Account status, sync health and a setup checklist for the eBay channel.',
						'points' => array(
							'Active, pending, needs-attention and failed sync counts',
							'Five-step setup: account, policies, pricing, categories, auto-sync',
							'Recent listings with price, quantity and status',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-listings.jpg',
						'group'  => 'eBay',
						'title'  => 'eBay listings',
						'desc'   => 'Every store product published to eBay, with its live listing ID and sync state.',
						'points' => array(
							'Variations, price and quantity per listing',
							'Filter by listing and sync status',
							'Direct links to each eBay listing',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-categories.jpg',
						'group'  => 'eBay',
						'title'  => 'Category mapping',
						'desc'   => 'Map each store category to an eBay category once — products inherit it.',
						'points' => array(
							'Subcategories inherit their parent’s mapping',
							'Products can still override their category',
							'Filter to show only unmapped categories',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-specifics.jpg',
						'group'  => 'eBay',
						'title'  => 'Item specifics',
						'desc'   => 'Fill eBay’s per-category item specifics from product attributes, fields or fixed values.',
						'points' => array(
							'Required vs. recommended specifics clearly flagged',
							'Publishing blocked until required ones are mapped',
							'Example values previewed from a real product',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-pricing.jpg',
						'group'  => 'eBay',
						'title'  => 'Pricing rule',
						'desc'   => 'Turn store prices into eBay prices to cover fees without touching the store.',
						'points' => array(
							'Same price, percentage or fixed-amount adjustment',
							'Rounding rules such as “end in .95”',
							'Live worked example and optional per-product override',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-policies.jpg',
						'group'  => 'eBay',
						'title'  => 'Business policies',
						'desc'   => 'Default fulfilment, return and payment policies pulled from the eBay account.',
						'points' => array(
							'Refresh policies directly from eBay',
							'Plain-English summary of each policy',
							'Changes roll out to listings on the next sync',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-sync-settings.jpg',
						'group'  => 'eBay',
						'title'  => 'Sync settings',
						'desc'   => 'The store is the source of truth — choose what’s pushed to eBay and when.',
						'points' => array(
							'Automatic or manual sync',
							'Toggle price, inventory, details and images',
							'Frequency, out-of-stock behaviour and automatic retries',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-sync-history.jpg',
						'group'  => 'eBay',
						'title'  => 'Sync history',
						'desc'   => 'A readable log of every change sent to eBay, grouped by day.',
						'points' => array(
							'Publish, details and image updates per product',
							'Success and in-progress states with outcomes',
							'Kept for 30 days — tokens never written to logs',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/ebay-connection.jpg',
						'group'  => 'eBay',
						'title'  => 'eBay connection',
						'desc'   => 'OAuth connection status, API health and account permissions.',
						'points' => array(
							'Account, marketplace and sandbox/production environment',
							'API response time and last successful connection',
							'Encrypted authorisation with test, reconnect and disconnect',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/shop.png',
						'group'  => 'Storefront',
						'title'  => 'Shop & filters',
						'desc'   => 'The storefront product grid, with a filter sidebar buyers can actually use.',
						'points' => array(
							'Category, price-range, rating and availability filters',
							'Sale badges, price ranges for variable products and wishlist',
							'Search by product name or SKU',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/product.jpg',
						'group'  => 'Storefront',
						'title'  => 'Product page',
						'desc'   => 'A full product page with gallery, rich description, specification table and customer ratings.',
						'points' => array(
							'Image gallery with thumbnails and sale pricing',
							'Live stock count, quantity stepper and wishlist',
							'Attribute-driven specification table and star-rating form',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/cart.png',
						'group'  => 'Storefront',
						'title'  => 'Cart',
						'desc'   => 'A clean cart with live totals and the reassurance buyers look for before checkout.',
						'points' => array(
							'Quantity changes update price and availability instantly',
							'Sale price, SKU and stock status per line',
							'Order summary with returns, buyer protection and secure-checkout notes',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/checkout.jpg',
						'group'  => 'Storefront',
						'title'  => 'Checkout',
						'desc'   => 'A five-step checkout: contact, billing, shipping method, order notes and payment.',
						'points' => array(
							'Separate shipping address and discount codes',
							'Delivery or in-store pickup with address and readiness info',
							'Live order summary and terms acceptance',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/stripe-checkout.jpg',
						'group'  => 'Storefront',
						'title'  => 'Stripe-hosted payment',
						'desc'   => 'Optional Stripe-hosted checkout for card, Apple Pay and Link payments.',
						'points' => array(
							'Buyer can choose local currency at a live rate',
							'Order number and line items carried through to Stripe',
							'Sandbox mode for safe end-to-end testing',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/analytics.jpg',
						'group'  => 'Store admin',
						'title'  => 'Analytics',
						'desc'   => 'Sales performance at a glance, with a revenue chart and a searchable transaction log.',
						'points' => array(
							'Daily sales, revenue, active customers and average order value',
							'Revenue over 30 days, last quarter or year to date, with comparison',
							'Filter transactions by status and payment method; export CSV',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/orders.jpg',
						'group'  => 'Store admin',
						'title'  => 'Order management',
						'desc'   => 'Every order in one place — track payment, review customers and manage fulfilment.',
						'points' => array(
							'Status summary: pending, completed and failed',
							'Tabs for each order status, including trash and refunds',
							'Search by order number, customer or email',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/customers.jpg',
						'group'  => 'Store admin',
						'title'  => 'Customers',
						'desc'   => 'Accounts created at checkout, with order history and lifetime spend.',
						'points' => array(
							'Verified vs. pending-verification customers',
							'Orders and total spent per customer',
							'Search by name, email or username',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/edit-product.jpg',
						'group'  => 'Store admin',
						'title'  => 'Product editor',
						'desc'   => 'A custom product-data panel built into the WordPress editor.',
						'points' => array(
							'Simple or variable products with SKU and optional fees',
							'Tabs for shipping, attributes, variations and gallery',
							'Per-product Marketplaces tab for eBay and other channels',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/reviews.jpg',
						'group'  => 'Store admin',
						'title'  => 'Product reviews',
						'desc'   => 'Moderate star ratings and written reviews from the product page.',
						'points' => array(
							'Ratings, product and customer at a glance',
							'Filter by date and product; bulk actions',
							'Native WordPress list-table experience',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/discounts.jpg',
						'group'  => 'Store admin',
						'title'  => 'Discount codes',
						'desc'   => 'Create promo codes with clear rules for value, eligibility and limits.',
						'points' => array(
							'Fixed or percentage discounts',
							'Apply to all or selected products',
							'Usage limits and expiration dates',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/settings-general.jpg',
						'group'  => 'Settings',
						'title'  => 'General settings',
						'desc'   => 'Store-wide pricing, charges, currency formatting and storefront behaviour.',
						'points' => array(
							'Discount, fee, tax and global-fee toggles',
							'Currency format with a live preview',
							'Product reviews, guest checkout and page assignment with auto-detect',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/settings-payments.jpg',
						'group'  => 'Settings',
						'title'  => 'Payment methods',
						'desc'   => 'Configure every payment option buyers can choose at checkout.',
						'points' => array(
							'Stripe on-site card form or Stripe-hosted Checkout',
							'Test mode, credentials and webhook signing secret',
							'PayPal and Cash on Delivery with custom checkout copy',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/settings-shipping.jpg',
						'group'  => 'Settings',
						'title'  => 'Shipping',
						'desc'   => 'Shipping methods, zones, in-store pickup and shipping classes.',
						'points' => array(
							'Flat-rate and free-shipping methods with thresholds',
							'Delivery estimates and zone usage per method',
							'Zones can override each method’s default rate',
						),
					),
					array(
						'image'  => 'assets/images/ereseller/settings-emails.jpg',
						'group'  => 'Settings',
						'title'  => 'Transactional emails',
						'desc'   => 'Choose which order updates to send and personalise every message.',
						'points' => array(
							'New order, processing, completed and account verification',
							'Editable subject, reply-to and message per email',
							'Click-to-insert template variables',
						),
					),
				),
			),
			array(
				'key'        => 'tickera',
				'kind'       => 'WordPress plugin',
				'meta'       => 'ticketing · seating · payments',
				'title'      => 'Event Ticketing System Plugin',
				'site'       => 'https://tickera.com/',
				'site_label' => 'Reference: tickera.com',
				'summary'    => 'A WordPress event ticketing plugin — seating maps, payment gateways, cart, checkout and PDF tickets built in, much like WooCommerce but for events — extended by a catalogue of add-ons.',
				'tags'       => array( 'PHP', 'WordPress', 'JavaScript', 'Seating charts', 'Payment gateways', 'PDF tickets', 'QR codes', 'WooCommerce integration', 'Stripe Connect' ),
				'highlights' => array(
					array( 'title' => 'Seating charts', 'text' => 'a visual builder for venue layouts and seat-by-seat selection at checkout.' ),
					array( 'title' => 'Payment gateways', 'text' => 'nineteen built in, from Stripe and PayPal to Authorize.Net and Braintree.' ),
					array( 'title' => 'Cart & checkout', 'text' => 'a complete ticket-buying flow with coupons, taxes and custom attendee fields.' ),
					array( 'title' => 'Ticket designer', 'text' => 'drag-and-drop PDF tickets with per-element settings and QR codes, assigned per ticket type.' ),
					array( 'title' => 'Add-ons', 'text' => 'a WooCommerce bridge, a barcode and QR check-in app, CSV export, custom forms and more.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/tickera/seating-chart-builder.jpg',
						'group'  => 'Seating charts',
						'title'  => 'Seating chart builder',
						'desc'   => 'A drag-and-drop editor for laying out a venue — stage, VIP tables, seat blocks and decor — with element settings in a side panel.',
						'points' => array(
							'Rows of seats, round tables and venue elements such as stage, exits and bars',
							'Titles, icon colours and background colours per element',
							'Pan and zoom canvas with a one-click preview of the final chart',
						),
					),
					array(
						'image'  => 'assets/images/tickera/seat-selection.jpg',
						'group'  => 'Seating charts',
						'title'  => 'Seat selection',
						'desc'   => 'Buyers pick seats straight from the venue map and review them in a side drawer before adding to the cart.',
						'points' => array(
							'Legend for ticket type, reserved, in cart and selected seats',
							'Selected seats listed with section, price and a remove control',
							'Add all selected seats to the cart in one step',
						),
					),
					array(
						'image'  => 'assets/images/tickera/venue-layout.jpg',
						'group'  => 'Seating charts',
						'title'  => 'Colour-coded venue map',
						'desc'   => 'A full-venue chart with colour-coded sections, VIP tables and labelled facilities, so every seat group maps to its own ticket type.',
						'points' => array(
							'Odd and even seat sections with numbered ranges',
							'VIP tables alongside the main seating blocks',
							'Stage, entrance, exit and toilet markers',
						),
					),
					array(
						'image'  => 'assets/images/tickera/payment-gateways.jpg',
						'group'  => 'Payments',
						'title'  => 'Payment gateways',
						'desc'   => 'Nineteen payment gateways are built in — enable the ones you want by clicking their icon, then configure each below.',
						'points' => array(
							'Authorize.Net, Stripe, PayPal, Braintree, Paytabs and more',
							'Free orders enabled alongside paid gateways',
							'Per-gateway API settings with sandbox and live modes',
						),
					),
					array(
						'image'  => 'assets/images/tickera/ticket-designs.jpg',
						'group'  => 'Tickets',
						'title'  => 'Ticket templates',
						'desc'   => 'A library of ticket templates, each assignable to one or more ticket types, with one marked as the default.',
						'points' => array(
							'Live preview of every template',
							'Assigned ticket-type count at a glance',
							'Edit, duplicate and delete from each card',
						),
					),
					array(
						'image'  => 'assets/images/tickera/ticket-designer.jpg',
						'group'  => 'Tickets',
						'title'  => 'Ticket designer',
						'desc'   => 'A drag-and-drop canvas for designing PDF tickets — place elements anywhere on the ticket, and each one has its own settings in the properties panel.',
						'points' => array(
							'Drag and drop elements onto the ticket and reposition them freely',
							'Every element has its own set of settings and options',
							'Ready-made templates to start from, and Open PDF to preview before saving',
						),
					),
					array(
						'image'  => 'assets/images/tickera/ticket-pdf.png',
						'group'  => 'Tickets',
						'title'  => 'Ticket PDF',
						'desc'   => 'The finished ticket as the attendee receives it — event details, ticket holder name and a QR code for scanning at the door.',
						'points' => array(
							'Dynamic event, date and attendee fields',
							'QR code with ticket code for check-in',
							'Custom layout, colours and typography',
						),
					),
					array(
						'image'  => 'assets/images/tickera/checkin-dashboard.jpg',
						'group'  => 'Check-in app',
						'title'  => 'Check-in app dashboard',
						'desc'   => 'The check-in app opens on live event stats, on desktop and on a phone, with attendees and tickets downloading in the background.',
						'points' => array(
							'Tickets sold and checked-in tickets at a glance',
							'Progress bar while attendees and tickets download',
							'Connection status shown in the sidebar',
						),
					),
					array(
						'image'  => 'assets/images/tickera/checkin-list.jpg',
						'group'  => 'Check-in app',
						'title'  => 'Check-in app attendee list',
						'desc'   => 'Door staff can browse every ticket and look up an attendee, with the same list on desktop and mobile.',
						'points' => array(
							'Ticket ID, purchase date and checked-in status per row',
							'Search box and a refresh button to re-sync',
							'Tap a ticket to open its details',
						),
					),
					array(
						'image'  => 'assets/images/tickera/checkin-scan.jpg',
						'group'  => 'Check-in app',
						'title'  => 'Barcode & QR code scanner',
						'desc'   => 'A dedicated scan screen for admitting guests — point a barcode scanner at the field on desktop, or use the camera on a phone.',
						'points' => array(
							'Barcode input field for a hardware scanner',
							'Camera shortcut for scanning on mobile',
							'One tap between stats, list and check-in',
						),
					),
				),
			),
			array(
				'key'        => 'edisons',
				'kind'       => 'Magento 2 store',
				'meta'       => 'e-commerce · retail',
				'title'      => 'Edisons',
				'site'       => 'https://edisons.com.au/',
				'site_label' => 'Reference: edisons.com.au',
				'site_break' => true,
				'summary'    => 'An e-commerce retailer specialising in machinery, tools, power equipment and outdoor equipment for residential, commercial and industrial use — originally built on Magento 1.9x, then migrated to Magento 2.',
				'tags'       => array( 'Magento 2.4', 'PHP', 'MySQL', 'Algolia Search', 'RequireJS', 'jQuery', 'Bootstrap', 'Redis / Varnish', 'REST / GraphQL', 'RabbitMQ' ),
				'highlights' => array(
					array( 'title' => 'Large catalogue', 'text' => 'layered filters, subcategory carousels and SEO content on every category.' ),
					array( 'title' => 'Promotions', 'text' => 'campaign banners, countdowns, promo codes and was/now/RRP pricing.' ),
					array( 'title' => 'Cart & checkout', 'text' => 'mini cart, postcode delivery estimates, free pickup and express PayPal.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/edisons/homepage.jpg',
						'group'  => 'Storefront',
						'title'  => 'Homepage',
						'desc'   => 'A promotion-led homepage: hero campaigns, category shortcuts, deal tiles and curated product rails.',
						'points' => array(
							'Rotating campaign banners and deal tiles',
							'Category carousel and brand strip',
							'What’s new and hot offers product rails',
						),
					),
					array(
						'image'  => 'assets/images/edisons/categories.jpg',
						'group'  => 'Navigation',
						'title'  => 'Categories menu',
						'desc'   => 'A slide-out category menu alongside a scrollable quick-link bar for the busiest departments.',
						'points' => array(
							'Icon-led top-level categories',
							'Horizontal quick links with scroll controls',
							'Campaign banner with live countdown',
						),
					),
					array(
						'image'  => 'assets/images/edisons/category-listing.jpg',
						'group'  => 'Catalogue',
						'title'  => 'Category listing',
						'desc'   => 'Category pages with layered filters, campaign badges and long-form SEO content below the grid.',
						'points' => array(
							'Filters for price, type, brand, power and cutting width',
							'Shop-by-subcategory carousel',
							'Buying guide and FAQs for search',
						),
					),
					array(
						'image'  => 'assets/images/edisons/product.jpg',
						'group'  => 'Catalogue',
						'title'  => 'Product page',
						'desc'   => 'Detailed product pages with gallery, pricing, offers, specifications, rich content and spare parts.',
						'points' => array(
							'Was, now and RRP pricing with promo codes',
							'Specifications and rich feature sections',
							'Related products, reviews and spare parts',
						),
					),
					array(
						'image'  => 'assets/images/edisons/mini-cart.jpg',
						'group'  => 'Checkout',
						'title'  => 'Mini cart',
						'desc'   => 'Adding to cart opens a review drawer so shoppers can adjust quantity or go straight to checkout.',
						'points' => array(
							'Quantity and remove controls',
							'Order total at a glance',
							'Express PayPal checkout',
						),
					),
					array(
						'image'  => 'assets/images/edisons/cart.jpg',
						'group'  => 'Checkout',
						'title'  => 'Shopping cart',
						'desc'   => 'The cart estimates delivery by postcode and offers free warehouse pickup before checkout.',
						'points' => array(
							'Postcode delivery estimate',
							'Standard delivery or free pickup',
							'GST shown in the order total',
						),
					),
					array(
						'image'  => 'assets/images/edisons/checkout.png',
						'group'  => 'Checkout',
						'title'  => 'Checkout',
						'desc'   => 'A streamlined checkout that moves from cart to shipping to payment with the order summary alongside.',
						'points' => array(
							'Delivery or pickup selection',
							'Shipping address capture',
							'Persistent order summary',
						),
					),
				),
			),
			array(
				'key'        => 'mytopia',
				'kind'       => 'Magento 2 store',
				'meta'       => 'e-commerce · retail',
				'title'      => 'Mytopia',
				'site'       => 'https://mytopia.com.au/',
				'site_label' => 'Reference: mytopia.com.au',
				'site_break' => true,
				'summary'    => 'A multi-category e-commerce retailer specialising in home, lifestyle, fitness, leisure and recreational products — originally built on Magento 1.9x, then migrated to Magento 2.',
				'tags'       => array( 'Magento 2.4', 'PHP', 'MySQL', 'Algolia Search', 'RequireJS', 'jQuery', 'Bootstrap', 'Redis / Varnish', 'REST / GraphQL', 'RabbitMQ' ),
				'highlights' => array(
					array( 'title' => 'Multi-category catalogue', 'text' => 'layered filters, subcategory shortcuts and SEO content on each category.' ),
					array( 'title' => 'Bundles & promotions', 'text' => 'add-accessory bundles, promo countdowns and was/now/RRP pricing.' ),
					array( 'title' => 'Flexible delivery', 'text' => 'postcode estimates with on-demand, courier, standard and free pickup.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/mytopia/homepage.jpg',
						'group'  => 'Storefront',
						'title'  => 'Homepage',
						'desc'   => 'A promotion-led homepage spanning home, lifestyle, fitness and leisure — campaigns, category shortcuts and curated product rails.',
						'points' => array(
							'Pick-up-and-save campaign banners',
							'Category carousel and department deal tiles',
							'What’s new and hot offers product rails',
						),
					),
					array(
						'image'  => 'assets/images/mytopia/category-listing.jpg',
						'group'  => 'Catalogue',
						'title'  => 'Category listing',
						'desc'   => 'Large category pages with layered filters, shop-by-subcategory shortcuts and SEO content below the grid.',
						'points' => array(
							'Filters for price, type, brand, power and colour',
							'Shop-by-category carousel',
							'Paginated grid with campaign badges',
						),
					),
					array(
						'image'  => 'assets/images/mytopia/product.jpg',
						'group'  => 'Catalogue',
						'title'  => 'Product page',
						'desc'   => 'Product pages with gallery, offers, bundled accessories, specifications, reviews and spare parts.',
						'points' => array(
							'Add-accessory bundles with a combined price',
							'Promo code countdown and was/now/RRP pricing',
							'Specs, reviews, spare parts and sticky add-to-cart',
						),
					),
					array(
						'image'  => 'assets/images/mytopia/cart.jpg',
						'group'  => 'Checkout',
						'title'  => 'Shopping cart',
						'desc'   => 'The cart estimates delivery by postcode across standard, on-demand, courier and pickup options.',
						'points' => array(
							'On-demand afternoon and tonight delivery',
							'Zoom2u courier and free warehouse pickup',
							'GST shown in the order total',
						),
					),
					array(
						'image'  => 'assets/images/mytopia/checkout.png',
						'group'  => 'Checkout',
						'title'  => 'Checkout',
						'desc'   => 'A streamlined checkout from cart to shipping to payment, with the order summary alongside.',
						'points' => array(
							'Next-day delivery windows or pickup',
							'Shipping address capture',
							'Persistent order summary',
						),
					),
				),
			),
			array(
				'key'        => 'sharesource',
				'kind'       => 'HubSpot website',
				'meta'       => 'corporate · workforce solutions',
				'title'      => 'Sharesource Website',
				'video'      => 'https://www.youtube.com/watch?v=6S1FI-eA548',
				'summary'    => 'A corporate service website built from scratch on HubSpot for an ethical offshoring company — showcasing global talent recruitment and remote workforce solutions, from recruitment and candidate screening to onboarding, employee management, professional development and operational support.',
				'tags'       => array( 'HubSpot CMS', 'HubL', 'Custom modules', 'HubSpot Forms', 'JavaScript', 'jQuery', 'Python', 'HTML / CSS' ),
				'highlights' => array(
					array( 'title' => 'Built from scratch', 'text' => 'theme, templates and page layouts developed on HubSpot CMS.' ),
					array( 'title' => 'Custom modules', 'text' => 'carousels, map reveal, job filters, interview stepper and tabbed forms — one per page need.' ),
					array( 'title' => 'Editor-friendly', 'text' => 'marketing can rebuild and reorder pages without touching code.' ),
				),
				'shots'      => array(
					array(
						'image'  => 'assets/images/sharesource/hero-carousel.gif',
						'group'  => 'Homepage',
						'title'  => 'Hero testimonial carousel',
						'desc'   => 'The homepage opens on a rotating carousel of client stories, each pairing a video still with a quote.',
						'points' => array(
							'Autoplaying slides with stacked card transitions',
							'Client quotes overlaid on each slide',
							'Primary call to action and B Corp badge alongside',
						),
					),
					array(
						'image'  => 'assets/images/sharesource/homepage-scroll.gif',
						'group'  => 'Homepage',
						'title'  => 'Growing pains & section fades',
						'desc'   => 'Sections fade in as visitors scroll, leading from common hiring problems to the solutions page.',
						'points' => array(
							'Scroll-triggered fade-in on each section',
							'Icon list of five workforce pain points',
							'Link through to how Sharesource solves them',
						),
					),
					array(
						'image'  => 'assets/images/sharesource/global-map.gif',
						'group'  => 'Homepage',
						'title'  => 'Global hubs map reveal',
						'desc'   => 'An impact section flows into a dark map that reveals Sharesource’s offshore hubs around the world.',
						'points' => array(
							'B Corp impact story with a link to Our Impact',
							'Animated reveal of each strategically placed hub',
							'Built as a reusable HubSpot module',
						),
					),
					array(
						'image'  => 'assets/images/sharesource/job-filters.gif',
						'group'  => 'Careers',
						'title'  => 'Job listings & filters',
						'desc'   => 'Open roles are filtered by department and location, with more loading on demand.',
						'points' => array(
							'Department and location dropdown filters',
							'Job cards showing level, location and work type',
							'Load more pagination',
						),
					),
					array(
						'image'  => 'assets/images/sharesource/interview-stepper.gif',
						'group'  => 'Careers',
						'title'  => '4-step interview process',
						'desc'   => 'An interactive stepper walks candidates through each interview stage and what to expect.',
						'points' => array(
							'Clickable steps with previous and next controls',
							'Per-step details, tips and illustration',
							'Progress dots synced to the active step',
						),
					),
					array(
						'image'  => 'assets/images/sharesource/impact-carousel.gif',
						'group'  => 'Our Impact',
						'title'  => 'Impact photo carousel',
						'desc'   => 'A coverflow-style carousel showcasing the company’s corporate social responsibility programmes.',
						'points' => array(
							'Centred active slide with stacked neighbours',
							'Caption per programme',
							'Arrow and dot navigation',
						),
					),
					array(
						'image'  => 'assets/images/sharesource/contact-tabs.gif',
						'group'  => 'Contact',
						'title'  => 'Contact form tabs',
						'desc'   => 'One contact module with separate forms for businesses and jobseekers, switched by tabs.',
						'points' => array(
							'Tabbed HubSpot forms for each audience',
							'reCAPTCHA and privacy consent',
							'Client logo wall and team photo alongside',
						),
					),
				),
			),
		),

		// Review cards. avatar: theme path, attachment ID or URL (initials show when it's missing). url: link to the original review.
		'reviews'        => array(
			array(
				'source' => 'WordPress.org · Tickera',
				'title'  => 'Superior support',
				'quote'  => 'The support I received from the representatives at Tickera (namely Igor and Gabriel) is far better than that of other plugins. You have to communicate by email, but once they get to your ticket (about a business day), they are on it! And problems are resolved quickly and efficiently. I’ll admit, there’s a good bit that I needed tweaked for my specific theme, but it was no problem for their team to handle. Tickera is now integrated beautifully with my website, and I’m sure if anything else arises in the future they’ll be there to help me out.',
				'name'   => 'tipsyhues',
				'role'   => 'Tickera user · WordPress.org review',
				'avatar' => 'assets/images/reviews/tipsyhues.png',
				'url'    => 'https://wordpress.org/support/topic/superior-support-13/',
			),
			array(
				'source' => 'LinkedIn · Sharesource',
				'title'  => 'Incredible and patient developer',
				'quote'  => 'Beyond thrilled to finally launch Sharesource’s new website! This project has been a true labor of love, and I couldn’t be happier to have worked on it alongside the amazing Uyen (Karen) Pham, Belinda Vesey-Brown, Lois Shuttleworth and our incredible and patient developer, Gabriel Molina.',
				'name'   => 'Janna Romano',
				'role'   => 'Marketing Consultant · Sharesource',
				'avatar' => 'assets/images/reviews/janna-romano.png',
				'url'    => 'https://www.linkedin.com/feed/update/urn:li:ugcPost:7077462287799762944/',
			),
			array(
				'source' => 'LinkedIn · Recommendation',
				'title'  => 'Talented, adaptable and forward-thinking',
				'quote'  => 'I had the pleasure of working with Gabriel as a fellow software developer and AI developer. He is a dedicated and collaborative teammate with a strong passion for technology and problem-solving. I appreciate his ability to approach challenges, explore innovative solutions, and contribute ideas, particularly in software and AI development. He is always willing to collaborate, share knowledge, and work toward delivering quality results. I genuinely enjoyed working alongside him and would highly recommend Gabriel to any team looking for a talented, adaptable, and forward-thinking software and AI developer.',
				'name'   => 'Angel Jumawan',
				'role'   => 'Full Stack Developer & AI Developer',
				'avatar' => 'assets/images/reviews/angel-jumawan.png',
				'url'    => 'https://www.linkedin.com/in/nexs-gabriel-molina/',
			),
			array(
				'source' => 'LinkedIn · Recommendation',
				'title'  => 'Reliable, skilled and dedicated developer',
				'quote'  => 'I’ve had the opportunity to work with Gabriel back at Crylls and on a few side projects, and he’s someone I can genuinely vouch for when it comes to his skills as a developer. He’s really good at what he does, and I’ve always appreciated his ability to tackle technical challenges and get things done. Whether it’s PHP, Laravel, WordPress, or working on complex integrations, he has the technical knowledge and problem-solving skills to deliver. Beyond his technical skills, he’s also great to work with. He’s someone who takes his work seriously and is passionate about what he does. I wouldn’t hesitate to recommend him to anyone looking for a reliable, skilled, and dedicated developer. Definitely someone I’d be happy to work with again!',
				'name'   => 'Eric Red Polido',
				'role'   => 'Digital Marketing Specialist',
				'avatar' => 'assets/images/reviews/eric-red-polido.png',
				'url'    => 'https://www.linkedin.com/in/nexs-gabriel-molina/',
			),
			array(
				'source' => 'LinkedIn · Recommendation',
				'title'  => 'An invaluable asset across the full stack',
				'quote'  => 'Having partnered with Gabriel on a site development project with integrated SEO capabilities, I highly endorse his technical versatility across the full stack. Gabriel brings a disciplined, proactive approach to every project—planning thoroughly and fulfilling contract commitments early. His dedication to exceeding client expectations and mastering complex frontend and backend requirements makes him an invaluable asset.',
				'name'   => 'Jhonsent Marilao',
				'role'   => 'Senior Full-Stack Web Developer',
				'avatar' => 'assets/images/reviews/jhonsent-marilao.png',
				'url'    => 'https://www.linkedin.com/in/nexs-gabriel-molina/',
			),
			array(
				'source' => 'LinkedIn · Recommendation',
				'title'  => 'Reliable, adaptable and results-driven',
				'quote'  => 'I had the pleasure of working with Gabriel at Sharesource. He is a reliable, adaptable, and results-driven professional with a strong sense of responsibility. He approaches his work with professionalism, communicates effectively, and works well with others. I would highly recommend Gabriel to any organisation looking for someone with his level of dedication and professionalism.',
				'name'   => 'Chona Mercado',
				'role'   => 'Recruitment & Talent Sourcing',
				'avatar' => 'assets/images/reviews/chona-mercado.png',
				'url'    => 'https://www.linkedin.com/in/nexs-gabriel-molina/',
			),
			array(
				'source' => 'LinkedIn · Recommendation',
				'title'  => 'Strong development and integration skills',
				'quote'  => 'I had the opportunity to work with him and was impressed by his technical knowledge, problem-solving skills, and ability to develop and integrate complex systems. He has strong expertise in web development, e-commerce platforms, and API integrations, and is always willing to explore practical solutions to technical challenges. He is a reliable and skilled developer whom I would confidently recommend to anyone looking for someone with strong development and integration capabilities.',
				'name'   => 'Jannel Tangaro',
				'role'   => 'eCommerce Marketplace & Integration Specialist',
				'avatar' => 'assets/images/reviews/jannel-tangaro.png',
				'url'    => 'https://www.linkedin.com/in/nexs-gabriel-molina/',
			),
		),

		// Nexs AI – Appointment Booking Chatbot landing page (page template "Nexs AI landing", page-templates/nexs-ai.php).
		// Mail links go to the Voyage → General email; each has its own subject. {braces} mark accent-coloured text.
		// icon: a voyage_icon() name. image: theme-relative path, attachment ID or URL.
		'nexs_ai'        => array(
			'title'        => 'Nexs AI – Appointment Booking Chatbot',
			'mail_subject' => 'Nexs AI – Appointment Booking Chatbot',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
				'inside'   => 'Inside',
				'stack'    => 'Stack',
			),
			'hero'         => array(
				'eyebrow'      => 'WordPress plugin · 2026',
				'title'        => 'Nexs AI {–} Appointment Booking Chatbot',
				'lede'         => 'An AI assistant that books appointments on your site. Visitors chat, ask questions from your own knowledge base and book a real slot. The plugin, not the model, decides which actions actually run.',
				'demo'         => 'Request a demo',
				'demo_subject' => 'Nexs AI – Appointment Booking Chatbot demo',
				'secondary'    => 'See the dashboard',
			),
			// type: bot|me|tool.
			'chat'         => array(
				'name'     => 'Booking assistant',
				'status'   => 'Online',
				'messages' => array(
					array( 'type' => 'bot', 'text' => 'Hi! I can help you book an appointment. What service do you need?' ),
					array( 'type' => 'me', 'text' => 'A deep clean, sometime Thursday afternoon' ),
					array( 'type' => 'tool', 'text' => '› get_open_times · service: deep clean · Thu' ),
					array( 'type' => 'bot', 'text' => 'I have 1:00 PM, 2:30 PM and 4:00 PM open. Which works for you?' ),
					array( 'type' => 'me', 'text' => '2:30 PM' ),
					array( 'type' => 'tool', 'text' => '› book_appointment · validated · confirmed' ),
					array( 'type' => 'bot', 'text' => 'You’re booked for Thursday at 2:30 PM. A confirmation is on its way to your email.' ),
				),
			),
			// featured: the highlighted card.
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Built to book, not just to chat',
				'intro'   => 'An assistant that checks real availability, follows your rules and keeps a record of everything it did.',
				'items'   => array(
					array( 'icon' => 'shield', 'title' => 'Guarded tool calling', 'text' => 'Seven booking tools. Each request is validated on the server before anything runs.', 'meta' => '7 tools · validated · server-side', 'featured' => true ),
					array( 'icon' => 'plug', 'title' => 'Bring your own AI', 'text' => 'Groq, Gemini, Ollama, OpenAI, Claude and DeepSeek. Switch models without touching booking setup.', 'meta' => 'groq · gemini · ollama · openai' ),
					array( 'icon' => 'calendar-check', 'title' => 'Real availability', 'text' => 'Built-in calendar or Google Calendar, with buffers, notice rules and OTP-verified changes.', 'meta' => 'calendar · google · buffers' ),
					array( 'icon' => 'book', 'title' => 'Your own knowledge base', 'text' => 'FAQs and uploaded documents give answers from your material, and never override booking rules.', 'meta' => 'faqs · documents · retrieval' ),
					array( 'icon' => 'user', 'title' => 'Human handoff', 'text' => 'Trigger phrases pass the conversation to a person when a visitor asks for one.', 'meta' => 'triggers · handoff · fallback' ),
					array( 'icon' => 'activity', 'title' => 'Full observability', 'text' => 'Transcripts, tool traces, token usage and a booking funnel in one dashboard.', 'meta' => 'transcripts · traces · funnel' ),
					array( 'icon' => 'palette', 'title' => 'Matches your brand', 'text' => 'Set the colours, avatar, position and visibility, and preview it on desktop and mobile.', 'meta' => 'colours · avatar · preview' ),
					array( 'icon' => 'lock', 'title' => 'Private by design', 'text' => 'Your AI keys are encrypted at rest, chats stay in your own database and transcripts export in one click for GDPR.', 'meta' => 'encrypted · your data · gdpr export' ),
				),
			),
			// gate: the highlighted step (where the plugin checks the request).
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'The model asks. The plugin decides.',
				'intro'   => 'The AI writes the replies and requests actions. Nothing is booked until the plugin has checked it and the visitor has confirmed.',
				'steps'   => array(
					array( 'icon' => 'message', 'title' => 'Visitor chats', 'text' => 'The widget opens on your site. Answers come from your own FAQs and documents.', 'meta' => 'widget · faqs · documents' ),
					array( 'icon' => 'wrench', 'title' => 'Model requests a tool', 'text' => 'It can ask to check open times or prepare a booking. It only asks, and never books.', 'meta' => 'times · prepare · ask only' ),
					array( 'icon' => 'shield', 'title' => 'Plugin validates', 'text' => 'Only enabled tools with valid arguments run, and only on slots that pass your rules.', 'meta' => 'rules · approved · server-side', 'gate' => true ),
					array( 'icon' => 'check', 'title' => 'Visitor confirms', 'text' => 'A summary card appears. Nothing is booked until the visitor clicks Confirm.', 'meta' => 'summary · confirm · once' ),
					array( 'icon' => 'calendar-check', 'title' => 'Appointment lands', 'text' => 'The slot is rechecked and locked, the booking is saved, and then the confirmation goes out.', 'meta' => 'recheck · saved · email' ),
				),
			),
			// A tab per dashboard screen, shown in a browser-style window; page: the label after url_prefix. sticky: on wide
			// screens the window stays in view while the long tab list scrolls past it.
			'inside'       => array(
				'eyebrow'    => '03 - inside',
				'title'      => 'Everything you manage from WordPress',
				'intro'      => 'The dashboard behind the chat: bookings, availability, the model and the widget, all inside your admin.',
				'url_prefix' => 'yoursite.com/wp-admin · Nexs AI · ',
				'sticky'     => true,
				'tabs'       => array(
					array( 'title' => 'Overview dashboard', 'text' => 'Conversations, bookings, conversion rate and live status at a glance.', 'page' => 'Overview', 'image' => 'assets/images/nexs-ai/01-overview.jpg' ),
					array( 'title' => 'Calendar that blocks itself', 'text' => 'Booked slots are held for other visitors, colour-coded by service.', 'page' => 'Calendar', 'image' => 'assets/images/nexs-ai/02-calendar.jpg' ),
					array( 'title' => 'Choose the model', 'text' => 'Connect a provider with your own key, pick a model and test tool calling.', 'page' => 'Assistant · AI model', 'image' => 'assets/images/nexs-ai/03-ai-model.jpg' ),
					array( 'title' => 'Shape the conversation', 'text' => 'Set the name, greeting, tone and prompt, what it collects, and when it hands off to your team.', 'page' => 'Assistant · Conversation', 'image' => 'assets/images/nexs-ai/04-conversation.jpg' ),
					array( 'title' => 'What it remembers', 'text' => 'Facts the assistant keeps during a chat, and which ones the AI can see or set.', 'page' => 'Assistant · Variables', 'image' => 'assets/images/nexs-ai/05-variables.jpg' ),
					array( 'title' => 'What it can answer from', 'text' => 'FAQs and documents the assistant answers from, with a retrieval test.', 'page' => 'Assistant · Knowledge base', 'image' => 'assets/images/nexs-ai/06-knowledge-base.jpg' ),
					array( 'title' => 'Where bookings are saved', 'text' => 'Bookings are saved in WordPress and shown in the built-in calendar.', 'page' => 'Booking · Calendar & integrations', 'image' => 'assets/images/nexs-ai/07-integrations.jpg' ),
					array( 'title' => 'Set the rules', 'text' => 'Weekly hours, services, buffers and notice. The AI offers only slots that pass.', 'page' => 'Booking · Hours & services', 'image' => 'assets/images/nexs-ai/08-hours-services.jpg' ),
					array( 'title' => 'Match your brand', 'text' => 'Colours, avatar, position and visibility, with desktop and mobile preview.', 'page' => 'Booking · Widget & appearance', 'image' => 'assets/images/nexs-ai/09-widget.jpg' ),
					array( 'title' => 'Every chat, in one inbox', 'text' => 'Filter conversations and read full transcripts with tool-call traces.', 'page' => 'Activity · Conversations', 'image' => 'assets/images/nexs-ai/10-activity-conversations.jpg' ),
					array( 'title' => 'Every booking', 'text' => 'Appointments made by the assistant and your team: approve, reschedule or cancel.', 'page' => 'Activity · Bookings', 'image' => 'assets/images/nexs-ai/11-activity-bookings.jpg' ),
					array( 'title' => 'Know what happened', 'text' => 'Requests, tool runs, errors and token use, explained in plain English.', 'page' => 'Activity · Logs & analytics', 'image' => 'assets/images/nexs-ai/12-logs-analytics.jpg' ),
					array( 'title' => 'Built-in booking tools', 'text' => 'The booking tools the assistant can request, each set up in plain fields.', 'page' => 'Tools · Built-in', 'image' => 'assets/images/nexs-ai/13-tools-builtin.jpg' ),
					array( 'title' => 'MCP servers', 'text' => 'Let the assistant request extra tools from an MCP server. A Pro feature.', 'page' => 'Tools · MCP servers', 'image' => 'assets/images/nexs-ai/14-tools-mcp.jpg' ),
					array( 'title' => 'Guided setup', 'text' => 'Step by step, from connecting an LLM to testing and publishing.', 'page' => 'Setup', 'image' => 'assets/images/nexs-ai/15-setup.jpg' ),
					array( 'title' => 'Custom API & webhooks', 'text' => 'Custom tools that call your own APIs and webhooks. A Pro feature.', 'page' => 'Tools · Custom API & webhooks', 'image' => 'assets/images/nexs-ai/16-tools-custom-api.jpg' ),
					array( 'title' => 'Custom tool builder', 'text' => 'Build a custom tool and try it in the test console. A Pro feature.', 'page' => 'Tools · Custom tool builder', 'image' => 'assets/images/nexs-ai/17-tools-custom-builder.jpg' ),
				),
			),
			'stack'        => array(
				'eyebrow' => '04 - stack',
				'title'   => 'Built on the WordPress you already run',
				'intro'   => 'A PHP plugin with a React admin, your choice of AI model and the calendar you already use.',
				'items'   => array(
					array( 'icon' => 'server', 'title' => 'Backend', 'text' => 'A WordPress plugin written in PHP. The chat runs through its own REST API.', 'chips' => array( 'PHP', 'WordPress', 'REST API' ) ),
					array( 'icon' => 'layout', 'title' => 'Admin app & widget', 'text' => 'A React and TypeScript admin, and a site widget isolated in a Shadow DOM.', 'chips' => array( 'React', 'TypeScript', 'Shadow DOM' ) ),
					array( 'icon' => 'plug', 'title' => 'AI models', 'text' => 'Bring your own key. Switch providers without touching booking setup.', 'chips' => array( 'Groq', 'OpenAI', 'Claude', 'Gemini', 'DeepSeek', 'Ollama' ) ),
					array( 'icon' => 'database', 'title' => 'Data & search', 'text' => 'Bookings and chats live in your own WordPress database. Answers are found with full-text search.', 'chips' => array( 'MySQL', 'FULLTEXT', 'WP-Cron' ) ),
					array( 'icon' => 'calendar-check', 'title' => 'Calendar & email', 'text' => 'The built-in calendar by default, or Google Calendar. Confirmations go out by email with an invite.', 'chips' => array( 'Built-in calendar', 'Google Calendar (Pro)', '.ics invite' ) ),
					array( 'icon' => 'lock', 'title' => 'Security', 'text' => 'API keys are encrypted at rest. Visitors get signed tokens and rate-limited routes.', 'chips' => array( 'libsodium', 'HMAC tokens', 'rate limits' ) ),
					array( 'icon' => 'book', 'title' => 'Knowledge base', 'text' => 'Answers come from your own FAQs and uploaded documents, not from guesswork.', 'chips' => array( 'FAQs', 'PDF', 'DOCX', 'TXT', 'Markdown' ) ),
					array( 'icon' => 'wrench', 'title' => 'Custom tools', 'text' => 'Connect your own APIs and webhooks with a tool builder and saved connections.', 'chips' => array( 'Custom API (Pro)', 'Webhooks (Pro)' ) ),
				),
			),
			// The demo button reuses hero.demo / hero.demo_subject.
			'contact'      => array(
				'eyebrow'    => '05 - contact',
				'title'      => 'Want it on {your site?}',
				'text'       => 'Tell me about your services and how you take bookings today. I’ll show you how the assistant would handle them.',
				'card_label' => 'in the demo',
				'points'     => array(
					array( 'icon' => 'message', 'title' => 'It answers from your material', 'text' => 'Your FAQs and documents, not guesses.' ),
					array( 'icon' => 'clock', 'title' => 'It offers real open times', 'text' => 'Checked against your hours, buffers and notice.' ),
					array( 'icon' => 'calendar-check', 'title' => 'A booking lands in your calendar', 'text' => 'After the visitor confirms, never before.' ),
				),
			),
		),

		// Landing page for the EReseller Hub plugin (page template "EReseller Hub landing"). Same shape as nexs_ai,
		// with a channel card ('channels') in the hero instead of the chat, and no price section.
		'ereseller_hub'  => array(
			'title'        => 'EReseller Hub',
			'mail_subject' => 'EReseller Hub',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
				'inside'   => 'Inside',
				'stack'    => 'Stack',
			),
			'hero'         => array(
				'eyebrow'      => 'WordPress plugin · 2026',
				'title'        => 'EReseller {Hub}',
				'lede'         => 'An e-commerce plugin for WordPress that sells from your own store and publishes to eBay. Storefront, checkout, orders, payments and shipping are built in, and your store stays the single source of truth.',
				'demo'         => 'Request a demo',
				'demo_subject' => 'EReseller Hub demo',
				'secondary'    => 'See the dashboard',
			),
			// source: the store at the top; targets: the channels it feeds, each with a small tag.
			'channels'     => array(
				'name'    => 'One store, every channel',
				'status'  => 'Source of truth',
				'source'  => array( 'icon' => 'bag', 'title' => 'Your WordPress store', 'text' => 'Products, prices and stock' ),
				'targets' => array(
					array( 'icon' => 'refresh', 'title' => 'eBay', 'text' => 'Listings kept in sync', 'tag' => 'sync' ),
					array( 'icon' => 'send', 'title' => 'Resellers', 'text' => 'Datafeed delivered', 'tag' => 'webhook' ),
					array( 'icon' => 'cart', 'title' => 'Your shop', 'text' => 'Orders and payments', 'tag' => 'checkout' ),
				),
			),
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Sell in your store and on eBay',
				'intro'   => 'One plugin for the shop, the marketplace listings and the reseller feeds, all run from the WordPress admin.',
				'items'   => array(
					array( 'icon' => 'bag', 'title' => 'Full storefront', 'text' => 'Filters, variable products, wishlist, cart and a five-step checkout.', 'meta' => 'storefront · checkout · wishlist', 'featured' => true ),
					array( 'icon' => 'refresh', 'title' => 'eBay integration', 'text' => 'Category mapping, item specifics, pricing rules and automatic sync.', 'meta' => 'ebay sell api · oauth · sync' ),
					array( 'icon' => 'card', 'title' => 'Payments and shipping', 'text' => 'Stripe on-site or hosted, PayPal and cash on delivery, with shipping zones and store pickup.', 'meta' => 'stripe · paypal · cod' ),
					array( 'icon' => 'send', 'title' => 'Reseller datafeed', 'text' => 'Scheduled JSON exports, delivered by webhook or fetched as files.', 'meta' => 'json · webhooks · schedule' ),
					array( 'icon' => 'dashboard', 'title' => 'Store admin', 'text' => 'Orders, customers, reviews, discount codes and sales analytics inside WordPress.', 'meta' => 'orders · customers · analytics' ),
					array( 'icon' => 'lock', 'title' => 'Safe by design', 'text' => 'Encrypted eBay authorisation, tokens kept out of logs and a sandbox mode for testing.', 'meta' => 'oauth · encrypted · sandbox' ),
					array( 'icon' => 'layers', 'title' => 'Variations and markets', 'text' => 'A variable product goes to eBay as one listing with all its variations, on the AU, US, UK or DE marketplace.', 'meta' => 'variations · one listing · au us uk de' ),
					array( 'icon' => 'users', 'title' => 'Customer accounts', 'text' => 'Buyers can check out as a guest or create an account with a verified email, an address book and a wishlist.', 'meta' => 'guest · accounts · address book' ),
				),
			),
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'Edit once. Sell everywhere.',
				'intro'   => 'Your WordPress store is the source of truth. Changes there are queued out to eBay and exported to resellers, so you never maintain the same listing twice.',
				'steps'   => array(
					array( 'icon' => 'package', 'title' => 'Build the store', 'text' => 'Add products, variations and attributes in the WordPress editor. Prices, stock and images live here.', 'meta' => 'products · variations · attributes' ),
					array( 'icon' => 'arrows', 'title' => 'Map to eBay', 'text' => 'Map each category once, fill the item specifics and set a pricing rule for AU, US, UK or DE. Publishing stays blocked until everything required is ready.', 'meta' => 'categories · specifics · readiness check' ),
					array( 'icon' => 'refresh', 'title' => 'Sync automatically', 'text' => 'In automatic mode, a change joins a queue: stock goes first, everything else after your sync interval. Temporary failures retry on their own.', 'meta' => 'queue · backoff · retries', 'gate' => true ),
					array( 'icon' => 'pulse', 'title' => 'Watch every listing', 'text' => 'Each listing shows its state: active, out of sync, retrying or failed. A log records what was sent to eBay.', 'meta' => 'status · out of sync · log' ),
					array( 'icon' => 'cart', 'title' => 'Orders and resellers', 'text' => 'Buyers pay by Stripe, PayPal or cash on delivery. Resellers get CSV, XLSX or JSON files, announced by webhook.', 'meta' => 'checkout · datafeed · webhook' ),
				),
			),
			// No shared url_prefix: each tab's page is the full address shown in the window bar.
			'inside'       => array(
				'eyebrow'    => '03 - inside',
				'title'      => 'Everything inside one plugin',
				'intro'      => 'The shop your buyers see, the channels you sell on and the admin that runs them.',
				'compact'    => true,
				'tabs_label' => 'Plugin screens',
				'url_prefix' => '',
				'tabs'       => array(
					array( 'title' => 'Shop and filters', 'text' => 'The product grid, with a filter sidebar buyers can actually use.', 'page' => 'yoursite.com/shop', 'image' => 'assets/images/ereseller/shop.png' ),
					array( 'title' => 'Product page', 'text' => 'Gallery, rich description, specification table and customer ratings.', 'page' => 'yoursite.com/product', 'image' => 'assets/images/ereseller/product.jpg' ),
					array( 'title' => 'Checkout', 'text' => 'Contact, billing, shipping method, order notes and payment in five steps.', 'page' => 'yoursite.com/checkout', 'image' => 'assets/images/ereseller/checkout.jpg' ),
					array( 'title' => 'eBay overview', 'text' => 'Account status, sync health and a setup checklist for the eBay channel.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · eBay', 'image' => 'assets/images/ereseller/ebay-overview.jpg' ),
					array( 'title' => 'Category mapping', 'text' => 'Map each store category to an eBay category once. Products inherit it.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · eBay · Categories', 'image' => 'assets/images/ereseller/ebay-categories.jpg' ),
					array( 'title' => 'Pricing rule', 'text' => 'Turn store prices into eBay prices to cover fees, without touching the store.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · eBay · Pricing', 'image' => 'assets/images/ereseller/ebay-pricing.jpg' ),
					array( 'title' => 'Reseller datafeed', 'text' => 'Map product data to a file and deliver it by webhook, or let resellers fetch it.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · Datafeed', 'image' => 'assets/images/ereseller/datafeed.jpg' ),
					array( 'title' => 'Order management', 'text' => 'Every order in one place: track payment, review customers and manage fulfilment.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · Orders', 'image' => 'assets/images/ereseller/orders.jpg' ),
					array( 'title' => 'Analytics', 'text' => 'Sales at a glance, with a revenue chart and a searchable transaction log.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · Analytics', 'image' => 'assets/images/ereseller/analytics.jpg' ),
					array( 'title' => 'Payment methods', 'text' => 'Stripe on-site or hosted, PayPal and cash on delivery.', 'page' => 'yoursite.com/wp-admin · EReseller Hub · Settings', 'image' => 'assets/images/ereseller/settings-payments.jpg' ),
				),
			),
			'stack'        => array(
				'eyebrow' => '04 - stack',
				'title'   => 'Built on the WordPress you already run',
				'intro'   => 'A PHP plugin with a JavaScript storefront, the eBay Sell API and your choice of payment provider.',
				'items'   => array(
					array( 'icon' => 'server', 'title' => 'Backend', 'text' => 'A WordPress plugin in PHP, with its own storefront, cart and order management.', 'chips' => array( 'PHP', 'WordPress', 'REST API' ) ),
					array( 'icon' => 'bag', 'title' => 'Storefront', 'text' => 'Product filters, wishlist, cart and a five-step checkout in the browser.', 'chips' => array( 'JavaScript', 'Cart', 'Checkout' ) ),
					array( 'icon' => 'refresh', 'title' => 'Marketplaces', 'text' => 'Official eBay Sell API with OAuth. Amazon, Shopee and Lazada are on the roadmap.', 'chips' => array( 'eBay Sell API', 'OAuth' ) ),
					array( 'icon' => 'card', 'title' => 'Payments', 'text' => 'Stripe on-site or hosted Checkout, PayPal and cash on delivery.', 'chips' => array( 'Stripe', 'PayPal', 'COD' ) ),
					array( 'icon' => 'send', 'title' => 'Datafeed', 'text' => 'Scheduled JSON exports delivered by webhook, or fetched as files.', 'chips' => array( 'JSON', 'Webhooks' ) ),
					array( 'icon' => 'lock', 'title' => 'Security', 'text' => 'eBay authorisation is encrypted and tokens are never written to logs.', 'chips' => array( 'OAuth', 'Encrypted', 'Sandbox' ) ),
					array( 'icon' => 'database', 'title' => 'Data', 'text' => 'Orders and eBay listings are kept in their own database tables, not mixed into your posts.', 'chips' => array( 'MySQL', 'Custom tables' ) ),
					array( 'icon' => 'clock', 'title' => 'Background jobs', 'text' => 'eBay sync and datafeed exports run on WP-Cron queues, so the shop stays fast.', 'chips' => array( 'WP-Cron', 'Queue', 'Retries' ) ),
				),
			),
			'contact'      => array(
				'eyebrow'    => '05 - contact',
				'title'      => 'Want it for {your store?}',
				'text'       => 'Tell me which channels you sell on and how you ship today. I’ll show you how the plugin would fit.',
				'card_label' => 'in the demo',
				'points'     => array(
					array( 'icon' => 'arrows', 'title' => 'One catalogue, many channels', 'text' => 'Products live in WordPress and feed eBay and your resellers.' ),
					array( 'icon' => 'percent', 'title' => 'Pricing that covers the fees', 'text' => 'Rules turn store prices into eBay prices automatically.' ),
					array( 'icon' => 'cart', 'title' => 'Orders in one place', 'text' => 'Checkout, payments and fulfilment in your own store.' ),
				),
			),
		),

		// Landing page for the Nexs – Login Authenticator plugin (page template "Login Authenticator landing").
		// Same shape as nexs_ai, with a screenshot in the hero ('image'; image_wide: a 560px card for a landscape one) and no stack or price section. Its main button
		// is "Download it here" (hero.download), linking to hero.download_url (the plugin zip).
		'login_authenticator' => array(
			'title'        => 'Nexs – Login Authenticator',
			'mail_subject' => 'Nexs – Login Authenticator',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
				'inside'   => 'Inside',
			),
			'hero'         => array(
				'eyebrow'      => 'WordPress plugin · 2026',
				'title'        => 'Nexs {–} Login Authenticator',
				'lede'         => 'Two-step login for WordPress. After the password, every user enters a 6-digit code from their authenticator app, on every login form. One switch turns it on, and an admin screen shows who is set up.',
				'get'          => 'Get the plugin', // Hero button: scrolls to the contact section (#get), which has the download.
				'download'     => 'Download it here',
				'download_url' => 'https://nexsorigin.com/wp-content/uploads/nexs-agentic/projects/nexs-login-authenticator.zip',
				'download_shortcode' => 'nexs_download_1', // Nexs - Downloads plugin, Files screen.
				'secondary'    => 'See the screens',
				'image'        => 'assets/images/authenticator/setup.png',
				'image_alt'    => 'The setup screen: a QR code, a setup key with a copy button and a 6-digit code field',
				'image_wide'   => true,
			),
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Strong login, light on users',
				'intro'   => 'A code after the password, set up in a minute, and a clear view for the admin.',
				'items'   => array(
					array( 'icon' => 'shield', 'title' => 'A code on every login', 'text' => 'After the password, everyone enters a 6-digit code from their authenticator app, on every login form.', 'meta' => 'password · 6-digit code · every form', 'featured' => true ),
					array( 'icon' => 'smartphone', 'title' => 'Works with your app', 'text' => 'Scan a QR code with an app such as Google Authenticator, or type the setup key by hand.', 'meta' => 'qr code · setup key · copy key' ),
					array( 'icon' => 'toggle', 'title' => 'One switch for everyone', 'text' => 'Turn it on once. Anyone without an authenticator sets it up at their next login.', 'meta' => 'on · off · next login' ),
					array( 'icon' => 'list-checks', 'title' => 'See who is covered', 'text' => 'An enrollment count and progress bar, plus filters for enabled and not set up users.', 'meta' => 'all · enabled · not set up' ),
					array( 'icon' => 'rotate-ccw', 'title' => 'Reset a lost phone', 'text' => 'Reset any user from the table. The login screen tells them to ask a site administrator.', 'meta' => 'reset · per user · admin only' ),
					array( 'icon' => 'log-in', 'title' => 'Clear next steps', 'text' => 'Each user shows what happens next: asks for a code, or sets up an authenticator.', 'meta' => 'next login · per user · at a glance' ),
				),
			),
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'Password first. Then the code.',
				'intro'   => 'Nothing changes for the first step. The second step is what keeps a stolen password from being enough.',
				'steps'   => array(
					array( 'icon' => 'toggle', 'title' => 'Admin turns it on', 'text' => 'Switch on “Require authenticator code” in Settings. Existing users are asked to set up at their next login.', 'meta' => 'settings · on · saved' ),
					array( 'icon' => 'qr-code', 'title' => 'User sets up', 'text' => 'They scan the QR code, or type the setup key, then confirm with the first code.', 'meta' => 'scan · key · confirm' ),
					array( 'icon' => 'lock', 'title' => 'Password, as usual', 'text' => 'Nothing changes for the first step of login.', 'meta' => 'username · password' ),
					array( 'icon' => 'shield', 'title' => 'Code decides', 'text' => 'The 6-digit code from the app lets them in. It changes every 30 seconds.', 'meta' => '6 digits · 30 s · verify', 'gate' => true ),
				),
			),
			// url: the window bar's text for that screen (in place of url_prefix + page); narrow: a portrait screenshot, centred.
			'inside'       => array(
				'eyebrow'    => '03 - inside',
				'title'      => 'From admin screen to login form',
				'intro'      => 'The settings page for admins, and the two screens your users see.',
				'tabs_label' => 'Plugin screens',
				'tabs'       => array(
					array( 'title' => 'Admin dashboard', 'text' => 'Turn it on for everyone, watch enrollment and reset a lost authenticator.', 'url' => 'yoursite.com/wp-admin · Settings · Nexs Authenticator', 'image' => 'assets/images/authenticator/admin.png' ),
					array( 'title' => 'Set up in one screen', 'text' => 'A QR code, a setup key with a copy button, and the first code to finish.', 'url' => 'yoursite.com · Login · Set up your authenticator', 'image' => 'assets/images/authenticator/setup.png' ),
					array( 'title' => 'The code step', 'text' => 'A short step on every login form, with a way back and what to do if the phone is lost.', 'url' => 'yoursite.com · Login · Enter your code', 'image' => 'assets/images/authenticator/login-code.png', 'narrow' => true ),
				),
			),
			// The download button reuses hero.download / hero.download_url. Next to it, "Donate" (see 'donate' below).
			'contact'      => array(
				'eyebrow'    => '04 - get the plugin',
				'title'      => 'Want it on {your site?}',
				'text'       => 'Download the plugin and try it on your own site.',
				'card_label' => 'what you get',
				'points'     => array(
					array( 'icon' => 'lock', 'title' => 'A code on every login', 'text' => 'Everyone enters a code after the password.' ),
					array( 'icon' => 'qr-code', 'title' => 'Setup in one screen', 'text' => 'Scan the QR code or type the key.' ),
					array( 'icon' => 'rotate-ccw', 'title' => 'Reset when needed', 'text' => 'An admin resets a lost authenticator in one click.' ),
				),
			),
			'donate'       => true, // A Donate button next to the download button ('donate' below).
		),

		// Landing page for the Nexs – Donations plugin (page template "Donations landing"), same shape as login_authenticator.
		'donations'      => array(
			'title'        => 'Nexs – Donations',
			'mail_subject' => 'Nexs – Donations',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
				'inside'   => 'Inside',
			),
			'hero'         => array(
				'eyebrow'      => 'WordPress plugin · 2026',
				'title'        => 'Nexs {–} Donations',
				'lede'         => 'Take donations on your WordPress site. Paste your PayPal.Me link, upload your GCash and Maya QR codes, and set it all up from one menu in the admin.',
				'get'          => 'Get the plugin',
				'download'     => 'Download it here',
				'download_url' => 'https://nexsorigin.com/wp-content/uploads/nexs-agentic/projects/nexs-donations.zip',
				'download_shortcode' => 'nexs_download_3', // Nexs - Downloads plugin, Files screen.
				'secondary'    => 'See the screens',
				'image'        => 'assets/images/donations/dialog-donate-gcash.png',
				'image_alt'    => 'The donation dialog with a GCash QR code',
				'image_wide'   => true,
			),
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Simple ways to give',
				'intro'   => 'A PayPal.Me link, two QR codes and one settings page.',
				'items'   => array(
					array( 'icon' => 'link', 'title' => 'PayPal.Me, pasted in', 'text' => 'Paste your PayPal.Me link in the settings, and donors can pay you through PayPal.', 'meta' => 'link · settings · saved', 'featured' => true ),
					array( 'icon' => 'qr-code', 'title' => 'GCash and Maya QR codes', 'text' => 'Upload each QR code in the settings. Donors scan it with their own app.', 'meta' => 'gcash · maya · upload' ),
					array( 'icon' => 'panel-left', 'title' => 'Its own admin menu', 'text' => 'Everything sits under one item in the WordPress sidebar, with a settings page for your payment methods.', 'meta' => 'sidebar · settings · one place' ),
				),
			),
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'Paste a link. Upload a code.',
				'intro'   => 'Set your payment methods once, in the settings page.',
				'steps'   => array(
					array( 'icon' => 'panel-left', 'title' => 'Open the menu', 'text' => 'Find Nexs - Donations in the WordPress admin sidebar.', 'meta' => 'sidebar · open · settings' ),
					array( 'icon' => 'link', 'title' => 'Paste your PayPal.Me link', 'text' => 'Add your PayPal.Me link to the settings and save.', 'meta' => 'paypal.me · paste · save' ),
					array( 'icon' => 'qr-code', 'title' => 'Upload your QR codes', 'text' => 'Add your GCash and Maya QR codes in the same settings page.', 'meta' => 'gcash · maya · upload' ),
					array( 'icon' => 'heart', 'title' => 'Donors give', 'text' => 'Donors pay through PayPal.Me, or scan a QR code in their own app.', 'meta' => 'paypal.me · gcash · maya', 'gate' => true ),
				),
			),
			'inside'       => array(
				'eyebrow'    => '03 - inside',
				'title'      => 'The donation dialog',
				'intro'      => 'Pick a method, then pay with PayPal.Me or a QR code.',
				'tabs_label' => 'Plugin screens',
				'tabs'       => array(
					array( 'title' => 'In a dialog: GCash', 'text' => 'Pick GCash, then scan the QR code and send any amount you like.', 'url' => 'yoursite.com · Donate dialog', 'image' => 'assets/images/donations/dialog-donate-gcash.png' ),
					array( 'title' => 'In a dialog: Maya', 'text' => 'Pick Maya, then scan the QR code and send any amount you like.', 'url' => 'yoursite.com · Donate dialog', 'image' => 'assets/images/donations/dialog-donate-maya.png' ),
					array( 'title' => 'In a dialog: PayPal', 'text' => 'Type or pick an amount, and PayPal.Me opens in a new tab with it filled in.', 'url' => 'yoursite.com · Donate dialog', 'image' => 'assets/images/donations/dialog-donate-paypal.png' ),
				),
			),
			// The download button reuses hero.download / hero.download_url.
			'contact'      => array(
				'eyebrow'    => '04 - get the plugin',
				'title'      => 'Want it on {your site?}',
				'text'       => 'Download the plugin and try it on your own site.',
				'card_label' => 'what you get',
				'points'     => array(
					array( 'icon' => 'link', 'title' => 'PayPal.Me link', 'text' => 'Paste it once in the settings.' ),
					array( 'icon' => 'qr-code', 'title' => 'GCash and Maya QR codes', 'text' => 'Upload them in the same page.' ),
					array( 'icon' => 'panel-left', 'title' => 'Its own admin menu', 'text' => 'Everything in one place.' ),
				),
			),
			'donate'       => true,
		),

		// Landing page for the Nexs – Downloads plugin (page template "Downloads landing"), same shape as donations.
		// The download button links to # until hero.download_url is set. image_bg / a tab's bg: the colour behind a
		// screenshot; narrow_width: the width of the narrow screenshots (default 520).
		'downloads'      => array(
			'title'        => 'Nexs – Downloads',
			'mail_subject' => 'Nexs – Downloads',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
				'inside'   => 'Inside',
			),
			'hero'         => array(
				'eyebrow'      => 'WordPress plugin · 2026',
				'title'        => 'Nexs {–} Downloads',
				'lede'         => 'Share files from your WordPress site. Upload them in the admin, show each one with its own shortcode, and see how many times they are downloaded and by whom.',
				'get'          => 'Get the plugin',
				'download'     => 'Download it here',
				'download_url' => '',
				'download_shortcode' => 'nexs_download_2', // Nexs - Downloads plugin, Files screen.
				'secondary'    => 'See the screens',
				'image'        => 'assets/images/downloads/voyage-details-v2.png',
				'image_alt'    => 'The download dialog asking for a full name and email',
				'image_wide'   => true,
				'image_bg'     => '#0d131a',
			),
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Share files, see the numbers',
				'intro'   => 'Upload in the admin, show with a shortcode and track every download.',
				'items'   => array(
					array( 'icon' => 'upload', 'title' => 'Upload in the admin', 'text' => 'Add your files from the WordPress admin dashboard.', 'meta' => 'upload · dashboard · files', 'featured' => true ),
					array( 'icon' => 'code', 'title' => 'A shortcode per download', 'text' => 'Each download has its own shortcode that shows it on your site’s frontend.', 'meta' => '[nexs_download_1]' ),
					array( 'icon' => 'chart', 'title' => 'Download analytics', 'text' => 'See how many times each file was downloaded, when, and by whom, with a list you can search and export as a CSV.', 'meta' => 'counts · files · who' ),
				),
			),
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'Upload. Place. Track.',
				'intro'   => 'From a file to a tracked download, in four steps.',
				'steps'   => array(
					array( 'icon' => 'upload', 'title' => 'Upload a file', 'text' => 'Add the file in the WordPress admin dashboard.', 'meta' => 'admin · upload · file' ),
					array( 'icon' => 'code', 'title' => 'Get its shortcode', 'text' => 'Every download has its own shortcode.', 'meta' => '[nexs_download_1]' ),
					array( 'icon' => 'download', 'title' => 'Place it on your site', 'text' => 'Put the shortcode where you want the download to appear.', 'meta' => 'shortcode · page · frontend' ),
					array( 'icon' => 'chart', 'title' => 'Check the analytics', 'text' => 'See the download counts, which files were downloaded and who downloaded them.', 'meta' => 'counts · files · who', 'gate' => true ),
				),
			),
			'inside'       => array(
				'eyebrow'     => '03 - inside',
				'title'       => 'A look inside',
				'intro'        => 'The download button on your site.',
				'tabs_label'   => 'Plugin screens',
				'narrow_width' => 560,
				'tabs'         => array(
					array( 'title' => 'Voyage: the button', 'text' => 'The shortcode shows a download button with its own label.', 'url' => 'yoursite.com · Voyage template', 'image' => 'assets/images/downloads/voyage-button-v2.png', 'narrow' => true, 'bg' => '#1b2632' ),
					array( 'title' => 'Voyage: name and email', 'text' => 'With collection on, visitors enter a name and email first.', 'url' => 'yoursite.com · Voyage template', 'image' => 'assets/images/downloads/voyage-details-v2.png', 'narrow' => true, 'bg' => '#0d131a' ),
					array( 'title' => 'Voyage: download started', 'text' => 'Then the file starts, with a button to try again.', 'url' => 'yoursite.com · Voyage template', 'image' => 'assets/images/downloads/voyage-started-v2.png', 'narrow' => true, 'bg' => '#0d131a' ),
				),
			),
			// The download button reuses hero.download / hero.download_url.
			'contact'      => array(
				'eyebrow'    => '04 - get the plugin',
				'title'      => 'Want it on {your site?}',
				'text'       => 'Download the plugin and try it on your own site.',
				'card_label' => 'what you get',
				'points'     => array(
					array( 'icon' => 'upload', 'title' => 'Files from the admin', 'text' => 'Upload them in the dashboard.' ),
					array( 'icon' => 'code', 'title' => 'A shortcode per download', 'text' => 'Show each one on your site.' ),
					array( 'icon' => 'chart', 'title' => 'Download analytics', 'text' => 'Counts, files and who.' ),
				),
			),
			'donate'       => true,
		),

		// Landing page for the Nexs – GA Dashboard plugin (page template "GA Dashboard landing"), same shape as downloads,
		// with the dashboard as the hero image and no "A look inside". The download button is the Downloads plugin's
		// [nexs_download_4]; without the plugin, it links to # until hero.download_url is set.
		'ga_dashboard'   => array(
			'title'        => 'Nexs – GA Dashboard',
			'mail_subject' => 'Nexs – GA Dashboard',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
			),
			'hero'         => array(
				'eyebrow'          => 'WordPress plugin · 2026',
				'title'            => 'Nexs {–} GA Dashboard',
				'lede'             => 'Your Google Analytics dashboard, inside WordPress. Open it from the admin and see your site’s numbers without leaving your site.',
				'get'              => 'Get the plugin',
				'download'         => 'Download',
				'download_url'     => '',
				'download_shortcode' => 'nexs_download_4', // Nexs - Downloads plugin, Files screen.
				'image'            => 'assets/images/ga-dashboard/dashboard-30-days-v2.jpg',
				'image_alt'        => 'The Website Analytics dashboard in the WordPress admin, showing 30 days of data (29 Nov to 28 Dec 2026): users, sessions, page views, traffic over time, traffic sources, real-time users, top pages, devices and countries',
				'image_wide'       => true,
				'image_bg'         => '#f0f0f1',
				'secondary'        => 'How it works',
				'secondary_target' => 'how',
			),
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Analytics, in your admin',
				'intro'   => 'Your Google Analytics dashboard, inside the WordPress admin.',
				'items'   => array(
					array( 'icon' => 'dashboard', 'title' => 'Dashboard in WordPress', 'text' => 'Open your Google Analytics dashboard from the WordPress admin.', 'meta' => 'admin · dashboard · analytics', 'featured' => true ),
					array( 'icon' => 'chart', 'title' => 'Google Analytics data', 'text' => 'Your site’s numbers from Google Analytics, in one place.', 'meta' => 'google analytics · reports' ),
					array( 'icon' => 'download', 'title' => 'A WordPress plugin', 'text' => 'Install it like any other plugin and use it on your own site.', 'meta' => 'install · activate · wordpress' ),
				),
			),
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'Install. Connect. Open.',
				'intro'   => 'From download to dashboard, in four steps.',
				'steps'   => array(
					array( 'icon' => 'download', 'title' => 'Download the plugin', 'text' => 'Get the plugin zip from this page.', 'meta' => 'zip · download' ),
					array( 'icon' => 'upload', 'title' => 'Install it', 'text' => 'Upload and activate it in your WordPress admin.', 'meta' => 'plugins · add new · activate' ),
					array( 'icon' => 'sliders', 'title' => 'Add your details', 'text' => 'Set up the plugin with your Google Analytics details.', 'meta' => 'settings · google analytics' ),
					array( 'icon' => 'chart', 'title' => 'Open the dashboard', 'text' => 'See your Google Analytics numbers in the WordPress admin.', 'meta' => 'admin · dashboard', 'gate' => true ),
				),
			),
			'contact'      => array(
				'eyebrow'    => '03 - get the plugin',
				'title'      => 'Want it on {your site?}',
				'text'       => 'Download the plugin and try it on your own site.',
				'card_label' => 'what you get',
				'points'     => array(
					array( 'icon' => 'dashboard', 'title' => 'Dashboard in WordPress', 'text' => 'Open it from the admin.' ),
					array( 'icon' => 'chart', 'title' => 'Google Analytics data', 'text' => 'Your numbers in one place.' ),
					array( 'icon' => 'download', 'title' => 'A WordPress plugin', 'text' => 'Install it like any other.' ),
				),
			),
			'donate'       => true,
		),

		// Landing page for the Nexs – AI Usage Tracker macOS app (page template "AI Usage Tracker landing"), same shape
		// as ga_dashboard. The screenshots are rendered from the app's design mockups (sample data). The download button
		// is the Downloads plugin's [nexs_download_5]; without the plugin, it links to # until hero.download_url (the
		// .dmg) is set. seo: the app's category and operating system in the JSON-LD (plugin pages default to WordPress
		// plugin / WordPress).
		'ai_usage'       => array(
			'title'        => 'Nexs – AI Usage Tracker',
			'mail_subject' => 'Nexs – AI Usage Tracker',
			'back_label'   => 'Back to the portfolio',
			'nav'          => array(
				'features' => 'Features',
				'how'      => 'How it works',
				'inside'   => 'Inside',
			),
			'hero'         => array(
				'eyebrow'          => 'macOS app · 2026',
				'title'            => 'Nexs {–} AI Usage Tracker',
				'lede'             => 'See your usage across the AI LLMs you connect, in one Mac app and a desktop widget. Read-only: it only shows your usage.',
				'get'              => 'Get the app',
				'download'         => 'Download',
				'download_url'     => '',
				'download_shortcode' => 'nexs_download_5', // Nexs - Downloads plugin, Files screen.
				'secondary'        => 'See the screens',
				'image'            => 'assets/images/ai-usage/widgets.png',
				'image_alt'        => 'The large and medium desktop widgets showing hourly, daily, weekly and on-demand usage for Claude, ChatGPT and Gemini (sample data)',
				'image_wide'       => true,
				'image_bg'         => '#101821',
			),
			'features'     => array(
				'eyebrow' => '01 - features',
				'title'   => 'Your AI usage, at a glance',
				'intro'   => 'One Mac app for the AI LLMs you connect.',
				'items'   => array(
					array( 'icon' => 'dashboard', 'title' => 'Usage for your LLMs', 'text' => 'See usage for each AI LLM you connect, in one place.', 'meta' => 'connected llms · usage', 'featured' => true ),
					array( 'icon' => 'chart', 'title' => 'Desktop widget', 'text' => 'Keep your usage on your desktop with the widget.', 'meta' => 'desktop · widget' ),
					array( 'icon' => 'download', 'title' => 'Read-only', 'text' => 'It only tracks and shows your usage. It doesn’t change anything, and checking your usage uses none of your LLM tokens.', 'meta' => 'tracks · shows · no tokens used' ),
				),
			),
			'how'          => array(
				'eyebrow' => '02 - how it works',
				'title'   => 'Download. Install. Connect.',
				'intro'   => 'From download to usage, in four steps.',
				'steps'   => array(
					array( 'icon' => 'download', 'title' => 'Download the app', 'text' => 'Get the .dmg from this page.', 'meta' => 'dmg · download' ),
					array( 'icon' => 'upload', 'title' => 'Install it', 'text' => 'Open the .dmg and install the app on your Mac.', 'meta' => 'dmg · install · macOS' ),
					array( 'icon' => 'sliders', 'title' => 'Connect your LLMs', 'text' => 'Connect the AI LLMs you want to track.', 'meta' => 'connect · llms' ),
					array( 'icon' => 'chart', 'title' => 'See your usage', 'text' => 'Check it in the app, or on your desktop with the widget.', 'meta' => 'app · widget', 'gate' => true ),
				),
			),
			'inside'       => array(
				'eyebrow'      => '03 - inside',
				'title'        => 'A look inside',
				'intro'        => 'The desktop widgets, the menu bar and the settings. All figures are sample data.',
				'tabs_label'   => 'App screens',
				'url_prefix'   => 'AI Usage Tracker · ',
				'narrow_width' => 440,
				'tabs'         => array(
					array( 'title' => 'Desktop widgets', 'text' => 'Large and medium widgets with hourly, daily, weekly and on-demand usage for each LLM.', 'page' => 'Desktop widgets', 'image' => 'assets/images/ai-usage/widgets.png', 'bg' => '#101821' ),
					array( 'title' => 'Menu bar', 'text' => 'Your highest current usage in the menu bar, with every reported window one click away.', 'page' => 'Menu bar', 'image' => 'assets/images/ai-usage/menu-bar.png', 'narrow' => true, 'bg' => '#101821' ),
					array( 'title' => 'Connections', 'text' => 'Connect or disconnect each LLM. Sign-ins stay in your Mac’s Keychain.', 'page' => 'Settings · Connections', 'image' => 'assets/images/ai-usage/connections.png', 'bg' => '#101821' ),
					array( 'title' => 'General', 'text' => 'Show it in the menu bar, open it at login and choose how often usage updates.', 'page' => 'Settings · General', 'image' => 'assets/images/ai-usage/general.png', 'bg' => '#101821' ),
				),
			),
			'contact'      => array(
				'eyebrow'    => '04 - get the app',
				'title'      => 'Want it on {your Mac?}',
				'text'       => 'Download the app for macOS Golden Gate 27.0.1 or later. Tested and running on a Mac with Apple silicon, on macOS Golden Gate 27.2.1.',
				'card_label' => 'what you get',
				'points'     => array(
					array( 'icon' => 'dashboard', 'title' => 'Usage for your LLMs', 'text' => 'One app for all of them.' ),
					array( 'icon' => 'chart', 'title' => 'Desktop widget', 'text' => 'Your usage on your desktop.' ),
					array( 'icon' => 'download', 'title' => 'macOS Golden Gate 27.0.1+', 'text' => 'Tested on Apple silicon with 27.2.1.' ),
				),
			),
			'seo'          => array(
				'category' => 'UtilitiesApplication',
				'os'       => 'macOS 27.0.1 or later',
			),
			'donate'       => true,
		),

		// The Donate button on plugin landing pages that set 'donate' => true. The dialog is the Nexs - Donations plugin's
		// [nexs_donations] form (its Voyage look), given this title, text and thanks; the payment methods are set in the
		// plugin's settings. No plugin, or no method set up, means no Donate button.
		'donate'         => array(
			'button' => 'Donate',
			'title'  => 'Support this project',
			'text'   => 'Thank you for taking a moment to be here. Your support helps keep this project maintained and improving, and it gives me more time to build things like it. Choose whichever way is easiest for you.',
			'thanks' => 'However you choose to give, it truly means a lot. Thank you for your kindness and generosity.',
		),

		// Printable CV (page template "CV", page-templates/cv.php): three 8.5 × 13 in pages, laid out page by page as in
		// the design. Each page has a sidebar ('side') and a main column ('main'). Email, phone, LinkedIn and location come
		// from Voyage → General; the website below is the CV's own.
		'cv'             => array(
			'name'     => 'Gabriel Christopher Molina',
			'headline' => 'AI Senior Software Engineer | AI Workflow Automation, Telephony | Laravel, NodeJS, TypeScript, ReactJS | WordPress and Magento',
			'photo'    => 'assets/images/cv/gabriel-molina-v2.png',
			'website'  => 'https://nexsorigin.com',
			// Downloadable PDF of this CV, built from the CV page by bin/build-cv-pdf.sh; rebuild it after changing the CV.
			'pdf'      => 'assets/cv/Gabriel-Christopher-Molina-CV.pdf',
			'pages'    => array(
				array(
					'side' => array(
						array(
							'type'  => 'list',
							'title' => 'KEY SKILLS',
							'items' => array( 'AI Workflow Automation', 'ConnexAI & Twilio APIs', 'Backend API Development', 'Third-Party API Integration', 'Payment Gateway Integration', 'PHP', 'Laravel', 'WordPress Plugin Development', 'Magento & WooCommerce', 'NodeJS & ReactJS', 'AWS / Linux Server Management' ),
						),
						array(
							'type'  => 'entries',
							'title' => 'EDUCATION',
							'class' => 'education',
							'items' => array(
								array( 'text' => "Bachelor of Science\nin Computer Engineering" ),
								array( 'text' => "Holy Cross of Davao\nCollege, Batch 2013", 'italic' => true ),
							),
						),
						array(
							'type'  => 'entries',
							'title' => "AWARDS AND\nRECOGNITIONS",
							'items' => array(
								array( 'text' => "5th Regional Engineering\nEducation Congress\n(Design Project Finalist)", 'italic' => true ),
								array( 'text' => "Techno Fair: Engineering\nDesign Project\n(Award: Third Place)", 'italic' => true ),
								array( 'text' => "Techno Fair: Robotics\nCompetition\n(Award: 2nd Runner Up)", 'italic' => true ),
							),
						),
					),
					'main' => array(
						array( 'type' => 'title', 'text' => 'Overview' ),
						array( 'type' => 'text', 'text' => 'Senior software engineer with 10+ years building and maintaining production systems - Laravel backends, AI workflow automation, API integrations, Magento 2 and WooCommerce stores, WordPress plugins and themes development, and HubSpot websites.' ),
						array( 'type' => 'title', 'text' => 'Professional Experience' ),
						array( 'type' => 'company', 'name' => 'Pronexis', 'dates' => 'Aug. 2024 – Dec. 2026' ),
						array(
							'type'   => 'role',
							'title'  => 'Software Engineer',
							'points' => array(
								'Built AI-powered workflow automation for inbound BPO operations using ConnexAI, Vapi and Laravel, enabling intelligent routing and backend AI processing.',
								'Built real-time voice AI agents on Twilio ConversationRelay and Twilio APIs, using Node.js WebSocket servers with Deepgram Flux speech recognition and ElevenLabs voices.',
								'Orchestrated LLM workflows and tool-calling with LangChain and LangGraph through AI endpoints that process AI-driven workflows.',
								'Integrated Google Calendar, ServiceMinder, ServiceTitan, Housecall Pro and GoHighLevel into AI workflows.',
								'Migration of legacy native PHP applications to Laravel, with REST APIs and backend services consumed by Next.js and React.js frontends.',
								'Custom business modules and enterprise system enhancements, plus performance optimization, debugging and production maintenance.',
							),
						),
						array( 'type' => 'skills', 'text' => 'PHP, Laravel, NodeJS, WebSockets, TypeScript, REST API, ReactJS, NextJS, Tailwind, Bootstrap, CSS, jQuery, Vanilla JavaScript, HTML, Twilio Services, Twilio ConversationRelay, ConnexAI Athena, Vapi AI, LangChain, LangGraph, Zapier, n8n, Deepgram Flux, ElevenLabs, Google Calendar, ServiceMinder, ServiceTitan, Housecall Pro, GoHighLevel, MySQL, AI Assistants (Codex, Claude, Junie), Git' ),
						array( 'type' => 'company', 'name' => 'WP Salad - Tickera', 'dates' => 'Nov. 2019 – Dec. 2026' ),
						array(
							'type'   => 'role',
							'title'  => 'Senior PHP | WordPress Plugin Developer',
							'points' => array(
								'Ownership of the development, maintenance, and ongoing evolution of Tickera, a WordPress event ticketing platform, including its add-on ecosystem.',
								'Designed and developed advanced ticketing features and add-ons, including interactive seating charts, ticket template/design tools, Gutenberg blocks, barcode scanning and validation, serial ticket codes, and custom checkout forms and fields.',
								'Built and maintained integrations with WooCommerce, Mailchimp, Firebase, and 15+ international payment gateways, including Stripe, PayPal, Authorize.Net, Braintree, PayU, and 2Checkout.',
								'Troubleshot and resolved complex issues across the plugin and its integrations, ensuring stability and compatibility with evolving WordPress and WooCommerce environments.',
							),
						),
						array( 'type' => 'skills', 'text' => 'PHP, WordPress, REST API, MySQL, Vanilla JavaScript, NodeJS, ReactJS, jQuery, Redux, CSS, Bootstrap, Tailwind, HTML, AI Assistants (Claude, Codex, Junie), Postman, Git' ),
						array( 'type' => 'company', 'name' => 'Freelance', 'dates' => 'Sept. 2016 – Aug. 2024' ),
						array(
							'type'   => 'role',
							'title'  => 'Full Stack PHP Developer',
							'points' => array(
								'Full stack PHP web development not limited to e-commerce websites using Magento, WordPress WooCommerce, Laravel, HubSpot websites, Joomla CMS, Drupal, system integration and automation.',
							),
						),
					),
				),
				array(
					'side' => array(
						array(
							'type'  => 'entries',
							'title' => 'AFFILIATIONS',
							'class' => 'affiliations',
							'items' => array(
								array( 'text' => "Mindanao Institute of\nComputer Engineers Inc", 'italic' => true, 'note' => 'School Representative (2012 - 2013)' ),
								array( 'text' => "Association of Computer\nEngineering Students", 'italic' => true, 'note' => 'Public Information Officer (2013)' ),
							),
						),
						array(
							'type'  => 'tools',
							'title' => 'TOOLS',
							'items' => array(
								array( 'label' => 'IDE', 'value' => 'VSCode' ),
								array( 'label' => 'Text Editor', 'value' => 'Sublime Text 3' ),
								array( 'label' => 'Version Control', 'value' => 'Git' ),
								array( 'label' => 'Repository', 'value' => 'GitHub' ),
								array( 'label' => 'FTP/SSH', 'value' => 'FileZilla, Terminal' ),
								array( 'label' => 'Database Visual Tool', 'value' => 'MYSQL Workbench' ),
								array( 'label' => 'Local Environment', 'value' => 'Homebrew, Docker' ),
								array( 'label' => 'API Tool', 'value' => 'Postman' ),
								array( 'label' => 'AI Assistant & Agent', 'value' => "Claude, Codex,\nHermes Agent, Orca" ),
							),
						),
					),
					'main' => array(
						// Continued from the previous page.
						array(
							'type'   => 'points',
							'points' => array(
								'Data migration such as Magento 1.9x to 2.x and WordPress custom post types.',
								'System development using Laravel Framework, Backpack, AdminLTE, Vue.js.',
								'DevOps for any Linux-based servers.',
							),
						),
						array( 'type' => 'skills', 'text' => 'PHP, Python, Magento, Laravel, WooCommerce, HubSpot, Joomla, Drupal, React Native, ReactJS, VueJS, NodeJS, TypeScript, Knockout JS, jQuery, REST API, MySQL, Vanilla JavaScript, Redux, CSS, HTML, AI Workflows, Zapier, n8n, AWS, Docker, CI/CD' ),
						array( 'type' => 'company', 'name' => 'Crylls Inc.', 'dates' => 'Sept. 2016 – Aug. 2019' ),
						array(
							'type'   => 'role',
							'title'  => 'Ecommerce Web Development Team Lead',
							'dates'  => 'Feb. 2019 – Aug. 2019',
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
							'type'   => 'role',
							'title'  => 'Magento Developer',
							'dates'  => 'Sept. 2016 – Feb. 2019',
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
						array( 'type' => 'company', 'name' => 'Sharesource Pty Ltd', 'dates' => 'Jul. 2013 – Sept. 2016' ),
						array(
							'type'   => 'role',
							'title'  => 'PHP Developer',
							'dates'  => 'Oct. 2015 – Sept. 2016',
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
							'type'   => 'role',
							'title'  => 'Office Manager / Digital Specialist',
							'dates'  => 'Oct. 2014 – Oct. 2015',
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
							'type'   => 'role',
							'title'  => 'Administrative Support',
							'dates'  => 'Jul. 2013 – Oct. 2014',
							'points' => array(
								'Database management, maintaining customer and lead records in Zoho CRM and Salesforce CRM.',
								'Liaising.',
							),
						),
					),
				),
				array(
					'side' => array(),
					'main' => array(
						// Continued from the previous page.
						array(
							'type'   => 'points',
							'points' => array(
								'Lead generation, sourcing and tracking leads through Zoho CRM and Salesforce CRM, with email campaigns in Mailchimp.',
								'Company\'s WordPress website maintenance.',
								'Basic computer network design and implementation.',
								'Data entries.',
							),
						),
						array( 'type' => 'company', 'name' => 'ABS-CBN', 'dates' => 'Jun. 2013 – Jun. 2018' ),
						array(
							'type'   => 'role',
							'title'  => 'Game Hardware / Software Engineer',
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
						array( 'type' => 'company', 'name' => 'Baarde’s Learning Center', 'dates' => 'Nov. 2012 – Mar. 2013' ),
						array(
							'type'   => 'role',
							'title'  => 'Private Tutor',
							'points' => array(
								'Subjects: Geometry and Chemistry.',
							),
						),
					),
				),
			),
		),
	);
}
