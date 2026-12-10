# KitMage Scheduled Children

A standalone WordPress plugin that adds the **Scheduled Child Posts** widget to Elementor (free or Pro). Build a release calendar with ordinary WordPress posts, pages or public hierarchical custom post types. WordPress handles the publishing schedule; the widget handles the display.

## Install

1. Download this repository using **Code → Download ZIP** on GitHub.
2. If the experimental KitMage MemberDrip plugin is installed, deactivate it first. This is a replacement project, not an upgrade to the membership system. Keep a backup of your website.
3. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**, upload the ZIP and activate **KitMage Scheduled Children**. Elementor must be installed and active to use the widget.
4. Requirements: WordPress 6.2+, PHP 7.4+, Elementor 3.5+ (use a currently supported Elementor version). No Elementor Pro or WooCommerce is required.

## Create a weekly series

1. Create your main post (for example, Held by Winter) and publish it or set its visibility to Private for testing.
2. Create the first child post, add a title and featured image, and write the content.
3. In the standard WordPress post editor, find the **Scheduled Children: Parent Post** box (usually in the sidebar or below the editor). Choose your published or accessible private main post. For Pages and hierarchical custom post types, use WordPress's existing Parent selector instead. Parent and child must be the same post type.
4. Publish the child now, or set its publication date/time in the WordPress Publish panel and click **Schedule**. Repeat for each week. Dates use the timezone in **Settings → General**.
5. Open the published or private parent in Elementor while logged in. Search for **Scheduled Child Posts** and drag the widget onto the page. Leave **Parent post ID** at 0 to automatically use the current parent. For a Theme Builder preview or a grid on another page, you may enter the parent’s numeric ID. Private parents are only displayed to logged-in users with permission to read that post.
6. Use the **Content** and **Style** tabs to set the columns, spacing, image aspect ratio, typography, colors, scheduled appearance and countdown prefix. Click Update.

The first week can be published immediately and the rest scheduled. There is no need to update the parent each week.

## What visitors see

- Published children: title and featured image link to the child.
- Scheduled children: title and featured image are visible but are not links. The card, image, image wrapper, title heading and title wrapper have the CSS class `scheduled-child`. The countdown uses rounded-up whole days when at least 24 hours remain, rounded-up hours below 24 hours, and “less than an hour” below one hour.
- Once the scheduled time passes, a child that WordPress has not yet published displays “Awaiting publication”. It never becomes clickable based only on the countdown.
- Draft, private and trashed **children**, and grandchildren, are not included. Private parents are supported for authorized users. Children without featured images display their title and countdown if applicable.
- Default order: oldest publication date first. Manual order is also available (uses the native menu order, then date; ordinary posts may not have a built-in menu order editor).
- With JavaScript enabled, the countdown updates every 15 seconds; the widget checks WordPress on load and roughly every minute for published scheduled children. When the server confirms publication, the image and title become links automatically. With JavaScript disabled, refresh the page for the current state.

## Display a post title or custom field with a shortcode

Use `[magic_meta]` in an Elementor Shortcode widget or anywhere WordPress processes shortcodes. This feature does not require Elementor.

```text
[magic_meta id="1234" key="title" link="yes"]
[magic_meta id="1234" key="title"]
[magic_meta id="1234" key="subtitle"]
[magic_meta id="1234" key="subtitle" link="yes"]
```

- **id**: The numeric ID of the post, page or viewable custom post type. Required.
- **key**: The exact custom field (post meta) key. Required. `title` and `post_title` are reserved aliases for the built-in WordPress post title; `featured_image` displays the featured image; for WooCommerce products, `description` and `short_description` display the native product descriptions.
- **link**: Set to `yes` to link the displayed value to that post's permalink. Defaults to `no`.
- **size**: Featured image size only. Defaults to `large`; accepts `thumbnail`, `medium`, `medium_large`, `large`, `full`, or a registered custom image size. Unknown sizes fall back to `large`.

