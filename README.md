# Implementation Plan: WC Product Carousel MarufLabs

This document outlines the plan to build a standalone WooCommerce Product Carousel plugin that follows the theme's design language and provides a premium, responsive experience.

## 1. Plugin Overview
- **Name**: WC Product Carousel MarufLabs
- **Slug**: `wc-product-carousel-maruflabs`
- **Purpose**: A dedicated WooCommerce product slider/carousel widget for Elementor, optimized for mobile (44% slide width) and perfectly integrated with the active theme's product card styling.

## 2. Technical Stack
- **Library**: Swiper.js (leveraging Elementor's bundled version for efficiency).
- **Core**: WordPress Plugin API, WooCommerce Template System.
- **Frontend Builder**: Elementor Widget API.
- **Styling**: Vanilla CSS with theme-variable inheritance.

## 3. Features
1. **Full WooCommerce Integration**:
   - Fetch products by category, tags, or type (Featured, On Sale, etc.).
   - Uses native `content-product.php` to ensure 100% design consistency with the theme.
2. **Elementor Widget**:
   - Customizable query settings.
   - Carousel controls: Autoplay, Loop, Navigation, Pagination.
   - Responsive breakpoints (Desktop, Tablet, Mobile).
3. **Optimized Mobile UX**:
   - Implements the "44% peek" layout for mobile to encourage horizontal scrolling.
   - Touch-optimized dragging.
4. **Activation/Deactivation**:
   - Clean activation logic with dependency checks (WooCommerce & Elementor).
   - Admin notices for missing requirements.

## 4. Directory Structure
```text
wc-product-carousel-maruflabs/
├── assets/
│   ├── css/
│   │   └── frontend.css      # Carousel-specific layout & theme overrides
│   └── js/
│       └── frontend.js       # Swiper initialization & responsive logic
├── includes/
│   ├── class-plugin.php      # Main plugin controller
│   └── class-widget.php      # Elementor Widget class
└── wc-product-carousel-maruflabs.php # Plugin entry point
```

## 5. Development Steps
1. **Foundation**: Create the main plugin file and directory structure.
2. **Logic**: Implement the product query and template rendering.
3. **Widget**: Build the Elementor widget with all necessary controls.
4. **Aesthetics**: Implement CSS that follows the theme's product card layout.
5. **Animation**: Initialize Swiper.js with the specific mobile width rules.
6. **Polishing**: Add activation hooks and dependency checks.
