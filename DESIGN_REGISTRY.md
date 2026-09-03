# WebFoundry Design Registry & Architecture Contract

*Mandatory Architectural Governance conforming to the Antigravity Autonomous Design Engineering Governor.*

---

## 1. Core Principle: Zero Unchecked Visual Chaos

WebFoundry adheres strictly to intentional, cohesive, accessible, and production-grade engineering. Random neon colors, gratuitous floating elements, unconstrained box-shadows, and arbitrary inline styles are strictly prohibited.

---

## 2. Approved Component Sources & Standards

| Layer | Approved Source Pattern | Standard Implementation |
| :--- | :--- | :--- |
| **Foundations & Primitives** | `shadcn/ui` / Radix UI | Semantic HTML5, accessible ARIA roles, unstyled logic, strict keyboard navigation |
| **Animation & Transitions** | `Motion` (Framer Motion principles) | Standardized 5-tier timing scale, spring constraints, strict reduced-motion overrides |
| **Visual Effects & Highlights** | `Magic UI` | Controlled light accents, subtle pulses, zero video-game HUD styling |

---

## 3. Core Component Primitives (`@/design-system`)

All UI elements must utilize or extend these approved primitives:

### `Button` (`.btn`)
* **Variants**:
  * `.btn-primary`: Accent blue (`hsl(217, 91%, 60%)`), white copy, subtle elevation.
  * `.btn-secondary`: Deep midnight slate (`hsl(222, 47%, 11%)`), high contrast.
  * `.btn-ghost`: Transparent background, subtle border, hover tint.
* **Sizes**:
  * `.btn-sm`: `padding: 8px 16px; min-height: 40px;`
  * `.btn`: `padding: 10px 22px; min-height: 40px;`
  * `.btn-lg`: `padding: 14px 28px; min-height: 48px;`
* **Accessibility**: Minimum touch target of **`40x40px`**, visible `:focus-visible` ring.
* **States**: Normal, hover (translateY -1px), active (translateY 0), loading (`.is-loading` with accessible spinner).

### `Card` (`.pillar-card`, `.service-card`, `.trust-card`, `.contact-card`, `.foundry-card`)
* **Radii Scale**: Governed by `--radius-lg` (12px) or `--radius-xl` (16px).
* **Elevations**: Governed by `--shadow-sm`, `--shadow-md`, `--shadow-lg`.
* **Micro-interactions**: Subtle `translateY(-4px)` with `--motion-medium` (0.28s) transition.

### `Input` & `Textarea` (`.form-control`)
* **Heights**: Minimum `42px` touch target for mobile/tablet.
* **Focus State**: Visible `2px` focus ring with `2px` offset (`var(--focus-ring)`).
* **Validation**:
  * Dynamic `aria-invalid="true"` and `aria-describedby="error-[field]"` bindings.
  * Error background: `var(--color-status-error-subtle)`.
  * Error border: `var(--color-status-error)`.

### `Dialog` / `Modal` (`#callback-modal`)
* **ARIA Standards**: `role="dialog"`, `aria-modal="true"`, `aria-labelledby="callback-modal-title"`.
* **Keyboard Navigation**: Focus trapping inside modal, `Escape` key dismiss, auto-focus return to trigger element upon closing.
* **Motion**: Level 2 Component scale (`0.28s` ease-in-out opacity and subtle scale).

### `Badge` (`.section-badge`, `.service-badge`, `.modal-badge`, `.foundry-badge`)
* **Border Radii**: Strictly `--radius-pill` (9999px).
* **Typography**: Uppercase, tracked `0.05em`, `11px` to `12px` font size.

### `Toast` (`#foundry-toast`)
* **Accessibility**: `role="alert"`, `aria-live="polite"`, `aria-atomic="true"`.
* **Timing**: Auto-dismisses at 5000ms. Slide & fade with `--motion-medium` (0.28s).

### `EmptyState`
* Dedicated message container with centered iconography, helpful copy, and clear call-to-action button.

---

## 4. Standardized Motion Timing Scale (Mandatory Governor Law 5)

Animations must strictly map to this 5-tier motion scale:

```css
--motion-timing-micro: 0.12s;                 /* 120ms - Level 1: Button press, hover, icon feedback */
--motion-timing-small: 0.18s;                 /* 180ms - Level 1/2: Tooltips, micro-transitions */
--motion-timing-medium: 0.28s;                /* 280ms - Level 2/3: Dialogs, dropdowns, content switches */
--motion-timing-large: 0.42s;                 /* 420ms - Level 4: Page & layout transitions */
--motion-timing-experiential: 0.75s;          /* 750ms - Level 5: Hero simulations, dense topology graphs */
```

### Motion Level Discipline
* **Level 0 (None)**: Pure instant state switch.
* **Level 1 (Micro)**: Button hover, active state, link underline reveal.
* **Level 2 (Component)**: Modal dialog appearance, mobile drawer slide.
* **Level 3 (Section)**: Scroll-spy navigation indicators, card elevation on hover.
* **Level 4 (Page)**: Layout switches, route changes.
* **Level 5 (Experience)**: Hero metric graphic simulation.
* **Rule**: Never use Level 5 everywhere.

---

## 5. Standardized Border Radii Scale (Mandatory Governor Law 7)

```css
--radius-sm: 4px;                             /* 4px - Inputs, small tags, sub-badges */
--radius-md: 8px;                             /* 8px - Buttons, metric boxes */
--radius-lg: 12px;                            /* 12px - Component cards, service items */
--radius-xl: 16px;                            /* 16px - Featured cards, modal windows */
--radius-2xl: 24px;                           /* 24px - Large container wrappers */
--radius-pill: 9999px;                        /* 9999px - Pills, badges, round avatars */
```

---

## 6. Centralized Color Tokens (Mandatory Governor Law 6)

Zero raw hex codes are permitted in component stylesheets. All colors must resolve through `:root` CSS custom properties:
* **Backgrounds**: `--color-bg-main`, `--color-bg-surface`, `--color-bg-subtle`.
* **Foregrounds**: `--color-text-main`, `--color-text-muted`, `--color-text-light`, `--color-text-inverse`.
* **Borders**: `--color-border`, `--color-border-hover`.
* **Accents**: `--color-accent`, `--color-accent-hover`, `--color-accent-subtle`, `--color-secondary`.
* **Status**: `--color-status-success`, `--color-status-error`, `--color-status-warning`, `--color-status-info`.
* **Spectrum**: `--color-spectrum-emerald`, `--color-spectrum-amber`, `--color-spectrum-rose`, `--color-spectrum-sky`.
* **Syntax**: `--color-syntax-keyword`, `--color-syntax-var`, `--color-syntax-func`, `--color-syntax-prop`, `--color-syntax-str`, `--color-syntax-bool`.

---

## 7. Accessibility & Responsive Verification (Laws 9, 10, 11, 16)

1. **Focus Ring (WCAG 2.1 AA)**:
   ```css
   :focus-visible {
     outline: none;
     box-shadow: 0 0 0 2px var(--color-bg-surface), 0 0 0 4px var(--color-accent);
   }
   ```
2. **Touch Targets**: Minimum **`40x40px`** for all buttons, links, toggles, close buttons, and form controls across all viewports.
3. **Breakpoints Tested**:
   * Mobile: `360px`
   * Tablet: `768px`
   * Laptop: `1024px`
   * Desktop: `1280px+`
4. **Reduced Motion**: Under `@media (prefers-reduced-motion: reduce)`, all transforms and animations are neutralized to `0.01ms` duration with `transform: none !important`.
