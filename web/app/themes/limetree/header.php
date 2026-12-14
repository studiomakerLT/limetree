<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="lt-header" data-lt-header>
	<a class="lt-header__logo" href="<?php echo esc_url(is_front_page() ? '#top' : home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>, home">
		<?php echo lt_svg('logo'); ?>
	</a>
	<nav class="lt-nav" data-lt-nav aria-label="Main menu">
		<div class="lt-nav__swap" data-nav-swap>
			<button class="lt-nav__menu" type="button" aria-expanded="false" aria-controls="lt-nav-links" data-nav-toggle>
				<span class="lt-nav__menu-closed">menu</span><span class="lt-nav__menu-open">close</span> <span class="lt-nav__burger" aria-hidden="true"><i></i><i></i></span>
			</button>
			<ul class="lt-nav__links" id="lt-nav-links" data-nav-links>
				<li class="lt-nav__home" style="--i:-1"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
				<?php foreach (array_values(lt_menu_items('primary')) as $i => $item) : ?>
					<li style="--i:<?php echo $i; ?>"><a href="<?php echo esc_url(lt_url($item->url)); ?>"><?php echo esc_html($item->title); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="lt-nav__mail"><span>Email</span><a href="mailto:<?php echo esc_attr(lt_email()); ?>"><?php echo esc_html(lt_email()); ?></a></div>
		<?php if ($cta = lt_option('header_button')) : ?>
			<a class="lt-btn lt-btn--no-icon lt-nav__cta" href="<?php echo esc_url(lt_url($cta['url'])); ?>" style="--btn-bg: var(--lt-sage); --btn-leaf: var(--lt-forest);">
				<span class="lt-btn__leaf" aria-hidden="true"><svg viewBox="0 0 100 100"><path d="M2 50C20 8 80 8 98 50 80 92 20 92 2 50Z"/></svg></span>
				<span class="lt-btn__label"><span><?php echo esc_html($cta['title']); ?></span><span aria-hidden="true"><?php echo esc_html($cta['title']); ?></span></span>
				<span class="lt-btn__icon lt-nav__cta-icon" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="M2.5 11H7l6.5-5"/></svg></span>
			</a>
		<?php endif; ?>
	</nav>
</header>

<main id="top">