For custom fields, the shortcode displays the first stored scalar value as plain text (including zero); it does not render embedded HTML, arrays or objects. The `featured_image` alias instead outputs native WordPress image markup, and the product description aliases output sanitized HTML. Missing values and invalid IDs display nothing. Published, publicly viewable posts and authorized private posts are supported. Drafts, scheduled posts, inaccessible private posts and locked password-protected posts are excluded. Internal meta keys starting with an underscore or marked protected are excluded. Only use custom fields that are appropriate to display to visitors; non-protected custom fields are not necessarily public information. Exclude pages displaying private or password-protected values from shared page caching.

## Styling with CSS (optional)

Titles use Elementor's global Primary font family by default; scheduled titles default to gray (#767676). Override either in the widget's Style → Title controls. Use Elementor's styling controls first. You can also use site-wide CSS or Elementor Pro Custom CSS. Useful selectors:

```css
.kmsc-card.scheduled-child .kmsc-image img {
    opacity: .45;
    filter: grayscale(100%);
}
.kmsc-card.scheduled-child .kmsc-title-link {
    color: #666;
}
.kmsc-countdown {
    font-style: italic;
}
```

## Private parent posts

Set the parent to Private to build and test a series before making it public. WordPress decides which logged-in users have permission to read that specific parent. Both the widget and the release-check endpoint enforce that permission; unauthorized users receive no grid or release links from the plugin. Scheduled and published children behave exactly as on a published parent. Private children remain hidden. A private parent does not automatically make published children private or restrict their direct URLs.

The plugin marks private previews as non-cacheable where possible. Ensure your host, CDN and page-cache plugin bypass caching for logged-in users and private pages. If you use a private parent ID in a widget on a public page, exclude that containing page from shared caching too.

## Important: scheduling, caching and privacy

WordPress's own scheduled-post publishing relies on WP-Cron. If a scheduled post misses its publication time, check **Tools → Site Health**, your hosting cron configuration, and the post's status. The plugin never forces a post to publish.

The widget avoids Elementor's element output cache and its release-status requests bypass browser caching. A cached parent page can still contain old titles, images, schedules or child lists. Exclude the parent pages from full-page/CDN caching or purge them whenever you change the series. This is particularly important if you unpublish a previously published post. No JavaScript can make a stale cached page a reliable access-control mechanism.

This plugin is **not a membership or content-protection system**. Scheduled titles and featured images are intentionally shown to anyone who can see the parent; never put confidential information in them. Scheduled content and permalinks are not included by this widget. Use an appropriate membership/access-control plugin if you need purchase-based restrictions on published child content. The old experimental MemberDrip functionality is not included. This plugin does not delete old plugin data from the database.

## Quick acceptance test

Create a published parent, one published child, a child scheduled for 2 days later, one scheduled for an hour or two later, and a draft. Confirm published links work, scheduled cards have no links and have the right countdown, and the draft is absent. Schedule another child for a minute or two ahead, leave the parent open, and verify it unlocks only after WordPress publishes it (allow up to about a minute for the check). Repeat on mobile and with a logged-out visitor. Test ordinary posts and Pages separately if you use both. Clear page caches when testing changes. Repeat with a private parent: confirm the grid and release checks work as a user authorized to read the parent, and verify that a logged-out visitor or a logged-in user without read permission cannot see the grid or obtain its release links.

## Development

Plugin code has no build step. PHP syntax, countdown, parent-access and metadata shortcode smoke tests run in the existing GitHub Actions checks workflow. The prior experimental plugin remains in Git history.

## Magic Meta: practical key reference and examples

The examples below use post ID `1234` and WooCommerce product ID `5678`. Replace these with the actual IDs from your website. In WordPress admin, edit the post or product and look for the number after `post=` in the browser address (for example, `post=1234&action=edit`).

### 1. Built-in keys (no custom field setup needed)

The title and featured image aliases work on readable posts, pages, custom post types and WooCommerce products. The two description aliases are reserved for WooCommerce products only.

