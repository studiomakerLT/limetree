<?php
/**
 * Maakt de pagina's Contact, About us en Oil & gas aan met de teksten uit het ontwerp.
 * Draai met:  wp eval-file web/app/themes/limetree/seed/pages.php
 * Veilig om vaker te draaien: een pagina die al secties heeft blijft ongemoeid,
 * zodat ingevulde teksten nooit worden overschreven. Met FORCE=1 worden de secties wel opnieuw gezet.
 */
if (!defined('WP_CLI')) exit;

function lt_seed_image($file) {
	global $wpdb;
	// Dubbele foto's zijn opgeruimd (seed/dedupe-media.php): deze namen wijzen naar de beste versie.
	$alias = ['og-frames.jpg' => 'f336e95b13.jpg', 'about-intro.jpg' => '36cfc57ba3.jpg', 'team-india.jpg' => '1a690c234e.jpg', 'og-hero.jpg' => 'og-hero.jpg'];
	if (!empty($alias[$file]) && $alias[$file] !== $file) {
		$id = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file' AND meta_value REGEXP %s LIMIT 1", '(^|/)' . preg_quote(pathinfo($alias[$file], PATHINFO_FILENAME)) . '(-scaled)?\\.jpg$'));
		if ($id) return (int) $id;
	}
	$path = __DIR__ . "/img/$file";
	if (!is_readable($path)) return 0;
	$existing = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_lt_seed' AND meta_value = %s LIMIT 1", $file));
	if ($existing) return (int) $existing;
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$tmp = wp_tempnam($file);
	copy($path, $tmp);
	$id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, pathinfo($file, PATHINFO_FILENAME));
	if (is_wp_error($id)) { WP_CLI::warning("Afbeelding $file: " . $id->get_error_message()); return 0; }
	update_post_meta($id, '_lt_seed', $file);
	return $id;
}

function lt_seed_page($slug, $title, $rows, $parent_slug = '') {
	$parent = $parent_slug ? get_page_by_path($parent_slug) : null;
	$path = $parent_slug ? "$parent_slug/$slug" : $slug;
	$page = get_page_by_path($path) ?: ($parent ? get_page_by_path($slug) : null); // een bestaande pagina op het hoofdniveau wordt onder de ouder gehangen
	$args = ['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_parent' => $parent ? $parent->ID : 0];
	if ($page) {
		if ($parent && (int) $page->post_parent !== $parent->ID) wp_update_post(['ID' => $page->ID, 'post_parent' => $parent->ID]);
		$id = $page->ID;
	} else {
		$id = wp_insert_post($args);
		WP_CLI::log("Pagina '$title' aangemaakt (#$id).");
	}
	if (get_field('page_sections', $id) && !getenv('FORCE')) {
		WP_CLI::log("'$title' heeft al secties, overgeslagen.");
		return $id;
	}
	update_field('page_sections', $rows, $id);
	WP_CLI::success("'$title' gevuld met " . count($rows) . ' secties.');
	return $id;
}


/* ---------- Team (menu Team): eenmalig vullen, bestaande personen blijven staan ---------- */
if (!get_posts(['post_type' => 'lt_team', 'numberposts' => 1, 'post_status' => 'any'])) {
	$people = [
		['Mike Pont', 'limetree', 'Engineering and fabrication', 'mpont@limetree-systems.com', 'mike.avif', 'card-mike.avif', "Design\nBuild", 'Mike discusses your technical question and how it translates into design and execution. His background is in engineering and fabrication at Frames and Plug Power.'],
		['Vince van Goozen', 'limetree', 'Project execution and procurement', 'vvangoozen@limetree-systems.com', 'vince.avif', 'card-vince.avif', "Schedule\nSuppliers", 'Vince discusses the execution, procurement and organisation of your project. He knows the route from order to handover from his work at Frames and Plug Power.'],
		['Frans', 'advisory', 'Advisory board · RMS', '', '', '', '', ''],
		['Ronald', 'advisory', 'Advisory board · RMS', '', '', '', '', ''],
	];
	foreach ($people as $i => $x) {
		$id = wp_insert_post(['post_type' => 'lt_team', 'post_status' => 'publish', 'post_title' => $x[0], 'menu_order' => $i + 1]);
		update_post_meta($id, 'group', $x[1]); update_post_meta($id, '_group', 'field_lt_t_group');
		$vals = ['role' => $x[2], 'email' => $x[3], 'pills' => $x[6], 'bio' => $x[7]];
		if ($x[4]) $vals['avatar'] = lt_seed_image($x[4]);
		if ($x[5]) $vals['portrait'] = lt_seed_image($x[5]);
		foreach ($vals as $k => $v) { update_post_meta($id, $k, $v); update_post_meta($id, '_' . $k, 'field_lt_t_' . $k); }
	}
	WP_CLI::success('Team gevuld.');
}

