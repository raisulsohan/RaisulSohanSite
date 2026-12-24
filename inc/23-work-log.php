<?php
/**
 * The Work Log, which is the site's home page: every piece of work by the day
 * it went up, newest first.
 *
 * There is one home for both editions, at / on the main site and in English
 * only. /work/, /en/work/ and /en/, where the log and the English edition's
 * front page used to be, lead there; a piece's own address (#id) goes along,
 * because a browser carries it over a redirect. The writing that used to stand
 * at / is at /writing/ on each edition (inc/08-the-post-list.php).
 *
 * A page of its own, outside the site's header and stylesheet, like the map
 * animation demos and the showreel: a calendar of the days work went up and
 * under it the list of the pieces, each playing in one pop-up player. Every piece is an HTML page in the theme (or
 * the showreel page), so the player is an iframe. The page itself is
 * parts/work-log.php.
 *
 * The theme's own pieces are listed in rs_work_log_builtin(), below; the
 * rest are added from Dashboard › Work Log. Either way a piece appears in
 * the calendar, the list and the player's order.
 *
 * @package raisul-sohan
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The log's address before it was the home page, relative to each edition's root. */
define( 'RS_WORK_LOG_SLUG', 'work' );

/** How many pieces the home page lists before its "Show more" button: one wide, then even rows of two. */
define( 'RS_WORK_HOME_FIRST', 31 );

function rs_work_log_rewrites() {
	add_rewrite_rule( '^' . RS_WORK_LOG_SLUG . '/?$', 'index.php?rs_work_log=1', 'top' );
}
add_action( 'init', 'rs_work_log_rewrites' );

/**
 * @param string[] $vars Public query vars.
 * @return string[]
 */
function rs_work_log_query_vars( $vars ) {
	$vars[] = 'rs_work_log';
	return $vars;
}
add_filter( 'query_vars', 'rs_work_log_query_vars' );

/**
 * The log's address: the home page of the main site, for both editions.
 *
 * @return string
 */
function rs_work_log_url() {
	return get_home_url( is_multisite() ? get_main_site_id() : null, '/' );
}

/**
 * Serve the home page and stop; nothing else in the theme runs for it.
 *
 * On either edition's front address, and on the log's old one. An older page
 * of the writing (/page/2/) leads to the same page under /writing/.
 */
function rs_work_log_render() {
	$old = (bool) get_query_var( 'rs_work_log' );

	if ( ! $old && ( ! is_home() || get_query_var( 'rs_writing' ) ) ) {
		return;
	}

	/* Two things the front address answers besides the page: a story picked at
	   random and the list on its own (inc/07-share-links.php, inc/08-the-post-list.php). */
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only, and public.
	if ( isset( $_GET['rs_random'] ) || isset( $_GET['rs_ajax'] ) ) {
		return;
	}

	if ( ! $old && is_paged() ) {
		rs_moved_to( rs_writing_url( null, (int) get_query_var( 'paged' ) ) );
	}

	if ( $old || ( is_multisite() && ! is_main_site() ) ) {
		rs_moved_to( rs_work_log_url() );
	}

	/* With every piece hidden there is no log to show, so the writing stands in. */
	if ( ! rs_work_log_page_items() ) {
		wp_safe_redirect( rs_writing_url() );
		exit;
	}

	/* Someone who manages the log gets its controls: never from a cache, never into one. */
	if ( rs_wla_can() ) {
		nocache_headers();
	}

	status_header( 200 );
	header( 'Content-Type: text/html; charset=UTF-8' );
	require RS_DIR . '/parts/work-log.php';
	exit;
}
add_action( 'template_redirect', 'rs_work_log_render', 1 );

/**
 * Send a visitor on from an address that has moved for good, with whatever
 * the address asked for (?visitor=1, a campaign's tags) still on it.
 *
 * A day is as long as a browser may remember it: one that kept a permanent
 * redirect for ever would go on following it if the pages ever moved again.
 *
 * @param string $url Where the page is now.
 */
