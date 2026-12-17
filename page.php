<?php get_header(); ?>
    <div class="container" id="main-container">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
       <div id="articles">
         <article class="single">
            <div class="col-md-12">
                <span class="cat"><?php the_category(', ') ?></span>
                <span class="title"><a href="<?php the_permalink() ?>"><h3><?php the_title(); ?></h3></a></span>
                <div class="content col-md-8"> <?php the_content(); wp_link_pages(); ?></div>
                <?php //the_permalink() ?>
            </div>
            <!-- <div class="col-md-12">
                <h3>احتمالا این مطالب را بپسندید:</h3>
            </div>-->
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
