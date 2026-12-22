<?php
/**
 * ADEMI-SE — estrutura de conteúdo e integrações do projeto.
 *
 * - CPTs: equipe (com taxonomia grupo_equipe), ex_presidente, associado.
 *   Notícias são posts nativos.
 * - Menus extras do rodapé.
 * - Helpers de template: ademi_icone(), ademi_img(), ademi_regra().
 * - Assets da LP: fontes self-hosted (com preload), CSS/JS da LP e Swiper
 *   só quando o template da LP está em uso.
 *
 * Grupos de campos ACF ficam em acf-json/ (sincronia em Campos → Sync).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

/** Template da landing page (página única). */
const ADEMI_TPL_LP = 'page-lp.php';

/* -------------------------------------------------------------------------
 * Post types e taxonomia
 * ---------------------------------------------------------------------- */
add_action('init', 'ademi_registrar_post_types');
function ademi_registrar_post_types()
{
	register_post_type('equipe', array(
		'labels' => array(
			'name'          => __('Equipe', 'alfama-web'),
			'singular_name' => __('Membro da equipe', 'alfama-web'),
			'add_new_item'  => __('Adicionar membro', 'alfama-web'),
			'edit_item'     => __('Editar membro', 'alfama-web'),
			'featured_image'        => __('Foto', 'alfama-web'),
			'set_featured_image'    => __('Definir foto', 'alfama-web'),
			'remove_featured_image' => __('Remover foto', 'alfama-web'),
			'menu_name'     => __('Equipe', 'alfama-web'),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-groups',
		'menu_position'      => 21,
		'supports'           => array('title', 'thumbnail', 'page-attributes'),
		'taxonomies'         => array('grupo_equipe'),
	));

	register_post_type('ex_presidente', array(
		'labels' => array(
			'name'          => __('Ex-presidentes', 'alfama-web'),
			'singular_name' => __('Ex-presidente', 'alfama-web'),
			'add_new_item'  => __('Adicionar ex-presidente', 'alfama-web'),
			'edit_item'     => __('Editar ex-presidente', 'alfama-web'),
			'featured_image'        => __('Retrato', 'alfama-web'),
			'set_featured_image'    => __('Definir retrato', 'alfama-web'),
			'remove_featured_image' => __('Remover retrato', 'alfama-web'),
			'menu_name'     => __('Ex-presidentes', 'alfama-web'),
		),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-backup',
		'menu_position' => 22,
		'supports'      => array('title', 'thumbnail'),
	));

	register_post_type('associado', array(
		'labels' => array(
			'name'          => __('Associados', 'alfama-web'),
			'singular_name' => __('Associado', 'alfama-web'),
			'add_new_item'  => __('Adicionar associado', 'alfama-web'),
			'edit_item'     => __('Editar associado', 'alfama-web'),
			'featured_image'        => __('Logo', 'alfama-web'),
			'set_featured_image'    => __('Definir logo', 'alfama-web'),
			'remove_featured_image' => __('Remover logo', 'alfama-web'),
			'menu_name'     => __('Associados', 'alfama-web'),
		),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-building',
		'menu_position' => 23,
		'supports'      => array('title', 'thumbnail', 'page-attributes'),
	));

	register_taxonomy('grupo_equipe', array('equipe'), array(
		'labels' => array(
			'name'          => __('Grupos da equipe', 'alfama-web'),
			'singular_name' => __('Grupo', 'alfama-web'),
			'menu_name'     => __('Grupos', 'alfama-web'),
		),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
	));
}

/* -------------------------------------------------------------------------
 * Menus do rodapé (colunas "Confira" e "Acesse rápido")
 * ---------------------------------------------------------------------- */
add_action('after_setup_theme', 'ademi_menus', 20);
function ademi_menus()
{
	register_nav_menus(array(
		'rodape_acesso' => __('Rodapé — Acesse rápido', 'alfama-web'),
	));

	add_image_size('ademi-retrato', 392, 360, true);   // 196×180 @2x (ex-presidentes)
	add_image_size('ademi-avatar', 200, 200, true);    // 100×100 @2x (equipe)
	add_image_size('ademi-card', 840, 930, true);      // 420×465 @2x (notícias)
}

/* -------------------------------------------------------------------------
 * Helpers de template
 * ---------------------------------------------------------------------- */

/**
 * Ícone SVG inline de assets/img/icons/, herdando a cor via currentColor.
 *
 * @param string $nome  Nome do arquivo sem extensão (ex.: 'whatsapp').
 * @param string $class Classe CSS aplicada ao <svg>.
 */
function ademi_icone($nome, $class = 'ademi-icone')
{
	aw_svg('icons/' . sanitize_file_name($nome) . '.svg', array(
		'class'       => $class,
		'aria-hidden' => 'true',
		'focusable'   => 'false',
	));
}

/**
 * <img> responsiva a partir de um ID de anexo (srcset/sizes do WP).
 *
 * @param int|array $imagem ID do anexo ou array de imagem do ACF.
 * @param string    $size   Tamanho registrado.
 * @param array     $attr   Atributos extras (class, loading, sizes, alt…).
 * @return string HTML ou string vazia.
 */
function ademi_img($imagem, $size = 'large', $attr = array())
{
	$id = is_array($imagem) ? (int) ($imagem['ID'] ?? $imagem['id'] ?? 0) : (int) $imagem;

	if (!$id) {
		return '';
	}

	$attr = wp_parse_args($attr, array('loading' => 'lazy', 'decoding' => 'async'));

	return wp_get_attachment_image($id, $size, false, $attr);
}

/** Filete verde/amarelo usado abaixo dos títulos de seção. */
function ademi_regra($class = '')
{
	printf('<span class="ademi-regra %s" aria-hidden="true"></span>', esc_attr($class));
}

/**
 * Par de setas de navegação de carrossel.
 *
 * Pode ser impresso mais de uma vez por carrossel (ex.: setas no cabeçalho no
 * desktop e abaixo dos cards no mobile) — o Swiper liga todos pela classe.
 *
 * @param string $id Prefixo (os botões recebem as classes {id}-prev e {id}-next).
 */
function ademi_setas($id, $class = '')
{
	?>
	<div class="ademi-setas <?php echo esc_attr($class); ?>">
		<button type="button" class="ademi-seta ademi-seta--prev <?php echo esc_attr($id); ?>-prev">
			<span class="sr-only"><?php esc_html_e('Anterior', 'alfama-web'); ?></span>
			<?php ademi_icone('arrow'); ?>
		</button>
		<button type="button" class="ademi-seta ademi-seta--next <?php echo esc_attr($id); ?>-next">
			<span class="sr-only"><?php esc_html_e('Próximo', 'alfama-web'); ?></span>
			<?php ademi_icone('arrow'); ?>
		</button>
	</div>
	<?php
}

/** Opções do carrossel em JSON seguro para data-aw-swiper. */
function ademi_swiper_json($id, array $extra = array())
{
	$base = array(
		'slidesPerView' => 1,
		'spaceBetween'  => 24,
		'watchOverflow' => true,
		'navigation'    => array('prevEl' => ".{$id}-prev", 'nextEl' => ".{$id}-next"),
		'a11y'          => array(
			'prevSlideMessage' => __('Slide anterior', 'alfama-web'),
			'nextSlideMessage' => __('Próximo slide', 'alfama-web'),
		),
	);

	return wp_json_encode(array_replace_recursive($base, $extra));
}

/** Query de um CPT da LP, com cache de objeto padrão do WP. */
function ademi_query($post_type, array $args = array())
{
	return new WP_Query(wp_parse_args($args, array(
		'post_type'              => $post_type,
		'post_status'            => 'publish',
		'posts_per_page'         => 24,
		'orderby'                => array('menu_order' => 'ASC', 'date' => 'DESC'),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	)));
}

/** URL de uma rede social das Opções do Site, pelo tipo. */
function ademi_rede_url($tipo)
{
	foreach ((array) aw_field('ademi_redes', 'option', array()) as $rede) {
		if (($rede['rede'] ?? '') === $tipo && !empty($rede['url'])) {
			return $rede['url'];
		}
	}

	return '';
}

/**
 * Normaliza o link de uma rede: e-mail vira mailto:, whatsapp aceita só dígitos.
 */
function ademi_href_rede($tipo, $valor)
{
	if ('email' === $tipo) {
		return 'mailto:' . sanitize_email(str_replace('mailto:', '', $valor));
	}

	if ('whatsapp' === $tipo && preg_match('/^[\d\s()+-]+$/', $valor)) {
		return 'https://wa.me/' . preg_replace('/\D/', '', $valor);
	}

	if ('telefone' === $tipo) {
		return 'tel:' . preg_replace('/[^0-9+]/', '', $valor);
	}

	return $valor;
}

/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */

/** É a landing page? */
function ademi_is_lp()
{
	return is_page_template(ADEMI_TPL_LP);
}

// Fontes self-hosted antes do CSS do tema (sem request ao Google Fonts).
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('aw-fonts', AW_CSS . 'fonts.css', array(), aw_asset_version('/assets/css/fonts.css'));
}, 5);