function rs_moved_to( $url ) {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- wp_safe_redirect() cleans the address.
	$asked = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_QUERY ) : '';

	header( 'Cache-Control: public, max-age=86400' );
	wp_safe_redirect( $url . ( '' !== $asked ? '?' . $asked : '' ), 301 );
	exit;
}

/**
 * The English edition's site id, or 0 where there is no such edition.
 *
 * @return int
 */
function rs_en_site_id() {
	$pair = rs_edition_pair();

	if ( ! $pair ) {
		return 0;
	}

	return 'en' === $pair['lang'] ? $pair['other'] : $pair['here'];
}

/**
 * An address on the English edition, which is where the home page's links go.
 *
 * @param string $path From that edition's root.
 * @return string
 */
function rs_home_en_url( $path ) {
	$en = rs_en_site_id();
	return $en ? get_home_url( $en, $path ) : home_url( $path );
}

/**
 * The ways to reach me behind "Hire me" and "Get a free demo" on the home
 * page: the WhatsApp link of the CV, which is edited there, and the email of
 * the theme's settings. Either may be empty.
 *
 * @return array{wa: string, mail: string}
 */
function rs_hire_contacts() {
	$cv = rs_cv_data();
	$wa = empty( $cv['whatsapp'] ) ? '' : (string) $cv['whatsapp'];

	return array(
		'wa'   => 0 === strpos( $wa, 'https://wa.me/' ) ? strtok( $wa, '?' ) : '',
		'mail' => (string) rs_option( 'rs_email' ),
	);
}

/**
 * The kinds of work, in the order of the filters.
 *
 * A piece has one kind, what it is; whether it was made for a client is a mark
 * of its own ('client'), and the Client work filter lists every piece with it.
 * 'client' is also a kind because pieces sent before 9.10 may still have it.
 *
 * @return array[] key => { bn, en }
 */
function rs_work_log_kinds() {
	return array(
		'reel' => array( 'bn' => 'শোরিল', 'en' => 'Showreels' ),
		'map'  => array( 'bn' => 'ম্যাপ অ্যানিমেশন', 'en' => 'Map animation' ),
		'doc'  => array( 'bn' => 'ডকুমেন্টারি', 'en' => 'Documentary' ),
		'tool' => array( 'bn' => 'টুল প্রোমো', 'en' => 'Tool promos' ),
		'brand' => array( 'bn' => 'লোগো ও ইন্ট্রো', 'en' => 'Logos & intros' ),
		'edit' => array( 'bn' => 'রিল ও এডিট', 'en' => 'Reels & edits' ),
		'anim' => array( 'bn' => 'অ্যানিমেশন', 'en' => 'Animation' ),
		'client' => array( 'bn' => 'ক্লায়েন্টের কাজ', 'en' => 'Client work' ),
	);
}

/**
 * The name of a piece, or of a clip inside one, on an edition.
 *
 * @param array $it The piece or the clip.
 * @param bool  $en Whether for the English edition.
 * @return string
 */
function rs_work_log_name( $it, $en ) {
	return ! $en && ! empty( $it['title_bn'] ) ? $it['title_bn'] : $it['title'];
}

/**
 * The pieces that ship with the theme, newest first.
 *
 * The date is the day the piece went up on this site (the day its file
 * first came into this repository); change it if a piece was made earlier.
 * Pieces added from the dashboard live in the store (rs_work_log_store())
 * and join these in rs_work_log_all().
 *
 * Keys:
 * - id       Short, unique; it is the address of the piece (/#id).
 * - date     Y-m-d.
 * - kind     A key of rs_work_log_kinds().
 * - title    Its name; title_bn, if set, is its name on the Bengali edition.
 * - type_bn, type_en  The line above the title.
 * - desc_bn, desc_en  One sentence for the card.
 * - img      The thumbnail, relative to the theme (16:9).
 * - src      The page that plays, relative to the theme, or a full URL.
 * - src45    Its own 4:5 cut, if it has one.
 * - map      true for a map animation player: it takes ?embed, and its
 *            4:5 frame is ?ar=45 when there is no src45.
 * - preview  false to skip the silent preview on hover.
 * - client   true for work made for a client.
 * - yt, watch, dur  For a YouTube video: its id, its own page, its length in
 *            seconds; src is then YouTube's player.
 * - fb       For a Facebook reel: its id (src is Facebook's video plugin,
 *            watch its own page). A reel is always tall.
 * - tall     true for upright work (9:16, 4:5): the pop-up player gives it
 *            a tall frame. An uploaded piece's clips follow it, unless they
 *            are YouTube videos.
 * - clips    For a project: the pieces inside it, each { title, src, img }.
 *
 * @return array[]
 */
