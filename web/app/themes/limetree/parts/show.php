<?php
/* Projectslider (naar Osmo Showcase Slider), gedeeld door de blokken Bewijs en Projecten: twee kaarten, klik opent het project met tekst links en een fotogalerij rechts. */
$cards = $args['cards'] ?? [];
$sid = $args['id'] ?? 'proof';
$corner = '<svg class="lt-show__corner" viewBox="0 0 190 149" preserveAspectRatio="none" aria-hidden="true"><path d="M0 149H190V0C190 17.126 183.153 30.828 169.459 41.103L46.2162 133.586C32.5225 143.862 17.1171 149 0 149Z"/></svg>';
?>
<section class="lt-show" data-header="light" id="<?php echo esc_attr($sid); ?>" data-show aria-labelledby="show-title">
	<div class="lt-show__stage">
		<div class="lt-show__overview">
			<div class="lt-show__head">
				<h2 id="show-title" data-reveal><?php echo lt_lines($args['title'] ?? ''); ?></h2>
				<p data-reveal style="--d:100ms"><?php echo esc_html($args['text'] ?? ''); ?></p>
			</div>
			<div class="lt-show__cards">
				<?php foreach ($cards as $i => $card) : $photos = $card['photos'] ?: []; ?>
					<button class="lt-show__card" type="button" data-open="<?php echo $i; ?>" data-reveal style="--d:<?php echo $i * 120; ?>ms" aria-label="<?php echo esc_attr('Open project: ' . $card['title']); ?>">
						<span class="lt-show__cover"><?php echo $photos ? lt_image($photos[0], 'large', ['alt' => '']) : ''; ?><?php echo $corner; ?></span>
						<span class="lt-show__cap"><strong><?php echo esc_html($card['title']); ?></strong><span class="lt-btn" aria-hidden="true"><span class="lt-btn__leaf"><svg viewBox="0 0 100 100"><path d="M2 50C20 8 80 8 98 50 80 92 20 92 2 50Z"/></svg></span><span class="lt-btn__label"><span>Read more</span><span>Read more</span></span><span class="lt-btn__icon"><svg viewBox="0 0 16 16"><path d="M2.5 11H7l6.5-5"/></svg></span></span></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php foreach ($cards as $i => $card) : $photos = $card['photos'] ?: []; ?>
			<div class="lt-show__project" data-project="<?php echo $i; ?>" aria-hidden="true">
				<div class="lt-show__body">
					<div class="lt-show__info">
						<?php if (!empty($card['logo'])) : ?><div class="lt-show__logo"><?php echo lt_image($card['logo'], 'medium', ['alt' => $card['client'] ?? '']); ?></div><?php endif; ?>
						<h3><?php echo esc_html($card['title']); ?></h3>
						<?php if ($label = (!empty($card['client']) ? $card['client'] : ($card['tag'] ?? ''))) : ?><p class="lt-show__tag"><?php echo esc_html($label); ?></p><?php endif; ?>
						<p class="lt-show__text"><?php echo esc_html($card['text']); ?></p>
						<ul class="lt-project__get">
							<?php foreach (lt_list($card['bullets']) as $item) : ?><li><?php echo lt_bullet() . esc_html($item); ?></li><?php endforeach; ?>
						</ul>
						<?php if (!empty($card['note'])) : ?><p class="lt-show__note"><?php echo esc_html($card['note']); ?></p><?php endif; ?>
						<?php lt_button($card['button'], ''); ?>
					</div>
					<div class="lt-show__gallery" data-gallery tabindex="0" aria-label="Project photos">
						<?php foreach ($photos as $photo) : ?>
							<figure><?php echo lt_image($photo, 'large'); ?><?php echo $corner; ?></figure>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="lt-show__foot">
					<button class="lt-show__back" type="button" data-back><b>‹ Back to all projects</b><i>/</i><span><?php echo esc_html($card['title']); ?></span></button>
					<?php if (count($photos) > 1) : ?>
						<div class="lt-show__nav">
							<span data-count>01 / <?php printf('%02d', count($photos)); ?></span>
							<button type="button" data-prev aria-label="Previous photo"><svg viewBox="0 0 18 18"><path d="M11 3 5 9l6 6"/></svg></button>
							<button type="button" data-next aria-label="Next photo" class="is-primary"><svg viewBox="0 0 18 18"><path d="m7 3 6 6-6 6"/></svg></button>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
