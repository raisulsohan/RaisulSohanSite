<?php
/**
 * The CV.
 *
 * The /cv/ page in both editions renders one shared English résumé. This file
 * ships the defaults; the native editor saves shared content in a network
 * option, so an edit on either edition appears on both. The bundled PDF in
 * assets/cv/ is the default and can be replaced from the Media Library.
 *
 * page-cv.php renders rs_cv_data(); each edition keeps its own URL and seeded
 * page, while both read the same CV data.
 *
 * @package raisul-sohan
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether this request is the CV page.
 *
 * Only meaningful once the main query is set up, so it is asked from the
 * header, the template and wp_head — never from init.
 *
 * @return bool
 */
function rs_is_cv_page() {
	return is_page_template( 'page-cv.php' );
}

/**
 * The CV's address on this edition.
 *
 * @return string
 */
function rs_cv_url() {
	return home_url( '/cv/' );
}

/**
 * The saved CV, shared by the network. Before the first shared save, prefer
 * legacy content from the English CV page, then fall back to any other CV
 * page so an existing edit is not lost during the upgrade.
 *
 * @param int $post_id Current CV page ID.
 * @return array|false
 */
function rs_cv_saved_data( $post_id = 0 ) {
	if ( ! is_multisite() ) {
		return $post_id ? get_post_meta( $post_id, '_rs_cv_data', true ) : false;
	}

	$shared = get_site_option( 'rs_cv_shared_data_v1', false );
	if ( is_array( $shared ) ) {
		return $shared;
	}

	static $legacy = null;
	if ( null !== $legacy ) {
		return $legacy;
	}

	$legacy  = false;
	$fallback = false;
	$site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $site_ids as $site_id ) {
		$site_id = (int) $site_id;
		$switched = $site_id !== get_current_blog_id();
		if ( $switched ) {
			switch_to_blog( $site_id );
		}

		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
		$is_en = function_exists( 'rs_is_en' ) && rs_is_en();

		if ( is_array( $saved ) ) {
			if ( ! empty( $saved['pdf_attachment_id'] ) && empty( $saved['pdf_attachment_blog_id'] ) ) {
				$saved['pdf_attachment_blog_id'] = get_current_blog_id();
			}
			if ( $is_en ) {
				$legacy = $saved;
				if ( $switched ) {
					restore_current_blog();
				}
				break;
			}
			if ( ! is_array( $fallback ) ) {
				$fallback = $saved;
			}
		}

		if ( $switched ) {
			restore_current_blog();
		}
	}

	if ( ! is_array( $legacy ) ) {
		$legacy = $fallback;
	}

	return $legacy;
}

/**
 * Get a PDF attachment's URL, title and modification time from its source site.
 *
 * @param int $attachment_id Attachment ID.
 * @param int $blog_id       Site where it was uploaded.
 * @return array|false
 */
function rs_cv_pdf_attachment( $attachment_id, $blog_id = 0 ) {
	$attachment_id = absint( $attachment_id );
	$blog_id       = absint( $blog_id );
	$switched      = is_multisite() && $blog_id && $blog_id !== get_current_blog_id();

	if ( ! $attachment_id ) {
		return false;
	}
	if ( $switched ) {
		if ( ! get_site( $blog_id ) ) {
			return false;
		}
		switch_to_blog( $blog_id );
	}

	$data = false;
	if ( 'attachment' === get_post_type( $attachment_id ) && 'application/pdf' === get_post_mime_type( $attachment_id ) ) {
		$url = wp_get_attachment_url( $attachment_id );
		if ( $url ) {
			$data = array(
				'url'       => $url,
				'title'     => get_the_title( $attachment_id ),
				'modified'  => get_post_modified_time( 'U', true, $attachment_id ),
			);
		}
	}

	if ( $switched ) {
		restore_current_blog();
	}

	return $data;
}

/**
 * The PDF of the same CV, with the theme version as cache buster, or an
 * empty string when the file is not there (a half-deployed theme).
 *
 * @return string
 */
function rs_cv_pdf() {
	$cv = rs_cv_data();
	$pdf = rs_cv_pdf_attachment( $cv['pdf_attachment_id'], $cv['pdf_attachment_blog_id'] );

	if ( $pdf ) {
		return add_query_arg( 'ver', RS_VERSION . '-' . ( $pdf['modified'] ? $pdf['modified'] : '1' ), $pdf['url'] );
	}

	$file = 'assets/cv/Raisul_Sohan_CV.pdf';

	if ( ! file_exists( RS_DIR . '/' . $file ) ) {
		return '';
	}

	return add_query_arg( 'ver', RS_VERSION, RS_URI . '/' . $file );
}

/**
 * Resolve a site-relative URL against whichever edition is showing the CV.
 *
 * @param string $url URL or site-relative path.
 * @return string
 */
function rs_cv_resolve_url( $url ) {
	$url = is_scalar( $url ) ? (string) $url : '';
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		$home      = wp_parse_url( home_url( '/' ) );
		$base_path = $home && isset( $home['path'] ) ? untrailingslashit( $home['path'] ) : '';
		if ( $base_path && 0 === strpos( $url, $base_path . '/' ) && $home && ! empty( $home['host'] ) ) {
			$origin = ( isset( $home['scheme'] ) ? $home['scheme'] : 'https' ) . '://' . $home['host']
				. ( isset( $home['port'] ) ? ':' . $home['port'] : '' );
			return $origin . $url;
		}
		return home_url( $url );
	}

	return $url;
}

/**
 * Store links to this site as relative paths so they work in either edition.
 *
 * @param string $url URL or site-relative path.
 * @return string
 */
function rs_cv_share_url( $url ) {
	$url    = is_scalar( $url ) ? (string) $url : '';
	$home   = wp_parse_url( home_url( '/' ) );
	$target = wp_parse_url( $url );
	if ( ! $home || ! $target || empty( $home['host'] ) || empty( $target['host'] ) || strtolower( $home['host'] ) !== strtolower( $target['host'] ) ) {
		return $url;
	}

	$path = isset( $target['path'] ) ? $target['path'] : '/';
	$base_paths = array();
	if ( isset( $home['path'] ) && '/' !== $home['path'] ) {
		$base_paths[] = untrailingslashit( $home['path'] );
	}
	if ( is_multisite() ) {
		foreach ( get_sites( array( 'number' => 0 ) ) as $site ) {
			if ( isset( $site->domain, $site->path ) && strtolower( $site->domain ) === strtolower( $target['host'] ) && '/' !== $site->path ) {
				$base_paths[] = untrailingslashit( $site->path );
			}
		}
	}
	$base_paths = array_unique( array_filter( $base_paths ) );
	usort( $base_paths, 'rs_cv_longest_path_first' );
	foreach ( $base_paths as $base_path ) {
		if ( $path === $base_path ) {
			$path = '/';
			break;
		}
		if ( 0 === strpos( $path, $base_path . '/' ) ) {
			$path = substr( $path, strlen( $base_path ) );
			break;
		}
	}

	return $path
		. ( isset( $target['query'] ) ? '?' . $target['query'] : '' )
		. ( isset( $target['fragment'] ) ? '#' . $target['fragment'] : '' );
}

/**
 * Sort site base paths longest-first when normalizing shared URLs.
 *
 * @param string $left  First path.
 * @param string $right Second path.
 * @return int
 */
function rs_cv_longest_path_first( $left, $right ) {
	return strlen( $right ) - strlen( $left );
}

/**
 * Bold and links inside a line of the CV.
 *
 * The text is escaped first; only then are **bold** and [label](url) turned
 * into markup, so nothing written in the array can carry HTML of its own.
 *
 * @param string $text A line that may use **bold** and [label](https://…).
 * @return string Escaped HTML.
 */
function rs_cv_rich( $text ) {
	$out = esc_html( $text );
	$out = (string) preg_replace( '~\*\*(.+?)\*\*~', '<strong>$1</strong>', $out );

	return (string) preg_replace_callback(
		'~\[([^\]]+)\]\(([^)\s]+)\)~',
		function ( $m ) {
			return '<a href="' . esc_url( html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' ) ) . '" target="_blank" rel="noopener noreferrer">' . $m[1] . '</a>';
		},
		$out
	);
}

/**
 * The contact details as one list of labelled entries, for the Contact row
 * at the top of the sheet: where, phone and mail, then each contact link.
 *
 * A link's label above its value is taken from where it points (LinkedIn,
 * GitHub, YouTube, the showreel, else the website), and the value drops
 * the host that label already names: "linkedin.com/in/raisulsohan" under
 * "LinkedIn" reads as "in/raisulsohan".
 *
 * @param array $cv rs_cv_data().
 * @return array[] Each { key, value, url, icon, external }.
 */
function rs_cv_contact_items( $cv ) {
	$labels = $cv['labels'];
	$items  = array();

	if ( $cv['location'] ) {
		$items[] = array( 'key' => $labels['location'], 'value' => $cv['location'], 'url' => '', 'icon' => 'pin', 'external' => false );
	}
	/* The number opens a WhatsApp chat when there is a WhatsApp link, and
	   dials it only when there is not. */
	if ( $cv['phone'] && $cv['whatsapp'] ) {
		$items[] = array( 'key' => $labels['whatsapp'], 'value' => $cv['phone'], 'url' => $cv['whatsapp'], 'icon' => 'whatsapp', 'external' => true );
	} elseif ( $cv['phone'] ) {
		$items[] = array( 'key' => $labels['phone'], 'value' => $cv['phone'], 'url' => 'tel:' . preg_replace( '/[^0-9+]/', '', $cv['phone'] ), 'icon' => 'phone', 'external' => false );
	}
	if ( $cv['email'] ) {
		$items[] = array( 'key' => $labels['email'], 'value' => $cv['email'], 'url' => 'mailto:' . $cv['email'], 'icon' => 'mail', 'external' => false );
	}

	$kinds = array(
		'linkedin.com'  => array( $labels['linkedin'], 'linkedin' ),
		'github.com'    => array( 'GitHub', 'github' ),
		'youtube.com'   => array( 'YouTube', 'youtube' ),
		'instagram.com' => array( 'Instagram', 'instagram' ),
	);
	foreach ( is_array( $cv['links'] ) ? $cv['links'] : array() as $link ) {
		if ( empty( $link['label'] ) || empty( $link['url'] ) ) {
			continue;
		}
		$url   = rs_cv_resolve_url( $link['url'] );
		$host  = preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) ) );
		$value = $link['label'];
		$key   = $labels['website'];
		$icon  = 'globe';
		if ( isset( $kinds[ $host ] ) ) {
			list( $key, $icon ) = $kinds[ $host ];
			$short = preg_replace( '~^(?:https?://)?(?:www\.)?' . preg_quote( $host, '~' ) . '/+~i', '', $value );
			$value = '' !== trim( (string) $short, '/' ) ? untrailingslashit( $short ) : $value;
		} elseif ( false !== stripos( $url, 'showreel' ) ) {
			$key  = $labels['showreel'];
			$icon = 'play';
		}
		$items[] = array( 'key' => $key, 'value' => $value, 'url' => $url, 'icon' => $icon, 'external' => true );
	}

	return $items;
}

/**
 * Split a highlight's lead into its figure and the words after it, so the
 * figure can be set large: "200K+ organic views" gives "200K+" and "organic
 * views". A lead that does not start with a figure comes back whole.
 *
 * @param string $lead The highlight's bold lead.
 * @return array { figure, words }
 */
function rs_cv_highlight_parts( $lead ) {
	$lead = (string) $lead;
	if ( preg_match( '/^(\d[\d.,]*(?:%|[KkMm]\+?|\+)?)\s+(.+)$/u', $lead, $m ) ) {
		return array( 'figure' => $m[1], 'words' => $m[2] );
	}

	return array( 'figure' => '', 'words' => $lead );
}

/**
 * Everything the CV says, in the order the page says it.
 *
 * Lines may use **bold** and [label](url); see rs_cv_rich().
 *
 * @return array
 */
function rs_cv_data( $post_id = 0 ) {
	$defaults = array_merge(
		array(
			'name'     => 'Raisul Islam Sohan',
			'location' => 'Dhaka, Bangladesh',
			'email'    => 'lettertosohan@gmail.com',
			'phone'    => '+880 1775 860544',
			'whatsapp' => 'https://wa.me/8801775860544',
		),
		rs_cv_2026_content(),
		array(
			'linkedin_url'           => 'https://www.linkedin.com/in/raisulsohan/',
			'pdf_attachment_id'      => 0,
			'pdf_attachment_blog_id' => 0,
			'labels'                 => rs_cv_default_labels(),
		)
	);

	$post_id = $post_id ? absint( $post_id ) : absint( get_queried_object_id() );
	$saved   = rs_cv_saved_data( $post_id );

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$data = $defaults;
	foreach ( $defaults as $key => $default ) {
		if ( 'labels' === $key && isset( $saved[ $key ] ) && is_array( $saved[ $key ] ) ) {
			$data[ $key ] = array_merge( $default, $saved[ $key ] );
		} elseif ( array_key_exists( $key, $saved ) ) {
			$data[ $key ] = $saved[ $key ];
		}
	}
	if ( ! isset( $data['pdf_attachment_blog_id'] ) || ! $data['pdf_attachment_blog_id'] ) {
		$data['pdf_attachment_blog_id'] = get_current_blog_id();
	}
	if ( is_array( $data['tools'] ) ) {
		foreach ( $data['tools'] as &$tool ) {
			if ( ! is_array( $tool ) ) {
				continue;
			}
			if ( ! isset( $tool['links'] ) || ! is_array( $tool['links'] ) ) {
				$tool['links'] = ! empty( $tool['url'] ) ? array( array( 'label' => isset( $tool['name'] ) ? $tool['name'] : '', 'url' => $tool['url'] ) ) : array();
			}
			unset( $tool['url'] );
		}
		unset( $tool );
	}

	return $data;
}

/**
 * The CV's text as Raisul_Sohan_CV_2026.pdf says it (December 2026), for
 * the defaults and for rs_cv_2026_v1(), which puts it into a saved CV.
 *
 * Two differences from the PDF, on purpose: Dr Hossain's email and phone
 * are not on the public page (the Referees row shows his name, title and
 * how we work together), and the tools keep their links to their project pages.
 * Nomolos and FumbledFiles are the channels of my own; Bichitro Biggan is
 * Dr Tanvir Hossain's platform, which I make videos and the website for.
 *
 * @return array
 */
