<?php
/**
 * The template part for displaying Single Post
 *
 * @package VW Newspaper
 * @subpackage vw-newspaper
 * @since VW Newspaper 1.0
 */
?>
<?php 
  $vw_newspaper_archive_year  = get_the_time('Y'); 
  $vw_newspaper_archive_month = get_the_time('m'); 
  $vw_newspaper_archive_day   = get_the_time('d'); 
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('inner-service'); ?>>
    <div class="single-post">
        <h1><?php the_title(); ?></h1>
        <div class="content-vw">
            <?php if( get_theme_mod( 'vw_newspaper_single_postdate',true) == 1 || get_theme_mod( 'vw_newspaper_single_author',true) == 1 || get_theme_mod( 'vw_newspaper_single_comments',true) == 1 || get_theme_mod( 'vw_newspaper_single_time',true) == 1) { ?>
                <div class="metabox">
                    <?php if(get_theme_mod('vw_newspaper_single_postdate',true)==1){ ?>
                        <span class="entry-date"><i class="<?php echo esc_attr(get_theme_mod('vw_newspaper_single_postdate_icon','fas fa-calendar-alt')); ?>"></i><a href="<?php echo esc_url( get_day_link( $vw_newspaper_archive_year, $vw_newspaper_archive_month, $vw_newspaper_archive_day)); ?>"><?php echo esc_html( get_the_date() ); ?><span class="screen-reader-text"><?php echo esc_html( get_the_date() ); ?></span></a></span><span><?php echo esc_html(get_theme_mod('vw_newspaper_single_post_meta_field_separator','|'));?></span>
                    <?php } ?>

                    <?php if(get_theme_mod('vw_newspaper_single_author',true)==1){ ?>
                        <span class="entry-author"><i class="<?php echo esc_attr(get_theme_mod('vw_newspaper_single_author_icon','far fa-user')); ?>"></i><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' )) ); ?>"><?php the_author(); ?><span class="screen-reader-text"><?php the_author(); ?></span></a></span><span><?php echo esc_html(get_theme_mod('vw_newspaper_single_post_meta_field_separator','|'));?></span>
                    <?php } ?>

                    <?php if(get_theme_mod('vw_newspaper_single_comments',true)==1){ ?>
                        <span class="entry-comments"><i class="<?php echo esc_attr(get_theme_mod('vw_newspaper_single_comments_icon','fa fa-comments')); ?>"></i><?php comments_number( '0 Comments', '0 Comments', '% Comments' ); ?> </span><span><?php echo esc_html(get_theme_mod('vw_newspaper_single_post_meta_field_separator','|'));?></span>
                    <?php } ?>

                    <?php if(get_theme_mod('vw_newspaper_single_time',true)==1){ ?>
                      <span class="entry-time"><i class="<?php echo esc_attr(get_theme_mod('vw_newspaper_single_time_icon','fas fa-clock')); ?>"></i><?php echo esc_html( get_the_time() ); ?></span>
                    <?php } ?>
                    <?php echo esc_html (vw_newspaper_edit_link()); ?>
                </div>
            <?php } ?>
        </div>
         <?php if(has_post_thumbnail()) { ?>
            <div class="feature-box">   
                <?php the_post_thumbnail(); ?>
            </div>  
            <hr>                 
        <?php } ?> 
        <?php if( get_theme_mod( 'vw_newspaper_single_post_category',true) == 1) { ?>
            <div class="single-post-category mt-3">
                <span class="category"><?php esc_html_e('Categories:','vw-newspaper'); ?></span>
                <?php the_category(); ?>
            </div>
        <?php }?>
            <div class="entry-content">
                <?php the_content(); ?>
                <?php
                    global $page, $numpages, $multipage;

                    if ( $multipage ) {
                        $vw_newspaper_prev_link = '';
                        $vw_newspaper_next_link = '';

                        if ( $page > 1 ) {
                            $vw_newspaper_prev_link = _wp_link_page( $page - 1 ) . esc_html__( 'Anterior', 'vw-newspaper' ) . '</a>';
                        } else {
                            $vw_newspaper_prev_link = '<span class="vw-post-pages__disabled">' . esc_html__( 'Anterior', 'vw-newspaper' ) . '</span>';
                        }

                        if ( $page < $numpages ) {
                            $vw_newspaper_next_link = _wp_link_page( $page + 1 ) . esc_html__( 'Próxima', 'vw-newspaper' ) . '</a>';
                        } else {
                            $vw_newspaper_next_link = '<span class="vw-post-pages__disabled">' . esc_html__( 'Próxima', 'vw-newspaper' ) . '</span>';
                        }

                        $vw_newspaper_numbers = wp_link_pages(
                            array(
                                'before'      => '<div class="vw-post-pages__numbers">',
                                'after'       => '</div>',
                                'separator'   => '',
                                'pagelink'    => '%',
                                'echo'        => 0,
                            )
                        );

                        echo '<nav class="vw-post-pages" aria-label="' . esc_attr__( 'Paginação do artigo', 'vw-newspaper' ) . '">';
                            echo '<div class="vw-post-pages__prev">' . $vw_newspaper_prev_link . '</div>';
                            echo $vw_newspaper_numbers;
                            echo '<div class="vw-post-pages__next">' . $vw_newspaper_next_link . '</div>';
                        echo '</nav>';
                    }
                ?>
                <?php if(get_theme_mod('vw_newspaper_toggle_tags',false)==1){ ?>
                    <div class="tags"><?php the_tags(); ?></div>
                <?php } ?>    
            </div> 
        <?php
            // If comments are open or we have at least one comment, load up the comment template
            if ( comments_open() || '0' != get_comments_number() )
            comments_template();

            if ( is_singular( 'attachment' ) ) {
                // Parent post navigation.
                the_post_navigation( array(
                    'prev_text' => _x( '<span class="meta-nav">Published in</span><span class="post-title">%title</span>', 'Parent post link', 'vw-newspaper' ),
                ) );
            } elseif ( is_singular( 'post' ) ) {
                // Previous/next post navigation.
                the_post_navigation( array(
                    'next_text' => '<span class="meta-nav" aria-hidden="true">' .esc_html(get_theme_mod('vw_newspaper_single_blog_next_navigation_text','NEXT')) . '</span> ' .
                        '<span class="screen-reader-text">' . __( 'Next post:', 'vw-newspaper' ) . '</span> ' .
                        '<span class="post-title">%title</span>',
                    'prev_text' => '<span class="meta-nav" aria-hidden="true">' .esc_html(get_theme_mod('vw_newspaper_single_blog_prev_navigation_text','PREVIOUS')) . '</span> ' .
                        '<span class="screen-reader-text">' . __( 'Previous post:', 'vw-newspaper' ) . '</span> ' .
                        '<span class="post-title">%title</span>',
                ));
            }
        ?>
    </div>
    <?php get_template_part('template-parts/related-posts'); ?>
</article>