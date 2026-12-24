<?php
/**
 * The home page: the Work Log, served at / by rs_work_log_render().
 *
 * One page for both editions, in English only. Who made the work stays on the
 * left (portrait, showreel, the kinds as filters, the other pages). On the
 * right stands a calendar of the days work went up, and under it the pieces
 * (rs_work_log_items()), newest first, a month at a time: the newest one wide
 * and the rest in two even columns. The first RS_WORK_HOME_FIRST pieces show; a
 * button brings the rest. A day in the calendar leads to its pieces, and the
 * days without a piece of the chosen kind step back.
 *
 * "Hire me" and "Get a free demo" stand in four places: always in sight on the
 * left (on a phone, in a bar at the foot of the screen), between the pieces
 * now and then, under a playing piece, and at the end. Each opens a window
 * with WhatsApp and Email, the message already begun, with the piece's name in
 * it when one is playing.
 *
 * A card shows a silent preview of its piece when the pointer rests on it, and
 * plays it in the pop-up player when clicked. Everything is rendered here, so
 * the full page cache keeps it as it is, and without the script every card is
 * there and still opens its piece. The page is outside the site's header
 * and stylesheet, and follows the same light or dark choice.
 *
 * @package raisul-sohan
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rs_wl_kinds  = rs_work_log_kinds();
$rs_wl_items  = rs_work_log_page_items();
$rs_wl_manage = rs_work_log_manage();
$rs_wl_reach  = rs_hire_contacts();

/* Newest first; a stable sort keeps the listed order within a day. */
usort(
	$rs_wl_items,
	function ( $a, $b ) {
		return strcmp( $b['date'], $a['date'] );
	}
);

$rs_wl_abs = function ( $path ) {
	return preg_match( '#^https?://#', $path ) ? $path : RS_URI . '/' . ltrim( $path, '/' );
};

/** A Y-m-d or Y-m in a date() format. gmdate() names months in English whatever the site's language. */
$rs_wl_date = function ( $format, $ymd ) {
	return gmdate( $format, strtotime( ( 7 === strlen( $ymd ) ? $ymd . '-15' : $ymd ) . ' 12:00:00 UTC' ) );
};

/** "3 pieces". */
$rs_wl_count = function ( $n ) {
	return $n . ( 1 === $n ? ' piece' : ' pieces' );
};

/** A line about a piece, or nothing when only its Bengali was written: this page is in English. */
$rs_wl_line = function ( $text ) {
	return preg_match( '/[\x{0980}-\x{09FF}]/u', $text ) ? '' : $text;
};

/* Month → pieces, newest first. */
$rs_wl_tree = array();
foreach ( $rs_wl_items as $rs_wl_it ) {
	$rs_wl_tree[ substr( $rs_wl_it['date'], 0, 7 ) ][] = $rs_wl_it;
}

/* Only the kinds in use get a filter; Client work counts every piece marked so. */
$rs_wl_used = array();
foreach ( array_keys( $rs_wl_kinds ) as $rs_wl_k ) {
	$rs_wl_n = count(
		array_filter(
			$rs_wl_items,
			function ( $it ) use ( $rs_wl_k ) {
				return 'client' === $rs_wl_k ? ! empty( $it['client'] ) : $it['kind'] === $rs_wl_k;
			}
		)
	);
	if ( $rs_wl_n ) {
		$rs_wl_used[ $rs_wl_k ] = $rs_wl_n;
	}
}

/*
 * The calendar: the recent stretch a day to a cell, every month from this one
 * back to the oldest piece before three empty months in a row; work older
 * than that a year to a row, a month to a cell. The recent months stand under
 * their year.
 */
$rs_wl_days_on = array();
foreach ( $rs_wl_items as $rs_wl_it ) {
	$rs_wl_days_on[ $rs_wl_it['date'] ] = true;
}
$rs_wl_first_ym = substr( end( $rs_wl_items )['date'], 0, 7 );
reset( $rs_wl_items );
$rs_wl_now_ym = current_time( 'Y-m' );
if ( $rs_wl_now_ym < $rs_wl_first_ym ) {
	$rs_wl_now_ym = $rs_wl_first_ym;
}
$rs_wl_strip = array();
$rs_wl_run   = array();
$rs_wl_empty = 0;
for ( $rs_wl_ts = strtotime( $rs_wl_now_ym . '-01 12:00:00 UTC' ); gmdate( 'Y-m', $rs_wl_ts ) >= $rs_wl_first_ym; $rs_wl_ts = strtotime( '-1 month', $rs_wl_ts ) ) {
	$rs_wl_ym    = gmdate( 'Y-m', $rs_wl_ts );
	$rs_wl_run[] = $rs_wl_ym;
	if ( isset( $rs_wl_tree[ $rs_wl_ym ] ) ) {
		$rs_wl_strip = $rs_wl_run;
		$rs_wl_empty = 0;
	} elseif ( ++$rs_wl_empty > 2 && $rs_wl_strip ) {
		break;
	}
}
$rs_wl_years = array();
$rs_wl_from  = end( $rs_wl_strip );
foreach ( $rs_wl_tree as $rs_wl_ym => $rs_wl_list ) {
	if ( $rs_wl_ym < $rs_wl_from ) {
		$rs_wl_years[ substr( $rs_wl_ym, 0, 4 ) ][ (int) substr( $rs_wl_ym, 5, 2 ) ] = count( $rs_wl_list );
	}
}
krsort( $rs_wl_years );

$rs_wl_here    = rs_work_log_url();
$rs_wl_title   = 'Raisul Sohan · Motion Designer and Animator';
$rs_wl_lead    = 'Motion designer and animator in Dhaka. I make maps, documentaries, 3D and reels.';
$rs_wl_desc    = 'The work of Raisul Sohan, motion designer and animator in Dhaka, Bangladesh: map animation, documentaries, 3D, reels and showreels. Every piece plays on the page.';
$rs_wl_og      = RS_URI . '/assets/img/showreel/og.jpg';
$rs_wl_pages   = array(
	'Writing' => rs_home_en_url( '/' . RS_WRITING_SLUG . '/' ),
	'Tools'   => rs_home_en_url( '/portfolio/' ),
	'CV'      => rs_home_en_url( '/cv/' ),
);

/** The address a card links to without the script: the piece itself. */
$rs_wl_open = function ( $it ) use ( $rs_wl_abs ) {
	if ( ! empty( $it['watch'] ) ) {
		return $it['watch'];
	}
	$src = $rs_wl_abs( $it['src'] );
	if ( ! empty( $it['map'] ) ) {
		$src .= '?ver=' . rawurlencode( RS_VERSION );
	}
	return $src;
};

$rs_wl_icon_play = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.6-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z"/></svg>';
/** A line icon from one path. */
$rs_wl_icon = function ( $d ) {
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $d . '"/></svg>';
};

/** What stands on a card's picture: where it plays and how long it is, its clips, its two frames. */
$rs_wl_tags = function ( $it ) {
	$tags = array();
	if ( ! empty( $it['yt'] ) || ! empty( $it['fb'] ) ) {
		$s      = empty( $it['dur'] ) ? 0 : (int) $it['dur'];
		$tags[] = ( empty( $it['fb'] ) ? 'YouTube' : 'Facebook' ) . ( $s ? ' · ' . ( $s >= 3600 ? sprintf( '%d:%02d:%02d', intdiv( $s, 3600 ), intdiv( $s % 3600, 60 ), $s % 60 ) : sprintf( '%d:%02d', intdiv( $s, 60 ), $s % 60 ) ) : '' );
	}
	if ( ! empty( $it['clips'] ) ) {
		$tags[] = count( $it['clips'] ) . ' clips';
	}
	if ( ! empty( $it['src45'] ) || ! empty( $it['map'] ) ) {
		$tags[] = '16:9 · 4:5';
	}
	return $tags;
};

/** The kinds as filters: down the left side on a wide window, a row above the list on a narrow one. */
$rs_wl_filters = function () use ( $rs_wl_kinds, $rs_wl_used, $rs_wl_items ) {
	$rows = array( 'all' => array( 'All work', count( $rs_wl_items ) ) );
	foreach ( $rs_wl_used as $k => $n ) {
		$rows[ $k ] = array( $rs_wl_kinds[ $k ]['en'], $n );
	}
	echo '<div class="kinds" role="group" aria-label="Filter by kind">';
	foreach ( $rows as $k => $row ) {
		printf( '<button type="button" class="chip" data-k="%s" aria-pressed="%s">%s<small>%d</small></button>', esc_attr( $k ), 'all' === $k ? 'true' : 'false', esc_html( $row[0] ), (int) $row[1] );
	}
	echo '</div>';
};

/* The two offers: the window's words, and the message it begins. %s is a piece's name. */
$rs_wl_asks = array(
	'hire' => array(
		'title'   => 'Hire me',
		'lead'    => 'Tell me about the job. Where shall we talk?',
		'text'    => 'Hi Raisul, I saw your work on raisulsohan.com and I’d like to hire you.',
		'piece'   => 'Hi Raisul, I saw “%s” on raisulsohan.com. I’d like to hire you for something like it.',
		'subject' => 'I’d like to hire you',
	),
	'demo' => array(
		'title'   => 'Get a free demo',
		'lead'    => 'Tell me what you need, and see a demo before you decide. It’s free.',
		'text'    => 'Hi Raisul, I saw your work on raisulsohan.com and I’d like a free demo.',
		'piece'   => 'Hi Raisul, I saw “%s” on raisulsohan.com. I’d like a free demo of something like it.',
		'subject' => 'A free demo',
	),
);

