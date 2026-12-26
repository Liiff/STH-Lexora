---
name: "STH Lexora — Academic Elegance"
description: "An editorial, authoritative academic design system for STH Lexora, an Indonesian higher education institution specializing in law."
---

## Overview

STH Lexora embodies **Academic Elegance**: a dignified, authoritative, and trustworthy institutional aesthetic inspired by prestigious international law schools. The visual language balances deep judicial navy surfaces with warm ivory paper tones and restrained academic gold accents, paired with editorial serif headlines and crisp sans-serif body typography. Generous whitespace, structured grid alignment, and formal Indonesian institutional copy reinforce credibility without feeling commercial or corporate.

## Colors

The palette anchors on **Deep Navy** (`#14243A`) and **Dark Navy** (`#0B1728`) for institutional authority, balanced by **Ivory** (`#F7F5EF`) and **White** (`#FFFFFF`) for editorial clarity, with **Academic Gold** (`#C5A15B`) reserved for ceremonial accents, subtle borders, and highlights on dark surfaces. On light ivory or white surfaces, **Gold Text** (`#775A1B`) ensures WCAG AA contrast for small labels and category tags.

```yaml
colors:
  deep-navy: "#14243A"
  dark-navy: "#0B1728"
  ivory: "#F7F5EF"
  white: "#FFFFFF"
  academic-gold: "#C5A15B"
  gold-text: "#775A1B"
  primary: "#14243A"
  on-primary: "#FFFFFF"
  primary-container: "#213148"
  on-primary-container: "#EBF1FF"
  secondary: "#C5A15B"
  on-secondary: "#0B1728"
  surface: "#F7F5EF"
  on-surface: "#14243A"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F3F1EB"
  surface-container: "#E4E2DD"
  on-surface-variant: "#44474D"
  outline: "#75777D"
  outline-variant: "#C8C6C1"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

A classic editorial pairing: **Playfair Display** provides gravitas and scholarly distinction for display and section headings, while **Inter** delivers crisp, high-legibility navigation, metadata, and long-form academic copy. Every display or headline level above `32px` includes a `-mobile` counterpart for `360px` viewports.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair Display"
    fontSize: 56px
    fontWeight: 700
    lineHeight: 62px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Playfair Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Playfair Display"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Playfair Display"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.5px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.6px
```

## Layout & Spacing

Desktop layouts (`1366px`) use a centered `1200px` max-width editorial grid with generous section breathing room (`64px`–`80px` vertical rhythm). Mobile layouts (`360px`) collapse multi-column grids to a single column with `16px`–`20px` horizontal gutters and `-mobile` typography tokens. An `8px` base step governs all spacing.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **tonal surface layering** (`ivory` alternating with `white` and `deep-navy`) and crisp `1px` structural hairlines (`outline-variant`) rather than heavy drop shadows. Elevated cards on white or ivory use subtle borders and restrained ambient shadows only on hover.

## Shapes

Architectural, restrained corner radii: sharp-edged editorial containers (`4px`–`8px`) reflect the formality of legal scholarship, avoiding overly playful pill shapes on cards.

```yaml
rounded:
  none: 0px
  sm: 4px
  DEFAULT: 6px
  md: 8px
  lg: 12px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are deliberate and understated. Interactive links, buttons, and cards respond smoothly in `150ms`–`200ms` without bouncy or decorative motion.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Formal, scholarly, principled, and welcoming. Copy uses standard Indonesian academic register (*bahasa Indonesia baku*), avoiding marketing hype or commercial law-firm sales language.
- **Capitalisation:** Title case for institutional navigation and headings; sentence case for body copy and descriptions.
- **Dates & numbers:** Indonesian formal date format (`18 Desember 2026`) with `tabular-nums` for alignment in announcement lists.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
