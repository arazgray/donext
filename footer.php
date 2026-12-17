
    <!--Footer Begin-->
    <footer>
        <div class="container">
            <div class="col-lg-6" id="pages">
                <ol>
                    <li><a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'Home', 'donext' ); ?></a></li>
                    <?php
                    wp_list_pages(array(
                        'link_after'   => '',
                        'link_before'  => '',
                        'post_type'    => 'page',
                        'post_status'  => 'publish',
                        'show_date'    => '',
                        'sort_column'  => 'menu_order, post_title',
                        'sort_order'   => '',
                        'title_li'     => ''
                    ));
                    ?>
                </ol>
            </div>
            <div class="col-lg-6" id="iden">
                <ul>
                    <li><h1><?php bloginfo('name'); ?></h1></li>
                    <li><a href="http://graphteam.ir"><img src="<?php echo get_template_directory_uri(); ?>/img/graphteam.png" title="Content by GraphTeam"></a></li>
                    <li><a href="http://alirezagholami.com"><img src="<?php echo get_template_directory_uri(); ?>/img/alirezagholami.png" title="Design/Development by Alireza Gholami"></a></li>
                </ul>
                <span><?php esc_html_e( 'Non-commercial use is permitted with attribution.', 'donext' ); ?></span>
            </div>
        </div>
    </footer>
    <!--Footer End-->



<?php wp_footer(); ?>
</body>
</html>
