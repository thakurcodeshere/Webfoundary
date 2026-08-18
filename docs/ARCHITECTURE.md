# Architectural Scaling Roadmap & Future Expansion

Foundry OnePage is designed not merely as a single-page brochure, but as **Version 1 of an extensible digital web platform**.

---

## 1. Modular Template Hierarchy

The theme already includes clean, standalone templates for future expansion:

```text
/                      -> front-page.php (Single-page narrative)
/services/             -> archive-foundry_service.php (Services archive)
/services/service-slug -> single-foundry_service.php or single.php (Dedicated capability landing page)
/case-studies/         -> page.php or custom CPT archive
/blog/                 -> index.php & single.php
/404                   -> 404.php (Accessible fallback)
```

---

## 2. Recommended Expansion Modules

When business growth necessitates additional layers, you can activate them without restructuring the theme:

### Phase 1: Dedicated Service Landing Pages
- Already supported via `cpt-services.php` and `single.php`.
- Each service can have its own comprehensive technical page with deep SEO content, customer proof, and direct callback modal triggers.

### Phase 2: Case Studies & Portfolio Custom Post Type
- Register `foundry_case_study` in `inc/cpt-portfolio.php`.
- Create `template-parts/portfolio.php` and call `get_template_part('template-parts/portfolio')` in `front-page.php` between Services and Trust.

### Phase 3: External CRM Webhook Integration
- In `inc/leads.php`, add a `wp_remote_post()` action inside `foundry_handle_contact_submission()` to push leads directly to HubSpot, Zapier, Make.com, or a Slack channel webhook in addition to the native WordPress database storage.

### Phase 4: Headless / REST API Extensibility
- The lead pipeline endpoints can be queried or submitted to via the standard WordPress REST API endpoint (`/wp-json/foundry/v1/leads`), allowing mobile apps or headless Next.js frontends to interact with the same backend pipeline.