| Key | Example shortcode | Example result |
| --- | --- | --- |
| `title` | `[magic_meta id="1234" key="title"]` | Held by Winter |
| `post_title` | `[magic_meta id="1234" key="post_title" link="yes"]` | Held by Winter (linked) |
| `title` (product) | `[magic_meta id="5678" key="title"]` | Nightfall Bath Salts |
| `post_title` (product) | `[magic_meta id="5678" key="post_title" link="yes"]` | Nightfall Bath Salts (linked) |
| `featured_image` | `[magic_meta id="1234" key="featured_image"]` | Post featured image |
| `featured_image` (product) | `[magic_meta id="5678" key="featured_image" size="medium" link="yes"]` | Linked product featured image |

`link="yes"` works with any supported key, not just titles. It links the displayed value to the source post or product page, not to a URL contained in the value.

### Featured image examples

```text
[magic_meta id="1234" key="featured_image"]
[magic_meta id="1234" key="featured_image" link="yes"]
[magic_meta id="1234" key="featured_image" size="medium_large" link="yes"]
[magic_meta id="5678" key="featured_image" size="woocommerce_thumbnail" link="yes"]
```

The last example uses WooCommerce's registered thumbnail size when available. Other registered theme or plugin sizes work too. The default is `large`; an unrecognized size falls back to `large`. Image dimensions and cropping depend on your WordPress media settings and the available source image. WordPress provides native image markup, alt text and responsive image attributes where available. If no featured image is assigned, nothing is displayed (no placeholder or empty link). The same post visibility checks apply as for text values. The shortcode does not change the visibility of media files at their direct URLs.

### WooCommerce description examples

```text
[magic_meta id="5678" key="description"]
[magic_meta id="5678" key="short_description"]
[magic_meta id="5678" key="description" link="yes"]
[magic_meta id="5678" key="short_description" link="yes"]
```

`description` reads the product's full description (native post content); `short_description` reads the product's short description (native post excerpt). No additional custom fields are needed. These aliases are reserved on products; on other post types, the same names continue to read ordinary custom fields.

Basic formatting such as paragraphs, headings, lists, bold text and links is preserved using WordPress HTML sanitization and paragraph formatting. The shortcode does not execute embedded shortcodes, dynamic blocks or full content filters; it is intended to display stored description text and safe HTML, not replicate a complete product page. An empty description displays nothing. With `link="yes"`, the description becomes one link to the product page, and existing internal links and interactive controls are stripped to avoid nested interactive elements.

### 2. Useful custom fields for posts, pages and articles

These are **suggested custom field names**, not fields that WordPress creates automatically. Create and populate a field with the exact key before using its shortcode. The example results are illustrative.

| Custom field key | Example shortcode | Example result |
| --- | --- | --- |
| `subtitle` | `[magic_meta id="1234" key="subtitle"]` | A journey into stillness |
| `tagline` | `[magic_meta id="1234" key="tagline"]` | Find your natural rhythm |
| `summary` | `[magic_meta id="1234" key="summary"]` | A seasonal guide to rest and renewal. |
| `reading_time` | `[magic_meta id="1234" key="reading_time"]` | 8 minutes |
| `author_name` | `[magic_meta id="1234" key="author_name"]` | Devon |
| `topic` | `[magic_meta id="1234" key="topic"]` | Seasonal living |
| `season` | `[magic_meta id="1234" key="season"]` | Winter |
| `difficulty` | `[magic_meta id="1234" key="difficulty"]` | Beginner |
| `location` | `[magic_meta id="1234" key="location"]` | Online |
| `event_date` | `[magic_meta id="1234" key="event_date"]` | January 24, 2027 |
| `event_time` | `[magic_meta id="1234" key="event_time"]` | 10:00 AM CT |
| `duration` | `[magic_meta id="1234" key="duration"]` | 75 minutes |
| `quote` | `[magic_meta id="1234" key="quote"]` | Make room for wonder. |
| `resource_url` | `[magic_meta id="1234" key="resource_url"]` | https://example.com/resource |
| `cta_label` | `[magic_meta id="1234" key="cta_label" link="yes"]` | Read the guide (linked) |

