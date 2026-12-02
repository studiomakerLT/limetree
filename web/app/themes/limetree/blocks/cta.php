<div class="lt-stack" data-stack>
	<section class="lt-cta lt-cut-section" data-header="dark" data-inview id="contact">
		<div class="lt-cta__bg" aria-hidden="true">
			<?php echo lt_image(get_sub_field('image'), 'full', ['alt' => '']); ?>
		</div>
		<div class="lt-cta__content" data-reveal>
			<h2><?php echo lt_lines(get_sub_field('title')); ?></h2>
			<p><?php echo esc_html(get_sub_field('text')); ?></p>
			<div class="lt-cta__actions">
				<?php lt_button(get_sub_field('button'), 'white'); ?>
				<?php if ($link = get_sub_field('link')) : ?>
					<a class="lt-cta__link" href="<?php echo esc_url(lt_url($link['url'])); ?>"<?php echo $link['target'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($link['title']); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</div>
