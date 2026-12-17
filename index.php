<?php get_header(); ?>
    <div class="container" id="main-container">
      <div id="articles" class="col-md-12">
       <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
        <?php $image_class = has_post_thumbnail() && ! post_password_required() ? '' : 'no-card-image'; ?>
        <article <?php post_class( array( 'col-sm-4', 'main', $image_class ) ); ?>>
            <?php
            if ( ! post_password_required() ) {
                if ( is_sticky() ) {
                    $cover = get_post_thumbnail_id();
                    if ( $cover ) {
                        echo wp_get_attachment_image( $cover, 'large', false, array( 'id' => 'cover' ) );
                    } else {
                        $markup = new WP_HTML_Tag_Processor( get_post_field( 'post_content', get_the_ID() ) );
                        if ( $markup->next_tag( 'IMG' ) && $markup->get_attribute( 'src' ) ) {
                            printf( '<img id="cover" src="%s" alt="">', esc_url( $markup->get_attribute( 'src' ) ) );
                        }
                    }
                }
                the_post_thumbnail( 'thumbnail' );
            }
            ?>
            <span class="cat"><?php the_category(' ') ?></span>
            <span class="bg"></span>
            <span class="title"><a href="<?php the_permalink() ?>"><h3><?php the_title(); ?></h3></a></span>
            <span class="author"><?php the_author_posts_link(); ?> - <?php the_time('j F Y') ?></span>
            <?php // the_content(''); ?>
            <?php //the_permalink() ?>
        </article>
        <?php endwhile; ?>
       </div>
       <?php if ( function_exists( 'wp_paginate' ) ) { wp_paginate(); } else { the_posts_pagination(); } ?>
       <?php else : ?>
       <div class="col-lg-12" style="text-align:center;direction:rtl;font: normal 2rem mitra;">
          <br><br><br><br>
          <h2 style="font: bold 3rem mitra;"><?php esc_html_e( '404 — Page not found.', 'donext' ); ?></h2>
          <span><?php esc_html_e( 'The page may be gone or the link may be wrong. Try searching.', 'donext' ); ?></span>
          <br><br><br><br>
       </div>
    <?php endif; ?>
    </div>
    &nbsp;
<?php get_footer(); ?>
