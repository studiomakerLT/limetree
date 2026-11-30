</main>

<footer class="lt-footer" data-header="dark">
	<div class="lt-footer__top">
		<div>
			<h2><?php echo lt_lines(lt_option('footer_title')); ?></h2>
			<?php if ($text = lt_option('footer_text')) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
			<?php lt_button(lt_option('footer_button'), 'outline-white', false); ?>
		</div>
		<nav class="lt-footer__nav" aria-label="Footer">
			<?php foreach (lt_menu_items('footer') as $item) : ?>
				<a href="<?php echo esc_url(lt_url($item->url)); ?>"><?php echo esc_html($item->title); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<div class="lt-footer__meta">
		<div><span>Contact</span><a href="mailto:<?php echo esc_attr(lt_email()); ?>"><?php echo esc_html(lt_email()); ?></a></div>
		<?php if ($v = lt_option('based_in')) : ?><div><span>Based in</span><strong><?php echo esc_html($v); ?></strong></div><?php endif; ?>
		<?php if ($v = lt_option('working_across')) : ?><div><span>Working across</span><strong><?php echo esc_html($v); ?></strong></div><?php endif; ?>
	</div>
	<div class="lt-footer__brand">
		<?php echo lt_svg('wordmark'); ?>
		<?php echo lt_svg('lrqa'); ?>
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
