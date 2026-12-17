<?php
$protected = post_password_required();
$thumbnail = ! $protected && has_post_thumbnail();
$cover = '';
if ( ! $protected && is_home() && ! is_paged() && is_sticky() ) {
    if ( $thumbnail ) {
        $cover = get_the_post_thumbnail( null, 'large', array( 'class' => 'card-cover' ) );
    } else {
        $markup = new WP_HTML_Tag_Processor( get_post_field( 'post_content', get_the_ID() ) );
        if ( $markup->next_tag( 'IMG' ) && $markup->get_attribute( 'src' ) ) {
            $cover = sprintf( '<img class="card-cover embedded-cover" src="%s" alt="%s">', esc_url( $markup->get_attribute( 'src' ) ), esc_attr( (string) $markup->get_attribute( 'alt' ) ) );
        }
    }
}
$classes = array( 'col-sm-4', 'main' );
if ( ! $thumbnail && ! $cover ) {
    $classes[] = 'no-card-image';
}
?>
<article <?php post_class( $classes ); ?>>
    <?php echo $cover; ?>
    <?php if ( $thumbnail ) the_post_thumbnail( 'thumbnail' ); ?>
    <span class="cat"><?php the_category( ' ' ); ?></span>
    <span class="bg" aria-hidden="true"></span>
    <h3 class="title" dir="auto"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <span class="author"><?php the_author_posts_link(); ?> · <?php echo esc_html( get_the_date() ); ?></span>
</article>
