---
name: DriveEase
description: A clear, premium-feeling way to find and reserve a rental vehicle.
colors:
  primary: "#1762d3"
  primary-hover: "#112d53"
  navy-deep: "#0b1f3a"
  blue-bright: "#2475e8"
  blue-pale: "#eaf2ff"
  neutral-bg: "#fbfcfe"
  surface: "#ffffff"
  text: "#17243a"
  muted: "#64748b"
  line: "#e2e8f0"
  success: "#e2f2eb"
  danger: "#a13838"
typography:
  display:
    fontFamily: '"Segoe UI Variable", "Segoe UI", "Helvetica Neue", Arial, sans-serif'
    fontSize: "clamp(2.5rem, 5vw, 4.8rem)"
    fontWeight: 720
    lineHeight: 1.02
    letterSpacing: "-0.035em"
  body:
    fontFamily: '"Segoe UI Variable", "Segoe UI", "Helvetica Neue", Arial, sans-serif'
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.6
  title:
    fontFamily: '"Segoe UI Variable", "Segoe UI", "Helvetica Neue", Arial, sans-serif'
    fontSize: "1.2rem"
    fontWeight: 670
    lineHeight: 1.2
  label:
    fontFamily: '"Segoe UI Variable", "Segoe UI", "Helvetica Neue", Arial, sans-serif'
    fontSize: "0.82rem"
    fontWeight: 650
  scale:
    micro-10: "0.62rem"
    micro-10a: "0.63rem"
    micro-10b: "0.64rem"
    micro-10c: "0.65rem"
    micro-10d: "0.66rem"
    micro-11a: "0.67rem"
    micro-11b: "0.68rem"
    micro-11: "0.69rem"
    micro-11c: "0.7rem"
    micro-11d: "0.71rem"
    micro-11e: "0.72rem"
    micro-11f: "0.73rem"
    micro-11g: "0.74rem"
    small-12: "0.75rem"
    small-12a: "0.76rem"
    small-12b: "0.77rem"
    small-12c: "0.78rem"
    small-12d: "0.79rem"
    small-13a: "0.8rem"
    small-13b: "0.81rem"
    small-13: "0.82rem"
    small-13c: "0.83rem"
    small-13d: "0.84rem"
    small-13e: "0.85rem"
    small-13f: "0.86rem"
    small-14a: "0.87rem"
    small-14b: "0.88rem"
    small-14c: "0.9rem"
    small-14d: "0.91rem"
    small-14e: "0.92rem"
    small-14f: "0.94rem"
    small-15a: "0.96rem"
    body-16: "1.03rem"
    body-17a: "1.04rem"
    body-17b: "1.06rem"
    body-17c: "1.07rem"
    body-17d: "1.08rem"
    small-14: "0.875rem"
    body-15: "15px"
    heading-16: "1rem"
    heading-17: "1.05rem"
    heading-17a: "1.1rem"
    heading-18a: "1.12rem"
    heading-18: "1.125rem"
    heading-18b: "1.13rem"
    heading-18c: "1.15rem"
    heading-19a: "1.18rem"
    heading-19: "1.2rem"
    heading-19b: "1.22rem"
    heading-20a: "1.24rem"
    heading-20: "1.25rem"
    heading-20b: "1.27rem"
    heading-21: "1.3rem"
    heading-22: "1.375rem"
    heading-22a: "1.38rem"
    heading-22b: "1.4rem"
    heading-25: "1.55rem"
    heading-26a: "1.6rem"
    heading-26b: "1.65rem"
    heading-24: "1.5rem"
    heading-26: "1.625rem"
    heading-28: "1.75rem"
    heading-28a: "1.7rem"
    heading-32: "2rem"
    heading-34: "2.15rem"
    heading-40: "2.5rem"
    heading-43: "2.72rem"
    heading-48: "3rem"
    fluid-min-1: "2.1rem"
    fluid-min-2: "2.55rem"
    fluid-min-3: "2.8rem"
    fluid-min-4: "3rem"
    fluid-max-1: "2.45rem"
    fluid-max-2: "3.1rem"
    fluid-max-3: "3.4rem"
    fluid-max-4: "4rem"
    fluid-max-5: "4.1rem"
    fluid-max-6: "4.2rem"
    fluid-max-7: "4.3rem"
    fluid-max-8: "4.8rem"
    fluid-max-9: "5rem"
    fluid-max-10: "5rem"
