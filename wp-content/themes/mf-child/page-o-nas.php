<?php
/**
 * page-o-nas.php — szablon tylko dla strony o slugu "o-nas".
 * Hierarchia: page-o-nas.php (child) -> page.php (rodzic) -> index.php
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mf-o-nas' ); ?>>
		<header class="entry-header alignwide">
			<h1 class="entry-title"><?php the_title(); ?></h1>
            <p class="mf-lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		</header>

		<div class="entry-content">
			<?php the_content(); ?>
			<section class="mf-company-box" style="margin-top: 2rem; padding: 1.5rem; border-left: 4px solid var(--mf-accent, #1e3a5f); background: rgba(0,0,0,0.03);">
				<h2><?php esc_html_e( 'Dane kontaktowe firmy', 'mf-child' ); ?></h2>
				<p><?php esc_html_e( 'fastbike • ul. Adresowa 10, Adresowo • tel. +48 123 456 789', 'mf-child' ); ?></p>
			</section>
		</div>
	</article>
	<?php
endwhile;

get_footer();