function rs_cv_2026_content() {
	return array(
		'roles'      => array( 'Motion Designer', '2D & 3D Animator' ),
		'updated'    => 'December 2026',
		'seeking'    => 'Seeking a full-time motion design role in Australia and ready to relocate.',

		'links'      => array(
			array( 'label' => 'raisulsohan.com/en/work', 'url' => 'https://raisulsohan.com/en/work/' ),
			array( 'label' => 'linkedin.com/in/raisulsohan', 'url' => 'https://www.linkedin.com/in/raisulsohan/' ),
			array( 'label' => 'github.com/raisulsohan', 'url' => 'https://github.com/raisulsohan' ),
		),

		/* The first two sentences of the profile, for the hero and the search result. */
		'summary'    => 'Motion designer and animator with more than ten years of experience. I make explainer and documentary videos, map animations, 3D scenes, character animation, social media reels, logo reveals and brand films.',

		'profile'    => 'Motion designer and animator with more than ten years of experience. I make explainer and documentary videos, map animations, 3D scenes, character animation, social media reels, logo reveals and brand films. My clients include YouTube channels, production studios, brands, and international development organisations such as UNICEF, USAID, GIZ, UNDP, the World Bank and WHO. I can take a video from script and storyboard to final animation and sound, and I deliver on time. I work mainly in After Effects, Cinema 4D, Premiere Pro, Illustrator and Photoshop, and I also build free tools for After Effects, Premiere Pro and Figma that make motion work faster.',

		'stats'      => array(
			array( 'label' => 'Years in motion design', 'value' => '10+' ),
			array( 'label' => 'Published pieces since 2020', 'value' => '155' ),
			array( 'label' => 'Documentaries and explainers', 'value' => '71' ),
			array( 'label' => 'Map animations', 'value' => '29' ),
			array( 'label' => 'Organisations served in development work', 'value' => '12' ),
			array( 'label' => 'Free tools I built', 'value' => '13' ),
		),

		/* The PDF has no highlights or skills; the template leaves out an empty row. */
		'highlights' => array(),
		'skills'     => array(),

		/* What I make: the nine kinds of motion work, each with examples. */
		'make'       => array(
			array(
				'title'    => 'Explainer & business documentaries',
				'text'     => 'Voice-over explainers in 3D, paper-collage and cinematic styles, from 4 to 24 scenes.',
				'examples' => 'Stellantis: 14 Brands, One Fall · Wirecard: The Man Who Vanished · Gillette in paper cut-outs · Casamigos Fell Off a Cliff · Revolut and the 265 Alarms',
			),
			array(
				'title'    => 'Map animation',
				'text'     => 'War fronts, flight routes, pipelines, city geography and 3D satellite news maps, in 13 map styles.',
				'examples' => 'How Ukraine Changed War (24 scenes) · From Sylhet to London · Breaking News: Strait of Hormuz · The Story of Mercedes-Benz · Bahrain: An Island With No Rivers',
			),
			array(
				'title'    => '3D animation & VFX',
				'text'     => '3D aircraft, vehicles, cities and anatomy, plus visual effects on live-action footage.',
				'examples' => 'Learjet 60: The Last Return · AI Cancer Vaccines · The Line: A City in the Desert · Inside the Body: Gym VFX · 3D Showreel 2026',
			),
			array(
				'title'    => 'Long-form YouTube documentaries',
				'text'     => 'Full episodes of 9 to 24 minutes on history, true crime and megaprojects, researched and animated.',
				'examples' => 'Silk Road: One Careless Slip · BTK: Caught by a Floppy Disk · Pearl Harbor · The Hunt Brothers and Silver · NEOM: What Has Been Built So Far',
			),
			array(
				'title'    => 'Social reels & video editing',
				'text'     => 'Weekly vertical reels for brands, and long YouTube edits with motion graphics and colour grading.',
				'examples' => 'Divaniz and K-Beauty Mart skincare reels · Mozaire fashion shoot · AurovixSoft software promos · Six-Player Give and Go football drill · 25-minute Google Ads tutorials',
			),
			array(
				'title'    => 'Character & 2D animation',
				'text'     => 'Rigged characters, brand films, lyric videos and story animation.',
				'examples' => 'Mock & Proper brand film · Mondo Lage lyric video · The Number Above Your Head · KFC Sniper spec ad, drawn in code · Seen by Sound: The Sperm Whale',
			),
			array(
				'title'    => 'Logo reveals & intros',
				'text'     => 'Short animated logos, stings and podcast openers.',
				'examples' => 'Fathers & Figures podcast intro and outro · The Line Breaker logo sting · Nomolos, Bichitro Biggan and FumbledFiles logo reveals',
			),
			array(
				'title'    => 'Development & e-learning films',
				'text'     => 'Explainers, infographic films and app explainers for NGOs and donors, in several languages.',
				'examples' => 'UNICEF Oky stories · 12 USAID infographic animations · GIZ climate film · 3D Mekong map film for Landell Mills · ITF Seafarers\' Trust app explainers',
			),
			array(
				'title'    => 'Product & app promos',
				'text'     => 'Promo videos built from the client\'s voice-over and screen recordings, timed word by word.',
				'examples' => 'Lingopie language-learning promo (4K, 16:9 and 4:5) · Odoo sponsor segment · 11 promos for my own After Effects and Windows tools',
			),
		),

		/* Watch my work: the three reels and the full work page. */
		'films'      => array(
			array(
				'title' => 'Showreel 2026',
				'url'   => rs_showreel_url(),
				'meta'  => 'Showreel · 1:00',
				'text'  => '24 pieces in 60 seconds: documentary, maps, 3D, character and UI motion.',
			),
			array(
				'title' => '3D Showreel 2026',
				'url'   => 'https://raisulsohan.com/en/wp-content/uploads/rs-work/24-showreel/main.html',
				'meta'  => '3D showreel',
				'text'  => '3D scenes, characters and anatomy.',
			),
			array(
				'title' => 'Map Animation Showreel',
				'url'   => '/map-animation-demo/',
				'meta'  => 'Map animation',
				'text'  => '13 map styles, from war fronts to flight routes.',
			),
			array(
				'title' => 'Full work page',
				'url'   => '/work/',
				'meta'  => 'All work',
				'text'  => 'All 155 pieces, with filters by type of work.',
			),
		),

		'experience' => array(
			array(
				'title'   => 'Freelance Motion Designer & Animator',
				'org'     => '',
				'place'   => 'Dhaka',
				'dates'   => 'Apr 2026 – Present',
				'bullets' => array(
					'Animate voice-over explainers and documentaries for YouTube channels and studios, working with production partners and direct clients in Bangladesh and abroad.',
					'Make weekly social media reels for skincare and beauty brands (Divaniz, K-Beauty Mart). In 2026, edited football drill reels for AppaVision Media (USA).',
					'Since October 2025, make science videos for Facebook and YouTube and build the website for Bichitro Biggan, a Bengali and English dual-language science communication platform led by Dr Tanvir Hossain.',
					'Run my own animated documentary channels, **Nomolos** (history) and **FumbledFiles** (true crime): research, script, illustration, animation and sound design.',
					'Build and maintain 13 free tools for After Effects, Premiere Pro, Figma, Chrome and Windows, and two bilingual WordPress sites (**bichitrobiggan.com** and **raisulsohan.com**).',
				),
			),
			array(
				'title'   => 'Project Manager',
				'org'     => 'Vidiosa',
				'place'   => 'Dhaka',
				'dates'   => 'Aug 2024 – Mar 2026',
				'bullets' => array(
					'Led animation and motion graphics for global SaaS and tech clients, from brief and storyboard to delivery.',
					'Managed teams, budgets, schedules and client reviews; delivered every campaign on time.',
					'Introduced a storyboard-and-feedback workflow that cut turnaround by 15%; directed campaigns with 200K+ organic views.',
				),
			),
			array(
				'title'   => 'Senior Motion & Graphics Designer',
				'org'     => 'JMI Group',
				'place'   => 'Dhaka',
				'dates'   => 'Jan 2022 – Jul 2024',
				'bullets' => array(
					'Kept a large industrial group\'s visual identity consistent across social, web, email, brochures, advertising and print.',
					'Produced campaign videos and presented 2D and 3D concepts to marketing and product teams.',
				),
			),
			array(
				'title'   => 'Senior Motion Graphics Designer & 2D Animator',
				'org'     => 'Big Blue Communications',
				'place'   => 'Bangladesh & UK',
				'dates'   => 'Jan 2018 – Dec 2021',
				'bullets' => array(
					'Created explainers, infographic films, e-learning and social animation for development clients, from pitch and storyboard to final animation.',
					'Clients included UNICEF, USAID, GIZ, Landell Mills, ITF Seafarers\' Trust, Awaj Foundation, the Dutch Embassy, HelpAge International and DAI.',
				),
			),
			array(
				'title'   => 'Video Editor & Animator',
				'org'     => 'Think School (ThinkBangla)',
				'place'   => 'Bangladesh & UK',
				'dates'   => '2015 – 2017',
				'bullets' => array(
					'Edited and animated 20+ educational videos on Bangladesh\'s science, history and culture, including storyboards and YouTube SEO.',
				),
			),
			array(
				'title'   => 'Program Manager, Video Editor & Sports Journalist',
				'org'     => 'Old Bay Media · BDSPORTSNEWS.COM',
				'place'   => '',
				'dates'   => '2010 – 2015',
				'bullets' => array(
					'Built and ran the Bangla Boi platform; earlier reported on cricket and football from Sher-e-Bangla stadium.',
				),
			),
		),

		'clients'    => array(
			array( 'group' => 'Development', 'text' => 'UNICEF · USAID · GIZ · UNDP · World Bank · WHO · Landell Mills · ITF Seafarers\' Trust · HelpAge International · DAI · Awaj Foundation · Dutch Embassy' ),
			array( 'group' => 'Brands and companies', 'text' => 'Lingopie · Divaniz · K-Beauty Mart · Mock & Proper · Mozaire · AurovixSoft · Broadline · Yourgreenhouse · Fathers & Figures' ),
		),

		'tools'      => array(
			array(
				'name'  => 'LazyMapLayers',
				'links' => rs_cv_tool_links( 'LazyMapLayers', 'lazymaplayers', 'LazyMapLayers' ),
				'kind'  => '',
				'text'  => 'After Effects panel for frame-exact map animation: flights, 3D cities, data maps.',
			),
			array(
				'name'  => 'LazyLord',
				'links' => rs_cv_tool_links( 'LazyLord', 'lazylord', 'LazyLord' ),
				'kind'  => '',
				'text'  => 'Moves vector artwork between Figma, Photoshop, Illustrator and After Effects.',
			),
			array(
				'name'  => 'LazyMotionToolkit · LazyTyper',
				'links' => array(
					array( 'label' => 'LazyMotionToolkit', 'url' => '/portfolio/lazymotiontoolkit/' ),
					array( 'label' => 'LazyTyper', 'url' => '/portfolio/lazytyper/' ),
				),
				'kind'  => '',
				'text'  => 'Nine After Effects tools, plus typing rigs that type like a person.',
			),
			array(
				'name'  => 'LazyKick · Lazy-Image',
				'links' => array(
					array( 'label' => 'LazyKick', 'url' => '/portfolio/lazykick/' ),
					array( 'label' => 'Lazy-Image', 'url' => '/portfolio/lazy-image-ae/' ),
				),
				'kind'  => '',
				'text'  => 'Paste images, notes and media into After Effects and Premiere; make images inside them.',
			),
			array(
				'name'  => 'LazyEditMirror',
				'links' => rs_cv_tool_links( 'LazyEditMirror', 'lazyeditmirror', 'LazyEditMirror' ),
				'kind'  => '',
				'text'  => 'Premiere Pro panel that copies a front-camera edit to the side camera by audio sync.',
			),
			array(
				'name'  => 'Chrome and Windows apps',
				'links' => array(
					array( 'label' => 'LazyScroll', 'url' => '/portfolio/lazyscroll/' ),
					array( 'label' => 'LazySnap', 'url' => '/portfolio/lazysnap/' ),
					array( 'label' => 'LazyRuler', 'url' => '/portfolio/lazyruler/' ),
					array( 'label' => 'LazyPin', 'url' => '/portfolio/lazypin/' ),
					array( 'label' => 'Lazy Cat Companion', 'url' => '/portfolio/lazycatcompanion/' ),
					array( 'label' => 'lazyFinds', 'url' => '/portfolio/lazyfinds/' ),
				),
				'kind'  => 'Chrome and Windows apps',
				'text'  => '',
			),
		),

		'education'  => array(
			array( 'lead' => 'HSC, Science', 'text' => 'Bangladesh Open University' ),
			array( 'lead' => 'SSC, Science', 'text' => 'Motijheel Model High School & College, Dhaka' ),
			array( 'lead' => 'Courses', 'text' => 'Motion Design School, LinkedIn Learning, Skillshare (motion graphics, video editing, graphic design)' ),
		),

		'languages'    => 'Bengali (native) · English (professional)',
		/* Dr Hossain's email and phone stay off the public page; the
		   PDF carries them. Suly gave his email for the page. */
		'referees'     => array(
			array(
				'name'  => 'Dr Tanvir Hossain',
				'title' => "Popular Science Communicator · Intellectual Property Consultant · Plant Breeder's Rights (PBR) Qualified Person · Former Senior Examiner, IP Australia",
				'email' => '',
				'phone' => '',
				'how'   => 'Since October 2025, I have worked with Dr Hossain on his science communication platform, Bichitro Biggan. I build and improve the website and produce educational science videos for Facebook and YouTube that make complex science easy to understand.',
			),
			array(
				'name'  => 'Sulayman (Suly) Sanyang',
				'title' => 'Founder, AppaVision Media (USA)',
				'email' => 'suly@appavision.com',
				'phone' => '',
				'how'   => "In 2026, I edited football drill reels for AppaVision Media's social media channels.",
			),
		),
		'references'   => '',
		'work_url'     => '/work/',
		'pdf_filename' => 'Raisul_Sohan_CV_2026.pdf',
		/* The old PDF's copy on Google Drive; empty hides the button until
		   the 2026 PDF is there as a new version of that file. */
		'pdf_view_url' => '',
	);
}

/**
 * The page's labels and button texts.
 *
 * @return array
 */
