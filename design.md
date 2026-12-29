# Design System & Agent Steering Specification (`design.md`)

> **Target Project:** Absensi Kampus (Laravel 10 + Blade + Bootstrap 5.3)
> **Source Reference:** Measured directly from Student Dashboard Light Mode reference (`1200x1038` mockup, inner app viewport `1029x656 px`, scaled `1.40x` to `1440x918 CSS px`).
> **Purpose:** Single source of visual direction for AI coding agents (`AGENTS.md` / `CLAUDE.md` / `GEMINI.md` / `antislop-ui`). Treat this document strictly as design data and structural rules to apply across all views (`Mahasiswa`, `Dosen`, `Admin`, `Auth`, `Profile`).

---

## 1. Design Identity, Dials & Agent Read

- **Visual Language:** Soft Editorial Academic Dashboard (Tonal Porcelain surfaces, Split Periwinkle-Indigo navigation shell, flat borderless cards, crisp high-contrast ink, zero decorative glow/glassmorphism).
- **Primary Theme:** Light Mode first (`data-theme="light"`), with a harmonized Dark Mode (`data-theme="dark"`) required whenever a theme toggle is present.
- **Liveliness Dials:** `Dial: ENERGY 2 / RHYTHM 2 / MOTION 1`
- **Design Read:**
  > Reading this as: multi-role campus attendance web app (Mahasiswa, Dosen, Admin) in a soft tonal porcelain & royal-indigo editorial dashboard language, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.

### Keystone Rationale (One-Line Reasons per Decision)

1. **Two-Tone Royal Indigo (`#3E54A0`) & Periwinkle (`#5B74D8`) Palette:** Establishes an authoritative academic identity while separating primary icon navigation from secondary text labels without dark-navy heaviness.
2. **Cool Porcelain Canvas (`#EDEEF2`) + Pure Flat White Cards (`#FFFFFF`):** Creates clean figure-ground separation through surface lightness alone, eliminating noisy `1px` grey card borders and heavy floating drop shadows.
3. **Seamless Cutout Active Sidebar Tab:** Merges the active menu item (`#EDEEF2`) directly into the main workspace canvas with inverted concave curves (`20px` radius), giving the app a signature crafted identity motif.
4. **Geometric Humanist Typography + Tabular Numerals:** Keeps dense attendance percentages (`92%`, `95.4`), timestamps (`09.45 - 10.30`), and NIM/NIP tables scannable at a glance.
5. **Asymmetric 3-Zone Dashboard Grid (`8 cols` Workspace + `4 cols` Live Schedule Rail):** Prioritizes daily attendance status and course metrics on the left while anchoring today's live class timeline permanently on the right.
6. **Outside-Card vs Inside-Card Header Rhythm:** Placing section titles (`Rekap Kehadiran`, `Kehadiran per MK`, `Dosen Pengampu`) directly on the `#EDEEF2` canvas while keeping `Jadwal Hari Ini` self-contained inside the right white rail breaks monotonous box-in-box repetition.
7. **Dual-Tone 100%-Track Charts & Open C-Arc Donuts:** Encodes attendance ratios against a clear 100% reference frame using only the two core brand blues (`#3E54A0` and `#5B74D8`), avoiding rainbow chart clutter.

---

## 2. Measured Source Evidence & Canvas Geometry

| Measured Region | Reference Mockup (`px`) | Desktop CSS (`1440px` Viewport) | Notes |
|---|---|---|---|
| App Frame | `1029 x 656` (`x: 85..1114, y: 281..937`) | `1440 x 918` (fluid `min-height: 100vh`) | Full-bleed browser layout in production (do not render the outer `#3E54A0` Dribbble presentation frame) |
| Sidebar Total Width | `221 px` (`21.48%`) | `288 px` (`--sidebar-w: 288px`) | Fixed left on desktop (`>= 992px`), off-canvas drawer on `< 992px` |
| Left Icon Rail | `53 px` (`x: 85..138`) | `72 px` (`--rail-w: 72px`) | Vertical rounded capsule (`#5B74D8`) pinned flush left inside sidebar |
| Right Nav Label Panel | `168 px` (`x: 139..306`) | `216 px` | Deep Royal Indigo (`#3E54A0`) with `0 28px 28px 0` outer right corners |
| Main Workspace Canvas | `808 px` (`x: 307..1114`) | `calc(100% - 288px)` (`1152 px` at `1440px`) | Inner horizontal padding `32px` (`20px` on tablet, `16px` on mobile) |
| Top Utility Bar | `42 px` (`y: 281..323`) | `64 px` | Transparent on `#EDEEF2` canvas with `1px solid #E1E3EA` inner bottom rule |
| Main Left/Center Zone | `463 px` (`x: 340..803`, `64.5%`) | `minmax(0, 1.8fr)` (`8/12` grid) | Contains Hero Banner (top) + `5:3` sub-grid (`Performance` + `My Visit`) |
| Right Schedule Rail | `254 px` (`x: 832..1086`, `35.5%`) | `minmax(300px, 1fr)` (`4/12` grid) | Contains `Calendar` (Jadwal Hari Ini) + `Upcoming Events` |
| Column & Row Gaps | `28 - 29 px` col / `18 - 22 px` row | `24px` grid gap (`16px` mobile) | Outer section gap `24px`; stacked list card gap `12px` |

