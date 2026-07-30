# WordPress Elementor Project

A modern, premium business website built using WordPress + Elementor Free, running locally via Docker.

## 🚀 Quick Start

```bash
docker-compose up -d
```
Visit: **[http://localhost:8080](http://localhost:8080)**

## 🏗️ Architecture

| Service | Container | Port |
|---------|-----------|------|
| WordPress | `wp_app` | 8080 |
| MySQL 8.0 | `wp_db` | 3306 |
| WP-CLI | `wp_cli` | — |

## 🎨 Design System

### Global Colors
| Token | Hex | Usage |
|-------|-----|-------|
| Primary | `#020C1B` | Headings, dark backgrounds |
| Secondary | `#E05A47` | Buttons, accents, CTAs |
| Text | `#5B6B7C` | Body paragraphs |
| Accent | `#E05A47` | Links, highlights |
| Light BG | `#F4F7FB` | Alternating sections |
| Dark Footer | `#01060D` | Footer background |

### Typography
- **Font**: Open Sans (Google Fonts)
- **Weights**: 300, 400, 600, 700, 800
- **Hierarchy**: 64px Hero → 42px Section Titles → 24px Card Titles → 16px Body

## 📄 Homepage Sections

1. **Sticky Header** — Logo left, nav links + CTA button right, white bg with soft shadow
2. **Hero (95vh)** — Dark gradient (`#020C1B` → `#071D3A`), bold headline, description, 2 rounded CTA buttons
3. **About** — Two-column layout (image + text), rounded image with shadow
4. **Services** — 3 white cards with icons, hover lift animation, shadows
5. **Why Choose Us** — 4 feature cards with bordered style
6. **Contact** — Dark background, icon boxes for address/phone/email + white contact form card
7. **Footer** — 4-column layout (Logo, Company links, Resources, Newsletter) + copyright bar

## ✨ UI/UX Features

- Rounded corners (12–30px) throughout
- Soft shadows and hover lift effects on cards
- Smooth transitions (0.3s ease) on buttons and interactive elements
- Gradient hero background
- Responsive layout (tablet/mobile breakpoints)
- Custom scrollbar styling
- Google Fonts (Open Sans) loaded externally
- Text selection highlighting in accent color

## 📁 Project Files

```
wordpress-project/
├── docker-compose.yml              # Docker services config
├── README.md                       # This file
└── wp-content/
    ├── mu-plugins/
    │   ├── auto-login.php          # Auto-login for dev/testing
    │   └── custom-styles.php       # Premium CSS (hover, responsive, transitions)
    ├── generate_elementor.php      # Programmatic Elementor page builder
    ├── set_homepage.php            # Sets static front page
    ├── flush_cache.php             # Clears Elementor + WP cache
    └── fix_homepage.php            # Publishes page + sets as homepage
```

## 🔧 Dev Utilities

| Script | Purpose |
|--------|---------|
| `generate_elementor.php` | Rebuilds homepage from PHP → Elementor JSON |
| `flush_cache.php` | Clears Elementor CSS cache |
| `fix_homepage.php` | Publishes page + sets as static front page |
| `auto-login.php` | Visit `/?subagent_login=1` to auto-login as admin |

## ✅ Status
Homepage is **fully generated, published, and set as the static front page**.
All sections render with premium UI/UX styling, hover animations, and responsive breakpoints.
