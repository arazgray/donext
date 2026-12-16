# DoNext

A WordPress magazine theme with a red wordmark, a lead story, and a grid of image-led articles.

![DoNext with a red wordmark, one wide lead story, and a row of three image cards](docs/home.png)

[Mobile home page](docs/mobile.png) · [Mobile article and comments](docs/post-mobile.png)

## Setup

Download the repository ZIP. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, then activate **DoNext**. The theme was tested with WordPress 7.2 and PHP 8.5 and requires PHP 8.2 or later.

If you are replacing an older installation, back up the site and keep the existing theme folder name. WordPress uses it to associate saved theme settings and menu assignments with the theme.

Set the site name, tagline, logo, and site icon in WordPress. Set a featured image on posts for the front-page cards. The first story runs full width. For the layout shown, set **Settings → Reading → Blog pages show at most** to four posts.

Posts support categories, tags, featured images, and threaded comments. Use the block editor or the classic editor. If another plugin handles descriptions, you can disable the theme’s meta description with the `donext_meta_description` filter.

## Demo

Import [`demo/content.xml`](demo/content.xml) on a test site with **Tools → Import → WordPress**. Set the home page to **Your latest posts** and assign the sample pages to your primary menu. Upload the images in [`demo/`](demo/) and assign one to each of the first four posts in the order `01` to `04`.

## Languages

Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. The theme follows the site’s reading direction and translates interface labels. To add a language, start with [`languages/donext.pot`](languages/donext.pot). Translate your menu labels and content in WordPress.

## About this theme

Archived articles work without a featured image. The previous `sidebar` widget area is still available under **Footer widgets**.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [MIT](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