function rs_cv_default_labels() {
	return array(
		'hero_eyebrow'      => 'Curriculum vitae',
		'download_pdf'      => 'Download PDF',
		'view_pdf'          => 'View on Google Drive',
		'print'             => 'Print',
		'email'             => 'Email',
		'whatsapp'          => 'WhatsApp',
		'linkedin'          => 'LinkedIn',
		'copy_email'        => 'Copy email address',
		'selected_work'     => 'Watch my work',
		'showcase_title'    => 'Reels and the full work page',
		'showcase_intro'    => 'Three short reels show the range in a minute or less; the work page holds every piece.',
		'view_project'      => 'Watch',
		'sheet_aria_label'  => 'Curriculum vitae',
		'sheet_title'       => 'Résumé',
		'contact'           => 'Contact',
		'location'          => 'Location',
		'phone'             => 'Phone',
		'website'           => 'Portfolio',
		'showreel'          => 'Showreel',
		'profile'           => 'Profile',
		'what_i_make'       => 'What I make',
		'examples'          => 'Examples',
		'highlights'        => 'Highlights',
		'experience'        => 'Experience',
		'clients'           => 'Clients and organisations',
		'open_source_tools' => 'Tools I built for motion designers',
		'tools_note'        => 'all free',
		'skills'            => 'Skills',
		'education'         => 'Education',
		'languages'         => 'Languages',
		'references'        => 'Referees',
		'how_we_worked'     => 'How we worked together:',
		'updated_prefix'    => 'Last updated',
		'also_pdf'          => 'Also as a PDF',
		'see_work'          => 'See the work',
	);
}

/* =========================================================================
 * Native editor for the seeded CV page
 * ====================================================================== */

/**
 * Add the CV editor to the page that uses the CV template.
 *
 * @param WP_Post $post The page being edited.
 */
function rs_cv_add_editor_box( $post ) {
	if ( ! $post instanceof WP_Post || 'page-cv.php' !== get_page_template_slug( $post ) ) {
		return;
	}
	if ( is_multisite() && ! current_user_can( 'manage_network_options' ) ) {
		return;
	}

	add_meta_box( 'rs-cv-content', 'CV content', 'rs_cv_render_editor_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'rs_cv_add_editor_box' );

/**
 * Queue a cache purge for each edition that has a CV page.
 */
function rs_cv_purge_network_caches() {
	if ( ! function_exists( 'rs_purge_host_cache_soon' ) ) {
		return;
	}
	if ( ! is_multisite() ) {
		rs_purge_host_cache_soon();
		return;
	}

	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $site_id ) {
		$site_id  = (int) $site_id;
		$switched = $site_id !== get_current_blog_id();
		if ( $switched ) {
			switch_to_blog( $site_id );
		}
		$page = get_page_by_path( 'cv', OBJECT, 'page' );
		if ( $page && 'page-cv.php' === get_page_template_slug( $page ) ) {
			rs_purge_host_cache_soon();
		}
		if ( $switched ) {
			restore_current_blog();
		}
	}
}

/**
 * Escape and print one field in the CV editor.
 *
 * @param string $name  Input name, without the rs_cv_data prefix.
 * @param string $label Field label.
 * @param mixed  $value Current value.
 * @param string $type  text, url, email or textarea.
 * @param bool   $wide  Whether the field spans the editor grid.
 */
function rs_cv_editor_field( $name, $label, $value, $type = 'text', $wide = false ) {
	$wide_class = $wide ? ' rs-cv-editor__field--wide' : '';
	$value      = is_scalar( $value ) ? (string) $value : '';

	echo '<label class="rs-cv-editor__field' . esc_attr( $wide_class ) . '"><span>' . esc_html( $label ) . '</span>';
	if ( 'textarea' === $type ) {
		echo '<textarea name="rs_cv_data[' . esc_attr( $name ) . ']' . '" rows="4">' . esc_textarea( $value ) . '</textarea>';
	} else {
		$input_type = in_array( $type, array( 'url', 'email' ), true ) ? $type : 'text';
		echo '<input type="' . esc_attr( $input_type ) . '" name="rs_cv_data[' . esc_attr( $name ) . ']' . '" value="' . esc_attr( $value ) . '">';
	}
	echo '</label>';
}

/**
 * Print one repeatable row, used by current rows and the JS template.
 *
 * @param string $base   Repeater meta key.
 * @param string $index  Row index or the JS placeholder.
 * @param string $title  Row title in the editor.
 * @param array  $fields Field descriptors.
 * @param array  $values Values for this row.
 */
function rs_cv_editor_repeater_item( $base, $index, $title, $fields, $values = array(), $depth = 0 ) {
	echo '<div class="rs-cv-editor__item" data-cv-item><div class="rs-cv-editor__item-head"><strong>' . esc_html( $title ) . '</strong><button type="button" class="button-link-delete" data-cv-remove>Remove</button></div><div class="rs-cv-editor__fields">';
	foreach ( $fields as $key => $field ) {
		$value = isset( $values[ $key ] ) ? $values[ $key ] : '';
		if ( ! empty( $field['repeater'] ) ) {
			rs_cv_editor_repeater(
				$base . '][' . $index . '][' . $key,
				$field['title'],
				$value,
				$field['fields'],
				$depth + 1
			);
			continue;
		}
		if ( isset( $field['lines'] ) && $field['lines'] && is_array( $value ) ) {
			$value = implode( "\n", $value );
		}
		rs_cv_editor_field( $base . '][' . $index . '][' . $key, $field['label'], $value, isset( $field['type'] ) ? $field['type'] : 'text', ! empty( $field['wide'] ) );
	}
	echo '</div></div>';
}

/**
 * Print an editable repeater with Add and Remove controls.
 *
 * @param string $base   Repeater meta key.
 * @param string $title  Visible editor heading.
 * @param array  $items  Current rows.
 * @param array  $fields Field descriptors.
 */
function rs_cv_editor_repeater( $base, $title, $items, $fields, $depth = 0 ) {
	$items = is_array( $items ) ? array_values( $items ) : array();
	$nested_class = $depth ? ' rs-cv-editor__repeater--nested' : '';
	$index_token  = '__INDEX_' . $depth . '__';
	echo '<div class="rs-cv-editor__repeater' . esc_attr( $nested_class ) . '" data-cv-repeater data-index-token="' . esc_attr( $index_token ) . '" data-next-index="' . esc_attr( count( $items ) ) . '"><div class="rs-cv-editor__repeater-head"><h4>' . esc_html( $title ) . '</h4><button type="button" class="button" data-cv-add>Add item</button></div><input type="hidden" name="rs_cv_data[' . esc_attr( $base ) . '][_present]" value="1"><div class="rs-cv-editor__items" data-cv-items>\n';
	foreach ( $items as $index => $item ) {
		rs_cv_editor_repeater_item( $base, (string) $index, $title . ' ' . ( $index + 1 ), $fields, $item, $depth );
	}
	echo '</div><template data-cv-template>';
	rs_cv_editor_repeater_item( $base, $index_token, $title, $fields, array(), $depth );
	echo '</template></div>';
}

/**
 * Print the CV page's native content editor.
 *
 * @param WP_Post $post The CV page.
 */
function rs_cv_render_editor_box( $post ) {
	$cv = rs_cv_data( $post->ID );
	wp_nonce_field( 'rs_cv_save_content', 'rs_cv_nonce' );
	echo '<div class="rs-cv-editor"><p class="description">Edit the shared CV content shown in both editions. Saving this page updates both editions; on multisite, this editor is available to network administrators. Each Tool can have multiple link items, and each link label appears as a separate clickable tool name. Experience bullets and selected-work descriptions support **bold** and [link text](https://example.com). Use one line per role, skill or bullet.</p>';

	echo '<details class="rs-cv-editor__section" open><summary>Identity, contact and PDF</summary><div class="rs-cv-editor__fields">';
	rs_cv_editor_field( 'name', 'Name', $cv['name'] );
	rs_cv_editor_field( 'roles', 'Roles (one per line)', implode( "\n", $cv['roles'] ), 'textarea' );
	rs_cv_editor_field( 'location', 'Location', $cv['location'] );
	rs_cv_editor_field( 'email', 'Email address', $cv['email'], 'email' );
	rs_cv_editor_field( 'phone', 'Phone', $cv['phone'] );
	rs_cv_editor_field( 'whatsapp', 'WhatsApp URL', $cv['whatsapp'], 'url' );
	rs_cv_editor_field( 'linkedin_url', 'LinkedIn button URL', $cv['linkedin_url'], 'url' );
	rs_cv_editor_field( 'work_url', 'Portfolio URL or site path', $cv['work_url'] );
	rs_cv_editor_field( 'updated', 'Last updated text', $cv['updated'] );
	rs_cv_editor_field( 'pdf_filename', 'PDF download filename', $cv['pdf_filename'] );
	rs_cv_editor_field( 'pdf_view_url', 'PDF on Google Drive (view link; empty hides the button)', $cv['pdf_view_url'], 'url' );
	rs_cv_editor_field( 'summary', 'Short summary', $cv['summary'], 'textarea', true );
	rs_cv_editor_field( 'profile', 'Profile', $cv['profile'], 'textarea', true );
	rs_cv_editor_field( 'seeking', 'The line about the role I am looking for (empty hides it)', $cv['seeking'], 'textarea', true );
	$pdf_attachment = rs_cv_pdf_attachment( $cv['pdf_attachment_id'], $cv['pdf_attachment_blog_id'] );
	echo '</div><div class="rs-cv-editor__pdf"><input type="hidden" name="rs_cv_data[pdf_attachment_id]" value="' . esc_attr( absint( $cv['pdf_attachment_id'] ) ) . '" data-cv-pdf-id><input type="hidden" name="rs_cv_data[pdf_attachment_blog_id]" value="' . esc_attr( absint( $cv['pdf_attachment_blog_id'] ) ) . '" data-cv-pdf-blog-id><span data-cv-pdf-status>';
	if ( $pdf_attachment ) {
		echo 'Selected PDF: ' . esc_html( $pdf_attachment['title'] );
	} else {
		echo 'Using the PDF bundled with the theme. Choose a PDF from the Media Library to replace it.';
	}
	echo '</span><button type="button" class="button" data-cv-pdf-select data-title="Choose a CV PDF" data-button="Use this PDF" data-blog-id="' . esc_attr( get_current_blog_id() ) . '">Choose PDF</button><button type="button" class="button-link-delete" data-cv-pdf-remove>Use bundled PDF</button></div></details>';

	echo '<details class="rs-cv-editor__section"><summary>Page labels and buttons</summary><div class="rs-cv-editor__fields">';
	$label_fields = array(
		'hero_eyebrow' => 'Top label', 'download_pdf' => 'Download PDF button', 'view_pdf' => 'Google Drive view button', 'print' => 'Print button',
		'email' => 'Email button and contact label', 'whatsapp' => 'WhatsApp button and contact label', 'linkedin' => 'LinkedIn button and contact label', 'copy_email' => 'Email copy screen-reader text',
		'selected_work' => 'Selected work label', 'showcase_title' => 'Selected work title',
		'showcase_intro' => 'Selected work introduction', 'view_project' => 'Project link label',
		'sheet_aria_label' => 'CV sheet screen-reader label', 'sheet_title' => 'CV sheet title',
		'contact' => 'Contact heading', 'location' => 'Location label', 'phone' => 'Phone label',
		'website' => 'Website link label', 'showreel' => 'Showreel link label', 'profile' => 'Profile heading',
		'what_i_make' => 'What I make heading', 'examples' => 'Examples label',
		'highlights' => 'Highlights heading', 'experience' => 'Experience heading', 'clients' => 'Clients heading',
		'open_source_tools' => 'Tools heading', 'tools_note' => 'Tools note', 'skills' => 'Skills heading',
		'education' => 'Education heading', 'languages' => 'Languages heading', 'references' => 'Referees heading', 'how_we_worked' => 'Referee: how we worked label',
		'updated_prefix' => 'Last updated prefix', 'also_pdf' => 'PDF link label', 'see_work' => 'Portfolio link label',
	);
	foreach ( $label_fields as $key => $label ) {
		rs_cv_editor_field( 'labels][' . $key, $label, $cv['labels'][ $key ] );
	}
	echo '</div></details>';

	echo '<details class="rs-cv-editor__section"><summary>Contact links and highlights</summary>';
	rs_cv_editor_repeater( 'links', 'Contact link', $cv['links'], array( 'label' => array( 'label' => 'Link text' ), 'url' => array( 'label' => 'URL or site path' ) ) );
	rs_cv_editor_repeater( 'stats', 'Statistic', $cv['stats'], array( 'value' => array( 'label' => 'Value' ), 'label' => array( 'label' => 'Caption' ) ) );
	rs_cv_editor_repeater( 'highlights', 'Highlight', $cv['highlights'], array( 'lead' => array( 'label' => 'Bold lead' ), 'text' => array( 'label' => 'Description', 'type' => 'textarea', 'wide' => true ) ) );
	echo '</details>';

	echo '<details class="rs-cv-editor__section"><summary>What I make</summary>';
	rs_cv_editor_repeater( 'make', 'Kind of work', $cv['make'], array(
		'title' => array( 'label' => 'Title' ),
		'text' => array( 'label' => 'Description', 'type' => 'textarea', 'wide' => true ),
		'examples' => array( 'label' => 'Examples (separate them with ·)', 'type' => 'textarea', 'wide' => true ),
	) );
	echo '</details>';

	echo '<details class="rs-cv-editor__section"><summary>Experience and clients</summary>';
	rs_cv_editor_repeater( 'experience', 'Position', $cv['experience'], array(
		'title' => array( 'label' => 'Role title' ), 'org' => array( 'label' => 'Organisation' ),
		'place' => array( 'label' => 'Location' ), 'dates' => array( 'label' => 'Dates' ),
		'bullets' => array( 'label' => 'Description bullets (one per line)', 'type' => 'textarea', 'wide' => true, 'lines' => true ),
	) );
	rs_cv_editor_repeater( 'clients', 'Client group', $cv['clients'], array( 'group' => array( 'label' => 'Group' ), 'text' => array( 'label' => 'Names (separate them with ·)', 'type' => 'textarea', 'wide' => true ) ) );
	echo '</details>';

	echo '<details class="rs-cv-editor__section"><summary>Watch my work and tools</summary>';
	rs_cv_editor_repeater( 'films', 'Project', $cv['films'], array(
		'title' => array( 'label' => 'Project title' ), 'url' => array( 'label' => 'URL or site path' ),
		'meta' => array( 'label' => 'Category / details', 'wide' => true ), 'text' => array( 'label' => 'Description', 'type' => 'textarea', 'wide' => true ),
	) );
	rs_cv_editor_repeater( 'tools', 'Tool', $cv['tools'], array(
		'name' => array( 'label' => 'Fallback title (shown when there are no links)' ),
		'links' => array( 'repeater' => true, 'title' => 'Tool link', 'fields' => array( 'label' => array( 'label' => 'Link text' ), 'url' => array( 'label' => 'URL or site path' ) ) ),
		'kind' => array( 'label' => 'Platform / technology', 'wide' => true ), 'text' => array( 'label' => 'Description', 'type' => 'textarea', 'wide' => true ),
	) );
	echo '</details>';

	echo '<details class="rs-cv-editor__section"><summary>Skills, education and languages</summary>';
	rs_cv_editor_repeater( 'skills', 'Skill group', $cv['skills'], array(
		'group' => array( 'label' => 'Group title' ), 'items' => array( 'label' => 'Skills (one per line)', 'type' => 'textarea', 'wide' => true, 'lines' => true ),
	) );
	rs_cv_editor_repeater( 'education', 'Education item', $cv['education'], array( 'lead' => array( 'label' => 'Qualification' ), 'text' => array( 'label' => 'Institution / details', 'type' => 'textarea', 'wide' => true ) ) );
	rs_cv_editor_field( 'languages', 'Languages', $cv['languages'], 'textarea', true );
	rs_cv_editor_repeater( 'referees', 'Referee', $cv['referees'], array(
		'name'  => array( 'label' => 'Name' ),
		'title' => array( 'label' => 'Title', 'type' => 'textarea', 'wide' => true ),
		'email' => array( 'label' => 'Email (empty hides it)' ),
		'phone' => array( 'label' => 'Phone (empty hides it)' ),
		'how'   => array( 'label' => 'How we worked together', 'type' => 'textarea', 'wide' => true ),
	) );
	rs_cv_editor_field( 'references', 'Note under the referees (empty hides it)', $cv['references'], 'textarea', true );
	echo '</details></div>';
}

/**
 * Convert a textarea into clean, non-empty lines.
 *
 * @param mixed $value Raw value.
 * @return array
 */
function rs_cv_editor_sanitize_lines( $value ) {
	$value = sanitize_textarea_field( is_scalar( $value ) ? (string) $value : '' );
	$lines = preg_split( '/\r\n|\r|\n/', $value );
	$lines = array_map( 'trim', $lines );
	return array_values( array_filter( $lines, 'strlen' ) );
}

/**
 * Sanitize a list submitted by the CV editor.
 *
 * @param mixed $rows   Submitted rows.
 * @param array $fields Allowed fields and sanitizers.
 * @return array
 */
function rs_cv_editor_sanitize_rows( $rows, $fields ) {
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$clean = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$item = array();
		$has_value = false;
		foreach ( $fields as $key => $type ) {
			$value = isset( $row[ $key ] ) ? $row[ $key ] : '';
			if ( is_array( $type ) ) {
				$value = rs_cv_editor_sanitize_rows( $value, $type );
				$has_value = $has_value || ! empty( $value );
			} elseif ( 'lines' === $type ) {
				$value = rs_cv_editor_sanitize_lines( $value );
				$has_value = $has_value || ! empty( $value );
			} else {
				$value = is_scalar( $value ) ? (string) $value : '';
				if ( 'url' === $type ) {
					$value = esc_url_raw( $value );
				} elseif ( 'textarea' === $type ) {
					$value = sanitize_textarea_field( $value );
				} else {
					$value = sanitize_text_field( $value );
				}
				$has_value = $has_value || '' !== $value;
			}
			$item[ $key ] = $value;
		}
		if ( $has_value ) {
			$clean[] = $item;
		}
	}

	return $clean;
}

