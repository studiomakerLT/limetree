<?php
get_header();

if (function_exists('have_rows') && have_rows('sections')) {
	while (have_rows('sections')) {
		the_row();
		get_template_part('blocks/' . get_row_layout());
	}
}

get_footer();
