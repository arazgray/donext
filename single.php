<?php get_header(); ?>
<header class="innerheader">
    <div class="container innertitle">
        <h1><?php echo get_the_title(); ?></h1>
        <p><?php bloginfo('description'); ?></p>
    </div>
</header>
    <div class="jumbotron blog">
        <div class="container">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>

        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-8">
            <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
            <br>
            <?php the_category(' ') ?>
          </div>
          <div class="col-md-2"></div>
        </div>
        <div class="row">
          <div class="col-md-2">
            <?php esc_html_e( 'Written by', 'donext' ); ?> <br>
            <?php the_author_posts_link(); ?>
          </div>
          <div class="col-md-8">
            <?php the_content(); wp_link_pages(); ?>
            <hr>
            <?php comments_template(); ?>
          </div>
          <div class="col-md-2">
            <?php the_tags( '<span class="content-posts-bottom-tags">', '</span><span class="content-posts-bottom-tags">', '</span>' ); ?>
          </div>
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
    </div>
<?php get_footer(); ?>
