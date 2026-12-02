<?php
/**
 * Template Name: Empreendimentos
 *
 * Caso de referência completo: listagem com busca, filtro por taxonomia,
 * cascata cidade → bairro e paginação — tudo por AJAX, reaproveitando o mesmo
 * card do SSR. A primeira carga é server-side (bom para SEO e para o primeiro
 * paint); a partir daí o JS troca só o grid.
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

get_header();

// Filtro inicial vindo da URL (?termo=, ?cidade=, ?status=), para permitir
// links diretos a partir de campanhas.
$params = AW_Query_Service::sanitize(
	array(
		's'           => $_GET['termo'] ?? '',
		'localizacao' => $_GET['cidade'] ?? '',
		'status_obra' => $_GET['status'] ?? '',
		'paged'       => 1,
	),
	array('localizacao', 'status_obra')
);

$listagem = new AW_Query_Service('empreendimento', $params, array('por_pagina' => 9));

$cidades = get_terms(array('taxonomy' => 'localizacao', 'parent' => 0, 'hide_empty' => true));
$status  = get_terms(array('taxonomy' => 'status_obra', 'hide_empty' => true));

// get_terms devolve WP_Error se a taxonomia não existir — normaliza para array
// vazio, para o template nunca iterar sobre um objeto de erro.
$cidades = is_wp_error($cidades) ? array() : $cidades;
$status  = is_wp_error($status) ? array() : $status;

// Bairro chega em um name próprio (localizacao_bairro) e NÃO em 'localizacao':
// dois <select> com o mesmo name fariam o bairro vazio sobrescrever a cidade
// no $_POST. O controller aplica o bairro por cima da cidade quando presente.
$bairro_inicial = isset($_GET['bairro']) ? sanitize_title(wp_unslash($_GET['bairro'])) : '';

if ($bairro_inicial) {
	$params['tax']['localizacao'] = array($bairro_inicial);
}

$bairros_iniciais = array();

if (!empty($params['tax']['localizacao'])) {
	$slug_cidade = isset($_GET['cidade']) ? sanitize_title(wp_unslash($_GET['cidade'])) : '';
	$termo_pai   = $slug_cidade ? get_term_by('slug', $slug_cidade, 'localizacao') : null;

	if ($termo_pai && !is_wp_error($termo_pai)) {
		$filhos = get_terms(array('taxonomy' => 'localizacao', 'parent' => (int) $termo_pai->term_id, 'hide_empty' => true));
		$bairros_iniciais = is_wp_error($filhos) ? array() : $filhos;
	}
}
?>
<main id="conteudo">
	<?php get_template_part('template-parts/hero'); ?>

	<section class="py-10 lg:py-14" id="listagem">
		<div class="container">

			<form class="aw-filtro" data-aw-filtro
				data-action="aw_filtrar_empreendimentos"
				data-target="#aw-grid"
				data-pagination="#aw-paginacao"
				data-count="#aw-contador"
				role="search"
				aria-label="<?php esc_attr_e('Filtrar empreendimentos', 'alfama-web'); ?>">

				<div class="grid gap-4 md:grid-cols-4">
					<div class="form-group">
						<label for="filtro-busca"><?php esc_html_e('Buscar', 'alfama-web'); ?></label>
						<input type="search" id="filtro-busca" name="s"
							value="<?php echo esc_attr($params['s']); ?>"
							placeholder="<?php esc_attr_e('Nome do empreendimento', 'alfama-web'); ?>">
					</div>

					<div class="form-group">
						<label for="filtro-cidade"><?php esc_html_e('Cidade', 'alfama-web'); ?></label>
						<select id="filtro-cidade" name="localizacao"
							data-aw-cascata="localizacao" data-aw-cascata-alvo="#filtro-bairro">
							<option value=""><?php esc_html_e('Todas', 'alfama-web'); ?></option>
							<?php foreach ($cidades as $cidade) : ?>
								<option value="<?php echo esc_attr($cidade->slug); ?>"
									<?php selected(in_array($cidade->slug, $params['tax']['localizacao'] ?? array(), true)); ?>>
									<?php echo esc_html($cidade->name); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="form-group">
						<label for="filtro-bairro"><?php esc_html_e('Bairro', 'alfama-web'); ?></label>
						<select id="filtro-bairro" name="localizacao_bairro" <?php disabled(empty($bairros_iniciais)); ?>>
							<option value=""><?php esc_html_e('Todos', 'alfama-web'); ?></option>
							<?php foreach ($bairros_iniciais as $bairro) : ?>
								<option value="<?php echo esc_attr($bairro->slug); ?>"
									<?php selected($bairro->slug, $bairro_inicial); ?>>
									<?php echo esc_html($bairro->name); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="form-group">
						<label for="filtro-status"><?php esc_html_e('Status da obra', 'alfama-web'); ?></label>
						<select id="filtro-status" name="status_obra">
							<option value=""><?php esc_html_e('Todos', 'alfama-web'); ?></option>
							<?php foreach ($status as $termo) : ?>
								<option value="<?php echo esc_attr($termo->slug); ?>"
									<?php selected(in_array($termo->slug, $params['tax']['status_obra'] ?? array(), true)); ?>>
									<?php echo esc_html($termo->name); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<div class="mt-4 flex flex-wrap items-center justify-between gap-3">
					<p id="aw-contador" class="aw-meta" aria-live="polite">
						<?php
						printf(
							/* translators: %s: quantidade de resultados. */
							esc_html(_n('%s empreendimento', '%s empreendimentos', $listagem->total(), 'alfama-web')),
							esc_html(number_format_i18n($listagem->total()))
						);
						?>
					</p>
					<button type="reset" class="btn-texto" data-aw-filtro-limpar>
						<?php esc_html_e('Limpar filtros', 'alfama-web'); ?>
					</button>
				</div>
			</form>

			<div id="aw-grid" class="mt-8 grid gap-8 md:grid-cols-2 lg:grid-cols-3" aria-busy="false">
				<?php echo $listagem->render('template-parts/card-empreendimento'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>

			<div id="aw-paginacao" class="mt-10">
				<?php echo $listagem->paginacao(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
