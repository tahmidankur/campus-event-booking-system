---
name: Campus Events
description: "Wristband: a clean, light booking tool where the colour lives only in thin event wristbands."
colors:
  ground: "#f5f6fa"
  surface: "#ffffff"
  surface-2: "#eef0f6"
  surface-3: "#e2e5ef"
  line: "#e3e5ef"
  line-2: "#cfd3e3"
  ink-navy: "#1f2346"
  ink-2: "#474c70"
  ink-3: "#5c6187"
  on-shell: "#ffffff"
  on-shell-2: "#c9cbe0"
  navy-hover: "#30366a"
  accent-violet: "#6b4dff"
  accent-text: "#4b30d9"
  accent-soft: "#ece8ff"
  ok: "#1d7a43"
  ok-soft: "#e1f4e8"
  bad: "#b3261e"
  bad-soft: "#fde8e7"
  star: "#f2a900"
  band-violet: "#6b4dff"
  band-violet-deep: "#4a2fd6"
  band-orange: "#ff7a1a"
  band-orange-deep: "#a34800"
  on-band-orange: "#2a1400"
  band-teal: "#00a99d"
  band-teal-deep: "#00756d"
  on-band-teal: "#00221f"
  band-lime: "#6fbf2a"
  band-lime-deep: "#3b7110"
  on-band-lime: "#142600"
  band-pink: "#ef4f91"
  band-pink-deep: "#b01f5c"
  band-sky: "#2f9be8"
  band-sky-deep: "#1264a3"
  on-band-sky: "#04223a"
  band-amber: "#f5b70a"
  band-amber-deep: "#855e00"
  on-band-amber: "#2b1d00"
typography:
  display:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "clamp(64px, 7vw, 84px)"
    fontWeight: 800
    lineHeight: 0.9
    letterSpacing: "-0.045em"
  headline:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "clamp(32px, 3.6vw, 46px)"
    fontWeight: 800
    lineHeight: 1.12
    letterSpacing: "-0.022em"
  title:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "clamp(22px, 2.1vw, 28px)"
    fontWeight: 800
    lineHeight: 1.12
    letterSpacing: "-0.022em"
  title-small:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "18px"
    fontWeight: 700
    lineHeight: 1.3
    letterSpacing: "-0.01em"
  figure:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "36px"
    fontWeight: 800
    lineHeight: 1.1
    letterSpacing: "-0.035em"
    fontFeature: "tnum"
  lede:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "18px"
    fontWeight: 400
    lineHeight: 1.6
  body:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.6
    fontFeature: "tnum"
  label:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "14.5px"
    fontWeight: 700
    lineHeight: 1.6
  meta:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "14px"
    fontWeight: 600
    lineHeight: 1.6
  band-print:
    fontFamily: "Figtree, Segoe UI, system-ui, -apple-system, sans-serif"
    fontSize: "13.5px"
    fontWeight: 700
    lineHeight: 1.2
  mono:
    fontFamily: "ui-monospace, SF Mono, Menlo, Consolas, monospace"
    fontSize: "0.88em"
    fontWeight: 400
rounded:
  xs: "10px"
  sm: "12px"
  md: "16px"
  lg: "22px"
  pill: "999px"
spacing:
  xs: "8px"
  sm: "14px"
  md: "18px"
  lg: "32px"
  xl: "64px"
  gutter: "clamp(18px, 4vw, 48px)"
  wrap: "1240px"