/* ---------- Klantlogo's (wit, transparant): alleen met LOGOS=1, vervangt de lijst in Site instellingen ---------- */
if (getenv('LOGOS')) {
	$logos = [['Frames', 'frames', 1], ['Plug', 'plug', 0], ['Alpha ECC', 'alpha-ecc', 1], ['NEWES', 'newes', 0], ['Power to Hydrogen', 'power-to-hydrogen', 0], ['Wasco', 'wasco', 0], ['VDL', 'vdl', 0]];
	$rows = [];
	foreach ($logos as $l) $rows[] = ['image' => lt_seed_image("client-{$l[1]}.png"), 'name' => $l[0], 'wide' => $l[2]];
	update_field('client_logos', $rows, 'option');
	WP_CLI::success('Klantlogo\'s gezet.');
}

/* ---------- Alt teksten voor alle foto's: vult alleen lege alt teksten, eigen invoer blijft staan ---------- */
global $wpdb;
$lt_alts = [
	'f336e95b13' => 'Process skid in a steel frame on a pallet, outdoors under a cloudy sky',
	'8c45d08003' => 'Close-up of a stainless steel pipe with a ball valve on a green frame',
	'f0b59c3128' => 'Process skid with pipework and vessels in a steel frame',
	'1a690c234e' => 'Two engineers in a meeting at the Limetree office, with a colleague joining by video call',
	'dea45c09b6' => 'Refinery with distillation columns and pipework',
	'1aa9f073fc' => 'Engineer at a desk in the Limetree office, colleagues talking behind him',
	'234cff17ae' => 'The four people of Limetree Systems standing together and laughing',
	'ba6344d750' => 'Engineer working at the office', '45e09bc20c' => 'Close-up of a ball valve on a skid', '0f04b6d1de' => 'Line drawing of a skid',
	'e92f8f6d88' => 'Refinery with oil and gas installations', '6d35acc0d7' => 'Engineering team working on new technology',
	'36cfc57ba3' => 'The Limetree engineering team at work in the office',
	'17892478f0' => 'Mike Pont', 'cd3dc154fc' => 'Vince van Goozen', 'mike' => 'Mike Pont', 'vince' => 'Vince van Goozen',
	'card-mike' => 'Portrait of Mike Pont', 'card-vince' => 'Portrait of Vince van Goozen',
	'visit' => 'Mike Pont at his desk in the Limetree office, in front of the logo wall',
	'about-intro' => 'Engineer working at a desk while two colleagues talk behind him',
	'team-india' => 'Two Limetree colleagues at a table, in conversation with the team in India on a video screen',
	'og-hero' => 'Refinery with distillation columns and pipework at dusk',
	'og-skid' => '3D model of a chemical injection skid with two vessels, a pump and a control cabinet on a green base frame',
	'og-project' => 'Chemical injection package under construction in a workshop',
	'og-frames' => 'Chemical injection skid on a quay, ready for transport',
	'client-frames' => 'Frames', 'client-plug' => 'Plug', 'client-alpha-ecc' => 'Alpha ECC', 'client-newes' => 'NEWES, New Energy Services',
	'client-power-to-hydrogen' => 'Power to Hydrogen', 'client-wasco' => 'Wasco', 'client-vdl' => 'VDL',
];
for ($i = 1; $i <= 12; $i++) $lt_alts[sprintf('og-show-%02d', $i)] = 'Chemical injection package with a yellow steel frame and walkway in the workshop, view ' . $i . ' of 12';
$lt_alts['og-show-13'] = 'Chemical injection skid on a quay, ready for transport';
foreach ($lt_alts as $base => $alt) {
	$ids = $wpdb->get_col($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file' AND (meta_value REGEXP %s)", '/' . preg_quote($base) . '(-scaled)?\\.[a-z]+$'));
	foreach ($ids as $id) if (!get_post_meta($id, '_wp_attachment_image_alt', true)) update_post_meta($id, '_wp_attachment_image_alt', $alt);
}
WP_CLI::success('Alt teksten gezet.');

$maps = 'https://www.google.com/maps/search/?api=1&query=Leidse+Schouw+2%2C+2408+AE+Alphen+aan+den+Rijn';

/* ---------- Contact ---------- */
lt_seed_page('contact', 'Contact', [
	[
		'acf_fc_layout' => 'page_intro',
		'title' => "Just put your project\non the table.",
		'text'  => 'A specification, first layout, technology concept or drawing package is enough for a conversation. Do bring the difficult points too. Then we make a plan together.',
	],
	[
		'acf_fc_layout' => 'contact_direct',
		'heading'       => 'Contact',
		'address_label' => 'Address',
		'address'       => "Leidse Schouw 2 (Unit B11)\n2408 AE Alphen aan den Rijn",
		'maps_url'      => $maps,
		'title'         => "You talk to the people\nwho run the work.",
		'lead'          => '',
		'sub'           => 'Mike and Vince know each other’s work and complement each other. Their experience runs from engineering and component selection to procurement, fabrication and handover.',
	],
	[
		'acf_fc_layout' => 'visit',
		'image'  => lt_seed_image('visit.jpg'),
		'title'  => 'Let’s make an appointment first.',
		'text'   => 'Would you like to visit? Email Mike or Vince to set a time. Then we take the time to talk through your project.',
		'button' => ['title' => 'Find us here', 'url' => $maps, 'target' => '_blank'],
	],
]);

/* ---------- About us ---------- */
function lt_seed_front_cta_image() {
	foreach (get_field('sections', get_option('page_on_front')) ?: [] as $row) {
		if (($row['acf_fc_layout'] ?? '') === 'cta' && !empty($row['image'])) return is_array($row['image']) ? $row['image']['ID'] : $row['image'];
	}
	return 0;
}

lt_seed_page('about-us', 'About us', [
	[
		'acf_fc_layout' => 'page_intro',
		'title' => "Your project starts.\nWe’re already up to speed.",
	],
	[
		'acf_fc_layout' => 'visit',
		'bg'     => 'dark',
		'image'  => lt_seed_image('about-intro.jpg'),
		'flip'   => 1,
		'title'  => 'Outsourcing a custom package takes trust.',
		'text'   => "In the people who understand your question, direct the execution and stay approachable. At Limetree you meet those people directly: Mike Pont and Vince van Goozen.\n\nThey bring more than twenty years of experience from Frames and Plug Power. With a compact core team in the Netherlands and a permanent engineering team in India, they put that experience to work under their own name.",
		'button' => ['title' => 'Meet Mike and Vince', 'url' => '#team'],
		'below_title'  => 'Direction stays close.',
		'below_text'   => 'Your dedicated project manager and lead engineer work from the Netherlands. They guard the technical coherence and discuss the choices with your team.',
		'below_button' => ['title' => 'See our approach', 'url' => '/#process'],
	],
	[
		'acf_fc_layout' => 'team_photo',
		'title' => "The team is in place.\nThe lines are short.",
		'text'  => 'Mike and Vince trained our engineering team in India themselves. The people know how we work and build on earlier projects. We keep that technical core and add capacity per project.',
		'image' => lt_seed_image('team-india.jpg'),
		'columns' => [
			['title' => 'Knowledge stays in the team.', 'text' => 'A permanent technical core supports the project teams. Extra capacity connects to it. So staffing grows with the work and the knowledge built up stays available.'],
			['title' => 'The build site follows the assignment.', 'text' => 'We choose fabrication partners on technical requirements, capacity and project location. Limetree connects design, procurement, fabrication and integration and organises the factory test.'],
		],
	],
	[
		'acf_fc_layout' => 'figures',
		'title' => 'Ready from day one.',
		'items' => [
			['value' => '20+', 'text' => 'Years of experience, from Frames and Plug Power.'],
			['value' => '170+', 'text' => 'Oil and gas projects, including fabrication and integration in Europe, the Middle East and Asia.'],
			['value' => '1 + 5 MW', 'text' => 'Electrolyser platforms developed and delivered at Plug Power.'],
		],
	],
	[
		'acf_fc_layout' => 'team_cards',
		'title' => "You talk to the people\nwho run the work.",
		'text'  => 'Mike and Vince know each other’s work and complement each other. Their experience runs from engineering and component selection to procurement, fabrication and handover.',
		'apply_title'  => "Your craft.\nMore room.",
		'apply_text'   => 'Do you want to carry responsibility for work that actually gets built? Do you have experience in engineering or industrial project execution? Tell Mike or Vince what you can do and what you want to work on. An open application is welcome.',
		'apply_button' => ['title' => 'Send your open application', 'url' => '/contact/'],
	],
	[
		'acf_fc_layout' => 'advisory',
		'title' => 'Advice from RMS.',
		'text'  => 'Two authorities in the industry, Frans and Ronald of RMS, are part of Limetree’s advisory board.',
	],
	[
		'acf_fc_layout' => 'cta',
		'title'  => "Our team is ready.\nWhat shall we build for you?",
		'text'   => 'Your project does not have to be worked out to the last detail. Bring the difficult parts too. That is where the conversation starts.',
		'button' => ['title' => 'Let’s talk it through', 'url' => '/contact/'],
		'image'  => lt_seed_front_cta_image(),
	],
]);

/* ---------- Oil & gas ---------- */
lt_seed_page('services', 'Services', [], '');

lt_seed_page('oil-and-gas', 'Oil & gas', [
	[
		'acf_fc_layout' => 'og_hero',
		'title'       => "Chemical injection\npackages.",
		'title_muted' => 'Built to your specs.',
		'lead'        => 'Your enquiry is ready. Space is limited. The requirements are fixed. Limetree takes on the complete custom package: from design and procurement to fabrication, integration and factory testing.',
		'text'        => 'We know the FPSO market: Floating Production Storage and Offloading. Every metre of space counts, but operation and maintenance must stay simple too. We weigh that from the very first layout.',
		'button'      => ['title' => 'See the proof', 'url' => '#proof'],
		'button2'     => ['title' => 'Discuss your specifications', 'url' => '/contact/'],
		'image'       => lt_seed_image('og-hero.jpg'),
	],
	[
		'acf_fc_layout' => 'skid',
		'title' => "Everything has to fit.\nTogether too.",
		'text'  => 'Tanks, pumps, piping, instrumentation, cabling and junction boxes come together in one steel structure. Flow rate, pressure, available space and maintenance access determine the layout. We connect the parts into one tested package.',
		'image' => lt_seed_image('og-skid.png'),
		'labels' => [['label' => 'Tanks'], ['label' => 'Pumps'], ['label' => 'Piping'], ['label' => 'Instrumentation'], ['label' => 'Cabling'], ['label' => 'Junction boxes']],
		'principles' => [
			['title' => 'A sharp price starts with the setup.', 'text' => 'We keep our core team compact and deploy the engineering capacity needed where it counts. We align design, component selection and fabrication. That is how we build a substantiated lump-sum quote for the agreed scope.'],
			['title' => 'Qualified for the enquiry.', 'text' => 'Do you work with an approved vendor list? Put your qualification requirements to us. With our ISO 9001 certification, relevant experience and project approach we substantiate what Limetree can deliver within your project.'],
			['title' => 'One point of direction.', 'text' => 'Your project manager and lead engineer in the Netherlands run the work. They handle technical alignment with you and connect our permanent engineering team with suppliers and fabrication partners.'],
		],
	],
	[
		'acf_fc_layout' => 'proof',
		'title' => "The package has\nto prove it.",
		'text'  => 'And we are more than happy to be judged on facts.',
		'cards' => [
			[
				'title'   => 'Chemical injection package',
				'tag'     => 'Own Limetree project',
				'text'    => 'Limetree designed and delivered a chemical injection package with three skids, 40 pump heads and ten tank compartments. The complete package passed all tests successfully in 2026.',
				'bullets' => "3 skids\n40 pump heads, with 18 motors\n75.1 m³ tank volume, 10 compartments",
				'note'    => 'Injection flow rates from 0.21 to 36.8 litres per hour. Injection pressures from 2.5 to 143 barg.',
				'button'  => ['title' => 'Discuss your package', 'url' => '/contact/'],
				'photos'  => array_filter(array_map(fn($n) => lt_seed_image(sprintf('og-show-%02d.avif', $n)), range(1, 12))),
			],
			[
				'title'   => 'FPSO experience that comes with us',
				'client'  => 'Frames',
				'logo'    => (int) get_option('options_client_logos_0_image'),
				'tag'     => 'Previous work at Frames',
				'text'    => 'At Frames, Mike and Vince were responsible for sales, project execution and delivery of chemical injection systems. Their experience covers more than 170 oil and gas projects.',
				'bullets' => "170+ oil and gas projects in previous roles\n200,000 kg dry weight of packages worked on",
				'note'    => 'Project and figures describe previous project experience; they are not limits of what we offer today.',
				'button'  => ['title' => 'Discuss your package', 'url' => '/contact/'],
				'photos'  => [lt_seed_image('og-show-13.jpg')],
			],
		],
	],
	[
		'acf_fc_layout' => 'rfq',
		'title' => "Your enquiry becomes\na buildable package.",
		'text'  => 'We work out the technical and commercial starting points before we fix the order. We discuss open points with your team.',
		'steps' => [
			['title' => 'Specifications and scope', 'text' => 'Your technical specifications, pump data and available space form the basis. We work out a first layout and budget and discuss the compliance list in the technical clarification.'],
			['title' => 'Engineering and delivery', 'text' => 'After the order, your project manager and lead engineer direct the design. Limetree procures the components and organises fabrication and integration with the selected partners.'],
			['title' => 'Testing and handover', 'text' => 'During the Factory Acceptance Test (FAT) we test the complete package for the agreed operation, quality and completeness. Then follows handover with the agreed documentation.'],
		],
		'closing' => 'After delivery too, Limetree remains your trusted point of contact for the package supplied.',
	],
	[
		'acf_fc_layout' => 'scope_tabs',
		'title' => "A complete delivery\nstarts with a clear scope.",
		'tabs'  => [
			['title' => 'What we take on', 'items' => "Project management\nBasic and detail design\nProcurement and fabricated parts\nAssembly and tests\nPreservation, packing and delivery", 'note' => 'All of this can fall under one lump-sum order.'],
			['title' => 'What we align with you', 'items' => "Which data and document reviews your team provides.\nWhich connection points apply.\nWhich test and documentation requirements belong to the delivery.\nAnd who organises transport, placement and hook-up.", 'note' => 'We fix those boundaries up front.'],
		],
	],
	[
		'acf_fc_layout' => 'faq_page',
		'title' => "Good questions.\nBefore the quote.",
		'text'  => 'The things clients usually ask us first. Is yours not here? Ask us directly, you will get an answer from an engineer.',
		'contact_text' => 'More questions? Mike and Vince answer them personally.',
				'items' => [
			['question' => 'What information does Limetree need?', 'answer' => 'Send us the technical specifications, flow rates and pressures, pump data and available space or plot plan. Schedule, documentation requirements and desired delivery matter too. Is something missing? Then we discuss what is needed for a substantiated offer.'],
			['question' => 'How about qualifying Limetree as a supplier?', 'answer' => 'We discuss your requirements and supply the substantiation for your assessment of Limetree. If admission to your vendor list is needed before we may quote, we complete that process first.'],
			['question' => 'Can Limetree deliver as a subcontractor?', 'answer' => 'Yes. We handle the package within your larger project. We align scope, technical connection points and documentation with your team and organise the full execution of our agreements.'],
		],
	],
	[
		'acf_fc_layout' => 'cta',
		'title'  => "Your next enquiry?\nPut it to us.",
		'text'   => 'Discuss your specifications and qualification requirements with Mike or Vince. Then we make concrete which package Limetree can handle for you.',
		'button' => ['title' => 'Discuss your package', 'url' => '/contact/'],
		'image'  => lt_seed_front_cta_image(),
	],
], 'services');

/* ---------- Services (overzicht) en New technologies ---------- */
function lt_seed_expertise($i, $field) {
	foreach (get_field('sections', get_option('page_on_front')) ?: [] as $row) {
		if (($row['acf_fc_layout'] ?? '') === 'expertise') return $row['blocks'][$i][$field] ?? null;
	}
	return null;
}
function lt_seed_expertise_image($i) {
	$img = lt_seed_expertise($i, 'image');
	return is_array($img) ? ($img['ID'] ?? 0) : (int) $img;
}

lt_seed_page('new-technologies', 'New technologies', [
	/* Voorlopige opzet: alle tekst komt uit de homepage-kaart, in afwachting van de tekst van de tekstschrijver. */
	[
		'acf_fc_layout' => 'og_hero',
		'title'       => 'New technologies.',
		'title_muted' => '',
		'lead'        => 'No comprehensive set of specifications yet. What you do have is a concept and the ambition to bring it to market successfully.',
		'text'        => 'That step places strict demands on compliance and governance – and that is exactly where our experience lies.',
		'button'      => ['title' => 'Discuss your technology', 'url' => '/contact/'],
		'button2'     => [],
		'image'       => lt_seed_expertise_image(1),
	],
	[
		'acf_fc_layout' => 'scope_tabs',
		'title' => "We take that step\ntogether.",
		'tabs'  => [
			['title' => 'What we address early in the design', 'items' => "Process safety\nFunctional safety\nCompliance\nCosts", 'note' => 'We take that step together.'],
			['title' => 'What you bring', 'items' => "A concept.\nThe ambition to bring it to market successfully.", 'note' => 'No comprehensive set of specifications needed yet.'],
		],
	],
	[
		'acf_fc_layout' => 'cta',
		'title'  => "Your technology?\nPut it to us.",
		'text'   => 'Discuss your concept with Mike or Vince. Then we make concrete how we take the step to industry together.',
		'button' => ['title' => 'Discuss your technology', 'url' => '/contact/'],
		'image'  => lt_seed_front_cta_image(),
	],
], 'services');

$services = get_page_by_path('services');
if ($services && (!get_field('page_sections', $services->ID) || getenv('FORCE'))) {
	update_field('page_sections', [
		[
			'acf_fc_layout' => 'page_intro',
			'title' => "Simply bring us\nyour challenge.",
			'text'  => 'A chemical injection package, a technology that needs to make the step into industry, or drawings for your own shop floor: we know the work and we organise the execution.',
		],
		[
			'acf_fc_layout' => 'service_cards',
			'cards' => [
				['image' => lt_seed_expertise_image(0), 'title' => 'Oil and gas', 'text' => lt_seed_expertise(0, 'text'), 'link' => ['title' => 'Explore oil and gas', 'url' => '/services/oil-and-gas/']],
				['image' => lt_seed_expertise_image(1), 'title' => 'New technologies', 'text' => lt_seed_expertise(1, 'text'), 'link' => ['title' => 'Explore new technologies', 'url' => '/services/new-technologies/']],
			],
		],
		[
			'acf_fc_layout' => 'cta',
			'title'  => "Our team is ready.\nWhat shall we build for you?",
			'text'   => 'Your project does not have to be worked out to the last detail. Bring the difficult parts too. That is where the conversation starts.',
			'button' => ['title' => 'Let’s talk it through', 'url' => '/contact/'],
			'image'  => lt_seed_front_cta_image(),
		],
	], $services->ID);
	WP_CLI::success("'Services' gevuld.");
}
