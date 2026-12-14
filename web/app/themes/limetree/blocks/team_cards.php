<section class="lt-tcards lt-cut-section" id="team" data-header="light" aria-labelledby="tcards-title">
	<div class="lt-tcards__head" data-reveal>
		<h2 id="tcards-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<div class="lt-tcards__row">
		<?php $n = 0; foreach (lt_team('limetree') as $person) : $n++; $email = $person['email']; ?>
			<article class="lt-tcard" data-tcard data-reveal style="--d:<?php echo ($n - 1) * 100; ?>ms">
				<?php echo lt_image($person['portrait'] ?: $person['avatar'], 'large', ['class' => 'lt-tcard__img']); ?>
				<div class="lt-tcard__shade" aria-hidden="true"></div>
				<div class="lt-tcard__info">
					<h3><?php echo esc_html($person['name']); ?></h3>
					<p><?php echo esc_html($person['role']); ?></p>
					<ul>
						<?php foreach (lt_list($person['pills']) as $pill) : ?><li><?php echo esc_html($pill); ?></li><?php endforeach; ?>
					</ul>
				</div>
				<div class="lt-tcard__more" id="tcard-<?php echo $n; ?>" aria-hidden="true">
					<h4><?php echo esc_html($person['name']); ?></h4>
					<p class="lt-tcard__role"><?php echo esc_html($person['role']); ?></p>
					<p class="lt-tcard__bio"><?php echo esc_html($person['bio']); ?></p>
					<?php if ($email) : ?><a href="mailto:<?php echo esc_attr($email); ?>" tabindex="-1"><?php echo esc_html($email); ?></a><?php endif; ?>
				</div>
				<button class="lt-tcard__plus" type="button" aria-expanded="false" aria-controls="tcard-<?php echo $n; ?>" aria-label="More about <?php echo esc_attr($person['name']); ?>"><i></i><i></i></button>
			</article>
		<?php endforeach; ?>
		<div class="lt-tcards__apply" data-reveal style="--d:200ms">
			<div>
				<h3><?php echo lt_lines(get_sub_field('apply_title')); ?></h3>
				<p><?php echo esc_html(get_sub_field('apply_text')); ?></p>
			</div>
			<?php lt_button(get_sub_field('apply_button'), 'white'); ?>
		</div>
	</div>
</section>
