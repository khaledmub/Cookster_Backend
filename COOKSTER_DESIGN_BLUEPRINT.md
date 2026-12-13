# Cookster Design Blueprint — Radical Redesign

**Direction:** Beyond Food · Premium Food Media · Digital Food Magazine  
**Rule:** How It Works appears on **Home only**. Every page has a unique composition.

## Brand system

| Token | Value | Use |
|-------|-------|-----|
| Ink / Cinema | `#0B0908` | Heroes, immersive sections |
| Espresso | `#3F2317` | Brand, text, chrome |
| Ember | `#C23B22` | Accent (tomato / burnt) |
| Gold | `#C9A227` | Soft brand highlight |
| Paper | `#F3EEE6` | Reading surfaces |
| Stone | `#E7E0D6` | Soft panels |
| Fonts | Fraunces · Manrope · IBM Plex Sans Arabic | Display / UI / RTL |

## Confirmed public pages

| Page | URL | Role | Art direction |
|------|-----|------|---------------|
| Home | `/` | Convert visitors | Cinematic Food Universe |
| About | `/about_us` | Brand story | Editorial Storytelling |
| Blog | `/blog` | Content discovery | Premium Food Magazine |
| Blog details | `/{locale}/blog/...` | Reading | Immersive Editorial |
| Contact | `/contact_us` | Reach out | Creative Split-Screen |
| Terms | `/terms_of_use` | Legal | Premium Legal Reading |
| Privacy | `/privacy_policy` | Legal | Structured Privacy |
| Delete account | `/delete-account` | Help | Visual Help Center |
| Video deeplink | `/web/visitSingleVideo` | App open | Branded fallback |
| Profile deeplink | `/web/visitProfile` | App open | Branded fallback |

**Not found as web pages:** separate Personal/Business/Sponsored registration URLs (app-download modal only).

---

## Home — Cinematic Food Universe

| # | Section | Creative idea | Imagery | Motion |
|---|---------|---------------|---------|--------|
| 1 | The Food Universe | Full-viewport layered food collage + brand mark + manifesto line | Large hero + vertical clips | Staggered mask reveal, parallax layers |
| 2 | Discover the Taste | Three floating phones simulating short food videos | Vertical food stills inside frames | Parallax phones, hover tilt |
| 3 | One Platform, Three Worlds | Asymmetric worlds (Personal / Business / Sponsored) | Distinct full-bleed photos per world | Horizontal pin or scroll strip |
| 4 | From Kitchen to Screen | Journey using real `works` steps | Kitchen → cook → shoot → share | Pinned scrub / horizontal story |
| 5 | Food Has No Borders | Asymmetric editorial photo mosaic | Overlapping food photography | Image mask + scale on scroll |
| 6 | People Behind Every Bite | Community atmosphere (no invented users) | People/kitchen/restaurant photos | Soft stagger |
| 7 | Next Food Story | Download CTA + mockup | Mockup + cinematic bg | Magnetic CTAs |

## About — Editorial Brand Storytelling

Sections: Our Story · Vision · Community · What Makes Us Different · Ecosystem (Personal/Business/Sponsored) · Join Journey. Sticky media + large typography. CMS body preserved.

## Blog — Premium Food Magazine

Editorial hero (featured post) · Visual category rails · Featured stories · Latest magazine list · App CTA. No How It Works.

## Blog Details — Immersive Reading

Full-bleed cover · Overlapping title block · Comfortable reading column · Share · Related stories. Quiet motion.

## Contact — Split Screen

Left cinematic food plane · Right form + editorial contact facts. Preserve `#contactForm` / AJAX.

## Terms / Privacy — Legal Reading

Doc meta · Sticky TOC · Wide reading column · Progress indicator. Minimal motion.

## Delete Account — Visual Help Center

Manage Your Account hero · Illustrated 4-step path · Email request · Aftermath · Support. No fake deletion form.

## Shared components

Fullscreen nav · Morphing header · Cinematic footer · Page wipe transitions · Magnetic buttons · Back-to-top · Download modal (unchanged IDs).

## Constraints

No Laravel/route/API/DB changes · Preserve CMS, blog URLs, contact submit, delete mailto, locale switch · Do not invent stats/users · Do not alter legal copy.
