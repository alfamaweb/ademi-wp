<?php
/**
 * Plugin Name: ADEMI-SE — seed inicial da LP
 * Description: Popula uma única vez o conteúdo da LP com os textos e imagens do Figma (página, menus, Opções do Site, equipe, ex-presidentes, notícias e associados). Idempotente por versão; pode ser removido depois de rodar.
 * Author: Alfama Web
 *
 * Como roda: na primeira visita de um administrador ao wp-admin, com o tema
 * ADEMI-SE e o ACF PRO ativos. Grava a versão em `ademi_seed_version` e não
 * repete. Para rodar de novo uma etapa nova, suba ADEMI_SEED_VERSION.
 * Nada é sobrescrito: item que já existe (mesmo slug/título) é mantido.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

const ADEMI_SEED_VERSION = 1;

add_action('admin_init', 'ademi_seed_executar', 99);
function ademi_seed_executar()
{
	if ((int) get_option('ademi_seed_version', 0) >= ADEMI_SEED_VERSION) {
		return;
	}

	if (!current_user_can('manage_options') || wp_doing_ajax() || !function_exists('update_field') || !post_type_exists('ex_presidente')) {
		return;
	}

	// Trava contra duas abas do admin rodando ao mesmo tempo.
	if (get_transient('ademi_seed_lock')) {
		return;
	}
	set_transient('ademi_seed_lock', 1, 5 * MINUTE_IN_SECONDS);

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$img = function ($arquivo, $alt = '') {
		return ademi_seed_imagem($arquivo, $alt);
	};

	/* ---------------------------------------------------------------- *
	 * Página da LP
	 * ---------------------------------------------------------------- */
	$lp = get_page_by_path('inicio');
	$lp_id = $lp ? $lp->ID : wp_insert_post(array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => 'Início',
		'post_name'   => 'inicio',
	));

	if (is_wp_error($lp_id) || !$lp_id) {
		delete_transient('ademi_seed_lock');
		return;
	}

	update_post_meta($lp_id, '_wp_page_template', 'page-lp.php');

	if ('page' !== get_option('show_on_front') || !get_option('page_on_front')) {
		update_option('show_on_front', 'page');
		update_option('page_on_front', $lp_id);
	}

	$campos_lp = array(
		'lp_hero_imagem'    => $img('ademi-hero.jpg', 'Orla de Aracaju ao pôr do sol'),
		'lp_hero_titulo'    => 'Junte-se à ADEMI-SE',
		'lp_hero_subtitulo' => 'para construirmos juntos o futuro.',

		'lp_qs_titulo' => 'A história da ADEMI-SE',
		'lp_qs_texto'  => "<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat quis.</p>\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat quis.</p>",
		'lp_qs_imagem' => $img('ademi-historia.jpg', 'Operários assentando piso intertravado em obra'),
		'lp_qs_numeros' => array(
			array('icone' => 'building-2-line', 'valor' => '+ de 1000', 'rotulo' => 'Empreendimentos entregues'),
			array('icone' => 'workflow', 'valor' => '+ 20', 'rotulo' => 'Empresas associadas'),
		),
		'lp_qs_botao' => array('title' => 'Galeria Ex-Presidentes', 'url' => '#ex-presidentes', 'target' => ''),

		'lp_ben_eyebrow' => 'Por que fazer parte?',
		'lp_ben_titulo'  => 'Mais força para quem constrói Sergipe',
		'lp_ben_itens'   => array(
			array('icone' => 'building-2', 'titulo' => 'Representação formal', 'descricao' => 'Diálogo institucional permanente com órgãos públicos e entidades em defesa de um ambiente de negócios melhor.'),
			array('icone' => 'chart-line', 'titulo' => 'Inteligência de mercado', 'descricao' => 'Informação qualificada, leitura de cenário e acesso a documentos estratégicos para decisões mais seguras.'),
			array('icone' => 'briefcase-business', 'titulo' => 'Capacitação e conexões', 'descricao' => 'Cursos, encontros técnicos e networking para atualizar equipes e aproximar lideranças do setor.'),
			array('icone' => 'shield-check', 'titulo' => 'Boas práticas', 'descricao' => 'Iniciativas que estimulam transparência, segurança, inovação e desenvolvimento urbano responsável.'),
		),

		'lp_cast_titulo'       => 'AdemiCast',
		'lp_cast_selo'         => 'Assista agora',
		'lp_cast_video_titulo' => 'Prêmio ADEMI',
		'lp_cast_imagem'       => $img('ademicast-premio.jpg', 'Profissionais analisando projeto em obra'),
		'lp_cast_video'        => '',

		'lp_eq_titulo' => 'Confira quem faz parte da Ademi/SE',
		'lp_ex_titulo' => 'Galeria dos Ex-Presidentes e Linha do Tempo',

		'lp_not_eyebrow'    => 'Nosso Blog',
		'lp_not_titulo'     => 'Notícias e Novidades',
		'lp_not_quantidade' => 6,
		'lp_not_cta'        => 'Clique para saber mais',

		'lp_ass_titulo' => 'Conheça alguns dos nossos Associados',

		'lp_form_eyebrow' => 'Venha fazer parte',
		'lp_form_titulo'  => 'Venha fazer parte: Associe-se',
		'lp_form_texto'   => 'Ser parceiro da ADEMI/SE traz benefícios valiosos para o seu negócio! Envie sua mensagem:',
		'lp_form_botao'   => 'Enviar cadastro',
	);

	foreach ($campos_lp as $campo => $valor) {
		if (!ademi_seed_tem_valor($campo, $lp_id)) {
			update_field(ademi_seed_chave($campo), $valor, $lp_id);
		}
	}

	/* ---------------------------------------------------------------- *
	 * Opções do Site
	 * ---------------------------------------------------------------- */
	$opcoes = array(
		'ademi_logo_claro'     => $img('logo-ademi-branco.png', 'ADEMI Sergipe'),
		'ademi_logo_escuro'    => $img('logo-ademi-cor.png', 'ADEMI Sergipe'),
		'ademi_cta'            => array('title' => 'Seja um Associado', 'url' => home_url('/#associe-se'), 'target' => ''),
		'ademi_flut_associado' => array('title' => 'Seja um Associado', 'url' => home_url('/#associe-se'), 'target' => ''),
		'ademi_redes'          => array(
			array('rede' => 'email', 'url' => 'ademise@infonet.com.br'),
			array('rede' => 'whatsapp', 'url' => '(79) 99995-9520'),
		),
		'whatsapp_numero'          => '5579999959520',
		'ademi_rod_contato_titulo' => 'Fale Conosco',
		'ademi_rod_email'          => 'ademise@infonet.com.br',
		'ademi_rod_telefones'      => array(array('numero' => '(79) 3215-8866'), array('numero' => '(79) 99995-9520')),
		'ademi_rod_confira_titulo' => 'Confira',
		'ademi_rod_acesso_titulo'  => 'Acesse Rápido',
		'ademi_rod_local_titulo'   => 'Localização',
		'ademi_rod_endereco'       => "Praça Siqueira de Menezes, 299 –\nAnexo Sinduscon, Santo Antônio –\nAracaju/SE – CEP:49060-650.",
		'ademi_rod_horario'        => 'Horário: Segunda à sexta das 8h às 18h.',
		'ademi_rod_copyright'      => 'Todos os direitos reservados à ADEMI-SE. Consulte a nossa',
		'ademi_rod_politica'       => 'Política de Privacidade.',
	);

	foreach ($opcoes as $campo => $valor) {
		if (!ademi_seed_tem_valor($campo, 'option')) {
			update_field(ademi_seed_chave($campo), $valor, 'option');
		}
	}

	/* ---------------------------------------------------------------- *
	 * Menus
	 * ---------------------------------------------------------------- */
	ademi_seed_menu('Principal', 'primary', array(
		'Quem Somos'   => '#quem-somos',
		'Notícias'     => '#noticias',
		'Associados'   => '#associados',
		'Nossa Equipe' => '#equipe',
		'Ademi Cast'   => '#ademicast',
	));
	ademi_seed_menu('Rodapé — Confira', 'rodape', array(
		'Quem Somos' => '#quem-somos',
		'Notícias'   => '#noticias',
		'Equipe'     => '#equipe',
	));
	ademi_seed_menu('Rodapé — Acesse rápido', 'rodape_acesso', array(
		'Notícias'          => '#noticias',
		'Seja um Associado' => '#associe-se',
		'AdemiCast'         => '#ademicast',
	));

	/* ---------------------------------------------------------------- *
	 * Equipe
	 * ---------------------------------------------------------------- */
	$diretoria = term_exists('Diretoria', 'grupo_equipe');
	if (!$diretoria) {
		$diretoria = wp_insert_term('Diretoria', 'grupo_equipe');
	}
	$diretoria_id = is_array($diretoria) ? (int) $diretoria['term_id'] : 0;

	if ($diretoria_id && !ademi_seed_tem_valor('lp_eq_grupos', $lp_id)) {
		update_field('field_ademi_lp_eq_grupos', array($diretoria_id), $lp_id);
	}

	if (!ademi_seed_existe('equipe')) {
		$foto = $img('equipe-evislan.jpg', 'Evislan da Silva Souza');
		for ($i = 0; $i < 4; $i++) {
			$pid = wp_insert_post(array('post_type' => 'equipe', 'post_status' => 'publish', 'post_title' => 'Evislan da Silva Souza', 'menu_order' => $i));
			if ($pid && !is_wp_error($pid)) {
				$foto && set_post_thumbnail($pid, $foto);
				$diretoria_id && wp_set_object_terms($pid, array($diretoria_id), 'grupo_equipe');
				update_field('field_ademi_cargo', 'Presidente', $pid);
				update_field('field_ademi_empresa', 'Construtora J Filhos Ltda.', $pid);
			}
		}
	}

	/* ---------------------------------------------------------------- *
	 * Ex-presidentes
	 * ---------------------------------------------------------------- */
	if (!ademi_seed_existe('ex_presidente')) {
		foreach (array(2001, 2004, 2007, 2010, 2013, 2016) as $i => $ano) {
			$pid = wp_insert_post(array('post_type' => 'ex_presidente', 'post_status' => 'publish', 'post_title' => 'João Pedro da Silva Gomes'));
			if ($pid && !is_wp_error($pid)) {
				$foto = $img('ex-presidente-' . ($i + 1) . '.jpg', 'Retrato de ex-presidente da ADEMI-SE');
				$foto && set_post_thumbnail($pid, $foto);
				update_field('field_ademi_periodo', $ano . '–' . ($ano + 2), $pid);
				update_field('field_ademi_ano_inicio', $ano, $pid);
				update_field('field_ademi_descricao', 'Gestão com foco na capacitação de profissionais e associados.', $pid);
			}
		}
	}

	/* ---------------------------------------------------------------- *
	 * Notícias (posts)
	 * ---------------------------------------------------------------- */
	$titulo_noticia = 'Com grandes nomes da cena jurídica nacional, presidente da ADEMI-SE compõe mesa do 3º Congresso de Direito Imobiliário de Sergipe';
	$existentes = get_posts(array('post_type' => 'post', 'title' => $titulo_noticia, 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1));
	if (!$existentes) {
		$capa = $img('noticia-congresso-direito-imobiliario.jpg', 'Presidente da ADEMI-SE com participantes do Congresso de Direito Imobiliário');
		for ($i = 0; $i < 3; $i++) {
			$pid = wp_insert_post(array('post_type' => 'post', 'post_status' => 'publish', 'post_title' => $titulo_noticia, 'post_date' => gmdate('Y-m-d H:i:s', time() - $i * HOUR_IN_SECONDS)));
			if ($pid && !is_wp_error($pid) && $capa) {
				set_post_thumbnail($pid, $capa);
			}
		}
	}

	/* ---------------------------------------------------------------- *
	 * Associados
	 * ---------------------------------------------------------------- */
	if (!ademi_seed_existe('associado')) {
		$logo = $img('associado-primasa-camel.png', 'Primasa Camel');
		for ($i = 0; $i < 4; $i++) {
			$pid = wp_insert_post(array('post_type' => 'associado', 'post_status' => 'publish', 'post_title' => 'Primasa Camel', 'menu_order' => $i));
			if ($pid && !is_wp_error($pid)) {
				$logo && set_post_thumbnail($pid, $logo);
				update_field('field_ademi_endereco', 'R. Capitão Tenente Edivaldo Lima Santos, 359 - Coroa do Meio.', $pid);
			}
		}
	}

	update_option('ademi_seed_version', ADEMI_SEED_VERSION, false);
	delete_transient('ademi_seed_lock');

	add_action('admin_notices', function () {
		echo '<div class="notice notice-success is-dismissible"><p><strong>ADEMI-SE:</strong> conteúdo inicial da LP criado. Este mu-plugin (wp-content/mu-plugins/ademi-seed.php) já pode ser removido.</p></div>';
	});
}

