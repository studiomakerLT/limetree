</main>

<footer class="lt-footer" data-header="dark">
	<div class="lt-footer__top">
		<div>
			<h2><?php echo lt_lines(lt_option('footer_title')); ?></h2>
			<?php if ($text = lt_option('footer_text')) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
			<?php lt_button(lt_option('footer_button'), 'outline-white', false); ?>
		</div>
		<nav class="lt-footer__nav" aria-label="Footer">
			<span class="lt-footer__label">Pages</span>
			<?php foreach (lt_menu_items('footer') as $item) : ?>
				<a href="<?php echo esc_url(lt_url($item->url)); ?>"><?php echo esc_html($item->title); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<div class="lt-footer__meta">
		<div>
			<span class="lt-footer__label">Contact</span>
			<?php foreach (lt_contacts() as $person) : ?>
				<div class="lt-footer__person">
					<button type="button" data-copy="<?php echo esc_attr($person['email']); ?>" data-copied-text="Email address copied" title="<?php echo esc_attr($person['email']); ?>" aria-label="Copy e-mail address of <?php echo esc_attr($person['name'] ?: $person['email']); ?>"><?php echo esc_html($person['name'] ?: $person['email']); ?></button>
					<span class="lt-footer__copied" role="status"></span>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ($v = lt_option('based_in')) : ?>
			<div>
				<span class="lt-footer__label">Based in</span>
				<strong><?php echo esc_html($v); ?></strong>
				<?php if ($address = lt_option('address')) : ?><address><?php echo lt_lines($address); ?></address><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ($v = lt_option('working_across')) : ?><div><span class="lt-footer__label">Project execution experience in</span><strong><?php echo esc_html($v); ?></strong></div><?php endif; ?>
	</div>
	<div class="lt-footer__brand">
		<?php echo lt_svg('wordmark'); ?>
		<div class="lt-footer__cert">
			<?php echo lt_svg('lrqa'); ?>
			<?php if ($cert = lt_option('cert_caption')) : ?><span><?php echo esc_html($cert); ?></span><?php endif; ?>
		</div>
	</div>
	<div class="lt-footer__bottom">
		<span>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?></span>
		<?php if ($privacy = get_privacy_policy_url()) : ?><a href="<?php echo esc_url($privacy); ?>">Privacy policy</a><?php endif; ?>
		<a href="https://www.studiolinstra.nl" target="_blank" rel="noopener">Website: Studio Linstra</a>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
