# U Pizza – Pizza Builder for WooCommerce

A WordPress / WooCommerce plugin that turns any WooCommerce product into a fully customisable pizza (or dish) builder. Customers can add/remove ingredients, choose extra toppings, select pizza floors, and pick sides — all from the product page.

## Features

- **Pizza Builder** – Add base & extra components with quantities, prices, and weights
- **Dish Builder** – Alternative "dish" mode with component tabs for non-pizza products
- **Sides & Floors** – Optional side dishes and multi-floor pizza support
- **Price Calculations** – Automatic cart price updates based on selected components
- **Admin Panel** – Full WooCommerce settings tab for managing pizza groups & components
- **Per-Product Config** – Override prices, weights, required/visible flags per product
- **Cart & Checkout** – Component details displayed in cart, mini-cart, checkout, and order admin
- **Tooltips** – Optional Tippy.js tooltips for component descriptions
- **Simple & Variable** – Works with both Simple and Variable WooCommerce product types

## Requirements

| Requirement       | Version  |
|-------------------|----------|
| WordPress         | ≥ 5.5    |
| PHP               | ≥ 7.0    |
| WooCommerce       | ≥ 5.0    |

## Installation

1. Download or clone this repository into your WordPress plugins directory:
   ```
   wp-content/plugins/u-pizza/
   ```
2. Activate the plugin from **Plugins → Installed Plugins** in the WordPress admin.
3. Ensure WooCommerce is already active — the plugin will not load without it.

## Configuration

### Global Settings

Navigate to **WooCommerce → Settings → Pizza** to manage:

- **Component Groups** – Create groups (e.g. Cheese, Vegetables) with images
- **Components** – Add individual components with name, price, weight, description, and image
- **Meta flag** – Mark components to be available as pizza sides
- **Tooltips** – Enable/disable Tippy.js description tooltips

### Per-Product Settings

Edit any WooCommerce product and:

1. Check the **Pizza** checkbox in the product type options
2. Open the **Pizza data** tab
3. Choose between **Pizza type** or **Dish type**:
   - **Pizza type**: Select base & extra components, enable sides and floors
   - **Dish type**: Select dish components and optionally enable tabs
4. Customize component prices, weights, and required/visible settings per product

## File Structure

```
u-pizza/
├── u-pizza.php                        # Main plugin entry point
├── readme.txt                         # WordPress readme
├── README.md                          # This file
├── assets/
│   ├── css/
│   │   ├── admin.css                  # Admin panel styles
│   │   └── main.css                   # Frontend styles
│   ├── images/                        # Placeholder images
│   └── js/
│       ├── adminPizzaSettings.js      # Admin settings page JS
│       ├── adminPizzaProduct.js       # Admin product page JS
│       ├── pizza-front.js             # Frontend main JS
│       ├── pizza-simple.js            # Simple product JS
│       ├── pizza-variable.js          # Variable product JS
│       ├── tippy/                     # Tippy.js tooltips
│       ├── slick/                     # Slick carousel
│       ├── slimscroll/                # Slim scroll
│       └── fancyBox/                  # FancyBox lightbox
├── includes/
│   ├── pizza.php                      # Core admin class (settings, product meta, save)
│   ├── pizza-functions.php            # Helper functions (defaults, flatten, sides, tabs)
│   ├── pizza-product.php              # Product wrapper class (pricing, base components)
│   ├── pizza-display.php              # Frontend display & price formatting
│   ├── pizza-cart.php                 # Cart item data & price calculations
│   ├── pizza-checkout.php             # Checkout & order meta display
│   ├── u-pizza-product.php            # Custom WC_Product_Simple extension
│   └── traits/
│       └── instantiable.php           # Singleton trait
└── templates/
    ├── admin/
    │   ├── pizza-settings.php         # WooCommerce settings tab template
    │   └── pizza-product.php          # Product edit meta box template
    └── front/
        ├── cart/
        │   └── u-pizza-meta.php       # Cart meta display template
        ├── global/
        │   └── component-quantity-input.php  # Quantity input template
        └── pizza/
            ├── components.php         # Main components frontend template
            ├── floors.php             # Floors selection template
            └── sides.php             # Sides selection template
```

## Hooks & Filters

### Filters

| Filter | Description |
|--------|-------------|
| `u_pizza_default_data` | Modify the default component groups/data |
| `u_pizza_extras_text` | Change the "Extras for an additional fee" heading |
| `u_pizza_components_adds_text` | Change the "Components extra:" label |
| `u_pizza_components_base_text` | Change the "Base Components:" label |
| `u_pizza_components_floors_text` | Change the "Floors:" label |
| `u_pizza_components_side_text` | Change the "Side:" label |
| `u_pizza_template_empty_floor_text` | Change the empty floor placeholder text |
| `u_pizza_empty_side_text` | Change the empty side placeholder text |
| `u_pizza_checkout_meta_key` | Change the checkout meta key display text |

## License

GPL v2 or later — [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

## Author

Mohammad Sobhy 
