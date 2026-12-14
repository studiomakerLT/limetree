<section class="lt-cdirect lt-cut-section" data-header="light" aria-labelledby="cdirect-title">
	<div class="lt-cdirect__left" data-reveal>
		<h2 id="cdirect-title"><?php echo esc_html(get_sub_field('heading')); ?></h2>
		<div class="lt-cdirect__card">
			<span class="lt-cdirect__label"><?php echo esc_html(get_sub_field('address_label')); ?></span>
			<div class="lt-cdirect__row">
				<button class="lt-faq__copy" type="button" data-copy="<?php echo esc_attr(str_replace("\n", ', ', trim(str_replace("\r", '', (string) get_sub_field('address'))))); ?>" data-copied-text="Address copied" aria-label="Copy address">
					<svg viewBox="0 0 16 16" aria-hidden="true"><rect x="5.5" y="5.5" width="8" height="8" rx="1"/><path d="M10.5 3.5v-1h-8v8h1"/></svg>
					<span class="lt-faq__copied" role="status"></span>
				</button>
				<a href="<?php echo esc_url(get_sub_field('maps_url')); ?>" target="_blank" rel="noopener"><?php echo lt_lines(get_sub_field('address')); ?></a>
			</div>
		</div>
	</div>

	<div class="lt-cdirect__right" data-reveal style="--d:120ms">
		<h2><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<div class="lt-cdirect__people lt-cut-card-static">
			<p><strong><?php echo esc_html(get_sub_field('lead')); ?></strong><br><?php echo esc_html(get_sub_field('sub')); ?></p>
			<?php foreach (array_filter(lt_team('limetree'), fn($p) => !empty($p['email'])) as $person) : $email = $person['email']; ?>
				<div class="lt-cdirect__person">
					<div class="lt-cdirect__who">
						<?php echo lt_image($person['avatar'], 'medium', []); ?>
						<a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html('Mail ' . lt_first_name($person['name'])); ?></a>
					</div>
					<div class="lt-cdirect__bio">
						<strong><?php echo esc_html($person['role']); ?></strong>
						<p><?php echo esc_html($person['bio']); ?></p>
						<strong><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></strong>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
