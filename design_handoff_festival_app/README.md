# Handoff: Give Back Festival Staff App (Frontend)

## Overview
A mobile staff-facing app for the 24th Annual Give Back Festival (Nicetown Park, Philadelphia — Aug 7–8, 2026). Covers home dashboard, schedule, vendor check-in, point-of-contacts directory, and an interactive festival map. Meant to be installed to a phone home screen; needs to talk to the backend described in the companion `backend-handoff` package (PHP/MySQL API on Eleven2).

## About the Design Files
The files in this bundle (`PhoneApp.dc.html`, `ios-frame.jsx`) are **design references built in HTML/React-like syntax** — they show intended look, content, and interaction behavior. They are not production code to ship as-is. The task is to **recreate this design in the target codebase's real environment** (React Native, Swift/Kotlin native, or a proper React+bundler web app — whichever the team picks) using that environment's own patterns, and wire it to the real backend API instead of the inline JS data arrays currently in the file.

## Fidelity
**High-fidelity.** Colors, type, spacing, and copy are final/near-final as approved by the client. Recreate pixel-precisely.

## Screens / Views
All screens share: bottom tab bar (Home / Schedule / Vendors / Contacts / Map), a status-bar-safe top padding (58px), font stack `-apple-system, system-ui, sans-serif` for body text, display font `"Anton"` (Google Font) for headers in the "bold" theme.

### 1. Home
- Greeting header "Hi, Staff 👋" (30px, weight 700, letter-spacing -0.3px) + subtitle role label (15px, muted).
- Hero banner: rounded card (radius 18–20px), background = festival flyer photo (`assets/flyer-hero-small.jpg`) with a dark green gradient overlay (`linear-gradient(180deg, rgba(10,30,12,0.55), rgba(10,30,12,0.85))`), containing "24th Annual" eyebrow (12px uppercase), "GIVE BACK FESTIVAL" title (26px, Anton), and address/date line (14px).
- Countdown pill: centered, bold, rounded (14px radius), background = theme accent color, white text, drop shadow tinted to the accent color. Text is computed live from `new Date()` vs festival start (Aug 7, 2026): "Festival starts in N days!", "...tomorrow!", "...today!", or "Festival is live!".
- Optional alert banner: shows only if a message is set (empty by default), left-border accent, warning icon prefix.
- Optional "How to use this app" card: dashed border, explains tab navigation — shown on both theme variants.
- Two-column stat grid: "Vendors checked in" (x/y count) and "Point of contacts" (count) — both computed live from data length.
- "Quick actions" list: 3 tappable rows (View schedule, Vendor check-in, Emergency contacts) navigating to those tabs.

### 2. Schedule
- Title "Schedule" (26px bold).
- Search input (full width, 12px radius border) filtering by act/title substring, case-insensitive.
- Day toggle: 2 equal-width pills (Fri Aug 7 / Sat Aug 8), active = accent bg + white text.
- Horizontally scrollable stage filter chips: All / Amphitheatre / Germantown.
- List of schedule rows: time label (12.5px muted) → title (15.5px, weight 600) → small stage badge pill (color-coded per stage). Divider line between rows.
- Empty state text when filter yields none.
- A "Teen Summit" item is intentionally excluded by default but is a tweakable toggle (see Design Tokens/State).

### 3. Vendors
- Title "Vendor Check-In" + live count "N of 45 booths checked in".
- Search input filtering vendor name.
- Horizontally scrollable category chips: All / Food / Resource / Merchandise.
- Card list per vendor: name (15.5px, 600), "Booth {id} · {category}" line, "Confirmed: {load-in} · Contact: {name}" line, and a tappable status pill on the right ("Check In" / "Checked In") that toggles local state and recolors green when checked in.

### 4. Contacts
- Title "Point of Contacts" + helper subtitle.
- List of 13 contacts: circular avatar with initials (alternating accent/accent2 background), name (15.5px 600), role (13px muted), chevron.
- Tapping opens a bottom sheet (slide-up animation, 0.2s ease) showing: avatar, name, role, a two-row detail box (Radio channel, Direct line), and two full-width action buttons — **Call** (`<a href="tel:...">`, filled accent bg) and **Message** (`<a href="sms:...">`, outlined) — both `target="_blank"` (needed so iOS Safari/home-screen apps can hand off to the phone/messages app).

