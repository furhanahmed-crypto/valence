<?php
/**
 * Section:   BLOG – Blog page and articles
 * Shortcode: [vas_blog_section]
 * Used on:   Blog (#614); also answers /blog/<article>/ through a rewrite rule
 * Content:   data/blog.php   Styles: assets/css/blog.css
 * From:      WPCode snippet #613 "VAS Blog Section" (redesigned Dec 2026)
 *
 * The Blog page: banner, a card per article, closing band. An article: banner with the title
 * as the <h1>, the article text, then cards for the other articles. Yoast gets each
 * article's own title and description.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The article this request is for, as [ key, article ], or null on the Blog page.
 *
 * @return array|null
 */
function valence_blog_current() {
	$key      = sanitize_title( (string) get_query_var( 'vas_blog_post' ) );
	$articles = valence_data( 'blog' )['articles'];
	return ( $key && isset( $articles[ $key ] ) ) ? array( $key, $articles[ $key ] ) : null;
}

// /blog/<article>/ shows the Blog page with the article key in a query var
add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'vas_blog_post';
		return $vars;
	}
);
add_action(
	'init',
	function () {
		$page = get_page_by_path( 'blog' );
		if ( $page ) {
			add_rewrite_rule( '^blog/([^/]+)/?$', 'index.php?page_id=' . $page->ID . '&vas_blog_post=$matches[1]', 'top' );
		}
	}
);

// An unknown article address is a real 404, not the Blog page again
add_action(
	'template_redirect',
	function () {
		if ( get_query_var( 'vas_blog_post' ) && ! valence_blog_current() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
		}
	}
);

// Yoast title and description: the article's own, or the Blog page's
add_filter(
	'wpseo_title',
	function ( $title ) {
		if ( ! is_page( 'blog' ) ) {
			return $title;
		}
		$article = valence_blog_current();
		return $article ? $article[1]['meta_title'] : valence_data( 'blog' )['seo']['title'];
	}
);
add_filter(
	'wpseo_metadesc',
	function ( $description ) {
		if ( ! is_page( 'blog' ) ) {
			return $description;
		}
		$article = valence_blog_current();
		return $article ? $article[1]['summary'] : valence_data( 'blog' )['seo']['description'];
	}
);

/**
 * Card linking to an article.
 *
 * @param string $key     Article key.
 * @param array  $article Article row.
 * @param array  $labels  Shared labels.
 * @return string
 */
function valence_blog_card( $key, $article, $labels ) {
	ob_start();
	?>
	<a href="<?php echo esc_url( home_url( '/blog/' . $key . '/' ) ); ?>" class="vx-blog-card" data-reveal="card">
		<span class="vx-blog-card__meta"><?php echo esc_html( $labels['eyebrow'] . ' · ' . sprintf( $labels['minutes'], $article['minutes'] ) ); ?></span>
		<h3 class="vx-blog-card__title"><?php echo esc_html( $article['title'] ); ?></h3>
		<p class="vx-blog-card__text"><?php echo esc_html( $article['summary'] ); ?></p>
		<span class="vx-blog-card__action"><?php echo esc_html( $labels['read'] ); ?> <?php echo valence_icon( 'arrow' ); // phpcs:ignore ?></span>
	</a>
	<?php
	return ob_get_clean();
}

/**
 * Grid of article cards, optionally leaving one out.
 *
 * @param array  $data Data file.
 * @param string $skip Article key to leave out.
 * @return string
 */
function valence_blog_grid( $data, $skip = '' ) {
	$html = '';
	foreach ( $data['articles'] as $key => $article ) {
		if ( $key !== $skip ) {
			$html .= valence_blog_card( $key, $article, $data['labels'] );
		}
	}
	return '<div class="vx-blog-grid" data-reveal-stagger>' . $html . '</div>';
}

/**
 * Section head: eyebrow and title, optional link on the right.
 *
 * @param array $head [ eyebrow, title ].
 * @param array $link [ label, url ] or empty.
 * @return string
 */
function valence_blog_head( $head, $link = array() ) {
	ob_start();
	?>
	<div class="vx-head" data-reveal-stagger>
		<div class="vx-head__text">
			<p class="vx-eyebrow" data-reveal="blur"><?php echo esc_html( $head[0] ); ?></p>
			<h2 class="vx-h2" data-reveal-text><?php echo esc_html( $head[1] ); ?></h2>
		</div>
		<?php if ( $link ) : ?>
			<a href="<?php echo esc_url( $link[1] ); ?>" class="vx-link" data-reveal="blur"><?php echo esc_html( $link[0] ); ?></a>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * [vas_blog_section]
 *
 * @return string
 */
function valence_blog() {
	$data    = valence_data( 'blog' );
	$article = valence_blog_current();
	$cta     = $data['cta'];

	ob_start();
	if ( $article ) :
		list( $key, $post ) = $article;
		echo valence_page_banner( // phpcs:ignore
			array(
				'eyebrow' => $data['labels']['eyebrow'] . ' · ' . sprintf( $data['labels']['minutes'], $post['minutes'] ),
				'title'   => $post['title'],
				'lead'    => $post['summary'],
			)
		);
		?>
		<section class="vx vx-bleed vx-section vx-article">
			<div class="vx-container">
				<article class="vx-prose" data-reveal="blur"><?php echo wp_kses_post( $post['body'] ); ?></article>
				<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="vx-link vx-article__back"><?php echo esc_html( $data['labels']['back'] ); ?></a>
			</div>
		</section>
		<section class="vx vx-bleed vx-section vx-section--paper vx-stadium vx-stadium--night vx-blog">
			<?php echo valence_floats( 'blog-list' ); // phpcs:ignore ?>
			<div class="vx-container">
				<?php echo valence_blog_head( $data['more'], array( $data['labels']['back'], home_url( '/blog/' ) ) ); // phpcs:ignore ?>
				<?php echo valence_blog_grid( $data, $key ); // phpcs:ignore ?>
			</div>
		</section>
		<?php
	else :
		echo valence_page_banner( $data['banner'] ); // phpcs:ignore
		?>
		<section class="vx vx-bleed vx-section vx-section--paper vx-stadium vx-stadium--night vx-blog">
			<?php echo valence_floats( 'blog-list' ); // phpcs:ignore ?>
			<div class="vx-container">
				<?php echo valence_blog_head( $data['list'] ); // phpcs:ignore ?>
				<?php echo valence_blog_grid( $data ); // phpcs:ignore ?>
			</div>
		</section>
		<?php
		echo valence_closing( $cta ); // phpcs:ignore
	endif;
	return ob_get_clean();
}
add_shortcode( 'vas_blog_section', 'valence_blog' );