The author, date, summary and reading-time examples above are manually maintained custom fields. They do not automatically read the WordPress author, publication date, excerpt or content, or calculate reading time.

### 3. Useful custom fields for courses, lessons and seasonal experiences

Use the same shortcode on any readable `seasonal_experience` or other viewable custom post type. These keys are also custom fields you create yourself.

| Custom field key | Example shortcode | Example result |
| --- | --- | --- |
| `experience_name` | `[magic_meta id="1234" key="experience_name"]` | Held by Winter |
| `week_number` | `[magic_meta id="1234" key="week_number"]` | 1 |
| `lesson_number` | `[magic_meta id="1234" key="lesson_number"]` | 2 |
| `lesson_theme` | `[magic_meta id="1234" key="lesson_theme"]` | Rest and renewal |
| `lesson_duration` | `[magic_meta id="1234" key="lesson_duration"]` | 20 minutes |
| `audio_duration` | `[magic_meta id="1234" key="audio_duration"]` | 15:30 |
| `practice_duration` | `[magic_meta id="1234" key="practice_duration"]` | 10 minutes |
| `start_date` | `[magic_meta id="1234" key="start_date"]` | January 24, 2027 |
| `end_date` | `[magic_meta id="1234" key="end_date"]` | February 28, 2027 |
| `number_of_weeks` | `[magic_meta id="1234" key="number_of_weeks"]` | 6 |
| `instructor` | `[magic_meta id="1234" key="instructor"]` | Devon |
| `practice_name` | `[magic_meta id="1234" key="practice_name"]` | A Quiet Descent |
| `materials_needed` | `[magic_meta id="1234" key="materials_needed"]` | Journal and blanket |
| `live_session_date` | `[magic_meta id="1234" key="live_session_date"]` | February 7, 2027 |
| `welcome_label` | `[magic_meta id="1234" key="welcome_label" link="yes"]` | Enter your experience (linked) |

Custom release dates are display text only; they do not control the scheduled child widget, WordPress publication, or access permissions. Do not use Magic Meta to display confidential lesson materials or private download links on public pages.

### 4. WooCommerce products: available without custom setup

For published, publicly viewable products, the built-in title, featured image, and description aliases work. WooCommerce ordinarily stores the product's sales count in the unprefixed `total_sales` post meta key, so this can also be displayed if it is present and not marked protected on your site.

| Key | Example shortcode | Example result |
| --- | --- | --- |
| `title` | `[magic_meta id="5678" key="title" link="yes"]` | Autumn Leaves Earrings (linked) |
| `post_title` | `[magic_meta id="5678" key="post_title"]` | Autumn Leaves Earrings |
| `total_sales` | `[magic_meta id="5678" key="total_sales"]` | 3 |
| `description` | `[magic_meta id="5678" key="description"]` | Full formatted product description |
| `short_description` | `[magic_meta id="5678" key="short_description"]` | Formatted short product description |

The sales count is the stored WooCommerce value, not a live stock count or a count calculated by this plugin. Only display it if you intend to make that information public. Magic Meta does not require WooCommerce to be installed to display ordinary post fields.

### 5. WooCommerce products: suggested custom fields

These keys are **not standard WooCommerce product data fields**. Create them separately and enter the values you want to show. They are useful for handmade goods, jewelry, botanicals, digital products, courses and services.

