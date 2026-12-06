<?php
/**
 * page-o-nas.php – szablon tylko dla strony o slugu "o-nas".
 * Hierarchia: page-o-nas.php (child) -> page.php (rodzic) -> index.php
 *
 * Twenty Twenty-One otwiera <main> w header.php, więc wypisujemy tylko <article>.
 *
 * @package mf-child
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mf-o-nas' ); ?>>
		<header class="entry-header alignwide">
			<p class="mf-template-badge"><?php esc_html_e( 'Szablon: page-o-nas.php (motyw potomny)', 'mf-child' ); ?></p>
			<h1 class="entry-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="mf-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<div class="entry-content">
			<?php the_content(); ?>

			<section class="mf-dane-firmy" aria-labelledby="mf-dane-firmy-tytul">
				<h2 id="mf-dane-firmy-tytul"><?php esc_html_e( 'Dane firmy', 'mf-child' ); ?></h2>
				<?php
				// Ten sam blok dynamiczny, który można wstawić w edytorze.
				echo do_blocks( '<!-- wp:mf-child/info-firmy {"pokazTelefon":true} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput -- render.php sam escapuje.
				?>
			</section>
		</div>
	</article>
	<?php
endwhile;

get_footer();
