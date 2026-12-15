<?php
/* Bewijs: projectslider met eigen kaarten. De weergave staat in parts/show.php. */
get_template_part('parts/show', null, [
	'id'    => 'proof',
	'title' => get_sub_field('title'),
	'text'  => get_sub_field('text'),
	'cards' => get_sub_field('cards') ?: [],
]);