---

## 3. Color Palette & Three-Layer Token Architecture

> **Palette Cap Rule:** Maximum **2 core brand blues** (`#3E54A0` Royal Indigo + `#5B74D8` Periwinkle Cobalt) over **cool porcelain neutrals** (`#EDEEF2`, `#FFFFFF`, `#0F1322`). Semantic status colors (`Hadir`, `Izin`, `Sakit`, `Alpa`) are strictly reserved for attendance status pills and alerts, never used as decorative card themes.

### 3.1 Measured Color Reference & WCAG AA Verification

| Role | Raw Measured Hex | Production Token Hex | Contrast Check | Usage |
|---|---|---|---|---|
| Brand Indigo (Core 1) | `#3E54A0` / `#40539F` | `#3E54A0` | `7.05:1` with `#FFFFFF` (AAA) | Sidebar label panel, primary CTA buttons, lower filled bar-chart value, timeline vertical indicator bar |
| Brand Periwinkle (Core 2) | `#5B74D8` / `#5A77DF` | `#5B74D8` | `4.26:1` with `#FFFFFF` (Passes `3:1` UI/Icons) | Sidebar left icon rail, donut progress stroke, upper bar-chart track |
| Active Card Blue (Text-Safe) | `#5A77DF` (`4.09:1`) | `#4A65C9` | `5.26:1` with `#FFFFFF` (Passes `4.5:1` AA) | Highlighted active class card in Calendar / Sesi Aktif when carrying small white text (`11-14px`) |
| Active Nav Ink | `#283C79` | `#283C79` | `9.00:1` on `#EDEEF2` (AAA) | Active sidebar menu label, filter pill text |
| App Canvas | `#EDEEF2` | `#EDEEF2` | `15.94:1` with `#0F1322` (AAA) | Page body background, active nav cutout fill, recessed inactive schedule cards inside white panels |
| Card Surface | `#FAFAFA` / `#FFFFFF` | `#FFFFFF` | `18.48:1` with `#0F1322` (AAA) | All primary cards, search pill, teacher rows, upcoming event rows |
| Filter Pill Surface | `#DFE3EE` / `#C9D1DC` | `#DFE3EE` | `8.13:1` with `#283C79` (AAA) | Compact header filter pills (`Desember v`, `Semester Ganjil v`) sitting on `#EDEEF2` |
| Primary Ink | `#000005` / `#0F1322` | `#0F1322` | `18.48:1` on `#FFFFFF` (AAA) | Page headings, greetings, giant KPI numerals, card titles |
| Secondary Body Ink | `#262630` / `#3A3F52` | `#3A3F52` | `10.43:1` on `#FFFFFF` (AAA) | Body paragraphs, chart labels, table cells |
| Muted Metadata Ink | `#6E7385` / `#5A6072` | `#5A6072` | `6.27:1` on `#FFFFFF`, `5.41:1` on `#EDEEF2` (AA) | Timestamps, subtitles (`6 jadwal hari ini`), Prodi/NIP sub-labels, `Lihat semua` links |
| Hairline Divider | `#E1E3EA` | `#DDE0EA` | Structural (`1px`) | Topbar bottom divider, table row dividers (never used as outer card borders in light mode) |

### 3.2 Drop-In CSS Variables (`resources/views/layouts/app.blade.php`)

Keep legacy variable aliases mapped to the new tokens so existing child Blade views do not break during incremental refactoring:

