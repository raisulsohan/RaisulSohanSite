# Raisul Sohan (Custom WordPress Theme)

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b.svg?logo=wordpress&logoColor=white)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg?logo=php&logoColor=white)](https://php.net)
[![Version](https://img.shields.io/badge/Version-10.0.1-0080ff.svg)](style.css)
[![Zero-Plugin Architecture](https://img.shields.io/badge/Plugins-0%20(Built--in)-success.svg)](#how-it-works)
[![Responsive](https://img.shields.io/badge/Responsive-Mobile%20%26%20Desktop-brightgreen.svg)](#how-it-works)

A beautifully crafted, bespoke WordPress theme designed and built by Raisul Sohan exclusively for his personal writings, with creativity and a focus on an immersive reading experience. It features lightning-fast AJAX navigation, a distraction-free reading modal, native SEO, and a completely plugin-less architecture.

---

## What's new in 10.0

**The work is the front page.**

- **10.0.1: WordPress's own bar on the home page.** The home page is made without `wp_head()` and `wp_footer()`, which print the bar elsewhere, so whoever manages the log lost it there when signed in. It is now printed by hand (`rs_work_log_manage_top()`), what stays in sight stands under it, and it steps aside for the player. A visitor, and `?visitor=1`, get none of it.
- **10.0.0: The Work Log is the home page, and everything else has its own address.** `raisulsohan.com/` opens on the work: who made it on the left (portrait, *Hire me*, *Get a free demo*, *Showreel*, the kinds as filters, the links to the writing, the tools and the CV), and on the right the calendar of the days work went up with every piece under it, newest first, a month at a time. There is one home for both editions, in English only, in a column of at most 1120 px, light or dark like the rest of the site.
  - **The list.** The newest piece is wide, the others stand in two even columns; 31 show, and a button brings the rest. A day in the calendar leads to its pieces, and choosing a kind fades the days without one. The Editor view and the List / Editor switch are gone. The pop-up player, the silent preview, addresses with a piece (`/#hormuz`, `/#map-showreel/3`) and the controls for whoever manages the log work as before.
  - **"Hire me" and "Get a free demo", two buttons in four places.** Always in sight on the left (on a phone, in a bar at the foot of the screen); in a card between the pieces, after seven and then every twelve, with a line that follows the chosen kind (*Need a map like these?*); under a playing piece (*Want one like this?*); and at the end. Each opens a window with WhatsApp and Email and a message already begun, naming the piece that is playing. The number is the CV's WhatsApp link, the address the theme's email (`rs_hire_contacts()`).
  - **The writing is at `/writing/`** (and `/en/writing/`): the same list, with the featured story, the shelf, *You were reading* and its pages at `/writing/page/2/`. Every story keeps its address.
  - **Old addresses lead to the new ones** (301): `/work/`, `/en/work/` and `/en/` to `/`, with a piece's `#id` and any `?query` kept; `/page/2/` to `/writing/page/2/` on each edition.
  - **One header on every page.** The name, then *Work*, *Writing*, *Tools*, *CV*, then search, light/dark, the email and the other language by its own name. The row of subjects shows only with the writing, and its first link leads to the list. About, Facebook and LinkedIn moved to the footer.
  - **For search engines.** The home page has its own title, description, share picture and `WebSite` / `Person` data; the list of writing is a `Blog` at `/writing/`, paired across the editions, in both sitemaps and first in every story's breadcrumb. The installed app opens on the writing and stays the same app.

## What's new in 9.17

**The Work Log's calendar names its years.**

- **9.17.0: The recent months stand under their year.** The day-by-day rows gave only the month, so December 2026 looked as if it belonged to no year, next to the older rows that start with 2024, 2023 and so on. Each year now stands over its own months, in Bengali digits on the Bengali edition, and from January the new year gets its own heading above the last one.

## What's new in 9.16

**The CV of 15 December 2026.**

- **9.16.0: Referees, and AppaVision Media.** The freelance position's second line now names the football drill reels edited for AppaVision Media (USA) in 2026. *References* becomes *Referees*, with two entries side by side (one over the other on phones): Dr Tanvir Hossain (title and how we work together, but no email or phone on the page) and Sulayman (Suly) Sanyang, Founder of AppaVision Media, with his email. The bundled PDF is the new `Raisul_Sohan_CV_2026.pdf`, with Dr Hossain's contact line replaced by "Contact details: available on request", as before. `rs_cv_2026_v2()` puts this into the saved CV once; the dashboard editor has a *Referee* list. Both editions read the same CV, so `/cv/` and `/en/cv/` change together.
- **9.16.1: Bichitro Biggan in two languages.** The freelance position calls Bichitro Biggan "a Bengali and English dual-language science communication platform", as the new copy of the PDF does; the bundled PDF is that copy, with Dr Hossain's contact line replaced as before. `rs_cv_2026_v3()` changes the line in the saved CV once.
- **9.16.2: The line under the bio ends at "ready to relocate".** The sentence about visa sponsorship goes from the page and from the bundled PDF, the new copy of the 2026 CV with Dr Hossain's contact line replaced as before. `rs_cv_2026_v4()` shortens the saved line once.

## What's new in 9.15

**The CV of December 2026.**

- **9.15.0: /cv/ says what the new PDF says.** The page takes its text from `Raisul_Sohan_CV_2026.pdf`: Motion Designer · 2D & 3D Animator, the new profile and six figures, a line under the bio about the full-time role in Australia with visa sponsorship, a *What I make* row with the nine kinds of motion work and their examples, *Watch my work* (Showreel 2026, 3D Showreel 2026, the Map Animation Showreel and the work page) in place of the selected work, the rewritten experience, a *Clients and organisations* row and the six tool entries. Nomolos and FumbledFiles are named as Raisul's own channels; Bichitro Biggan as Dr Tanvir Hossain's platform, for which Raisul makes the videos and the website. The highlights and skills rows go, as the PDF has neither. *References* says they are available on request: the referee's email and phone are not on the page, and the bundled PDF (`assets/cv/Raisul_Sohan_CV.pdf`, downloaded as `Raisul_Sohan_CV_2026.pdf`) is the 2026 PDF with that one line replaced the same way. The Google Drive button is hidden until the Drive file holds the new PDF. `rs_cv_2026_v1()` puts the new text into the saved CV once; the dashboard editor has fields for the new rows.
- **9.15.1: The six figures share one line.** Each figure sits above its label, so a label that wrapped to two lines lifted its figure; every cell now starts at the top, and the labels hang below the figures.

## What's new in 9.14

**Upright work gets a tall frame.**

- **9.14.0: A 9:16 or 4:5 piece can be marked upright.** An uploaded piece (an mp4, a zip of pages or one page) takes `tall`, from the *Add a piece* form, the row's *Edit* form or `POST rs/v1/work-log/items[/<id>]`. The pop-up player then gives it the tall frame Facebook reels already had, so a vertical film fills a phone's screen height instead of a strip in a 16:9 box. The piece's clips follow it, except YouTube ones, which keep their own setting. `scripts/work-log-import.mjs --videos` sends `"tall"` from a `piece.json`; left out, `--names` leaves the site's setting alone.
- **9.14.1: A wider tall frame on desktop.** An upright piece's frame is up to 800 px wide instead of 640, so an HTML piece's own player bar keeps one row (it wrapped under about 760 px) and the film is taller (Mock & Proper: 643 px instead of 605 at 1440 × 900). The picture is unchanged on phones, and a 4:5 cut chosen with the 16:9 / 4:5 switch keeps its 4:5 frame.

## What's new in 9.13

**Facebook reels in the Work Log.**

- **9.13.0: A Facebook reel is a piece.** `POST rs/v1/work-log/items` takes `facebook` (a reel address or its id) with a name and a date, and `clips` of more reels, so one card can hold a week of reels. They play upright in the pop-up player from Facebook's own video plugin, which works for visitors who are not signed in; nothing of Facebook's loads before the player opens, and there is no preview on hover. The card says "Facebook · 1:20"; the player's link says "Watch on Facebook". Each reel's picture is fetched once from Facebook's image servers (the `picture` address, https on fbcdn.net only) and kept on this site, with a drawn picture when that fails. The *Add a piece* forms still take files and YouTube links only.

## What's new in 9.12

**The Work Log spans years.**

- **9.12.0: Older work has room.** Pieces may now be years older than the rest (a YouTube video keeps its own publish day). The calendar shows the recent stretch a day to a cell, from this month back to three empty months in a row; older work is a year to a row, a month to a cell, and a lit month leads to its cards. The heading says the years it covers ("2020–2026"). In the Editor view a stretch of more than 45 days without work is cut out of the axis and drawn as a narrow break with its length ("1 yr 3 mo"), so pieces years apart sit close; the overview strip names the years when there are several runs. Zoom keeps the day in the middle of the view.

## What's new in 9.11

**YouTube videos in the Work Log.**

- **9.11.0: A YouTube link is a piece.** *Add a piece*, on the page and on Dashboard › Work Log, takes a YouTube link in place of a file; an empty title or date comes from YouTube. The piece is a card like any other (its length on the picture), its picture is kept on this site, and it plays in the pop-up player from `youtube-nocookie.com`; nothing of YouTube's loads before that, and there is no hover preview. A video may have others inside it as clips (a film and its Shorts); a standing clip gets a standing frame. *Open* goes to the video on YouTube. The route is the same `POST /items` with `youtube`, and a video that is there already is not added twice.

## What's new in 9.10

**The Work Log is a tidy list with real names.**

- **9.10.2: A renamed piece is renamed in its tab too.** The small page that plays a video piece carries its name as the browser's tab title; a change of name now changes it there, and the pieces renamed before are put right once. The import compares folder names with single spaces, as the site keeps them.
- **9.10.1: A day lands in sight on a phone.** A day picked in the calendar, or linked to, stood half under the two rows of controls.
- **9.10.0: One size of card, week by week.** The list no longer mixes cards left and right of a line, boxes of several and wide projects with their clips open: a month is split into weeks (days 1-7, 8-14, 15-21, the rest), the week stands beside the line on the left and stays in sight while its pieces pass, and every piece is one card of one size with its kind, day, name and one line about it. On a phone the picture stands beside the words. Clips moved from the list into the player, as a strip under the video. A standing poster is shown whole over a blur of itself. A day in the calendar lights its cards. The controls are one row (kinds that do not fit scroll), the timecode stands in the header. Kinds are what a piece is (*Map animation*, *Documentary*, *Logos & intros*, *Reels & edits* are new); *Client work* is now a mark of its own and still a filter, and only kinds in use are listed, with their counts. A piece may have a name of its own for the Bengali edition (`title_bn`), and so may a clip. The update route also takes clip names, a new poster and a new address (`slug`), and `work-log-import.mjs --videos --names` sends all of it for the pieces already on the site.

## What's new in 9.9

**The Work Log is kept from the page itself.**

- **9.9.0: Controls on /work/ for whoever may manage it.** Signed in, `/work/` lists every piece, hidden ones too (dashed and dimmed), with *Hide* or *Show*, *Edit* and *Delete* under each card, in the pop-up player and in the editor view, so a piece can be watched and kept or dropped on the spot. A bar under the filters adds a piece (mp4, ZIP or HTML, sent in chunks; a video's poster is a frame of it), narrows the list to the shown or the hidden ones with live counts, opens the page as a visitor sees it (`?visitor=1`) and links to the dashboard. Hiding and showing can be undone; deleting asks first and offers to hide instead; a piece that comes with the theme can only be hidden. It is `inc/25-work-log-manage.php` with the bundles `work-log-manage.css` and `work-log-manage.js`; the calls and the chunked upload it shares with the dashboard moved to `work-log-api.js`. A visitor gets none of it, and the page is sent uncached to whoever may manage it. Also: the site's back-to-top button; the kind filter now really hides every other card (`[hidden]` lost to the cards' own `display`); the hero, the list and the editor keep their side gutter on phones; the footer no longer says that nothing here is a video file.

## What's new in 9.8

**Video pieces in the Work Log.**

- **9.8.1: Sending mp4 pieces in bulk.** `scripts/work-log-import.mjs --videos <dir>` sends a folder of ready mp4 pieces: each subfolder with a `piece.json` (origin, title, date, kind, main, cut45, clips, poster) is one piece, every mp4 gets the same player page the dashboard makes, `X.jpg` beside `X.mp4` is its poster, and a clip may also be the main video without going up twice.
- **9.8.0: An mp4 is a piece.** *Add a piece* on Dashboard › Work Log now takes an mp4, webm, m4v or mov as well as a ZIP or an HTML file. The video is kept as it is beside a small page that plays it (`rs_wla_player_html()`): full frame, with its sound when opened in the player, muted where the browser will not allow sound (the list's hover preview). A video piece is marked `video` and always gets the hover preview, since a video streams instead of loading whole. The player's 16:9 / 4:5 switch is now really hidden for a piece without a 4:5 cut (`.seg[hidden]`); before, its own `display` kept it on screen.

## What's new in 9.7

**The Work Log is kept from the dashboard.**

- **9.7.6: Sound as mp3.** `--mp3` sends each wav, flac or aiff as an mp3 made with ffmpeg (about a tenth of the size, converted once and kept in the system's temp folder), and points the piece's pages and scripts at the `.mp3` names, built paths included (`${key}-mix.wav`). An mp3 already beside a wav is used as it is.
- **9.7.5: Sending less.** `--no-audio` sends no sound files, `--max-mb N` leaves out pieces bigger than N MB (listed, not sent), and the plan sums what would go up by file type.
- **9.7.4: Paths in a list.** The import no longer misses the paths in an array (`['../media/a.png', 'b.png']`): finding one path leaves its closing quote for the next.
- **9.7.3: Joined paths and models.** The import also follows a folder joined to a name with `+` (`'../media/' + f`), reads pages and scripts up to 64 MB for the paths they name (pages with inline media were skipped at 8 MB), and knows `.fbx`, `.obj`, `.mtl`, `.wasm` and `.mov` as files a page may load.
- **9.7.2: The import sends what the code builds a path to.** A piece goes up with its whole folder again (sound, frames, caches and footage included), so files a script loads by a path it builds (`frames/${i}.jpg`, `audio/mix/${key}.wav`) are there; such a path outside the folder sends the folder before the `${`. A script's paths are looked for beside the page as well as beside the script. Build output, raw sources, After Effects folders, candidates, `.npy` and `.pyc` files, and esri/nasa/osm tile folders stay behind unless a page names them.
- **9.7.1: The import sends what a piece plays, and only once.** `scripts/work-log-import.mjs` now sends every file a piece's pages and scripts name, wherever it sits and whatever its kind, so the wav a page plays, footage, fonts and models from above the folder go up, while unused recordings, renders, frames, caches, backups and map data (`naturalearth`) stay behind. A path from the site root is pointed at the same file inside the piece. A folder of pages inside another piece goes up with it as clips instead of a second copy; `film`, `scenes`, `templates` and `archive` folders are searched again; titles decode HTML entities, and a title several pieces share is prefixed with the project; the date is the earliest page's; `--exclude` leaves pieces out; a piece over 3 GB is listed as too big instead of failing.
- **9.7.0: Dashboard › Work Log.** A new admin screen (*কাজের খাতা* / *Work Log*, `inc/24-work-log-admin.php`) lists every piece on the page, the ones built into the theme and the ones uploaded, with its poster, date, kind and whether it is shown. Each piece can be hidden, shown, edited (title, date, kind, both descriptions) or deleted, one at a time or the ones ticked, and the list narrows by a search or a filter (shown, hidden, or a kind). *Add a piece* takes an HTML file or a ZIP of a folder: the file goes up in chunks (so PHP's upload limit does not apply), the ZIP is unpacked under the main site's `uploads/rs-work/<id>/`, scripts that could run on the server (`.php`, `.phtml`, `.htaccess` and the like) are refused, the page to open is found by itself (`index.html`, `episode.html`, or the shallowest page) unless one is named, and a poster is drawn when none is given. The list is one network option (`rs_work_log_store_v1`), shared by both editions, and every change empties the page cache. A built-in piece cannot be deleted, only hidden. Two new kinds: *অ্যানিমেশন* / *Animation* and *ক্লায়েন্টের কাজ* / *Client work*, each with its own filter on the page. `scripts/work-log-import.mjs` uploads a whole folder of work through the same REST routes with an Application Password: one folder is one piece, its other pages become clips, a 4:5 or 9:16 cut of the main page becomes its vertical cut, working folders (`qa`, `tools`, `source` and so on) and heavy source files stay behind, the date is the day the main page was made, and every piece goes up hidden unless `--show` is given. `--dry` lists what would go up and how big it is.

## What's new in 9.6

**A Work Log at /work/.**

- **9.6.3: The playhead goes under a day's box.** The orange dot that follows the scroll now passes under a box of several pieces, as the rail does, instead of over the project card.
- **9.6.2: The Work Log in the header.** *কাজ* / *Work* sits in the header's links between Portfolio and CV on both editions. The 9.6.1 footer link and the primary-menu entry (`rs_work_log_menu_item()`) are gone, so the footer is one line again. With five links the header breaks into its two rows (the name, then the controls) below 800px instead of 520px, and on phones the links and icons close up (440px and under) and the links drop a size (380px and under, where the bar's gutter narrows to 1rem) so the second row still fits.
- **9.6.1: The Work Log in the menu and the footer.** `rs_work_log_menu_item()` adds *কাজের খাতা* / *Work Log* at the end of the primary menu on both editions, unless the menu already links to `/work/`, so no entry is needed under Appearance › Menus. The footer links to it beside the showreel.
- **9.6.0: The Work Log.** Every piece of work that plays in the browser, newest first, on a dated timeline at `/work/` on both editions (*কাজের খাতা* in Bengali, *Work Log* in English, each edition at its own address with hreflang between them). A calendar strip under the headline marks each day a piece came out and jumps to it. The list view is a centre rail with the cards on alternate sides; several pieces on one day share one dot and one box; a project with clips (the Map Animation Showreel and its 12 styles) is one wide card with a filmstrip of its clips and *Play all*, which plays them as a playlist; a piece with a 4:5 cut is one card with a 16:9 / 4:5 switch. A card plays its piece silently in place when the pointer rests on it, or on a phone when it sits in the middle of the screen (not with reduced motion or a light connection). The rail fills orange as the page scrolls, with a timecode chip showing the day in view. Filters for reels, maps and documentaries, and tool promos; a pop-up player with previous and next, `[` `]` and Esc, and deep links (`#id`, `#id/N` for a clip). The Editor view lays the same works out as an editing timeline, one track per kind, with a monitor, an inspector, a minimap of the whole span and zoom; it is built only when opened, so the cached list view never shifts. The works and their dates (the day each was first added to the repository) are in `rs_work_log_items()`; add a new piece there. `inc/23-work-log.php` answers the address and adds it to the main edition's sitemap; the page is `parts/work-log.php`, with the site's statistics beacon.

## What's new in 9.5

**The 3D Showreel joins /showreel.**

- **9.5.3: HSC at Bangladesh Open University.** The CV's HSC, Science entry names Bangladesh Open University; SSC stays at Motijheel Model High School & College. `rs_cv_apply_education_hsc_v3()` moves a saved CV, and the PDF is reprinted.
- **9.5.2: No years in the CV's school entries.** HSC and SSC name the subject and the school only; `rs_cv_apply_education_hsc_v2()` takes the years off a saved CV that 9.5.1 already moved, and the PDF is reprinted.
- **9.5.1: The CV's education goes up to HSC.** The education row names HSC, Science (2007) and SSC, Science (2005), both at Motijheel Model High School & College, Dhaka, above Continuing education; the B.S.S. (Hons.) entry is gone. A once-only migration (`rs_cv_apply_education_hsc_v1()`) does the same to the saved CV, and the PDF (`docs/cv/cv-pdf.html`) is reprinted.
- **9.5.0: A second reel on the showreel page.** The 17-second 3D Showreel 2026 (19 shots, every cut on a beat of 128 a minute) gets its own section after the minute reel's: a short pitch, its own player from YouTube in the same cut as the rest of the page (16:9 `Jl0WwBXFsSQ`, 4:5 Short `pJWwODCmnng`) under the same full control bar, twelve moments that play it from their shot, its facts and the CC BY credits of the bride models in the footer. The hero and the bar link to it. Both players now come from one markup function and one script (`Reel()`): one reel plays at a time, the cut picked holds for both, the keys go to the player with the focus or in view, and volume and mute are kept in the `vp_prefs` cookie (localStorage as the fallback) for the next visit. The stills, `assets/img/showreel/3d-*.webp`, are frames of the reel's renders; the posters are its thumbnails. Both videos are in the page's structured data.

## What's new in 9.4

**LazyReply joins the portfolio.**

- **9.4.1: Claude Usage Widget's case study follows its redesign.** The widget dropped the pixel robot, its three layouts and the session limit for a strip on the taskbar (`51% until Fri`, with a mark for the share of the week gone) and a Windows 11 panel with the pace (On track, Tight or Over pace), a column for each day of the week, today's budget, each product's part of the weekly limit, motion and a theme button. Its bilingual titles, summary, role, context, challenge, solution and highlights say so, and the card is a new screenshot, `assets/img/claudeusagewidget-v2.webp` (1280×720, replacing `claudeusagewidget.webp`): the real dark panel and the light and dark taskbar strips, captured from the widget at 2× with sample data. `rs_sync_claude_usage_widget_v2()` writes those fields and the picture into the stored project once; its links and place in the list stay as they are.
- **9.4.0: LazyReply in the portfolio, behind the featured project.** The Windows tray app that turns Bangla or Banglish typed in any chat box into three English versions (Professional, Friendly, Short) just above the box, follows Avro's mode, and never sends anything by itself, gets its bilingual case study (`rs_sync_new_portfolio_projects()` adds it once). The card, `assets/img/lazyreply.webp`, is built from the app's 4:5 poster: its real inline box and chat box on the right, the Bangla headline on the left. The pop-up demo, `assets/demo/lazyreply-demo.html` (seeded once by `rs_seed_portfolio_demo()`), plays the README animation from the LazyReply repository (`docs/demo.svg`, a 16 s SMIL timeline held paused and moved by the page's own player, so seek, frame steps and speed are exact) on a 16:9 stage, with key-switch, air and low thump sounds made in code from the same timeline and the full control bar that keeps the volume and mute in `vp_prefs`. Download Free opens the latest GitHub release.

## What's new in 9.3

**Statistics for all time.**

- **9.3.0: An All time tab on the Statistics screen.** After Last year comes All time: everything counted from the first day to today. The chart goes by the day, and by the month once counting runs past a year (`rs_stats_by_month()`; the days are added up in PHP, so the query stays the same on MySQL and SQLite). There is no period before all time, so the "vs the period before" figures and the Climbing tile are left out on that tab.

## What's new in 9.2

**The map animation page, made for clients.**

- **9.2.1: The map showreel's 22-second cut, and featured maps that start at once.** The Map Animation Showreel (the portfolio card's demo) is the newer cut from its working folder: the Strait of Hormuz plays live in 3D inside the word MOVE and in a GEOPOLITICS shot from 15 to 17 s, thirteen styles across five genres, the Korean War now on 17 to 19 s, and a wall of all thirteen at the drop. Its Hormuz shots read the map files of demo 13 from `hormuz/data/` (`map-demo-sync.js` rewrites the path), so nothing is shipped twice. The card's case study says the same in both languages (22 s, 13 styles, five genres, eleven transitions, the new timings and the Hormuz credits), written once into the stored project by `rs_sync_map_showreel_22s_v1()`. On `/map-animation-demo/` the featured map now loads in the background once the page is idle, paused under its poster, so a click starts it at once (8.2 s to the first moving frame on the live site before, about 0.2 s after a few seconds on the page); it waits for the click if it is still loading, skips Data Saver and 2G/3G connections, steps aside while the pop-up player is open and loads again after it.
- **9.2.0: `/map-animation-demo/` in the showreel's look, built to sell, and the Bahrain client documentary added.** A glass bar with Work with me; a short pitch (timed to your voice-over, real map data, 16:9 and 4:5) with three plain facts; a Featured player with two tabs, Strait of Hormuz (the 3D satellite news map) and Bahrain, that shows a sharp poster and loads the demo only when clicked, with its frame switch, Open and the data credits; every style as a card with a one-line description and filters (Documentary & news, Explainer, True crime, City reveal) that plays in a large pop-up player with previous / next, 16:9 / 4:5, Esc to close and keyboard focus kept inside; a contact band that copies the email; and the credits and keys in the footer. No counts on the page: the library keeps growing. Links to one map (`#13`, `#05-45`) open it in the pop-up. The floating Work with me button is gone (the bar and the contact band carry it); back to top stays.
  - **Bahrain, drawn live.** The 23 s highlights of the map scenes made for a client's YouTube documentary are drawn in code like every other demo, not played from video: `highlights-live.html` in the Bahrain project plays each shot's own part scene (collected into `highlights/scenes.js` by its `tools/build_live_scenes.js`) on one shared map at the cut list's source time, with the same email in the sea, flash cuts, end card and 4:5 frame as the rendered version, matched frame by frame against it. `scripts/map-demo-sync.js` copies it into `assets/demo/map-animation/bahrain/` with its own player, map engine, map data and sound (the two big JPEG satellite pictures as WebP, 7 MB lighter with no visible change; the mix as MP3), and the featured posters (`thumbs/13-poster.jpg`, `thumbs/14-poster.jpg`) come from the two projects too.

## What's new in 9.1

**The CV as a spec sheet.**

- **9.1.5: LazyMapLayers takes LazyEditMirror's card in the CV's selected work.** The last card is now the After Effects map panel behind the Map Animation card (frame-exact map animation from the globe to any street, real camera keyframes, routes, labels in every script, data maps, offline), with no counts; LazyEditMirror stays in the Open-source tools row. A once-only migration (`rs_cv_apply_selected_work_v2()`) swaps the card found by its link. The PDF never carried that card, so it and its Google Drive copy are unchanged.
- **9.1.4: The showreel leads the CV's selected work, and the map animation demos take Consciousness's place.** Showreel 2026 is the first card, since it shows the whole range in a minute; Map Animation (`/map-animation-demo/`, in each edition) follows Nomolos, named by its kinds of map (explainer, documentary, true-crime, war-front and 3D satellite, with voice-over, in 16:9 and 4:5) and with no count, as the page keeps adding styles. A once-only migration (`rs_cv_apply_selected_work_v1()`) moves the reel first and swaps the Consciousness entry found by the theme's link. The PDF is reprinted in the same order; both pages still fit.
- **9.1.3: Read the CV on Google Drive as well as download it.** A "View on Google Drive" button sits beside Download PDF (and a link in the line under the sheet), opening the same PDF in Drive's viewer in a new tab, so it reads in the browser on any phone without saving a file. The link is a new CV editor field (`pdf_view_url`, empty hides the button); it points at the Drive file that is already shared with anyone who has the link, which is replaced as a new version in Drive whenever the PDF changes, so the link never changes.
- **9.1.2: The CV's number is a WhatsApp contact, and the channels are not tied to single episodes.** In the Contact row the phone entry is labelled WhatsApp, with the WhatsApp mark, and opens a chat at the CV's WhatsApp link; it falls back to Phone and a call only when no WhatsApp link is set. The channel lines no longer name episodes or subjects (Prohibition, Pearl Harbor, prime editing and the rest), because both channels keep publishing: Nomolos is history's greatest backfires, one decision per episode, and Bichitro Biggan turns new research into animated stories; the count reads 30+ episodes and Shorts. A once-only migration (`rs_cv_apply_channels_v2()`) changes the saved CV only where it still reads as 9.1.1 wrote it. The PDF says the same and links the number to the chat; both pages still fit.
- **9.1.1: The CV's words, and its PDF, brought up to date.** Nomolos and Bichitro Biggan are named as the running channels they are (history's greatest backfires; science in Bengali and English), not as two films; the profile is tighter; the stats and highlights say 2 documentary channels and 30 episodes and Shorts (counted on both channels on 20 October 2026) and 1,400+ GitHub contributions in six months; Instagram Reels (`@lettertosohan`) joins the contact list, which now runs three to a line; the HSC/SSC entry is gone and the Think School lines are one. A once-only migration (`rs_cv_apply_channels_v1()`) changes the saved CV only where it still reads as the theme wrote it. The PDF takes the same words and the spec-sheet look of the web CV (Inter, a 30 mm name column, hairlines, the figures in the head), still two A4 pages: 23 px left on page 1, 116 px on page 2.
- **9.1.0: The CV reads like one of Apple's spec sheets.** The résumé on `/cv/` is no longer a panel of boxes inside boxes: each part (Contact, Profile, Highlights, Experience, Open-source tools, Skills, Education, Languages) is one row on the black stage, its name on the left and its content on the right, with a hairline between rows and the row's name staying in view while a long row scrolls. The stacked, right-aligned list of orange contact links is now a Contact row: a small label over each value, four to a line (Location, Phone, Email, Website, LinkedIn, GitHub, YouTube, Showreel), with the link's host dropped where the label already says it (`in/raisulsohan`), and on a phone an inset grouped list as in iOS Settings. Highlights set their figure large in the orange (100%, 200K+, 13, 3); jobs run one under another with the dates on the right; each tool's GitHub link is a small grey pill. The name, the two section titles and "Résumé" end in the orange dot, the selected-work cards lose their coloured bars and capital labels, and their titles line up when a label wraps. Print turns the same rows into a white A4 page. New labels in the CV editor: the sheet title, the Contact heading and the Location, Phone, Website and Showreel labels. The downloadable PDF is unchanged.

## What's new in 9.0

**The whole site in the showreel's look.**

- **9.0.0: One brand across the site, taken from `/showreel`.** A black stage, neutral greys with no tint of their own, one orange (`#ff4a1c`) and bold, tightly set sans headings, now on every page the theme draws: the home page, the stories and the reading modal, search, the command palette, the story index, the timeline, the book list, the 404 page, the offline page, the portfolio and its project pages, the case-study pop-up, the documentation pages, the CV and the map animation demos. The dark scheme is the showreel's own palette (`#000`, tiles `#161617`, text `#f5f5f7` and `#a1a1a6`); the light scheme is the same system turned over for daytime reading (paper `#f5f5f7`, ink `#1d1d1f`), because a story is read for minutes and long Bengali text on pure black tires many readers' eyes. The orange is a fill (buttons, the dot after the name, the reading bar), always with near-black on it (5.9:1), and as text on paper it takes the deeper `#c9310b` of the same hue (4.9:1), since `#ff4a1c` is only 3.4:1 there. All of it is the tokens in `src/css/01-tokens.css`; the reader-picked colour still works, now starting from the orange.
  - **Type.** Headings, titles, the menus and every control are set in Inter for Latin and Anek Bangla for Bengali, one stack (`--rs-sans`, `--rs-display`); the browser takes each Bengali letter from Anek Bangla because Inter has none. Long story text stays in Noto Serif Bengali. All self-hosted in `assets/fonts/`, inlined `@font-face` as before: Inter latin (47 KB, variable) and latin-ext (83 KB, only for a letter outside latin), Anek Bangla 500 and 700 (106 KB together, where the variable file is 152 KB). The interface face is preloaded beside the serif. English headlines are set tight as on the showreel; Bengali keeps zero tracking, because spacing opens gaps in the matra. Categories and quotes are upright, since neither face has an italic.
  - **The pieces.** The header is the showreel's translucent glass bar, with an orange dot after the name; buttons are pills, the main one orange; the back-to-top, size and animation buttons are the showreel's glass circles; section headings in the portfolio end in the orange dot instead of a keyframe diamond; cards are flat tiles with the showreel's white play disc; the portfolio's contact block is the reel's orange end card. The ruled page grid, the dot grid, the violet glows and the gradients are gone.
  - **Also.** The CV's sheet and its PDF (`docs/cv/cv-pdf.html`, printed again; both pages still fit, links unchanged) take the orange; the theme's `screenshot.png` is the new home page (106 KB, was 600 KB); the web app manifest opens on black; the Classic editor loads the built fonts again (`editor.css` imported a `fonts.css` that is not in `assets/`).

## What's new in 8.0

**Version 8.**

- **8.0.0: The version moves to 8.0.0.** Only the number changes, in the four places CI checks; the theme is 7.56.0 as it was, the site's own statistics included. A new version also refreshes the asset cache, the service worker's caches and the rewrite rules once.

## What's new in 7.56

**The site keeps its own statistics, with a screen of its own in the dashboard.**

- **7.56.0: Dashboard › Statistics.** Every page and story opened on either edition is counted into three small tables that both editions share (`{base_prefix}rs_stats`, `rs_depth`, `rs_events`), by hour, edition, device, country and the site the reader came from, with no third party: the browser reports once a page is in front of somebody (`rs/v1/hit`; a story through the existing `rs/v1/view`, which now carries the same fields), so the full page cache stays in front of everything. Also counted: how far down a story the reader got and how long it was on screen, sent once as they leave it (`rs/v1/depth`); a project opened in the portfolio's pop-up, as a page of its own; a page of the list fetched in place; the search the reader settled on (not the letters typed on the way), with the ones that found nothing kept apart; the addresses that led nowhere, told by the 404 page itself, with scanners left out; and links followed out (GitHub, YouTube, the stores, a GitHub release marked as one), files downloaded (the CV), shares, the read-later button, demos tried and clicks on the email address, WhatsApp or the phone (`rs/v1/event`). The showreel and the map demos, which carry none of the site's script, count themselves through a few inline lines (`rs_stats_beacon()`); the 3D asset map is left as its finished file. Nothing that identifies a reader is stored: no address, no cookie, no id; the country comes from the browser's time zone, and whether a page starts a visit is decided in the browser (half an hour without a page ends one) and sent as a 1 or a 0. The author and other editors, recognised by their login cookie, and anything that looks automated are never counted. The screen (`rs-stats`, admin-only bundles `stats-admin.css` and `stats-admin.js`) opens on the last 24 hours, with 7, 30 and 90 days and the year a click away: figures for right now, views, visits, stories read and how far they were read, each against the period before; the views as a line with a pointer whose card sits beside the point, never on it; the most read stories with how far and how long, the most visited pages, where visits begin, the hours and the days, stories climbing, sources, countries, devices, editions and every list above, with the English edition's entries marked EN. A *Statistics: today* panel on the dashboard's front page leads to it. The service worker now sends these reports on itself, because Chromium drops a beacon from a page that is gone when the worker lets it fall through. The privacy page says what is counted, and a page still in the theme's own words is brought up to date once (`rs_privacy_apply_statistics_v1()`); one edited by hand is left alone.

## What's new in 7.55

**The 2026 showreel gets its own page.**

- **7.55.2: The CV and the portfolio point to Showreel 2026.** The CV's header link (now "Showreel 2026") and its selected-work entry opened the old reel on YouTube; both open `/showreel` (`rs_showreel_url()`), and the entry (`rs_cv_showreel_film()`) says what the new reel is: 24 works in 60 seconds, cut on every beat to an original score, documentary and explainer animation, maps, 3D, character and UI motion, in 16:9 and 4:5. The saved CV is brought along once by `rs_cv_apply_showreel_2026_v1()`, which changes only a link or entry that still opens the old reel, and in it only text still as the theme wrote it. `docs/cv/cv-pdf.html` says the same in fewer words, and `assets/cv/Raisul_Sohan_CV.pdf` is printed again from it; both pages still fit. The portfolio's showreel card (`motion-showreel`), which described the old After Effects reel and opened it on YouTube, now carries Showreel 2026: a new bilingual case study, the reel's orange, its YouTube thumbnail as the card (`assets/img/showreel-2026.webp`, 1280×720) and a Watch Showreel button to `/showreel`; `rs_sync_motion_showreel_2026_v1()` rewrites the stored card once and keeps its place in the list. In the case-study pop-up, the video picture's tooltip says "Watch on YouTube" only when the link goes to YouTube.
- **7.55.1: The headline's last letter is whole.** The reel's frames fill "stories move" through `background-clip: text`, which paints only inside the text box; the headline's tight tracking (−0.045em) ended that box inside the last letter, so the right edge of the "e" showed no picture. The fill now has 0.12em of padding on each side, cancelled by a negative margin, so every edge is filled and the letters stay where they were; the orange dot sits 0.06em from the "e" (was 0.03em), so it no longer touches the now whole letter.
- **7.55.0: /showreel.** The 60-second Showreel 2026 is served at `/showreel`, with or without the slash, on a film page in Apple's manner: a translucent sticky nav, the headline "I make stories move." with its letters filled by a slowly panning strip of frames from the reel and the reel's orange dot dropping in as the full stop, then the player, the six chapters, the edit rhythm, the two cuts and an orange contact section in the colour of the reel's end card. The reel plays from YouTube (`sY1wSRvi5CM` for 16:9, the Short `5_J27wUs5qI` for 4:5) through the IFrame API on `youtube-nocookie.com`, which loads only when the visitor reaches for play; until then a still from the reel stands in its place, and at the end the still is the reel's end card with Watch again. The cut is picked in the browser before the first paint, so the full page cache keeps one copy: 16:9 on a computer, 4:5 on a phone or a tablet, with a switch under the picture that carries the playhead across and is remembered for the visit. The control bar is the page's own and sits under the picture, never over YouTube's player: restart, frame back and on, play, a seek bar with chapter gaps and a time tip, time and frame (of 3600), speed, loop, mute, volume and full screen (the window on an iPhone), with the keys Space/K, ←/→ (a frame, held to keep stepping), Shift+←/→ (a second), `,`/`.`, Home/End, M, L and F while the player is in view. The chapter cards and the chapter labels play from their time; the edit-rhythm ruler draws the 120 beats, the 85 cuts and the two rests from the reel's own timeline, with a playhead that follows the reel and a click that plays from the cut there. The stills in `assets/img/showreel/` are single frames of the two cuts; `og.jpg` is the reel's YouTube thumbnail. The page has its own share tags and structured data (the two videos, the 16:9 one with its chapters as clips), is listed in the main edition's sitemap beside the 3D asset map (the `standalone` provider now reads the `rs_standalone_sitemap_urls` filter), and is linked from a **Showreel** button in the portfolio's hero (new `film` icon), the footer on every page and the command palette, all to the canonical `raisulsohan.com/showreel`. `inc/20-showreel.php` answers the address; the page is `parts/showreel.php`.

## What's new in 7.54

**One back-to-top button across the site.**

- **7.54.1: The map demos' back-to-top button can be clicked.** Its `all: unset` reset `pointer-events` to the stack's `none` (set so the stack's empty part lets clicks through), so the button showed but took no clicks. It now sets `pointer-events: auto` after the reset.
- **7.54.0: The same back-to-top button on every page.** It was a small rounded square on the home page, the stories, the CV and in the reading modal, a 46 px dark glass circle on the portfolio, and missing on the two standalone pages. Now it is one design everywhere: a 44 px circle with an 18 px arrow and a 1 px border, in the page's own surface colour, filled with the solid colour on hover (the portfolio keeps its dark glass and purple gradient), fading in and rising 8 px once the reader is 300 px down, and scrolling smoothly to the top (at once with reduced motion). `.rs-top` and `.rs-modal__top` share one rule in `08-scroll-to-top.css`; the portfolio's version in `21-portfolio-page.css` keeps only its position and colours; both arrows are now 18 px. The map animation demos page gets the portfolio's version above its Work with me button, in the same corner stack. The 3D asset map gets its own copy in the finished file, copied byte for byte: beside its content column on wide screens and in the corner (inside the phone's safe area) on narrow ones, in the page's light and dark colours, reading "Back to top" or "উপরে যান" with the EN/BN switch, with room at the bottom of its footer so it never covers the last line. On both standalone pages keyboard focus moves to the first link at the top after the click, because the button hides there.

## What's new in 7.53

**The 3D asset map is linked both ways.**

- **7.53.0: Links to and from /3dinformation.** The page gains a breadcrumb above its heading (Raisul Sohan / Portfolio / Free 3D Asset Map) and a footer row (Made by Raisul Sohan · Home · Portfolio). Both follow its EN/BN switch: English opens `/en/` and `/en/portfolio/`, Bangla opens `/` and `/portfolio/`. The change is made in the finished file and copied byte for byte, as before. The site links to the page from a **3D asset map** button in the portfolio's hero (beside Map animation, with a new `cube` icon), from the footer on every page (between Story timeline and Privacy) and from the command palette. In the hero, Map animation and 3D asset map share a row of their own (`.rs-pf__showcase`), so the four buttons sit two and two; the footer links no longer break inside a link when the three of them wrap on a phone. All three use `rs_3d_info_link()`: the canonical address on the main edition with `#en` or `#bn`, so the page opens in the reader's edition's language.

## What's new in 7.52

**The free 3D asset map gets its own page.**

- **7.52.0: /3dinformation.** The Free 3D Asset Map (seven free 3D asset sources for characters, environments, textures and HDRIs, with nine scene recipes, a source browser, a compare table and its own EN/BN switch and light and dark modes) is served at `/3dinformation`, with or without the trailing slash, as the finished file `parts/3dinformation.html`, byte for byte: its own styles, scripts, meta tags and canonical link (`https://raisulsohan.com/3dinformation`), outside the site's header, stylesheet and scripts. `inc/19-3d-information.php` answers the address with a rewrite rule (added on the version bump, no WordPress page needed) before `redirect_canonical()`, so the address without the slash is not redirected, and lists it in the sitemap of the main edition (`/wp-sitemap-standalone-1.xml`). The page loads Geist, Geist Mono and Noto Sans Bengali from Google Fonts. It is not linked from the site menu.

## What's new in 7.51

**Claude Usage Widget joins the portfolio.**

- **7.51.0: Claude Usage Widget in the portfolio.** The Windows port of a macOS widget that keeps the claude.ai session, weekly, Fable and extra usage limits on the taskbar, with a pixel robot that reacts to the session, gets its bilingual case study behind the featured project (`rs_sync_new_portfolio_projects()` adds it once). The card, `assets/img/claudeusagewidget.webp`, is made from real captures of the widget itself: the vertical card, the compact taskbar strip and the five mascot moods. Download Free opens the latest GitHub release. It has no pop-up demo.

## What's new in 7.50

**Strait of Hormuz joins the map animation demos.**

- **7.50.0: A 3D satellite news map on /map-animation-demo/.** Demo 13, *Strait of Hormuz* (25 s with the voice-over), sits in a row of its own, "3D Satellite News Map", as a wide card with the picture on the left. It is the first demo with its own 4:5 cut: a card item may now name a second file, and the player's 4:5 frame (and Open ↗) plays `hormuz-v2-4x5.html` instead of adding `?ar=45`. `scripts/map-demo-sync.js` copies it from "Map Animation for client work" into `assets/demo/map-animation/hormuz/` with its own player, voice and `vo-env.js` (they share names with the other demos'), ships the map images as files instead of the 25 MB `data/tex.js` that inlines them for `file://`, drops the CodeFlow-only `<audio>` tags, starts it at full volume like the rest, and sends `hormuz-v2.html?ar=45` to the 4:5 file. The card picture is a frame of the finished film at 16.8 s.

## What's new in 7.49

**The Map Animation Showreel joins the portfolio.**

- **7.49.0: Map Animation Showreel on the portfolio, behind the featured project.** The 20-second reel of twelve map animation styles (MAPS · THAT · MOVE, then explainer, data, true crime and history on a 120 BPM grid, and the drop onto a wall of all twelve) joins the videos with its complete bilingual case study. The reel plays the real map demos live through time-remaps, with its own type, transitions and a score synthesized in code. The card is a WebP of its 16:9 YouTube thumbnail (`assets/img/map-animation-showreel.webp`, 1280×720); Watch Animation opens `https://raisulsohan.com/en/map-animation-demo/`. The reel itself is the project's demo: `assets/demo/map-animation/showreel.html`, with `showreel-4x5.html` as the cut for portrait screens, seeded by `rs_seed_portfolio_demo()` and added with `as_first = false` in `rs_add_portfolio_project_once()`, so the featured project keeps its place. `scripts/map-demo-sync.js` now copies the showreel and its `showreel/clips.js` (stopping if a demo page is newer than that bundle), sets full volume whatever default the working `lib/player.js` has (it now starts at 5 %), and its `index.html` opens the demos page in the whole window when the "All demos" link is pressed inside the portfolio's pop-up. The copied `lib/player.js` gains the showreel's score hooks (`compose`, `peak`, `fadeIn`); the demos sound as before.

## What's new in 7.48

**The map animation demos get their own page.**

- **7.48.2: A new headline.** The page's heading now reads "Every map, a story in motion" instead of "Map animations, drawn in code".
- **7.48.1: The map demos start at full volume.** Every player on `/map-animation-demo/` now starts with the volume at 100 % instead of 25 %; `scripts/map-demo-sync.js` sets it in the copied `lib/player.js` and in Shifting Shores.
- **7.48.0: /map-animation-demo/.** Twelve map animations with voice-over (explainer and data maps, crime documentary maps, the Vox-style Manhattan recreation and Dhaka at night, Shifting Shores, and the Korean War front map) play in one player at `/map-animation-demo/` and `/en/map-animation-demo/`, the same English page on both editions with the English address as canonical. `inc/18-map-animation-demo.php` answers the address with a rewrite rule (added on the version bump, no WordPress page needed) and serves `parts/map-animation-demo.php`, a page of its own outside the site's header: the player with 16:9 / 4:5, posterize and the demo keys, the cards, and a floating **Work with me** button that copies the email address and shows the WhatsApp number. The demos live in `assets/demo/map-animation/`, copied from the working folder by `node scripts/map-demo-sync.js`, which stamps the local scripts with a content hash (the `.htaccess` and the service worker cache scripts for a long time), points Shifting Shores at its files beside it, ships its score as a 192 kbps MP3 instead of two WAVs, and starts every player at full volume. The portfolio's hero gains a **Map animation** button to the page.

## What's new in 7.47

**lazyFinds joins the portfolio.**

- **7.47.3: lazyFinds' finished launch film.** The demo page and the card now come from the finished `promo/lazyFinds-promo-v2.html`, with its new sound mix. The finished page no longer carries its mix inside it, so the mix ships beside the demo as `assets/demo/lazyfinds-demo.mp3` (128 kbps, 28.0 s, about 450 KB, made from the film's `audio/mix.wav`), and the copy changes only the `<audio>` source and its error message. Over http the page fetches the file once and plays it from a Blob, so it seeks on any server; play, seek, speed, mute and pause were checked against the picture (within 0.03 s). The animated card is made again from the finished film, from the same "find it" frame.
- **7.47.2: lazyFinds' card plays the film.** The card's picture is now an animated WebP of the whole 28-second launch film (640×360, 10 fps, about 1.5 MB, looping), made from frames of the film taken in headless Edge (`?t=`), and it starts on the "find it" beat at 3.0 s, the frame of the old still, so the card looks the same while it loads. Same file name, so the project already stored on the site picks it up. The demo page takes the film's latest timing for the video shot's spring, with the embedded mix kept as its soundtrack.
- **7.47.1: lazyFinds on the CV.** It joins LazyPin and Lazy Cat Companion in one entry as the three Windows apps (`rs_cv_tool_windows_apps()`), so the tools list stays in even rows of two; the count goes to thirteen and Python joins the code skills. The saved CV gets the same change once (`rs_cv_apply_lazyfinds_v1()`), only where the text still reads as the theme wrote it; a Windows apps entry edited by hand keeps the edit and lazyFinds follows it as an entry of its own. The PDF is reprinted from `docs/cv/cv-pdf.html`, and both pages still fit.
- **7.47.0: lazyFinds on the portfolio, behind the featured project.** The Windows app that searches a PC by what is inside its files (photos, screenshots, PDFs, documents, audio, video and code, in English and Bengali, with Banglish and a Name mode; EmbeddingGemma 2 on llama.cpp, all on the PC; v0.1.5, free, MIT) joins the tools with its complete bilingual case study, a WebP still of its launch film on the "find it" beat at 3.0 s (`assets/img/lazyfinds.webp`), a Download Free button to the latest GitHub release, and its 28-second launch film with sound in the demo player: `assets/demo/lazyfinds-demo.html` is `promo/lazyFinds-promo-v2.html` from the lazyFinds folder, with one change, so the mix embedded in the page (`MIX_DATA`) is the soundtrack from the start instead of a fallback after `audio/mix.wav` fails, which the theme does not ship. Seeded by `rs_seed_portfolio_demo()` and added with `as_first = false` in `rs_add_portfolio_project_once()`, so the featured project keeps its place. The documentation picks up the repository's `docs/macos-plan.md` by itself.

## What's new in 7.46

**KFC Sniper joins the portfolio.**

- **7.46.2: KFC Sniper's card plays the film.** The card's picture is now an animated WebP of the whole 30-second film (512×288, 10 fps, about 2.5 MB, looping, lazy-loaded), made from the film's own rendered 16:9 frames, and it starts on the CHOMP! punch-in at 12.40 s, the frame of the old still, so the card looks the same while it loads. Same file name, so the project already stored on the site picks it up. The film's page on GitHub Pages now opens its 4:5 cut by itself on a portrait screen such as a phone, unless the link names a cut (`?ar=`), so Watch Animation shows the phone cut on a phone.
- **7.46.1: KFC Sniper on the CV.** It joins the selected work after Lingopie (`rs_cv_kfc_sniper_film()`), so the web CV's showcase now fills two even rows of three, and goes once into a CV that was already saved (`rs_cv_add_kfc_sniper_v1()`: after Lingopie, else before the Showreel, else at the end; never twice). In the CV PDF (`docs/cv/cv-pdf.html`, reprinted to `assets/cv/Raisul_Sohan_CV.pdf`) it takes the wide card that held LazyEditMirror, which the PDF already lists among the open-source tools, so both A4 pages still fit.
- **7.46.0: KFC Sniper on the portfolio, behind the featured project.** The 30-second fan-made spec ad (a rooftop sniper who fires drumsticks) joins the videos with its complete bilingual case study: a 2D cel film drawn entirely in HTML5 Canvas 2D with no image files, 25 shots from a character sheet and a 26-panel storyboard, music synthesized in code under 53 CC0 SFX cues, 16:9 and 4:5 at 60 fps. The card is a WebP still of the CHOMP! punch-in at 12.40 s (`assets/img/kfc-sniper.webp`); Watch Animation opens the film's own player on GitHub Pages. Added with `as_first = false` in `rs_add_portfolio_project_once()`, so the featured project keeps its place. The case study says in both editions that it is not an official KFC ad and not affiliated with KFC.

## What's new in 7.45

**LazyMapLayers 1.3 in the case study.**

- **7.45.0: TCX, hubs and borders.** The LazyMapLayers case study comes to 1.3 in both editions: TCX tracks from watches and bike computers drawn at their recorded pace, Connect running its lines out of one hub, Borders drawing the borders between areas as lines, and 657 of 657 expressions matching After Effects in EffectCraft. A site seeded before gets the summary, context, solution and highlights once (`rs_sync_lazymaplayers_v1_3()` in `inc/portfolio-cpt.php`, behind the `rs_portfolio_synced_lazymaplayers_v1_3` option).

## What's new in 7.44

**LazyMapLayers for EffectCraft at 1.2.**

- **7.44.0: 621 expressions.** The LazyMapLayers case study says that all 621 kinds of expression the panel writes (369 before 1.2's arrow rig) match After Effects in EffectCraft, and that twelve gaps were reported to EffectCraft, several already fixed there; both editions. A site seeded before gets the solution and highlights once (`rs_sync_lazymaplayers_effectcraft_v2()` in `inc/portfolio-cpt.php`, behind the `rs_portfolio_synced_lazymaplayers_effectcraft_v2` option).

## What's new in 7.43

**LazyMapLayers 1.2 in its case study.**

- **7.43.0: LazyMapLayers 1.2.** The case study names 1.2 in both editions: the context says v1.2; the summary adds the streets of any city with nothing downloaded first, routes on the real roads, the arrow rig and the Full, Light or Online install; the solution's third point gains routes on roads and the arrow rig, the sixth becomes the three installs with street detail on demand and imagery from WMS, tile folders and MBTiles, and the eighth counts 2,601 checked expressions, CI on Windows and macOS and the Self-test; two highlights change and one joins them. A site seeded before gets those fields once from the defaults (`rs_sync_lazymaplayers_v1_2()` in `inc/portfolio-cpt.php`, behind the `rs_portfolio_synced_lazymaplayers_v1_2` option).

## What's new in 7.42

**A project can show its video tutorials.**

- **7.42.0: Video tutorial and tutorial playlist.** Two optional addresses in the portfolio editor, *Tutorial video URL* and *Tutorial playlist URL* (`_rs_portfolio_tutorial`, `_rs_portfolio_playlist`), each become a button with YouTube's play mark beside the project's other buttons, on its page and in the case-study pop-up (Video tutorial / ভিডিও টিউটোরিয়াল, Tutorial playlist / টিউটোরিয়াল প্লেলিস্ট). LazyMapLayers is the first: its complete tutorial and its playlist, given once by `rs_seed_portfolio_tutorials()` in `inc/portfolio-cpt.php` without overwriting addresses set in the editor.

## What's new in 7.41

**LazyMapLayers runs in EffectCraft too.**

- **7.41.0: LazyMapLayers for EffectCraft.** The LazyMapLayers case study says that the same panel and maps now run in [EffectCraft](https://github.com/storytold/effectcraft), the open-source After Effects-style compositor, through [LazyMapLayers for EffectCraft](https://github.com/raisulsohan/lazymaplayers-effectcraft): the badge, summary, context, a ninth point in the solution, a highlight and an EffectCraft tag, in both editions. A site seeded before gets those fields once from the defaults (`rs_sync_lazymaplayers_effectcraft_v1()` in `inc/portfolio-cpt.php`, behind the `rs_portfolio_synced_lazymaplayers_effectcraft_v1` option).

## What's new in 7.40

**A project's comparison has a link of its own.**

- **7.40.0: Compare beside Documentation.** A project whose repository has a `docs/COMPARISON.md` gets a **Compare** link (তুলনা on the Bengali edition) beside its Documentation link, on its page and in the case-study pop-up, dressed the same and opening that file's documentation page (`rs_project_compare_url()`, `rs_project_compare_link()` in `inc/16-project-documentation.php`). LazyMapLayers is the first: its comparison with GEOlayers 3. Read from the documentation index, so nothing is stored and a project gains or loses the link as its repository does.

## What's new in 7.39

**LazyTyper joins the portfolio.**

- **7.39.2: LazyTyper on the CV.** It shares one entry with LazyMotionToolkit as the two After Effects animation helpers (`rs_cv_tool_motion_and_typing()`), so the tools list stays in even rows of two; the count goes from eleven to twelve in the stat, the highlight and the experience line. The same changes are in the CV PDF (`docs/cv/cv-pdf.html`, reprinted to `assets/cv/Raisul_Sohan_CV.pdf`, still two A4 pages) and, through `rs_cv_add_lazytyper_v1()`, once in a CV that was already saved; text edited by hand is left as it is, and a hand-edited LazyMotionToolkit entry is followed by LazyTyper on its own.
- **7.39.1: LazyTyper's card plays its demo.** The card's picture is now an animated WebP of the whole 18.4-second demo (640×360, 15 fps, 267 frames once identical neighbours are merged, 485 KB, looping), made from the demo page's own frames with LazyTyper's `tools/demo/capture.mjs`, like Lazy Cat Companion's and LazyPin's, instead of a single still. Same file name, so the project already stored on the site picks it up.
- **7.39.0: LazyTyper on the portfolio, behind the featured project.** The After Effects panel for natural typing animation (v1.1, free, MIT) joins the tools with its complete bilingual case study, a WebP still of its demo with the text typed and the keyframes baked (`assets/img/lazytyper.webp`), a Download Free button to the latest GitHub release, and its 18.4-second demo with typing sounds in the demo player: `assets/demo/lazytyper-demo.html` is the page from the LazyTyper repository byte for byte, seeded by `rs_seed_portfolio_demo()`. That page has its own two-row play bar and no `#bar`, so the player now measures such a page by how far it runs past the frame (`measure()` in `page-portfolio.php`) and fits it on every resize; demos with a `#bar` are measured as before. Added with `as_first = false` in `rs_add_portfolio_project_once()`, so the featured project keeps its place. The documentation picks up the repository's `docs/development.md` by itself.

## What's new in 7.38

**Lazy Cat Companion joins the portfolio.**

- **7.38.2: Lazy Cat Companion on the CV.** It shares one entry with LazyPin as the two Windows apps (`rs_cv_tool_windows_apps()`), so the tools list stays in even rows of two; the count goes from ten to eleven in the stat, the highlight and the experience line, and C# names WPF among the skills. The same changes are in the CV PDF (`docs/cv/cv-pdf.html`, reprinted to `assets/cv/Raisul_Sohan_CV.pdf`, still two A4 pages) and, through `rs_cv_add_lazycat_v1()`, once in a CV that was already saved; text edited by hand is left as it is, and a hand-edited LazyPin entry is followed by Lazy Cat Companion on its own.
- **7.38.1: Lazy Cat Companion's card plays its demo.** The card's picture is now an animated WebP of the whole 15-second demo (640×360, 15 fps, 225 frames, 432 KB), like LazyPin's, instead of a single still.
- **7.38.0: Lazy Cat Companion on the portfolio, behind the featured project.** The Windows desktop cat (C#, WPF, .NET 10, v0.3.0), drawn entirely in code, joins the tools with its complete bilingual case study, a WebP still from its demo, a Download Free button to the latest GitHub release, and its 15-second demo animation with sound in the demo player (`assets/demo/lazycat-demo.html`, seeded by `rs_seed_portfolio_demo()`). Added with `as_first = false` in `rs_add_portfolio_project_once()`, so the featured project keeps its place and no other project is reordered.

## What's new in 7.37

**Nomolos 03 · Qin Shi Huang joins the portfolio.**

- **7.37.0: Nomolos 03 on the portfolio without displacing the featured project.** The third animated documentary film in the Nomolos series (*Qin Shi Huang: The Emperor Who Drank Mercury to Live Forever*, 11:34 across 16 scenes and 43 sequences) joins the portfolio showcase with its complete bilingual case study, WebP artwork preview, and outbound playback link. Added with `as_first = false` in `rs_add_portfolio_project_once()` so the currently featured project retains its featured place.

## What's new in 7.36

**LazyMapLayers 1.1 on the portfolio: the world in any year.**

- **7.36.0: LazyMapLayers case study at 1.1.** The summary, the context line (v1.1), a new solution step and a new highlight, in both languages, add the historical borders: the states, empires and colonies of 56 moments from 123,000 BC to 2010 (historical-basemaps, GPL-3.0, with LazyMapLayers' own 1947 and 1971), a History Year slider that keys a shot through history, and the past in the Highlight tool, search, Auto labels and the feature browser. A "Historical Maps" tag joins the others. `rs_sync_lazymaplayers_v1_1()` writes the new text once into the project already on the site. The documentation picks up the manual's new chapter by itself.

## What's new in 7.35

**A project's documentation can hold a book: a subfolder of `docs/` with a README of its own.**

- **7.35.2: The manual first.** When a project's `docs/` has no README of its own, its books come straight after Overview in the sidebar and on the Overview page (above README and the guide), and the portfolio's Documentation link, on the card and in the case study, lands on the first book (`rs_project_docs_entry_url()`): for LazyMapLayers, the manual. `RS_DOCS_BOOKS_V` is 3, so the index is built once more in the new order.
- **7.35.1: Books show up on an index kept before them.** An index stored before 7.35.0 kept no list of the docs folder's subfolders, so when GitHub answered that the folder had not changed, 7.35.0 saw no books at all. The index now carries the version of its book fields (`RS_DOCS_BOOKS_V`); one of another version is asked for whole once and built again.
- **7.35.0: Books in project documentation.** Until now only the top-level `docs/*.md` of a project's repository became pages at `/portfolio/<project>/documentation/`. A subfolder of `docs/` that has its own `README.md` is now read too, as a book: its README is a page named after the folder (`/documentation/manual/`) and every Markdown file in it is a page of its own, in the order that README links to them. Each subfolder is asked for with its ETag like the rest, so this costs nothing between pushes, and an index made before this version is rebuilt once. In the sidebar a book's chapters are listed under its home page only while one of its pages is open, so a forty-chapter manual does not bury the rest of the docs; on a phone the book's pill is outlined and Previous and Next walk the chapters. Pictures in a book come from the repository's raw files like everywhere else. The first book is LazyMapLayers' manual (`docs/manual/`), every option a chapter with pictures from After Effects.

## What's new in 7.34

**LazyMapLayers 1.0 on the portfolio, with a demo animation of a real job in After Effects.**

- **7.34.2: New LazyMapLayers card art.** `assets/img/lazymaplayers.svg` is drawn again as an 8-second CSS loop of one shot made in the panel, offline: the steps checked off one by one, the route drawn from Dhaka to Chattogram with its arrow while the timeline's CTI moves, names placed in Bengali with English below, and the render filling until the dim preview becomes the rendered map. The outlines of Bangladesh and its neighbours, the big rivers and the highways are real, from the same offline data as the demo animation.
- **7.34.1: LazyMapLayers 1.0 on the CV.** The tool's line on the CV now says it works offline down to city level, in the defaults, in the CV PDF (`docs/cv/cv-pdf.html`, reprinted to `assets/cv/Raisul_Sohan_CV.pdf`, still two A4 pages) and, through `rs_cv_lazymaplayers_v1_0()`, once in a CV that was already saved; a line edited by hand is left as it is.
- **7.34.0: LazyMapLayers case study at 1.0, and its demo animation.** The case study follows the 1.0 release: the download carries the map data for the whole world, so the panel works offline down to city level, and the 0.9 work (prism maps, routes drawn with the Pen tool, names bent along streets and rivers, maps that follow each other's camera) is in the solution and highlights. `rs_sync_lazymaplayers_v1_0()` writes the new text once into the project that was seeded at 0.9. The new demo animation, `assets/demo/lazymaplayers-demo.html` (32 s, 16:9, seeded once through `rs_seed_portfolio_demo()`), shows one map shot made start to finish in an After Effects workspace with no internet: New map, three shots found through the offline search, Apply to timeline with its keyframes, a route clicked from Dhaka to Chattogram, auto labels in Bengali with English below, the render with its frame counter, and then the finished shot played full frame from the globe down the route. The map is drawn from LazyMapLayers' own offline pack (Natural Earth, OpenStreetMap and geoBoundaries, simplified and embedded gzipped), and the page has the full player bar, keyboard shortcuts and a synthesized soundtrack that follows seek, speed, mute and volume.

## What's new in 7.33

**LazyMapLayers on the portfolio, the CV brought up to date, and cards that move.**

- **7.33.1: A new CV PDF, with its source in the repository.** `assets/cv/Raisul_Sohan_CV.pdf` is rebuilt from the current CV: two A4 pages with the ten tools, LazyEditMirror and Lingopie in the selected work, the new skills and clickable links to the English edition. It used to be made outside the repository and had fallen behind the page; it is now printed from `docs/cv/cv-pdf.html` with headless Edge or Chrome (the command is in the file, and a page that overflows shows a red outline in the browser).
- **7.33.0: LazyMapLayers, ten tools on the CV, animated card art.** LazyMapLayers, the free map design and map animation panel for After Effects, joins the portfolio with a bilingual case study, added once through `rs_sync_new_portfolio_projects()`. The cards of LazyEditMirror and LazyMapLayers are now animated SVGs (`assets/img/lazyeditmirror.svg`, `assets/img/lazymaplayers.svg`): an 8-second loop in CSS keyframes inside the file, so an `<img>` plays it with no video file, and it holds a still frame under reduced motion; everything that matters sits inside the featured card's crop. The CV gains LazyEditMirror and LazyMapLayers among the open-source tools (now ten, with the three browser extensions in one entry so the list stays in even rows), LazyEditMirror in the selected work, project-page links beside GitHub for the Adobe tools, Windows in the profile, and UXP and C# among the skills. `rs_cv_tools_update_v1()` applies the same to a CV that was already saved, once, changing only text that still reads exactly as the theme wrote it.

## What's new in 7.32

**LazyEditMirror on the portfolio.** The Premiere Pro panel that copies a front-camera edit onto the side camera, synced by audio, joins the tools:

- **7.32.0: LazyEditMirror case study, interactive demo and demo animation.** Bilingual case study and card artwork in `assets/img/lazyeditmirror.svg`, added once through `rs_sync_new_portfolio_projects()`. The interactive demo is a new page bundle (`src/js/lazyeditmirror-demo.js`, `src/css/lazyeditmirror-demo.css`, mounted as `LazyEditMirrorDemo`): a small Premiere sequence with the panel beside it, where you cut the pauses out of the front camera, Analyze a side file, Sync, and play both monitors in sync, with the real panel's wording, two-click Sync, one undo step per placement and the advanced sync references. The 18-second demo animation from the LazyEditMirror repository plays in the pop-up from `assets/demo/lazyeditmirror-demo.html`; it has no portrait cut, so `rs_seed_portfolio_demo()` now accepts `''` for the tall file.

## What's new in 7.31

**Lingopie on the portfolio.** A client promo joins the Video & motion projects:

- **7.31.2: CV columns split down the middle.** Profile and Highlights, and Open-source tools and Skills, now take 6 + 6 of the 12-column grid instead of 7 + 5 and 5 + 7, and the job columns use the same gap (`--cv-gap`), so the gutter between left and right runs straight down the centre of the sheet on desktop.
- **7.31.1: Lingopie on the CV.** The promo joins the CV's selected work, before the Showreel. `rs_cv_add_lingopie_v1()` adds it once to a CV that was already saved (the saved copy replaces the defaults), and the defaults carry it for a CV that never was.
- **7.31.0: Lingopie promo case study.** Added the 1:37 Lingopie promo, designed and animated in After Effects, with bilingual case-study copy, its animated WebP sneak peek as the card image, and a link to the watch page at [raisulsohan.github.io/Lingopie-promo-animation](https://raisulsohan.github.io/Lingopie-promo-animation/) (16:9 and 4:5). It is inserted once at the top of the portfolio by `rs_sync_new_portfolio_projects()`.

## What's new in 7.30

**LazyPin on the portfolio.** The native-style Windows 10 & 11 Always-On-Top title-bar utility is now a portfolio project:

- **7.30.1: Animated video WebP thumbnail.** Converted `lazypin-demo.mp4` to a high-efficiency animated WebP (`assets/img/lazypin.webp`) playing the video demonstration continuously on the portfolio card thumbnail.
- **7.30.0: LazyPin case study, interactive demo & CV integration.** Added LazyPin to the portfolio with complete bilingual technical case studies, vector artwork in `assets/img/lazypin.svg`, a 10-second interactive canvas demo with audio in `assets/demo/lazypin-demo.html` and `lazypin-demo-4x5.html`, database auto-sync via `rs_sync_lazypin_project_v1()`, and added to tools in the CV.

## What's new in 7.29

**The CV, at `/cv/`.** The résumé is now a page of the site: a light sheet on the portfolio's dark stage, in the colours of the PDF it stands in for, with the PDF a click away and a print stylesheet that turns the sheet back into the document. One document in one language, the same on both editions.

- **7.29.0: `page-cv.php` and `inc/17-cv.php`.** The content lives in `rs_cv_data()` and is rendered by the template; the page bundle `src/css/cv.css` is built to `assets/cv.min.css` and loaded only there. `rs_seed_cv_page()` publishes the page once per site, so a push is all it takes to put the CV online; the header gains a **CV** link to the right of Portfolio on both editions; the language switcher on the CV goes to the CV on the other edition; `rs_cv_seo()` writes the description and a `ProfilePage` schema. The PDF ships in `assets/cv/`.

## What's new in 7.27

**Nomolos 01 & 02: After Effects, custom illustrations, 3D parallax, and original sound design.** Both documentary films in the Nomolos series showcase their complete production craft: animated and composited in Adobe After Effects, built with handcrafted vector illustrations, choreographed with cinematic 3D parallax and atmospheric glow, and scored with curated SFX, BGM, and underscores composed from free audio resources.

- **7.27.2: Nomolos 01 URL update to underscore.** Update Nomolos 01 GitHub repository and live viewing URLs to `Nomolos_01_Prohibition_animation` across portfolio defaults and sync to live database (`rs_sync_nomolos_ae_rebrand_v2()`).
- **7.27.1: Production craft rebrand & database sync.** Update Nomolos 01 (Prohibition) and Nomolos 02 (The Cobra Effect) across portfolio case studies, metadata, and database posts (`rs_sync_nomolos_ae_rebrand_v1()`) to document the complete Adobe After Effects animation pipeline, bespoke vector illustration assets, multiplane 3D parallax depth, signature lighting/glows, and frame-synchronized sound design.
- **7.27.0: Nomolos 02 · The Cobra Effect joins the portfolio.** The second animated documentary film in the Nomolos series is added to the portfolio showcase: an 8-minute 49-second animated documentary film created, written, directed, and solo-animated by Raisul Sohan across 23 complete scenes.
- **Full portfolio integration:** Dedicated case study pages at `/portfolio/nomolos-cobra-effect/` and `/portfolio/nomolos-prohibition/`, animated WebP card previews, live GitHub repository tracking, and outbound viewing links.

## What's new in 7.26

**Nomolos 01 · Prohibition joins the portfolio.** The first documentary in the Nomolos series is added to the portfolio showcase: a 9-minute 40-second animated documentary created, scripted, directed, and animated by Raisul Sohan, drawn frame-by-frame on an HTML5 canvas in pure JavaScript.

- **7.26.3: “Last worked on” shows the newest work again.** A workflow on the profile repository pushes a daily activity card to its `output` branch, which put that repository at the top of the list by push time while its newest real commit was days old, so the portfolio said “3 days ago” after a day of pushes elsewhere. The newest commit is now looked for across the repositories in push order (`rs_github_fetch_latest()`), counting only the author's own commits, and the look stops at the first repository last pushed before the newest commit found. The stored ETag moved to `latest_list_etag`, so the old pick is not kept behind a 304 after the update.
- **7.26.2: Remove demo project.** Purge ThriveDesk explainer project, media asset, and database records from the portfolio showcase.
- **7.26.1: Author & director attribution.** Prominently credit Raisul Sohan as the creator, director, writer, and solo animator across the portfolio showcase, case study documentation, and database meta sync.
- **Zero video, zero raster images:** Every frame of the 51 sequences is calculated deterministically from time (`t`), enabling instant seeking, single-frame stepping, and dual 16:9 Desktop and 4:5 Mobile layouts without video buffering.
- **Full portfolio integration:** Dedicated case study page at `/portfolio/nomolos-prohibition/`, animated WebP card preview, live GitHub repository tracking, and outbound link to watch the documentary online.

## What's new in 7.25

**LazyMotionToolkit can be tried.** Its project page carries an interactive demo: the panel docked in a mock After Effects with a small comp to work on.

- **Ten tools on a real layer stack.** Click layer bars in the timeline to select them, then run the panel: the **anchor pad** moves the anchor and compensates the position with the layer's scale and rotation, so nothing moves on screen (a rotated Badge is there to prove it); **Head to Line** puts any of the eight auto-orienting heads on a Bézier path and, with Anim, rides the trim; **Auto Box** measures the text as it types on and grows the box, caret and settle animations included; **Fade** applies the seven easing curves with markers; **Stagger** (layers or keyframes only), **Null + Parent**, **Grid Maker** with its guard rails, **Precomp (1:1)** and **(Group)** with their refusals, the **Swatch**, and **LazyPreview Render**. The comp has the traps the manual describes: a locked layer, a layer with its own opacity expression, an animated rotation, a parented tagline. Every tool is one undo step, and Undo (or Ctrl+Z) takes it back.
- **What is drawn, not run.** LazyStrike FX draws its own bolts, flashes and sky flickers (After Effects' Advanced Lightning is not in a browser), the audio-driven style following the peaks of the comp's music, and the preview render is simulated. Nothing is written anywhere.
- **The same fitting:** one entry in `rs_project_demo_kit()`, a page bundle (`assets/lazymotion-demo.min.*`) loaded only where it is shown, the card's Demo menu, the case study's "Try the interactive demo" card and the pop-up player. The demo's sources live beside the animation in `LazyMotionToolkit Visuals/Demo/interactive/`; its `build.mjs` writes the standalone page and this theme's `src/js/lazymotion-demo.js` and `src/css/lazymotion-demo.css`.

## What's new in 7.24

**LazyKick can be tried, and watched.** The LazyKick project page carries an interactive demo, and its demo animation joins the others in both cuts.

- **Try LazyKick** on its project page or in the portfolio's pop-up: the panel docked in a mock Premiere Pro or After Effects. Paste a script (English or Bengali) into the note, press Time to Audio and every line is stamped with the moment it is spoken, press Subtitles and the lines land on a caption track (text layers in After Effects), press play and the note follows the voice word by word while the subtitles show in the monitor; click the ruler to jump. Paste Image drops a screenshot at the playhead (a guide layer in After Effects, an overwrite onto a free track in Premiere Pro, and "no free track" when the playhead already sits on a still), and the Watch Bins tab links a folder to a bin, syncs it, and shows a file dropped into the folder being imported once it has stopped copying, by Auto-Sync or by the next Sync. Tasks, timecodes, note tabs, the text size and the panel's own dialogs work too. Nothing is read, saved or imported.
- **The timing is real.** The demo runs LazyKick's own script-timing code (`client/align.js`, injected unchanged at build) over a voiceover drawn for the demo, so the timecodes, the word highlights and the subtitle cuts are worked out, not typed in. The demo's sources live beside the animation in `LazyKick Visuals/Demo/interactive/`; its `build.mjs` writes the standalone page and this theme's `src/js/lazykick-demo.js` and `src/css/lazykick-demo.css`.
- **The same fitting:** one entry in `rs_project_demo_kit()`, a page bundle (`assets/lazykick-demo.min.*`) loaded only where it is shown, the card's Demo menu, the case study's "Try the interactive demo" card and the pop-up player. That card's second line now describes each project's own demo (the kit's `sub_en`/`sub_bn`) instead of LazyLord's.
- **LazyKick's demo animation** plays from the same Demo button, in both cuts, filled in once on update (`rs_seed_portfolio_demo()`). The 9:16 cut stacks the viewer, the timeline and the panel, with the panel's content enlarged.

## What's new in 7.23

**7.23.2: the same download button for Lazy-Image**, whose latest release carries the Windows zip.

**7.23.1: a download button for LazyScroll, LazySnap and LazyRuler.** Each has releases with a zip to install, so the button goes to the latest release and says Download Free, as LazyLord's and LazyKick's do; the GitHub button stays beside it. The stored entries are brought up to date once (`rs_sync_portfolio_downloads()`).

**Three extensions under their new names, and docs for every project that has any.**

- **LazyScroll, LazySnap, LazyRuler.** QuietScroll, TickerSnap and Ruler for Browser were renamed on GitHub; the portfolio now uses the new names, addresses (`/portfolio/lazyscroll/` and so on) and repositories, and shows their current versions. The stored entries are brought up to date once (`rs_sync_portfolio_renames()`), touching only the fields that carry the name. The old addresses answer with a 301 to the new ones, documentation pages included (`rs_portfolio_redirect_renamed()`).
- **A docs folder without a README of its own** now counts too. Its home page is made by the site: the project's summary, then every page with its first paragraph (`rs_docs_made_html()`). The repository's README joins as the tour the folder is missing, and the pages fall into a reader's order when no README has set one, the user guide before the developer guide (`rs_docs_weight()`). This gives the three renamed extensions their documentation on the site.
- Documentation kept for a repository the portfolio no longer links to is forgotten.

## What's new in 7.22

**7.22.1: new documentation shows up within minutes, pictures and all.** LazyKick's docs landed in its repository after the site had last looked, and a repository without docs was only looked at again four times a day. Now the two-minute GitHub refresh notes when each repository was last pushed to, and any repository pushed to since its last look is looked at again straight away, so docs added to a project appear a couple of minutes after the push. "Fetch now" on the Portfolio screen looks at every repository's docs as well. Screenshots in the docs load as they come into view, and a click on one opens the picture itself rather than GitHub's page for the file.

**Project documentation, on the site.** A project whose repository has a `docs/README.md` now has its documentation here too, at `/portfolio/<project>/documentation/` and a page under it for each file (`/en/portfolio/lazylord/documentation/manual/`). LazyLord is the first.

- **Read from GitHub, not copied.** The pages are the repository's own Markdown, rendered by GitHub's Markdown API in README mode, so an edit pushed there shows up here within minutes and reads as it does there (`inc/16-project-documentation.php`). Each file is fetched and rendered once per version of it (site transients keyed by its blob SHA). The index of pages is refreshed with the GitHub numbers: every five minutes for a repository with docs, asked with ETags so it costs nothing until something changes, and four times a day for one without, in case it gains some. When anything a reader would see changes, the page cache is purged.
- **What counts as a page.** Every Markdown file in `docs/`, the folder's README first as the overview, and any Markdown file at the top of the repository the docs link to (the README, a publishing guide, a testing checklist). The order is the order the docs README links to them in.
- **Links that stay put.** A link to another page of the docs stays on this site; headings keep GitHub's anchors, so a contents list written into the docs lands where it does on GitHub; any other relative link goes to the file on GitHub; images come from the repository. Each page's `lang` follows what it is written in, so a checklist kept in Bengali is marked as Bengali.
- **The page around it.** The stage's dark theme, the pages down the side with the current page's sections under it (following the one being read), previous and next at the foot, and a link to the page on GitHub. On a phone the pages become a row of chips that starts at the current one; tables and code scroll inside their own boxes. It loads none of the portfolio's own scripts.
- **Linked where people look.** A Documentation link sits beside the project's type on its card, beside the role on its page and in the case-study pop-up. The header's EN/BN keeps you on the same page of the docs, hreflang pairs the two editions, and every page is in the sitemap with its own title, description and canonical.

## What's new in 7.20

**The other language is always within reach.** The header already stuck to the top of every page with EN/BN in it; the one place it went missing was a story, where the link sits in the meta row and scrolls away with it.

- **In the reading modal** the story's other-language link comes back in the top-left corner, facing the close button, once the one in the meta row has gone off the top. It is the same link, so it swaps the translation in place exactly as the first one does, and the two are never on screen together.
- **On a story's own page** the header's EN/BN now opens the same story in the other language when it has one (`rs_lang_switcher_data()`), rather than the other edition's front page.
- **Back to top on the portfolio** sits beside the content, as it does on the rest of the site: 24px out from the column's right edge (1180px, or 880px on a project page, which gets a `rs-stage--project` body class), and back in the window's corner when the window is too narrow to leave room out there.
- **Book list on a phone.** The filter bar was held to one row since 7.4.2, and with a 200px search box that row ran past the right edge and dragged the whole page sideways. On a phone the search now takes a row of its own; on a wider screen nothing changed.

## What's new in 7.19

**The activity card's span is the author's to pick.** One year, six months, three months or one month, chosen on the portfolio itself with a picker only a signed-in administrator is shown. One setting (`rs_github_activity_range`) for both editions; six months until something is picked.

- **Each span laid out for itself.** A year takes the whole width with its numbers in a row above it, and on a phone it scrolls sideways, opening on the latest weeks with the weekday names held in place, rather than shrinking to specks. Six and three months sit beside the numbers, the squares growing as the weeks get fewer, up to a size set for each. A month is a calendar page: weekday names across the top, the date in every square, and the rest of this week left open.
- **Picked, shown, served.** The picker saves through `rs/v1/github-range` (administrators only, nonce-checked) and gets the new card straight back, drawn in behind the playhead. The host's page cache is purged at once (`rs_purge_host_cache_soon()`, now shared with the update purge), so readers are handed the new span rather than the one cached before it; the page's own live refresh is held off for half a minute meanwhile, since the cache in front of it may still hold the old card.
- The totals, active days and longest streak count the chosen span; the current streak counts back through everything GitHub sent, so a short span cannot cut it off. Under the card, the dates the span covers.
- The playhead crosses once, on the first view and on a new pick, not on every live refresh.

## What's new in 7.18

**GitHub activity on the portfolio.** A new card under the Toolbox shows the last six months of contributions the way GitHub shades them, with the total, the active days, the longest streak and the current one.

- **Six months, not the year.** Twenty-six weeks, Sunday to Saturday as on the profile, ending with this week. Most of the work is recent, and a whole year would open with a long empty stretch.
- **The same counts as the public profile.** They come from GitHub's GraphQL contribution calendar (`rs_github_fetch_calendar()`), which needs the token already used for the stars and downloads. Without a token the card is simply left out.
- **Kept fresh like the rest.** The calendar is fetched with every two-minute refresh and kept if a fetch fails. The first page built after an update fetches it on the spot (`rs_github_calendar()`), so a cached page never goes out without it. An open page gets the card again with each live refresh and swaps it only when its fingerprint changed; the squares keep their size, so nothing moves.
- **Light markup.** Each day carries only its count. The tooltip works out the date from the grid's first day and shows the count and date on hover or tap. The squares are uncovered left to right behind a playhead the first time the card comes into view, and not at all with reduced motion.
- **Toolbox.** 3D joins Design & motion, TypeScript joins Code & automation, and CEP leaves (the projects that use it already say so). On a wide screen each group sits in one row of six, and in three and three below that, never five and one.

## What's new in 7.17

**7.17.1: an update reaches readers straight away.** The host's page cache (20i StackCache, in front of the server and again at the CDN edge) keeps each page for an hour, and it clears itself when a theme is switched but not when one is updated. So for up to an hour after every release, readers were still handed pages built by the old code. The first request that runs a new version now asks StackCache for a full purge, once per site, from cron so no page view waits on it (`rs_purge_host_cache_on_update()`). On a host without StackCache it does nothing.

**“Last worked on” keeps up with the work.** A push used to reach the portfolio in one to three minutes, and never reached a page that was already open. It now shows up within about twenty seconds, for someone who is already looking too.

- **Two clocks instead of one.** The stars, downloads and releases still refresh every two minutes: they move slowly and cost a request or two per repository. “Last worked on” is asked about every fifteen seconds (`rs_github_latest_ttl()`), on its own (`rs_refresh_github_latest()`).
- **Asking costs nothing until something happens.** The list of repositories is fetched with `If-None-Match`, and GitHub answers 304 whenever nothing has been pushed since the last look. A 304 on a request made with a token does not count against the rate limit, so between pushes the quick clock is free; after one, it costs two requests. The ETag only moves forward once the commit behind it has been read, so a list that came back with a commit that did not is asked for again, not lost behind a 304.
- **The open page keeps asking.** Every twenty seconds while the tab is visible, not at all while it is hidden, and once straight away when it comes back. The endpoint's cache went from sixty seconds to ten, so a crowd on the portfolio still shares one answer between them.
- One refresh of either kind at a time: both write the same option, and two at once would overwrite each other.
- The `X-RS-GitHub` health header on `/wp-json/rs/v1/projects` now reports `latest_checked` alongside `fetched`.
- Truly instant would need GitHub to call the site on every push, which on a personal account means a GitHub App installed on all repositories. Not done: twenty seconds is not something a visitor can tell from instant.

## What's new in 7.16

**One family, as Bichitro Biggan does.** Noto Sans Bengali is gone; the serif carries the whole site.

- It was **130 KB** — a Bengali page fetched 344 KB of font and now fetches 214 KB — and it was there for the dates, the size control, the share buttons and the footer line. Noto Serif Bengali already has every glyph any of them needs, in both scripts, and it was being downloaded anyway for the prose.
- `--rs-sans` is kept as a name and resolves to `var( --rs-serif )`. Sixty rules ask for it, the distinction is worth having back if a second face ever earns its download again, and `var()` is substituted where it is used rather than where it is written — so it follows the serif into the English block on its own.
- The quote card draws its author line and watermark in the serif too; a canvas cannot fall back to a face the page never loaded.
- The three sans `woff2` files, their `@font-face` rules and the sans entry in the service worker's pre-cache list are all removed.
- The size control keeps its bare `sans-serif`. Those are three Latin letters in a system font, and they cost nothing to draw.

- **7.16.5:** on the portfolio, the ball on the speed graph set off the moment the page did — out ahead of a curve that draws itself in over the best part of two seconds, so it travelled over a line that was not there and the path caught up behind it. It now waits for the line. The wait is asked of the animation rather than counted off against the duration in the stylesheet, because the two are not the same clock: a CSS animation starts when its element first renders, and on the live page the curve was still unstarted at forty-eight milliseconds while the ball had already left the first keyframe.
- **7.16.4:** the EN and BN letters sat a pixel high in their pill. `align-items: center` centres the line box, and the line box is not where the letters are: Noto Serif Bengali keeps two thirds of its em above the baseline because Bengali hangs matras up there, and a capital has nothing below the baseline to fill the third that is left. Measured on the live page — ink centre 4.5px against a box centre of 5.5px — and a pixel moved from the bottom padding to the top, so the pill is the height it always was and only the letters shifted. The pill on an article is unaffected: English and বাংলা both have ink below the baseline, and measured dead centre already.
- **7.16.3:** the EN pill in the header is about eighteen pixels tall — its line-height, a hair of padding and a border — and a tap landing just outside it hit nothing. The trick used on the icons does not work here, because they grow their padding and give it back with a negative margin while this one has a border that padding would draw larger; so the hit area is an invisible box of its own, centred over the pill. Measured on the live page: the pill is still 31.3 by 17.8 and nothing moved, a tap three pixels above or below the border now opens the other language, and neither neighbour in that row is covered.
- **7.16.2:** dropping the sans cost a point of accessibility, and it took a Lighthouse run to notice. The menu row under the header is set in `--rs-sans`, and the serif draws a short Bengali word narrower: গল্প came out 14.8px wide and বই 11.7px, against the 24px a touch target is asked for — four of the eight items failed. They now have a `min-width` of 24px rather than padding, because on a phone that row is `nowrap` with a ten-pixel gap and padding wide enough to matter would have left the targets overlapping by six pixels, so a thumb aimed at গল্প would have opened বই. Measured on the live page afterwards: every target at least 24 by 36, ten pixels clear of its neighbours, and the row still 287px inside a 375px screen.
- **7.16.1:** the banner cut from 7.14.1 never actually happened on the live site, and said nothing about it. `rs_ensure_hero_cuts()` stamped its "done" option whether the cut had worked or not, so one failure was permanent and invisible — the likely cause being a WebP banner on a PHP without WebP support, which is now named in so many words. Only a success is remembered now; a failure is kept as a reason, retried at most hourly, and shown on the Theme Settings screen with a button to try again.

## What's new in 7.15

**The font declarations are written into the page.** Bichitro Biggan settles this the same way, and it is the better arrangement: `@font-face` is two kilobytes that decide when six font files may begin, and it had spent two releases in the wrong place.

- 7.14 folded the rules into `assets/style.min.css` to save a render-blocking request, which it did — but it also put every font address behind twenty-seven kilobytes of everything else. They are now built on their own to `assets/fonts.min.css`, which nothing enqueues: `rs_inline_fonts()` reads it and writes it into `wp_head`, so the browser has all six addresses in the same breath as the HTML, and the stylesheet that blocks the first paint is smaller by the same two kilobytes.
- The `url()`s stay relative to `assets/` in the source, because that is where the built file lives; they are made absolute on the way in, since a relative `url()` in an inline sheet resolves against the page and would find nothing.
- The preload in `header.php` is unchanged, and still names one face: the Bengali serif the body text cannot be drawn without. A second preload would only take bandwidth from the first.

## What's new in 7.14

**Weight taken off every page.** A Lighthouse run came back at 72 on mobile. Most of that number was an artefact — the run was signed in, so it measured the admin bar's jQuery, dashicons and `Cache-Control: no-store` rather than anything a reader is sent — but reading past it turned up real freight, and this release is that freight removed.

- **The About page's pictures were on every page of the site.** Its content is printed into the About modal in the footer so the panel can open without a request; the words cost little, the pictures did not. A 300×300 portrait — 112 KB — was being fetched on every visit to every story, for a panel nobody had opened, competing for bandwidth with the fonts the page was actually drawing with. Images in that content are now held back until the modal is opened.
- **`assets/fonts.css` is gone**, its `@font-face` rules built into `assets/style.min.css`. As a file of its own it was a second render-blocking stylesheet, and worse: a font cannot begin downloading until the stylesheet naming it has arrived, so every woff2 on the page was waiting behind an extra round trip.
- **The web app manifest was advertising a 512×512 icon and pointing at the original upload** — 312 KB of PNG that was never 512 anything. `get_site_icon_url()` answers with the full picture when the cut asked for was never made, and the old code labelled whatever came back with the size it had asked for. Icons are now listed at the size they actually are, and `purpose: maskable` is gone: claiming it of an ordinary square icon does not make it one, it just gets the edges cropped off by Android.
- **`apple-touch-icon` was printed twice**, once by the theme and once by WordPress's own `wp_site_icon()`. The theme's copy is gone.
- **The heading banner is cropped on the server now.** CSS shows it in a 1600×300 band, but the file arrived whole — 1024×585 and 124 KB, of which the reader saw a strip. A new `rs-hero` image size matches the band; a banner uploaded before this release keeps the old cut. The `sizes` attribute also said `100vw` on a phone, three rem more than the truth, which on a dense screen was enough to tip the browser into fetching the next cut up.
- **7.14.1:** the banner cut added above only ever applied to a picture uploaded after it existed — WordPress makes the intermediate sizes once and never revisits the library, so the banner already on the site went on being served as "large". The dashboard now cuts it, once, and a second cut at half the width gives the browser a srcset worth choosing from: WordPress only offers candidates that share an aspect ratio, so one band-shaped size on its own meant a phone still fetched the full width.
- **Uploaded pictures are sent with no cache header at all**, so a returning reader re-checks every image on every page — 338 KB of it on the front page. The theme's own files have carried a year since 7.5, but the uploads folder is outside the theme and needs its own rule. Theme Settings now says so and offers to write it, with the block to paste in by hand underneath. It is a button rather than something the theme does on its own: a host that does not permit `Header` in a `.htaccess` answers 500 for everything in that folder, which is a thing to find out while somebody is watching.

## What's new in 7.13

**The language pill now finds the pair it could not.** 7.12 matched a story to its translation on the slug alone, which quietly covered only the part of the archive that was cloned into the English site: a translation published separately gets its own English address, so it matched nothing and carried no button.

- **Three ways of finding the twin**, in order of how much each can be trusted — a link saved on the post; the same slug; or the same id *and* the same publish time to the second. The third is the cloned back catalogue whose English slug has since been rewritten for search, and the timestamp is what makes it safe: after the clone both sites kept numbering on their own, so ids alone would pair whatever happened to be next in each queue.
- **A box on the post editor** for the pairs nothing can work out — a list of the other edition's stories, with the one published closest in time marked, and a line saying how the current pair was found. Saving writes the link on **both** sides, because a pairing only one of the two knows about would offer the reader the translation going and not coming back.
- `hreflang` reads the same lookup, so a pair linked by hand is also what search engines are told about.
- The whole subsystem moved out of `inc/01-theme-setup.php` into `inc/15-the-other-language.php`.

## What's new in 7.12

**The same story in the other language, without leaving the page.** A story that exists in both editions now says so, and the reader can cross between them without losing their place.

- **A language pill on every translated story**, beside the date and the reading time. It appears only when the twin actually exists and is published — a button that lands the reader on a front page rather than the piece they were reading is worse than no button, so most stories carry none.
- **Instant inside the reading modal.** The two editions are two sites on one domain, and both run this theme, so `/en/wp-json/rs/v1/post/<id>` answers in exactly the shape the modal already reads. Clicking the pill fetches the translation from that route and swaps it in: the list stays behind the modal, the address bar becomes the translated story's own, and Back closes it the way it always did. On a story's own page the same pill is an ordinary link to an ordinary page, so it works with JavaScript off.
- **The pairing is the slug**, which is the one thing a story and its translation share — the same lookup `hreflang` has always used, now with a name (`rs_post_twin()`) so the reader is offered what the search engine was already being told about.
- **Fixed: the two editions were writing over each other's lists.** They share one domain and therefore one `localStorage`, while each site hands out its own post ids — a story and its translation are both 190 on this network. Finishing the English piece greyed out the Bengali row in the list, one saved reading position overwrote the other, and the "read later" shelf kept whichever was saved last. Every entry is now named by its edition as well as its id; Bengali keeps the bare number, so nothing saved before this release is lost. "You were reading" and the shelf each show only their own edition's stories.
- The edit buttons no longer appear on a translation opened in the modal: the nonce and the edit route belong to this site, so they were there to fail.
- **7.12.1:** swapping language emptied the story for anyone signed in. Hiding the edit buttons on a translation was done in the markup but not in the line that fills in the dashboard link's address, so `renderPost()` went looking for a button it had just decided not to draw, and the exception took the rest of the function — including the writing — with it. One flag now drives both, and the story's body is put in before any of the trimmings, so a trimming that throws can never again cost the reader the piece.

## What's new in 7.11

**Lazy-Image gets an interactive demo, and the demos become a fitting.** A project page can now carry any project's interactive demo, not only LazyLord's:

- **Try Lazy-Image** on its project page or in the portfolio's pop-up: log in with your own browser (no API key), pick a prompt in English or Bengali and watch it type itself, choose a ratio, press Generate, and the picture is generated, downloaded and dropped onto the timeline by itself — in After Effects or in Premiere Pro, each with its own timeline. The pictures, the coast footage and the comp are the demo animation's own drawing code, injected at build.
- **One fitting for all of them:** `rs_project_demo_kit()` names each project's bundle, markup classes and mount, so adding the next demo is one array entry. The card's Demo menu, the case study's "Try the interactive demo" card and the project page all read from it, and the pop-up player fetches whichever bundle the trigger names, the first time it is asked for.
- **Lazy-Image's demo animation** (7.10.5) plays from the same Demo button, in both cuts.
- **7.11.1 — a pass over the things that were quietly wrong.** No new features; everything below was found by reading the code rather than by anything breaking in public:
  - **Any address ending in `/portfolio` answered 200 with the portfolio page.** `/category/portfolio`, `/2019/07/portfolio` — the pattern behind the template filter was anchored only at its end, and the filter then cancelled the 404. Search engines were free to index the portfolio at endlessly many addresses, none of them carrying a canonical tag. One `rs_portfolio_path()` now answers this question for the template, the title, the header's active state and the `hreflang` pair, anchored at both ends, with a language segment the only prefix allowed.
  - **Uploading `sunset.png` deleted `sunset.jpg`.** WordPress makes an upload's name unique against the extension it arrived with, so two different pictures both became `sunset.webp` and the second overwrote the first — leaving the first attachment pointing at somebody else's photograph. The WebP name is now run through `wp_unique_filename()`.
  - **The English site spoke Bengali where nobody looks.** The front page's meta description, a category's description and the footer line all came from Bengali defaults on `/en/`, because a default is what `rs_option()` falls back to and there was only one of each.
  - **The animation toggle's icon was invisible**, and had been since it was added: the `sparkles` path was written with `\"` inside a single-quoted PHP string, so the escape survived into the markup and `wp_kses()` threw the broken attribute away.
  - **Case study text is no longer pasted into the page as markup.** A project title holding a quotation mark closed the attribute it sat in; the JSON block carrying the case studies could be closed early by a `</script>` in a project's own words. Both now escape.
  - Dragging the portfolio into a new order busts the object cache per row rather than calling `clean_post_cache( 0 )`, which did nothing. `/wp-json/rs/v1/featured` is gone — nothing had called it since 7.4, and it ran `ORDER BY RAND()` for anyone who asked. `/timeline/` no longer parses every post in one request on a cold cache. The read-history list has a limit. The service worker's runtime assets sit in their own capped bucket, so the offline shell cannot be evicted to make room for them.

## What's new in 7.10

**Try LazyLord without installing it.** The LazyLord project page now carries an interactive demo, built on the same drawing code as the LazyLord demo animation (the hero card's layers, the app badges, the logo, the flight curve and its easing), with real buttons around it:

- **Pick layers** on the Figma canvas or in its Layers list (Hero card takes all five, Shift-click adds), choose **All apps, Photoshop, Illustrator or After Effects** in the plugin and press Send: the layers fly only to that app and fill its Layers panel or timeline.
- **Updates in place:** change a colour or the title in Figma and the copies in the apps are marked out of date; send again and the same layer changes, no new copy.
- **Live:** switched on, every change travels to the apps that already hold the layer the moment it is made.
- **The other way:** Send to Figma in Photoshop or Illustrator brings a photo or a sparkle back, and it waits on the Figma canvas as an Incoming card until Place on canvas, as LazyLord does.
- **Reset**, an "Interactive demo" label so nobody mistakes it for a real transfer, and a hint line that suggests the next thing to try, in Bengali and English.
- **Built for every screen:** a wide stage for desktops and a tall one for phones, where the Adobe apps sit behind tabs that count new arrivals; tap, mouse and keyboard (arrow keys move through the choices) all work, and reduced-motion settings place layers without the flight.
- **Costs nothing elsewhere:** the demo is a page bundle (`assets/lazylord-demo.min.*`) loaded only on its project page, starts only when it scrolls near, and its box is sized by CSS alone, so a cached page never shifts. The build now turns any `src/css` or `src/js` file without a numeric prefix into such a bundle.
- **7.10.1:** the case study pop-up on the portfolio shows a "Try the interactive demo" card for projects that have one, and it opens the project page right at the demo. Fixed: closing a case study by clicking outside it left the portfolio unable to scroll, because the site-wide overlay code hid the pop-up before the portfolio's own close could give the page its scroll back. Overlays that close through their own script are now marked `data-rs-self-managed`, and a case study that is already closed still restores the scroll.
- **7.10.2:** a card whose project has both a demo animation and an interactive demo turns its Demo button into a small menu, Video or Interactive. It opens upward inside the card (cards clip), closes on a choice, a click elsewhere or Esc, takes focus to its first choice when opened from the keyboard, and after the video player closes, focus returns to the Demo button. A phone's address bar resizing the window only re-places it; a change of width closes it. A project with only one kind keeps a plain button or link.
- **7.10.3:** the interactive demo opens in a pop-up on the portfolio too, from the card's Interactive choice and from the case study's "Try the interactive demo" card, over the case study when that is open. It shares the demo player: the page bundle loads the first time it is asked for, the wide stage is used when it fits the screen and the tall one otherwise (scrolling inside the pop-up on a phone), arrow keys still move through its choices, and Esc, the close button or a click outside close it and throw the demo away. A new-tab click, or a bundle that fails to load, still goes to the project page.
- **7.10.4:** LazyMotionToolkit's demo animation joins LazyLord's, in both cuts, filled in once on update. The player now measures each demo's own play bar on load instead of assuming 52px, so a demo with a taller bar still fills the frame exactly.
- **7.10.5:** Lazy-Image's demo animation joins them, in both cuts, filled in once on update.

## What's new in 7.9

- **Every project has its own address.** `/portfolio/<slug>/` opens the case study in the pop-up on the portfolio page (the address changes, and Back closes it) and, opened directly, renders a full case study page with its own title, description, canonical link, share image, `hreflang` pair and JSON-LD. Card titles and "Case study" are real links, projects are listed in the sitemap, and an unknown slug is a proper 404.
- **Story timeline archive** at `/timeline/`: every story laid out like a composition, categories as layers and stories as clips as long as their reading time. Empty years fold into a single break, a cursor reads out the date under the pointer, clips show a tooltip and open in the reading pop-up, and the whole thing drags sideways. Linked from the footer.
- **Shareable eases:** `?ease=x1,y1,x2,y2` loads a curve into the speed graph (marked "shared curve"), a Share button copies that link (or opens the phone's share sheet), and a little "ease" word dances along the track with the curve.
- **Ctrl+K / Cmd+K command palette** on every page: stories by title, portfolio projects and site actions (home, portfolio, timeline, a random story, about, search, dark mode, email, language), all from the keyboard.
- **Last worked on:** the portfolio hero shows the latest commit from the author's most recently pushed repository, refreshed with the GitHub numbers. Since 7.9.7 it leaves out this theme's own repository (read from the Theme URI, extendable with the `rs_github_latest_skip` filter), so theme releases never crowd out the actual work, and the label reads "Last worked on" rather than "Now building".
- **GitHub token (7.9.3):** on shared hosting, GitHub's 60-requests-an-hour allowance per IP address is often spent by other sites, and the numbers come back 403. A read-only token can be saved from the notice on the Portfolio screen (or set as `RS_GITHUB_TOKEN` in `wp-config.php`), and the notice now says when a failure is the rate limit.
- **Live GitHub numbers (7.9.4):** the portfolio may come from the full-page cache, so after it loads the browser asks `rs/v1/github` for fresh stars, downloads, versions and the latest commit, and swaps in only what changed. With a token the server asks GitHub again once the numbers are two minutes old; the cron event stays as a twelve-hour safety net. Cards, project pages and the live refresh share one renderer, so the swap is seamless in both languages.
- **LazyLord's new look (7.9.5):** the LazyLord card, pop-up and project page now show the animated artwork from the LazyLord README, reframed to 16:9: the new L symbol builds itself, the wordmark wipes in, then a transfer runs along the wire from Figma to After Effects; since 7.9.6 the logo fades and builds again every eight seconds. Pure CSS inside the SVG, so it plays in a plain `<img>` and stays still for reduced motion. Theme images now carry the theme version in their address, so redrawn artwork gets past the one-year browser cache.
- **Watch the demo (7.9.8):** a project can carry a demo animation, a landscape 16:9 page and an optional portrait 9:16 cut, set in the dashboard. A Demo button on its card, in the case study pop-up and on its project page opens a player that loads the demo only when asked, loops it, fits any screen, gives portrait screens the 9:16 cut and swaps cuts when a phone turns. Esc or a click outside closes it and the demo is unloaded, so nothing animates in the background; the page's own shortcuts stay quiet while it plays. LazyLord ships with its demo in `assets/demo/`, filled in once on update.

## What's new in 7.8

**Nine small delights for a motion designer's site.**

- **Ease presets:** Linear, Easy Ease, Ease Out, Snappy and Overshoot glide the speed graph into shape, and a Copy button puts the live `cubic-bezier()` on the clipboard.
- **Transport keys:** with the pointer over the hero, `Space` plays and pauses the timeline, `J` and `L` run it backwards and forwards (press again to go faster), `K` stops. A speed badge sits beside the timecode.
- **Layer switches:** every timeline layer has an eye that hides it and a lock that pins its keyframes.
- **Type `render`** anywhere on the portfolio: a Render Queue slides up, crawls through its last frames the way renders do, and finishes with confetti.
- **Missing Footage 404:** a lost address now shows After Effects' colour bars, names the missing "file", and offers Relink and search.
- **Live GitHub numbers** on tool cards: stars, total release downloads and the latest version with its age, plus a downloads total in the hero. A cron event refreshes them twice a day, so pages never wait on GitHub.
- **Hover-scrub video cards:** moving across a video thumbnail flips through YouTube's stills with a playhead line, loaded only on hover.
- **Before & after slider** in a case study, for any project given a Before and an After image in the dashboard.
- **Render complete:** finishing a story turns the reading progress bar and its label green.

## What's new in 7.7

**The hero is now a toy.** On `/portfolio/` the speed graph and the timeline respond to the pointer, for mouse and touch alike:

- **Drag the speed graph's handles** to reshape the ease. The influence percentages, a live `cubic-bezier()` value and a ball travelling with the new easing all follow as you pull; double-click to restore the classic ease.
- **Drag keyframes along the timeline** and their layer bar stretches with them. **Grab the playhead** (or click the ruler) to scrub, with a timecode that counts real frames; keyframes flash as the playhead crosses them, and playback resumes a moment after you let go.
- **A first-visit nudge:** the graph handle pulls itself out and back once, pulsing rings mark the handles, and labels invite a drag ("ধরে টানুন তো!", "আমাকে ধরুন"). The first touch retires them for good.
- Pauses while off screen, and honours reduced-motion settings.

## What's new in 7.6

**The portfolio becomes a showreel.** `/portfolio/` is rebuilt as a dark stage in the visual language of the GitHub profile, in both site themes:

- **A motion designer's hero:** an animated After Effects-style speed graph, a timeline whose playhead scrubs across keyframes for motion design, automation and open source, and live counts of projects worked out from the portfolio itself.
- **A toolbox strip** with Ae, Pr, Ps, Ai and Figma beside the code stack.
- **Image-first project cards** in each project's own colour, with a glow that follows the pointer. The first project in the admin order becomes the full-width featured card; drag another to the top to feature it.
- **In-place pagination** that never reloads: the featured card on its own row with four projects under it, four to each page after; category filters with live counts; cards rise in as a page changes.
- **The case study pop-up** joins the same dark stage, and emoji icons give way to keyframe-diamond markers.
- Respects reduced-motion settings and works from 375 px phones up.

## What's new in 7.5

**7.5 is the largest release in the theme's history.** It closes the one bug that mattered most, hardens the site end to end, teaches search engines about both languages, cuts the front-end payload by nearly half, and rebuilds the codebase so the next ten releases are easier than the last one. Nothing needs configuring: update the theme and it takes care of itself.

### 🔗 Every story reachable again
- **Permalinks that always resolve.** The multisite `/blog` clean-up left WordPress with rewrite rules that no longer matched the theme's own links, and every story answered 404 to search engines while the reading modal quietly hid it. The rules are now rebuilt automatically on every theme update (`rs_flush_rewrite_on_update`), so this can never silently return.
- **Old links keep working.** The date-based addresses that lived in the sitemap, the feed and years of shared links now 301 to the story's current URL instead of dying.
- **The "random story" button, the 404 suggestions and the sitemap** all point at addresses that open.

### 🛡️ Hardened by default
- Security headers on every page: `Strict-Transport-Security`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`; the PHP version banner is gone.
- The public users endpoint and the author archive no longer hand out the account name.
- Comments, pingbacks and the empty comments feed are closed for good; the service worker never caches the dashboard, the login screen or previews.

### 🌐 Speaks to search engines in two languages
- `hreflang` pairs the Bengali site and `/en/` on the list of writing, categories, pages and every story that exists in both languages, with `x-default` on the Bengali original.
- **Portfolio and Privacy are real pages** on both sites (created on first load), so they carry a canonical tag, share tags and a description like everything else.
- **Wide share cards.** A new 1200×630 `rs-share` image size feeds Open Graph and X's `summary_large_image`; smaller pictures fall back to the compact card.

### ⚡ Lighter and faster
- **A real build.** Styles and scripts are minified from sources: the stylesheet shrank from 88 KB to 56 KB and the script from 99 KB to 44 KB before compression.
- One font preload instead of two; the AJAX pagination fragment is now CDN-cacheable; the view counter survives a closed tab (`keepalive`); the offline caches are capped so they cannot grow forever.

### ♿ Friendlier to every reader
- Larger tap targets in the header, a two-row header on phones so the name and the links never collide, `inert` behind open modals so keyboard and screen-reader users cannot wander into the page beneath, a theme toggle that announces its state, and a status-bar colour that follows dark mode.
- **A proper print stylesheet** for the readers who print the long essays, with link addresses spelled out.
- **A privacy page**, in Bengali and English, that says exactly what stays in the browser and what the site counts.

### 🔎 Search that understands Bengali spelling
- য়/য, ড়/ড, ঢ়/ঢ, nukta and joiner variants all match one another, so a story is found however the reader (or the author) happened to type the word.

### 🧱 A codebase built to last
- `functions.php` is now a 70-line loader; the theme lives in fourteen focused files under `inc/`, the stylesheet in 22 files under `src/css/` and the JavaScript in 28 files under `src/js/`, joined by `npm run build` into the two files the site loads.
- GitHub Actions checks every push: PHP syntax on 8.0 to 8.3, a fresh build, and matching version numbers. Tested up to WordPress 7.1.

**Upgrading:** update from the dashboard as usual, then purge your CDN or page cache once so the new pages and headers reach everyone.

---

## Installation

1. Upload the `raisul-sohan` folder by navigating to **Appearance -> Themes -> Add New -> Upload Theme** in your WordPress dashboard, or extract it directly into `wp-content/themes/`.
2. **Activate** the theme.
3. Go to **Settings -> Permalinks**, select **Post name**, and hit **Save Changes**. This is mandatory for the individual post URLs to work correctly.
4. In **Settings -> Reading**, ensure "Your homepage displays" is set to **Your latest posts**.

From now on, simply publish your writings as standard Posts, and they will automatically appear in the beautiful grid.

---

## Settings

You can customize the theme via **Appearance -> Theme Settings**:

| Setting | Function |
|---|---|
| Posts per page, writing list | Number of posts on a page of the list at `/writing/` (1-100) |
| Posts per page, archives | Number of posts to display in categories, tags, and search results (1-100) |
| Heading text | The typewriter heading effect. Enter multiple phrases separated by commas to rotate them, or a single phrase to keep it static. |
| Heading image | Replaces the heading text with a banner image. It automatically crops to a 1600x300 ratio. You can drag to adjust the focal point on the settings page. |
| Email | The email address copied to the clipboard when a reader clicks the email icon in the header. |
| Facebook URL | Your Facebook profile/page link. Leave empty to hide the icon. |
| LinkedIn URL | Your LinkedIn profile link. Leave empty to hide the icon. |
| Footer text | Copyright text. Use `{year}` to dynamically display the current Bengali year. |
| Google verification code | The `content` value from your Google Search Console `google-site-verification` meta tag. Leave empty to disable. |
| About page | Select a static Page to serve as the "About" content, which opens elegantly in a modal. |
| Share image | The default fallback Open Graph image used when a post is shared on social media and doesn't contain any images of its own. Needs to be 600x600 or larger. |

*Note: **Featured summary length** and **Enable smooth animations** live in the native WordPress Customizer (**Appearance -> Customize -> Featured Post Settings**), where a change can be seen against the real post as it is made. Each setting lives on exactly one screen: `rs_settings_save()` writes every field on the Theme Settings page on each save, so a setting listed on both screens would be silently overwritten by whichever was saved last.*

The site title (centered in the header) is pulled from **Settings -> General**, and the author's name in the modal is pulled from the **Display name** in **Users -> Profile**.

---

## How It Works

- **Modal Reading Experience:** Clicking on a post opens it in a distraction-free modal, while the browser URL intelligently updates to the post's actual permalink. Hitting the back button closes the modal and restores the homepage URL seamlessly.
- **Direct Access:** If a reader visits a post's URL directly or comes from a search engine, `single.php` loads the post as a full page that visually mimics the modal experience. 
- **Server-Side Search:** The search feature operates via a custom REST API endpoint (`/wp-json/rs/v1/search`), highlighting matched keywords. Whether you have 200 or 600 posts, the page weight remains incredibly light.
- **AJAX Pagination:** Clicking pagination links doesn't trigger a full page reload. Instead, the server fetches just the new list (`?rs_ajax=1`) and updates the grid instantly. The URL updates, meaning back buttons and shared links work perfectly.
- **Bengali Dates:** Dates are automatically rendered with Bengali digits. Month abbreviations are managed by the `rs_bn_months()` function.
- **Animations & Featured Posts:** The site features smooth fade-up animations on load. Readers can toggle this using the toggle button. The featured post is fetched via AJAX immediately after page load to prevent caching issues.
- **Typography Controls:** The text size controls (A- A A+) save the reader's preference in the browser's local storage for future visits.
- **Dynamic Color Themes:** Readers can choose the site's accent color. A sophisticated algorithm calculates the entire color palette based on this single choice, adjusting contrasts to guarantee a WCAG compliant 4.5:1 ratio. **No matter what color is picked, the text remains highly readable.**
- **Read History:** Posts the reader has already opened appear faded in the list. This relies purely on local browser storage (the most recent 200 posts, oldest dropped first) and tracks no personal data.
- **Smart Recommendations:** At the bottom of each post, three random posts from the same category are displayed, keeping content discovery fresh rather than just showing chronological next/previous posts.
- **"Read Later" Shelf (পরে পড়ব):** A bookmark button on every list row and in every post's share bar. Saved stories appear in their own list at the top of `/writing/`, newest first, each with a button to take it back off. Stored entirely in the reader's own browser (up to 50), so it needs no server, no account, and works on a fully cached page. This is the deliberate counterpart to the two automatic lists: "already read" and "resume reading" both watch what the reader does, while this one records what they intend to do.
- **"Resume Reading" System:** If a reader leaves halfway through a post, a smart notification will appear at the top of `/writing/` (or via a toast if they close the modal) offering to resume exactly where they left off. 
- **Progress Bar & Time Left:** A reading progress bar tracks the scroll depth, and a dynamic "Time Left to Read" indicator actively updates as the reader scrolls.
- **Smart Copy Attribution:** Copying text from an article automatically appends the author's name and a link back to the post, provided the copied snippet is over 60 characters.
- **Reading Time & Summaries:** Automatically calculated on the first load and cached in post meta to avoid heavy server processing on archive pages.
- **Native View Counter:** The theme tracks "Readers" (unique browsers) and "Reads" (total views) natively via a REST API endpoint (`POST /wp-json/rs/v1/view/<id>`). This bypasses page caching and accurately counts real human interactions. Logged-in editors are excluded from the counts.
- **Its Own Statistics:** Dashboard › Statistics shows what both editions are read and looked at for, from where, on what and how far down, from three tables of hourly totals the browser reports to (`rs/v1/hit`, `rs/v1/depth`, `rs/v1/event`). No address, cookie or identifier is stored, and editors are left out.
- **Frontend Quick Edit:** Logged-in admins can edit a post's text directly from the reading interface without jumping into the heavy backend dashboard, complete with save protections and revision history integration.
- **Auto Image Optimization:** Uploaded JPG/PNG images are natively converted to WebP, auto-resized to max 1600px width, and optimized for quality directly within the theme, entirely replacing the need for image optimization plugins.

---

## Digital Book Library

The theme includes a specialized system for tracking and displaying your reading list natively, powered by a custom `rs_book` post type.

- **Digital Bookshelf View:** Readers can toggle between a classic list and an interactive "Digital Bookshelf" (`page-book-list.php`). The shelf view renders completely in CSS (no images required). Book spine colors are procedurally generated using a hash of the book's genre, and heights vary realistically based on the length of the book title.
- **Client-Side Search & Filters:** A lightning-fast, real-time search box instantly filters books by title and author with autocomplete suggestions. You can also filter by Genre and Author dropdowns.
- **Seamless AJAX Pagination:** Book lists paginate instantly without page reloads, mimicking the smooth navigation style of the main site.
- **Native Author Management:** Instead of a complex taxonomy, authors are managed via dynamic meta-queries. The WordPress backend features a clean UI to select existing authors from a dropdown or add new ones on the fly.
- **GitHub Auto-Updater:** The theme includes a built-in self-updater (`inc/github-updater.php`) that hooks into WordPress's native update system. When a new version is pushed to GitHub, the standard "Update Available" notice appears in the dashboard — no third-party plugins required. The download is pinned to the **commit SHA**, not to the `main` branch: a branch archive is served from a GitHub cache that can still hold the previous snapshot shortly after a push, which would make WordPress install the old copy and report success. A commit's archive address changes whenever its content does, so it can never be stale.

---

## Bilingual Portfolio & Case Study Showcase

The theme features a dedicated multidisciplinary portfolio template (`page-portfolio.php`) designed to showcase creative and engineering work simultaneously:

- **Bilingual Experience:** Automatically adapts copy, badges, and project metadata between Bengali (`/portfolio/`) and English (`/en/portfolio/`) based on `rs_is_en()`.
- **Interactive Case Study Pop-up Modal:** Clicking on any project card opens a distraction-free pop-up modal containing the complete case study: context, challenges, solutions, creative workflow, key highlights, and technology stack.
- **Direct Preview Outbound Links:** Cards feature direct buttons to immediately open the original destination in a new tab: YouTube/Vimeo for videos, live websites for web projects, and GitHub repositories for extensions and scripts.
- **Multidisciplinary Showcase:** Categorized into Video Editing & Motion Graphics, Web Development, and Browser Extensions/Plugins/Scripts.
- **Client-Side Live Filtering:** Instant tab filtering with zero page reload and pure vanilla JavaScript.
- **Dynamic Theming Support:** Adheres strictly to the site's design tokens and automatically adapts to dark, light, and custom user accent color schemes.

---

## SEO Optimization

Everything you need for SEO is built right into the theme, eliminating the need for bulky plugins:

- **Open Graph & Twitter Cards:** Automatically generated for posts, homepages, categories, and tags. Descriptions are dynamically pulled from the post content.
- **Smart Share Images:** The theme looks for a featured image, then the first image inside the post, and finally falls back to the default image set in the settings. Images are sent at `medium` size to ensure compact, text-focused preview cards on social media.
- **JSON-LD Structured Data:** Automatically generates `BlogPosting` schema including titles, dates, authors, and language, plus a `BreadcrumbList` on posts and category/tag archives so results can read `raisulsohan.com › গল্প › …` instead of a bare URL. The front page also declares `WebSite` with a `SearchAction` describing the site's own search. *(Note: Google stopped rendering the sitelinks search box for `SearchAction` in late 2023. It is kept because it is accurate and other consumers still read it — the visible gain here comes from the breadcrumbs.)*
- **Smart 404 Recovery:** A stale link's own address describes what the reader wanted, so the missing page uses it. The requested slug is broken into words and compared against every published post's slug — the only reliable comparison on this site, since slugs are romanised while the writing is Bengali. Words that are ordinary *on this site* are discounted using a frequency count taken from the slugs themselves rather than an English stopword list, and only the joint-best matches are offered, never padding. Falls back to three random posts when nothing resembles the request. This covers what WordPress's own `redirect_guess_404_permalink()` cannot: a word changed in the middle, a word dropped, or two posts it could equally have been.
- **Canonical URLs:** Handled gracefully across paginated archives so they are never flagged as duplicate content.
- **Smart `noindex`:** Date and author archives are set to `noindex` to prevent diluting search rankings with duplicate homepage content.

*Note: If you activate a dedicated SEO plugin like Yoast or Rank Math, the theme's native meta tags will gracefully disable themselves to prevent duplication.*

**Manual Steps Required:** 
Submit `/wp-sitemap.xml` (natively generated by WordPress) to **Google Search Console**, ensure **Settings -> General -> Site Language** is set correctly, and clear Facebook's Sharing Debugger cache if you ever change the default share image.

---

## Good to Know

- **Self-Hosted Fonts:** Noto Serif Bengali (story text), Inter and Anek Bangla (headings and the interface) are served locally from `assets/fonts/`. No external requests are made to Google Fonts, ensuring maximum privacy and speed.
- **Asset Caching:** A small `.htaccess` inside the theme folder tells browsers to keep the stylesheet, script, fonts and images for a year, so returning readers stop re-checking every file on every page. Cache busting is handled by the `?ver=` query string, which carries `RS_VERSION` — **so bump the theme version whenever you change `style.css` or `app.js`, or returning readers will keep the old copy.** Both blocks are wrapped in `IfModule`, so a server without `mod_headers`/`mod_expires` simply ignores them.
- **Block Editor Disabled:** The theme forces the Classic Editor interface using the `use_block_editor_for_post_type` filter because the reading experience is designed for clean, prose-heavy text. 
- **Graceful Degradation:** If JavaScript is disabled, the site won't break. Modals gracefully fall back to full-page loads, and pagination links work like standard links.
- **Admin Toolbar Language:** The top admin toolbar matches your personal profile language (Users -> Profile -> Language) rather than forcing the site's frontend language, ensuring an accessible dashboard experience.

---

## File Structure

```text
raisul-sohan/
├── .htaccess              Long-lived cache headers for the theme's own assets
├── style.css              Theme header only (the stylesheet is built, see below)
├── functions.php          Constants, then loads every inc/NN-*.php in order
├── inc/
│   ├── 01-theme-setup.php … 23-work-log.php   The theme, one file per area
│   ├── github-updater.php Self-updater: checks GitHub for new versions
│   └── portfolio-cpt.php  Portfolio post type, meta boxes, admin reorder
├── src/
│   ├── css/               Stylesheet sources, one file per section (built in name order)
│   └── js/                JavaScript sources, one file per feature (share one closure)
├── scripts/build.js       Joins and minifies src/ into assets/*.min.*
├── scripts/map-demo-sync.js   Copies the map animation demos into assets/demo/map-animation/
├── assets/
│   ├── style.min.css      Built stylesheet (committed; do not edit by hand)
│   ├── app.min.js         Built JavaScript (committed; do not edit by hand)
│   ├── editor.css         Classic editor typography styles
│   ├── fonts.css          Self-hosted @font-face declarations
│   ├── fonts/             Noto Serif Bengali, Inter and Anek Bangla (woff2 files)
│   ├── img/               Portfolio artwork
│   ├── demo/              Demo animations; map-animation/ is played by /map-animation-demo/
│   └── cv/                The CV as a PDF, linked from /cv/
├── header.php / footer.php   Document header, footer and modal shells
├── index.php / single.php / page.php / 404.php   Templates
├── page-index.php / page-portfolio.php / page-book-list.php / page-timeline.php / page-cv.php   Page templates
├── sw.js / offline.html   Service worker and offline fallback
└── .github/workflows/ci.yml   PHP syntax, built-asset and version checks
```

### Building the assets

The site loads `assets/style.min.css` and `assets/app.min.js`, which are generated from `src/css/` and `src/js/`. After editing anything under `src/`:

```bash
npm install
npm run build
```

Then bump the version in `functions.php` (`RS_VERSION`), `style.css` (`Version:`), `package.json` and the README badge, and commit the built files together with the sources: the theme updates itself straight from this repository, so what is committed is what the live site serves. `npm run check` (also run by CI) fails when the committed build is out of date.
