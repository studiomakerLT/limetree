<?php
/* Projecten: dezelfde slider als op Oil & gas, gevuld met de projecten uit de backend (zonder keuze de twee nieuwste). */
$projects = get_sub_field('projects') ?: get_posts(['post_type' => 'project', 'numberposts' => 2]);
$cards = [];
foreach ($projects as $project) {
	$photos = get_field('photos', $project) ?: [];
	if (!$photos && ($thumb = get_post_thumbnail_id($project))) $photos = [$thumb];
	$cards[] = [
		'title'   => get_the_title($project),
		'client'  => get_field('client', $project),
		'logo'    => get_field('client_logo', $project),
		'tag'     => '',
		'text'    => get_field('summary', $project),
		'bullets' => get_field('bullets', $project),
		'note'    => get_field('note', $project),
		'button'  => get_field('button', $project),
		'photos'  => $photos,
	];
}
echo '<div class="lt-stack" data-stack>';
get_template_part('parts/show', null, [
	'id'    => 'projects',
	'title' => get_sub_field('title'),
	'text'  => get_sub_field('intro'),
	'cards' => $cards,
]);
echo '</div>';