```css
:root {
    color-scheme: light;

    /* Layer 1: Primitives */
    --p-indigo-800: #283C79;
    --p-indigo-700: #3E54A0;
    --p-indigo-600: #4A65C9;
    --p-periwinkle-500: #5B74D8;
    --p-periwinkle-100: #DFE3EE;
    --p-periwinkle-50: #EEF1F8;
    --p-porcelain-100: #EDEEF2;
    --p-porcelain-200: #E2E5EE;
    --p-white: #FFFFFF;
    --p-ink-950: #0F1322;
    --p-ink-700: #3A3F52;
    --p-ink-500: #5A6072;

    /* Layer 2: Semantic Tokens */
    --bg: var(--p-porcelain-100);
    --surface: var(--p-white);
    --surface-2: var(--p-porcelain-100);     /* Recessed inner slot inside white cards */
    --surface-pill: var(--p-periwinkle-100); /* Filter chip on canvas */
    --text: var(--p-ink-950);
    --text-secondary: var(--p-ink-700);
    --muted: var(--p-ink-500);
    --line: #DDE0EA;
    --field-border: #8C94AA;                 /* >= 3:1 contrast for form inputs */

    --brand-panel: var(--p-indigo-700);
    --brand-rail: var(--p-periwinkle-500);
    --brand-active-card: var(--p-indigo-600);
    --primary: var(--p-indigo-700);
    --primary-700: var(--p-indigo-800);
    --accent-chart: var(--p-periwinkle-500);
    --link: var(--p-indigo-800);
    --focus: var(--p-indigo-700);

    /* Backward-compatible aliases for existing Blade views */
    --navy: var(--p-indigo-700);
    --navy-2: var(--p-indigo-800);
    --blue: var(--p-indigo-600);
    --blue-600: var(--p-indigo-700);
    --blue-soft: rgba(91, 116, 216, 0.14);
    --mint: var(--p-periwinkle-500);         /* Replaces old neon mint with Periwinkle */
    --topbar-bg: var(--p-porcelain-100);

    /* Layer 3: Layout, Radii & Elevation */
    --sidebar-w: 288px;
    --rail-w: 72px;
    --radius-shell: 28px;
    --radius-xl: 22px;
    --radius-lg: 18px;
    --radius-md: 14px;
    --radius-sm: 8px;
    --radius-pill: 999px;
    --shadow-card: none;                     /* Flat tonal elevation on #EDEEF2 */
    --shadow-pop: 0 12px 28px rgba(15, 19, 34, 0.10); /* Dropdowns & modals only */

    /* Attendance Status Tokens (WCAG AA verified) */
    --st-hadir-bg: #E6F5EE;
    --st-hadir: #0B6B45;
    --st-izin-bg: #E8EDFB;
    --st-izin: #283C79;
    --st-sakit-bg: #FEF3C7;
    --st-sakit: #854D0E;
    --st-alpha-bg: #FCE8EC;
    --st-alpha: #A31639;
    --st-kosong-bg: #E5E7F0;
    --st-kosong-fg: #4A5064;
}

[data-theme="dark"] {
    color-scheme: dark;
    --bg: #111524;
    --surface: #1A2035;
    --surface-2: #222A44;
    --surface-pill: #252E4C;
    --text: #F1F3FA;
    --text-secondary: #C7CEE0;
    --muted: #9BA5BF;
    --line: #2B3554;
    --field-border: #6E7B9E;

    --brand-panel: #1E2952;
    --brand-rail: #384D9E;
    --brand-active-card: #4A65C9;
    --primary: #5B74D8;
    --primary-700: #4A65C9;
    --accent-chart: #6E87EA;
    --link: #A7B8FF;
    --focus: #A7B8FF;

    --navy: #1E2952;
    --navy-2: #161E3D;
    --blue: #6E87EA;
    --blue-600: #5B74D8;
    --blue-soft: rgba(110, 135, 234, 0.18);
    --mint: #6E87EA;
    --topbar-bg: #111524;

    --st-hadir-bg: rgba(16, 185, 129, 0.16);
    --st-hadir: #6EE7B7;
    --st-izin-bg: rgba(110, 135, 234, 0.20);
    --st-izin: #BAC8FF;
    --st-sakit-bg: rgba(245, 158, 11, 0.18);
    --st-sakit: #FCD34D;
    --st-alpha-bg: rgba(244, 63, 94, 0.18);
    --st-alpha: #FDA4AF;
    --st-kosong-bg: #252E4C;
    --st-kosong-fg: #CBD5E1;
}
```

---

## 4. Typography Scale

- **Recommended Font Stack:** `'Plus Jakarta Sans', 'Figtree', system-ui, -apple-system, sans-serif` for **both** headings and body copy.
  - *Why:* The reference uses a single clean geometric-humanist sans family across greetings, nav items, numerals, and micro-labels (no mismatched display serif/quirky display font). Load weights `400`, `500`, `600`, `700`.
- **Numeric Discipline:** Apply `font-variant-numeric: tabular-nums;` to all percentages (`92%`), averages (`95.4`), timestamps (`09.45 - 10.30`), live clocks, NIM/NIP codes, and GPS distances.
- **No Uppercase Wide-Tracked Labels:** The reference uses natural **Sentence case** everywhere (`Performance`, `My visit`, `The best lessons:`, `All lessons`, `December`). Do **not** use `text-transform: uppercase` with wide letter-spacing on section headers or card titles.