add_action('wp_enqueue_scripts', 'ademi_assets', 20);
function ademi_assets()
{
	if (!ademi_is_lp()) {
		return;
	}

	aw_enqueue_css_se_existir('lp');
	aw_enqueue_lib('swiper');

	wp_enqueue_script('ademi-lp', AW_JS . 'lp.js', array('aw-app'), aw_asset_version('/assets/js/lp.js'), true);
}

/** Swiper só na LP — a home de referência do starter não se aplica aqui. */
add_filter('aw_libs_automaticas', function ($libs) {
	return ademi_is_lp() ? $libs : array_diff((array) $libs, array('swiper'));
});

/**
 * Liga as animações de entrada da LP antes da primeira pintura (evita o
 * conteúdo aparecer e sumir). Se o lp.js não confirmar em 3s, desliga — o
 * conteúdo nunca fica preso invisível.
 */
add_action('wp_head', 'ademi_anima_flag', 0);
function ademi_anima_flag()
{
	if (!ademi_is_lp()) {
		return;
	}

	echo "<script>(function(d){if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches){return;}d.classList.add('ademi-anima-on');setTimeout(function(){if(!window.ademiAnima){d.classList.remove('ademi-anima-on');}},3000);})(document.documentElement);</script>\n";
}

/** Preload das fontes usadas acima da dobra. */
add_action('wp_head', 'ademi_preload_fontes', 1);
function ademi_preload_fontes()
{
	foreach (array('400', '500') as $peso) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url(AW_URI . "/assets/fonts/montserrat-latin-{$peso}-normal.woff2")
		);
	}
}