function rs_work_log_builtin() {
	$map = 'assets/demo/map-animation/';
	$th  = $map . 'thumbs/';

	return array(
		array(
			'id'      => 'lazyreply',
			'date'    => '2026-11-03',
			'kind'    => 'tool',
			'title'   => 'LazyReply',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'বাংলায় লিখুন, ইংরেজি পাঠান: যেকোনো চ্যাট বক্সে।',
			'desc_en' => 'Write in Bengali, send in English, in any chat box.',
			'img'     => 'assets/img/lazyreply.webp',
			'src'     => 'assets/demo/lazyreply-demo.html',
		),
		array(
			'id'      => 'bahrain',
			'date'    => '2026-10-20',
			'kind'    => 'map',
			'title'   => 'Bahrain: An Island With No Rivers',
			'title_bn' => 'বাহরাইন: নদীহীন এক দ্বীপ',
			'client'  => true,
			'type_bn' => 'ক্লায়েন্ট ডকুমেন্টারি',
			'type_en' => 'Client documentary',
			'desc_bn' => 'নদীহীন এক মরু দ্বীপ নিয়ে ইউটিউব ডকুমেন্টারির ম্যাপ সিনের হাইলাইট।',
			'desc_en' => 'Highlights of the map scenes made for a YouTube documentary on a desert island with no rivers.',
			'img'     => $th . '14.jpg',
			'src'     => $map . 'bahrain/highlights.html',
			'map'     => true,
		),
		array(
			'id'      => 'showreel-2026',
			'date'    => '2026-10-19',
			'kind'    => 'reel',
			'title'   => 'Showreel 2026',
			'title_bn' => 'শোরিল ২০২৬',
			'type_bn' => 'শোরিল',
			'type_en' => 'Showreel',
			'desc_bn' => '৬০ সেকেন্ডে ২৪টি কাজ, প্রতিটি বিটে একটি কাট।',
			'desc_en' => '24 pieces in 60 seconds, a cut on every beat.',
			'img'     => 'assets/img/showreel-2026.webp',
			'src'     => rs_showreel_url(),
			'preview' => false,
		),
		array(
			'id'      => 'hormuz',
			'date'    => '2026-10-14',
			'kind'    => 'map',
			'title'   => 'Breaking News: Strait of Hormuz',
			'title_bn' => 'ব্রেকিং নিউজ: হরমুজ প্রণালি',
			'type_bn' => '৩D স্যাটেলাইট নিউজ ম্যাপ',
			'type_en' => '3D satellite news map',
			'desc_bn' => 'স্যাটেলাইট রিলিফের উপর ৩D-তে ব্রেকিং নিউজ: রুটে একটা ডেস্ট্রয়ার, রেল থেকে ছোটা মিসাইল।',
			'desc_en' => 'Breaking news in 3D over satellite relief: a destroyer on its route, missiles off the rail.',
			'img'     => $th . '13.jpg',
			'src'     => $map . 'hormuz/hormuz-v2.html',
			'src45'   => $map . 'hormuz/hormuz-v2-4x5.html',
			'map'     => true,
		),
		array(
			'id'      => 'map-showreel',
			'date'    => '2026-10-14',
			'kind'    => 'reel',
			'title'   => 'Map Animation Showreel',
			'title_bn' => 'ম্যাপ অ্যানিমেশন শোরিল',
			'type_bn' => 'ম্যাপ অ্যানিমেশন প্রজেক্ট',
			'type_en' => 'Map animation project',
			'desc_bn' => '১৩টি ম্যাপ অ্যানিমেশন স্টাইল, কোডে বানানো। মূল রিলের সাথে প্রতিটা স্টাইল আলাদা ক্লিপ হিসেবেও আছে।',
			'desc_en' => '13 map animation styles made in code. Besides the reel, every style is a clip of its own.',
			'img'     => 'assets/img/map-animation-showreel.webp',
			'src'     => $map . 'showreel.html',
			'src45'   => $map . 'showreel-4x5.html',
			'map'     => true,
			'clips'   => array(
				array( 'title' => 'The World’s Largest Delta', 'src' => $map . '01-vox-delta.html', 'img' => $th . '01.jpg' ),
				array( 'title' => 'From Orbit to Dhaka', 'src' => $map . '02-globe-dive.html', 'img' => $th . '02.jpg' ),
				array( 'title' => 'Remittance Routes', 'src' => $map . '03-neon-routes.html', 'img' => $th . '03.jpg' ),
				array( 'title' => 'The Most Crowded Big Country', 'src' => $map . '04-3d-density.html', 'img' => $th . '04.jpg' ),
				array( 'title' => 'Case #0417', 'src' => $map . '05-crime-evidence-board.html', 'img' => $th . '05.jpg' ),
				array( 'title' => 'Signal Lost', 'src' => $map . '06-crime-surveillance.html', 'img' => $th . '06.jpg' ),
				array( 'title' => 'The Escape Route', 'src' => $map . '07-crime-dossier-route.html', 'img' => $th . '07.jpg' ),
				array( 'title' => 'Outside the Search Zone', 'src' => $map . '08-crime-search-grid.html', 'img' => $th . '08.jpg' ),
				array( 'title' => 'Manhattan, New York', 'src' => $map . '09-manhattan-vox.html', 'img' => $th . '09.jpg' ),
				array( 'title' => 'Dhaka, Bangladesh', 'src' => $map . '10-dhaka-night.html', 'img' => $th . '10.jpg' ),
				array( 'title' => 'Proof on Paper', 'src' => $map . 'shifting-shores.html', 'img' => $th . '11.jpg' ),
				array( 'title' => 'The Korean War', 'src' => $map . '12-korean-war.html', 'img' => $th . '12.jpg' ),
			),
		),
		array(
			'id'      => 'lazyfinds',
			'date'    => '2026-10-13',
			'kind'    => 'tool',
			'title'   => 'lazyFinds',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'ফাইলের নাম নয়, ভেতরে কী আছে তা লিখে খুঁজুন।',
			'desc_en' => 'Search files by what is inside them, not by their names.',
			'img'     => 'assets/img/lazyfinds.webp',
			'src'     => 'assets/demo/lazyfinds-demo.html',
		),
		array(
			'id'      => 'lazytyper',
			'date'    => '2026-10-10',
			'kind'    => 'tool',
			'title'   => 'LazyTyper',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'After Effects-এ এক ক্লিকে মানুষের মতো স্বাভাবিক টাইপিং অ্যানিমেশন।',
			'desc_en' => 'Human-like typing animation in After Effects, in one click.',
			'img'     => 'assets/img/lazytyper.webp',
			'src'     => 'assets/demo/lazytyper-demo.html',
		),
		array(
			'id'      => 'lazycat',
			'date'    => '2026-10-10',
			'kind'    => 'tool',
			'title'   => 'Lazy Cat Companion',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'ডেস্কটপের কোণে ঘুমায়, আদরে চোখ বোজে, ক্লিক করলে লাফিয়ে ওঠে।',
			'desc_en' => 'Sleeps in a corner of the desktop, purrs when petted, jumps when clicked.',
			'img'     => 'assets/img/lazycatcompanion.webp',
			'src'     => 'assets/demo/lazycat-demo.html',
		),
		array(
			'id'      => 'lazymaplayers',
			'date'    => '2026-10-09',
			'kind'    => 'tool',
			'title'   => 'LazyMapLayers',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'After Effects-এর জন্য ফ্রেম-নিখুঁত ম্যাপ ডিজাইন ও অ্যানিমেশন।',
			'desc_en' => 'Frame-exact map design and animation for After Effects.',
			'img'     => 'assets/img/lazymaplayers.svg',
			'src'     => 'assets/demo/lazymaplayers-demo.html',
		),
		array(
			'id'      => 'lazyeditmirror',
			'date'    => '2026-10-09',
			'kind'    => 'tool',
			'title'   => 'LazyEditMirror',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'ফ্রন্ট ক্যামেরার এডিট অডিও মিলিয়ে সাইড ক্যামেরায় কপি।',
			'desc_en' => 'Copies a front-camera edit onto the side camera, synced by audio.',
			'img'     => 'assets/img/lazyeditmirror.svg',
			'src'     => 'assets/demo/lazyeditmirror-demo.html',
		),
		array(
			'id'      => 'lazypin',
			'date'    => '2026-10-08',
			'kind'    => 'tool',
			'title'   => 'LazyPin',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'যেকোনো উইন্ডো এক ক্লিকে সবার উপরে পিন করে রাখুন।',
			'desc_en' => 'Pin any window on top of the others in one click.',
			'img'     => 'assets/img/lazypin.webp',
			'src'     => 'assets/demo/lazypin-demo.html',
			'src45'   => 'assets/demo/lazypin-demo-4x5.html',
		),
		array(
			'id'      => 'lazykick',
			'date'    => '2026-09-27',
			'kind'    => 'tool',
			'title'   => 'LazyKick',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'ক্লিপবোর্ড থেকে সরাসরি After Effects আর Premiere Pro-র টাইমলাইনে।',
			'desc_en' => 'From the clipboard straight to the After Effects and Premiere Pro timeline.',
			'img'     => 'assets/img/lazykick.svg',
			'src'     => 'assets/demo/lazykick-demo.html',
			'src45'   => 'assets/demo/lazykick-demo-vertical.html',
		),
		array(
			'id'      => 'lazy-image',
			'date'    => '2026-09-23',
			'kind'    => 'tool',
			'title'   => 'Lazy-Image',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'After Effects আর Premiere Pro-র ভেতরেই AI ইমেজ জেনারেটর।',
			'desc_en' => 'An AI image generator inside After Effects and Premiere Pro.',
			'img'     => 'assets/img/lazyimage.png',
			'src'     => 'assets/demo/lazy-image-demo.html',
			'src45'   => 'assets/demo/lazy-image-demo-vertical.html',
		),
		array(
			'id'      => 'lazymotiontoolkit',
			'date'    => '2026-09-22',
			'kind'    => 'tool',
			'title'   => 'LazyMotionToolkit',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'After Effects-এর জন্য নয়টি মোশন টুলের এক প্যানেল।',
			'desc_en' => 'Nine motion design tools in one After Effects panel.',
			'img'     => 'assets/img/lazymotiontoolkit.svg',
			'src'     => 'assets/demo/lazymotiontoolkit-demo.html',
			'src45'   => 'assets/demo/lazymotiontoolkit-demo-vertical.html',
		),
		array(
			'id'      => 'lazylord',
			'date'    => '2026-09-17',
			'kind'    => 'tool',
			'title'   => 'LazyLord',
			'type_bn' => 'টুল প্রোমো ভিডিও',
			'type_en' => 'Tool promo',
			'desc_bn' => 'Figma, Photoshop, Illustrator আর After Effects-এর মধ্যে আসল আর্টওয়ার্ক আদান-প্রদান।',
			'desc_en' => 'Moves real artwork between Figma, Photoshop, Illustrator and After Effects.',
			'img'     => 'assets/img/lazylord.svg',
			'src'     => 'assets/demo/lazylord-demo.html',
			'src45'   => 'assets/demo/lazylord-demo-vertical.html',
		),
	);
}

