<?php
/* Projecten: kop links, intro rechts, twee projectkaarten. Zonder keuze worden de twee nieuwste getoond. */
$projects = get_sub_field('projects') ?: get_posts(['post_type' => 'project', 'numberposts' => 2]);
?>
<div class="lt-stack" data-stack>
	<section class="lt-projects" id="projects" data-header="light" aria-labelledby="projects-title">
		<div class="lt-projects__head">
			<div data-reveal>
				<?php if ($eyebrow = get_sub_field('eyebrow')) : ?><p class="lt-eyebrow lt-eyebrow--sage"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
				<h2 id="projects-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
			</div>
			<p class="lt-projects__intro" data-reveal style="--d:100ms"><?php echo esc_html(get_sub_field('intro')); ?></p>
		</div>
		<div class="lt-projects__grid">
			<?php foreach ($projects as $i => $project) : ?>
				<a class="lt-project" href="<?php echo esc_url(get_permalink($project)); ?>" data-reveal style="--d:<?php echo $i * 120; ?>ms">
					<div class="lt-project__img"><?php echo get_the_post_thumbnail($project, 'large', ['alt' => '', 'loading' => 'lazy']); ?></div>
					<div class="lt-project__body">
						<?php if ($market = get_field('market', $project)) : ?>
							<span class="lt-project__chip"><svg viewBox="0 0 10 10" aria-hidden="true"><path d="M0 0H10V6L6 10H0V0Z"/></svg><span><?php echo esc_html($market); ?></span></span>
						<?php endif; ?>
						<h3><?php echo esc_html(get_the_title($project)); ?></h3>
						<p><?php echo esc_html(get_field('summary', $project)); ?></p>
						<ul class="lt-project__get">
							<?php foreach (lt_list(get_field('bullets', $project)) as $item) : ?><li><?php echo lt_bullet() . esc_html($item); ?></li><?php endforeach; ?>
						</ul>
					</div>
					<svg class="lt-project__corner" viewBox="0 0 190 149" aria-hidden="true"><path d="M0 149H190V0C190 17.126 183.153 30.828 169.459 41.103L46.2162 133.586C32.5225 143.862 17.1171 149 0 149Z"/></svg>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
</div>
