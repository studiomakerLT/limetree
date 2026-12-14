<?php $dark = get_sub_field('bg') === 'dark'; ?>
<section class="lt-visit<?php echo $dark ? ' lt-visit--dark lt-cut-section' : ''; ?>" data-header="<?php echo $dark ? 'dark' : 'light'; ?>" aria-labelledby="visit-title">
	<div class="lt-visit__frame">
		<?php echo lt_image(get_sub_field('image'), 'full', ['class' => 'lt-visit__img' . (get_sub_field('flip') ? ' is-flipped' : '')]); ?>
		<div class="lt-visit__leaf" aria-hidden="true"><?php echo lt_svg('leaf-cut'); ?></div>
		<div class="lt-visit__card" data-reveal>
			<h2 id="visit-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
			<div class="lt-visit__text"><?php echo wpautop(esc_html(get_sub_field('text'))); ?></div>
			<?php lt_button(get_sub_field('button'), ''); ?>
		</div>
	</div>
	<?php if ($dark && get_sub_field('below_title')) : ?>
		<div class="lt-visit__below" data-reveal>
			<h2><?php echo esc_html(get_sub_field('below_title')); ?></h2>
			<div>
				<p><?php echo esc_html(get_sub_field('below_text')); ?></p>
				<?php lt_button(get_sub_field('below_button'), 'outline-white', false); ?>
			</div>
		</div>
	<?php endif; ?>
</section>
