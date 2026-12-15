<?php
/* Pagina's met secties (Contact, About us, Oil & gas). Zonder secties valt hij terug op de gewone inhoud van index.php. */
if (!function_exists('have_rows') || !have_rows('page_sections')) {
	require get_template_directory() . '/index.php';
	return;
}
get_header();

$prev_bg = '';
while (have_rows('page_sections')) {
	the_row();
	$layout = get_row_layout();
	// De schuine hoek rechtsboven toont de kleur van de sectie erboven; elke sectie schuift (net als op de homepage) over de vorige heen.
	printf('<div class="lt-secwrap lt-stack" data-stack%s>', $prev_bg ? ' style="background:' . esc_attr($prev_bg) . '"' : '');
	get_template_part('blocks/' . $layout);
	echo '</div>';
	$prev_bg = lt_section_bg($layout, get_sub_field('bg'));
}

get_footer();