### 5. Map
- Title "Festival Map" + subtitle.
- A relative-positioned container (aspect-ratio 340/460) holding absolutely-positioned zone tiles, each percentage-based (left/top/width/height) and some rotated (`transform: rotate(Ndeg)`) to match the hand-drawn site sketch — stage, sound engineering, VIP tent, green room, hospitality tent, bike rack, two vending-path strips, power house, oval playground, porta potties, food vendor, activity area, boxing, Ballin for Peace, two food-truck clusters, parking, and the Germantown Ave entrance strip.
- Each tile is color-coded by kind (stage / facility / vendor / activity / entrance — see Design Tokens) and tappable, opening the same bottom-sheet pattern as Contacts, showing the zone's label + descriptive note.
- Legend row below the map: colored swatches + labels for each kind.

## Interactions & Behavior
- All navigation is client-side tab state (`tab: 'home'|'schedule'|'vendors'|'contacts'|'map'`), no page reloads.
- Bottom sheets (contact detail, zone detail): tapping the dark scrim closes it; tapping the sheet itself does not (event propagation stopped).
- Vendor check-in toggle is optimistic/local — no confirmation step.
- Search inputs filter live on every keystroke, client-side substring match.
- Sheet enter animation: `translateY(100%) → translateY(0)`, 0.2s ease. Scrim fade-in 0.15s ease.

## State Management
Local component state only in the current prototype:
- `tab`, `day` ('Fri'|'Sat'), `stageFilter`, `vendorFilter`, `scheduleSearch`, `vendorSearch`
- `checkedIn`: map of vendor id → boolean (starts empty — nothing pre-checked-in)
- `selectedContactId`, `selectedZoneId`

**For the real app**: replace the hardcoded `SCHEDULE`, `VENDORS`, `CONTACTS`, `MAP_ZONES` arrays with data fetched from the backend API (`GET /api/index.php?resource=schedule|vendors|contacts|map_zones`), and persist vendor check-in via `POST /api/index.php?resource=vendors&action=checkin&id=<id>&checked_in=1|0` instead of only local state, so multiple staff checking in vendors from different phones see the same shared status. See the companion `backend-handoff` package for the full API contract and SQL schema.

## Design Tokens
Two theme variants exist (a `theme` prop: `"bold"` or `"utility"`):

**Bold (primary/1a — flyer-matched green)**
- bg: `oklch(0.975 0.006 140)` · card: `#ffffff`
- text: `oklch(0.22 0.02 145)` · textMuted: `oklch(0.5 0.02 145)`
- accent: `oklch(0.4 0.1 145)` · accent2: `oklch(0.22 0.01 145)`
- headerFont: `"Anton", system-ui, sans-serif` · radius: 18px
- divider: `oklch(0.9 0.015 145)`

**Utility (1b — clean/neutral alt)**
- bg: `oklch(0.98 0.002 250)` · card: `#ffffff`
- text: `oklch(0.2 0.01 250)` · textMuted: `oklch(0.5 0.01 250)`
- accent: `oklch(0.52 0.14 250)` · accent2: `oklch(0.55 0.03 250)`
- headerFont: system-ui · radius: 12px

**Map zone colors by kind** (bold theme): stage `oklch(0.4 0.1 145)`, vendor `oklch(0.6 0.08 145)`, entrance `oklch(0.3 0.02 145)`, activity `oklch(0.62 0.16 45)`, facility `oklch(0.85 0.03 145)`.

**Stage badges** (schedule): Amphitheatre `bg oklch(0.9 0.05 145) / text oklch(0.35 0.1 145)`; Germantown `bg oklch(0.9 0.06 190) / text oklch(0.42 0.1 190)`.

## Assets
- `assets/flyer-hero-small.jpg` — the official festival flyer photo, used as the Home hero banner background. Client-provided; use as-is or ask for a higher-res source if available.
- Google Fonts: Bricolage Grotesque (600/700) and Anton — loaded via `<link>` in `<head>`.

## Files
- `PhoneApp.dc.html` — the full design reference (markup + logic) for all 5 screens, both themes, and all interactions described above.
- `ios-frame.jsx` — iPhone bezel/status-bar chrome used only for prototype presentation; not part of the shipped app UI.