components:
  button-primary:
    backgroundColor: "{colors.ink-navy}"
    textColor: "{colors.on-shell}"
    typography: "{typography.label}"
    rounded: "{rounded.sm}"
    padding: "12px 18px"
  button-primary-hover:
    backgroundColor: "{colors.navy-hover}"
  button-ghost:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.sm}"
    padding: "12px 18px"
  button-ghost-hover:
    backgroundColor: "{colors.surface-2}"
  button-danger:
    backgroundColor: "{colors.bad}"
    textColor: "{colors.surface}"
    rounded: "{rounded.sm}"
    padding: "12px 18px"
  button-small:
    rounded: "{rounded.xs}"
    padding: "8px 12px"
  button-light:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.sm}"
  button-light-hover:
    backgroundColor: "{colors.accent-soft}"
  chip:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.pill}"
    padding: "7px 14px"
  chip-active:
    backgroundColor: "{colors.ink-navy}"
    textColor: "{colors.surface}"
  tag-ok:
    backgroundColor: "{colors.ok-soft}"
    textColor: "{colors.ok}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  tag-bad:
    backgroundColor: "{colors.bad-soft}"
    textColor: "{colors.bad}"
    rounded: "{rounded.pill}"
    padding: "3px 10px"
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-navy}"
    typography: "{typography.body}"
    rounded: "{rounded.sm}"
    padding: "12px 14px"
  panel:
    backgroundColor: "{colors.surface}"
    rounded: "{rounded.lg}"
    padding: "clamp(20px, 3vw, 30px)"
  event-row:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.md}"
    padding: "12px 18px 12px 12px"
  datebox:
    rounded: "14px"
    size: "64px"
  wristband-meter:
    rounded: "{rounded.sm}"
    height: "12px"
  wristband-meter-large:
    height: "18px"
  wristband-strip:
    typography: "{typography.band-print}"
    height: "36px"
    padding: "0 76px 0 20px"
  top-bar:
    backgroundColor: "{colors.ink-navy}"
    textColor: "{colors.on-shell}"
    height: "68px"
  nav-link:
    textColor: "{colors.on-shell-2}"
    rounded: "{rounded.pill}"
    padding: "8px 14px"
---

# Design System: Campus Events

## Overview

**Creative North Star: "The Wristband"**

Booking a place puts a band on your wrist. Campus Events is a clean, light working product: a cool white ground, white surfaces drawn with one-pixel cool hairlines, deep ink navy for the top bar, text and primary buttons, and one friendly variable sans set in sentence case with tabular figures. All of the warmth lives in thin event wristbands. Each category owns a band colour, every places meter is a Tyvek band with a snap-tab end, and every booking is drawn as a full wristband carrying its reference. A cancelled booking keeps its band, drawn cut through, so the record never disappears.

Density is calm and tool-like. Rank comes from weight and ink rather than from big sizes: the type scale is short, headings sit at weight 800, and secondary text steps down through two quieter navies. Depth is mostly hairlines and tonal surfaces; soft shadows appear only on the few lifted objects (the lanyard pass, the sticky booking card, the hovered row). Motion is one duration (240ms) with one small settle, reserved for the snap tab clicking shut and things snapping in.

The world refuses the loud poster look the previous risograph design used, and the ticketing default of photo cards on a gradient hero. Photography is optional per event and sits inside the band-soft tint when absent.

**Key Characteristics:**
- Cool white ground, white surfaces, 1px cool hairlines, 12/16/22px radii.
- Deep ink navy carries structure: top bar, footer, text, primary buttons, active chips.
- Category colour appears only as strips, swatches, dots, meters and soft tints, never as a surface ground.
- One band number per event ("No. 002") and per booking ("CB-1"), used everywhere that event or booking appears.
- Figtree variable, self-hosted, sentence case, tabular figures throughout.
- One motion duration with a small settle, off under reduced motion.

## Colors

A cool, nearly colourless navy-and-white tool with a seven-colour wristband palette held entirely in thin strips.

### Primary
- **Deep Ink Navy** (ink-navy): the structural colour. Top bar and footer ground, all heading and body text, primary buttons, the active filter chip, the active admin tab, and the toast. In the dark theme it becomes the text colour's opposite: the shell darkens and primary buttons switch to violet (see sidecar dark theme).
- **Navy Hover** (navy-hover): primary button hover only.

### Secondary
- **Band Violet** (accent-violet / band-violet): the one non-category accent. Focus rings (3px outline, 2px offset), input focus borders, caret, checkbox accent, empty-state icons, and the Academic band. Never used as a large fill outside a band strip.
- **Link Violet** (accent-text): link and text-link colour; 7.1:1 on the ground.
- **Violet Mist** (accent-soft): focus halo (3px), selection, form messages, notice icon tiles, avatar background.

