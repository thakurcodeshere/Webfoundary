# WebFoundry OnePage WordPress Architecture

> **A lightweight, conversion-oriented WordPress web foundation engineered as Version 1 of a scalable digital platform.**

---

## 1. Executive Summary

WebFoundry OnePage is a bespoke single-page WordPress theme engineered adhering to the **Developer × Designer Curated Engineering Loop**. It replaces slow, bloated generic multi-purpose page builders with a native, modular PHP template architecture, custom HSL design system tokens, zero-trust security pipelines, sub-400ms TTFB engineering, and an integrated 7-stage lead management CRM in the WordPress dashboard.

```text
Business Intent 
   → Information Architecture 
      → UX Flow 
         → Visual System 
            → Interaction System 
               → Engineering System 
                  → Performance 
                     → Security 
                        → Lead CRM 
                           → Future Expansion
```

---

## 2. System Architecture Layers

```text
foundry-theme/
│
├── style.css                  # Theme Header + Design Tokens & System Variables
├── functions.php              # Theme Setup, Enqueuing, Asset Optimization & Includes
├── header.php                 # Semantic HTML5 Header, OpenGraph, Skip Link, Sticky Navigation
├── footer.php                 # Semantic Footer, Dynamic Widgets, Toast Alert & Back-To-Top
├── front-page.php             # Single-Page Orchestrator Template
├── index.php                  # Fallback WordPress Template
├── page.php                   # Single Page Template (Future Expansion)
├── single.php                 # Single Post/Service Template (Future Expansion)
├── 404.php                    # Accessible 404 Error Template
│
├── template-parts/            # Modular UI Components
│   ├── hero.php               # First-Impression Engine & Eyebrow CTA
│   ├── about.php              # Story, Mission & Differentiator Statistics
│   ├── services.php           # Dynamic Capabilities Grid (CPT + Fallback)
│   ├── trust.php              # Trust Metrics, Value Pillars & Social Proof
│   ├── cta-callback.php       # High-Conversion Callback Action Strip
│   ├── contact.php            # Direct Contact Info & Contact Form
│   └── modal-callback.php     # Accessible Dialog for "Request a Call Back"
│
├── inc/                       # Backend Engineering Subsystems
│   ├── customizer.php         # Live WP Customizer (Hero, About, Contact, Social)
│   ├── cpt-services.php       # Custom Post Type 'foundry_service' & Metaboxes
│   ├── leads.php              # Lead Storage, AJAX Endpoints, Admin Dashboard & CSV Export
│   ├── security.php           # Nonce Verification, Rate Limiting, Sanitization & Headers
│   ├── performance.php        # Script Deferring, Clean Head, Resource Hints
│   └── analytics.php          # GA4 / GTM Custom Event Bridge
│
└── assets/                    # Frontend Assets
    ├── css/
    │   ├── main.css           # Curated Design System (Zero Clichés, Fluid Grid)
    │   └── admin.css          # WP Admin Dashboard Lead Management Styling
    └── js/
        ├── main.js            # Vanilla ES6+ (Scroll Spy, AJAX Forms, Modal Focus Trap)
        └── admin.js           # Admin Lead Status Triage & CSV Export triggers
```

---

## 3. Dual Lead Pipeline Architecture

The website implements two independent, secure lead generation funnels:

### Funnel A: Direct Contact Inquiry
* **Fields:** Name, Email, Service Interest, Message
* **Protection:** Honeypot bot trap + WP Nonce + Server-side Sanitization + Transient Rate Limiting (max 3/5min)
* **Action:** Persists to `wp_foundry_leads` table, sends responsive HTML email to admin, displays instant toast confirmation.

### Funnel B: Priority Call Back Request
* **Fields:** Name, Phone Number, Preferred Time Slot (Morning / Afternoon / Late / ASAP), Topic Note
* **Interface:** Accessible Modal Dialog with keyboard focus trap, ESC listener, and smooth entry
* **Action:** Persists with `callback` type in database, triggers high-priority email notification.

---

## 4. Key Highlights & Performance Benchmarks

| Feature | Foundry Implementation | Standard Bloated Themes |
| :--- | :--- | :--- |
| **Page Speed (FCP)** | `< 0.8s` (Sub-second target) | 2.5s - 5.0s |
| **Dependencies** | 0 external libraries (Pure Vanilla CSS + ES6+) | 20+ plugins, jQuery, heavy CSS frameworks |
| **Anti-Spam** | Dual Native Honeypot + Transient Throttling + Nonces | Heavy Captcha scripts blocking users |
| **Lead Management** | Native WP Admin pipeline with 7 stages & CSV export | Requires paid 3rd-party form plugins |
| **Expansion Ready** | Built-in CPTs, modular templates, and single views | Fragile shortcodes and page builder lock-in |

---

## 5. Live Interactive Preview

A standalone live preview is included in `preview/index.html`. You can open it in any browser to test:
- Full responsive breakpoints (Desktop, Tablet 768px, Mobile 375px)
- Interactive form validation and submissions (stored in browser `localStorage`)
- Live WP Admin Lead Pipeline simulation with real-time status updates and CSV export!