/**
 * Save the structured CV fields on the page, with the usual WordPress checks.
 *
 * @param int     $post_id Page ID.
 * @param WP_Post $post    Page being saved.
 */
function rs_cv_save_editor_data( $post_id, $post ) {
	if ( ! $post instanceof WP_Post || 'page-cv.php' !== get_page_template_slug( $post_id ) || ( is_multisite() && ! current_user_can( 'manage_network_options' ) ) || ! isset( $_POST['rs_cv_nonce'] ) || ! is_scalar( $_POST['rs_cv_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['rs_cv_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'rs_cv_save_content' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	$input = isset( $_POST['rs_cv_data'] ) ? wp_unslash( $_POST['rs_cv_data'] ) : array();
	if ( ! is_array( $input ) ) {
		return;
	}

	$current = rs_cv_data( $post_id );
	$clean   = $current;
	$text_fields = array( 'name', 'location', 'phone', 'updated', 'pdf_filename' );
	foreach ( $text_fields as $key ) {
		if ( isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ) {
			$clean[ $key ] = sanitize_text_field( $input[ $key ] );
		}
	}
	foreach ( array( 'whatsapp', 'linkedin_url', 'work_url', 'pdf_view_url' ) as $key ) {
		if ( isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ) {
			$clean[ $key ] = esc_url_raw( $input[ $key ] );
		}
	}
	if ( isset( $input['email'] ) && is_scalar( $input['email'] ) ) {
		$clean['email'] = sanitize_email( $input['email'] );
	}
	foreach ( array( 'summary', 'profile', 'seeking', 'languages', 'references' ) as $key ) {
		if ( isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ) {
			$clean[ $key ] = sanitize_textarea_field( $input[ $key ] );
		}
	}
	if ( isset( $input['roles'] ) ) {
		$clean['roles'] = rs_cv_editor_sanitize_lines( $input['roles'] );
	}
	if ( isset( $input['labels'] ) && is_array( $input['labels'] ) ) {
		foreach ( $current['labels'] as $key => $default ) {
			if ( isset( $input['labels'][ $key ] ) && is_scalar( $input['labels'][ $key ] ) ) {
				$clean['labels'][ $key ] = sanitize_text_field( $input['labels'][ $key ] );
			}
		}
	}

	$row_fields = array(
		'links'      => array( 'label' => 'text', 'url' => 'url' ),
		'stats'      => array( 'value' => 'text', 'label' => 'text' ),
		'highlights' => array( 'lead' => 'text', 'text' => 'textarea' ),
		'make'       => array( 'title' => 'text', 'text' => 'textarea', 'examples' => 'textarea' ),
		'experience' => array( 'title' => 'text', 'org' => 'text', 'place' => 'text', 'dates' => 'text', 'bullets' => 'lines' ),
		'clients'    => array( 'group' => 'text', 'text' => 'textarea' ),
		'tools'      => array( 'name' => 'text', 'links' => array( 'label' => 'text', 'url' => 'url' ), 'kind' => 'text', 'text' => 'textarea' ),
		'films'      => array( 'title' => 'text', 'url' => 'url', 'meta' => 'text', 'text' => 'textarea' ),
		'skills'     => array( 'group' => 'text', 'items' => 'lines' ),
		'education'  => array( 'lead' => 'text', 'text' => 'textarea' ),
		'referees'   => array( 'name' => 'text', 'title' => 'textarea', 'email' => 'text', 'phone' => 'text', 'how' => 'textarea' ),
	);
	foreach ( $row_fields as $key => $fields ) {
		if ( isset( $input[ $key ] ) ) {
			$clean[ $key ] = rs_cv_editor_sanitize_rows( $input[ $key ], $fields );
		}
	}
	if ( isset( $input['pdf_attachment_id'] ) && is_scalar( $input['pdf_attachment_id'] ) ) {
		$attachment_id = absint( $input['pdf_attachment_id'] );
		$blog_id       = isset( $input['pdf_attachment_blog_id'] ) && is_scalar( $input['pdf_attachment_blog_id'] ) ? absint( $input['pdf_attachment_blog_id'] ) : get_current_blog_id();
		$switched      = is_multisite() && $blog_id && $blog_id !== get_current_blog_id();
		if ( ! $blog_id ) {
			$blog_id = get_current_blog_id();
		}
		$valid_pdf = false;
		if ( ! $switched || get_site( $blog_id ) ) {
			if ( $switched ) {
				switch_to_blog( $blog_id );
			}
			$valid_pdf = $attachment_id && 'attachment' === get_post_type( $attachment_id ) && 'application/pdf' === get_post_mime_type( $attachment_id );
			if ( $switched ) {
				restore_current_blog();
			}
		}
		$clean['pdf_attachment_id']      = $valid_pdf ? $attachment_id : 0;
		$clean['pdf_attachment_blog_id'] = $valid_pdf ? $blog_id : 0;
	}
	$clean['pdf_filename'] = sanitize_file_name( $clean['pdf_filename'] );
	if ( $clean['pdf_filename'] && '.pdf' !== strtolower( substr( $clean['pdf_filename'], -4 ) ) ) {
		$clean['pdf_filename'] .= '.pdf';
	}
	$clean['work_url'] = rs_cv_share_url( $clean['work_url'] );
	foreach ( array( 'links', 'films' ) as $list_key ) {
		if ( isset( $clean[ $list_key ] ) && is_array( $clean[ $list_key ] ) ) {
			foreach ( $clean[ $list_key ] as &$link_row ) {
				if ( isset( $link_row['url'] ) ) {
					$link_row['url'] = rs_cv_share_url( $link_row['url'] );
				}
			}
			unset( $link_row );
		}
	}
	if ( isset( $clean['tools'] ) && is_array( $clean['tools'] ) ) {
		foreach ( $clean['tools'] as &$tool_row ) {
			if ( isset( $tool_row['links'] ) && is_array( $tool_row['links'] ) ) {
				foreach ( $tool_row['links'] as &$tool_link ) {
					if ( isset( $tool_link['url'] ) ) {
						$tool_link['url'] = rs_cv_share_url( $tool_link['url'] );
					}
				}
				unset( $tool_link );
			}
		}
		unset( $tool_row );
	}
	if ( is_multisite() ) {
		update_site_option( 'rs_cv_shared_data_v1', $clean );
	} else {
		update_post_meta( $post_id, '_rs_cv_data', $clean );
	}

	rs_cv_purge_network_caches();
}
add_action( 'save_post_page', 'rs_cv_save_editor_data', 10, 2 );

/**
 * Load the media picker and the small CV editor bundle only on the CV page.
 *
 * @param string $hook Current admin page hook.
 */
function rs_cv_editor_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	if ( ! $screen || 'page' !== $screen->post_type || ! $post_id || 'page-cv.php' !== get_page_template_slug( $post_id ) || ( is_multisite() && ! current_user_can( 'manage_network_options' ) ) ) {
		return;
	}

	$cv = rs_cv_data( $post_id );
	wp_enqueue_media();
	wp_enqueue_style( 'rs-cv-editor', RS_URI . '/assets/cv-editor.min.css', array(), RS_VERSION );
	wp_enqueue_script( 'rs-cv-editor', RS_URI . '/assets/cv-editor.min.js', array(), RS_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'rs_cv_editor_assets' );

/* =========================================================================
 * The page's own stylesheet, search result and structured data
 * ====================================================================== */

/**
 * The CV's page bundle, only on the CV: the sheet is a few kilobytes of
 * rules nothing else on the site uses.
 */
function rs_cv_assets() {
	if ( ! rs_is_cv_page() ) {
		return;
	}

	wp_enqueue_style( 'rs-cv', RS_URI . '/assets/cv.min.css', array( 'rs-style' ), RS_VERSION );
}
add_action( 'wp_enqueue_scripts', 'rs_cv_assets', 20 );

/**
 * What a search result and a shared link say about the CV.
 *
 * rs_seo_context() asks here, because the page has no body text of its own
 * for rs_summary() to shorten.
 *
 * @return array { title, description, url, type }
 */
function rs_cv_seo() {
	$cv = rs_cv_data();

	return array(
		'title'       => $cv['name'] . ' — CV',
		'description' => rs_shorten( $cv['summary'], 160 ),
		'url'         => rs_cv_url(),
		'type'        => 'profile',
	);
}

/**
 * The person the page is about, for search engines.
 */
function rs_cv_schema() {
	if ( ! rs_is_cv_page() ) {
		return;
	}

	$cv = rs_cv_data();
	$same_as = array_map( 'rs_cv_resolve_url', wp_list_pluck( $cv['links'], 'url' ) );

	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'ProfilePage',
		'url'        => rs_cv_url(),
		'mainEntity' => array(
			'@type'    => 'Person',
			'name'     => $cv['name'],
			'jobTitle' => implode( ', ', $cv['roles'] ),
			'email'    => 'mailto:' . $cv['email'],
			'url'      => home_url( '/' ),
			'address'  => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Dhaka',
				'addressCountry'  => 'BD',
			),
			'sameAs'   => array_values( $same_as ),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON from wp_json_encode().
}
add_action( 'wp_head', 'rs_cv_schema', 3 );

/* =========================================================================
 * The page itself
 * ====================================================================== */

/**
 * Create the CV page once per site.
 *
 * The same idea as the portfolio seeding: a page that exists only in the
 * dashboard would have to be made by hand on every edition after every fresh
 * install, so the theme makes it — a published page at /cv/ on this
 * template — and sets a flag so it is never made twice, even if it is later
 * deleted on purpose. A page already at /cv/ is kept; it is only pointed at
 * this template when it has none of its own.
 */
function rs_seed_cv_page() {
	if ( get_option( 'rs_cv_page_seeded_v1' ) ) {
		return;
	}

	$page = get_page_by_path( 'cv', OBJECT, 'page' );

	if ( ! $page ) {
		$admins = get_users(
			array(
				'role'    => 'administrator',
				'number'  => 1,
				'orderby' => 'ID',
				'order'   => 'ASC',
				'fields'  => 'ID',
			)
		);

		$id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_title'     => 'CV',
				'post_name'      => 'cv',
				'post_status'    => 'publish',
				'post_author'    => $admins ? (int) $admins[0] : 0,
				'post_content'   => '',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
				'meta_input'     => array( '_wp_page_template' => 'page-cv.php' ),
			),
			true
		);

		/* Nothing written, nothing flagged: the next request tries again. */
		if ( is_wp_error( $id ) || ! $id ) {
			return;
		}
	} elseif ( ! get_page_template_slug( $page ) ) {
		update_post_meta( $page->ID, '_wp_page_template', 'page-cv.php' );
	}

	update_option( 'rs_cv_page_seeded_v1', 1 );

	/* The address may have been cached as a 404 before the page existed. */
	if ( function_exists( 'rs_purge_host_cache_soon' ) ) {
		rs_purge_host_cache_soon();
	}
}
add_action( 'init', 'rs_seed_cv_page', 25 );

/**
 * The Lingopie promo as a selected-work entry.
 *
 * @return array
 */
function rs_cv_lingopie_film() {
	return array(
		'title' => 'Lingopie',
		'url'   => 'https://raisulsohan.github.io/Lingopie-promo-animation/',
		'meta'  => 'Client promo · After Effects, 1:37',
		'text'  => 'A promo for a language-learning platform, built from the client\'s voice-over and raw product recordings, with every headline timed to its spoken word. Delivered in 4K 16:9 and 4:5.',
	);
}

/**
 * Add the Lingopie promo to a CV that was already saved, once.
 *
 * A saved CV replaces the defaults whole, so a new entry in the defaults
 * reaches only a CV that was never edited. This puts the entry into the
 * saved copy as well, before the Showreel (or at the end), unless it is
 * already there. The flag is network-wide because the CV is.
 */
function rs_cv_add_lingopie_v1() {
	$flag = 'rs_cv_added_lingopie_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) ) {
		$entry = rs_cv_lingopie_film();
		$films = isset( $saved['films'] ) && is_array( $saved['films'] ) ? array_values( $saved['films'] ) : array();
		$found = false;
		$at    = count( $films );

		foreach ( $films as $i => $film ) {
			if ( ! empty( $film['url'] ) && false !== stripos( $film['url'], 'Lingopie-promo-animation' ) ) {
				$found = true;
			}
			if ( isset( $film['title'] ) && 'Showreel' === $film['title'] && $at === count( $films ) ) {
				$at = $i;
			}
		}

		if ( ! $found ) {
			array_splice( $films, $at, 0, array( $entry ) );
			$saved['films'] = $films;

			if ( is_multisite() ) {
				update_site_option( 'rs_cv_shared_data_v1', $saved );
			} elseif ( $page ) {
				update_post_meta( $page->ID, '_rs_cv_data', $saved );
			}

			rs_cv_purge_network_caches();
		}
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_add_lingopie_v1', 26 );

/**
 * A tool's two links: its project page on this site, then its repository.
 *
 * @param string $label Link text for the project page.
 * @param string $slug  Portfolio project slug.
 * @param string $repo  Repository name under github.com/raisulsohan.
 * @return array[]
 */
function rs_cv_tool_links( $label, $slug, $repo ) {
	return array(
		array( 'label' => $label, 'url' => '/portfolio/' . $slug . '/' ),
		array( 'label' => 'GitHub', 'url' => 'https://github.com/raisulsohan/' . $repo ),
	);
}

/**
 * LazyEditMirror as an open-source tools entry.
 *
 * @return array
 */
function rs_cv_tool_lazyeditmirror() {
	return array(
		'name'  => 'LazyEditMirror',
		'links' => rs_cv_tool_links( 'LazyEditMirror', 'lazyeditmirror', 'LazyEditMirror' ),
		'kind'  => 'Premiere Pro UXP panel · Node.js & ffmpeg',
		'text'  => 'Copies a front-camera edit onto the side camera, finding the sync by audio.',
	);
}

/**
 * LazyMapLayers as an open-source tools entry.
 *
 * @return array
 */
function rs_cv_tool_lazymaplayers() {
	return array(
		'name'  => 'LazyMapLayers',
		'links' => rs_cv_tool_links( 'LazyMapLayers', 'lazymaplayers', 'LazyMapLayers' ),
		'kind'  => 'After Effects CEP panel · TypeScript & MapLibre GL',
		'text'  => 'Frame-exact map animation, offline down to city level: flights, 3D cities, data maps and labels in every script.',
	);
}

/**
 * LazyMapLayers 1.0 works offline down to city level: give the tool's line in
 * a CV that was already saved the new text, once. A line that was edited by
 * hand keeps the edit; only the text this theme wrote at 0.9 is replaced.
 */
function rs_cv_lazymaplayers_v1_0() {
	$flag = 'rs_cv_lazymaplayers_v1_0';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	$old     = 'Frame-exact map design and animation: flights, 3D cities, data maps and labels in every script.';
	$changed = false;
	if ( is_array( $saved ) && ! empty( $saved['tools'] ) && is_array( $saved['tools'] ) ) {
		foreach ( $saved['tools'] as $i => $tool ) {
			if ( isset( $tool['name'], $tool['text'] ) && 'LazyMapLayers' === $tool['name'] && $old === $tool['text'] ) {
				$saved['tools'][ $i ]['text'] = rs_cv_tool_lazymaplayers()['text'];
				$changed                      = true;
			}
		}
	}

	if ( $changed ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_lazymaplayers_v1_0', 28 );

/**
 * The three browser extensions as one entry, which keeps the tools list in
 * even rows of two now that it holds ten tools.
 *
 * @return array
 */
function rs_cv_tool_browser_extensions() {
	return array(
		'name'  => 'LazyScroll · LazySnap · LazyRuler',
		'links' => array(
			array( 'label' => 'LazyScroll', 'url' => '/portfolio/lazyscroll/' ),
			array( 'label' => 'LazySnap', 'url' => '/portfolio/lazysnap/' ),
			array( 'label' => 'LazyRuler', 'url' => '/portfolio/lazyruler/' ),
		),
		'kind'  => 'Chrome & Edge extensions · Manifest V3',
		'text'  => 'Per-site media volume, clean article and commentary text, and Photoshop-style rulers for web pages.',
	);
}

/**
 * LazyEditMirror as a selected-work entry, the tool in "Stories, motion & tools".
 *
 * @return array
 */
function rs_cv_lazyeditmirror_work() {
	return array(
		'title' => 'LazyEditMirror',
		'url'   => '/portfolio/lazyeditmirror/',
		'meta'  => 'Open-source tool · Premiere Pro panel',
		'text'  => 'A free panel that copies a front-camera edit onto the side camera, finding the sync by listening to both recordings. Try it in the browser.',
	);
}

/**
 * Bring a saved CV up to date with the October 2026 tools, in place.
 *
 * Only text that still reads exactly as the theme first wrote it is
 * changed, so anything edited in the dashboard stays as it was. Adds
 * LazyEditMirror and LazyMapLayers after Lazy-Image, gives the Adobe tools
 * their project-page link beside GitHub, folds the three browser extensions
 * into one entry so the list stays in even rows, counts ten tools, names UXP and C#
 * among the skills, and puts LazyEditMirror in the selected work before the
 * Showreel.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_tools_update_v1( &$saved ) {
	$changed = false;

	$text = function ( $value ) use ( &$changed ) {
		if ( ! is_string( $value ) ) {
			return $value;
		}

		$new = strtr(
			$value,
			array(
				'I build free tools for Adobe, Figma and Chrome,'           => 'I build free tools for Adobe, Figma, Chrome and Windows,',
				'Build and maintain eight free creative and desktop tools;' => 'Build and maintain ten free creative and desktop tools;',
			)
		);

		if ( $new !== $value ) {
			$changed = true;
		}

		return $new;
	};

	if ( isset( $saved['profile'] ) ) {
		$saved['profile'] = $text( $saved['profile'] );
	}

	if ( isset( $saved['stats'] ) && is_array( $saved['stats'] ) ) {
		foreach ( $saved['stats'] as &$stat ) {
			if ( isset( $stat['label'], $stat['value'] ) && 'Open-source tools' === $stat['label'] && '8' === (string) $stat['value'] ) {
				$stat['value'] = '10';
				$changed       = true;
			}
		}
		unset( $stat );
	}

	if ( isset( $saved['highlights'] ) && is_array( $saved['highlights'] ) ) {
		foreach ( $saved['highlights'] as &$highlight ) {
			if ( isset( $highlight['lead'] ) && '8 free open-source tools' === $highlight['lead'] ) {
				$highlight['lead'] = '10 free open-source tools';
				$changed           = true;
			}
		}
		unset( $highlight );
	}

	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as &$job ) {
			if ( isset( $job['bullets'] ) && is_array( $job['bullets'] ) ) {
				$job['bullets'] = array_map( $text, $job['bullets'] );
			}
		}
		unset( $job );
	}

	$skills = array(
		'JavaScript (ES6+), TypeScript, Node.js' => 'JavaScript (ES6+), TypeScript, Node.js, C# (Win32 API)',
		'Adobe CEP, ExtendScript, ScriptUI; Figma Plugin API; Chrome extensions (Manifest V3)' => 'Adobe CEP, UXP, ExtendScript, ScriptUI; Figma Plugin API; Chrome extensions (Manifest V3)',
	);
	if ( isset( $saved['skills'] ) && is_array( $saved['skills'] ) ) {
		foreach ( $saved['skills'] as &$group ) {
			if ( ! isset( $group['items'] ) || ! is_array( $group['items'] ) ) {
				continue;
			}
			foreach ( $group['items'] as &$item ) {
				if ( is_string( $item ) && isset( $skills[ $item ] ) ) {
					$item    = $skills[ $item ];
					$changed = true;
				}
			}
			unset( $item );
		}
		unset( $group );
	}

	/* The tools: project-page links for the Adobe tools that had only GitHub, then the two new ones. */
	$tools = isset( $saved['tools'] ) && is_array( $saved['tools'] ) ? array_values( $saved['tools'] ) : array();
	$pages = array(
		'LazyLord'          => array( 'lazylord', 'LazyLord' ),
		'LazyMotionToolkit' => array( 'lazymotiontoolkit', 'LazyMotionToolkit' ),
		'LazyKick'          => array( 'lazykick', 'LazyKick' ),
		'Lazy-Image'        => array( 'lazy-image-ae', 'LazyImageGeneration' ),
	);
	$urls  = function ( $tool ) {
		$out = array();
		if ( ! empty( $tool['url'] ) ) {
			$out[] = (string) $tool['url'];
		}
		foreach ( isset( $tool['links'] ) && is_array( $tool['links'] ) ? $tool['links'] : array() as $link ) {
			if ( ! empty( $link['url'] ) ) {
				$out[] = (string) $link['url'];
			}
		}
		return $out;
	};

	foreach ( $tools as &$tool ) {
		$name = isset( $tool['name'] ) ? (string) $tool['name'] : '';
		if ( ! isset( $pages[ $name ] ) ) {
			continue;
		}
		if ( array( 'https://github.com/raisulsohan/' . $pages[ $name ][1] ) === $urls( $tool ) ) {
			$tool['links'] = rs_cv_tool_links( $name, $pages[ $name ][0], $pages[ $name ][1] );
			unset( $tool['url'] );
			$changed = true;
		}
	}
	unset( $tool );

	/* The two browser-extension entries become one, when both read as first written. */
	$pair = array(
		'name'  => 'LazyScroll · LazySnap',
		'links' => array(
			array( 'label' => 'LazyScroll', 'url' => '/portfolio/lazyscroll/' ),
			array( 'label' => 'LazySnap', 'url' => '/portfolio/lazysnap/' ),
		),
		'kind'  => 'Chrome & Edge extensions · Manifest V3',
		'text'  => 'Per-site media volume controls, article text and commentary text tools.',
	);
	$ruler = array(
		'name'  => 'LazyRuler',
		'links' => array( array( 'label' => 'LazyRuler', 'url' => '/portfolio/lazyruler/' ) ),
		'kind'  => 'Chrome & Edge extension · Manifest V3',
		'text'  => 'Photoshop-style rulers and guides for arranging browser-page elements.',
	);
	$pair_at  = array_search( $pair, $tools, false );
	$ruler_at = array_search( $ruler, $tools, false );
	if ( false !== $pair_at && false !== $ruler_at ) {
		$tools[ $pair_at ] = rs_cv_tool_browser_extensions();
		array_splice( $tools, $ruler_at, 1 );
		$changed = true;
	}

	$has = function ( $needle ) use ( &$tools, $urls ) {
		foreach ( $tools as $i => $tool ) {
			foreach ( $urls( $tool ) as $url ) {
				if ( false !== stripos( $url, $needle ) ) {
					return $i;
				}
			}
		}
		return false;
	};

	foreach ( array(
		'LazyEditMirror' => rs_cv_tool_lazyeditmirror(),
		'LazyMapLayers'  => rs_cv_tool_lazymaplayers(),
	) as $needle => $entry ) {
		if ( false !== $has( $needle ) ) {
			continue;
		}
		$after = 'LazyMapLayers' === $needle ? $has( 'LazyEditMirror' ) : false;
		if ( false === $after ) {
			$after = $has( 'LazyImageGeneration' );
		}
		if ( false === $after ) {
			$after = $has( 'lazy-image-ae' );
		}
		$at = false !== $after ? $after + 1 : count( $tools );
		array_splice( $tools, $at, 0, array( $entry ) );
		$changed = true;
	}
	$saved['tools'] = $tools;

	/* The tool in the selected work, before the Showreel. */
	$films = isset( $saved['films'] ) && is_array( $saved['films'] ) ? array_values( $saved['films'] ) : array();
	$found = false;
	$at    = count( $films );
	foreach ( $films as $i => $film ) {
		if ( ! empty( $film['url'] ) && false !== stripos( $film['url'], 'lazyeditmirror' ) ) {
			$found = true;
		}
		if ( isset( $film['title'] ) && 'Showreel' === $film['title'] && $at === count( $films ) ) {
			$at = $i;
		}
	}
	if ( ! $found ) {
		array_splice( $films, $at, 0, array( rs_cv_lazyeditmirror_work() ) );
		$saved['films'] = $films;
		$changed        = true;
	}

	return $changed;
}

/**
 * Run rs_cv_apply_tools_update_v1() on the saved CV, once. A CV that was
 * never saved shows the defaults, which already carry all of it.
 */
function rs_cv_tools_update_v1() {
	$flag = 'rs_cv_tools_updated_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_tools_update_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_tools_update_v1', 27 );

/**
 * The three Windows apps as one entry, like the three browser extensions,
 * so the tools list stays in even rows of two now that it holds thirteen
 * tools. It held LazyPin and Lazy Cat Companion until lazyFinds joined.
 *
 * @return array
 */
function rs_cv_tool_windows_apps() {
	return array(
		'name'  => 'LazyPin · Lazy Cat Companion · lazyFinds',
		'links' => array(
			array( 'label' => 'LazyPin', 'url' => '/portfolio/lazypin/' ),
			array( 'label' => 'Lazy Cat Companion', 'url' => '/portfolio/lazycatcompanion/' ),
			array( 'label' => 'lazyFinds', 'url' => '/portfolio/lazyfinds/' ),
		),
		'kind'  => 'Windows 10 & 11 apps · C#, WPF & Python with on-device AI',
		'text'  => 'An Always-On-Top pin, a code-drawn desktop cat, and search that finds files by what is inside them, in English and Bengali.',
	);
}

/**
 * Bring Lazy Cat Companion into a saved CV, in place.
 *
 * As in rs_cv_apply_tools_update_v1(), only text that still reads exactly as
 * the theme wrote it is changed: the tool count goes from ten to eleven, C#
 * names WPF, and the LazyPin entry becomes the two Windows apps. A LazyPin
 * entry edited by hand keeps the edit, and Lazy Cat Companion follows it as
 * an entry of its own.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_lazycat_v1( &$saved ) {
	$changed = false;

	if ( isset( $saved['stats'] ) && is_array( $saved['stats'] ) ) {
		foreach ( $saved['stats'] as &$stat ) {
			if ( isset( $stat['label'], $stat['value'] ) && 'Open-source tools' === $stat['label'] && '10' === (string) $stat['value'] ) {
				$stat['value'] = '11';
				$changed       = true;
			}
		}
		unset( $stat );
	}

	if ( isset( $saved['highlights'] ) && is_array( $saved['highlights'] ) ) {
		foreach ( $saved['highlights'] as &$highlight ) {
			if ( isset( $highlight['lead'] ) && '10 free open-source tools' === $highlight['lead'] ) {
				$highlight['lead'] = '11 free open-source tools';
				$changed           = true;
			}
		}
		unset( $highlight );
	}

	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as &$job ) {
			foreach ( isset( $job['bullets'] ) && is_array( $job['bullets'] ) ? $job['bullets'] : array() as $i => $bullet ) {
				$new = is_string( $bullet ) ? str_replace( 'Build and maintain ten free creative and desktop tools;', 'Build and maintain eleven free creative and desktop tools;', $bullet ) : $bullet;
				if ( $new !== $bullet ) {
					$job['bullets'][ $i ] = $new;
					$changed              = true;
				}
			}
		}
		unset( $job );
	}

	if ( isset( $saved['skills'] ) && is_array( $saved['skills'] ) ) {
		foreach ( $saved['skills'] as &$group ) {
			foreach ( isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array() as $i => $item ) {
				if ( 'JavaScript (ES6+), TypeScript, Node.js, C# (Win32 API)' === $item ) {
					$group['items'][ $i ] = 'JavaScript (ES6+), TypeScript, Node.js, C# (Win32 API, WPF)';
					$changed              = true;
				}
			}
		}
		unset( $group );
	}

	$tools = isset( $saved['tools'] ) && is_array( $saved['tools'] ) ? array_values( $saved['tools'] ) : array();
	$found = false;
	$pin   = false;
	foreach ( $tools as $i => $tool ) {
		$links = isset( $tool['links'] ) && is_array( $tool['links'] ) ? $tool['links'] : array();
		if ( ! empty( $tool['url'] ) ) {
			$links[] = array( 'url' => $tool['url'] );
		}
		foreach ( $links as $link ) {
			$url = isset( $link['url'] ) ? (string) $link['url'] : '';
			if ( false !== stripos( $url, 'lazycatcompanion' ) ) {
				$found = true;
			}
			if ( false === $pin && false !== stripos( $url, 'lazypin' ) ) {
				$pin = $i;
			}
		}
	}

	if ( ! $found ) {
		$first_written = array(
			'name'  => 'LazyPin',
			'links' => array(
				array( 'label' => 'LazyPin', 'url' => '/portfolio/lazypin/' ),
				array( 'label' => 'GitHub', 'url' => 'https://github.com/raisulsohan/LazyPin' ),
			),
			'kind'  => 'Windows 10 & 11 utility · C# & Win32 API',
			'text'  => 'Seamless Always-On-Top pin button directly beside window caption controls.',
		);

		/* == rather than ===: the same keys and values in any order, since a save may reorder them. */
		if ( false !== $pin && $first_written == $tools[ $pin ] ) {
			$tools[ $pin ] = rs_cv_tool_windows_apps();
		} else {
			array_splice(
				$tools,
				false !== $pin ? $pin + 1 : count( $tools ),
				0,
				array(
					array(
						'name'  => 'Lazy Cat Companion',
						'links' => rs_cv_tool_links( 'Lazy Cat Companion', 'lazycatcompanion', 'LazyCatCompanion' ),
						'kind'  => 'Windows 10 & 11 desktop pet · C# & WPF',
						'text'  => 'A code-drawn desktop cat that naps, purrs when petted and leaps to your clicks.',
					),
				)
			);
		}

		$saved['tools'] = $tools;
		$changed        = true;
	}

	return $changed;
}

/**
 * Run rs_cv_apply_lazycat_v1() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_add_lazycat_v1() {
	$flag = 'rs_cv_added_lazycat_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_lazycat_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_add_lazycat_v1', 29 );

/**
 * LazyMotionToolkit and LazyTyper as one entry, the two After Effects
 * animation helpers, so the tools list stays in even rows of two now that
 * it holds twelve tools.
 *
 * @return array
 */
function rs_cv_tool_motion_and_typing() {
	return array(
		'name'  => 'LazyMotionToolkit · LazyTyper',
		'links' => array(
			array( 'label' => 'LazyMotionToolkit', 'url' => '/portfolio/lazymotiontoolkit/' ),
			array( 'label' => 'LazyTyper', 'url' => '/portfolio/lazytyper/' ),
		),
		'kind'  => 'After Effects panels · ExtendScript & expressions',
		'text'  => 'Nine dockable tools for precomps, text boxes, fades, arrows, anchors and grids, and one-click typing rigs that type like a person.',
	);
}

/**
 * Bring LazyTyper into a saved CV, in place.
 *
 * As in rs_cv_apply_lazycat_v1(), only text that still reads exactly as the
 * theme wrote it is changed: the tool count goes from eleven to twelve, and
 * the LazyMotionToolkit entry becomes the two After Effects helpers. A
 * LazyMotionToolkit entry edited by hand keeps the edit, and LazyTyper
 * follows it as an entry of its own.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_lazytyper_v1( &$saved ) {
	$changed = false;

	if ( isset( $saved['stats'] ) && is_array( $saved['stats'] ) ) {
		foreach ( $saved['stats'] as &$stat ) {
			if ( isset( $stat['label'], $stat['value'] ) && 'Open-source tools' === $stat['label'] && '11' === (string) $stat['value'] ) {
				$stat['value'] = '12';
				$changed       = true;
			}
		}
		unset( $stat );
	}

	if ( isset( $saved['highlights'] ) && is_array( $saved['highlights'] ) ) {
		foreach ( $saved['highlights'] as &$highlight ) {
			if ( isset( $highlight['lead'] ) && '11 free open-source tools' === $highlight['lead'] ) {
				$highlight['lead'] = '12 free open-source tools';
				$changed           = true;
			}
		}
		unset( $highlight );
	}

	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as &$job ) {
			foreach ( isset( $job['bullets'] ) && is_array( $job['bullets'] ) ? $job['bullets'] : array() as $i => $bullet ) {
				$new = is_string( $bullet ) ? str_replace( 'Build and maintain eleven free creative and desktop tools;', 'Build and maintain twelve free creative and desktop tools;', $bullet ) : $bullet;
				if ( $new !== $bullet ) {
					$job['bullets'][ $i ] = $new;
					$changed              = true;
				}
			}
		}
		unset( $job );
	}

	$tools  = isset( $saved['tools'] ) && is_array( $saved['tools'] ) ? array_values( $saved['tools'] ) : array();
	$found  = false;
	$motion = false;
	foreach ( $tools as $i => $tool ) {
		$links = isset( $tool['links'] ) && is_array( $tool['links'] ) ? $tool['links'] : array();
		if ( ! empty( $tool['url'] ) ) {
			$links[] = array( 'url' => $tool['url'] );
		}
		foreach ( $links as $link ) {
			$url = isset( $link['url'] ) ? (string) $link['url'] : '';
			if ( false !== stripos( $url, 'lazytyper' ) ) {
				$found = true;
			}
			if ( false === $motion && false !== stripos( $url, 'lazymotiontoolkit' ) ) {
				$motion = $i;
			}
		}
	}

	if ( ! $found ) {
		$first_written = array(
			'name'  => 'LazyMotionToolkit',
			'links' => rs_cv_tool_links( 'LazyMotionToolkit', 'lazymotiontoolkit', 'LazyMotionToolkit' ),
			'kind'  => 'After Effects ScriptUI panel · ExtendScript',
			'text'  => 'Nine dockable tools for precomps, text boxes, fades, arrows, anchors and grids.',
		);

		/* == rather than ===: the same keys and values in any order, since a save may reorder them. */
		if ( false !== $motion && $first_written == $tools[ $motion ] ) {
			$tools[ $motion ] = rs_cv_tool_motion_and_typing();
		} else {
			array_splice(
				$tools,
				false !== $motion ? $motion + 1 : count( $tools ),
				0,
				array(
					array(
						'name'  => 'LazyTyper',
						'links' => rs_cv_tool_links( 'LazyTyper', 'lazytyper', 'LazyTyper' ),
						'kind'  => 'After Effects CEP panel · ExtendScript & expressions',
						'text'  => 'One-click typing rigs that type like a person, with a cursor, pauses, erasing and baking.',
					),
				)
			);
		}

		$saved['tools'] = $tools;
		$changed        = true;
	}

	return $changed;
}