### Tertiary: the wristband palette
Each band has a strip colour, a deep shade safe for text on white and band tints, and an ink printed on the band itself. `categoryInk()` maps Academic to violet, Music to orange (tangerine), Social to teal, Sport to lime; any other category cycles pink, sky, amber by id.
- **Band Violet** (band-violet, deep band-violet-deep, printed in white).
- **Tangerine** (band-orange, deep band-orange-deep, printed in on-band-orange).
- **Lagoon Teal** (band-teal, deep band-teal-deep, printed in on-band-teal).
- **Field Lime** (band-lime, deep band-lime-deep, printed in on-band-lime).
- **Pop Pink** (band-pink, deep band-pink-deep). Its printed ink is not canonized here: the build prints white on it at 3.39:1, which fails AA. Use a dark printed ink that clears 4.5:1.
- **Sky** (band-sky, deep band-sky-deep, printed in on-band-sky).
- **Amber** (band-amber, deep band-amber-deep, printed in on-band-amber).

Each band also derives two tints on the element: band-soft (12% band into the surface; 18% in dark) for date boxes, tags, meter tracks, card art fallbacks and the hero meta box, and band-line (34%; 40% in dark) for meter outlines and hovered card borders. In dark, text on tints uses the band mixed 55% into white.

### Neutral
- **Cool Ground** (ground): page background, scrollbar track, the pass's lanyard slot.
- **White Surface** (surface): every card, panel, row, input and dialog.
- **Mist** (surface-2): table headers, quiet panels, countdown cells, ghost hover, count pills.
- **Fog** (surface-3): base for faded past and cancelled bands, empty strength segments.
- **Hairline** (line) and **Firm Hairline** (line-2): card borders and dividers; input, chip and ghost-button borders and dashed ticket-stub seams.
- **Slate Ink** (ink-2) and **Quiet Ink** (ink-3): secondary text, meta lines, labels; ink-3 holds 5.2:1 or better on every light surface.
- **Shell Text** (on-shell, on-shell-2): text on the navy bar and footer.
- **State colours**: ok/ok-soft for confirmed and "you booked", bad/bad-soft for cancelled, low places and destructive actions, star for ratings.

### Named Rules
**The Strip-Only Rule.** Band colour fills only thin, wristband-shaped things: strips up to 38px tall, 6–7px swatches, meters, segmented bars, the 20px count badge and the 6px footer stripe. It never becomes the ground of a card, panel or section, and the only band-coloured button is the dark theme's violet primary. Larger areas take the band-soft tint at most.

**The Printed Band Rule.** Text may sit on a full band colour only when it is printed on a wristband strip (booking wristband, card band, hero band, auth band stack), in that band's on-band ink at 13.5px weight 700, and that ink must clear 4.5:1.

**The One Number Rule.** An event carries one "No. 000" and a booking one "CB-n"; show the same number on every surface where it appears.

## Typography

**Display Font:** Figtree variable, 300–900, self-hosted woff2 (with Segoe UI, system-ui, -apple-system, sans-serif)
**Body Font:** Figtree (same stack)
**Label/Mono Font:** ui-monospace stack, only for inline code and the demo account credentials

**Character:** A friendly, round geometric sans used at one family across the whole product; sentence case everywhere, tabular figures on by default so dates, counts and places line up.

### Hierarchy
- **Display** (800, clamp(64px, 7vw, 84px), 0.9): the big day number on the lanyard pass only. Related one-offs: the 56px places-left figure on the booking card, the 42px rating score.
- **Headline** (800, clamp(32px, 3.6vw, 46px), 1.12): page h1. The home intro and event detail h1 stretch to 54px / 50px with tighter tracking (-0.03em, line-height 1.05).
- **Title** (800, clamp(22px, 2.1vw, 28px), 1.12): section h2; panel h2 at 21px.
- **Title small** (700, 18px, 1.3): row, notice and card h3; ticket h3 at 20px, card h3 at 19px.
- **Figure** (800, 36px, -0.035em): admin KPI values; profile figures at 32px.
- **Lede** (400, 18px, max 62ch) in ink-2 under page heads.
- **Body** (400, 16px, 1.6): running text; FAQ answers capped at 60ch.
- **Label** (700, 14.5px): form labels, chips; buttons at 15.5px 700.
- **Meta** (600, 14px): meta lines, meter labels, KPI context, table headers at 13.5px 700 in ink-3.
- **Band print** (700, 13.5px): text printed on wristband strips, card bands, cat chips and tags (13px).

