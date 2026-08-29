# Design System — Karang Taruna UKKT 01

## Design Philosophy

**Monochrome Refresh** — Keep the black/white/gray palette, but make it bolder, more modern, and more purposeful. The design should feel confident and youthful while maintaining professionalism.

### Core Principles
1. **Bold hierarchy** — Headlines should command attention, body text should be effortless to read
2. **Generous whitespace** — Let content breathe; spacing is a design element
3. **Purposeful motion** — Every animation should have meaning, not decoration
4. **Consistent rhythm** — Tight and generous spacing create visual cadence
5. **Youthful energy** — This is a youth organization; the design should feel alive

---

## Color Palette

### Primary (Monochrome)
| Token | Light | Dark | Usage |
|-------|-------|------|-------|
| `--color-bg` | `#ffffff` | `#0a0a0a` | Page background |
| `--color-surface` | `#fafafa` | `#171717` | Card backgrounds, elevated surfaces |
| `--color-border` | `#e5e5e5` | `#262626` | Dividers, card borders |
| `--color-text` | `#171717` | `#f5f5f5` | Primary text |
| `--color-text-secondary` | `#737373` | `#a3a3a3` | Secondary text, labels |
| `--color-text-muted` | `#a3a3a3` | `#525252` | Tertiary text, placeholders |

### Accent (Minimal)
| Token | Value | Usage |
|-------|-------|-------|
| `--color-accent` | `#171717` (light) / `#ffffff` (dark) | Primary actions, focus states |
| `--color-accent-hover` | `#404040` (light) / `#e5e5e5` (dark) | Hover states for primary actions |

### Semantic
| Token | Value | Usage |
|-------|-------|-------|
| `--color-success` | `#22c55e` | Success states, online indicators |
| `--color-error` | `#ef4444` | Error states, validation |
| `--color-warning` | `#f59e0b` | Warning states |

---

## Typography

### Font Stack
| Variable | Font | Weights | Usage |
|----------|------|---------|-------|
| `--font-sans` | Inter | 400, 500, 600 | Body text, UI elements |
| `--font-display` | Space Grotesk | 500, 600, 700 | Headings, titles, numbers |
| `--font-accent` | Instrument Serif | 400 italic | Decorative emphasis in headings |

### Type Scale
| Element | Size (mobile) | Size (desktop) | Weight | Line Height | Letter Spacing |
|---------|---------------|----------------|--------|-------------|----------------|
| Display | 2.5rem (40px) | 4.5rem (72px) | 700 | 1.05 | -0.02em |
| H1 | 2.25rem (36px) | 3.5rem (56px) | 700 | 1.1 | -0.02em |
| H2 | 1.75rem (28px) | 2.5rem (40px) | 700 | 1.15 | -0.015em |
| H3 | 1.25rem (20px) | 1.5rem (24px) | 600 | 1.25 | -0.01em |
| H4 | 1.125rem (18px) | 1.25rem (20px) | 600 | 1.3 | 0 |
| Body | 1rem (16px) | 1rem (16px) | 400 | 1.6 | 0 |
| Small | 0.875rem (14px) | 0.875rem (14px) | 400 | 1.5 | 0 |
| Caption | 0.75rem (12px) | 0.75rem (12px) | 500 | 1.4 | 0.05em |

### Typography Rules
- **Headlines**: Use `font-display` (Space Grotesk), tight tracking (-0.02em to -0.01em)
- **Body**: Use `font-sans` (Inter), normal tracking (0), generous line height (1.6)
- **Labels/Captions**: Uppercase, wide tracking (0.05em-0.1em), `font-sans` medium weight
- **Accent text**: Use `font-accent` (Instrument Serif) italic for emphasis within headlines

---

## Spacing System

### Base Unit: 4px

| Token | Value | Usage |
|-------|-------|-------|
| `--space-1` | 4px | Tight gaps, icon padding |
| `--space-2` | 8px | Small gaps, inline spacing |
| `--space-3` | 12px | Form field gaps |
| `--space-4` | 16px | Card padding (compact), list item gaps |
| `--space-5` | 20px | Standard component gaps |
| `--space-6` | 24px | Card padding, section inner spacing |
| `--space-8` | 32px | Section gaps (mobile) |
| `--space-10` | 40px | Section gaps (desktop) |
| `--space-12` | 48px | Major section spacing |
| `--space-16` | 64px | Hero sections, major dividers |
| `--space-20` | 80px | Page section spacing (mobile) |
| `--space-24` | 96px | Page section spacing (desktop) |
| `--space-32` | 128px | Hero section vertical padding |