/* The lines between the pieces: in turn through all the work, and one of its own for each kind. */
$rs_wl_lines = array(
	'all'   => array( 'Want one like these?', 'Got a video in mind?', 'Seen enough? Let’s make yours.', 'Your video could stand right here.' ),
	'kinds' => array(
		'reel'   => 'Want a showreel like these?',
		'map'    => 'Need a map like these?',
		'doc'    => 'Need a documentary like these?',
		'tool'   => 'Got a product to show off?',
		'brand'  => 'Need a logo that moves?',
		'edit'   => 'Need reels like these?',
		'anim'   => 'Need an animation like these?',
		'client' => 'Want to be the next client?',
	),
);

/** The two buttons. They stay two: one to hire, one to ask for a demo. */
$rs_wl_buttons = function () use ( $rs_wl_asks ) {
	foreach ( $rs_wl_asks as $k => $ask ) {
		printf( '<button type="button" class="btn btn--%1$s" data-ask="%1$s">%2$s</button>', esc_attr( $k ), esc_html( $ask['title'] ) );
	}
};

/** The card between the pieces. */
$rs_wl_nudge = function ( $line ) use ( $rs_wl_buttons ) {
	echo '<div class="ask"><div><b>' . esc_html( $line ) . '</b><span>Hire me, or see a free demo first.</span></div><div class="ask-b">';
	$rs_wl_buttons();
	echo '</div></div>';
};
$rs_wl_can_ask = $rs_wl_reach['wa'] || $rs_wl_reach['mail'];

