<?php
/* Hero + collage: de header foto krimpt bij scroll naar de slot in het midden, de collage schuift erbij.
   De posities van de collage liggen vast in het ontwerp, alleen de inhoud is aan te passen. */
$logos = lt_option('client_logos') ?: [];
$arrow = fn($fill) => '<svg class="lt-card__arrow" width="53" height="20" viewBox="0 0 52.65 19.5" aria-hidden="true"><path d="M33.0383 0.134722L38.2372 3.78941C38.5358 4.01573 38.611 4.45264 38.3658 4.73604C34.7904 8.87487 26.0221 19.0812 26.0221 19.0812L0.487499 19.0812C0.101883 19.0812 0 18.897 0 18.525V11.9765C0 11.6046 0.101883 11.3015 0.487499 11.3015L22.6266 11.3015C22.6266 11.3015 29.6073 3.37808 32.0852 0.264617C32.3185 -0.0266566 32.7377 -0.0896353 33.0363 0.136691L33.0383 0.134722Z" fill="' . $fill . '"/></svg>';
?>
<section class="lt-intro lt-stack" data-stack data-lt-intro data-header="dark" aria-label="Introduction">
	<div class="lt-intro__sticky">

		<div class="lt-collage">
			<div class="lt-collage__stage">
				<div class="lt-collage__item lt-collage__item--leaf" data-m="leaf" data-item data-from="right" data-delay=".06" data-depth="1.1" aria-hidden="true" style="--x:53.92%; --y:9.55%; --w:25.09%; --h:34.59%;">
					<svg viewBox="0 0 170.997 310.063" preserveAspectRatio="none" fill="none"><path d="M147.26 310.063C159.626 281.717 174.301 236.913 170.337 183.574C163.372 89.9154 56.6487 0 56.6487 0C56.6487 0 -18.5049 103.324 4.31288 172.992C15.0664 205.868 37.9265 230.379 49.0747 242.399C76.4617 271.832 127.058 300.44 147.26 310.063Z" fill="#637B6F"/></svg>
				</div>
				<figure class="lt-collage__item" data-m="team" data-item data-from="left" data-delay=".02" data-depth="1.2" style="--x:0%; --y:0%; --w:32.55%; --h:34.24%;">
					<?php echo lt_image(get_sub_field('collage_team'), 'large'); ?>
				</figure>
				<div class="lt-collage__item lt-collage__item--text" data-m="text" data-item data-from="left" data-delay=".09" data-depth=".7" style="--x:0%; --y:39.21%; --w:32.55%; --h:39.08%;">
					<p><?php echo esc_html(get_sub_field('collage_text')); ?></p>
				</div>

				<div class="lt-collage__slot" data-m="slot" data-slot style="--x:33.48%; --y:9.06%; --w:32.76%; --h:81.89%;"></div>

				<figure class="lt-collage__item" data-m="valve" data-item data-from="right" data-delay=".04" data-depth="1" style="--x:67.09%; --y:26.92%; --w:24.86%; --h:32.38%;">
					<?php echo lt_image(get_sub_field('collage_valve'), 'large'); ?>
				</figure>
				<figure class="lt-collage__item lt-collage__item--line" data-m="line" data-item data-line data-from="right" data-delay=".11" data-depth=".6" style="--x:67.09%; --y:60.55%; --w:32.91%; --h:34.24%;">
					<?php echo lt_image(get_sub_field('collage_line'), 'large'); ?>
				</figure>
			</div>
		</div>

		<div class="lt-intro__media" data-media>
			<div class="lt-intro__zoom">
				<?php echo lt_image(get_sub_field('image'), 'full', ['class' => 'lt-intro__img', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager']); ?>
			</div>
			<?php echo lt_image(get_sub_field('collage_photo'), 'full', ['class' => 'lt-intro__collage-photo', 'alt' => '', 'aria-hidden' => 'true']); ?>
		</div>

		<div class="lt-hero__content" data-hero-content>
			<?php if ($eyebrow = get_sub_field('eyebrow')) : ?><p class="lt-eyebrow lt-hero__eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
			<h1 class="lt-hero__title">
				<?php
				$i = 0;
				foreach (preg_split('/\R/', trim((string) get_sub_field('title'))) as $l => $line) {
					if ($l) echo '<br>';
					foreach (preg_split('/\s+/', trim($line)) as $word) {
						printf('<span class="w"><span style="--i:%d">%s</span></span> ', $i++, esc_html($word));
					}
				}
				?>
			</h1>
			<p class="lt-hero__intro"><?php echo lt_lines(get_sub_field('intro')); ?></p>
			<div class="lt-hero__ctas">
				<?php lt_button(get_sub_field('button_primary'), 'white'); ?>
				<?php lt_button(get_sub_field('button_secondary'), 'outline-white', false); ?>
			</div>
		</div>

		<?php if ($logos) : ?>
			<?php $caption = lt_option('clients_caption'); ?>
			<div class="lt-clients" data-hero-clients aria-label="<?php echo esc_attr($caption ?: 'References'); ?>">
				<?php if ($caption) : ?><p class="lt-clients__caption" aria-hidden="true"><?php echo esc_html($caption); ?></p><?php endif; ?>
				<div class="lt-clients__viewport">
					<div class="lt-clients__track">
						<?php for ($round = 0; $round < 6; $round++) : // herhaald voor de doorlopende band ?>
							<?php foreach ($logos as $logo) : ?>
								<?php if (empty($logo['image'])) : // geen logo: naam als tekst ?>
									<span class="lt-clients__name"<?php echo $round ? ' aria-hidden="true"' : ''; ?>><?php echo esc_html($logo['name']); ?></span>
								<?php continue; endif; ?>
								<?php echo lt_image($logo['image'], 'full', [
									'class' => 'lt-clients__logo' . (!empty($logo['wide']) ? ' lt-clients__logo--wide' : ''),
									'alt'   => $round ? '' : ($logo['name'] ?? ''),
									'loading' => 'eager',
								] + ($round ? ['aria-hidden' => 'true'] : [])); ?>
							<?php endforeach; ?>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if (have_rows('cards')) : ?>
			<div class="lt-hero__cards" data-hero-cards>
				<?php $c = 0; while (have_rows('cards')) : the_row(); $link = get_sub_field('link'); ?>
					<a class="lt-card<?php echo $c ? ' lt-card--sage' : ''; ?>" href="<?php echo esc_url(lt_url($link['url'] ?? '#expertise')); ?>">
						<div class="lt-card__inner lt-cut-card">
							<div class="lt-card__img"><?php echo lt_image(get_sub_field('image'), 'medium_large', ['alt' => '', 'loading' => 'eager']); ?></div>
							<div class="lt-card__bar"><?php echo esc_html(get_sub_field('label')); ?>
								<?php echo $arrow($c ? '#F4F6FC' : '#83816A'); ?>
							</div>
						</div>
					</a>
				<?php $c++; endwhile; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
