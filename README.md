# Bootplate

**A dead-simple Bootstrap 6 starter theme for WordPress.** It's for people who know Bootstrap and are new to WordPress themes.

[**Try it in your browser**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/jdmdigital/bootplate/bootstrap-6/demo/blueprint.json). WordPress Playground starts a private copy with sample content. Edit anything you like. It's gone when you close the tab.

![Bootplate's home page](screenshot.png)

> **This branch is an alpha, because Bootstrap 6 is.** It uses Bootstrap 6.0.0-alpha.2, and class names can still change before the final release. Bootstrap 6 needs Chrome or Edge 138, Firefox 147, or Safari 26, so older browsers will look broken. For a client site today, wait.

## Install

You need WordPress 6.5 or newer and PHP 7.4 or newer.

1. [Download the zip](https://github.com/jdmdigital/bootplate/archive/refs/heads/bootstrap-6.zip).
2. In WordPress, go to **Appearance > Themes > Add New Theme > Upload Theme**.
3. Activate it, then make a menu at **Appearance > Menus** and assign it to "Main menu".

**Coming from Bootplate 1.x?** This is a rewrite. Child themes, page templates, and Bootplate settings from 1.x won't carry over, so try it on a copy of your site first.

## What's in the box

Read them in this order and you'll know how a WordPress theme works.

| File | What it does |
| --- | --- |
| `style.css` | Names the theme, sets your brand color, and holds your CSS |
| `functions.php` | Turns features on and loads Bootstrap |
| `header.php`, `footer.php` | The top and bottom of every page |
| `page.php` | One page |
| `single.php` | One blog post |
| `index.php` | Every list of posts: blog, categories, search |
| `404.php`, `comments.php`, `searchform.php` | What they sound like |
| `parts/` | Pieces the templates share: the title band and the post card |
| `page-templates/` | Extra layouts you can pick in the editor |
| `inc/` | Makes WordPress menus print Bootstrap markup. You can ignore it |
| `assets/bootstrap/` | Bootstrap itself, unmodified apart from the source map links |
| `demo/` | Sample content for the live demo. Safe to delete |

## Make it yours

- **Change the brand color.** Open `style.css` and replace `violet` with another Bootstrap color.
- **Write CSS.** Put it at the bottom of `style.css`. It beats Bootstrap without `!important`.
- **Pick light or dark.** The theme follows each visitor's setting. To choose for them, add `data-bs-theme="light"` to the `<html>` tag in `header.php`.
- **Add a layout.** Copy a file in `page-templates/` and change its `Template Name`.
- **Add a title line.** Fill in the **Excerpt** box on any page or post.
- **Use a photo behind the title.** Set a **Featured image**.

## Bootstrap 6 in one minute

| You used to write | Now write |
| --- | --- |
| `btn btn-primary` | `btn-solid theme-primary` |
| `btn btn-outline-primary` | `btn-outline theme-primary` |
| `col-md-6`, `d-lg-none` | `md:col-6`, `lg:d-none` |
| `text-primary`, `text-muted` | `fg-primary`, `fg-2` |
| `dropdown-menu`, `dropdown-item` | `menu`, `menu-item` |
| `modal`, `offcanvas` | `dialog`, `drawer` |
| `p-3` (1rem) | `p-5` (1rem). The spacing scale now goes to 12 |

The rest is in [Bootstrap's migration guide](https://getbootstrap.com/docs/6.0/guides/migration/).

Bootstrap's JavaScript is now a module, so there's no `bootstrap` global. Components with `data-bs-*` attributes work on their own.

## Update Bootstrap

Replace the two files in `assets/bootstrap/` with `bootstrap.min.css` and `bootstrap.bundle.min.js` from the new release, then change the version number in `functions.php`.

## License

Bootplate is free, under the GPL v2 or later. Bootstrap is MIT licensed. Made with love by [JDM Digital](https://jdmdigital.co).

[Open an issue](https://github.com/jdmdigital/bootplate/issues) if something's broken.