| Token Role | Size (Desktop / Mobile) | Weight | Line Height | Tracking | Color | Measured Reference Target |
|---|---|---|---|---|---|---|
| Display KPI Numeral | `2.5rem` (`40px`) / `2rem` | `700` | `1.0` | `-0.03em` | `var(--text)` | `95.4` inside Performance card |
| Hero Greeting (`h1`) | `1.65rem` (`26px`) / `1.4rem` | `700` | `1.2` | `-0.02em` | `var(--text)` | `Hello Grace!` (`Halo, Budi!`) |
| Brand Wordmark | `1.3rem` (`21px`) | `700` | `1.2` | `-0.01em` | `#FFFFFF` | `Smart` (`Absensi`) in sidebar |
| Section Header (`h2`) | `1.08rem` (`17.5px`) | `700` | `1.3` | `-0.01em` | `var(--text)` | `Performance`, `My visit`, `Calendar`, `Upcoming events` |
| Donut Percentage | `1.0rem` (`16px`) | `700` | `1.0` | `-0.01em` | `var(--text)` | `92%`, `83%`, `78%` centered in rings |
| Card Title / Row Name (`h3`) | `0.92rem` (`14.7px`) | `600` | `1.35` | `0` | `var(--text)` | `Electronics lesson`, `Mary Johnson`, `The best lessons:` |
| Nav Link / Body Copy | `0.9rem` (`14.4px`) | `500` (`700` active) | `1.45` | `0` | `#FFFFFF` / `var(--text-secondary)` | Sidebar items & hero summary text |
| Pill Control / Link | `0.8rem` (`12.8px`) | `500` | `1.2` | `0` | `var(--text)` / `var(--muted)` | `December v`, `Today v`, `All lessons`, `See all` |
| Micro Label / Axis | `0.74rem` (`11.8px`) | `500` | `1.25` | `0` | `var(--muted)` | `10:00`, `Algorithms structures`, `9.45- 10.30` |

---

## 5. Layout Shell & Component Blueprints

### 5.1 Two-Tone Split Sidebar + Seamless Cutout Active Tab

This is the core visual signature of the reference. Do **not** collapse it into a generic single-color flat sidebar on desktop.

```
+--------+----------------------+
|  RAIL  |   BRAND ("Smart")    |
| #5B74D8|      #3E54A0         |
|  72px  |       216px          |
|        |                   ╭──╯  <- 20px inverted concave scoop
| | [::] |  (  Dashboard     |     <- #EDEEF2 active pill merges into #EDEEF2 canvas
|        |                   ╰──╮  <- 20px inverted concave scoop
|   [=]  |     Mata Kuliah      |
|   [#]  |     Jadwal           |
|   ...  |     ...              |
|        |   [->] Keluar        |
+--------+----------------------+
```

- **Outer Container (`.sidebar`):** `width: 288px`, `position: fixed; inset: 0 auto 0 0;`, `display: grid; grid-template-columns: 72px 216px;`, `background: var(--brand-panel);`, `border-radius: 0 28px 28px 0;` on desktop.
- **Left Icon Rail (`.sidebar-rail`):**
  - `background: var(--brand-rail);` (`#5B74D8`), `border-radius: 0 28px 28px 0;` (creates the soft capsule seam against `#3E54A0`).
  - Contains vertically aligned `48px`-tall icon slots matching the exact `Y` coordinates of the nav rows in the right label panel.
  - **Active Rail Marker:** `4px` wide x `22px` tall `#FFFFFF` vertical pill (`border-radius: 0 4px 4px 0`) pinned at `left: 0` of the active icon slot.
  - Icons: `20px x 20px` crisp monochrome `#FFFFFF` (`opacity: 0.92`, `opacity: 1` when active).
- **Right Label Panel (`.sidebar-panel`):**
  - Top Brand Header (`height: 88px`): `22px` geometric white mark + `Absensi` (or `Smart Kampus`) bold `#FFFFFF` title. No bottom border line.
  - **Nav Item Row (`.sidebar-link`):** `height: 48px`, `margin-left: 10px`, `padding: 0 20px`, `border-radius: 999px 0 0 999px`, `color: #FFFFFF`, `font-weight: 500`, `display: flex; align-items: center;`.
  - **Active Nav State (`.sidebar-link.is-active`):**
    - `background: var(--bg);` (`#EDEEF2` in light mode, `#111524` in dark mode)
    - `color: var(--p-indigo-800);` (`#283C79` in light mode, `#F1F3FA` in dark mode), `font-weight: 700`.
    - **Concave Scoop Fillets (`::before` & `::after`):**
      ```css
      .sidebar-link.is-active {
          position: relative;
          background: var(--bg);
          color: var(--p-indigo-800);
          font-weight: 700;
      }
      .sidebar-link.is-active::before,
      .sidebar-link.is-active::after {
          content: "";
          position: absolute;
          right: 0;
          width: 20px;
          height: 20px;
          pointer-events: none;
      }
      .sidebar-link.is-active::before {
          top: -20px;
          border-bottom-right-radius: 20px;
          box-shadow: 6px 6px 0 6px var(--bg);
      }
      .sidebar-link.is-active::after {
          bottom: -20px;
          border-top-right-radius: 20px;
          box-shadow: 6px -6px 0 6px var(--bg);
      }
      ```
  - **Sidebar Grouping for Admin (10+ items):** Because Admin has 10 modules, keep the same aligned icon-rail + label-row grid inside a synchronized scrollable nav container (`overflow-y: auto; scrollbar-width: none;`) and avoid section text dividers that misalign the left icon rail from the right text labels.
  - **Bottom Logout Button:** Pinned at bottom of `.sidebar-panel` (`min-height: 48px`), clean borderless white icon + `Keluar` text (`color: #FFFFFF`, hover `background: rgba(255,255,255,0.10)`, `border-radius: 12px`). Remove the old red-bordered box.
