# Alpine Snowboards — Custom WooCommerce Theme

A fully custom WordPress + WooCommerce theme built from scratch for a premium snowboard e-commerce store. No page builders, no starter templates — every line of code written by hand.

![Alpine Snowboards](screenshot.png)

---

## What Was Built

This project is a complete custom theme, not a modification of an existing one. It covers the full customer journey from landing page to checkout.

### Pages & Features

| Page | What's custom |
|---|---|
| **Homepage** | Full-screen hero with image overlay, featured products section |
| **Shop** | Responsive product grid, custom card layout |
| **Single Product** | Two-column layout, image gallery with zoom, size variation selector, live quantity subtotal, ACF tech specs table |
| **Cart** | Custom cart table, live quantity update (no refresh needed), styled empty state |
| **Checkout** | Two-column layout, styled form fields, order review panel |
| **My Account** | Login/Register, Addresses, Account Details — all fully restyled |

### Technical Highlights

- **Page-specific CSS loading** — only the CSS needed for each page is loaded (`cart.css`, `checkout.css`, `my-account.css`). `main.css` loads globally. No bloated single stylesheet.
- **Live cart updates** — quantity changes on the cart page auto-trigger WooCommerce's update without a manual button click
- **Live subtotal** — on the product page, changing quantity shows a real-time subtotal (unit price × quantity) before adding to cart
- **Custom quantity buttons** — +/− buttons injected via JavaScript around WooCommerce's native quantity input
- **ACF integration** — custom Tech Specs (board length, skill level, terrain type, flex rating, core material, weight limit) pulled from Advanced Custom Fields and displayed in a styled table on each product page
- **WooCommerce gallery zoom** — hover zoom on product images, fully compatible with WooCommerce's native zoom script
- **Responsive navigation** — hamburger menu on mobile with smooth open/close animation and outside-click dismiss
- **Mobile-first responsive** — breakpoints at 768px and 480px covering all pages including the cart table (converts to stacked card layout on mobile)

---

## Tech Stack

- **WordPress** (custom theme, no Elementor or Gutenberg blocks)
- **WooCommerce** — product management, cart, checkout, orders
- **Advanced Custom Fields (ACF)** — custom product metadata
- **Vanilla JavaScript** — no jQuery dependencies in theme code
- **CSS custom properties** — consistent design system via CSS variables (colors, radius, shadow, transitions)

---

## Design System

All styling is built on a set of CSS variables defined once and used throughout:

```css
--color-dark: #0d1f2d        /* primary dark */
--color-blue: #4a9bb5        /* brand accent */
--color-blue-light: #a8d8ea  /* hover states */
--color-bg: #f0f7fa          /* page background */
--radius: 8px / --radius-lg: 12px
--shadow / --shadow-hover
--transition: all 0.25s ease
```

Changing the brand colour across the entire site is a one-line edit.

---

## File Structure

```
snowboard-theme/
├── assets/
│   ├── css/
│   │   ├── main.css          # global styles, loaded on every page
│   │   ├── cart.css          # cart page only
│   │   ├── checkout.css      # checkout page only
│   │   └── my-account.css    # account pages only
│   ├── images/
│   │   └── hero.png
│   └── js/
│       └── main.js           # quantity buttons, hamburger nav, live subtotal
├── front-page.php            # homepage template
├── archive-product.php       # shop page
├── single-product.php        # product page
├── woocommerce.php           # WooCommerce wrapper
├── header.php
├── footer.php
└── functions.php             # theme setup, enqueue logic, WooCommerce hooks
```

---

## Key Implementation Decisions

**Conditional CSS enqueuing** — instead of one large stylesheet, `functions.php` checks the current page using WooCommerce conditionals (`is_cart()`, `is_checkout()`, `is_account_page()`) and only loads the relevant CSS. This keeps page weight low and makes maintenance straightforward.

**No floats from WooCommerce** — WooCommerce's own stylesheet applies `float: left; width: 48%` to product columns and gallery elements. These are explicitly overridden with CSS Grid to ensure predictable, modern layouts.

**Zoom compatibility** — WooCommerce's zoom plugin reads natural image pixel dimensions. The theme avoids `object-fit: cover` and fixed heights on the main gallery image to keep zoom coordinate calculations accurate.

---

## Setup

1. Clone or download this repository
2. Place the `snowboard-theme` folder inside `wp-content/themes/`
3. Activate from **Appearance → Themes** in WordPress admin
4. Install and activate **WooCommerce** and **Advanced Custom Fields**
5. In ACF, create a field group for products with fields: `board_length`, `skill_level`, `terrain_type`, `flex_rating`, `core_material`, `weight_limit`
6. Add products, set prices and variations, assign the hero image

---

Built by **Monika Zakaryan**