/** Preload da imagem do hero da LP (LCP). */
add_action('wp_head', 'ademi_preload_hero', 2);
function ademi_preload_hero()
{
	if (!ademi_is_lp()) {
		return;
	}

	$id = (int) aw_field('lp_hero_imagem', get_queried_object_id(), 0);

	if (!$id) {
		return;
	}

	$src    = wp_get_attachment_image_url($id, 'full');
	$srcset = wp_get_attachment_image_srcset($id, 'full');

	if ($src) {
		printf(
			'<link rel="preload" as="image" href="%s"%s imagesizes="100vw" fetchpriority="high">' . "\n",
			esc_url($src),
			$srcset ? ' imagesrcset="' . esc_attr($srcset) . '"' : ''
		);
	}
}

/** Classe no body para o header sobreposto ao hero. */
add_filter('body_class', function ($classes) {
	if (ademi_is_lp()) {
		$classes[] = 'ademi-header-sobreposto';
	}

	return $classes;
});

/* -------------------------------------------------------------------------
 * Notícias: abertas em modal na LP, sem página interna
 * -------------------------------------------------------------------------
 * O single de post foi desativado: o link canônico de uma notícia é a LP com
 * ?noticia={slug}, que abre o modal (Figma "Pop-up Notícia" 434:4337). Assim o
 * link compartilhado funciona, o card funciona sem JS e não há página órfã.
 * ---------------------------------------------------------------------- */

/** URL de destino das notícias (a LP, se for a página inicial). */
function ademi_url_lp()
{
	$front = (int) get_option('page_on_front');

	if ($front && ADEMI_TPL_LP === get_page_template_slug($front)) {
		return home_url('/');
	}

	$lp = get_posts(array(
		'post_type'   => 'page',
		'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => ADEMI_TPL_LP,        // phpcs:ignore WordPress.DB.SlowDBQuery
		'numberposts' => 1,
		'fields'      => 'ids',
	));

	return $lp ? get_permalink($lp[0]) : home_url('/');
}

/** Link de uma notícia: LP + ?noticia={slug}. */
function ademi_noticia_url($post)
{
	$post = get_post($post);

	return $post ? add_query_arg('noticia', $post->post_name, ademi_url_lp()) : '';
}

