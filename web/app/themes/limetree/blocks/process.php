<?php
/* Werkwijze: de skid bouwt op tijdens het scrollen, links de stappen. De animatie heeft vijf fases,
   daarom heeft het veld precies vijf stappen. Labels rond de skid horen bij de animatie en staan hier vast. */
$b = lt_bullet();
?>
<div class="lt-stack" data-stack>
	<section class="lt-skid lt-cut-section" id="how" data-header="dark" data-lt-skid data-market="og" aria-labelledby="skid-title">
		<div class="lt-skid__pin">
			<div class="lt-skid__board" data-skid-board>
				<svg class="lt-skid__leaf" viewBox="0 0 1512 900" aria-hidden="true" focusable="false">
					<g data-skid-leaf-in>
						<g data-skid-leaf>
							<path data-skid-leaf-path transform="scale(2.2737) translate(408 0)" d="M458.314 420.849C459.301 354.068 451.162 252.594 398.819 149.664C306.829 -31.0707 19.2852 -121.187 19.2852 -121.187C19.2852 -121.187 -44.2464 147.289 59.314 267.019C108.142 323.516 174.091 353.294 206.304 367.934C285.429 403.719 410.024 418.518 458.314 420.849Z" fill="#9DB4A6" fill-opacity="0.1"/>
						</g>
					</g>
				</svg>

				<div class="lt-skid__toggle" role="group" aria-label="Market">
					<button type="button" data-market-btn="og" aria-pressed="true">Oil &amp; Gas</button>
					<button type="button" data-market-btn="nt" aria-pressed="false">New technologies</button>
				</div>
				<div class="lt-skid__left">
					<?php if ($eyebrow = get_sub_field('eyebrow')) : ?><p class="lt-eyebrow lt-eyebrow--muted"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
					<h2 id="skid-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
					<ol class="lt-skid__steps">
						<?php $i = 0; while (have_rows('steps')) : the_row(); $chip = get_sub_field('chip'); ?>
							<li class="lt-skid__step" data-skid-step>
								<button type="button" class="lt-skid__stepbtn" data-skid-goto="<?php echo $i; ?>">
									<span class="lt-skid__num"><?php printf('%02d', $i + 1); ?></span><span class="lt-skid__name"><?php echo esc_html(get_sub_field('name')); ?></span><?php if ($chip && $chip !== 'none') : ?><span class="lt-skid__chip" data-chip="<?php echo esc_attr($chip); ?>">Compliance &amp; safety</span><?php endif; ?>
								</button>
								<div class="lt-skid__more"><div>
									<p><?php echo esc_html(get_sub_field('text')); ?></p>
									<ul class="lt-skid__get">
										<?php foreach (lt_list(get_sub_field('bullets')) as $item) : ?><li><?php echo $b . esc_html($item); ?></li><?php endforeach; ?>
									</ul>
								</div></div>
							</li>
						<?php $i++; endwhile; ?>
					</ol>
				</div>

				<div class="lt-skid__right">
					<?php echo lt_svg('skid'); ?>

					<div class="lt-skid__params" data-skid-params>
						<span>Input</span>
						<span>Footprint&nbsp; 6.0 × 2.4 m</span>
						<span>Max height&nbsp; 2.8 m</span>
						<span>Design pressure&nbsp; 10 bar(g)</span>
						<span>Flow&nbsp; 2 m³/h</span>
					</div>

					<div class="lt-skid__tags">
						<span class="lt-skid__tag" data-skid-tag="2"><?php echo $b; ?>NL core team</span>
						<span class="lt-skid__tag" data-skid-tag="2"><?php echo $b; ?>Engineering 5 → 15 FTE</span>
						<span class="lt-skid__tag" data-skid-tag="3"><?php echo $b; ?>Sourced worldwide</span>
						<span class="lt-skid__tag" data-skid-tag="3"><?php echo $b; ?>Built under Limetree supervision</span>
						<span class="lt-skid__tag" data-skid-tag="4"><?php echo $b; ?>System check · flow and pressure</span>
					</div>
					<span class="lt-skid__caption" data-skid-tag="2c">Isometric · P&amp;ID · 3D model</span>
					<span class="lt-skid__tag lt-skid__tag--ready" data-skid-tag="5"><?php echo $b; ?>Ready for operation</span>

					<div class="lt-skid__comp" data-skid-comp>
						<p><span class="is-input">Compliance &amp; safety · design input</span><span class="is-verified">Compliance &amp; safety · verified</span></p>
						<ul>
							<?php foreach (['CE', 'ISO 9001', 'IEC 61511'] as $n => $cert) : ?>
								<li style="--d:<?php echo $n * 150; ?>ms"><i><svg viewBox="0 0 10 8" aria-hidden="true"><path d="M1 4.2 3.8 7 9 1"/></svg></i><?php echo $cert; ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>

			</div>
		</div>
	</section>
</div>
