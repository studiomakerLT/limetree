<?php
/* Projecten: projectslider met de projecten uit het menu Projecten. Zonder keuze de nieuwste twee. De weergave staat in parts/show.php. */
$projects = get_sub_field('projects') ?: get_posts(['post_type' => 'project', 'numberposts' => 2]);
get_template_part('parts/show', null, [
	'id'    => 'proof',
	'title' => get_sub_field('title'),
	'text'  => get_sub_field('text'),
	'cards' => lt_project_cards($projects),
]);
