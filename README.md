# Give Back Festival — Staff Coordination App

A mobile-first web app built for the **24th Annual Give Back Festival** (Nicetown Park · 4300 Germantown Ave · Philadelphia, PA · August 7–8), used by festival staff to run the event day-of.

Replaces the paper packets, printed vendor lists, and group texts that staff previously juggled across a two-day, multi-stage, 45-vendor festival.

**Live demo:** open `GiveBack-App-Standalone.html` in any browser — it's a single self-contained file, no build step, no server.

---

## What it does

| Screen | Purpose |
|---|---|
| **Home** | Live countdown, editable day-of alert banner, at-a-glance check-in and contact counts, quick actions |
| **Schedule** | Full two-day run-of-show, searchable, filterable by day (Fri/Sat) and stage (Amphitheatre / Germantown) |
| **Vendors** | Check-in tracker for all 45 confirmed vendors — tap to toggle, filter by Food / Resource / Merchandise, search by name |
| **Contacts** | Directory of 13 festival leads with radio channel, plus one-tap call and text |
| **Map** | Interactive site map built from the festival's own hand-drawn layout — every zone tappable for details |

---

## Technical notes

**Single-file deployment.** Built as an installable web app rather than native — staff add it to their phone home screen and it behaves like an app, with no App Store review cycle for a one-weekend event.

**Real device actions.** Call and Message use `tel:` / `sms:` links so they hand off to the phone's actual dialer and messaging app. Getting this working across both iOS Safari and iOS standalone (home-screen) mode required real device testing — the two environments handle non-HTTP schemes differently.

**Live countdown.** Driven by an interval-backed clock in component state rather than a render-time date read, so the banner transitions from "starts in N days" → "tomorrow" → "live — happening now" without a refresh.

**Site map from a sketch.** The map is a percentage-positioned coordinate system with per-zone rotation, traced from the organizers' hand-drawn site plan — angled stage cluster, diagonal vending path, oval playground, staggered food trucks along Germantown Ave. Zones are typed (stage / vendor / facility / activity / entrance) and color-coded from that type.

**Backend-ready data layer.** Schedule, vendors, contacts, and map zones are structured as flat records, so moving from static content to a live API is a data-source swap rather than a rewrite. See `backend-handoff/` for the MySQL schema, seed data, and PHP API that makes vendor check-in shared across staff devices instead of local to one phone.

---

## Repository contents

```
PhoneApp.dc.html                 # The app — all five screens, data, and logic
Festival App Prototype.dc.html   # The app mounted in a phone frame, for presentation
GiveBack-App-Standalone.html     # Self-contained build — open directly in a browser
assets/                          # Festival flyer artwork used in the Home hero
backend-handoff/                 # MySQL schema, seed data, PHP API, setup guide
design_handoff_festival_app/     # Developer handoff spec: screens, tokens, behavior
```

---

## Design

Palette and display type are drawn from the festival's own printed flyer — deep green (`oklch(0.4 0.1 145)`) against warm off-white, Anton for headers, system sans for body. The intent was for staff opening the app to recognize it as the same event they'd seen on the poster.

Built and iterated over three weeks against real inputs: the organizers' vendor tracking spreadsheet, an hour-by-hour run-of-show, and a hand-drawn site map.

---

## A note on the data

Staff and vendor **names and roles are real** — this was built for an actual event. **Phone numbers have been replaced with `555-01xx` placeholders** in this public repository. The production copy uses the real directory.

