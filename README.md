# DailyGadget — High-Converting WooCommerce WordPress Theme

**DailyGadget** is a lightweight, modern, and ultra-fast custom WordPress theme crafted specifically for gadget, electronics, and general goods mini-stores. It gives you a premium e-commerce presence without the heavy cost or sluggish performance of paid commercial themes.

---

## Key Features

- **Hybrid Order Flow**: Supports both standard WooCommerce checkout (Credit/Debit Card, Bank Transfer, Cash on Delivery) and an instant **"Order via WhatsApp"** button on every product.
- **Mobile-First App Experience**: Includes a sleek sticky bottom bar (Home, Shop, WhatsApp, Cart, Account) inspired by modern retail mobile apps.
- **Slide-out Mini Cart Drawer**: Instant slide-over cart drawer that updates via AJAX without page reloads.
- **Zero Bloat & Fast Speeds**: Built using pure vanilla CSS and JS—no jQuery bloat or heavy visual builders required, running fast even on budget shared hosting.
- **Customizer Friendly**: Update your WhatsApp phone number, announcement bar text, delivery guarantees, and brand colors directly from `Appearance > Customize`.
- **WooCommerce Native**: 100% compatible with WooCommerce standard product galleries (zoom, lightbox, slider), sale percentage badges (`-20% OFF`), and checkout forms.

---

## Theme Structure

```text
dailygadget/
├── 404.php                 # Friendly not-found page with search & catalog link
├── archive.php             # Archive / category template
├── footer.php              # Multi-column footer, trust badges, mobile bottom bar, mini-cart drawer
├── front-page.php          # Dynamic storefront (hero banner, perks strip, trending products, WhatsApp CTA)
├── functions.php           # Theme setup, WooCommerce declarations, script/style enqueuing
├── header.php              # Announcement bar, header search, quick WhatsApp button, cart count
├── index.php               # Fallback blog archive
├── page.php                # Standard page wrapper (supports WooCommerce Cart & Checkout)
├── screenshot.png          # High-resolution theme preview for WP Admin
├── single.php              # Single blog article template
├── style.css               # Theme definition and CSS design system
├── woocommerce.php         # Master WooCommerce wrapper
├── assets/
│   ├── css/
│   │   └── woocommerce.css # Dedicated WooCommerce styling
│   └── js/
│       └── theme.js        # Mobile drawer, cart slideout, and WhatsApp order message generator
└── inc/
    ├── customizer.php      # WordPress Customizer controls (WhatsApp, colors, delivery text)
    ├── template-tags.php   # Lightweight SVG icons and breadcrumb logic
    └── woocommerce-hooks.php # Sale badge calculations, WhatsApp button hook, AJAX cart fragments
```

---

## Installation Instructions

### Option 1: Upload via WordPress Admin (Recommended)
1. Download the `dailygadget.zip` file.
2. In your WordPress Admin Dashboard, navigate to **Appearance > Themes**.
3. Click **Add New Theme** at the top, then click **Upload Theme**.
4. Choose `dailygadget.zip` and click **Install Now**.
5. Click **Activate**.

### Option 2: Direct Directory Copy
1. Copy the `dailygadget` directory directly into your WordPress installation:
   `wp-content/themes/dailygadget`
2. Go to **Appearance > Themes** in your WordPress dashboard and click **Activate**.

---

## Recommended Free Plugins (Zero Cost)

To run a fully functional online store on a tight budget, install these free plugins:

1. **WooCommerce** (Free) — Core store engine for products, inventory, and order processing.
2. **Cash on Delivery (COD)** — Built directly into WooCommerce (`WooCommerce > Settings > Payments > Cash on Delivery`). Perfect for mini-stores offering doorstep delivery.
3. **Payment Gateway** (Free) — For online payments:
   - **Stripe** or **PayPal Payments** (Global)
   - **Paystack** or **Flutterwave** (for African/emerging markets)
4. **LiteSpeed Cache** or **WP Super Cache** (Free) — Gives your site lightning-fast page loading speeds on budget hosting.
5. **Rank Math SEO** or **Yoast SEO** (Free) — Helps your products rank high on Google search.

---

## Configuring Store Settings & WhatsApp Ordering

1. In WordPress Admin, go to **Appearance > Customize > DailyGadget Store & Delivery Info**.
2. **Store WhatsApp Number**: Enter your WhatsApp number with the international country code (e.g. `+1234567890` or `+2348012345678`).
   - When a customer clicks *"Order on WhatsApp"*, it will automatically format an order message with the product name, price, quantity, and product link, and open a chat with you!
3. **Announcement Text**: Update the top announcement bar (e.g., *"🚚 Free delivery on orders over $50 | Dispatched today!"*).
4. **Customer Support Phone & Email**: Set your store's customer contact details.
5. **Colors**: Under **Colors**, customize your brand's primary and accent colors to match your brand identity.

---

## Setting Up Your Homepage

1. Go to **Pages > Add New** and create a page named **Home**.
2. Go to **Settings > Reading**.
3. Select **A static page (select below)**.
4. Set **Homepage** to your **Home** page.
5. Save changes. Your dynamic storefront with hero banner, trending items, and trust badges will now be live!