/**
 * Run rs_cv_apply_lazytyper_v1() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_add_lazytyper_v1() {
	$flag = 'rs_cv_added_lazytyper_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_lazytyper_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_add_lazytyper_v1', 30 );

/**
 * KFC Sniper as a selected-work entry: the fan-made spec ad drawn in code.
 *
 * @return array
 */
function rs_cv_kfc_sniper_film() {
	return array(
		'title' => 'KFC Sniper',
		'url'   => '/portfolio/kfc-sniper/',
		'meta'  => 'Spec ad · 2D cel animation in code, 0:30',
		'text'  => 'A fan-made spec ad drawn entirely in HTML5 Canvas with no image files: seven rigged characters, 25 shots from a 26-panel storyboard and music synthesized in code. 16:9 and 4:5 at 60 fps.',
	);
}

/**
 * Add KFC Sniper to a CV that was already saved, once.
 *
 * As in rs_cv_add_lingopie_v1(): a saved CV replaces the defaults whole, so
 * the entry goes into the saved copy too, after Lingopie, or else before the
 * Showreel, or else at the end, unless it is already there.
 */
function rs_cv_add_kfc_sniper_v1() {
	$flag = 'rs_cv_added_kfc_sniper_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) ) {
		$films    = isset( $saved['films'] ) && is_array( $saved['films'] ) ? array_values( $saved['films'] ) : array();
		$found    = false;
		$lingopie = false;
		$showreel = false;

		foreach ( $films as $i => $film ) {
			$url = isset( $film['url'] ) ? (string) $film['url'] : '';
			if ( false !== stripos( $url, 'kfc-sniper' ) ) {
				$found = true;
			}
			if ( false === $lingopie && false !== stripos( $url, 'Lingopie-promo-animation' ) ) {
				$lingopie = $i;
			}
			if ( false === $showreel && isset( $film['title'] ) && 'Showreel' === $film['title'] ) {
				$showreel = $i;
			}
		}

		if ( ! $found ) {
			if ( false !== $lingopie ) {
				$at = $lingopie + 1;
			} elseif ( false !== $showreel ) {
				$at = $showreel;
			} else {
				$at = count( $films );
			}
			array_splice( $films, $at, 0, array( rs_cv_kfc_sniper_film() ) );
			$saved['films'] = $films;

			if ( is_multisite() ) {
				update_site_option( 'rs_cv_shared_data_v1', $saved );
			} elseif ( $page ) {
				update_post_meta( $page->ID, '_rs_cv_data', $saved );
			}

			rs_cv_purge_network_caches();
		}
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_add_kfc_sniper_v1', 31 );

/**
 * Bring lazyFinds into a saved CV, in place.
 *
 * As in rs_cv_apply_lazycat_v1(), only text that still reads exactly as the
 * theme wrote it is changed: the tool count goes from twelve to thirteen,
 * Python joins the code skills, and the two Windows apps become three. A
 * Windows apps entry edited by hand keeps the edit, and lazyFinds follows it
 * as an entry of its own.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_lazyfinds_v1( &$saved ) {
	$changed = false;

	if ( isset( $saved['stats'] ) && is_array( $saved['stats'] ) ) {
		foreach ( $saved['stats'] as &$stat ) {
			if ( isset( $stat['label'], $stat['value'] ) && 'Open-source tools' === $stat['label'] && '12' === (string) $stat['value'] ) {
				$stat['value'] = '13';
				$changed       = true;
			}
		}
		unset( $stat );
	}

	if ( isset( $saved['highlights'] ) && is_array( $saved['highlights'] ) ) {
		foreach ( $saved['highlights'] as &$highlight ) {
			if ( isset( $highlight['lead'] ) && '12 free open-source tools' === $highlight['lead'] ) {
				$highlight['lead'] = '13 free open-source tools';
				$changed           = true;
			}
		}
		unset( $highlight );
	}

	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as &$job ) {
			foreach ( isset( $job['bullets'] ) && is_array( $job['bullets'] ) ? $job['bullets'] : array() as $i => $bullet ) {
				$new = is_string( $bullet ) ? str_replace( 'Build and maintain twelve free creative and desktop tools;', 'Build and maintain thirteen free creative and desktop tools;', $bullet ) : $bullet;
				if ( $new !== $bullet ) {
					$job['bullets'][ $i ] = $new;
					$changed              = true;
				}
			}
		}
		unset( $job );
	}

	if ( isset( $saved['skills'] ) && is_array( $saved['skills'] ) ) {
		foreach ( $saved['skills'] as &$group ) {
			foreach ( isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array() as $i => $item ) {
				if ( 'JavaScript (ES6+), TypeScript, Node.js, C# (Win32 API, WPF)' === $item ) {
					$group['items'][ $i ] = 'JavaScript (ES6+), TypeScript, Node.js, Python, C# (Win32 API, WPF)';
					$changed              = true;
				}
			}
		}
		unset( $group );
	}

	$tools = isset( $saved['tools'] ) && is_array( $saved['tools'] ) ? array_values( $saved['tools'] ) : array();
	$found = false;
	$apps  = false;
	foreach ( $tools as $i => $tool ) {
		$links = isset( $tool['links'] ) && is_array( $tool['links'] ) ? $tool['links'] : array();
		if ( ! empty( $tool['url'] ) ) {
			$links[] = array( 'url' => $tool['url'] );
		}
		foreach ( $links as $link ) {
			$url = isset( $link['url'] ) ? (string) $link['url'] : '';
			if ( false !== stripos( $url, 'lazyfinds' ) ) {
				$found = true;
			}
			if ( false !== stripos( $url, 'lazycatcompanion' ) || ( false === $apps && false !== stripos( $url, 'lazypin' ) ) ) {
				$apps = $i;
			}
		}
	}

	if ( ! $found ) {
		$first_written = array(
			'name'  => 'LazyPin · Lazy Cat Companion',
			'links' => array(
				array( 'label' => 'LazyPin', 'url' => '/portfolio/lazypin/' ),
				array( 'label' => 'Lazy Cat Companion', 'url' => '/portfolio/lazycatcompanion/' ),
			),
			'kind'  => 'Windows 10 & 11 apps · C#, Win32 API & WPF',
			'text'  => 'An Always-On-Top pin beside window caption buttons, and a code-drawn desktop cat that naps, purrs and leaps to your clicks.',
		);

		/* == rather than ===: the same keys and values in any order, since a save may reorder them. */
		if ( false !== $apps && $first_written == $tools[ $apps ] ) {
			$tools[ $apps ] = rs_cv_tool_windows_apps();
		} else {
			array_splice(
				$tools,
				false !== $apps ? $apps + 1 : count( $tools ),
				0,
				array(
					array(
						'name'  => 'lazyFinds',
						'links' => rs_cv_tool_links( 'lazyFinds', 'lazyfinds', 'lazyFinds' ),
						'kind'  => 'Windows 10 & 11 app · Python, EmbeddingGemma 2 & llama.cpp',
						'text'  => 'Finds files by what is inside them, in English and Bengali, all on the PC.',
					),
				)
			);
		}

		$saved['tools'] = $tools;
		$changed        = true;
	}

	return $changed;
}