### Named Rules
**The Weight-and-Ink Rule.** Rank by weight (800/700/600) and ink step (ink, ink-2, ink-3), not by adding sizes. New surfaces reuse the existing steps.

**The Sentence Case Rule.** Everything is sentence case. The only uppercase is the three-letter month in the date box (12.5px 700, 0.06em tracking).

## Layout

Content sits in a 1240px wrap with a fluid gutter of clamp(18px, 4vw, 48px), 40px top and 96px bottom page padding (24px top under 640px). Pages open with a page head: h1 and lede side by side, a 1px hairline under it, 32px below. Sections are spaced 64px apart; section heads pair an h2 with a right-aligned text link. Gaps inside lists and grids step 8, 10, 14 and 18px.

Key grids: the home top is a 340–460px pass column beside a fluid intro column (stacks at 1080px). Event details and booking use a fluid main column beside a 360–380px sticky card (stacks at 960px, booking card moves first). Event cards fill auto columns of at least 270px. Admin KPIs run four across, two at 1080px, one at 420px. The top bar collapses into a navy drop panel with a menu toggle at 860px. Event rows drop the meter under the text at 640px; tickets fold the stub under the body at 720px.

## Elevation & Depth

Mostly flat: depth comes from white surfaces on the cool ground and 1px hairlines. Two soft, navy-tinted shadows exist, used on a small set of lifted objects and as a hover response. No hard or offset shadows.

### Shadow Vocabulary
- **Resting lift** (`box-shadow: 0 1px 2px rgba(31, 35, 70, 0.06), 0 10px 28px -14px rgba(31, 35, 70, 0.22)`): the lanyard pass, the sticky booking card and booking summary, the skip link, hovered event rows.
- **Raised** (`box-shadow: 0 2px 4px rgba(31, 35, 70, 0.06), 0 16px 34px -16px rgba(31, 35, 70, 0.3)`): hovered event cards, the account menu, the confirm dialog, the toast.
- **Focus halo** (`box-shadow: 0 0 0 3px` accent-soft): inputs and the search bar on focus, with the border turning violet.

### Named Rules
**The Hairline-First Rule.** Cards and panels rest on a 1px hairline with no shadow. Shadows mark the pass, the sticky booking card, overlays, and hover; hover also lifts 1–2px.

## Shapes

Softly rounded rectangles in three steps: 12px for buttons, inputs and message boxes, 16px for rows, tables, KPI tiles and the search bar, 22px for panels, cards, the pass, tickets, the auth panes and the dialog. Pills (999px) for nav links, chips, tags and the account menu. The date box is a 64px tile at 14px.

The recurring silhouette is the wristband: a long rounded strip with three punch holes at its right end (radial-gradient holes in the surface colour or 85% white), or a snap tab. The lanyard pass adds a recessed slot at its head. Ticket stubs are separated by a 2px dashed seam. Cancelled bands are cut by a slanted gap in the surface colour.

## Components

### Buttons
Solid, compact and confident.
- **Shape:** gently rounded (12px); small buttons at 10px.
- **Primary:** navy with white text, 12px 18px, 15.5px weight 700, optional leading SVG icon at 8px gap. In dark theme, violet with white.
- **Hover / Focus:** background to navy-hover over 240ms; press nudges down 1px; focus is the global 3px violet outline.
- **Ghost:** white surface, firm hairline border, ink text; hover to mist. Used for secondary actions such as "Show ticket" and "Cancel booking".
- **Danger:** bad red with white text, darkening 15% on hover.
- **Light:** white with navy text, for use on navy grounds (closing banner); hover to violet mist.
- **Disabled:** 45% opacity.

### Chips (filters and tabs)
- **Style:** white pill with firm hairline, 600 weight 14.5px; a band swatch (16 by 7px rounded strip) leads category chips; a count pill trails.
- **State:** hover borders in the band colour and fills band-soft; the current chip turns solid navy with white text.

### Tags and category marks
- **Tag:** pill, 13px 700, band-soft with band-deep text by default; ok, bad, off (mist) and outline variants for states.
- **Category dot:** a 14 by 6px band strip before the category name in band-deep.
- **Cat chip:** band-soft pill with the strip mark, 13.5px 700.

