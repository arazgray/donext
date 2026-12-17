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

Tested on WordPress 7.2 and PHP 8.5. Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. For another language, start with [`languages/donext.pot`](languages/donext.pot).

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language** and choose **Your latest posts** under **Settings → Reading**.

## WordPress 7.2 changes

- Restored the original card grid and wide sticky-post layout. Sticky posts can use their featured image as the cover.
- Fixed the mobile search button so the card overlay no longer intercepts taps.
- Kept the category badges inside their cards in Persian and gave cards without a featured image a readable background.
- Added core pagination as a fallback for sites without WP-Paginate, plus WordPress comment forms and threaded replies.

[Restoration PR #2](https://github.com/arazgray/donext/pull/2)

## Notes

The original screenshot shows the published stories and their featured photos. Those photos are not part of the theme, so the new preview uses demo text without replacement photos. You can add your own featured images in the Media Library. The stylesheet keeps its original GPL notice.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
