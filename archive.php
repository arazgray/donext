<?php get_header(); ?>
    <div class="container" id="main-container">
        <span id="archiveTitle">
        <?php if ( have_posts() ) : ?>
                <?php if (is_category()) { ?>
                    <h3><?php esc_html_e( 'Category:', 'donext' ); ?> <?php single_cat_title(); ?></h3>
                <?php } elseif( is_tag() ) { ?>
                    <h3><?php esc_html_e( 'Tag:', 'donext' ); ?> <?php single_tag_title(); ?></h3>
                <?php } elseif (is_day()) { ?>
                    <h3><?php esc_html_e( 'Posts from', 'donext' ); ?> <?php the_time('F jS, Y'); ?></h3>
                <?php } elseif (is_month()) { ?>
                    <h3><?php esc_html_e( 'Posts from', 'donext' ); ?> <?php the_time('F Y'); ?></h3>
                <?php } elseif (is_year()) { ?>
                    <h3><?php esc_html_e( 'Posts from', 'donext' ); ?> <?php the_time('Y'); ?></h3>
                <?php } elseif (is_author()) { ?>
                    <h3><?php esc_html_e( 'Author archive', 'donext' ); ?></h3>
                <?php } elseif (is_paged()) { ?>
                    <h3><?php esc_html_e( 'Archive', 'donext' ); ?></h3>
         <?php } ?>
         </span>
      <?php while ( have_posts() ) : the_post(); ?>
       <div id="articles">
         <article <?php post_class( array( 'col-sm-4', 'main', has_post_thumbnail() && ! post_password_required() ? '' : 'no-card-image' ) ); ?>>
            <?php if ( ! post_password_required() ) the_post_thumbnail( 'thumbnail' ); ?>
            <span class="cat"><?php the_category(' ') ?></span>
            <span class="bg"></span>
            <span class="title"><a href="<?php the_permalink() ?>"><h3><?php the_title(); ?></h3></a></span>
            <span class="author"><?php the_author_posts_link(); ?> - <?php the_time('j F Y') ?></span>
            <?php // the_content(''); ?>
            <?php //the_permalink() ?>
        </article>
       </div>
        <?php endwhile; ?>
        <div id="post-nav-container" class="col-md-12"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
        <div class="row">
          <span class="col-lg-12" id="no-post" >
              <h2><?php esc_html_e( '404 — Page not found.', 'donext' ); ?></h2>
              <span><?php esc_html_e( 'The page may be gone or the link may be wrong. Try searching.', 'donext' ); ?></span>
              <br><br><br><br>
          </span>
        </div>
    <?php endif; ?>
    </div>
<?php get_footer(); ?>