- **Mobile & Tablet (`< 992px`):**
  - Sidebar slides off-canvas (`transform: translateX(-100%)`), loses right-edge cutout scoops (`border-radius: 999px` pill inside `12px` horizontal padding when drawer is open over a backdrop), and meets `44x44px` minimum touch target on every control.

### 5.2 Canvas-Integrated Top Utility Bar (`.topbar`)

- **Surface:** `background: var(--bg);` (`#EDEEF2`), **no drop shadow**, **no full-bleed white bar**.
- **Inner Divider:** Wrap topbar contents in an inner flex bar with `padding: 14px 0;` and `border-bottom: 1px solid var(--line);` aligned strictly to the main content padding (`32px` left/right).
- **Left Slot:**
  - Mobile (`< 992px`): `44x44px` hamburger trigger button.
  - Search Pill Input (`.topbar-search`): `width: min(320px, 100%)`, `height: 42px`, `background: var(--surface)` (`#FFFFFF`), `border: 1px solid transparent` (`border-color: var(--focus)` on focus), `border-radius: 999px`, `padding: 0 16px`, search icon (`16px`) placed on the **right** inside the pill. *(Note: wire this to real route/menu quick-filter or real table search `GET` query; never ship a dead input that ignores Enter/typing!)*
- **Right Utility Cluster (`gap: 14px`):**
  1. Compact text/chevron selector (`Semester` / Role badge or Theme toggle button, `min-height: 38px`).
  2. Icon action buttons (`Notifikasi`, `Pengajuan Izin` for Dosen): crisp `20px` dark icons (`color: var(--text)`) inside `40x40px` hit targets (`border-radius: 50%`, hover `background: rgba(15,19,34,0.06)`), with an `8px` `#4A65C9` dot indicator when unread items exist.
  3. Profile Trigger: `36x36px` circular `object-fit: cover` avatar + full user name (`14px`, `500` weight, `var(--text)`) + small downward chevron opening the profile/password/logout dropdown.

### 5.3 Card Architecture & Section Header Rhythm

- **Card Base (`.ui-card`):**
  - `background: var(--surface);` (`#FFFFFF`)
  - `border: none;` in Light Mode (`1px solid var(--line)` in Dark Mode only)
  - `border-radius: var(--radius-xl);` (`22px` for primary panels; `18px` for compact list row cards)
  - `box-shadow: none;` (flat tonal contrast against `#EDEEF2`; on interactive row cards, hover shifts background subtly or adds `0 6px 18px rgba(15,19,34,0.05)` without jumping more than `-1px`).
- **Outside-Card Header Row (`.section-bar`):**
  - Used above `Performance` (`Rekap Kehadiran`), `My visit` (`Kehadiran per MK`), `Linked Teachers` (`Dosen Pengampu`), and `Upcoming events` (`Sesi & Pengumuman`).
  - `display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;` directly on the `#EDEEF2` canvas.
  - Right accessory is either:
    - **Soft Filter Pill (`.pill-filter`):** `background: var(--surface-pill)` (`#DFE3EE`), `color: var(--p-indigo-800)`, `border-radius: 999px`, `padding: 5px 14px`, `font-size: 12.5px`, `font-weight: 600`, `border: none`.
    - **Underlined Text Link (`.link-subtle`):** `color: var(--muted)`, `font-size: 13px`, `text-decoration: underline`, `text-underline-offset: 4px` (hover `color: var(--p-indigo-800)`).

### 5.4 Hero Greeting Banner Card (`.greeting-card`)

- **Replaces:** The old dark-navy-and-neon-mint gradient `.hero` across all three dashboards!
- **Surface & Layout:** `background: var(--surface)` (`#FFFFFF`), `border-radius: 22px`, `padding: 28px 32px`, `display: grid; grid-template-columns: 1.25fr 1fr; align-items: center; gap: 24px;`.
- **Left Column:**
  - `h1`: `Halo, {{ $nama }}!` (`26px`, `700`, `var(--text)`).
  - `p`: Natural 1-2 sentence real status summary in `var(--text-secondary)` (`14.5px`), e.g., *"Kamu memiliki 2 jadwal kuliah hari ini dan 1 sesi presensi sedang dibuka."* (Zero fake counts, zero buzzwords).
  - Primary Action: Underlined action link (`font-weight: 600`, `color: var(--link)`, `text-underline-offset: 4px`) or compact `#3E54A0` pill button (`Scan QR Sekarang` / `Buka Sesi QR`).
