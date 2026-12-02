<?php
/**
 * Template Name: LP — Associe-se
 *
 * Landing page da ADEMI-SE (Figma: "LP - Estática", 1600 desktop / 428 mobile).
 * Cada seção é um template-part em template-parts/lp/ e só é impressa quando
 * tem conteúdo — campos vazios escondem a seção, não exibem texto fictício.
 *
 * Campos: grupo ACF "LP — Associe-se" (acf-json/group_ademi_lp.json).
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="conteudo" class="ademi-lp">
	<?php
	foreach (array('hero', 'quem-somos', 'beneficios', 'ademicast', 'equipe', 'ex-presidentes', 'noticias', 'associados', 'associe-se') as $secao) {
		get_template_part('template-parts/lp/' . $secao);
	}
	?>
</main>
<?php
get_footer();