/*
 * The store: pieces added from Dashboard › Work Log (inc/24-work-log-admin.php),
 * and which pieces are hidden. One network option, so both editions show the
 * same log; the files sit under the main site's uploads, in rs-work/<id>/.
 */
define( 'RS_WORK_LOG_OPTION', 'rs_work_log_store_v1' );

/**
 * The stored pieces and the hidden list.
 *
 * @return array{items: array<string, array>, hidden: array<string, bool>}
 */
function rs_work_log_store() {
	$store = get_site_option( RS_WORK_LOG_OPTION, array() );
	$store = is_array( $store ) ? $store : array();

	return array(
		'items'  => isset( $store['items'] ) && is_array( $store['items'] ) ? $store['items'] : array(),
		'hidden' => isset( $store['hidden'] ) && is_array( $store['hidden'] ) ? $store['hidden'] : array(),
	);
}

/**
 * Save the store, and empty the page cache so the home page shows the change.
 *
 * @param array $store As rs_work_log_store() returns it.
 */
function rs_work_log_store_save( $store ) {
	update_site_option( RS_WORK_LOG_OPTION, $store );

	if ( function_exists( 'rs_purge_host_cache_soon' ) ) {
		rs_purge_host_cache_soon();
	}
}

/**
 * Where the uploaded pieces live: the main site's uploads, rs-work/.
 *
 * @return array{dir: string, url: string}
 */
