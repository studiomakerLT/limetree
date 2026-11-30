<?php
/* FAQ: tekst links sticky, accordion rechts. Eerste vraag staat open. */
$email = lt_email();
?>
<div class="lt-stack" data-stack>
	<section class="lt-faq" id="faq" data-header="light" aria-labelledby="faq-title">
		<div class="lt-faq__intro">
			<div class="lt-faq__sticky" data-reveal>
				<?php if ($eyebrow = get_sub_field('eyebrow')) : ?><p class="lt-eyebrow lt-eyebrow--muted"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
				<h2 id="faq-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
				<p><?php echo esc_html(get_sub_field('text')); ?></p>
				<div class="lt-faq__contact">
					<div class="lt-faq__avatars">
						<?php foreach (get_sub_field('avatars') ?: [] as $avatar) echo lt_image($avatar, 'thumbnail'); ?>
					</div>
					<p><?php echo esc_html(get_sub_field('contact_text')); ?></p>
					<div class="lt-faq__mailrow">
						<button class="lt-faq__copy" type="button" data-copy="<?php echo esc_attr($email); ?>" aria-label="Copy e-mail address">
							<svg viewBox="0 0 16 16" aria-hidden="true"><rect x="5.5" y="5.5" width="8" height="8" rx="1"/><path d="M10.5 3.5v-1h-8v8h1"/></svg>
							<span class="lt-faq__copied" role="status"></span>
						</button>
						<a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
					</div>
				</div>
			</div>
		</div>
		<div class="lt-faq__list" data-lt-faq>
			<?php $n = 0; while (have_rows('items')) : the_row(); $n++; $open = $n === 1; ?>
				<div class="lt-faq__item<?php echo $open ? ' is-open' : ''; ?>">
					<h3><button class="lt-faq__q" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="faq-<?php echo $n; ?>" id="faq-q-<?php echo $n; ?>">
						<span><?php echo esc_html(get_sub_field('question')); ?></span>
						<span class="lt-faq__icon" aria-hidden="true"><i></i><i></i></span>
					</button></h3>
					<div class="lt-faq__a" id="faq-<?php echo $n; ?>" role="region" aria-labelledby="faq-q-<?php echo $n; ?>">
						<div><?php echo wpautop(esc_html(get_sub_field('answer'))); ?></div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</section>
</div>
