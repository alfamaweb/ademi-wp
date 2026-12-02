<?php
/**
 * Template Name: Contato
 *
 * @package AlfamaWeb
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="conteudo">
	<?php get_template_part('template-parts/hero'); ?>

	<section class="py-12 lg:py-20">
		<div class="container">
			<div class="grid gap-10 lg:grid-cols-12">
				<div class="lg:col-span-7">
					<?php get_template_part('template-parts/form-contato'); ?>
				</div>

				<div class="lg:col-span-5">
					<div class="aw-prose">
						<?php
						while (have_posts()) {
							the_post();
							the_content();
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