function rs_work_log_files() {
	static $files = null;

	if ( null === $files ) {
		$switched = is_multisite() && get_current_blog_id() !== get_main_site_id();
		if ( $switched ) {
			switch_to_blog( get_main_site_id() );
		}
		$up = wp_upload_dir( null, false );
		if ( $switched ) {
			restore_current_blog();
		}
		$files = array(
			'dir' => trailingslashit( $up['basedir'] ) . 'rs-work',
			'url' => set_url_scheme( trailingslashit( $up['baseurl'] ) . 'rs-work' ),
		);
	}

	return $files;
}

/**
 * The address of a file inside a stored piece, each part of its path
 * encoded (the pieces keep their own folder and file names, spaces and all).
 *
 * @param string $dir  The piece's folder under rs-work/.
 * @param string $path The file, relative to that folder.
 * @return string
 */
function rs_work_log_file_url( $dir, $path ) {
	$parts = array_map( 'rawurlencode', explode( '/', trim( $dir . '/' . $path, '/' ) ) );
	return rs_work_log_files()['url'] . '/' . implode( '/', $parts );
}

/**
 * The address a YouTube video plays at inside the player: without cookies
 * until it plays, and starting at once, since a click opened it.
 *
 * @param string $id The video's id.
 * @return string
 */
