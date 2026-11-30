<?php
/* Losse pagina's, projecten en berichten: titel, uitgelichte afbeelding en inhoud. */
get_header();
while (have_posts()) : the_post(); ?>
	<article class="lt-page" data-header="light">
		<h1><?php the_title(); ?></h1>
		<?php if (has_post_thumbnail()) : ?><div class="lt-page__img"><?php the_post_thumbnail('full'); ?></div><?php endif; ?>
		<div class="lt-page__content"><?php the_content(); ?></div>
	</article>
<?php endwhile;
get_footer();