### Cards / Containers
- **Corner Style:** 22px for panels and event cards, 16px for rows and tiles.
- **Background:** white surface; quiet panels in mist without border.
- **Shadow Strategy:** hairline at rest; see Elevation.
- **Border:** 1px hairline; hovered event rows and cards take the band-line border.
- **Internal Padding:** panels clamp(20px, 3vw, 30px); KPI tiles 18px 20px; card bodies 16px 20px 20px.
- **Event card:** optional 150px art (band-soft fallback), then a 32px card band printed with category and band number, then date box and title. Past cards grey the art and fade the band.

### Inputs / Fields
- **Style:** white, firm hairline, 12px radius, 12px 14px, 16px text; labels 14.5px 700 above.
- **Focus:** border turns violet with a 3px violet-mist halo; no outline.
- **Search bar:** one 16px-radius field with a leading search icon and an attached navy submit button.
- **Stepper:** ghost minus and plus around a 72px weight-800 number.
- **Error / Disabled:** messages appear in a violet-mist form message box; red is reserved for low places and destructive states.

### Navigation
- **Top bar:** 68px navy bar; band-striped logo mark (four stacked 4px bands in a translucent 10px-radius tile), 19px 800 wordmark, pill nav links in on-shell-2 at 600 15px, hover 8% white, current page 14% white. The account menu is a white pill with avatar, name and chevron. An orange count badge marks upcoming bookings.
- **Admin nav:** a white 16px-radius strip of 11px-radius tabs with icons; current tab solid navy.
- **Footer:** navy, topped by a 6px four-band stripe (violet, tangerine, teal, lime).
- **Mobile:** below 860px the nav becomes a stacked navy drop panel behind a round menu toggle.

### Wristband meter (signature)
Every places meter is a band: a 12px (18px large) rounded track in band-soft with a band-line inner outline, filling in the band colour from the left. The right end is a snap tab three heights wide with three punch holes. When its row, card, booking card or admin bar is hovered or focused, the tab shifts 3px left and fills solid in the band colour with the settle easing; a full event shows the tab shut permanently. A meter label sits 8px below in 14px 600 ink-2, turning red when places are low.

### Booking wristband (signature)
Each booking is a ticket card headed by a 36px wristband in its band colour, printed with "CB-n · title · Admit n" and a translucent snap tab with three holes. The body holds the date box, category mark and band number, title, meta and status, with a stub (reference, barcode, admit count) behind a dashed seam. Cancelled bands fade to 30% band over fog, strike through the print and show a slanted cut; past bands fade to 45%.

### Lanyard pass (signature)
The next event on the home page: a 22px-radius white card with the resting shadow, a recessed lanyard slot at its head, a band-deep display day number, title, meta, countdown cells, a large wristband meter, a navy "Book a place" button and a 16px band printed along its foot with three punch holes.

## Do's and Don'ts

### Do:
- **Do** give every category surface its band class and draw the colour through strips, swatches, meters and band-soft tints only.
- **Do** draw every places meter as the wristband meter, with the snap tab and the 240ms settle, disabled under prefers-reduced-motion.
- **Do** keep cancelled bookings visible, with the band cut through and the print struck out.
- **Do** show the same event number ("No. 002") and booking reference ("CB-1") wherever that event or booking appears.
- **Do** use band-deep (light) or the 55% band-into-white mix (dark) for any text set in a band hue; check on-band ink clears 4.5:1.
- **Do** rank type with weight and the three ink steps, sentence case, tabular figures.
- **Do** keep the font self-hosted; no CDN or remote fonts.

### Don't:
- **Don't** fill a card, panel or section with a band colour; navy is the only solid ground besides white (night navy in dark).
- **Don't** print white on Pop Pink or any band where it falls below 4.5:1.
- **Don't** add hard or offset shadows, gradient heroes, or photo-card grids as the primary way to show events.
- **Don't** add uppercase tracked labels above headings; the only uppercase is the date-box month.
- **Don't** introduce extra motion durations or bouncy transitions outside the settle on the snap tab, the confirmation tick and the dialog.
- **Don't** imitate any real university's branding, colours or crest.
