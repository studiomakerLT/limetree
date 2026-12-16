<?php /* About us: foto met witte kaart erover (kop + tekst), daaronder de kolommen rechts uitgelijnd. Figma 425:915 en 554:3951. */ ?>
<section class="lt-tphoto lt-cut-section" data-header="light" aria-labelledby="tphoto-title">
	<div class="lt-tphoto__img" data-reveal>
		<?php echo lt_image(get_sub_field('image'), 'full', []); ?>
		<div class="lt-tphoto__card">
			<h2 id="tphoto-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
			<p><?php echo esc_html(get_sub_field('text')); ?></p>
		</div>
	</div>
	<?php if (have_rows('columns')) : ?>
		<div class="lt-tphoto__cols">
			<?php while (have_rows('columns')) : the_row(); ?>
				<div data-reveal>
					<h3><?php echo esc_html(get_sub_field('title')); ?></h3>
					<p><?php echo esc_html(get_sub_field('text')); ?></p>
				</div>
			<?php endwhile; ?>
		</div>
	<?php endif; ?>
</section>