function rs_work_log_yt( $id ) {
	return 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $id ) . '?autoplay=1&playsinline=1&rel=0';
}

/**
 * The address of a YouTube video's own page.
 *
 * @param string $id The video's id.
 * @return string
 */
function rs_work_log_yt_watch( $id ) {
	return 'https://www.youtube.com/watch?v=' . rawurlencode( $id );
}

/**
 * The address of a Facebook reel or video's own page.
 *
 * @param string $id The video's id (digits).
 * @return string
 */
function rs_work_log_fb_watch( $id ) {
	return 'https://www.facebook.com/reel/' . rawurlencode( $id ) . '/';
}

/**
 * The address a Facebook reel plays at inside the player: Facebook's own
 * video plugin, which plays for visitors who are not signed in. Nothing of
 * Facebook's loads until the player opens it.
 *
 * @param string $id The video's id (digits).
 * @return string
 */
function rs_work_log_fb( $id ) {
	return 'https://www.facebook.com/plugins/video.php?href=' . rawurlencode( rs_work_log_fb_watch( $id ) ) . '&show_text=false&autoplay=true';
}

/**
 * A stored piece in the shape the page reads (see rs_work_log_builtin()).
 *
 * @param array $it The stored record.
 * @return array
 */
function rs_work_log_from_store( $it ) {
	$kinds = rs_work_log_kinds();
	$kind  = isset( $kinds[ $it['kind'] ] ) ? $it['kind'] : 'anim';
	$dir   = $it['dir'];
	$row   = array(
		'id'      => $it['id'],
		'date'    => $it['date'],
		'kind'    => $kind,
		'title'   => $it['title'],
		'title_bn' => isset( $it['title_bn'] ) ? (string) $it['title_bn'] : '',
		'client'  => ! empty( $it['client'] ) || 'client' === $kind,
		'tall'    => ! empty( $it['tall'] ),
		'type_bn' => '' !== (string) $it['type_bn'] ? $it['type_bn'] : $kinds[ $kind ]['bn'],
		'type_en' => '' !== (string) $it['type_en'] ? $it['type_en'] : $kinds[ $kind ]['en'],
		'desc_bn' => (string) $it['desc_bn'],
		'desc_en' => '' !== (string) $it['desc_en'] ? $it['desc_en'] : (string) $it['desc_bn'],
		'img'     => rs_work_log_file_url( $dir, $it['poster'] ),
		'src'     => rs_work_log_file_url( $dir, $it['entry'] ),
		/* A silent preview would fetch the whole piece; only small ones get one.
		   A video streams, so it always may. */
		'preview' => ! empty( $it['video'] ) || (int) $it['bytes'] < 15 * MB_IN_BYTES,
		'source'  => 'upload',
	);

	/* A YouTube video: nothing of YouTube's loads until it is opened, so no preview either. */
	if ( ! empty( $it['yt'] ) ) {
		$row['src']     = rs_work_log_yt( $it['yt'] );
		$row['watch']   = rs_work_log_yt_watch( $it['yt'] );
		$row['yt']      = $it['yt'];
		$row['dur']     = isset( $it['dur'] ) ? (int) $it['dur'] : 0;
		$row['preview'] = false;
	}

	/* A Facebook reel: the same, upright, played by Facebook's plugin. */
	if ( ! empty( $it['fb'] ) ) {
		$row['src']     = rs_work_log_fb( $it['fb'] );
		$row['watch']   = rs_work_log_fb_watch( $it['fb'] );
		$row['fb']      = $it['fb'];
		$row['dur']     = isset( $it['dur'] ) ? (int) $it['dur'] : 0;
		$row['tall']    = true;
		$row['preview'] = false;
	}

	if ( ! empty( $it['entry45'] ) ) {
		$row['src45'] = rs_work_log_file_url( $dir, $it['entry45'] );
	}

	if ( ! empty( $it['clips'] ) ) {
		$row['clips'] = array();
		foreach ( $it['clips'] as $c ) {
			if ( ! empty( $c['fb'] ) ) {
				$src   = rs_work_log_fb( $c['fb'] );
				$watch = rs_work_log_fb_watch( $c['fb'] );
			} elseif ( ! empty( $c['yt'] ) ) {
				$src   = rs_work_log_yt( $c['yt'] );
				$watch = rs_work_log_yt_watch( $c['yt'] );
			} else {
				$src   = rs_work_log_file_url( $dir, $c['entry'] );
				$watch = '';
			}
			$row['clips'][] = array(
				'title' => $c['title'],
				'title_bn' => isset( $c['title_bn'] ) ? (string) $c['title_bn'] : '',
				'src'   => $src,
				'watch' => $watch,
				'tall'  => ! empty( $c['tall'] ) || ! empty( $c['fb'] ) || ( ! empty( $it['tall'] ) && empty( $c['yt'] ) ),
				'img'   => rs_work_log_file_url( $dir, $c['poster'] ),
			);
		}
	}

	return $row;
}

/**
 * Every piece, the theme's and the stored ones, with a hidden flag.
 *
 * @return array[]
 */
function rs_work_log_all() {
	$store = rs_work_log_store();
	$all   = array();

	foreach ( rs_work_log_builtin() as $it ) {
		$it['source'] = 'theme';
		$all[]        = $it;
	}
	foreach ( $store['items'] as $it ) {
		if ( ! empty( $it['id'] ) && ! empty( $it['dir'] ) ) {
			$all[] = rs_work_log_from_store( $it );
		}
	}
	foreach ( $all as $i => $it ) {
		$all[ $i ]['hidden'] = ! empty( $store['hidden'][ $it['id'] ] );
	}

	return $all;
}

/**
 * The pieces the page shows: every piece that is not hidden.
 *
 * @return array[]
 */
function rs_work_log_items() {
	return array_values(
		array_filter(
			rs_work_log_all(),
			function ( $it ) {
				return empty( $it['hidden'] );
			}
		)
	);
}
