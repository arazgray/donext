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
            <button id="magna" class="btn" type="submit" aria-label="<?php esc_attr_e( 'Your Email', 'donext' ); ?>" <?php disabled( ! class_exists( 'Newsletter' ) ); ?>><i class="fa fa-envelope" aria-hidden="true"></i></button>
            <input type="email" class="form-control" placeholder="<?php esc_attr_e( 'Your Email', 'donext' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'donext' ); ?>" name="ne" required <?php disabled( ! class_exists( 'Newsletter' ) ); ?>>
           </form>
        </div>
    </div>
</header>
<div id="nav" class="container">
   <nav>
        <a id="nav-cat" href="/categories"><i class="fa fa-bars"></i></a>

        <form action="<?php echo esc_url( home_url() ); ?>"><input type="text" placeholder="<?php esc_attr_e( 'Search', 'donext' ); ?>" id="search-input" name="s"></form>
        <a href="#search-input" id="toggle-search" aria-expanded="false" aria-controls="search-input" aria-label="<?php esc_attr_e( 'Search', 'donext' ); ?>"><i class="fa fa-search" aria-hidden="true"></i></a>
        <ol>
            <li><a href="<?php echo esc_url( home_url() ); ?>"><i class="fa fa-home"></i></a></li>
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
        <ul>
            <li><a href="<?php echo esc_url( get_feed_link() ); ?>" title="دونکست را از  طریق فید دنبال کنید"><span class="fa-stack"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-rss fa-stack-1x fa-inverse"></i></span></a></li>
            <li><a href="https://facebook.com/donextir" title="صفحه دونکست را در فیسبوک لایک کنید"><span class="fa-stack"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-facebook fa-stack-1x fa-inverse"></i></span></a></li>
            <li><a href="https://twitter.com/donext_ir" title="دونسکت را در توییتر دنبال نمایید"><span class="fa-stack"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-twitter fa-stack-1x fa-inverse"></i></span></a></li>
            <li><a href="https://plus.google.com/104754095111715272911/posts?hl=en" title="صفحه دونکست در گوگل‌پلاس را پیگیری نمایید"><span class="fa-stack"><i class="fa fa-circle fa-stack-2x"></i><i class="fa fa-google-plus fa-stack-1x fa-inverse"></i></span></a></li>

        </ul>
    </nav>
</div>
