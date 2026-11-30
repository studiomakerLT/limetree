<div class="lt-stack" data-stack>
	<section class="lt-cta lt-cut-section" data-header="dark" data-inview id="contact">
		<div class="lt-cta__bg" aria-hidden="true">
			<?php echo lt_image(get_sub_field('image'), 'full', ['alt' => '']); ?>
		</div>
		<div class="lt-cta__content" data-reveal>
			<h2><?php echo lt_lines(get_sub_field('title')); ?></h2>
			<p><?php echo esc_html(get_sub_field('text')); ?></p>
			<?php lt_button(get_sub_field('button'), 'white'); ?>
		</div>
	</section>
</div>
