<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header>
    <div class="container">
        <div id="iden">
            <a href="<?php echo esc_url( home_url() ); ?>"><h1><?php bloginfo( 'name' ); ?></h1></a>
            <span><?php bloginfo('description'); ?><sup>(<?php esc_html_e( 'Beta', 'donext' ); ?>)</sup></span>
        </div>
        <div id="subscription">
           <form method="post" action="<?php echo esc_url( add_query_arg( 'na', 's', home_url( '/' ) ) ); ?>">
            <p><?php esc_html_e( 'Subscribe to receive new DoNext posts by email.', 'donext' ); ?></p>
            <div class="subscribe-fields">
                <input type="email" class="form-control" placeholder="<?php esc_attr_e( 'Your Email', 'donext' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'donext' ); ?>" name="ne" required <?php disabled( ! class_exists( 'Newsletter' ) ); ?>>
                <button id="magna" class="btn" type="submit" aria-label="<?php esc_attr_e( 'Subscribe', 'donext' ); ?>" <?php disabled( ! class_exists( 'Newsletter' ) ); ?>><i class="fa fa-envelope" aria-hidden="true"></i></button>
            </div>
           </form>
        </div>
    </div>
</header>
<div id="nav" class="container">
   <nav aria-label="<?php esc_attr_e( 'Primary navigation', 'donext' ); ?>">
        <button type="button" id="nav-cat" aria-expanded="false" aria-controls="category-links" aria-label="<?php esc_attr_e( 'Categories', 'donext' ); ?>"><i class="fa fa-bars" aria-hidden="true"></i></button>
        <ol id="category-links">
            <li><a href="<?php echo esc_url( home_url() ); ?>" aria-label="<?php esc_attr_e( 'Home', 'donext' ); ?>"><i class="fa fa-home" aria-hidden="true"></i></a></li>
            <?php
            wp_list_categories(array(
                'link_after'   => '',
                'link_before'  => '',
                'post_type'    => 'category',
                'post_status'  => 'publish',
                'show_date'    => '',
                'sort_column'  => 'menu_order, post_title',
                'sort_order'   => '',
                'title_li'     => ''
            ));
            ?>
        </ol>
        <div class="search-tools">
            <button type="button" id="toggle-search" aria-expanded="false" aria-controls="search-input" aria-label="<?php esc_attr_e( 'Search', 'donext' ); ?>"><i class="fa fa-search" aria-hidden="true"></i></button>
            <form role="search" action="<?php echo esc_url( home_url() ); ?>">
                <input type="search" placeholder="<?php esc_attr_e( 'Search', 'donext' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'donext' ); ?>" id="search-input" name="s" disabled>
            </form>
        </div>
        <ul>
            <li><a href="<?php echo esc_url( get_feed_link() ); ?>" aria-label="<?php esc_attr_e( 'RSS feed', 'donext' ); ?>"><span class="fa-stack" aria-hidden="true"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-rss fa-stack-1x fa-inverse"></i></span></a></li>
            <li><a href="https://facebook.com/donextir" aria-label="<?php esc_attr_e( 'Facebook', 'donext' ); ?>"><span class="fa-stack" aria-hidden="true"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-facebook fa-stack-1x fa-inverse"></i></span></a></li>
            <li><a href="https://twitter.com/donext_ir" aria-label="<?php esc_attr_e( 'X', 'donext' ); ?>"><span class="fa-stack" aria-hidden="true"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-twitter fa-stack-1x fa-inverse"></i></span></a></li>

        </ul>
    </nav>
</div>
