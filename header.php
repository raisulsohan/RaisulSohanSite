<?php
/**
 * Header template.
 *
 * @package raisul-sohan
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . ( rs_is_en() ? '/assets/fonts/noto-serif-bengali-latin.woff2' : '/assets/fonts/noto-serif-bengali-bengali.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php /* The interface face as well: the header, the titles and every control are set in it, so it is on screen as soon as the serif. */ ?>
	<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . ( rs_is_en() ? '/assets/fonts/inter-latin.woff2' : '/assets/fonts/anek-bangla-500-bengali.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<script>try{if(window.history&&window.history.replaceState&&window.location.search){var p=new URLSearchParams(window.location.search),d=false,t=['fbclid','gclid','utm_source','utm_medium','utm_campaign','utm_term','utm_content'];for(var i=0;i<t.length;i++){if(p.has(t[i])){p.delete(t[i]);d=true;}}if(d){var n=window.location.pathname+(p.toString()?'?'+p.toString():'')+window.location.hash;window.history.replaceState(null,'',n);}}var a=window.localStorage.getItem('rs-anim');if(a==='false')document.body.classList.remove('rs-animated');else if(a==='true')document.body.classList.add('rs-animated');}catch(e){}</script>

<a class="rs-sr" href="#rs-content"><?php echo esc_html( rs_is_en() ? 'Skip to content' : 'মূল লেখায় যান' ); ?></a>

<?php
/* Four places to go, the same four from every page: the work (the home page),
   the writing, the tools and the CV. Whatever is not one of the other three
   belongs to the writing: a story, a category, the timeline, the shelf. */
$rs_here = null !== rs_portfolio_path() ? 'tools' : ( function_exists( 'rs_is_cv_page' ) && rs_is_cv_page() ? 'cv' : 'writing' );
$rs_nav  = array(
	'work'    => array( rs_work_log_url(), rs_is_en() ? 'Work' : 'কাজ' ),
	'writing' => array( rs_writing_url(), rs_is_en() ? 'Writing' : 'লেখা' ),
	'tools'   => array( home_url( '/portfolio/' ), rs_is_en() ? 'Tools' : 'টুল' ),
	'cv'      => array( home_url( '/cv/' ), rs_is_en() ? 'CV' : 'সিভি' ),
);
?>
<header class="rs-header">
	<div class="rs-header__inner">
		<a class="rs-header__brand" href="<?php echo esc_url( rs_work_log_url() ); ?>"><?php echo esc_html( rs_is_en() ? 'Raisul Sohan' : 'রাইসুল সোহান' ); ?></a>

		<nav class="rs-header__nav" aria-label="<?php echo esc_attr( rs_is_en() ? 'Main menu' : 'প্রধান মেনু' ); ?>">
			<?php foreach ( $rs_nav as $rs_key => $rs_item ) : ?>
				<a class="rs-header__link" href="<?php echo esc_url( $rs_item[0] ); ?>"<?php echo $rs_key === $rs_here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $rs_item[1] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<div class="rs-header__end">
			<button class="rs-icon" type="button" data-rs-open="search" aria-label="<?php echo esc_attr( rs_is_en() ? 'Search' : 'সার্চ' ); ?>">
				<?php echo wp_kses( rs_icon( 'search' ), rs_svg_tags() ); ?>
			</button>

			<button class="rs-icon rs-theme" type="button" data-rs-theme aria-label="<?php echo esc_attr( rs_is_en() ? 'Toggle theme' : 'ডার্ক ও লাইট মোড বদলান' ); ?>">
				<span class="rs-theme__moon"><?php echo wp_kses( rs_icon( 'moon' ), rs_svg_tags() ); ?></span>
				<span class="rs-theme__sun"><?php echo wp_kses( rs_icon( 'sun' ), rs_svg_tags() ); ?></span>
			</button>

			<?php $rs_email = rs_option( 'rs_email' ); ?>
			<?php if ( $rs_email ) : ?>
				<button class="rs-icon" type="button" data-rs-copy="<?php echo esc_attr( $rs_email ); ?>" data-rs-copy-kind="mail" title="<?php echo esc_attr( $rs_email ); ?>" aria-label="<?php echo esc_attr( rs_is_en() ? 'Copy email' : 'মেইল কপি করুন' ); ?>">
					<?php echo wp_kses( rs_icon( 'mail' ), rs_svg_tags() ); ?>
				</button>
			<?php endif; ?>

			<?php $rs_switcher = rs_lang_switcher_data(); ?>
			<a class="rs-lang-switcher" href="<?php echo esc_url( $rs_switcher['url'] ); ?>" title="<?php echo esc_attr( $rs_switcher['title'] ); ?>" lang="<?php echo esc_attr( rs_is_en() ? 'bn' : 'en' ); ?>" hreflang="<?php echo esc_attr( rs_is_en() ? 'bn' : 'en' ); ?>"><?php echo esc_html( $rs_switcher['label'] ); ?></a>
		</div>
	</div>

	<?php /* The subjects of the writing, so only where the writing is. */ ?>
	<?php if ( 'writing' === $rs_here && has_nav_menu( 'rs_primary' ) ) : ?>
		<nav class="rs-navbar" aria-label="<?php echo esc_attr( rs_is_en() ? 'Subjects' : 'বিষয়' ); ?>">
			<div class="rs-wrap rs-navbar__inner">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'rs_primary',
						'container'      => false,
						'menu_class'     => 'rs-navbar__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
		</nav>
	<?php endif; ?>
</header>
