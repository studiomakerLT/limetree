<section class="lt-advisory lt-cut-section" data-header="light" aria-labelledby="advisory-title" data-advisory>
	<div class="lt-advisory__head" data-reveal>
		<h2 id="advisory-title"><?php echo esc_html(get_sub_field('title')); ?></h2>
		<p><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<div class="lt-advisory__portraits" aria-hidden="true">
		<?php $members = lt_team('advisory'); foreach ($members as $i => $m) : ?>
			<figure class="<?php echo $i === 0 ? 'is-active' : ''; ?>" data-portrait="<?php echo $i; ?>">
				<?php if (!empty($m['avatar'])) : echo lt_image($m['avatar'], 'medium', []); else : ?><span>[Portrait <?php echo esc_html($m['name']); ?>]</span><?php endif; ?>
			</figure>
		<?php endforeach; ?>
	</div>
	<ul class="lt-advisory__list" data-reveal>
		<?php foreach ($members as $i => $m) : ?>
			<li class="lt-advisory__item<?php echo $i === 0 ? ' is-active' : ''; ?>" data-member="<?php echo $i; ?>">
				<div class="lt-advisory__row">
					<span class="lt-advisory__name"><?php echo esc_html($m['name']); ?></span>
					<span class="lt-advisory__role"><?php echo esc_html($m['role']); ?></span>
					<button class="lt-advisory__toggle" type="button" aria-expanded="false" aria-controls="bio-<?php echo $i; ?>">View bio <i aria-hidden="true">+</i></button>
				</div>
				<div class="lt-advisory__bio" id="bio-<?php echo $i; ?>"><div><p><?php echo esc_html($m['bio'] ?: '[…]'); ?></p></div></div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
