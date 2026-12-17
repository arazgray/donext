# DoNext

The original DoNext wordmark, category bar, image cards, and wide sticky story.

## Screenshots

### English (LTR)

![DoNext in English on WordPress 7.2](docs/restored-en.png)

### فارسی (RTL)

![DoNext in Persian on WordPress 7.2](docs/restored.png)

[Original screenshot](docs/original-screenshot.png)

## Install

Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme**. When upgrading, keep the `donext` directory name so WordPress retains the theme’s saved settings.

Set the site name, create a few categories, and give posts featured images. Mark a post sticky to use the wide cover layout. The search icon expands the original search field.

Tested on WordPress 7.2 and PHP 8.5.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language** and choose **Your latest posts** under **Settings → Reading**.

## WordPress 7.2 changes

### Compatibility and original design

- Restored the original card grid and wide sticky-post layout. Sticky posts can use their featured image as the cover.
- Adopted versioned assets, WordPress document titles, site icons, feeds, and descriptions from current content. The Newsletter plugin handles subscriptions when active.
- Kept a background for text-only cards and made the decorative card overlay ignore taps. Added core pagination for sites without WP-Paginate, plus native comment forms and replies.

### English and Persian

- Cards, category badges, titles, bylines, and pagination now follow the reading direction on the home, archive, and search views.
- The mobile category button opens its own list. The collapsed search field is skipped by the keyboard; Escape closes it.
- Fixed overflow in the mobile comment form and empty search and translated the footer and icon labels.

### Screenshots and packaging

- Added separate English and Persian demos, with captures from WordPress 7.2 and PHP 8.5. The archived screenshot still shows the original featured photographs.
- `style.css` records Araz Gray’s author details, version, and requirements. The ZIP uses the `donext/` directory.

[Restoration #2](https://github.com/arazgray/donext/pull/2) · [Bilingual demos #3](https://github.com/arazgray/donext/pull/3)

## Notes

The original screenshot shows the published stories and their featured photos. Those photos are not part of the theme, so the new preview uses demo text without replacement photos. You can add your own featured images in the Media Library. The stylesheet keeps its original GPL notice.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