| Custom field key | Example shortcode | Example result |
| --- | --- | --- |
| `product_subtitle` | `[magic_meta id="5678" key="product_subtitle"]` | A one-of-a-kind adornment |
| `product_tagline` | `[magic_meta id="5678" key="product_tagline"]` | Inspired by the changing leaves |
| `collection` | `[magic_meta id="5678" key="collection"]` | Autumn Collection |
| `materials` | `[magic_meta id="5678" key="materials"]` | Copper, mookaite, niobium |
| `gemstone` | `[magic_meta id="5678" key="gemstone"]` | Labradorite |
| `metal` | `[magic_meta id="5678" key="metal"]` | Copper |
| `ear_hook_material` | `[magic_meta id="5678" key="ear_hook_material"]` | Niobium |
| `length` | `[magic_meta id="5678" key="length"]` | 3 inches |
| `size` | `[magic_meta id="5678" key="size"]` | 2 oz |
| `color` | `[magic_meta id="5678" key="color"]` | Deep amber |
| `ingredients` | `[magic_meta id="5678" key="ingredients"]` | Rose, calendula, lavender |
| `scent` | `[magic_meta id="5678" key="scent"]` | Soft botanical floral |
| `care_instructions` | `[magic_meta id="5678" key="care_instructions"]` | Store in a cool, dry place. |
| `usage_instructions` | `[magic_meta id="5678" key="usage_instructions"]` | Add to a warm bath. |
| `origin` | `[magic_meta id="5678" key="origin"]` | Handmade in Texas |
| `maker` | `[magic_meta id="5678" key="maker"]` | InnerSpark |
| `edition` | `[magic_meta id="5678" key="edition"]` | One of a kind |
| `product_story` | `[magic_meta id="5678" key="product_story"]` | Inspired by the autumn afternoon. |
| `processing_time` | `[magic_meta id="5678" key="processing_time"]` | 2–3 business days |
| `shipping_note` | `[magic_meta id="5678" key="shipping_note"]` | Ships from Texas |
| `gift_note` | `[magic_meta id="5678" key="gift_note"]` | Gift-ready packaging |
| `file_format` | `[magic_meta id="5678" key="file_format"]` | PDF and MP3 |
| `page_count` | `[magic_meta id="5678" key="page_count"]` | 24 |
| `audio_length` | `[magic_meta id="5678" key="audio_length"]` | 30 minutes |
| `session_length` | `[magic_meta id="5678" key="session_length"]` | 75 minutes |
| `delivery_method` | `[magic_meta id="5678" key="delivery_method"]` | Online |
| `display_price` | `[magic_meta id="5678" key="display_price"]` | $70 |
| `public_sku` | `[magic_meta id="5678" key="public_sku"]` | AUT-001 |
| `availability_note` | `[magic_meta id="5678" key="availability_note"]` | One available |
| `product_badge` | `[magic_meta id="5678" key="product_badge" link="yes"]` | Limited edition (linked) |

Fields such as `display_price`, `public_sku`, `availability_note`, `size` and `color` are independent display fields. They do not sync with WooCommerce prices, inventory, SKUs, shipping dimensions or product attributes. Avoid using manually maintained price or availability fields if customers depend on them being current. Use WooCommerce's own live product widgets or blocks for transactional information.

### 6. Standard WordPress and WooCommerce keys that do NOT work in the current version

Magic Meta deliberately blocks internal/protected metadata and does not automatically resolve other built-in post properties, taxonomies or complex data. These names are listed so you know what **not** to use as shortcuts for native fields.

| Key or field | What it normally represents | Current support |
| --- | --- | --- |
| `post_content`, `content` | WordPress body / product long description | No direct alias; for products use `description` |
| `post_excerpt`, `excerpt` | WordPress excerpt / product short description | No direct alias; for products use `short_description` |
| `post_date`, `post_modified` | Publication and modification dates | No built-in alias |
| `post_author` | Author ID | No built-in alias |
| `post_name`, `slug` | URL slug | No built-in alias |
| `post_status`, `post_type`, `post_parent` | Core post properties | No built-in alias |
| `permalink`, `url` | Post URL | No built-in alias; use `link="yes"` |
| `_thumbnail_id` | Featured image attachment ID | Protected; use `featured_image` to display the image |
| `category`, `post_tag`, `product_cat`, `product_tag` | Taxonomy terms | No taxonomy lookup |
| `_sku` | WooCommerce SKU | Protected |
| `_price` | Active stored product price | Protected |
| `_regular_price` | Regular price | Protected |
| `_sale_price` | Sale price | Protected |
| `_sale_price_dates_from`, `_sale_price_dates_to` | Sale schedule | Protected |
| `_stock`, `_stock_status` | Inventory quantity and status | Protected |
| `_manage_stock`, `_backorders` | Stock management settings | Protected |
| `_weight`, `_length`, `_width`, `_height` | Shipping weight and dimensions | Protected |
| `_product_attributes` | WooCommerce product attributes | Protected / complex data |
| `_product_image_gallery` | Product gallery attachment IDs | Protected |
| `_wc_average_rating`, `_wc_rating_count`, `_wc_review_count` | Rating and review statistics | Protected |
| `_downloadable_files` | Downloadable product file details | Protected / complex data |
| `_yoast_wpseo_title`, `_yoast_wpseo_metadesc` | Yoast SEO metadata | Protected |