### Section Padding
| Context | Mobile | Desktop |
|---------|--------|---------|
| Hero sections | `py-24 sm:py-32` | `py-32 lg:py-40` |
| Standard sections | `py-16 sm:py-20` | `py-20 sm:py-28` |
| Compact sections | `py-12 sm:py-16` | `py-16 sm:py-20` |

---

## Border Radius

| Token | Value | Usage |
|-------|-------|-------|
| `--radius-sm` | 8px | Small elements, badges |
| `--radius-md` | 12px | Form inputs, buttons |
| `--radius-lg` | 16px | Cards (compact) |
| `--radius-xl` | 24px | Cards (standard) |
| `--radius-2xl` | 32px | Cards (featured), images |
| `--radius-full` | 9999px | Pills, avatars, circular elements |

### Border Radius Rules
- **Cards**: `rounded-2xl` (24px) for standard, `rounded-3xl` (32px) for featured
- **Buttons**: `rounded-full` for pill shape, `rounded-xl` for rectangular
- **Images**: `rounded-2xl` (24px) for standard, `rounded-3xl` (32px) for featured
- **Form inputs**: `rounded-xl` (16px)
- **Avatars**: `rounded-full`

---

## Shadows

### Elevation System
| Level | Light Mode | Dark Mode | Usage |
|-------|------------|-----------|-------|
| `shadow-sm` | `0 1px 2px rgba(0,0,0,0.05)` | `0 1px 2px rgba(0,0,0,0.3)` | Subtle elevation |
| `shadow-md` | `0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1)` | `0 4px 6px -1px rgba(0,0,0,0.4), 0 2px 4px -2px rgba(0,0,0,0.3)` | Cards, dropdowns |
| `shadow-lg` | `0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1)` | `0 10px 15px -3px rgba(0,0,0,0.5), 0 4px 6px -4px rgba(0,0,0,0.4)` | Modals, floating elements |
| `shadow-xl` | `0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1)` | `0 20px 25px -5px rgba(0,0,0,0.6), 0 8px 10px -6px rgba(0,0,0,0.5)` | Featured cards, hero elements |

---

## Layout

### Container
| Breakpoint | Max Width | Padding |
|------------|-----------|---------|
| Mobile | 100% | `px-4` (16px) |
| Tablet | 100% | `px-6` (24px) |
| Desktop | `max-w-6xl` (1152px) | `px-6` (24px) |
| Large Desktop | `max-w-7xl` (1280px) | `px-6` (24px) |

### Grid System
- **12-column grid** on desktop
- **2-column grid** on mobile
- **Gap**: `gap-5` (20px) to `gap-8` (32px) depending on context

### Content Width
| Element | Max Width |
|---------|-----------|
| Prose (long text) | `max-w-2xl` (672px) |
| Standard content | `max-w-4xl` (896px) |
| Wide content | `max-w-6xl` (1152px) |
| Full width | 100% |

---

## Components

### Buttons

#### Primary Button
```
bg-neutral-900 text-white (light)
bg-white text-neutral-900 (dark)
rounded-full
px-7 py-3.5
text-sm font-semibold
transition
hover:bg-neutral-700 (light)
hover:bg-neutral-200 (dark)
```

#### Secondary Button
```
border border-neutral-300 (light)
border border-neutral-700 (dark)
rounded-full
px-7 py-3.5
text-sm font-semibold
transition
hover:border-neutral-900 (light)
hover:border-white (dark)
```

#### Ghost Button
```
text-neutral-900 (light)
text-white (dark)
text-sm font-semibold
transition
hover:underline
underline-offset-4
```

### Cards

#### Standard Card
```
rounded-2xl (24px)
border border-neutral-200 (light)
border border-neutral-800 (dark)
p-6
transition
hover:-translate-y-1.5
hover:border-neutral-900 (light)
hover:border-neutral-500 (dark)
```