/**
 * Run rs_cv_apply_lazyfinds_v1() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_add_lazyfinds_v1() {
	$flag = 'rs_cv_added_lazyfinds_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_lazyfinds_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_add_lazyfinds_v1', 32 );

/**
 * Showreel 2026 in the selected work: the reel's own page at /showreel.
 *
 * @return array
 */
function rs_cv_showreel_film() {
	return array(
		'title' => 'Showreel 2026',
		'url'   => rs_showreel_url(),
		'meta'  => 'Motion design & animation reel, 1:00',
		'text'  => '24 works in 60 seconds, cut on every beat to an original score: documentary and explainer animation, maps, 3D, character and UI motion. Delivered in 16:9 and 4:5.',
	);
}

/**
 * Point a saved CV at Showreel 2026, in place.
 *
 * The link and the selected-work entry opened the old reel on YouTube. As in
 * rs_cv_apply_lazyfinds_v1(), only text that still reads exactly as the
 * theme wrote it is changed (the entry's meta and text in either of the two
 * forms the theme used), and only in a link or entry that still opens the
 * old reel; one pointed elsewhere by hand keeps the edit.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_showreel_2026_v1( &$saved ) {
	$changed = false;
	$old_url = 'https://youtu.be/Hdq8STf5beQ';
	$new     = rs_cv_showreel_film();

	if ( isset( $saved['links'] ) && is_array( $saved['links'] ) ) {
		foreach ( $saved['links'] as &$link ) {
			if ( ! isset( $link['url'] ) || $old_url !== $link['url'] ) {
				continue;
			}
			$link['url'] = $new['url'];
			if ( isset( $link['label'] ) && 'Showreel on YouTube' === $link['label'] ) {
				$link['label'] = 'Showreel 2026';
			}
			$changed = true;
		}
		unset( $link );
	}

	if ( isset( $saved['films'] ) && is_array( $saved['films'] ) ) {
		foreach ( $saved['films'] as &$film ) {
			if ( ! isset( $film['url'] ) || $old_url !== $film['url'] ) {
				continue;
			}
			$film['url'] = $new['url'];
			if ( isset( $film['title'] ) && 'Showreel' === $film['title'] ) {
				$film['title'] = $new['title'];
			}
			if ( isset( $film['meta'] ) && in_array( $film['meta'], array( 'Motion design · 2D animation · SaaS product video', 'Motion design, 2D animation and SaaS product video' ), true ) ) {
				$film['meta'] = $new['meta'];
			}
			if ( ! isset( $film['text'] ) || in_array( $film['text'], array( 'A short reel of selected motion design, 2D animation and SaaS product work.', '' ), true ) ) {
				$film['text'] = $new['text'];
			}
			$changed = true;
		}
		unset( $film );
	}

	return $changed;
}

/**
 * Run rs_cv_apply_showreel_2026_v1() on the saved CV, once. A CV that was
 * never saved shows the defaults, which already carry it.
 */