A name listed as having no built-in alias may still return an ordinary custom field if you independently create a non-protected field with that name; it will not read the corresponding native WordPress property. Underscore-prefixed keys always return nothing in the current version.

### 7. How to create and find your custom fields

1. Edit the source post or product in WordPress.
2. Enable **Custom Fields** if available: in the classic editor, look under **Screen Options**; in the block editor, look under the three-dot menu → **Preferences** → **Panels** (the labels can vary by editor version). If the post type or editor does not expose this panel, use a custom field plugin or your existing field editor.
3. Add the field name (for example, `materials`) and its value (for example, `Copper and labradorite`). Save the field and update the post/product.
4. Add the matching shortcode to the destination page using an Elementor **Shortcode** widget or WordPress **Shortcode** block.

If using Advanced Custom Fields (ACF) or a similar plugin, use the actual field **name**, not its human-readable label or internal field ID. For example, a field labeled "Lesson Duration" might have the name `lesson_duration`. Magic Meta reads the underlying stored post meta, not ACF's formatted return value. Simple text and number fields are the best fit. Select fields may return stored values instead of labels; date fields may return raw formats; image, relationship, repeater and multi-select fields are not converted to images, links or lists. An attachment or related post ID stored as a scalar may appear as a number.

### 8. Copy-and-paste combinations

In an Elementor layout, use a separate Shortcode widget for each line if you need independent styling. In shortcode-enabled text, you can combine labels and values:

```text
[magic_meta id="5678" key="title" link="yes"]
Materials: [magic_meta id="5678" key="materials"]
Length: [magic_meta id="5678" key="length"]
Collection: [magic_meta id="5678" key="collection"]
```

```text
[magic_meta id="1234" key="title" link="yes"]
Week [magic_meta id="1234" key="week_number"]
Theme: [magic_meta id="1234" key="lesson_theme"]
Practice time: [magic_meta id="1234" key="practice_duration"]
```

```text
Explore: [magic_meta id="1234" key="cta_label" link="yes"]
Also available: [magic_meta id="5678" key="title" link="yes"]
```

### 9. Troubleshooting and safe use

- A blank result usually means the ID or key is incorrect, the field has no value, the value is an array/object, the key is protected, or the source post is not readable by the current visitor.
- Field names should match the stored key exactly; use consistent lowercase names with underscores between words.
- Title and custom field values are escaped plain text, not rendered HTML. The `featured_image` alias renders a native WordPress image, and product description aliases render sanitized HTML. Numeric values are not automatically formatted as money, units, dates or percentages.
- When multiple values share the same meta key, only the first stored value is displayed.
- `link="yes"` links to the source post or product permalink, not to a file, checkout link, field URL or add-to-cart action.
- The shortcode follows the plugin's normal WordPress visibility checks. It is not an additional WooCommerce catalog-visibility, purchase or membership permission check. Only embed information that your intended audience is allowed to see.
- Never put secrets, credentials, private file URLs or other confidential information into fields intended for public display. Protected-key blocking is not a guarantee that every unprefixed field is safe.
- For private or password-protected content, exclude the containing pages from shared full-page/CDN caching. Clear page and Elementor caches if displayed values appear stale.
