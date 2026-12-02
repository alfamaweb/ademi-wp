<?php
/**
 * Cabeçalho do site — ADEMI-SE.
 *
 * Na LP o header fica sobreposto ao banner (classe ademi-header-sobreposto no
 * body) e usa a logo clara. Nas demais páginas ele é sólido, com a logo
 * colorida. Nenhuma lib entra aqui: tudo passa por wp_enqueue_* (inc/assets.php).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

$sobreposto = function_exists('ademi_is_lp') && ademi_is_lp();
$logo_id    = (int) aw_field($sobreposto ? 'ademi_logo_claro' : 'ademi_logo_escuro', 'option', 0);
$cta        = aw_field('ademi_cta', 'option', array());
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#15253d">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="aw-skip-link" href="#conteudo"><?php esc_html_e('Pular para o conteúdo', 'alfama-web'); ?></a>

<header class="ademi-header<?php echo $sobreposto ? ' ademi-header--sobreposto' : ''; ?>" id="topo">
	<div class="container ademi-header__barra">
		<a href="<?php echo esc_url(home_url('/')); ?>" class="ademi-header__logo" rel="home">
			<?php if ($logo_id) : ?>
				<?php echo ademi_img($logo_id, 'medium', array( // phpcs:ignore WordPress.Security.EscapeOutput
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'alt'           => get_bloginfo('name'),
					'sizes'         => '131px',
				)); ?>
			<?php else : ?>
				<span class="ademi-header__nome"><?php bloginfo('name'); ?></span>
			<?php endif; ?>
		</a>

		<nav class="ademi-nav" aria-label="<?php esc_attr_e('Menu principal', 'alfama-web'); ?>">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'ademi-nav__lista',
				'depth'          => 1,
				'fallback_cb'    => false,
			));
			?>
			<?php if (!empty($cta['url'])) : ?>
				<a class="ademi-btn ademi-btn--contorno-claro" href="<?php echo esc_url($cta['url']); ?>"<?php echo !empty($cta['target']) ? ' target="' . esc_attr($cta['target']) . '" rel="noopener"' : ''; ?>>
					<?php echo esc_html($cta['title']); ?>
				</a>
			<?php endif; ?>
		</nav>

		<button type="button" class="ademi-header__toggle" data-aw-menu-toggle aria-expanded="false" aria-controls="menu-mobile">
			<span class="sr-only"><?php esc_html_e('Abrir menu', 'alfama-web'); ?></span>
			<?php ademi_icone('menu'); ?>
		</button>
	</div>

	<div class="menu-mobile ademi-menu-mobile" id="menu-mobile" hidden>
		<div class="container ademi-menu-mobile__topo">
			<a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="ademi-header__logo">
				<?php
				$logo_menu = (int) aw_field('ademi_logo_claro', 'option', 0);
				echo $logo_menu ? ademi_img($logo_menu, 'medium', array('alt' => get_bloginfo('name'), 'sizes' => '131px')) : esc_html(get_bloginfo('name')); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</a>
			<button type="button" class="ademi-menu-mobile__fechar" data-aw-menu-close>
				<span class="sr-only"><?php esc_html_e('Fechar menu', 'alfama-web'); ?></span>
				<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
				</svg>
			</button>
		</div>

		<nav class="container" aria-label="<?php esc_attr_e('Menu principal (mobile)', 'alfama-web'); ?>">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'ademi-menu-mobile__lista',
				'depth'          => 1,
				'fallback_cb'    => false,
			));
			?>
			<?php if (!empty($cta['url'])) : ?>
				<a class="ademi-btn ademi-btn--contorno-claro" href="<?php echo esc_url($cta['url']); ?>"><?php echo esc_html($cta['title']); ?></a>
			<?php endif; ?>
		</nav>
	</div>
</header>