function rs_cv_showreel_2026_v1() {
	$flag = 'rs_cv_showreel_2026_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_showreel_2026_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_showreel_2026_v1', 33 );

/**
 * The Instagram Reels link in the contact list.
 *
 * @return array
 */
function rs_cv_instagram_link() {
	return array( 'label' => '@lettertosohan', 'url' => 'https://www.instagram.com/lettertosohan/reels/' );
}

/**
 * The CV's lines about the two documentary channels, and the lines tightened
 * with them (October 2026).
 *
 * Nomolos and Bichitro Biggan publish new episodes and Shorts all the time,
 * so the CV names each channel and its subject, never single films or
 * topics, which would soon read as the whole output. Kept in one place for
 * the defaults and the migrations (rs_cv_apply_channels_v1() and _v2()).
 *
 * @param string $key Which line.
 * @return string|array A line, or for 'channels_highlight' a highlight.
 */
function rs_cv_channels_text( $key ) {
	$texts = array(
		'profile'             => 'Motion designer and 2D animator with 10+ years of story-led work for international development, technology and media teams, including UNICEF, USAID, GIZ, UNDP, the World Bank and WHO. I run two animated documentary channels, Nomolos and Bichitro Biggan, from research and script to final sound, and build free production tools for Adobe, Figma, Chrome and Windows. I pair hands-on craft with production leadership: clear storyboards, fast feedback loops and on-time delivery.',
		'tools_highlight'     => 'for Windows, Adobe CC, Figma and Chrome, alongside 1,400+ GitHub contributions in the last six months.',
		'channels_highlight'  => array( 'lead' => '30+ documentary episodes and Shorts', 'text' => 'on Nomolos and Bichitro Biggan, each one researched, written, illustrated, animated and sound-designed solo.' ),
		'nomolos_bullet'      => 'Run **Nomolos** ([youtube.com/@nomolosfiles](https://www.youtube.com/@nomolosfiles)), an animated documentary channel on history\'s greatest backfires; research, write, illustrate, animate and sound-design every episode, and cut each one into Shorts and [Instagram Reels](https://www.instagram.com/lettertosohan/reels/).',
		'biggan_bullet'       => 'Write and animate **Bichitro Biggan** ([youtube.com/@Bichitrobiggan](https://www.youtube.com/@Bichitrobiggan)), a science channel in Bengali and English that turns new research into animated stories.',
		'think_school_bullet' => 'Edited and animated 20+ educational videos on Bangladesh\'s science, history and culture, and handled their storyboards and YouTube SEO.',
		'nomolos_film'        => 'History\'s greatest backfires, one decision per episode. Research, script, illustration, animation and sound design, all made solo.',
	);

	return isset( $texts[ $key ] ) ? $texts[ $key ] : '';
}

/**
 * Bring a saved CV up to the October 2026 text, in place.
 *
 * As in rs_cv_apply_showreel_2026_v1(), only text that still reads exactly
 * as the theme wrote it is changed; anything edited by hand keeps the edit.
 * The two channel bullets, the Nomolos card, the profile, the documentary
 * stat and highlight, the GitHub figure and the Think School bullets are
 * rewritten; the HSC/SSC entry goes; the Instagram Reels link is added
 * before the showreel if no Instagram link is there yet.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_channels_v1( &$saved ) {
	$changed = false;

	if ( isset( $saved['profile'] ) && 'Motion designer and 2D animator with 10+ years of experience on story-led work for international development, technology and editorial teams. Selected clients include UNDP, UNICEF, GIZ, USAID, the World Bank and WHO. Alongside client work, I build free tools for Adobe, Figma, Chrome and Windows, and direct animated documentaries from script to final sound. I pair hands-on craft with production leadership, carrying projects from the first storyboard to delivery and improving the workflow for the next one.' === $saved['profile'] ) {
		$saved['profile'] = rs_cv_channels_text( 'profile' );
		$changed          = true;
	}

	if ( isset( $saved['stats'] ) && is_array( $saved['stats'] ) ) {
		foreach ( $saved['stats'] as &$stat ) {
			if ( isset( $stat['label'], $stat['value'] ) && 'Documentary films' === $stat['label'] && '3' === $stat['value'] ) {
				$stat    = array( 'label' => 'Documentary channels', 'value' => '2' );
				$changed = true;
			}
		}
		unset( $stat );
	}

	if ( isset( $saved['highlights'] ) && is_array( $saved['highlights'] ) ) {
		foreach ( $saved['highlights'] as &$highlight ) {
			if ( ! isset( $highlight['lead'], $highlight['text'] ) ) {
				continue;
			}
			if ( '13 free open-source tools' === $highlight['lead'] && 'for Windows, Adobe CC, Figma and Chrome, alongside 1,100+ GitHub contributions in the past year.' === $highlight['text'] ) {
				$highlight['text'] = rs_cv_channels_text( 'tools_highlight' );
				$changed           = true;
			} elseif ( '3 animated documentaries' === $highlight['lead'] && 'written, illustrated, animated and sound-designed for Nomolos and Bichitro Biggan.' === $highlight['text'] ) {
				$highlight = rs_cv_channels_text( 'channels_highlight' );
				$changed   = true;
			}
		}
		unset( $highlight );
	}

	$bullets = array(
		'Created **Nomolos** ([youtube.com/@nomolosfiles](https://www.youtube.com/@nomolosfiles)); wrote, illustrated, animated and sound-designed **Prohibition** (9:40) and **Cobra Effect** (8:49, 23 scenes).' => rs_cv_channels_text( 'nomolos_bullet' ),
		'Write and animate science stories for **Bichitro Biggan**; created **Consciousness** (4:08) with nine hand-drawn scenes, 3D parallax and volumetric lighting.' => rs_cv_channels_text( 'biggan_bullet' ),
	);
	$think_school = array(
		'Edited and animated 20+ educational videos on Bangladesh\'s science, history and culture.',
		'Also handled storyboarding and YouTube SEO for the series.',
	);
	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as &$job ) {
			if ( ! isset( $job['bullets'] ) || ! is_array( $job['bullets'] ) ) {
				continue;
			}
			if ( $think_school === $job['bullets'] ) {
				$job['bullets'] = array( rs_cv_channels_text( 'think_school_bullet' ) );
				$changed        = true;
				continue;
			}
			foreach ( $job['bullets'] as &$line ) {
				if ( is_string( $line ) && isset( $bullets[ $line ] ) ) {
					$line    = $bullets[ $line ];
					$changed = true;
				}
			}
			unset( $line );
		}
		unset( $job );
	}

	if ( isset( $saved['education'] ) && is_array( $saved['education'] ) ) {
		$before             = count( $saved['education'] );
		$saved['education'] = array_values(
			array_filter(
				$saved['education'],
				function ( $entry ) {
					return ! ( is_array( $entry ) && isset( $entry['lead'], $entry['text'] ) && 'HSC, Science (2007) · SSC, Science' === $entry['lead'] && 'Motijheel Model High School & College (2005)' === $entry['text'] );
				}
			)
		);
		$changed = $changed || count( $saved['education'] ) !== $before;
	}

	if ( isset( $saved['films'] ) && is_array( $saved['films'] ) ) {
		foreach ( $saved['films'] as &$film ) {
			if ( isset( $film['text'] ) && 'Two films about history\'s backfires: **Prohibition** (9:40) and **Cobra Effect** (8:49). Script, illustration, animation and sound design, all created solo.' === $film['text'] ) {
				$film['text'] = rs_cv_channels_text( 'nomolos_film' );
				$changed      = true;
			}
		}
		unset( $film );
	}

	if ( isset( $saved['links'] ) && is_array( $saved['links'] ) ) {
		$has_instagram = false;
		$showreel_at   = count( $saved['links'] );
		foreach ( $saved['links'] as $index => $link ) {
			$url = isset( $link['url'] ) ? (string) $link['url'] : '';
			if ( false !== stripos( $url, 'instagram.com' ) ) {
				$has_instagram = true;
			}
			if ( false !== stripos( $url, 'showreel' ) ) {
				$showreel_at = min( $showreel_at, $index );
			}
		}
		if ( ! $has_instagram ) {
			array_splice( $saved['links'], $showreel_at, 0, array( rs_cv_instagram_link() ) );
			$changed = true;
		}
	}

	return $changed;
}

/**
 * Run rs_cv_apply_channels_v1() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_channels_v1() {
	$flag = 'rs_cv_channels_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_channels_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_channels_v1', 34 );

/**
 * Take the named episodes and subjects out of a saved CV's channel lines,
 * in place (9.1.2).
 *
 * The 9.1.1 text named Prohibition, Pearl Harbor and three science
 * subjects, which read as the whole output of channels that keep growing,
 * and counted exactly 30 uploads. Only text still exactly as 9.1.1 wrote
 * it is changed; anything edited by hand keeps the edit.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_channels_v2( &$saved ) {
	$changed = false;
	$lines   = array(
		'Run **Nomolos** ([youtube.com/@nomolosfiles](https://www.youtube.com/@nomolosfiles)), an animated documentary channel on history\'s greatest backfires, from Prohibition to Pearl Harbor; research, write, illustrate, animate and sound-design every episode, and cut each one into Shorts and [Instagram Reels](https://www.instagram.com/lettertosohan/reels/).' => rs_cv_channels_text( 'nomolos_bullet' ),
		'Write and animate **Bichitro Biggan** ([youtube.com/@Bichitrobiggan](https://www.youtube.com/@Bichitrobiggan)), a science channel in Bengali and English that explains new research, from prime editing to consciousness and mirror bacteria.' => rs_cv_channels_text( 'biggan_bullet' ),
	);

	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as &$job ) {
			if ( ! isset( $job['bullets'] ) || ! is_array( $job['bullets'] ) ) {
				continue;
			}
			foreach ( $job['bullets'] as &$line ) {
				if ( is_string( $line ) && isset( $lines[ $line ] ) ) {
					$line    = $lines[ $line ];
					$changed = true;
				}
			}
			unset( $line );
		}
		unset( $job );
	}

	if ( isset( $saved['films'] ) && is_array( $saved['films'] ) ) {
		foreach ( $saved['films'] as &$film ) {
			if ( isset( $film['text'] ) && 'History\'s greatest backfires, one decision per episode, from **Prohibition** to **Pearl Harbor**. Research, script, illustration, animation and sound design, all made solo.' === $film['text'] ) {
				$film['text'] = rs_cv_channels_text( 'nomolos_film' );
				$changed      = true;
			}
		}
		unset( $film );
	}

	if ( isset( $saved['highlights'] ) && is_array( $saved['highlights'] ) ) {
		$highlight_new = rs_cv_channels_text( 'channels_highlight' );
		foreach ( $saved['highlights'] as &$highlight ) {
			if ( isset( $highlight['lead'], $highlight['text'] ) && '30 documentary episodes and Shorts' === $highlight['lead'] && $highlight_new['text'] === $highlight['text'] ) {
				$highlight['lead'] = $highlight_new['lead'];
				$changed           = true;
			}
		}
		unset( $highlight );
	}

	return $changed;
}

/**
 * Run rs_cv_apply_channels_v2() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_channels_v2() {
	$flag = 'rs_cv_channels_v2';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_channels_v2( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_channels_v2', 35 );

/**
 * The map animation demos in the selected work. The page keeps adding
 * styles, so the card names the kinds of map, not single demos or a count.
 *
 * @return array
 */
