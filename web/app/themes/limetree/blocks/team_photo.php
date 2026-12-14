<section class="lt-tphoto lt-cut-section" data-header="light" aria-labelledby="tphoto-title">
	<div class="lt-tphoto__head" data-reveal>
		<h2 id="tphoto-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<div class="lt-tphoto__img" data-reveal><?php echo lt_image(get_sub_field('image'), 'full', []); ?></div>
	<div class="lt-tphoto__cols">
		<?php while (have_rows('columns')) : the_row(); ?>
			<div data-reveal>
				<h3><?php echo esc_html(get_sub_field('title')); ?></h3>
				<p><?php echo esc_html(get_sub_field('text')); ?></p>
			</div>
		<?php endwhile; ?>
	</div>
</section>