$rs_wl_ld = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'      => 'WebSite',
			'@id'        => $rs_wl_here . '#website',
			'name'       => 'Raisul Sohan',
			'url'        => $rs_wl_here,
			'inLanguage' => array( 'en', 'bn' ),
			'publisher'  => array( '@id' => $rs_wl_here . '#person' ),
		),
		array(
			'@type'    => 'Person',
			'@id'      => $rs_wl_here . '#person',
			'name'     => 'Raisul Sohan',
			'jobTitle' => 'Motion Designer and Animator',
			'url'      => $rs_wl_here,
			'image'    => RS_URI . '/assets/img/raisul-sohan.webp',
			'sameAs'   => array_values( array_filter( array( rs_option( 'rs_linkedin' ), rs_option( 'rs_facebook' ), 'https://www.youtube.com/@lettertosohan' ) ) ),
		),
	),
);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" href="<?php echo esc_url( RS_URI . '/assets/fonts/inter-latin.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<title><?php echo esc_html( $rs_wl_title ); ?></title>
<meta name="description" content="<?php echo esc_attr( $rs_wl_desc ); ?>">
<link rel="canonical" href="<?php echo esc_url( $rs_wl_here ); ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="Raisul Sohan">
<meta property="og:title" content="<?php echo esc_attr( $rs_wl_title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $rs_wl_desc ); ?>">
<meta property="og:url" content="<?php echo esc_url( $rs_wl_here ); ?>">
<meta property="og:image" content="<?php echo esc_url( $rs_wl_og ); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#f5f5f7">
<?php wp_site_icon(); ?>
<script type="application/ld+json"><?php echo wp_json_encode( $rs_wl_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
<?php rs_theme_boot(); ?>
<?php rs_inline_fonts(); ?>
<style>
	:root {
		--max: 1120px; --pad: 20px;
		--bg: #f5f5f7; --tile: #fff; --fg: #1d1d1f; --fg2: #3f3f44; --mut: #67676d; --dim: #77777d; --line: rgba(0, 0, 0, .11); --line2: rgba(0, 0, 0, .2); --soft: rgba(0, 0, 0, .055); --ph: #e3e3e8; --hot: #c93206;
		--acc: #ff4a1c; --acc2: #ff6238; --ink: #0b0a0d; --out: cubic-bezier(.16, 1, .3, 1);
		--sans: "Inter", "Anek Bangla", system-ui, sans-serif;
		color-scheme: light; accent-color: var(--acc);
	}
	:root[data-theme="dark"], .dark {
		--bg: #000; --tile: #141416; --tile2: #1d1d1f; --fg: #f5f5f7; --fg2: #d2d2d7; --mut: #a1a1a6; --dim: #86868b; --line: rgba(255, 255, 255, .13); --line2: rgba(255, 255, 255, .24); --soft: rgba(255, 255, 255, .1); --ph: #18181b; --hot: #ff6a44;
		color-scheme: dark;
	}
	* { box-sizing: border-box; }
	[hidden] { display: none !important; }
	html { scroll-behavior: smooth; scroll-padding-top: 90px; }
	body { margin: 0; background: var(--bg); color: var(--fg); font: 17px/1.55 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: clip; }
	body.locked { overflow: hidden; }
	::selection { background: var(--acc); color: var(--ink); }
	a { color: inherit; }
	img { max-width: 100%; }
	button { font: inherit; color: inherit; }
	h1, h2, h3, p { margin: 0; }
	h1, h2 { text-wrap: balance; letter-spacing: -.022em; }
	:focus-visible { outline: 2px solid var(--acc); outline-offset: 3px; }
	.sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
	.wrap { max-width: calc(var(--max) + 2 * var(--pad)); margin-inline: auto; padding-inline: var(--pad); }
	.dot { display: inline-block; width: .17em; height: .17em; margin-left: .07em; border-radius: 50%; background: var(--acc); }
	.btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; padding: 0 20px; border: 0; border-radius: 980px; background: var(--soft); color: var(--fg); font-size: 16px; font-weight: 600; text-decoration: none; white-space: nowrap; cursor: pointer; transition: background-color .2s; }
	.btn:hover { background: var(--line2); }
	.btn--hire { background: var(--acc); color: var(--ink); }
	.btn--hire:hover { background: var(--acc2); }
	.btn--demo { background: var(--fg); color: var(--bg); }
	.btn--demo:hover { background: var(--fg2); }
	.btn svg { width: 14px; height: 14px; fill: currentColor; }

	/* ── the cards: one size, in even columns */
	.grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 34px 22px; }
	.cell { min-width: 0; }
	.t { display: block; text-decoration: none; }
	.t-pic { position: relative; display: block; aspect-ratio: 16 / 9; overflow: hidden; border-radius: 14px; background: var(--ph); isolation: isolate; }
	/* a standing picture is shown whole, over a blur of itself */
	.t-pic.tall::before { content: ""; position: absolute; inset: -14%; background: var(--p) center / cover; filter: blur(16px) brightness(.72) saturate(1.15); }
	.t-pic img, .t-pic video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
	.t-pic.tall img, .t-pic.tall video { object-fit: contain; }
	.t-pic iframe { position: absolute; top: 0; left: 0; width: 1280px; height: 720px; border: 0; transform-origin: 0 0; opacity: 0; pointer-events: none; background: #000; transition: opacity .35s; }
	.t-pic iframe.on { opacity: 1; }
	.t-pic img { transition: transform .8s var(--out); }
	.t:hover .t-pic:not(.tall) img { transform: scale(1.03); }
	.t-pic video { opacity: 0; transition: opacity .35s; }
	.t-pic video.on { opacity: 1; }
	.t-pic::after { content: ""; position: absolute; inset: 0; border-radius: inherit; box-shadow: inset 0 0 0 1px rgba(128, 128, 128, .22); transition: box-shadow .2s; }
	.t:hover .t-pic::after, .flash .t-pic::after { box-shadow: inset 0 0 0 3px var(--acc); }
	.t-tag { position: absolute; left: 10px; bottom: 10px; z-index: 1; display: flex; flex-wrap: wrap; gap: 5px; color: #fff; font-size: 12.5px; font-weight: 600; line-height: 1.5; font-variant-numeric: tabular-nums; }
	.t-tag span { padding: 2px 9px; border-radius: 980px; background: rgba(0, 0, 0, .74); white-space: nowrap; }
	.t-name { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; margin-top: 12px; font-size: 17px; line-height: 1.4; font-weight: 600; }
	.t:hover .t-name, .flash .t-name { color: var(--hot); }
	.t-meta { display: block; margin-top: 3px; color: var(--mut); font-size: 14.5px; line-height: 1.45; }

	/* ── the log */
	.log { padding-block: 64px 30px; }
	.log-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 24px; }
	.log-head h2 { font-size: clamp(28px, 3vw, 38px); line-height: 1.25; font-weight: 700; }
	.bar { position: sticky; top: 0; z-index: 20; margin-inline: calc(var(--pad) * -1); padding: 12px var(--pad); background: var(--bg); }
	.kinds { display: flex; gap: 6px; margin-inline: calc(var(--pad) * -1); padding-inline: var(--pad); overflow-x: auto; scrollbar-width: none; overscroll-behavior-x: contain; }
	.kinds.is-more { -webkit-mask-image: linear-gradient(90deg, #000 calc(100% - 54px), transparent); mask-image: linear-gradient(90deg, #000 calc(100% - 54px), transparent); }
	.chip { flex: none; min-height: 40px; padding: 0 14px; border: 0; border-radius: 980px; background: var(--soft); color: var(--fg2); font-size: 15px; font-weight: 500; white-space: nowrap; cursor: pointer; transition: background-color .2s; }
	.chip small { margin-left: 6px; font-size: .88em; color: var(--mut); font-variant-numeric: tabular-nums; }
	.chip:hover { background: var(--line2); }
	.chip[aria-pressed="true"] { background: var(--fg); color: var(--bg); font-weight: 600; }
	.chip[aria-pressed="true"] small { color: inherit; opacity: .7; }
	.month { padding-top: 26px; }
	.month + .month { margin-top: 30px; }
	.month-l { display: flex; align-items: baseline; gap: 10px; margin-bottom: 16px; }
	.month-l h3 { font-size: 21px; line-height: 1.4; font-weight: 700; }
	.month-l span { color: var(--mut); font-size: 15.5px; }
	.more { display: flex; justify-content: center; padding-block: 48px 24px; }
	.more .btn { min-height: 50px; padding-inline: 28px; background: var(--fg); color: var(--bg); }
	.more .btn:hover { background: var(--hot); }

	/* the calendar */
	.cal { padding-block: 16px 10px; }
	.cal-head { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 4px 16px; margin-bottom: 18px; }
	.cal-head b { font-size: 19px; }
	.cal-head span { color: var(--mut); font-size: 15px; }
	.cal-head span i { display: inline-block; width: 11px; height: 11px; border-radius: 3px; background: var(--acc); margin-right: 8px; }
	.cal-y { font-weight: 600; }
	.cal-row + .cal-y { margin-top: 18px; }
	.cal-row { display: flex; align-items: center; gap: 14px; margin-top: 8px; }
	.cal-row > a, .cal-row > span { width: 92px; flex-shrink: 0; font-size: 15px; color: var(--fg2); text-decoration: none; }
	.cal-row > a:hover { color: var(--hot); }
	.cal-days { flex: 1; display: grid; grid-template-columns: repeat(31, minmax(0, 1fr)); gap: 4px; }
	.hd { height: 26px; border-radius: 5px; background: var(--soft); }
	.hd.on { background: var(--acc); }
	a.hd.on:hover { background: var(--fg); }
	.cal .hd.on.dim { background: color-mix(in srgb, var(--acc) 22%, transparent); color: var(--mut); font-weight: 400; }
	.cal a.hd.on.dim:hover { background: var(--acc2); color: var(--ink); }
	.hd.fut { background: none; box-shadow: inset 0 0 0 1px var(--line); }
	.cal-row:not(.cal-yr) + .cal-yr { margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--line); }
	.cal-ms { grid-template-columns: repeat(12, minmax(0, 1fr)); }
	.cal-ms .hd { display: flex; align-items: center; justify-content: center; overflow: hidden; font-size: 12px; line-height: 1; white-space: nowrap; color: var(--dim); text-decoration: none; }
	.cal-ms .hd.on { color: var(--ink); font-weight: 600; }

	/* ── the end of the page */
	.end { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 20px 40px; margin-bottom: 26px; padding: 40px 44px; border-radius: 20px; background: var(--acc); color: var(--ink); }
	.end h2 { font-size: clamp(27px, 3.2vw, 40px); line-height: 1.25; font-weight: 700; }
	.end p { margin-top: 4px; font-size: 17px; }
	.end .btn--hire { background: var(--ink); color: #fff; }
	.end .btn--hire:hover { background: #2c2a30; }
	.end .btn--demo { background: #fff; color: var(--ink); }
	.end .btn--demo:hover { background: #ffe4db; }
	.end :focus-visible { outline-color: var(--ink); }
	.ask-b { display: flex; flex-wrap: wrap; gap: 8px; flex: none; }

	/* the call between the pieces */
	.ask { grid-column: 1 / -1; display: flex; align-items: center; justify-content: space-between; gap: 16px 28px; padding: 24px 28px; border-radius: 20px; background: var(--tile); box-shadow: inset 0 0 0 2px var(--acc); }
	.ask b { display: block; font-size: 23px; line-height: 1.3; letter-spacing: -.015em; }
	.ask span { display: block; margin-top: 2px; color: var(--mut); font-size: 16px; }

	/* the window behind both buttons */
	.reach { width: min(440px, calc(100vw - 32px)); max-height: calc(100dvh - 32px); padding: 0; border: 0; border-radius: 24px; background: var(--tile); color: var(--fg); overflow: auto; box-shadow: 0 30px 80px rgba(0, 0, 0, .4), 0 0 0 1px var(--line); }
	.reach::backdrop { background: rgba(0, 0, 0, .62); }
	.reach[open] { animation: rise .35s var(--out); }
	@keyframes rise { from { opacity: 0; transform: translateY(18px) scale(.98); } }
	.reach-in { position: relative; padding: 28px; }
	.reach img { display: block; width: 72px; height: 72px; padding: 5px 5px 0; object-fit: cover; object-position: 50% 0; border-radius: 18px; background: var(--acc); }
	.reach h2 { margin-top: 16px; font-size: 28px; line-height: 1.2; }
	.reach p { margin-top: 6px; color: var(--mut); font-size: 17px; }
	.reach .icon-btn { position: absolute; top: 18px; right: 18px; background: var(--soft); }
	.reach .icon-btn:hover { background: var(--line2); }
	.way { display: flex; align-items: center; gap: 16px; margin-top: 12px; padding: 14px 18px; border-radius: 16px; background: var(--soft); text-decoration: none; transition: background-color .2s; }
	.reach p + .way { margin-top: 20px; }
	.way:hover { background: var(--line2); }
	.way svg { flex: none; width: 28px; height: 28px; }
	.way b { display: block; font-size: 18px; line-height: 1.35; }
	.way span span { display: block; color: var(--mut); font-size: 15px; overflow-wrap: anywhere; }
	.way--wa { background: #25d366; color: #06240f; }
	.way--wa:hover { background: #3be07a; }
	.way--wa span span { color: #0b3a1b; }
	.reach-copy { display: block; min-height: 44px; margin: 6px auto -10px; padding: 0 12px; border: 0; background: none; color: var(--mut); font-size: 15px; text-decoration: underline; text-underline-offset: 4px; cursor: pointer; }
	.reach-copy:hover { color: var(--fg); }

	/* a phone keeps both buttons at the foot of the screen once the ones on top are out of sight */
	.foot-bar { display: none; }
	.foot { display: flex; flex-wrap: wrap; gap: 2px 24px; padding-block: 6px 90px; color: var(--mut); font-size: 15px; }
	.foot a, .foot span { padding-block: 8px; text-decoration: none; }
	.foot a:hover { color: var(--fg); }
	.foot span { margin-right: auto; }

	/* ── the page: who I am on the left, the log on the right */
	.two { display: grid; grid-template-columns: 268px minmax(0, 1fr); gap: 60px; align-items: start; }
	.side { position: sticky; top: 0; display: flex; flex-direction: column; min-height: 100vh; min-height: 100svh; padding-block: 34px 26px; }
	.me { width: 118px; height: 118px; object-fit: cover; object-position: 50% 0; border-radius: 26px; padding: 8px 8px 0; background: var(--acc); }
	h1 { margin-top: 16px; font-size: 27px; line-height: 1.25; font-weight: 700; }
	.lead { margin-top: 5px; color: var(--mut); font-size: 16px; line-height: 1.55; }
	.acts { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
	.acts .btn { padding: 0 15px; font-size: 15px; min-height: 44px; }
	.acts .btn--demo { flex: 1; }
	.acts .reel { flex: 1 0 100%; }
	/* every few seconds a ring goes out from the button, so the eye comes back to it */
	.acts .btn--hire { animation: ring 6s 3s infinite; }
	@keyframes ring { 0% { box-shadow: 0 0 0 0 rgba(255, 74, 28, .55); } 14%, 100% { box-shadow: 0 0 0 14px rgba(255, 74, 28, 0); } }
	.side .kinds { flex-direction: column; gap: 0; margin: 22px -12px 0; padding: 0; overflow: visible; -webkit-mask: none; mask: none; }
	.side .chip { display: flex; align-items: baseline; justify-content: space-between; min-height: 37px; padding: 6px 12px; border-radius: 10px; background: none; color: var(--fg2); font-size: 16px; text-align: left; }
	.side .chip:hover { background: var(--soft); }
	.side .chip[aria-pressed="true"] { background: var(--soft); color: var(--fg); }
	.side .chip[aria-pressed="true"] small { color: var(--hot); opacity: 1; font-weight: 600; }
	.pages { display: flex; flex-wrap: wrap; gap: 0 18px; margin-top: auto; padding-top: 18px; border-top: 1px solid var(--line); }
	.pages a { padding-block: 7px; color: var(--fg2); font-size: 16px; font-weight: 500; text-decoration: none; }
	.pages a:hover { color: var(--hot); }
	.pages button { display: grid; place-items: center; width: 40px; height: 40px; margin: 0 -11px 0 auto; padding: 0; border: 0; border-radius: 50%; background: none; color: var(--mut); cursor: pointer; }
	.pages button:hover { background: var(--soft); color: var(--fg); }
	.pages svg { width: 19px; height: 19px; }
	.log { padding-block: 34px 20px; }
	.log-head h2 { font-size: 27px; }
	.bar { display: none; }
	.grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 30px 20px; }
	.month:first-of-type .cell:first-child { grid-column: 1 / -1; }
	.month:first-of-type .cell:first-child .t-pic { border-radius: 20px; }
	.month:first-of-type .cell:first-child .t-name { font-size: 22px; }

	/* ── the pop-up player */
	.modal { position: fixed; inset: 0; z-index: 60; background: rgba(0, 0, 0, .94); color: var(--fg); display: flex; align-items: center; justify-content: center; padding: 16px; }
	.m-box { width: 100%; max-width: 1240px; display: flex; flex-direction: column; gap: 12px; }
	.m-top { display: flex; justify-content: space-between; align-items: center; gap: 10px 12px; flex-wrap: wrap; }
	.m-top b { display: block; font-size: 21px; line-height: 1.35; }
	.kicker { display: block; color: var(--mut); font-size: 14.5px; }
	.m-ctl { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
	.icon-btn { width: 44px; height: 44px; border-radius: 50%; border: 0; background: rgba(255, 255, 255, .12); cursor: pointer; display: grid; place-items: center; }
	.icon-btn:hover { background: rgba(255, 255, 255, .22); }
	.icon-btn svg { width: 18px; height: 18px; }
	.seg { display: inline-flex; border-radius: 980px; overflow: hidden; background: rgba(255, 255, 255, .12); }
	.seg button { min-height: 44px; padding: 0 15px; border: 0; background: none; cursor: pointer; font-size: 15px; }
	.seg button[aria-pressed="true"] { background: var(--fg); color: var(--ink); font-weight: 600; }
	.pill { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; padding: 0 18px; border: 0; border-radius: 980px; background: rgba(255, 255, 255, .12); font-size: 15.5px; font-weight: 600; text-decoration: none; cursor: pointer; }
	.pill:hover { background: rgba(255, 255, 255, .22); }
	.m-frame { width: 100%; border: 0; border-radius: 14px; background: #050506; display: block; }
	.m-frame.reel { margin-inline: auto; }
	.m-strip { display: flex; gap: 10px; margin: 0; padding: 2px 2px 8px; list-style: none; overflow-x: auto; overscroll-behavior-x: contain; scrollbar-color: #3a3a3c transparent; scrollbar-width: thin; }
	.m-strip li { flex: 0 0 148px; min-width: 0; }
	.m-strip button { display: block; width: 100%; padding: 0; border: 0; background: none; color: var(--fg2); text-align: left; cursor: pointer; }
	.m-strip img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; border-radius: 8px; border: 2px solid transparent; background: #111; }
	.m-strip button:hover img { border-color: var(--line2); }
	.m-strip button[aria-current] img { border-color: var(--acc); }
	.m-strip button[aria-current] { color: var(--fg); }
	.m-strip span { display: block; margin-top: 5px; font-size: 13px; line-height: 1.35; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
	.m-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px 20px; }
	.m-note { margin: 0; color: var(--dim); font-size: 14px; }
	.m-ask { display: flex; align-items: center; gap: 8px; }
	.m-ask > span { margin-right: 8px; font-size: 16px; font-weight: 600; }
	.m-ask .btn { min-height: 40px; padding: 0 16px; font-size: 15px; }

	@media (max-width: 900px) {
		.grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px 16px; }
		.cal-ms .hd span { display: none; }
	}
	@media (max-width: 600px) {
		.log { padding-top: 44px; }
		.log .grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
		.log .t { display: grid; grid-template-columns: 142px minmax(0, 1fr); column-gap: 14px; align-items: center; }
		.log .t-pic { grid-row: 1 / 3; border-radius: 10px; }
		.log .t-name { margin: 0; align-self: end; font-size: 16px; -webkit-line-clamp: 3; }
		.log .t-meta { align-self: start; font-size: 14px; }
		.log .t-tag { left: 6px; bottom: 6px; font-size: 11.5px; }
		.log .t-tag span { padding: 1px 7px; }
		.log .t-tag span + span { display: none; }
		.cal-row { gap: 10px; }
		.cal-row > a, .cal-row > span { width: 74px; font-size: 14px; }
		.cal-days { gap: 2px; }
		.hd { height: 20px; border-radius: 3px; }
		.end { flex-direction: column; align-items: flex-start; padding: 28px 24px; }
		.ask { flex-direction: column; align-items: stretch; gap: 16px; margin-block: 8px; padding: 22px 20px; }
		.ask-b .btn { flex: 1 0 auto; }
		.end .ask-b { align-self: stretch; }
		.m-ask { width: 100%; }
		.m-ask > span { display: none; }
		.m-ask .btn { flex: 1; min-height: 44px; }
		.foot span { flex: 1 0 100%; }
		.m-strip li { flex-basis: 118px; }
	}
	@media (prefers-reduced-motion: reduce) {
		html { scroll-behavior: auto; }
		*, *::before, *::after { transition-duration: .01ms !important; animation: none !important; }
		.t:hover .t-pic img { transform: none; }
	}
	@media (max-height: 820px) and (min-width: 901px) { .me { width: 84px; height: 84px; border-radius: 20px; } .side { padding-block: 22px 18px; } .side .chip { min-height: 33px; padding-block: 4px; } .side .kinds { margin-top: 14px; } }
	/* a low window (a small laptop): the name beside the picture, so everything on the left still fits */
	@media (max-height: 720px) and (min-width: 901px) {
		.side { display: grid; grid-template-columns: auto minmax(0, 1fr); grid-template-rows: auto auto auto auto 1fr; gap: 0 14px; align-items: center; padding-block: 18px 10px; }
		.side > * { grid-column: 1 / -1; }
		.side .me { grid-column: 1; width: 56px; height: 56px; padding: 4px 4px 0; border-radius: 15px; }
		.side .who { grid-column: 2; }
		.side h1 { margin: 0; font-size: 24px; }
		.lead { margin-top: 8px; font-size: 15px; line-height: 1.45; }
		.acts { margin-top: 12px; }
		.acts .btn { min-height: 40px; }
		.side .kinds { margin-top: 10px; }
		.side .chip { min-height: 28px; padding-block: 2px; font-size: 15px; }
		.pages { align-self: end; padding-top: 6px; }
	}
	@media (max-width: 900px) {
		.two { display: block; }
		.side { position: static; min-height: 0; display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 0 16px; align-items: center; padding-block: 18px 0; }
		.me { width: 84px; height: 84px; border-radius: 20px; padding: 5px 5px 0; }
		h1 { margin: 0; font-size: 24px; }
		.who { min-width: 0; }
		.lead { grid-column: 1 / -1; margin-top: 12px; }
		.acts, .pages { grid-column: 1 / -1; }
		.pages { order: -1; gap: 0 22px; margin: 0 0 16px; padding: 0 0 8px; border-top: 0; border-bottom: 1px solid var(--line); }
		.side .kinds { display: none; }
		.bar { display: block; }
		.acts .btn--demo, .acts .reel { flex: 0 0 auto; }
		.m-note { display: none; }
		.m-foot { justify-content: center; }
		.foot-bar { position: fixed; inset: auto 0 0; z-index: 30; display: flex; justify-content: center; gap: 8px; padding: 10px 16px calc(10px + env(safe-area-inset-bottom, 0px)); background: var(--bg); border-top: 1px solid var(--line); transform: translateY(110%); visibility: hidden; transition: transform .3s var(--out), visibility .3s; }
		.foot-bar.on { transform: none; visibility: visible; }
		.foot-bar .btn { flex: 1; max-width: 260px; min-height: 48px; padding: 0 12px; }
		.log { padding-top: 30px; }
	}
	@media (max-width: 600px) {
		.month:first-of-type .cell:first-child .t { display: block; }
		.acts .btn--hire, .acts .btn--demo { flex: 1; }
		.acts .reel { flex: 1 0 100%; }
		.month:first-of-type .cell:first-child .t-name { margin-top: 10px; font-size: 19px; }
	}
</style>
<noscript><style>#list [hidden] { display: block !important; } #more, .chip, [data-ask] { display: none !important; }</style></noscript>
<?php rs_work_log_manage_head(); ?>
</head>
<body>
<?php rs_work_log_manage_top(); ?>
<a class="sr" href="#log">Skip to the work</a>

<main class="wrap two">
<aside class="side">
	<img class="me" src="<?php echo esc_url( RS_URI . '/assets/img/raisul-sohan.webp?ver=' . RS_VERSION ); ?>" width="413" height="481" alt="Portrait of Raisul Sohan" fetchpriority="high">
	<div class="who"><h1>Raisul Sohan<span class="dot" aria-hidden="true"></span></h1></div>
	<p class="lead"><?php echo esc_html( $rs_wl_lead ); ?></p>
	<div class="acts" id="acts">
		<?php if ( $rs_wl_can_ask ) { $rs_wl_buttons(); } ?>
		<a class="btn reel" href="<?php echo esc_url( rs_showreel_url() ); ?>" data-play="showreel-2026"><?php echo $rs_wl_icon_play; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?>Showreel</a>
	</div>
	<?php $rs_wl_filters(); ?>
	<nav class="pages" aria-label="Main menu">
		<?php foreach ( $rs_wl_pages as $rs_wl_name => $rs_wl_url ) : ?>
			<a href="<?php echo esc_url( $rs_wl_url ); ?>"><?php echo esc_html( $rs_wl_name ); ?></a>
		<?php endforeach; ?>
		<button type="button" id="theme" aria-label="Switch between light and dark"><?php echo $rs_wl_icon( 'M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?></button>
	</nav>
</aside>

<div class="feed">
<section class="log" id="log">
	<div class="log-head">
		<h2>Work log</h2>
	</div>
	<?php rs_work_log_manage_bar( count( $rs_wl_items ), count( array_filter( wp_list_pluck( $rs_wl_items, 'hidden' ) ) ) ); ?>
	<section class="cal" aria-label="The days work went up">
		<div class="cal-head">
			<b><?php echo esc_html( $rs_wl_count( count( $rs_wl_items ) ) . ' since ' . $rs_wl_date( 'F Y', $rs_wl_first_ym ) ); ?></b>
			<span><i aria-hidden="true"></i>A day new work went up</span>
		</div>
		<?php $rs_wl_y = ''; ?>
		<?php foreach ( $rs_wl_strip as $rs_wl_ym ) : ?>
			<?php if ( substr( $rs_wl_ym, 0, 4 ) !== $rs_wl_y ) : ?>
				<?php $rs_wl_y = substr( $rs_wl_ym, 0, 4 ); ?>
				<div class="cal-y"><?php echo esc_html( $rs_wl_y ); ?></div>
			<?php endif; ?>
			<div class="cal-row">
				<?php if ( isset( $rs_wl_tree[ $rs_wl_ym ] ) ) : ?>
					<a href="#m-<?php echo esc_attr( $rs_wl_ym ); ?>"><?php echo esc_html( $rs_wl_date( 'F', $rs_wl_ym ) ); ?></a>
				<?php else : ?>
					<span><?php echo esc_html( $rs_wl_date( 'F', $rs_wl_ym ) ); ?></span>
				<?php endif; ?>
				<div class="cal-days">
					<?php
					$rs_wl_len = (int) $rs_wl_date( 't', $rs_wl_ym );
					for ( $rs_wl_d = 1; $rs_wl_d <= $rs_wl_len; $rs_wl_d++ ) {
						$rs_wl_ymd = $rs_wl_ym . '-' . str_pad( (string) $rs_wl_d, 2, '0', STR_PAD_LEFT );
						if ( isset( $rs_wl_days_on[ $rs_wl_ymd ] ) ) {
							printf( '<a class="hd on" href="#d-%1$s" data-d="%1$s" title="%2$s" aria-label="%2$s"></a>', esc_attr( $rs_wl_ymd ), esc_attr( $rs_wl_date( 'j F', $rs_wl_ymd ) ) );
						} else {
							printf( '<span class="hd" data-d="%s"></span>', esc_attr( $rs_wl_ymd ) );
						}
					}
					?>
				</div>
			</div>
		<?php endforeach; ?>
		<?php foreach ( $rs_wl_years as $rs_wl_y => $rs_wl_ms ) : ?>
			<div class="cal-row cal-yr">
				<span><?php echo esc_html( $rs_wl_y ); ?></span>
				<div class="cal-days cal-ms">
					<?php
					for ( $rs_wl_m = 1; $rs_wl_m <= 12; $rs_wl_m++ ) {
						$rs_wl_ym = sprintf( '%s-%02d', $rs_wl_y, $rs_wl_m );
						$rs_wl_mn = $rs_wl_date( 'M', $rs_wl_ym );
						if ( isset( $rs_wl_ms[ $rs_wl_m ] ) ) {
							printf( '<a class="hd on" href="#m-%1$s" title="%2$s" aria-label="%2$s"><span aria-hidden="true">%3$s</span></a>', esc_attr( $rs_wl_ym ), esc_attr( $rs_wl_date( 'F Y', $rs_wl_ym ) . ', ' . $rs_wl_count( $rs_wl_ms[ $rs_wl_m ] ) ), esc_html( $rs_wl_mn ) );
						} else {
							printf( '<span class="hd"><span>%s</span></span>', esc_html( $rs_wl_mn ) );
						}
					}
					?>
				</div>
			</div>
		<?php endforeach; ?>
	</section>

	<div class="bar"><?php $rs_wl_filters(); ?></div>

	<div id="list">
		<?php
		$rs_wl_i     = 0;
		$rs_wl_since = 0;
		$rs_wl_nth   = 0;
		?>
		<?php foreach ( $rs_wl_tree as $rs_wl_ym => $rs_wl_list ) : ?>
			<section class="month" id="m-<?php echo esc_attr( $rs_wl_ym ); ?>"<?php echo $rs_wl_i >= RS_WORK_HOME_FIRST ? ' hidden' : ''; ?>>
				<div class="month-l"><h3><?php echo esc_html( $rs_wl_date( 'F Y', $rs_wl_ym ) ); ?></h3><span class="mcount"><?php echo esc_html( $rs_wl_count( count( $rs_wl_list ) ) ); ?></span></div>
				<div class="grid">
					<?php foreach ( $rs_wl_list as $rs_wl_at => $rs_wl_it ) : ?>
						<div class="cell" data-id="<?php echo esc_attr( $rs_wl_it['id'] ); ?>" data-date="<?php echo esc_attr( $rs_wl_it['date'] ); ?>"<?php echo $rs_wl_i >= RS_WORK_HOME_FIRST ? ' hidden' : ''; ?>>
							<a class="t" href="<?php echo esc_url( $rs_wl_open( $rs_wl_it ) ); ?>" target="_blank" rel="noopener">
								<span class="t-pic"><img src="<?php echo esc_url( $rs_wl_abs( $rs_wl_it['img'] ) ); ?>" alt="" <?php echo $rs_wl_i ? 'loading="lazy"' : 'fetchpriority="high"'; ?> decoding="async"><?php
								$rs_wl_tg = $rs_wl_tags( $rs_wl_it );
								if ( $rs_wl_tg ) {
									echo '<span class="t-tag"><span>' . implode( '</span><span>', array_map( 'esc_html', $rs_wl_tg ) ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped here.
								}
								?></span>
								<span class="t-name"><?php echo esc_html( rs_work_log_name( $rs_wl_it, true ) ); ?></span>
								<span class="t-meta"><?php echo esc_html( $rs_wl_kinds[ $rs_wl_it['kind'] ]['en'] ); ?>, <time datetime="<?php echo esc_attr( $rs_wl_it['date'] ); ?>"><?php echo esc_html( $rs_wl_date( 'j M', $rs_wl_it['date'] ) ); ?></time></span>
							</a>
						</div>
						<?php
						++$rs_wl_i;
						++$rs_wl_since;
						/* After seven pieces and then every twelve, where a row is full and more pieces follow. The script does the same after a filter (placeAsks). */
						$rs_wl_full = ( $rs_wl_at + 1 ) % 2 === ( array_key_first( $rs_wl_tree ) === $rs_wl_ym ? 1 : 0 ) || count( $rs_wl_list ) === $rs_wl_at + 1;
						if ( $rs_wl_can_ask && $rs_wl_full && $rs_wl_since >= ( $rs_wl_nth ? 12 : 7 ) && min( RS_WORK_HOME_FIRST, count( $rs_wl_items ) ) - $rs_wl_i > 3 ) {
							$rs_wl_nudge( $rs_wl_lines['all'][ $rs_wl_nth % count( $rs_wl_lines['all'] ) ] );
							$rs_wl_since = 0;
							++$rs_wl_nth;
						}
						?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
	</div>
	<div class="more" id="more"<?php echo $rs_wl_i > RS_WORK_HOME_FIRST ? '' : ' hidden'; ?>><button type="button" class="btn" id="moreBtn"><?php echo esc_html( 'Show ' . max( 0, $rs_wl_i - RS_WORK_HOME_FIRST ) . ' more pieces' ); ?></button></div>
	<?php if ( $rs_wl_can_ask ) : ?>
		<template id="askT"><?php $rs_wl_nudge( '' ); ?></template>
	<?php endif; ?>
</section>

<?php if ( $rs_wl_can_ask ) : ?>
<section class="end" id="end">
	<div><h2>The next piece could be yours</h2><p>Hire me, or see a free demo first.</p></div>
	<div class="ask-b"><?php $rs_wl_buttons(); ?></div>
	<noscript><p><?php if ( $rs_wl_reach['wa'] ) : ?><a href="<?php echo esc_url( $rs_wl_reach['wa'] ); ?>">WhatsApp</a> <?php endif; ?><?php if ( $rs_wl_reach['mail'] ) : ?><a href="<?php echo esc_url( 'mailto:' . antispambot( $rs_wl_reach['mail'] ) ); ?>">Email</a><?php endif; ?></p></noscript>
</section>
<?php endif; ?>

<footer class="foot">
	<span>© <?php echo esc_html( current_time( 'Y' ) ); ?> Raisul Sohan</span>
	<a href="<?php echo esc_url( $rs_wl_pages['CV'] ); ?>">CV</a>
	<?php if ( rs_option( 'rs_linkedin' ) ) : ?><a href="<?php echo esc_url( rs_option( 'rs_linkedin' ) ); ?>">LinkedIn</a><?php endif; ?>
	<?php if ( rs_option( 'rs_facebook' ) ) : ?><a href="<?php echo esc_url( rs_option( 'rs_facebook' ) ); ?>">Facebook</a><?php endif; ?>
	<a href="<?php echo esc_url( rs_home_en_url( '/privacy/' ) ); ?>">Privacy</a>
</footer>
</div>
</main>

<div class="modal dark" id="modal" role="dialog" aria-modal="true" aria-labelledby="mTitle" hidden>
	<div class="m-box" id="mBox">
		<div class="m-top">
			<div><span class="kicker" id="mType"></span><b id="mTitle"></b></div>
			<div class="m-ctl">
				<button type="button" class="icon-btn" id="mPrev" aria-label="Previous"><?php echo $rs_wl_icon( 'm15 5-7 7 7 7' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?></button>
				<button type="button" class="icon-btn" id="mNext" aria-label="Next"><?php echo $rs_wl_icon( 'm9 5 7 7-7 7' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?></button>
				<div class="seg" role="group" aria-label="Frame" id="mSeg"><button type="button" data-ar="169" aria-pressed="true">16:9</button><button type="button" data-ar="45" aria-pressed="false">4:5</button></div>
				<a class="pill" id="mOpen" target="_blank" rel="noopener"></a>
				<button type="button" class="icon-btn" id="mClose" aria-label="Close"><?php echo $rs_wl_icon( 'M6 6l12 12M18 6 6 18' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?></button>
			</div>
		</div>
		<iframe class="m-frame" id="mFrame" title="Work player" allow="autoplay; fullscreen; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
		<ol class="m-strip" id="mStrip" aria-label="Clips in this piece" hidden></ol>
		<div class="m-foot" id="mFoot">
			<p class="m-note">[ ] for previous and next, Esc to close</p>
			<?php if ( $rs_wl_can_ask ) : ?><div class="m-ask"><span>Want one like this?</span><?php $rs_wl_buttons(); ?></div><?php endif; ?>
		</div>
	</div>
</div>

<?php if ( $rs_wl_can_ask ) : ?>
<div class="foot-bar" id="footBar"><?php $rs_wl_buttons(); ?></div>

<dialog class="reach" id="reach" aria-labelledby="reachH">
	<div class="reach-in">
		<img src="<?php echo esc_url( RS_URI . '/assets/img/raisul-sohan.webp?ver=' . RS_VERSION ); ?>" width="413" height="481" alt="" loading="lazy">
		<h2 id="reachH"></h2>
		<p id="reachP"></p>
		<?php if ( $rs_wl_reach['wa'] ) : ?>
			<a class="way way--wa" id="reachWa" href="<?php echo esc_url( $rs_wl_reach['wa'] ); ?>" target="_blank" rel="noopener"><?php echo $rs_wl_icon( 'M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?><span><b>WhatsApp</b><span>Straight to my phone</span></span></a>
		<?php endif; ?>
		<?php if ( $rs_wl_reach['mail'] ) : ?>
			<a class="way" id="reachMail" href="<?php echo esc_url( 'mailto:' . antispambot( $rs_wl_reach['mail'] ) ); ?>"><?php echo $rs_wl_icon( 'M4 5h16v14H4zM4 6.5l8 6.5 8-6.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?><span><b>Email</b><span id="reachAt"><?php echo antispambot( esc_html( $rs_wl_reach['mail'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside. ?></span></span></a>
			<button type="button" class="reach-copy" id="reachCopy">Copy the email address</button>
		<?php endif; ?>
		<button type="button" class="icon-btn" id="reachX" aria-label="Close"><?php echo $rs_wl_icon( 'M6 6l12 12M18 6 6 18' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- A fixed SVG. ?></button>
	</div>
</dialog>
<?php endif; ?>

<script>
(function () {
'use strict';
const VER = <?php echo wp_json_encode( RS_VERSION ); ?>;
const LIMIT = <?php echo (int) RS_WORK_HOME_FIRST; ?>;
const ASKS = <?php echo wp_json_encode( $rs_wl_asks, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>;
const LINES = <?php echo wp_json_encode( $rs_wl_lines, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>;
const WORKS = <?php
$rs_wl_js = array();
foreach ( $rs_wl_items as $rs_wl_it ) {
	$rs_wl_row = array(
		'id'      => $rs_wl_it['id'],
		'date'    => $rs_wl_it['date'],
		'day'     => $rs_wl_date( 'j F', $rs_wl_it['date'] ),
		'kind'    => $rs_wl_it['kind'],
		'client'  => ! empty( $rs_wl_it['client'] ),
		'title'   => rs_work_log_name( $rs_wl_it, true ),
		'type'    => $rs_wl_line( $rs_wl_it['type_en'] ),
		'img'     => $rs_wl_abs( $rs_wl_it['img'] ),
		'src'     => $rs_wl_abs( $rs_wl_it['src'] ),
		'src45'   => empty( $rs_wl_it['src45'] ) ? '' : $rs_wl_abs( $rs_wl_it['src45'] ),
		'map'     => ! empty( $rs_wl_it['map'] ),
		'watch'   => empty( $rs_wl_it['watch'] ) ? '' : $rs_wl_it['watch'],
		'tall'    => ! empty( $rs_wl_it['tall'] ),
		'local'   => ! preg_match( '#^https?://#', $rs_wl_it['src'] ),
		'preview' => ! isset( $rs_wl_it['preview'] ) || false !== $rs_wl_it['preview'],
		'clips'   => array(),
	);
	if ( $rs_wl_manage ) {
		$rs_wl_row = array_merge( $rs_wl_row, array_intersect_key( rs_wla_row( $rs_wl_it ), array_flip( array( 'hidden', 'source', 'bytes', 'title_bn', 'desc_bn', 'desc_en' ) ) ) );
		$rs_wl_row['name'] = $rs_wl_it['title'];
	}
	if ( ! empty( $rs_wl_it['clips'] ) ) {
		foreach ( $rs_wl_it['clips'] as $rs_wl_i => $rs_wl_c ) {
			$rs_wl_row['clips'][] = array(
				'title' => rs_work_log_name( $rs_wl_c, true ),
				'num'   => $rs_wl_i + 1,
				'src'   => $rs_wl_abs( $rs_wl_c['src'] ),
				'watch' => empty( $rs_wl_c['watch'] ) ? '' : $rs_wl_c['watch'],
				'tall'  => ! empty( $rs_wl_c['tall'] ),
				'img'   => $rs_wl_abs( $rs_wl_c['img'] ),
			);
		}
	}
	$rs_wl_js[] = $rs_wl_row;
}
echo wp_json_encode( $rs_wl_js, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG );
?>;

const $ = id => document.getElementById(id);
const byId = id => WORKS.find(w => w.id === id);
const count = n => n + (n === 1 ? ' piece' : ' pieces');
const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
const conn = navigator.connection;
const lightNet = () => !!(conn && (conn.saveData || /^(slow-)?2g$|^3g$/.test(conn.effectiveType || '')));
const store = { get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }, set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }, drop(k) { try { localStorage.removeItem(k); } catch (e) {} } };

/** The address of a piece (or a clip of one) in the 16:9 or 4:5 frame. */
function srcOf(p, vert) {
  const own45 = vert && p.src45;
  const f = own45 ? p.src45 : p.src;
  if (p.map) {
    const q = ['embed', 'ver=' + encodeURIComponent(VER)];
    if (vert && !own45) q.push('ar=45');
    return f + '?' + q.join('&');
  }
  return p.local ? f + '?ver=' + encodeURIComponent(VER) : f;
}
const canVert = p => !!(p.src45 || p.map);

// ── light or dark: the same choice as on the rest of the site
const rootEl = document.documentElement;
const paintBar = () => { document.querySelector('meta[name="theme-color"]').content = rootEl.dataset.theme === 'dark' ? '#000000' : '#f5f5f7'; };
$('theme').onclick = () => {
  const d = rootEl.dataset.theme === 'dark' ? 'light' : 'dark';
  rootEl.dataset.theme = d;
  store.set('rs-theme', d); store.drop('rs-tint');   // a page colour picked elsewhere brings its own light or dark
  paintBar();
};
paintBar();

// ── what is listed
const list = $('list');
let kind = 'all', expanded = false;
let gate = null;   // a further test, set by the controls of someone who manages the log
const ofKind = (w, k) => k === 'all' || (k === 'client' ? w.client : w.kind === k);
const listed = w => !gate || gate(w);
const shown = w => !!w && ofKind(w, kind) && listed(w);
const cells = () => [...list.querySelectorAll('.cell')];

function applyFilter() {
  document.querySelectorAll('.chip').forEach(c => {
    c.setAttribute('aria-pressed', c.dataset.k === kind ? 'true' : 'false');
    c.querySelector('small').textContent = WORKS.filter(w => ofKind(w, c.dataset.k) && listed(w)).length;
  });
  let n = 0;
  list.querySelectorAll('.month').forEach(m => {
    let all = 0, seen = 0;
    m.querySelectorAll('.cell').forEach(c => {
      const on = shown(byId(c.dataset.id));
      if (on) { n++; all++; }
      c.hidden = !on || (!expanded && n > LIMIT);
      if (!c.hidden) seen++;
    });
    m.hidden = !seen;
    m.querySelector('.mcount').textContent = count(all);
  });
  $('more').hidden = expanded || n <= LIMIT;
  $('moreBtn').textContent = 'Show ' + (n - LIMIT) + ' more pieces';
  placeAsks();
  // the calendar follows the kind: a day (or a month of an older year) without a piece of it steps back
  document.querySelectorAll('.cal a.hd').forEach(a => { const d = a.getAttribute('href').slice(3); a.classList.toggle('dim', !WORKS.some(w => w.date.startsWith(d) && shown(w))); });
}
/** The calls between the pieces, put where a row is full: after seven pieces (four of one kind), then every twelve. */
function placeAsks() {
  if (!$('askT')) return;
  list.querySelectorAll('.ask').forEach(a => a.remove());
  const total = cells().filter(c => !c.hidden).length;
  let seen = 0, since = 0, nth = 0;
  list.querySelectorAll('.month').forEach((m, i) => {
    const on = [...m.querySelectorAll('.cell')].filter(c => !c.hidden), wide = !i && on[0] === m.querySelector('.cell');
    on.forEach((c, k) => {
      seen++; since++;
      const full = (k + 1) % 2 === (wide ? 1 : 0) || k === on.length - 1;
      if (!full || since < (nth ? 12 : kind === 'all' ? 7 : 4) || total - seen < 4) return;
      const a = $('askT').content.firstElementChild.cloneNode(true);
      a.querySelector('b').textContent = kind !== 'all' && nth % 2 === 0 ? LINES.kinds[kind] : LINES.all[nth % LINES.all.length];
      c.after(a); nth++; since = 0;
    });
  });
}
$('moreBtn').onclick = () => {
  const first = cells().find(c => c.hidden && shown(byId(c.dataset.id)));
  expanded = true; applyFilter();
  if (first) first.querySelector('.t').focus({ preventScroll: true });
};
document.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => {
  kind = c.dataset.k; expanded = false; applyFilter();
  const top = list.getBoundingClientRect().top;
  if (top < 0) scrollTo({ top: top + scrollY - document.querySelector('.bar').offsetHeight - 8, behavior: 'instant' });   // a shorter list starts from its beginning
}));

/** The pieces of a day (2026-10-14) or a month (2026-10), lit for a moment in the list. */
let flashT = 0;
function goTo(date) {
  const of = w => w.date.startsWith(date);
  if (!WORKS.some(of)) return;
  if (!WORKS.some(w => of(w) && shown(w))) kind = 'all';
  expanded = true; applyFilter();
  const hits = cells().filter(c => c.dataset.date.startsWith(date) && !c.hidden);
  if (!hits.length) return;
  const b = hits[0].getBoundingClientRect();
  scrollTo({ top: scrollY + b.top - Math.max(90, (innerHeight - b.height) / 2), behavior: reduced() ? 'instant' : 'smooth' });
  clearTimeout(flashT);
  cells().forEach(c => c.classList.toggle('flash', hits.includes(c)));
  flashT = setTimeout(() => hits.forEach(c => c.classList.remove('flash')), 2600);
}
document.querySelector('.cal').addEventListener('click', e => {
  const a = e.target.closest('a[href]'); if (!a) return;
  e.preventDefault();
  goTo(a.getAttribute('href').slice(3));   // #d-2026-10-14, #m-2026-10
});
// days still to come are drawn as outlines, by the reader's own clock
(() => {
  const n = new Date(), t = n.getFullYear() + '-' + ('0' + (n.getMonth() + 1)).slice(-2) + '-' + ('0' + n.getDate()).slice(-2);
  document.querySelectorAll('.cal span.hd').forEach(s => { if (s.dataset.d > t) s.classList.add('fut'); });
})();

// ── the pop-up player
const modal = $('modal'), mFrame = $('mFrame');
const hooks = {};   // filled in below for someone who manages the log
const P = { list: [], i: 0, vert: store.get('worklog.vert') === '1', last: null, hash: '' };
function fitModal() {
  if (modal.hidden) return;
  // twice: a narrower box may break its top row in two, which takes height from the frame
  fitOnce();
  fitOnce();
}
function fitOnce() {
  const strip = $('mStrip'), top = $('mBox').querySelector('.m-top').offsetHeight + 12;
  const room = innerHeight - 32 - top - $('mFoot').offsetHeight - 12 - (strip.hidden ? 0 : strip.offsetHeight + 12);
  const p = P.list[P.i], v45 = P.vert && canVert(p), vert = p.tall || v45;
  let w = Math.min(1240, innerWidth - 32), h;
  /* An upright piece's frame is wider than its picture: a page's own player bar
     then keeps one row (it wraps under about 760 px) and the film stays tall. */
  if (vert) { h = Math.max(380, room); w = Math.min(w, Math.max(Math.min(p.tall && !v45 ? 800 : 640, w), h * 4 / 5)); }
  else { h = w * 9 / 16; if (h > room) { h = Math.max(260, room); w = Math.min(w, h * 16 / 9); } }
  if (!strip.hidden) w = Math.max(w, Math.min(720, innerWidth - 32));
  $('mBox').style.maxWidth = Math.round(w) + 'px'; mFrame.style.height = Math.round(h) + 'px';
  /* Facebook's plugin fills the frame's width and crops what is taller, so a reel gets a frame of its own shape. */
  const reel = /^https:\/\/www\.facebook\.com\/plugins\//.test(p.src);
  mFrame.classList.toggle('reel', reel);
  mFrame.style.width = reel ? Math.round(Math.min(w, h * 9 / 16)) + 'px' : '';
}
/* The clips of the piece in the player, the one that plays marked. A piece whose
   main video is one of its clips has no card of its own for it. */
function drawStrip(p) {
  const w = byId(p.id), ol = $('mStrip');
  ol.hidden = !w || !w.clips.length;
  ol.textContent = '';
  if (ol.hidden) return;
  const inClips = w.clips.findIndex(c => c.src === w.src);
  const now = p.clip >= 0 ? p.clip : inClips;
  const rows = w.clips.map((c, i) => ({ i, img: c.img, name: c.num + ' · ' + c.title }));
  if (inClips < 0) rows.unshift({ i: -1, img: w.img, name: 'Main video' });
  rows.forEach(r => {
    const li = document.createElement('li'), b = document.createElement('button'), im = document.createElement('img'), t = document.createElement('span');
    b.type = 'button'; im.src = r.img; im.alt = ''; im.width = 320; im.height = 180; im.loading = 'lazy'; t.textContent = r.name; b.title = r.name;
    if (r.i === now) b.setAttribute('aria-current', 'true');
    b.append(im, t); li.append(b); ol.append(li);
    b.addEventListener('click', () => { if (r.i < 0) playWork(w.id); else playClip(w.id, r.i); });
  });
  const cur = ol.querySelector('[aria-current]');
  if (cur) ol.scrollLeft = cur.parentNode.offsetLeft - ol.offsetLeft - (ol.clientWidth - cur.offsetWidth) / 2;
}
function loadModal() {
  const p = P.list[P.i], v = P.vert && canVert(p);
  $('mType').textContent = p.type; $('mTitle').textContent = p.title;
  $('mSeg').hidden = !canVert(p);
  document.querySelectorAll('[data-ar]').forEach(b => b.setAttribute('aria-pressed', (b.dataset.ar === '45') === v ? 'true' : 'false'));
  $('mOpen').href = p.watch || srcOf(p, v);
  $('mOpen').textContent = !p.watch ? 'Open ↗' : /^https:\/\/www\.facebook\.com\//.test(p.watch) ? 'Watch on Facebook ↗' : 'Watch on YouTube ↗';
  const multi = P.list.length > 1; $('mPrev').hidden = !multi; $('mNext').hidden = !multi;
  mFrame.src = srcOf(p, v);
  if (p.hash && location.hash !== p.hash) history.replaceState(null, '', p.hash);
  drawStrip(p);
  if (hooks.onLoad) hooks.onLoad(byId(p.id));
  fitModal();
}
function openPlayer(items, i) {
  const first = modal.hidden;
  stopPreview();
  P.list = items; P.i = i;
  if (first) { P.last = document.activeElement; modal.hidden = false; document.body.classList.add('locked'); }
  loadModal();
  if (first) $('mClose').focus();
}
function closePlayer() {
  if (modal.hidden) return;
  modal.hidden = true; document.body.classList.remove('locked'); mFrame.src = 'about:blank';
  history.replaceState(null, '', location.pathname + location.search);
  if (P.last) P.last.focus({ preventScroll: true });
}
const entry = w => ({ id: w.id, title: w.title, type: w.type, src: w.src, src45: w.src45, map: w.map, local: w.local, watch: w.watch, tall: w.tall, clip: -1, hash: '#' + w.id });
const clipEntry = (w, c, i) => ({ id: w.id, title: c.num + ' · ' + c.title, type: w.title, src: c.src, src45: '', map: w.map, local: !c.watch, watch: c.watch, tall: c.tall, clip: i, hash: '#' + w.id + '/' + (i + 1) });
function playWork(id) {
  const items = WORKS.filter(shown);
  let i = items.findIndex(w => w.id === id);
  if (i < 0) { items.unshift(byId(id)); i = 0; }
  openPlayer(items.map(entry), i);
}
function playClip(id, i) { const w = byId(id); openPlayer(w.clips.map((c, k) => clipEntry(w, c, k)), i); }
const step = k => { P.i = (P.i + k + P.list.length) % P.list.length; loadModal(); };
$('mPrev').onclick = () => step(-1);
$('mNext').onclick = () => step(1);
$('mClose').onclick = closePlayer;
modal.addEventListener('click', e => { if (e.target === modal) closePlayer(); });
document.querySelectorAll('[data-ar]').forEach(b => b.addEventListener('click', () => {
  const v = b.dataset.ar === '45'; if (v === P.vert) return;
  P.vert = v; store.set('worklog.vert', v ? '1' : '0'); loadModal();
}));
modal.addEventListener('keydown', e => {
  if (e.key !== 'Tab') return;
  const f = [...modal.querySelectorAll('button, a[href], iframe')].filter(el => !el.hidden && el.offsetParent !== null);
  if (!f.length) return;
  const a = f[0], z = f[f.length - 1];
  if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); }
  else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); }
});
addEventListener('keydown', e => {
  if (modal.hidden || document.querySelector('dialog[open]')) return;   // a window over the player takes the keys first
  if (e.key === 'Escape') { e.preventDefault(); closePlayer(); }
  else if (e.key === '[' && P.list.length > 1) step(-1);
  else if (e.key === ']' && P.list.length > 1) step(1);
});
addEventListener('resize', fitModal);
document.querySelectorAll('[data-play]').forEach(a => a.addEventListener('click', e => {
  if (e.metaKey || e.ctrlKey || e.shiftKey || !byId(a.dataset.play)) return;
  e.preventDefault(); playWork(a.dataset.play);
}));

// ── "Hire me" and "Get a free demo": one window, WhatsApp or email, the message begun
const reach = $('reach');
if (reach) {
  const wa = $('reachWa'), mail = $('reachMail');
  const to = { wa: wa && wa.href, mail: mail && mail.href };
  const ask = k => {
    const a = ASKS[k], w = !modal.hidden && byId(P.list[P.i].id);
    const text = w ? a.piece.replace('%s', () => w.title) : a.text;
    $('reachH').textContent = a.title; $('reachP').textContent = a.lead;
    if (wa) wa.href = to.wa + '?text=' + encodeURIComponent(text);
    if (mail) mail.href = to.mail + '?subject=' + encodeURIComponent(a.subject) + '&body=' + encodeURIComponent(text + '\n\n');
    if ($('reachCopy')) $('reachCopy').textContent = 'Copy the email address';
    stopPreview();
    reach.showModal();
    (wa || mail).focus();
  };
  document.addEventListener('click', e => { const b = e.target.closest('[data-ask]'); if (b) ask(b.dataset.ask); });
  reach.addEventListener('click', e => { if (e.target === reach) reach.close(); });
  $('reachX').onclick = () => reach.close();
  if ($('reachCopy')) $('reachCopy').onclick = () => navigator.clipboard.writeText($('reachAt').textContent.trim()).then(() => { $('reachCopy').textContent = 'Copied'; }, () => getSelection().selectAllChildren($('reachAt')));
  // the bar at a phone's foot, while neither the buttons on top nor the ones at the end are in sight
  const near = new Set();
  const io = new IntersectionObserver(es => { es.forEach(x => near[x.isIntersecting ? 'add' : 'delete'](x.target)); $('footBar').classList.toggle('on', !near.size); });
  [$('acts'), $('end')].forEach(el => io.observe(el));
}

// ── the cards: a click plays, a resting pointer runs the piece without sound
let pvEl = null, pvTimer = 0;
/* A video piece is a small page around a file of its own name: the file alone is lighter than the page. */
const fileOf = w => /\/rs-work\/.+\/(?!index)[^/]+\.html$/.test(w.src) ? w.src.replace(/\.html$/, '.mp4') : '';
function startPreview(cell) {
  stopPreview();
  const w = byId(cell.dataset.id);
  if (!w || !w.preview || reduced() || lightNet() || !modal.hidden) return;
  const pic = cell.querySelector('.t-pic');
  pvEl = cell;
  if (!fileOf(w)) { framePreview(w, pic); return; }
  const v = document.createElement('video');
  v.muted = true; v.loop = true; v.playsInline = true; v.setAttribute('aria-hidden', 'true');
  v.addEventListener('playing', () => v.classList.add('on'));
  v.addEventListener('error', () => { v.remove(); if (pvEl === cell) framePreview(w, pic); });   // not a video after all: its page
  v.src = fileOf(w) + '#t=1.2';
  pic.append(v); v.play().catch(() => {});
}
function framePreview(w, pic) {
  const fr = document.createElement('iframe');
  fr.tabIndex = -1; fr.title = ''; fr.setAttribute('aria-hidden', 'true'); fr.setAttribute('allow', "autoplay 'none'");
  fr.style.transform = 'scale(' + (pic.clientWidth / 1280) + ')';
  fr.addEventListener('load', () => {
    // same origin: silence anything that would play sound anyway
    try { fr.contentDocument.querySelectorAll('audio, video').forEach(m => { m.muted = true; }); } catch (err) {}
    fr.classList.add('on');
  });
  fr.src = srcOf(w, false);
  pic.append(fr);
}
function stopPreview() {
  clearTimeout(pvTimer);
  if (!pvEl) return;
  pvEl.querySelectorAll('.t-pic video').forEach(v => { v.pause(); v.removeAttribute('src'); v.load(); v.remove(); });
  pvEl.querySelectorAll('.t-pic iframe').forEach(fr => { fr.src = 'about:blank'; fr.remove(); });
  pvEl = null;
}
cells().forEach(c => {
  const a = c.querySelector('.t');
  a.addEventListener('click', e => { if (e.metaKey || e.ctrlKey || e.shiftKey) return; e.preventDefault(); playWork(c.dataset.id); });
  a.addEventListener('pointerenter', e => { if (e.pointerType !== 'mouse') return; clearTimeout(pvTimer); pvTimer = setTimeout(() => startPreview(c), 320); });
  a.addEventListener('pointerleave', stopPreview);
});
// a standing poster is shown whole
const tall = im => {
  if (im.naturalHeight <= im.naturalWidth) return;
  im.parentNode.style.setProperty('--p', 'url("' + im.currentSrc.replace(/"/g, '%22') + '")');
  im.parentNode.classList.add('tall');
};
list.querySelectorAll('.t-pic > img').forEach(im => { if (im.complete && im.naturalWidth) tall(im); else im.addEventListener('load', () => tall(im), { once: true }); });

// the row of kinds fades at the right while there are more of them to scroll to
const kindsEl = document.querySelector('.bar .kinds');
const more = () => kindsEl.classList.toggle('is-more', kindsEl.scrollLeft + kindsEl.clientWidth < kindsEl.scrollWidth - 4);
kindsEl.addEventListener('scroll', more, { passive: true });
addEventListener('resize', more);
more();

<?php if ( $rs_wl_manage ) : ?>
// ── for the controls of someone who manages the log (src/js/work-log-manage.js)
window.rsWorkLog = Object.assign(hooks, {
  works: WORKS, byId, fit: fitModal,
  digits: <?php echo rs_is_en() ? 'String' : "s => String(s).replace(/\\d/g, d => '০১২৩৪৫৬৭৮৯'[d])"; // The controls speak the edition's language, whatever the page's. ?>,
  setGate(fn) { gate = fn; },
  refresh: applyFilter,
  playing: () => modal.hidden ? null : byId(P.list[P.i].id),
  /* Take a deleted piece out of the player. */
  remove(w) {
    const i = WORKS.indexOf(w); if (i >= 0) WORKS.splice(i, 1);
    if (!modal.hidden) {
      const cur = P.list[P.i];
      P.list = P.list.filter(p => p.id !== w.id);
      if (!P.list.length) closePlayer();
      else if (cur.id === w.id) { P.i = Math.min(P.i, P.list.length - 1); loadModal(); }
      else P.i = P.list.indexOf(cur);
    }
  },
});
<?php endif; ?>
// ── an address with a piece (#id), a clip (#id/3), a day (#d-2026-10-14) or a month (#m-2026-10) opens there
function openHash() {
  const day = location.hash.match(/^#[dm]-(\d{4}-\d{2}(?:-\d{2})?)$/);
  if (day) { goTo(day[1]); return; }
  const m = location.hash.match(/^#([a-z0-9-]+)(?:\/(\d+))?$/), w = m && byId(m[1]);
  if (w) { if (m[2] && w.clips[+m[2] - 1]) playClip(w.id, +m[2] - 1); else playWork(w.id); }
}
addEventListener('hashchange', openHash);
openHash();
})();
</script>
<?php rs_work_log_manage_tail(); ?>
<?php if ( function_exists( 'rs_stats_beacon' ) ) { rs_stats_beacon(); } ?>
</body>
</html>