/**
 * Chave do campo ACF a partir do nome — update_field() por chave funciona
 * mesmo antes de o grupo ser sincronizado do acf-json para o banco.
 */
function ademi_seed_chave($nome)
{
	return 'whatsapp_numero' === $nome ? 'field_aw_whatsapp' : 'field_ademi_' . $nome;
}

/** Campo ACF já preenchido? (não sobrescreve edição feita no painel) */
function ademi_seed_tem_valor($campo, $post_id)
{
	$v = get_field($campo, $post_id, false);

	return !($v === null || $v === '' || $v === false || $v === array());
}

/** Já existe algum post do tipo? */
function ademi_seed_existe($post_type)
{
	return (bool) get_posts(array('post_type' => $post_type, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids'));
}

/**
 * Importa uma imagem de mu-plugins/ademi-seed/ para a biblioteca de mídia
 * (uma vez só — o ID fica guardado por nome de arquivo).
 *
 * @return int ID do anexo ou 0.
 */
function ademi_seed_imagem($arquivo, $alt = '')
{
	$mapa = (array) get_option('ademi_seed_midia', array());

	if (!empty($mapa[$arquivo]) && get_post($mapa[$arquivo])) {
		return (int) $mapa[$arquivo];
	}

	$origem = __DIR__ . '/ademi-seed/' . basename($arquivo);

	if (!is_readable($origem)) {
		return 0;
	}

	$tmp = wp_tempnam($arquivo);
	copy($origem, $tmp);

	$id = media_handle_sideload(array('name' => basename($arquivo), 'tmp_name' => $tmp), 0);

	if (is_wp_error($id)) {
		@unlink($tmp); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return 0;
	}

	if ($alt) {
		update_post_meta($id, '_wp_attachment_image_alt', $alt);
	}

	$mapa[$arquivo] = $id;
	update_option('ademi_seed_midia', $mapa, false);

	return (int) $id;
}

/** Cria um menu com links de âncora da home e o associa ao local. */
function ademi_seed_menu($nome, $local, array $itens)
{
	$locais = get_nav_menu_locations();

	if (!empty($locais[$local]) && wp_get_nav_menu_object($locais[$local])) {
		return;
	}

	$menu = wp_get_nav_menu_object($nome);
	$menu_id = $menu ? $menu->term_id : wp_create_nav_menu($nome);

	if (is_wp_error($menu_id)) {
		return;
	}

	if (!$menu) {
		$ordem = 1;
		foreach ($itens as $titulo => $ancora) {
			wp_update_nav_menu_item($menu_id, 0, array(
				'menu-item-title'    => $titulo,
				'menu-item-url'      => home_url('/' . $ancora),
				'menu-item-status'   => 'publish',
				'menu-item-type'     => 'custom',
				'menu-item-position' => $ordem++,
			));
		}
	}

	$locais[$local] = $menu_id;
	set_theme_mod('nav_menu_locations', $locais);
}

/**
 * Etapa 2 — texto das notícias de exemplo (Figma "Pop-up Notícia" 434:4337).
 * Só preenche posts do seed que ainda estão sem conteúdo; roda uma vez.
 */
add_action('admin_init', 'ademi_seed_noticias_texto', 100);
function ademi_seed_noticias_texto()
{
	if (get_option('ademi_seed_noticias_texto') || !current_user_can('manage_options') || wp_doing_ajax()) {
		return;
	}

	$texto = '<p>Com a crise do mercado imobiliário nacional e a longa reforma do Centro de Convenções, houve a necessidade de se adaptar às mudanças; é neste contexto que surgiu a Feira de Imóveis ADEMI-SE. Uma feira pautada nos moldes do Feirão que a CAIXA ECONÔMICA realizava, com estruturas de stands mais simples e mudando a cada ano o local de realização.</p>'
		. "\n" . '<p>A 1ª edição foi realizada em 2015 no Iate Clube de Aracaju, e outros locais receberam o evento, a exemplo do Estacionamento do Supermercado Extra, do Ferreira Costa e dos Shoppings Jardins e Riomar. Foram um total de oito edições realizadas ao longo dos anos entre 2015 e 2023, com exceção do ano de 2020 por conta da COVID.</p>';

	$posts = get_posts(array(
		'post_type'   => 'post',
		'post_status' => 'any',
		'title'       => 'Com grandes nomes da cena jurídica nacional, presidente da ADEMI-SE compõe mesa do 3º Congresso de Direito Imobiliário de Sergipe',
		'numberposts' => 10,
	));

	foreach ($posts as $post) {
		if ('' === trim($post->post_content)) {
			wp_update_post(array('ID' => $post->ID, 'post_content' => $texto));
		}
	}

	update_option('ademi_seed_noticias_texto', 1, false);
}
