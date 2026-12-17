<?php if ( have_posts() ) : ?>
    <?php if ( is_archive() ) : ?>
        <div id="archiveTitle"><?php the_archive_title( '<h3>', '</h3>' ); ?></div>
    <?php elseif ( is_search() ) : ?>
        <div id="archiveTitle"><h3><?php esc_html_e( 'Search results for', 'donext' ); ?> <bdi><?php echo get_search_query(); ?></bdi></h3></div>
    <?php endif; ?>
    <div id="articles" class="card-grid">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php get_template_part( 'template-parts/card' ); ?>
        <?php endwhile; ?>
    </div>
    <div id="post-nav-container">
        <?php if ( function_exists( 'wp_paginate' ) ) { wp_paginate(); } else { the_posts_pagination(); } ?>
    </div>
<?php else : ?>
    <div id="no-post">
        <h2><?php esc_html_e( 'Nothing found', 'donext' ); ?></h2>
        <p><?php esc_html_e( 'The page may be gone or the link may be wrong. Try searching.', 'donext' ); ?></p>
    </div>
<?php endif; ?>