rounded:
  xs: "5px"
  xs-plus: "6px"
  micro: "7px"
  compact: "8px"
  sm: "9px"
  sm-plus: "10px"
  md-minus: "11px"
  md: "12px"
  md-plus: "13px"
  lg: "14px"
  lg-plus: "15px"
  xl: "16px"
  2xl: "20px"
  feature: "30px"
  image: "48px"
  pill: "999px"
spacing:
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  section: "88px"
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.surface}"
    rounded: "{rounded.sm}"
    height: "44px"
    padding: "10px 16px"
  button-primary-hover:
    backgroundColor: "{colors.primary-hover}"
    textColor: "{colors.surface}"
    rounded: "{rounded.sm}"
  input:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text}"
    rounded: "8px"
    height: "44px"
  vehicle-card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text}"
    rounded: "{rounded.md}"
    padding: "18px"
---

# Design System: DriveEase

## Overview

**Creative North Star: "The clear road atlas"**

DriveEase treats a rental decision like planning a route: the next useful choice is always visible, the details stay legible, and the customer can tell what happens next. The interface pairs a light, paper-like ground with deep navy structure and a consistent blue action color. Vehicle photography supplies the sense of travel; controls and pricing remain plain, calm, and easy to compare.

The public experience moves from trip search to vehicle comparison and then to a transparent reservation estimate. The operations area shifts to a denser, task-oriented sidebar and tables without changing the product’s color or type language. Keep sample inventory and rates identified as demo data.

**Key Characteristics:**
- Clear search-first hierarchy; the task is more prominent than decoration.
- Light surfaces, navy structure, and blue actions.
- Vehicle images are large and crop deliberately; specifications and costs remain text.

## Colors

The restrained palette uses navy for structure, bright blue for action, and cool near-white surfaces for a spacious reading field.

### Primary
- **Route Blue** (`{colors.primary}`): Main actions, links, focus states, and selected controls.
- **Deep Road Navy** (`{colors.navy-deep}`): High-emphasis headings and dark feature sections.

### Secondary
- **Fleet Navy** (`{colors.primary-hover}`): Hover states and the deepest brand surfaces.
- **Clear Blue** (`{colors.blue-bright}`): Supporting emphasis where the primary action blue needs a lighter companion.

### Neutral
- **Cool Paper** (`{colors.neutral-bg}`): Main page background.
- **White Surface** (`{colors.surface}`): Form panels, cards, and administrative work areas.
- **Ink** (`{colors.text}`): Primary body copy.
- **Slate** (`{colors.muted}`): Supporting copy, metadata, and secondary labels.
- **Divider** (`{colors.line}`): Borders and separators.
- **Pale Blue** (`{colors.blue-pale}`): Selected and supporting information surfaces.
- **Soft Green** (`{colors.success}`): Positive status backgrounds.
- **Muted Red** (`{colors.danger}`): Destructive actions and error emphasis.

**The Price Clarity Rule.** Keep rental subtotal and refundable deposit distinct; never make the deposit look like a recurring rate.

## Typography

- **Display Font:** Segoe UI Variable, with Segoe UI, Helvetica Neue, Arial, and sans-serif fallbacks.
- **Body Font:** The same system stack, favoring the native UI font on the current platform.
- **Label/Mono Font:** No separate mono face is used.

**Character:** Compact, contemporary system typography keeps the product familiar and quick to scan. Large headings use tight tracking and short line lengths; labels stay plain and functional.

The frontmatter scale records the compact component sizes and responsive clamp endpoints used by the stylesheet; the roles below describe the intended reading hierarchy.

