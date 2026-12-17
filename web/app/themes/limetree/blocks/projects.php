<?php
/* Projecten: dezelfde slider als op Oil & gas, gevuld met de projecten uit de backend (zonder keuze de twee nieuwste). */
$projects = get_sub_field('projects') ?: get_posts(['post_type' => 'project', 'numberposts' => 2]);
$cards = lt_project_cards($projects);
echo '<div class="lt-stack" data-stack>';
get_template_part('parts/show', null, [
	'id'    => 'projects',
	'title' => get_sub_field('title'),
	'text'  => get_sub_field('intro'),
	'cards' => $cards,
]);
echo '</div>';