#### Featured Card
```
rounded-3xl (32px)
border border-neutral-200 (light)
border border-neutral-800 (dark)
p-8
transition
hover:-translate-y-2
hover:border-neutral-900 (light)
hover:border-neutral-500 (dark)
```

### Form Inputs
```
w-full
rounded-xl (16px)
border border-neutral-300 (light)
border border-neutral-700 (dark)
bg-transparent
px-4 py-3
text-sm
outline-none
transition
focus:border-neutral-900 (light)
focus:border-white (dark)
```

### Badges/Tags
```
rounded-full
border border-neutral-200 (light)
border border-neutral-700 (dark)
px-3 py-1
text-[11px] font-medium
uppercase tracking-wider
text-neutral-500 (light)
text-neutral-400 (dark)
```

---

## Animations

### Scroll Reveal
```css
.reveal {
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.reveal.is-visible {
  opacity: 1;
  transform: translateY(0);
}
```

### Hover Transitions
- **Cards**: `transition duration-300 hover:-translate-y-1.5`
- **Buttons**: `transition hover:bg-neutral-700`
- **Links**: `transition hover:underline underline-offset-4`
- **Images**: `transition duration-500 group-hover:scale-105 group-hover:grayscale-0`

### Easing
- **Standard**: `ease` (cubic-bezier(0.25, 0.1, 0.25, 1))
- **Spring**: `cubic-bezier(0.16, 1, 0.3, 1)`
- **Smooth**: `cubic-bezier(0.4, 0, 0.2, 1)`

---

## Dark Mode

### Implementation
- Class-based: `.dark` on `<html>`
- Persisted to `localStorage` key `kt-theme`
- Respects `prefers-color-scheme: dark` on first visit

### Dark Mode Rules
- Background: `neutral-950` (#0a0a0a)
- Surface: `neutral-900` (#171717)
- Border: `neutral-800` (#262626)
- Text: `neutral-100` (#f5f5f5)
- Secondary text: `neutral-400` (#a3a3a3)

---

## Responsive Breakpoints

| Breakpoint | Width | Columns | Grid Gap |
|------------|-------|---------|----------|
| Mobile | < 640px | 2 | `gap-4` |
| Tablet | 640px - 1023px | 2-4 | `gap-5` |
| Desktop | ≥ 1024px | 12 | `gap-6` to `gap-8` |

---

## Accessibility

### Focus States
- Visible focus rings on all interactive elements
- Use `focus-visible` for keyboard-only focus indicators
- Focus ring: `ring-2 ring-neutral-900 ring-offset-2` (light) / `ring-2 ring-white ring-offset-2` (dark)

### Touch Targets
- Minimum 44x44px for all interactive elements
- Use `size-10` (40px) or larger for buttons and links

### Color Contrast
- Primary text: ≥ 4.5:1 against background
- Secondary text: ≥ 3:1 against background
- Interactive elements: ≥ 3:1 against background

### Motion
- Respect `prefers-reduced-motion: reduce`
- Disable animations when reduced motion is preferred
- Provide static alternatives for animated content

---

## Anti-Patterns to Avoid

1. **Don't use pure black/gray** — Always use tinted neutrals (neutral-900, not black)
2. **Don't use gray text on colored backgrounds** — Use white/near-white for contrast
3. **Don't nest cards inside cards** — Keep hierarchy flat
4. **Don't use bounce/elastic easing** — Feels dated; use smooth easing
5. **Don't use purple gradients** — Overused in AI-generated designs
6. **Don't use Inter for everything** — Use Space Grotesk for headings
7. **Don't skip focus states** — Accessibility is not optional
8. **Don't use fixed widths on mobile** — Always use responsive widths

---

## File Structure

```
resources/
├── css/
│   └── app.css          # Design tokens, component styles
├── js/
│   └── app.js           # Animations, interactions
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── partials/
    │   ├── navbar.blade.php
    │   └── footer.blade.php
    ├── home.blade.php
    ├── tentang.blade.php
    └── ...
```

---

## Notes

- This is a **monochrome refresh**, not a complete overhaul
- Keep the existing structure, improve the execution
- Focus on **hierarchy**, **spacing**, and **motion**
- Maintain dark mode support throughout
- Test on mobile first, enhance on desktop