/** Notícia pedida em ?noticia= (publicada), ou null. */
function ademi_noticia_pedida()
{
	$slug = isset($_GET['noticia']) ? sanitize_title(wp_unslash($_GET['noticia'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification

	if (!$slug) {
		return null;
	}

	$post = get_page_by_path($slug, OBJECT, 'post');

	return ($post && 'publish' === $post->post_status) ? $post : null;
}

/**
 * Página de notícias do carrossel da LP, da mais recente para a mais antiga.
 *
 * O ID desempata posts com a mesma data: sem isso, um post poderia se repetir
 * ou sumir entre uma página e outra.
 *
 * @param int $lp_id  ID da página da LP (lê lp_not_quantidade).
 * @param int $pagina Página, a partir de 1.
 */
function ademi_noticias_query($lp_id, $pagina = 1)
{
	return new WP_Query(array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max(1, (int) aw_field('lp_not_quantidade', $lp_id, 6)),
		'paged'               => max(1, (int) $pagina),
		'orderby'             => array('date' => 'DESC', 'ID' => 'DESC'),
		'ignore_sticky_posts' => true,
	));
}

/** Card "Ver mais": próxima página de notícias (nonce validado no controller). */
add_filter('aw_ajax_acoes', function ($acoes) {
	$acoes['ademi_noticias'] = 'ademi_ajax_noticias';

	return $acoes;
});
function ademi_ajax_noticias()
{
	// phpcs:disable WordPress.Security.NonceVerification -- validado em AW_Ajax_Controller::despachar().
	$lp_id  = isset($_POST['lp']) ? absint($_POST['lp']) : 0;
	$pagina = isset($_POST['pagina']) ? max(1, absint($_POST['pagina'])) : 1;
	// phpcs:enable

	if (!$lp_id || 'publish' !== get_post_status($lp_id) || ADEMI_TPL_LP !== get_page_template_slug($lp_id)) {
		wp_send_json_error(array('mensagem' => __('Página inválida.', 'alfama-web')), 400);
	}

	$q = ademi_noticias_query($lp_id, $pagina);

	// Página que deixou de existir (posts removidos): recomeça do início.
	if (!$q->posts && $pagina > 1) {
		$pagina = 1;
		$q      = ademi_noticias_query($lp_id);
	}

	$cta = aw_field('lp_not_cta', $lp_id, '');

	ob_start();
	foreach ($q->posts as $post) {
		get_template_part('template-parts/lp/noticia-card', null, array('post_id' => $post->ID, 'cta' => $cta));
	}
	$cards = trim(ob_get_clean());

	ob_start();
	foreach ($q->posts as $post) {
		get_template_part('template-parts/lp/noticia-modal', null, array('post_id' => $post->ID));
	}
	$modais = trim(ob_get_clean());

	wp_send_json_success(array(
		'cards'   => $cards,
		'modais'  => $modais,
		'proxima' => $pagina < (int) $q->max_num_pages ? $pagina + 1 : 1, // Após a última, volta às mais recentes.
	));
}

/** Permalink de post publicado aponta para o modal (inclui o "Ver post" do admin). */
add_filter('post_link', function ($url, $post) {
	if ('post' === $post->post_type && 'publish' === $post->post_status && !is_preview()) {
		return ademi_noticia_url($post);
	}

	return $url;
}, 10, 2);

/** Single de post desativado: 301 para o modal na LP (pré-visualização continua). */
add_action('template_redirect', function () {
	if (is_singular('post') && !is_preview()) {
		wp_safe_redirect(ademi_noticia_url(get_queried_object_id()), 301);
		exit;
	}
});

/** Posts fora do sitemap nativo (não têm página própria). */
add_filter('wp_sitemaps_post_types', function ($tipos) {
	unset($tipos['post']);

	return $tipos;
});

/** Open Graph da notícia aberta por link (prévia no WhatsApp/redes). */
add_action('wp_head', 'ademi_og_noticia', 5);
function ademi_og_noticia()
{
	if (!ademi_is_lp() || !($post = ademi_noticia_pedida())) {
		return;
	}

	$tags = array(
		'og:type'        => 'article',
		'og:title'       => get_the_title($post),
		'og:description' => aw_resumo($post->ID, 200),
		'og:url'         => ademi_noticia_url($post),
		'og:image'       => get_the_post_thumbnail_url($post, 'large'),
	);

	foreach (array_filter($tags) as $prop => $valor) {
		printf('<meta property="%s" content="%s">' . "\n", esc_attr($prop), esc_attr($valor));
	}
}