### Hierarchy
- **Display** (weight 720, clamp 2.5rem–4.8rem, line-height 1.02): Public landing headline.
- **Headline** (weight 690, clamp 1.7rem–2.45rem, line-height 1.12): Page and section headings.
- **Title** (weight 670, about 1.2rem): Vehicle names, panel titles, and task headings.
- **Body** (weight 400, 15px, line-height 1.6): Descriptions and reading copy; keep prose to a comfortable measure.
- **Label** (weight 650, about 0.82rem): Form labels, status, and compact metadata.

## Layout

The customer site uses a centered content width of about 1200px. The home page pairs the headline and vehicle photograph in a two-column first view, then gives the trip search form the full content width. Vehicle detail keeps the booking estimate beside the vehicle description on wide screens and moves it below the details on small screens. Fleet filters become a full-width panel on mobile.

The operations layout uses a persistent left navigation rail on desktop and a slide-in rail on small screens. Responsive breakpoints are 1199px, 991px, 767px, and 480px. Section spacing is generous on desktop and reduces at mobile sizes; tables scroll horizontally rather than compressing key columns.

## Elevation & Depth

Depth is a restrained hybrid: thin borders define static surfaces, while soft, offset shadows distinguish active search and booking panels. Shadows reinforce a real layer or hover state; they are not a glow or a replacement for content.

### Shadow Vocabulary
- **Lifted surface** (`0 16px 42px rgba(17, 45, 83, .09)`): Search panels and elevated booking contexts.
- **Compact lift** (`0 8px 24px rgba(17, 45, 83, .08)`): Vehicle cards and smaller interactive panels.

**The Quiet Shadow Rule.** A resting card is defined by a border first; reserve the stronger lift for interaction or task focus.

## Shapes

Controls use compact, softly rounded corners (8–9px). Cards and administrative panels use 11–16px radii, while status labels and circular image actions use pill or full-circle silhouettes. Vehicle images may use one asymmetrical crop to give the home page character; keep form controls and data tables squarely predictable.

## Components

### Buttons
- **Shape:** Compact rounded corners (9px).
- **Primary:** Route Blue with white text; 44px minimum control height.
- **Hover / Focus:** Darken to Fleet Navy; show a visible blue focus ring.
- **Secondary:** Outline with a quiet border; fills navy on hover.

### Chips
- **Style:** Soft tinted surface with high-contrast navy or status text.
- **State:** Selected filters use Pale Blue and Route Blue; booking statuses use distinct, readable status colors.

### Cards / Containers
- **Corner Style:** 12–16px radius.
- **Background:** White Surface over Cool Paper.
- **Shadow Strategy:** Thin border at rest; soft lift for hover or booking focus.
- **Border:** Cool divider, generally 1px.
- **Internal Padding:** 18–24px for vehicle and task panels.

### Inputs / Fields
- **Style:** White surface, 1px divider border, 8px radius, 44px minimum height.
- **Focus:** Route Blue border and a restrained translucent focus ring.
- **Error / Disabled:** Name the problem and recovery; do not rely on color alone.

### Navigation
- **Style:** Navy wordmark, muted links, and clearly colored active/hover states.
- **Mobile:** Bootstrap collapse for the public navigation; slide-in rail for operations.

### Vehicle listing
Vehicle photography leads the card; category, name, rating, seats, transmission, fuel, and daily NPR rate follow in a stable comparison order. A heart action saves a vehicle without displacing its primary link.

## Do's and Don'ts

### Do:
- **Do** keep rental rates, refundable deposits, and chauffeur fees separately labelled.
- **Do** keep the mobile date, passenger, and booking controls usable without horizontal scrolling.
- **Do** use real, licensed vehicle images and label seeded fleet data as illustrative.
- **Do** preserve a visible keyboard focus state on every interactive control.

### Don't:
- **Don't** claim that a payment was processed; DriveEase stores staff-entered payment records only.
- **Don't** make unverified reviews, customers, or fleet availability appear real.
- **Don't** use gradients, glass effects, or decorative glow as substitutes for vehicle imagery or task clarity.