- **Right Column (Domain Visual Rule - No Generic Clipart):**
  - Do **not** paste generic 3D Storyset/Undraw cartoon characters.
  - Render a clean, purposeful domain visual built in HTML/SVG using `#3E54A0`, `#5B74D8`, and `#EDEEF2`:
    - **Mahasiswa:** Compact interactive QR viewfinder status widget + GPS campus-radius readiness chip.
    - **Dosen:** Active QR session card preview (or quick "Buka Sesi Baru" ticket card).
    - **Admin:** Live campus attendance pulse strip (Sesi Aktif, Total Hadir Hari Ini, Status Radius GPS).

### 5.5 Dual-Tone 100%-Track Vertical Bar Chart (`.perf-card`)

- **Header inside card:**
  - Top micro-heading: `Rata-rata kehadiran tertinggi:` (`14px`, `600`, `var(--text)`).
  - Focal row (`display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 6px 0 22px;`):
    - Left cluster: Giant numeral (`95.4%`, `40px`, `700`, `tabular-nums`) + 2-line course/month caption (`12px`, `var(--muted)`, `max-width: 14ch`).
    - Right action: Pill outline link/button (`Semua MK`, `border: 1.25px solid var(--text-secondary)`, `border-radius: 999px`, `padding: 6px 16px`, `font-size: 12.5px`, `background: transparent`, hover `background: var(--bg)`).
- **Bar Columns (`.bar-grid`):**
  - `display: grid; grid-template-columns: repeat(auto-fit, minmax(44px, 1fr)); gap: 14px; align-items: start;`
  - Each column:
    1. Top numeric value (`85.3`, `12px`, `600`, `tabular-nums`, centered, `margin-bottom: 6px`).
    2. **Fixed-Height Track (`.bar-track`):** `width: 24px; height: 108px; margin-inline: auto; border-radius: 6px; background: var(--accent-chart);` (`#5B74D8` Periwinkle) `position: relative; overflow: hidden; display: flex; align-items: flex-end;`.
    3. **Bottom Value Fill (`.bar-fill`):** `width: 100%; height: calc(var(--val) * 1%); background: var(--primary);` (`#3E54A0` Royal Indigo).
    4. Bottom 2-line wrapped label (`11.5px`, `var(--text-secondary)`, `text-align: center`, `margin-top: 8px`, `line-height: 1.25`).

### 5.6 2x3 Open C-Arc Donut Grid (`.visit-card`)

