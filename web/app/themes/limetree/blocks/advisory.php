<?php /* About us: advisory board. Kop links, rechts per persoon een rij met rond portret, naam en rol; bio klapt open. Figma 425:983. */ ?>
<section class="lt-advisory" data-header="light" aria-labelledby="advisory-title" data-advisory>
	<div class="lt-advisory__head" data-reveal>
		<h2 id="advisory-title"><?php echo esc_html(get_sub_field('title')); ?></h2>
		<p><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<ul class="lt-advisory__list" data-reveal>
		<?php foreach (lt_team('advisory') as $i => $m) : ?>
			<li class="lt-advisory__item<?php echo $i === 0 ? ' is-active' : ''; ?>" data-member="<?php echo $i; ?>">
				<div class="lt-advisory__row">
					<span class="lt-advisory__avatar" aria-hidden="true"><?php echo !empty($m['avatar']) ? lt_image($m['avatar'], 'thumbnail', []) : esc_html(mb_substr($m['name'], 0, 1)); ?></span>
					<span class="lt-advisory__who">
						<span class="lt-advisory__name"><?php echo esc_html($m['name']); ?></span>
						<span class="lt-advisory__role"><?php echo esc_html($m['role']); ?></span>
					</span>
					<button class="lt-advisory__toggle" type="button" aria-expanded="false" aria-controls="bio-<?php echo $i; ?>">View bio <i aria-hidden="true">+</i></button>
				</div>
				<div class="lt-advisory__bio" id="bio-<?php echo $i; ?>"><div><p><?php echo esc_html($m['bio'] ?: '[…]'); ?></p></div></div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
