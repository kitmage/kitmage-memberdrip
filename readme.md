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
- **key**: The exact custom field (post meta) key. Required. Both `title` and `post_title` are reserved aliases for the built-in WordPress post title.
- **link**: Set to `yes` to link the displayed value to that post's permalink. Defaults to `no`.

The shortcode displays the first stored scalar value as plain text (including zero); it does not render embedded HTML, arrays or objects. Missing values and invalid IDs display nothing. Published, publicly viewable posts and authorized private posts are supported. Drafts, scheduled posts, inaccessible private posts and locked password-protected posts are excluded. Internal meta keys starting with an underscore or marked protected are excluded. Only use custom fields that are appropriate to display to visitors; non-protected custom fields are not necessarily public information. Exclude pages displaying private or password-protected values from shared page caching.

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