function rs_cv_map_animation_film() {
	return array(
		'title' => 'Map Animation',
		'url'   => '/map-animation-demo/',
		'meta'  => 'Documentary & explainer maps',
		'text'  => 'Every map a story in motion: explainer, documentary, true-crime, war-front and 3D satellite styles, each with voice-over, in 16:9 and 4:5. Play them all in the browser.',
	);
}

/**
 * Put Showreel 2026 first in a saved CV's selected work and the map
 * animation demos where Consciousness was, in place (9.1.4).
 *
 * The Consciousness entry is found by the link the theme gave it, so an
 * entry pointed elsewhere by hand stays; the reel is found by its link to
 * the showreel page and moved to the front.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_selected_work_v1( &$saved ) {
	if ( ! isset( $saved['films'] ) || ! is_array( $saved['films'] ) ) {
		return false;
	}

	$changed  = false;
	$has_maps = false;
	foreach ( $saved['films'] as $film ) {
		if ( isset( $film['url'] ) && false !== strpos( (string) $film['url'], 'map-animation-demo' ) ) {
			$has_maps = true;
		}
	}

	foreach ( $saved['films'] as $index => $film ) {
		if ( isset( $film['url'] ) && 'https://raisulsohan.github.io/Consciousness-animation/' === $film['url'] ) {
			if ( $has_maps ) {
				unset( $saved['films'][ $index ] );
			} else {
				$saved['films'][ $index ] = rs_cv_map_animation_film();
				$has_maps                 = true;
			}
			$changed = true;
		}
	}
	$saved['films'] = array_values( $saved['films'] );

	foreach ( $saved['films'] as $index => $film ) {
		if ( isset( $film['url'] ) && false !== stripos( (string) $film['url'], 'showreel' ) ) {
			if ( $index > 0 ) {
				array_splice( $saved['films'], $index, 1 );
				array_unshift( $saved['films'], $film );
				$changed = true;
			}
			break;
		}
	}

	return $changed;
}

/**
 * Run rs_cv_apply_selected_work_v1() on the saved CV, once. A CV that was
 * never saved shows the defaults, which already carry it.
 */
function rs_cv_selected_work_v1() {
	$flag = 'rs_cv_selected_work_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_selected_work_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_selected_work_v1', 36 );

/**
 * LazyMapLayers in the selected work, the tool behind the map animation
 * card beside it. No counts: the panel keeps growing.
 *
 * @return array
 */
function rs_cv_lazymaplayers_work() {
	return array(
		'title' => 'LazyMapLayers',
		'url'   => '/portfolio/lazymaplayers/',
		'meta'  => 'Open-source tool · After Effects panel',
		'text'  => 'A free After Effects panel for frame-exact map animation, from the globe down to any street: real camera keyframes, routes, labels in every script and data maps, even offline.',
	);
}

/**
 * Put LazyMapLayers where LazyEditMirror was in a saved CV's selected work,
 * in place (9.1.5). The LazyEditMirror card is found by its link; the tool
 * itself stays in the Open-source tools row.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_selected_work_v2( &$saved ) {
	if ( ! isset( $saved['films'] ) || ! is_array( $saved['films'] ) ) {
		return false;
	}

	foreach ( $saved['films'] as $film ) {
		if ( isset( $film['url'] ) && false !== stripos( (string) $film['url'], 'lazymaplayers' ) ) {
			return false;
		}
	}

	foreach ( $saved['films'] as $index => $film ) {
		if ( isset( $film['url'] ) && false !== stripos( (string) $film['url'], 'lazyeditmirror' ) ) {
			$saved['films'][ $index ] = rs_cv_lazymaplayers_work();
			return true;
		}
	}

	return false;
}

/**
 * Run rs_cv_apply_selected_work_v2() on the saved CV, once. A CV that was
 * never saved shows the defaults, which already carry it.
 */
function rs_cv_selected_work_v2() {
	$flag = 'rs_cv_selected_work_v2';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_selected_work_v2( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_selected_work_v2', 37 );

/**
 * The school entries of the education row (9.5.1; no years since 9.5.2,
 * HSC at Bangladesh Open University since 9.5.3): the CV names the
 * education up to HSC, not the B.S.S. (Hons.).
 *
 * @return array
 */
function rs_cv_school_education() {
	return array(
		array( 'lead' => 'HSC, Science', 'text' => 'Bangladesh Open University' ),
		array( 'lead' => 'SSC, Science', 'text' => 'Motijheel Model High School & College, Dhaka' ),
	);
}

/**
 * Bring a saved CV's education row to HSC and SSC, in place (9.5.1). The
 * B.S.S. (Hons.) entry goes, found by its qualification; the HSC and SSC
 * entries go first unless an HSC entry is already there. Other entries,
 * such as Continuing education, keep their text and order.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_education_hsc_v1( &$saved ) {
	if ( ! isset( $saved['education'] ) || ! is_array( $saved['education'] ) ) {
		return false;
	}

	$changed = false;
	$has_hsc = false;
	$kept    = array();
	foreach ( $saved['education'] as $entry ) {
		$lead = ( is_array( $entry ) && isset( $entry['lead'] ) ) ? (string) $entry['lead'] : '';
		if ( 0 === stripos( $lead, 'B.S.S.' ) ) {
			$changed = true;
			continue;
		}
		if ( 0 === stripos( $lead, 'HSC' ) ) {
			$has_hsc = true;
		}
		$kept[] = $entry;
	}

	if ( ! $has_hsc ) {
		$kept    = array_merge( rs_cv_school_education(), $kept );
		$changed = true;
	}

	if ( $changed ) {
		$saved['education'] = $kept;
	}

	return $changed;
}

/**
 * Run rs_cv_apply_education_hsc_v1() on the saved CV, once. A CV that was
 * never saved shows the defaults, which already carry it.
 */
function rs_cv_education_hsc_v1() {
	$flag = 'rs_cv_education_hsc_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_education_hsc_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_education_hsc_v1', 38 );

/**
 * Take the years off the school entries that 9.5.1 wrote to a saved CV
 * (9.5.2). Only text still exactly as 9.5.1 wrote it is changed.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_education_hsc_v2( &$saved ) {
	if ( ! isset( $saved['education'] ) || ! is_array( $saved['education'] ) ) {
		return false;
	}

	$old = array(
		'Motijheel Model High School & College, Dhaka · 2007' => 'Motijheel Model High School & College, Dhaka',
		'Motijheel Model High School & College, Dhaka · 2005' => 'Motijheel Model High School & College, Dhaka',
	);

	$changed = false;
	foreach ( $saved['education'] as &$entry ) {
		if ( is_array( $entry ) && isset( $entry['text'] ) && is_string( $entry['text'] ) && isset( $old[ $entry['text'] ] ) ) {
			$entry['text'] = $old[ $entry['text'] ];
			$changed       = true;
		}
	}
	unset( $entry );

	return $changed;
}

/**
 * Run rs_cv_apply_education_hsc_v2() on the saved CV, once, after the 9.5.1
 * migration.
 */
function rs_cv_education_hsc_v2() {
	$flag = 'rs_cv_education_hsc_v2';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_education_hsc_v2( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_education_hsc_v2', 39 );

/**
 * Put Bangladesh Open University as the HSC school in a saved CV (9.5.3).
 * Only the HSC text that 9.5.1 or 9.5.2 wrote is changed.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_education_hsc_v3( &$saved ) {
	if ( ! isset( $saved['education'] ) || ! is_array( $saved['education'] ) ) {
		return false;
	}

	$old = array(
		'Motijheel Model High School & College, Dhaka',
		'Motijheel Model High School & College, Dhaka · 2007',
	);

	$changed = false;
	foreach ( $saved['education'] as &$entry ) {
		if ( is_array( $entry ) && isset( $entry['lead'], $entry['text'] ) && 'HSC, Science' === $entry['lead'] && in_array( $entry['text'], $old, true ) ) {
			$entry['text'] = 'Bangladesh Open University';
			$changed       = true;
		}
	}
	unset( $entry );

	return $changed;
}

/**
 * Run rs_cv_apply_education_hsc_v3() on the saved CV, once, after the 9.5.1
 * and 9.5.2 migrations.
 */
function rs_cv_education_hsc_v3() {
	$flag = 'rs_cv_education_hsc_v3';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_education_hsc_v3( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_education_hsc_v3', 40 );

/**
 * Put the December 2026 CV (Raisul_Sohan_CV_2026.pdf) into a saved CV,
 * once (9.15.0).
 *
 * Unlike the updates above, this one replaces the text whole: the new CV
 * is a rewrite, and the page must say what the PDF says. Every content key
 * of rs_cv_2026_content() takes the new text; contact details (name, mail,
 * phone, WhatsApp) stay as saved. A label still at the text this theme
 * first wrote takes the new one; a label edited by hand keeps the edit. A
 * PDF chosen from the Media Library is let go, so the button downloads the
 * 2026 PDF bundled with the theme.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_2026_v1( &$saved ) {
	$before = $saved;

	foreach ( rs_cv_2026_content() as $key => $value ) {
		$saved[ $key ] = $value;
	}

	$old_labels = array(
		'selected_work'     => 'Selected work',
		'showcase_title'    => 'Stories, motion & tools',
		'showcase_intro'    => 'A few projects that show how I combine visual craft, storytelling and creative technology.',
		'view_project'      => 'View project',
		'website'           => 'Website',
		'open_source_tools' => 'Open-source tools',
	);
	$new_labels = rs_cv_default_labels();
	if ( isset( $saved['labels'] ) && is_array( $saved['labels'] ) ) {
		foreach ( $old_labels as $key => $old ) {
			if ( isset( $saved['labels'][ $key ] ) && $old === $saved['labels'][ $key ] ) {
				$saved['labels'][ $key ] = $new_labels[ $key ];
			}
		}
	}

	$saved['pdf_attachment_id']      = 0;
	$saved['pdf_attachment_blog_id'] = 0;

	return $before !== $saved;
}

/**
 * Run rs_cv_apply_2026_v1() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_2026_v1() {
	$flag = 'rs_cv_2026_v1';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_2026_v1( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_2026_v1', 41 );

/**
 * The CV of 15 December 2026, once (9.16.0): the AppaVision Media line in
 * the freelance position, and the References row becomes Referees, with
 * Dr Hossain (no contact details on the page) and Suly Sanyang.
 *
 * Only text this theme wrote is changed: the old freelance bullet where it
 * is still word for word, the "available on request" note, the heading
 * while it still says "References", and the referees while none are saved.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_2026_v2( &$saved ) {
	$before  = $saved;
	$content = rs_cv_2026_content();

	$old_bullet = 'Make weekly social media reels for skincare and beauty brands (Divaniz, K-Beauty Mart), and football drill reels for an international client.';
	$new_bullet = $content['experience'][0]['bullets'][1];
	if ( isset( $saved['experience'] ) && is_array( $saved['experience'] ) ) {
		foreach ( $saved['experience'] as $i => $job ) {
			if ( empty( $job['bullets'] ) || ! is_array( $job['bullets'] ) ) {
				continue;
			}
			foreach ( $job['bullets'] as $j => $bullet ) {
				if ( $old_bullet === $bullet ) {
					$saved['experience'][ $i ]['bullets'][ $j ] = $new_bullet;
				}
			}
		}
	}

	if ( empty( $saved['referees'] ) ) {
		$saved['referees'] = $content['referees'];
	}
	if ( isset( $saved['references'] ) && 'References available on request.' === $saved['references'] ) {
		$saved['references'] = $content['references'];
	}
	if ( isset( $saved['labels']['references'] ) && 'References' === $saved['labels']['references'] ) {
		$saved['labels']['references'] = 'Referees';
	}

	return $before !== $saved;
}

/**
 * Run rs_cv_apply_2026_v2() on the saved CV, once. A CV that was never
 * saved shows the defaults, which already carry it.
 */
function rs_cv_2026_v2() {
	$flag = 'rs_cv_2026_v2';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_2026_v2( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_2026_v2', 42 );

/**
 * Bichitro Biggan is a Bengali and English platform now (9.16.1): the
 * freelance bullet that called it a Bengali one takes the new words, once,
 * wherever a saved CV still has the old line word for word.
 */
function rs_cv_2026_v3() {
	$flag = 'rs_cv_2026_v3';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_2026_v3( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_2026_v3', 43 );

/**
 * The line under the bio drops its last sentence (9.16.2): a saved CV that
 * still has the line word for word takes the shorter one, once.
 */
function rs_cv_2026_v4() {
	$flag = 'rs_cv_2026_v4';
	if ( get_site_option( $flag ) ) {
		return;
	}

	$page  = null;
	$saved = false;
	if ( is_multisite() ) {
		$saved = rs_cv_saved_data();
	} else {
		$page  = get_page_by_path( 'cv', OBJECT, 'page' );
		$saved = $page ? get_post_meta( $page->ID, '_rs_cv_data', true ) : false;
	}

	if ( is_array( $saved ) && rs_cv_apply_2026_v4( $saved ) ) {
		if ( is_multisite() ) {
			update_site_option( 'rs_cv_shared_data_v1', $saved );
		} elseif ( $page ) {
			update_post_meta( $page->ID, '_rs_cv_data', $saved );
		}

		rs_cv_purge_network_caches();
	}

	update_site_option( $flag, 1 );
}
add_action( 'init', 'rs_cv_2026_v4', 44 );

/**
 * The change rs_cv_2026_v4() makes, on saved CV data.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_2026_v4( &$saved ) {
	$old = 'Seeking a full-time motion design role in Australia and ready to relocate. Will need employer visa sponsorship.';
	if ( isset( $saved['seeking'] ) && $old === $saved['seeking'] ) {
		$saved['seeking'] = rs_cv_2026_content()['seeking'];
		return true;
	}
	return false;
}

/**
 * The change rs_cv_2026_v3() makes, on saved CV data.
 *
 * @param array $saved Saved CV data, changed in place.
 * @return bool Whether anything changed.
 */
function rs_cv_apply_2026_v3( &$saved ) {
	$changed = false;
	if ( empty( $saved['experience'] ) || ! is_array( $saved['experience'] ) ) {
		return false;
	}
	foreach ( $saved['experience'] as $i => $job ) {
		if ( empty( $job['bullets'] ) || ! is_array( $job['bullets'] ) ) {
			continue;
		}
		foreach ( $job['bullets'] as $j => $bullet ) {
			if ( is_string( $bullet ) && false !== strpos( $bullet, 'a Bengali science communication platform' ) ) {
				$saved['experience'][ $i ]['bullets'][ $j ] = str_replace( 'a Bengali science communication platform', 'a Bengali and English dual-language science communication platform', $bullet );
				$changed = true;
			}
		}
	}
	return $changed;
}