- **Container:** Tall `#FFFFFF` card (`border-radius: 22px`, `padding: 24px 18px`, `height: 100%`) spanning beside `Performance` + `Linked Teachers`.
- **Grid:** `display: grid; grid-template-columns: repeat(2, 1fr); row-gap: 24px; column-gap: 16px; align-content: space-between;`.
- **SVG Ring Spec (`68px x 68px`):**
  - Use an inline `<svg viewBox="0 0 68 68">` rotated `-90deg` (starts at 12 o'clock, progresses clockwise):
    - Subtle background guide circle: `cx="34" cy="34" r="28"`, `stroke="var(--p-periwinkle-50)"` (`#EEF1F8` in light mode, `#252E4C` in dark mode), `stroke-width="7.5"`, `fill="none"`.
    - Active value arc: `cx="34" cy="34" r="28"`, `stroke="var(--accent-chart)"` (`#5B74D8`), `stroke-width="7.5"`, `stroke-linecap="butt"`, `stroke-dasharray="175.93"`, `stroke-dashoffset="calc(175.93 * (1 - var(--pct) / 100))"`.
  - Center percentage (`15.5px`, `700`, `var(--text)`, `tabular-nums`).
  - Bottom course label (`12px`, `500`, `var(--text-secondary)`, centered, max 2 lines).

### 5.7 Time-Axis Schedule Rail Card (`.calendar-card`)

- **Container:** `#FFFFFF` card (`border-radius: 22px`, `padding: 22px 20px`), header **inside** the card (`Jadwal Kuliah` + `{{ $count }} jadwal hari ini` on left; `Hari Ini` pill badge on right).
- **Timeline Row Structure:** `display: grid; grid-template-columns: 48px 1fr; column-gap: 14px; align-items: stretch;`.
- **Time Column:** `11.5px` `var(--muted)` `tabular-nums` (`08:00`, `10:00`, `13:30`).
- **Active / Ongoing Session Card (`.slot-card.is-active`):**
  - `background: var(--brand-active-card);` (`#4A65C9` for WCAG AA white text contrast), `color: #FFFFFF`, `border-radius: 14px`, `padding: 13px 15px`.
  - Left `32x32px` circle (`background: rgba(255,255,255,0.20)`) with `16px` white icon + course title (`14px`, `600`, `#FFFFFF`) + time & room (`11.5px`, `rgba(255,255,255,0.88)`).
- **Current-Time Dashed Marker (`.timeline-now`):**
  - Placed between past/current and upcoming slots: `1.5px dashed var(--text)` horizontal line with a `6px` solid `var(--text)` circle on its left tip.
- **Upcoming / Inactive Session Card (`.slot-card`):**
  - Left indicator: `3px` wide vertical `var(--primary)` (`#3E54A0`) rounded bar running parallel to the card's left edge.
  - Card fill: `background: var(--surface-2);` (`#EDEEF2` recessed cool grey nested inside `#FFFFFF` card, zero border), `border-radius: 14px`, `padding: 13px 15px`.
  - Left `28x28px` muted circle (`#D8DDE8`, with `15px` `#3E54A0` course/room icon) + title (`14px`, `600`, `var(--text)`) + clock & room (`11.5px`, `var(--muted)`).

### 5.8 Stacked Row Cards, Data Tables, Forms & Modals

- **Compact Stacked Row Cards (`Dosen Pengampu`, `Sesi & Pengumuman`, `Notifikasi`):**
  - Individual `#FFFFFF` cards (`border-radius: 18px`, `padding: 12px 16px`, `display: flex; align-items: center; gap: 14px;`), stacked with `12px` vertical gap directly over `#EDEEF2`.
  - Left `44x44px` circular avatar (real user photo or clean 2-letter initials avatar in `#DFE3EE` bg + `#283C79` bold text) + title/subtitle stack + right real action buttons (`mailto:` / detail link / modal trigger, `40x40px` hit target).
- **CRUD Data Tables (Admin, Riwayat Absensi, Laporan, Izin):**
  - Wrap tables inside a borderless `#FFFFFF` `.ui-card` (`border-radius: 22px`, `padding: 20px 24px`).
  - Filter/search toolbar sits cleanly at the top of the card (`gap: 12px`) using pill or `12px`-radius inputs.
  - `thead th`: `background: var(--surface-2)` (`#EDEEF2`), `color: var(--text-secondary)`, `font-weight: 600`, `font-size: 0.82rem`, **Sentence case** (no loud uppercase), `border-bottom: none`, first/last `th` rounded (`10px`).
  - `tbody td`: `padding: 14px 16px`, `border-bottom: 1px solid var(--line)`, `vertical-align: middle`.
  - **Attendance Status Pills:** `border-radius: 999px`, `padding: 4px 12px`, `font-size: 12px`, `font-weight: 600` using `--st-hadir-bg`/`--st-hadir`, `--st-izin-bg`/`--st-izin`, `--st-sakit-bg`/`--st-sakit`, `--st-alpha-bg`/`--st-alpha`.
- **QR Session Card (Dosen Projector View & Mahasiswa Scanner):**
  - Always keep the QR code canvas itself on a crisp `#FFFFFF` inner pad (`padding: 18px`, `border-radius: 18px`) in **both** Light and Dark modes so phone cameras scan reliably.
- **Auth / Login Pages (`choose-login`, `admin-login`, `dosen-login`, `mahasiswa-login`):**
  - Outer background `#EDEEF2` (or split layout with `#3E54A0` + `#5B74D8` rounded editorial brand panel on left and `#FFFFFF` `24px`-radius form card on right), consistent pill/12px inputs with visible `1.25px solid var(--field-border)` borders, and `#3E54A0` primary submit button (`border-radius: 999px` or `12px`, `min-height: 46px`).

---

## 6. Role-by-Role Dashboard Mapping (Absensi Kampus)

Every widget from the reference layout maps to **real database queries and existing routes** in `Absensi Kampus` (never invent fake metrics or dead links):

| Reference Slot | Mahasiswa (`/mahasiswa/dashboard`) | Dosen (`/dosen/dashboard`) | Admin (`/admin/dashboard`) |
|---|---|---|---|
| **Sidebar (`72px` Rail + `216px` Panel)** | Dashboard, Scan Absensi, Mata Kuliah, Jadwal, Riwayat, Statistik, Izin/Sakit, Notifikasi, Profil, Keluar | Dashboard, Sesi Absensi QR, Absensi Manual, Mata Kuliah, Jadwal Mengajar, Persetujuan Izin, Mahasiswa, Laporan, Profil, Keluar | Dashboard, Fakultas, Prodi, Dosen, Mahasiswa, Mata Kuliah, Jadwal, Data Absensi, Laporan, Pengaturan QR, Pengaturan Sistem, Keluar |
| **Hero Greeting Banner** | Greeting + ringkasan sesi aktif hari ini + CTA `Scan QR Absensi` + widget status GPS/QR | Greeting + status sesi kelas aktif + CTA `Buka Sesi QR Baru` + ringkasan izin menunggu | Greeting + ringkasan operasional kampus hari ini + CTA `Pengaturan Radius & QR` |
| **Performance Card (Dual-Tone Bars)** | Rekap persentase kehadiran per bulan / 6 mata kuliah utama + link `Lihat Statistik` | Tingkat kehadiran rata-rata mahasiswa per mata kuliah yang diampu + link `Lihat Laporan` | Tren kehadiran mahasiswa per Program Studi / Fakultas bulan berjalan + link `Laporan Lengkap` |
| **My Visit Tall Card (2x3 Donuts)** | Persentase kehadiran (`Hadir / Total Sesi`) untuk masing-masing Mata Kuliah semester aktif | Persentase keterlaksanaan sesi perkuliahan & rata-rata hadir per kelas yang diampu | Rasio status presensi kampus (`Hadir`, `Izin`, `Sakit`, `Alpa`, `Sesi Aktif`, `Validasi GPS`) |
| **Linked Teachers (Bottom Left Rows)** | Daftar **Dosen Pengampu** semester ini (foto/inisial, nama dosen, mata kuliah, tombol kontak/detail) | Daftar **Pengajuan Izin/Sakit Menunggu** dari mahasiswa (nama, MK, tombol tinjau cepat) | Pintasan **Modul Master & Dosen Aktif** atau sesi presensi terbaru yang baru dibuka |
| **Calendar Rail (Right Top)** | **Jadwal Kuliah Hari Ini** (highlight `#4A65C9` pada jam kuliah yang sedang berlangsung / sesi QR terbuka) | **Jadwal Mengajar Hari Ini** (highlight kelas aktif + tombol langsung ke layar QR proyektor) | **Jadwal Perkuliahan Hari Ini** lintas kampus (menampilkan sesi yang sedang buka saat ini) |
| **Upcoming Events (Right Bottom)** | **Notifikasi & Riwayat Terbaru** (status persetujuan izin, sesi baru dibuka, pengumuman) | **Notifikasi & Aktivitas Sesi Terbaru** (surat izin masuk, rekap sesi terakhir ditutup) | **Log Sesi Absensi Terbaru** & status titik koordinat/radius kampus |

---

## 7. Mandatory Quality, State & Accessibility Guardrails for Agents

1. **Required Data States (Every Widget & Table):**
   - **Empty State:** When a student has no schedule today, no courses yet, or zero notifications, render a calm recessed `#EDEEF2` panel (`border-radius: 16px`, `padding: 28px 20px`) inside the card with a relevant `24px` `#5B74D8` monochrome SVG icon, a clear Indonesian explanation (e.g., *"Tidak ada jadwal kuliah hari ini."*), and a real link if applicable. Never render fake `95.4%` or dummy teacher names!
   - **Loading State:** Reserve exact height for QR camera scanner, GPS coordinate check, and charts using subtle `#E2E5EE` -> `#EDEEF2` pulse blocks (respecting `prefers-reduced-motion: reduce`).
   - **Error State:** Clear inline alert banner (`--st-alpha-bg` / `--st-alpha`) with actionable recovery text (e.g., camera permission denied, GPS outside campus radius).
2. **Strict Anti-Slop Prohibitions:**
   - **No Em Dashes:** Never output the character `—` in Indonesian or English UI copy; use `:`, `,`, `.`, or `()`.
   - **No Trend-Stacking:** Zero `backdrop-filter: blur()`, zero neon/cyan-purple gradients, zero radial glowing orbs, zero dot/grid backgrounds, zero emoji in headings/buttons/badges.
   - **No Dead Controls:** Every search bar, filter pill (`Bulan`, `Hari Ini`), `Lihat semua` link, and action icon must navigate to a real Laravel route, submit a real filter query, or toggle a working dropdown/modal closable via `Escape`.
   - **No Assumed Assets:** Use real uploaded user avatars (`storage/...`) when present; fall back to clean 2-letter initials avatars (`#DFE3EE` background, `#283C79` bold initials), never random Unsplash/AI faces.
   - **No CSS Patch Scripts:** Edit Blade templates and CSS rules directly in `resources/views/`; never mutate stylesheets via Python/JS string-replacement scripts.
3. **Interaction, Keyboard & Mobile Readiness:**
   - Visible `:focus-visible` ring (`3px solid var(--focus)`, `outline-offset: 2px`; `#FFFFFF` inside `.sidebar`).
   - `cursor: pointer` on all enabled interactive controls, `cursor: not-allowed` on disabled controls.
   - Minimum `44x44px` tap targets on mobile (`< 992px`), zero horizontal overflow at `360px` - `1440px`, and `zoom check: clean` at `90%` and `110%` browser zoom.
   - Motion stays at **MOTION 1**: crisp `150ms ease` hover/focus transitions on backgrounds and borders only; disable non-essential motion under `@media (prefers-reduced-motion: reduce)`.
