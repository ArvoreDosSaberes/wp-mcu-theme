<?php
/**
 * VW Newspaper Theme Customizer
 *
 * @package VW Newspaper
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function vw_newspaper_custom_controls() {

    load_template( trailingslashit( get_template_directory() ) . '/inc/custom-controls.php' );
}
add_action( 'customize_register', 'vw_newspaper_custom_controls' );

function vw_newspaper_customize_register( $wp_customize ) {

	load_template( trailingslashit( get_template_directory() ) . '/inc/icon-picker.php' );

	$wp_customize->get_setting( 'blogname' )->transport = 'postMessage'; 
    $wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial( 'blogname', array( 
        'selector' => '.logo .site-title a', 
        'render_callback' => 'vw_newspaper_customize_partial_blogname', 
    )); 

    $wp_customize->selective_refresh->add_partial( 'blogdescription', array( 
        'selector' => 'p.site-description', 
        'render_callback' => 'vw_newspaper_customize_partial_blogdescription', 
    ));

    //add home page setting pannel
    $VWNewspaperParentPanel = new VW_Newspaper_WP_Customize_Panel( $wp_customize, 'vw_newspaper_panel_id', array(
        'capability' => 'edit_theme_options',
        'theme_supports' => '',
        'title' => esc_html__( 'VW Settings', 'vw-newspaper' ),
        'priority' => 10,
    ));

    $wp_customize->add_panel( $VWNewspaperParentPanel );

    $HomePageParentPanel = new VW_Newspaper_WP_Customize_Panel( $wp_customize, 'vw_newspaper_homepage_panel', array(
        'title' => __( 'Homepage Settings', 'vw-newspaper' ),
        'panel' => 'vw_newspaper_panel_id',
    ));

    $wp_customize->add_panel( $HomePageParentPanel );

    //Menus Settings
    $wp_customize->add_section( 'vw_newspaper_menu_section' , array(
        'title' => __( 'Menus Settings', 'vw-newspaper' ),
        'panel' => 'vw_newspaper_homepage_panel'
    ) );

    $wp_customize->add_setting('vw_newspaper_navigation_menu_font_size',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_navigation_menu_font_size',array(
        'label' => __('Menus Font Size','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_menu_section',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_navigation_menu_font_weight',array(
        'default' => 500,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_navigation_menu_font_weight',array(
        'type' => 'select',
        'label' => __('Menus Font Weight','vw-newspaper'),
        'section' => 'vw_newspaper_menu_section',
        'choices' => array(
            '100' => __('100','vw-newspaper'),
            '200' => __('200','vw-newspaper'),
            '300' => __('300','vw-newspaper'),
            '400' => __('400','vw-newspaper'),
            '500' => __('500','vw-newspaper'),
            '600' => __('600','vw-newspaper'),
            '700' => __('700','vw-newspaper'),
            '800' => __('800','vw-newspaper'),
            '900' => __('900','vw-newspaper'),
        ),
    ) );

    // text trasform
    $wp_customize->add_setting('vw_newspaper_menu_text_transform',array(
        'default'=> 'Capitalize',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_menu_text_transform',array(
        'type' => 'radio',
        'label' => __('Menu Text Transform','vw-newspaper'),
        'choices' => array(
            'Uppercase' => __('Uppercase','vw-newspaper'),
            'Capitalize' => __('Capitalize','vw-newspaper'),
            'Lowercase' => __('Lowercase','vw-newspaper'),
        ),
        'section'=> 'vw_newspaper_menu_section',
    ));

    $wp_customize->add_setting('vw_newspaper_menus_item_style',array(
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_menus_item_style',array(
        'type' => 'select',
        'section' => 'vw_newspaper_menu_section',
        'label' => __('Menu Item Hover Style','vw-newspaper'),
        'choices' => array(
            'None' => __('None','vw-newspaper'),
            'Zoom In' => __('Zoom In','vw-newspaper'),
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_header_menus_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_header_menus_color', array(
        'label'    => __('Menus Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_menu_section',
    )));

    $wp_customize->add_setting('vw_newspaper_header_menus_hover_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_header_menus_hover_color', array(
        'label'    => __('Menus Hover Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_menu_section',
    )));

    $wp_customize->add_setting('vw_newspaper_header_submenus_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_header_submenus_color', array(
        'label'    => __('Sub Menus Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_menu_section',
    )));

    $wp_customize->add_setting('vw_newspaper_header_submenus_hover_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_header_submenus_hover_color', array(
        'label'    => __('Sub Menus Hover Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_menu_section',
    )));

    //Social links
    $wp_customize->add_section(
        'vw_newspaper_social_links', array(
            'title'     =>  __('Social Links', 'vw-newspaper'),
            'priority'  =>  null,
            'panel'     =>  'vw_newspaper_homepage_panel'
        ));

    $wp_customize->add_setting('vw_newspaper_social_icons',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_social_icons',array(
        'label' =>  __('Steps to setup social icons','vw-newspaper'),
        'description' => __('<p>1. Go to Dashboard >> Appearance >> Widgets</p>
            <p>2. Add Vw Social Icon Widget in Social Icon Widget area.</p>
            <p>3. Add social icons url and save.</p>','vw-newspaper'),
        'section'=> 'vw_newspaper_social_links',
        'type'=> 'hidden'
    ));
    $wp_customize->add_setting('vw_newspaper_social_icon_btn',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_social_icon_btn',array(
        'description' => "<a target='_blank' href='". admin_url('widgets.php') ." '>Setup Social Icons</a>",
        'section'=> 'vw_newspaper_social_links',
        'type'=> 'hidden'
    ));
    
    //Todays Headline
    $wp_customize->add_section('vw_newspaper_headline_section',array(
        'title' => __('Todays Headline','vw-newspaper'),
        'description'=> __('This section is about todays heading.','vw-newspaper'),
        'panel' => 'vw_newspaper_homepage_panel',
    )); 

    //Sticky Header
    $wp_customize->add_setting( 'vw_newspaper_sticky_header',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_sticky_header',array(
        'label' => esc_html__( 'Show / Hide Sticky Header','vw-newspaper' ),
        'section' => 'vw_newspaper_headline_section'
    )));

    $wp_customize->add_setting('vw_newspaper_sticky_header_padding',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_sticky_header_padding',array(
        'label' => __('Sticky Header Padding','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_headline_section',
        'type'=> 'text'
    ));

    $wp_customize->add_setting( 'vw_newspaper_search_hide_show',
       array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_search_hide_show',
       array(
      'label' => esc_html__( 'Show / Hide Search','vw-newspaper' ),
      'section' => 'vw_newspaper_headline_section'
    )));

    $wp_customize->add_setting('vw_newspaper_search_icon',array(
        'default'   => 'fas fa-search',
        'sanitize_callback' => 'sanitize_text_field'
    )); 
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_search_icon',array(
        'label' => __('Add Search Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_headline_section',
        'setting'   => 'vw_newspaper_search_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting('vw_newspaper_search_close_icon',array(
        'default'   => 'fa fa-window-close',
        'sanitize_callback' => 'sanitize_text_field'
    )); 
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_search_close_icon',array(
        'label' => __('Add Search Close Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_headline_section',
        'setting'   => 'vw_newspaper_search_close_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting('vw_newspaper_search_font_size',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_search_font_size',array(
        'label' => __('Search Font Size','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_headline_section',
        'type'=> 'text'
    ));

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_headline_title', array( 
        'selector' => '.headline h1', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_headline_title', 
    ));
    
    $wp_customize->add_setting('vw_newspaper_headline_title',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    )); 
    $wp_customize->add_control('vw_newspaper_headline_title',array(
        'label' => __('Section Title','vw-newspaper'),
        'section'=> 'vw_newspaper_headline_section',
        'setting'=> 'vw_newspaper_headline_title',
        'type'=> 'text'
    ));

    $categories = get_categories();
    $cats = array();
    $i = 0;
    $cat_post[]= 'select';
    foreach($categories as $category){
    if($i==0){
    $default = $category->slug;
    $i++;
    }
    $cat_post[$category->slug] = $category->name;
    }

    $wp_customize->add_setting('vw_newspaper_headline_category',array(
        'default'   => 'select',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices',
    ));
    $wp_customize->add_control('vw_newspaper_headline_category',array(
        'type'    => 'select',
        'choices' => $cat_post,
        'label' => __('Select Category to display Latest Post','vw-newspaper'),
        'section' => 'vw_newspaper_headline_section',
    ));

    //Our Blog Category section
    $wp_customize->add_section('vw_newspaper_category_section',array(
        'title' => __('Category Section','vw-newspaper'),
        'description' => __('For more options of the category section <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/newspaper-wordpress-theme">GET PRO</a>','vw-newspaper'),
        'priority'  => null,
        'panel' => 'vw_newspaper_homepage_panel',
    )); 

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_category', array( 
        'selector' => '.main-content-box h3 a', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_category', 
    ));

    $categories = get_categories();
    $cats = array();
    $i = 0;
    $cat_post1[]= 'select';
    foreach($categories as $category){
    if($i==0){
    $default = $category->slug;
    $i++;
    }
    $cat_post1[$category->slug] = $category->name;
    }

    $wp_customize->add_setting('vw_newspaper_category',array(
        'default' => 'select',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices',
    ));

    $wp_customize->add_control('vw_newspaper_category',array(
        'type'    => 'select',
        'choices' => $cat_post1,
        'label' => __('Select Category to display Latest Post','vw-newspaper'),
        'section' => 'vw_newspaper_category_section',
    ));

    //most popular Section
    $wp_customize->add_section('vw_newspaper_most_popular', array(
        'title'       => __('Most Popular Section', 'vw-newspaper'),
        'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-newspaper'),
        'priority'    => null,
        'panel'       => 'vw_newspaper_homepage_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_most_popular_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_most_popular_text',array(
        'description' => __('<p>1. More options for most popular section.</p>
            <p>2. Unlimited images options.</p>
            <p>3. Color options for most popular section.</p>','vw-newspaper'),
        'section'=> 'vw_newspaper_most_popular',
        'type'=> 'hidden'
    ));

    $wp_customize->add_setting('vw_newspaper_most_popular_btn',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_most_popular_btn',array(
        'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_NEWSPAPER_BUY_NOW).">More Info</a>",
        'section'=> 'vw_newspaper_most_popular',
        'type'=> 'hidden'
    ));

    //weekly article Section
    $wp_customize->add_section('vw_newspaper_weekly_article', array(
        'title'       => __('Weekly Article Section', 'vw-newspaper'),
        'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-newspaper'),
        'priority'    => null,
        'panel'       => 'vw_newspaper_homepage_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_weekly_article_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_weekly_article_text',array(
        'description' => __('<p>1. More options for weekly article section.</p>
            <p>2. Unlimited images options.</p>
            <p>3. Color options for weekly article section.</p>','vw-newspaper'),
        'section'=> 'vw_newspaper_weekly_article',
        'type'=> 'hidden'
    ));

    $wp_customize->add_setting('vw_newspaper_weekly_article_btn',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_weekly_article_btn',array(
        'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_NEWSPAPER_BUY_NOW).">More Info</a>",
        'section'=> 'vw_newspaper_weekly_article',
        'type'=> 'hidden'
    ));

    //top stories Section
    $wp_customize->add_section('vw_newspaper_top_stories', array(
        'title'       => __('Top Stories Section', 'vw-newspaper'),
        'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-newspaper'),
        'priority'    => null,
        'panel'       => 'vw_newspaper_homepage_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_top_stories_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_top_stories_text',array(
        'description' => __('<p>1. More options for top stories section.</p>
            <p>2. Unlimited images options.</p>
            <p>3. Color options for top stories section.</p>','vw-newspaper'),
        'section'=> 'vw_newspaper_top_stories',
        'type'=> 'hidden'
    ));

    $wp_customize->add_setting('vw_newspaper_top_stories_btn',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_top_stories_btn',array(
        'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_NEWSPAPER_BUY_NOW).">More Info</a>",
        'section'=> 'vw_newspaper_top_stories',
        'type'=> 'hidden'
    ));

    //latest video Section
    $wp_customize->add_section('vw_newspaper_latest_video', array(
        'title'       => __('Latest Video Section', 'vw-newspaper'),
        'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-newspaper'),
        'priority'    => null,
        'panel'       => 'vw_newspaper_homepage_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_latest_video_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_latest_video_text',array(
        'description' => __('<p>1. More options for latest video section.</p>
            <p>2. Unlimited images options.</p>
            <p>3. Color options for latest video section.</p>','vw-newspaper'),
        'section'=> 'vw_newspaper_latest_video',
        'type'=> 'hidden'
    ));

    $wp_customize->add_setting('vw_newspaper_latest_video_btn',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_latest_video_btn',array(
        'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_NEWSPAPER_BUY_NOW).">More Info</a>",
        'section'=> 'vw_newspaper_latest_video',
        'type'=> 'hidden'
    ));

    //travels news Section
    $wp_customize->add_section('vw_newspaper_travels_news', array(
        'title'       => __('Travels News Section', 'vw-newspaper'),
        'description' => __('<p class="premium-opt">Premium Theme Features</p>','vw-newspaper'),
        'priority'    => null,
        'panel'       => 'vw_newspaper_homepage_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_travels_news_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_travels_news_text',array(
        'description' => __('<p>1. More options for travels news section.</p>
            <p>2. Unlimited images options.</p>
            <p>3. Color options for travels news section.</p>','vw-newspaper'),
        'section'=> 'vw_newspaper_travels_news',
        'type'=> 'hidden'
    ));

    $wp_customize->add_setting('vw_newspaper_travels_news_btn',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_travels_news_btn',array(
        'description' => "<a class='go-pro' target='_blank' href=".esc_url(VW_NEWSPAPER_BUY_NOW).">More Info</a>",
        'section'=> 'vw_newspaper_travels_news',
        'type'=> 'hidden'
    ));

    //Footer Text
    $wp_customize->add_section('vw_newspaper_footer',array(
        'title' => __('Footer','vw-newspaper'),
        'description' => __('For more options of the category section <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/newspaper-wordpress-theme">GET PRO</a>','vw-newspaper'),
        'panel' => 'vw_newspaper_homepage_panel',
    )); 

    $wp_customize->add_setting( 'vw_newspaper_footer_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_footer_hide_show',array(
      'label' => esc_html__( 'Show / Hide Footer','vw-newspaper' ),
      'section' => 'vw_newspaper_footer'
    )));

    // font size
    $wp_customize->add_setting('vw_newspaper_button_footer_font_size',array(
        'default'=> 30,
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_footer_font_size',array(
        'label' => __('Footer Heading Font Size','vw-newspaper'),
        'type'        => 'number',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
        'section'=> 'vw_newspaper_footer',
    ));

    $wp_customize->add_setting('vw_newspaper_button_footer_heading_letter_spacing',array(
        'default'=> 1,
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_footer_heading_letter_spacing',array(
        'label' => __('Heading Letter Spacing','vw-newspaper'),
        'type'        => 'number',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
    ),
        'section'=> 'vw_newspaper_footer',
    ));

    // text trasform
    $wp_customize->add_setting('vw_newspaper_button_footer_text_transform',array(
        'default'=> 'Capitalize',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_button_footer_text_transform',array(
        'type' => 'radio',
        'label' => __('Heading Text Transform','vw-newspaper'),
        'choices' => array(
      'Uppercase' => __('Uppercase','vw-newspaper'),
      'Capitalize' => __('Capitalize','vw-newspaper'),
      'Lowercase' => __('Lowercase','vw-newspaper'),
    ),
        'section'=> 'vw_newspaper_footer',
    ));

    $wp_customize->add_setting('vw_newspaper_footer_heading_weight',array(
        'default' => 600,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_footer_heading_weight',array(
        'type' => 'select',
        'label' => __('Heading Font Weight','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'choices' => array(
            '100' => __('100','vw-newspaper'),
            '200' => __('200','vw-newspaper'),
            '300' => __('300','vw-newspaper'),
            '400' => __('400','vw-newspaper'),
            '500' => __('500','vw-newspaper'),
            '600' => __('600','vw-newspaper'),
            '700' => __('700','vw-newspaper'),
            '800' => __('800','vw-newspaper'),
            '900' => __('900','vw-newspaper'),
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_footer_template',array(
      'default' => esc_html('vw_newspaper-footer-one'),
      'sanitize_callback'   => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_footer_template',array(
          'label'   => esc_html__('Footer style','vw-newspaper'),
          'section' => 'vw_newspaper_footer',
          'setting' => 'vw_newspaper_footer_template',
          'type' => 'select',
          'choices' => array(
              'vw_newspaper-footer-one' => esc_html__('Style 1', 'vw-newspaper'),
              'vw_newspaper-footer-two' => esc_html__('Style 2', 'vw-newspaper'),
              'vw_newspaper-footer-three' => esc_html__('Style 3', 'vw-newspaper'),
              'vw_newspaper-footer-four' => esc_html__('Style 4', 'vw-newspaper'),
              'vw_newspaper-footer-five' => esc_html__('Style 5', 'vw-newspaper'),
              )
    ));

    $wp_customize->add_setting('vw_newspaper_footer_background_color', array(
        'default'           => '#000000',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_footer_background_color', array(
        'label'    => __('Footer Background Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_footer',
    )));

    $wp_customize->add_setting('vw_newspaper_footer_background_image',array(
        'default'   => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'vw_newspaper_footer_background_image',array(
        'label' => __('Footer Background Image','vw-newspaper'),
        'section' => 'vw_newspaper_footer'
    )));

    $wp_customize->add_setting('vw_newspaper_footer_img_position',array(
      'default' => 'center center',
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_footer_img_position',array(
        'type' => 'select',
        'label' => __('Footer Image Position','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'choices'   => array(
            'left top'      => esc_html__( 'Top Left', 'vw-newspaper' ),
            'center top'   => esc_html__( 'Top', 'vw-newspaper' ),
            'right top'   => esc_html__( 'Top Right', 'vw-newspaper' ),
            'left center'   => esc_html__( 'Left', 'vw-newspaper' ),
            'center center'   => esc_html__( 'Center', 'vw-newspaper' ),
            'right center'   => esc_html__( 'Right', 'vw-newspaper' ),
            'left bottom'   => esc_html__( 'Bottom Left', 'vw-newspaper' ),
            'center bottom'   => esc_html__( 'Bottom', 'vw-newspaper' ),
            'right bottom'   => esc_html__( 'Bottom Right', 'vw-newspaper' ),
        ),
    ));

    // Footer
    $wp_customize->add_setting('vw_newspaper_img_footer',array(
        'default'=> 'scroll',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_img_footer',array(
        'type' => 'select',
        'label' => __('Footer Background Attatchment','vw-newspaper'),
        'choices' => array(
            'fixed' => __('fixed','vw-newspaper'),
            'scroll' => __('scroll','vw-newspaper'),
        ),
        'section'=> 'vw_newspaper_footer',
    ));


    $wp_customize->add_setting('vw_newspaper_footer_widgets_heading',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_footer_widgets_heading',array(
        'type' => 'select',
        'label' => __('Footer Widget Heading','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'choices' => array(
            'Left' => __('Left','vw-newspaper'),
            'Center' => __('Center','vw-newspaper'),
            'Right' => __('Right','vw-newspaper')
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_footer_widgets_content',array(
        'default' => 'Left',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_footer_widgets_content',array(
        'type' => 'select',
        'label' => __('Footer Widget Content','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'choices' => array(
            'Left' => __('Left','vw-newspaper'),
            'Center' => __('Center','vw-newspaper'),
            'Right' => __('Right','vw-newspaper')
        ),
    ) );

    // footer padding
    $wp_customize->add_setting('vw_newspaper_footer_padding',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_footer_padding',array(
        'label' => __('Footer Top Bottom Padding','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
      'placeholder' => __( '10px', 'vw-newspaper' ),
    ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    // footer social icon
    $wp_customize->add_setting( 'vw_newspaper_footer_icon',array(
        'default' => false,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_footer_icon',array(
        'label' => esc_html__( 'Show / Hide Footer Social Icon','vw-newspaper' ),
        'section' => 'vw_newspaper_footer'
    ))); 

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_footer_text', array( 
        'selector' => '.copyright p', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_footer_text', 
    ));

    $wp_customize->add_setting( 'vw_newspaper_copyright_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_copyright_hide_show',array(
      'label' => esc_html__( 'Show / Hide Copyright','vw-newspaper' ),
      'section' => 'vw_newspaper_footer'
    )));

    $wp_customize->add_setting( 'vw_newspaper_copyright_first_color', array(
        'default' => '#f8b615',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vw_newspaper_copyright_first_color', array(
        'label' => __('Copyright First Color Option', 'vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'settings' => 'vw_newspaper_copyright_first_color',
    )));

    $wp_customize->add_setting( 'vw_newspaper_copyright_second_color', array(
        'default' => '#fe750f',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vw_newspaper_copyright_second_color', array(
        'label' => __('Copyright Second Color Option', 'vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'settings' => 'vw_newspaper_copyright_second_color',
    ))); 

    $wp_customize->add_setting('vw_newspaper_footer_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    )); 
    $wp_customize->add_control('vw_newspaper_footer_text',array(
        'label' => __('Copyright Text','vw-newspaper'),
        'section'=> 'vw_newspaper_footer',
        'setting'=> 'vw_newspaper_footer_text',
        'type'=> 'text'
    )); 

    $wp_customize->add_setting('vw_newspaper_copyright_font_size',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_copyright_font_size',array(
        'label' => __('Copyright Font Size','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_copyright_padding_top_bottom',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_copyright_padding_top_bottom',array(
        'label' => __('Copyright Padding Top Bottom','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_copyright_alignment',array(
        'default' => 'center',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control(new VW_Newspaper_Image_Radio_Control($wp_customize, 'vw_newspaper_copyright_alignment', array(
        'type' => 'select',
        'label' => __('Copyright Alignment','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'settings' => 'vw_newspaper_copyright_alignment',
        'choices' => array(
            'left' => esc_url(get_template_directory_uri()).'/images/copyright1.png',
            'center' => esc_url(get_template_directory_uri()).'/images/copyright2.png',
            'right' => esc_url(get_template_directory_uri()).'/images/copyright3.png'
    ))));

    $wp_customize->add_setting( 'vw_newspaper_hide_show_scroll',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_hide_show_scroll',array(
        'label' => esc_html__( 'Show / Hide Scroll To Top','vw-newspaper' ),
        'section' => 'vw_newspaper_footer'
    )));

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_scroll_top_icon', array( 
        'selector' => '.scrollup i', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_scroll_top_icon', 
    ));

    $wp_customize->add_setting('vw_newspaper_scroll_top_icon',array(
        'default'   => 'fas fa-long-arrow-alt-up',
        'sanitize_callback' => 'sanitize_text_field'
    )); 
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_scroll_top_icon',array(
        'label' => __('Add Scroll to Top Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_footer',
        'setting'   => 'vw_newspaper_scroll_top_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting('vw_newspaper_scroll_to_top_font_size',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_scroll_to_top_font_size',array(
        'label' => __('Icon Font Size','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_scroll_to_top_padding',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_scroll_to_top_padding',array(
        'label' => __('Icon Top Bottom Padding','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_scroll_to_top_width',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_scroll_to_top_width',array(
        'label' => __('Icon Width','vw-newspaper'),
        'description'   => __('Enter a value in pixels Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_scroll_to_top_height',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_scroll_to_top_height',array(
        'label' => __('Icon Height','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_footer',
        'type'=> 'text'
    ));

    $wp_customize->add_setting( 'vw_newspaper_scroll_to_top_border_radius', array(
        'default'              => '',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_scroll_to_top_border_radius', array(
        'label'       => esc_html__( 'Icon Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_footer',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_scroll_top_alignment',array(
        'default' => 'Right',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control(new VW_Newspaper_Image_Radio_Control($wp_customize, 'vw_newspaper_scroll_top_alignment', array(
        'type' => 'select',
        'label' => __('Scroll To Top','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'settings' => 'vw_newspaper_scroll_top_alignment',
        'choices' => array(
            'Left' => esc_url(get_template_directory_uri()).'/images/layout1.png',
            'Center' => esc_url(get_template_directory_uri()).'/images/layout2.png',
            'Right' => esc_url(get_template_directory_uri()).'/images/layout3.png'
    ))));

    $wp_customize->add_setting('vw_newspaper_align_footer_social_icon',array(
        'default' => 'center',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_align_footer_social_icon',array(
        'type' => 'select',
        'label' => __('Social Icon Alignment ','vw-newspaper'),
        'section' => 'vw_newspaper_footer',
        'choices' => array(
            'left' => __('Left','vw-newspaper'),
            'right' => __('Right','vw-newspaper'),
            'center' => __('Center','vw-newspaper'),
        ),
    ) );
    
    $wp_customize->add_setting( 'vw_hospital_lite_copyright_sticky',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_hospital_lite_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_hospital_lite_copyright_sticky',array(
      'label' => esc_html__( 'Show / Hide Sticky Copyright','vw-newspaper' ),
      'section' => 'vw_hospital_lite_footer_section'
    )));

   $wp_customize->add_setting('vw_hospital_lite_footer_social_icons_font_size',array(
       'default'=> 16,
       'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_hospital_lite_footer_social_icons_font_size',array(
    'label' => __('Social Icon Font Size','vw-newspaper'),
        'type'        => 'number',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
        'section'=> 'vw_hospital_lite_footer_section',
     ));

    //Blog Post
    $wp_customize->add_panel( $VWNewspaperParentPanel );

    $BlogPostParentPanel = new VW_Newspaper_WP_Customize_Panel( $wp_customize, 'blog_post_parent_panel', array(
        'title' => __( 'Blog Post Settings', 'vw-newspaper' ),
        'panel' => 'vw_newspaper_panel_id',
    ));

    $wp_customize->add_panel( $BlogPostParentPanel );

    // Add example section and controls to the middle (second) panel
    $wp_customize->add_section( 'vw_newspaper_post_settings', array(
        'title' => __( 'Post Settings', 'vw-newspaper' ),
        'panel' => 'blog_post_parent_panel',
    ));

    //Blog layout
    $wp_customize->add_setting('vw_newspaper_blog_layout_option',array(
        'default' => 'Default',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control(new VW_Newspaper_Image_Radio_Control($wp_customize, 'vw_newspaper_blog_layout_option', array(
        'type' => 'select',
        'label' => __('Blog Layouts','vw-newspaper'),
        'section' => 'vw_newspaper_post_settings',
        'choices' => array(
            'Default' => esc_url(get_template_directory_uri()).'/images/blog-layout1.png',
            'Center' => esc_url(get_template_directory_uri()).'/images/blog-layout2.png',
            'Left' => esc_url(get_template_directory_uri()).'/images/blog-layout3.png',
    ))));

    // Add Settings and Controls for Layout
    $wp_customize->add_setting('vw_newspaper_theme_options',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'          
    ) );
    $wp_customize->add_control('vw_newspaper_theme_options', array(
        'type' => 'select',
        'label' => __('Post Sidebar Layout','vw-newspaper'),
        'description' => __('Here you can change the sidebar layout for posts. ','vw-newspaper'),
        'section' => 'vw_newspaper_post_settings',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-newspaper'),
            'Right Sidebar' => __('Right Sidebar','vw-newspaper'),
            'One Column' => __('One Column','vw-newspaper'),
            'Three Columns' => __('Three Columns','vw-newspaper'),
            'Four Columns' => __('Four Columns','vw-newspaper'),
            'Grid Layout' => __('Grid Layout','vw-newspaper')
        ),
    ));

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_toggle_postdate', array( 
        'selector' => '.service-box h2 a', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_toggle_postdate', 
    ));

    $wp_customize->add_setting( 'vw_newspaper_toggle_postdate',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_toggle_postdate',array(
        'label' => esc_html__( 'Show / Hide Post Date','vw-newspaper' ),
        'section' => 'vw_newspaper_post_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_featured_image_hide_show',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_featured_image_hide_show', array(
        'label' => esc_html__( 'Featured Image','vw-newspaper' ),
        'section' => 'vw_newspaper_post_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_featured_image_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_featured_image_border_radius', array(
        'label'       => esc_html__( 'Featured Image Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting( 'vw_newspaper_featured_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_featured_image_box_shadow', array(
        'label'       => esc_html__( 'Featured Image Box Shadow','vw-newspaper' ),
        'section'     => 'vw_newspaper_post_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    //Featured Image
    $wp_customize->add_setting('vw_newspaper_blog_post_featured_image_dimension',array(
           'default' => 'default',
           'sanitize_callback'  => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_blog_post_featured_image_dimension',array(
         'type' => 'select',
         'label'    => __('Blog Post Featured Image Dimension','vw-newspaper'),
         'section'  => 'vw_newspaper_post_settings',
         'choices' => array(
          'default' => __('Default','vw-newspaper'),
          'custom' => __('Custom Image Size','vw-newspaper'),
      ),
    ));

    $wp_customize->add_setting('vw_newspaper_blog_post_featured_image_custom_width',array(
            'default'=> '',
            'sanitize_callback' => 'sanitize_text_field'
        ));
    $wp_customize->add_control('vw_newspaper_blog_post_featured_image_custom_width',array(
            'label' => __('Featured Image Custom Width','vw-newspaper'),
            'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
            'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),),
            'section'=> 'vw_newspaper_post_settings',
            'type'=> 'text',
            'active_callback' => 'vw_newspaper_blog_post_featured_image_dimension'
        ));

    $wp_customize->add_setting('vw_newspaper_blog_post_featured_image_custom_height',array(
            'default'=> '',
            'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_blog_post_featured_image_custom_height',array(
            'label' => __('Featured Image Custom Height','vw-newspaper'),
            'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
            'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),),
            'section'=> 'vw_newspaper_post_settings',
            'type'=> 'text',
            'active_callback' => 'vw_newspaper_blog_post_featured_image_dimension'
    ));

    $wp_customize->add_setting( 'vw_newspaper_excerpt_number', array(
        'default'              => 30,
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_excerpt_number', array(
        'label'       => esc_html__( 'Excerpt length','vw-newspaper' ),
        'section'     => 'vw_newspaper_post_settings',
        'type'        => 'range',
        'settings'    => 'vw_newspaper_excerpt_number',
        'input_attrs' => array(
            'step'             => 5,
            'min'              => 0,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_excerpt_settings',array(
        'default' => 'Excerpt',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_excerpt_settings',array(
        'type' => 'select',
        'label' => __('Post Content','vw-newspaper'),
        'section' => 'vw_newspaper_post_settings',
        'choices' => array(
            'Content' => __('Content','vw-newspaper'),
            'Excerpt' => __('Excerpt','vw-newspaper'),
            'No Content' => __('No Content','vw-newspaper')
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_excerpt_suffix',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_excerpt_suffix',array(
        'label' => __('Add Excerpt Suffix','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '[...]', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_post_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting( 'vw_newspaper_blog_pagination_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_blog_pagination_hide_show',array(
      'label' => esc_html__( 'Show / Hide Blog Pagination','vw-newspaper' ),
      'section' => 'vw_newspaper_post_settings'
    )));

    // Web Frame // 
	
	$wp_customize->add_setting( 'vw_newspaper_web_frame',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new vw_newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_web_frame',array(
		'label' => esc_html__( 'Show / Hide Blog Page Border','vw-newspaper' ),
		'section' => 'vw_newspaper_post_settings'
    )));

	$wp_customize->add_setting('vw_newspaper_web_frame_border_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_web_frame_border_color', array(
		'label'    => __('Blog Page Border Color', 'vw-newspaper'),
		'section'  => 'vw_newspaper_post_settings',
	)));

	$wp_customize->add_setting('vw_newspaper_web_frame_border_width',array(
		'default'=> '',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_newspaper_web_frame_border_width',array(
		'label' => __('Blog Page Width','vw-newspaper'),
		'description' => __('Enter a value in pixels Example:20px','vw-newspaper'),
		'input_attrs' => array(
		'placeholder' => __( '10px', 'vw-newspaper' ),
	),
		'section'=> 'vw_newspaper_post_settings',
		'type'=> 'text'
   ));

    $wp_customize->add_setting( 'vw_newspaper_blog_pagination_type', array(
        'default'           => 'blog-page-numbers',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control( 'vw_newspaper_blog_pagination_type', array(
        'section' => 'vw_newspaper_post_settings',
        'type' => 'select',
        'label' => __( 'Blog Pagination', 'vw-newspaper' ),
        'choices'       => array(
            'blog-page-numbers'  => __( 'Numeric', 'vw-newspaper' ),
            'next-prev' => __( 'Older Posts/Newer Posts', 'vw-newspaper' ),
    )));

    $wp_customize->add_setting('vw_newspaper_show_first_caps', array(
	    'default'           => false,
	    'transport'         => 'refresh',
	    'sanitize_callback' => 'vw_newspaper_switch_sanitization',
	));

	$wp_customize->add_control(new vw_newspaper_Toggle_Switch_Custom_Control(
	    $wp_customize,
	    'vw_newspaper_show_first_caps',
	    array(
	        'label'   => esc_html__('First Cap (First Capital Letter)', 'vw-newspaper'),
	        'section' => 'vw_newspaper_post_settings',
	    )
	));

    
    $wp_customize->add_setting('vw_newspaper_show_first_caps', array(
        'default'           => false,
        'transport'         => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization',
    ));

    $wp_customize->add_control(new VW_Newspaper_Toggle_Switch_Custom_Control(
        $wp_customize,
        'vw_newspaper_show_first_caps',
        array(
            'label'   => esc_html__('First Cap (First Capital Letter)', 'vw-newspaper'),
            'section' => 'vw_newspaper_post_settings',
        )
    ));


    // Button Settings
    $wp_customize->add_section( 'vw_newspaper_button_settings', array(
        'title' => __( 'Button Settings', 'vw-newspaper' ),
        'panel' => 'blog_post_parent_panel',
    ));

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_button_text', array( 
        'selector' => '.post-main-box .content-bttn a', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_button_text', 
    ));

    $wp_customize->add_setting('vw_newspaper_button_text',array(
        'default'=> esc_html__( 'Read More', 'vw-newspaper' ),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_text',array(
        'label' => __('Add Button Text','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'Read More', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_button_settings',
        'type'=> 'text'
    ));

    // font size button
    $wp_customize->add_setting('vw_newspaper_button_font_size',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_font_size',array(
        'label' => __('Button Font Size','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
        'placeholder' => __( '10px', 'vw-newspaper' ),
    ),
        'type'        => 'text',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
        'section'=> 'vw_newspaper_button_settings',
    ));

    $wp_customize->add_setting( 'vw_newspaper_button_border',
       array(
      'default' => '',
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_button_border',
       array(
      'label' => esc_html__( 'Show / Hide Button Border','vw-newspaper' ),
      'section' => 'vw_newspaper_button_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_button_border_radius', array(
        'default'              => '',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_button_border_radius', array(
        'label'       => esc_html__( 'Button Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_button_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_button_padding_top_bottom',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_padding_top_bottom',array(
        'label' => __('Padding Top Bottom','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_button_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_button_padding_left_right',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_padding_left_right',array(
        'label' => __('Padding Left Right','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_button_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_button_letter_spacing',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_button_letter_spacing',array(
        'label' => __('Button Letter Spacing','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
        'placeholder' => __( '10px', 'vw-newspaper' ),
    ),
        'type'        => 'text',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
        'section'=> 'vw_newspaper_button_settings',
    ));

    // text trasform
    $wp_customize->add_setting('vw_newspaper_button_text_transform',array(
        'default'=> 'Uppercase',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_button_text_transform',array(
        'type' => 'radio',
        'label' => __('Button Text Transform','vw-newspaper'),
        'choices' => array(
            'Uppercase' => __('Uppercase','vw-newspaper'),
            'Capitalize' => __('Capitalize','vw-newspaper'),
            'Lowercase' => __('Lowercase','vw-newspaper'),
        ),
        'section'=> 'vw_newspaper_button_settings',
    ));

    // Related Post Settings
    $wp_customize->add_section( 'vw_newspaper_related_posts_settings', array(
        'title' => __( 'Related Posts Settings', 'vw-newspaper' ),
        'panel' => 'blog_post_parent_panel',
    ));

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial('vw_newspaper_related_post_title', array( 
        'selector' => '.related-post h3', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_related_post_title', 
    ));

    $wp_customize->add_setting( 'vw_newspaper_related_post',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_post',array(
        'label' => esc_html__( 'Show / Hide Related Post','vw-newspaper' ),
        'section' => 'vw_newspaper_related_posts_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_related_post_title',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_related_post_title',array(
        'label' => __('Add Related Post Title','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'Related Post', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_related_posts_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_related_posts_count',array(
        'default'=> '3',
        'sanitize_callback' => 'vw_newspaper_sanitize_float'
    ));
    $wp_customize->add_control('vw_newspaper_related_posts_count',array(
        'label' => __('Add Related Post Count','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '3', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_related_posts_settings',
        'type'=> 'number'
    ));

    $wp_customize->add_setting( 'vw_newspaper_related_posts_excerpt_number', array(
        'default'              => 20,
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_related_posts_excerpt_number', array(
        'label'       => esc_html__( 'Related Posts Excerpt length','vw-newspaper' ),
        'section'     => 'vw_newspaper_related_posts_settings',
        'type'        => 'range',
        'settings'    => 'vw_newspaper_related_posts_excerpt_number',
        'input_attrs' => array(
            'step'             => 5,
            'min'              => 0,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting( 'vw_newspaper_related_toggle_postdate',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_toggle_postdate',array(
        'label' => esc_html__( 'Show / Hide Post Date','vw-newspaper' ),
        'section' => 'vw_newspaper_related_posts_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_related_postdate_icon',array(
        'default' => 'fas fa-calendar-alt',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
    $wp_customize,'vw_newspaper_related_postdate_icon',array(
        'label' => __('Add Post Date Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section' => 'vw_newspaper_related_posts_settings',
        'setting' => 'vw_newspaper_related_postdate_icon',
        'type'    => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_related_toggle_author',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_toggle_author',array(
        'label' => esc_html__( 'Show / Hide Author','vw-newspaper' ),
        'section' => 'vw_newspaper_related_posts_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_related_author_icon',array(
        'default' => 'fas fa-user',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
    $wp_customize,'vw_newspaper_related_author_icon',array(
        'label' => __('Add Author Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section' => 'vw_newspaper_related_posts_settings',
        'setting' => 'vw_newspaper_related_author_icon',
        'type'    => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_related_toggle_comments',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_toggle_comments',array(
        'label' => esc_html__( 'Show / Hide Comments','vw-newspaper' ),
        'section' => 'vw_newspaper_related_posts_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_related_comments_icon',array(
        'default' => 'fa fa-comments',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
    $wp_customize,'vw_newspaper_related_comments_icon',array(
        'label' => __('Add Comments Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section' => 'vw_newspaper_related_posts_settings',
        'setting' => 'vw_newspaper_related_comments_icon',
        'type'    => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_related_toggle_time',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_toggle_time',array(
        'label' => esc_html__( 'Show / Hide Time','vw-newspaper' ),
        'section' => 'vw_newspaper_related_posts_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_related_time_icon',array(
        'default' => 'fas fa-clock',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
    $wp_customize,'vw_newspaper_related_time_icon',array(
        'label' => __('Add Time Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section' => 'vw_newspaper_related_posts_settings',
        'setting' => 'vw_newspaper_related_time_icon',
        'type'    => 'icon'
    )));

    $wp_customize->add_setting('vw_newspaper_related_post_meta_field_separator',array(
        'default'=> '|',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_related_post_meta_field_separator',array(
        'label' => __('Add Meta Separator','vw-newspaper'),
        'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-newspaper'),
        'section'=> 'vw_newspaper_related_posts_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting( 'vw_newspaper_related_image_hide_show',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_image_hide_show', array(
        'label' => esc_html__( 'Show / Hide Featured Image','vw-newspaper' ),
        'section' => 'vw_newspaper_related_posts_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_related_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_related_image_box_shadow', array(
        'label'       => esc_html__( 'Related post Image Box Shadow','vw-newspaper' ),
        'section'     => 'vw_newspaper_related_posts_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_related_button_text',array(
        'default'=> esc_html__('Read More','vw-newspaper'),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_related_button_text',array(
        'label' => esc_html__('Add Button Text','vw-newspaper'),
        'input_attrs' => array(
      'placeholder' => esc_html__( 'Read More', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_related_posts_settings',
        'type'=> 'text'
    ));

    // Single Posts Settings
    $wp_customize->add_section( 'vw_newspaper_single_blog_settings', array(
        'title' => __( 'Single Post Settings', 'vw-newspaper' ),
        'panel' => 'blog_post_parent_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_single_postdate_icon',array(
        'default'   => 'fas fa-calendar-alt',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_single_postdate_icon',array(
        'label' => __('Add Post Date Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_single_blog_settings',
        'setting'   => 'vw_newspaper_single_postdate_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_single_postdate',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_postdate',array(
        'label' => esc_html__( 'Show / Hide Date','vw-newspaper' ),
       'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_single_author_icon',array(
        'default'   => 'far fa-user',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_single_author_icon',array(
        'label' => __('Add Author Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_single_blog_settings',
        'setting'   => 'vw_newspaper_single_author_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_single_author',array(
    'default' => 1,
    'transport' => 'refresh',
    'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_author',array(
        'label' => esc_html__( 'Show / Hide Author','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_single_comments_icon',array(
        'default'   => 'fa fa-comments',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_single_comments_icon',array(
        'label' => __('Add Comments Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_single_blog_settings',
        'setting'   => 'vw_newspaper_single_comments_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_single_comments',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_comments',array(
        'label' => esc_html__( 'Show / Hide Comments','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_single_time_icon',array(
        'default'   => 'fas fa-clock',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_single_time_icon',array(
        'label' => __('Add Time Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_single_blog_settings',
        'setting'   => 'vw_newspaper_single_time_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_single_time',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_time',array(
        'label' => esc_html__( 'Show / Hide Time','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_toggle_tags',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_toggle_tags', array(
        'label' => esc_html__( 'Show / Hide Tags','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_single_post_breadcrumb',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_post_breadcrumb',array(
        'label' => esc_html__( 'Show / Hide Breadcrumb','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    // Single Posts Category
    $wp_customize->add_setting( 'vw_newspaper_single_post_category',array(
        'default' => true,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_post_category',array(
        'label' => esc_html__( 'Show / Hide Category','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_single_post_styling',array(
    'default' => 'Button',
    'transport' => 'refresh',
    'sanitize_callback' => 'vw_newspaper_sanitize_choices'
	));
	$wp_customize->add_control('vw_newspaper_single_post_styling',array(
	'description' => __('Change the styling of Category .','vw-newspaper'),
	'type' => 'select',
    'section' => 'vw_newspaper_single_blog_settings',
    'choices' => array(
        'Button' => __('Button','vw-newspaper'),
		'Underline' => __('Underline','vw-newspaper'),
		'Default' => __('Default','vw-newspaper'),
      ),
	) );

    $wp_customize->add_setting( 'vw_newspaper_single_blog_post_navigation_show_hide',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_blog_post_navigation_show_hide', array(
        'label' => esc_html__( 'Show / Hide Post Navigation','vw-newspaper' ),
        'section' => 'vw_newspaper_single_blog_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_singlepost_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_singlepost_image_box_shadow', array(
        'label'       => esc_html__( 'Single post Image Box Shadow','vw-newspaper' ),
        'section'     => 'vw_newspaper_single_blog_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_single_post_meta_field_separator',array(
        'default'=> '|',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_single_post_meta_field_separator',array(
        'label' => __('Add Meta Separator','vw-newspaper'),
        'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-newspaper'),
        'section'=> 'vw_newspaper_single_blog_settings',
        'type'=> 'text'
    ));

    //navigation text
    $wp_customize->add_setting('vw_newspaper_single_blog_prev_navigation_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_single_blog_prev_navigation_text',array(
        'label' => __('Post Navigation Text','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'PREVIOUS', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_single_blog_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_single_blog_next_navigation_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_single_blog_next_navigation_text',array(
        'label' => __('Post Navigation Text','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'NEXT', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_single_blog_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_single_blog_comment_title',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('vw_newspaper_single_blog_comment_title',array(
        'label' => __('Add Comment Title','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'Leave a Reply', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_single_blog_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_single_blog_comment_button_text',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('vw_newspaper_single_blog_comment_button_text',array(
        'label' => __('Add Comment Button Text','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'Post Comment', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_single_blog_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_single_blog_comment_width',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_single_blog_comment_width',array(
        'label' => __('Comment Form Width','vw-newspaper'),
        'description'   => __('Enter a value in %. Example:50%','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '100%', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_single_blog_settings',
        'type'=> 'text'
    ));

    // Grid layout setting
    $wp_customize->add_section( 'vw_newspaper_grid_layout_settings', array(
        'title' => __( 'Grid Layout Settings', 'vw-newspaper' ),
        'panel' => 'blog_post_parent_panel',
    ));

    $wp_customize->add_setting('vw_newspaper_grid_postdate_icon',array(
        'default'   => 'fas fa-calendar-alt',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_grid_postdate_icon',array(
        'label' => __('Add Post Date Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_grid_layout_settings',
        'setting'   => 'vw_newspaper_grid_postdate_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_grid_postdate',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_grid_postdate',array(
        'label' => esc_html__( 'Show / Hide Post Date','vw-newspaper' ),
        'section' => 'vw_newspaper_grid_layout_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_grid_author_icon',array(
        'default'   => 'far fa-user',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_grid_author_icon',array(
        'label' => __('Add Author Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_grid_layout_settings',
        'setting'   => 'vw_newspaper_grid_author_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_grid_author',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_grid_author',array(
        'label' => esc_html__( 'Show / Hide Author','vw-newspaper' ),
        'section' => 'vw_newspaper_grid_layout_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_grid_comments_icon',array(
        'default'   => 'fa fa-comments',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_grid_comments_icon',array(
        'label' => __('Add Comments Icon','vw-newspaper'),
        'transport' => 'refresh',
        'section'   => 'vw_newspaper_grid_layout_settings',
        'setting'   => 'vw_newspaper_grid_comments_icon',
        'type'      => 'icon'
    )));

    $wp_customize->add_setting( 'vw_newspaper_grid_comments',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_grid_comments',array(
        'label' => esc_html__( 'Show / Hide Comments','vw-newspaper' ),
        'section' => 'vw_newspaper_grid_layout_settings'
    )));

    $wp_customize->add_setting( 'vw_newspaper_grid_image_hide_show',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_grid_image_hide_show', array(
        'label' => esc_html__( 'Show / Hide Featured Image','vw-newspaper' ),
        'section' => 'vw_newspaper_grid_layout_settings'
    )));

    $wp_customize->add_setting('vw_newspaper_grid_post_meta_field_separator',array(
        'default'=> '|',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_grid_post_meta_field_separator',array(
        'label' => __('Add Meta Separator','vw-newspaper'),
        'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','vw-newspaper'),
        'section'=> 'vw_newspaper_grid_layout_settings',
        'type'=> 'text'
    )); 

    $wp_customize->add_setting('vw_newspaper_grid_button_text',array(
        'default'=> esc_html__('Read More','vw-newspaper'),
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_grid_button_text',array(
        'label' => esc_html__('Add Button Text','vw-newspaper'),
        'input_attrs' => array(
        'placeholder' => esc_html__( 'Read More', 'vw-newspaper' ),
      ),
        'section'=> 'vw_newspaper_grid_layout_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_grid_excerpt_suffix',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_grid_excerpt_suffix',array(
        'label' => __('Add Excerpt Suffix','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '[...]', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_grid_layout_settings',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_grid_excerpt_settings',array(
        'default' => 'Excerpt',
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_grid_excerpt_settings',array(
        'type' => 'select',
        'label' => esc_html__('Grid Post Content','vw-newspaper'),
        'section' => 'vw_newspaper_grid_layout_settings',
        'choices' => array(
            'Content' => esc_html__('Content','vw-newspaper'),
            'Excerpt' => esc_html__('Excerpt','vw-newspaper'),
            'No Content' => esc_html__('No Content','vw-newspaper')
        ),
    ) );

    $wp_customize->add_setting( 'vw_newspaper_grid_featured_image_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_grid_featured_image_border_radius', array(
        'label'       => esc_html__( 'Grid Featured Image Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_grid_layout_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting( 'vw_newspaper_grid_featured_image_box_shadow', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_grid_featured_image_box_shadow', array(
        'label'       => esc_html__( 'Grid Featured Image Box Shadow','vw-newspaper' ),
        'section'     => 'vw_newspaper_grid_layout_settings',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    // other settings
    $OtherParentPanel = new VW_Newspaper_WP_Customize_Panel( $wp_customize, 'vw_newspaper_other_panel_id', array(
        'title' => __( 'Others Settings', 'vw-newspaper' ),
        'panel' => 'vw_newspaper_panel_id',
    ));

    $wp_customize->add_panel( $OtherParentPanel );

	$wp_customize->add_section( 'vw_newspaper_left_right', array(
    	'title'      => esc_html__( 'General Settings', 'vw-newspaper' ),
		'panel' => 'vw_newspaper_other_panel_id'
	) );

    // Header Background color
    $wp_customize->add_setting( 'vw_newspaper_header_first_color', array(
        'default' => '#f8b615',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vw_newspaper_header_first_color', array(
        'label' => __('Header First Color Option', 'vw-newspaper'),
        'section' => 'header_image',
        'settings' => 'vw_newspaper_header_first_color',
    )));

    $wp_customize->add_setting( 'vw_newspaper_header_second_color', array(
        'default' => '#fe750f',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vw_newspaper_header_second_color', array(
        'label' => __('Header Second Color Option', 'vw-newspaper'),
        'section' => 'header_image',
        'settings' => 'vw_newspaper_header_second_color',
    ))); 

    $wp_customize->add_setting('vw_newspaper_header_img_position',array(
      'default' => 'center top',
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_header_img_position',array(
        'type' => 'select',
        'label' => __('Header Image Position','vw-newspaper'),
        'section' => 'header_image',
        'choices'   => array(
            'left top'      => esc_html__( 'Top Left', 'vw-newspaper' ),
            'center top'   => esc_html__( 'Top', 'vw-newspaper' ),
            'right top'   => esc_html__( 'Top Right', 'vw-newspaper' ),
            'left center'   => esc_html__( 'Left', 'vw-newspaper' ),
            'center center'   => esc_html__( 'Center', 'vw-newspaper' ),
            'right center'   => esc_html__( 'Right', 'vw-newspaper' ),
            'left bottom'   => esc_html__( 'Bottom Left', 'vw-newspaper' ),
            'center bottom'   => esc_html__( 'Bottom', 'vw-newspaper' ),
            'right bottom'   => esc_html__( 'Bottom Right', 'vw-newspaper' ),
        ),
    ));

	$wp_customize->add_setting('vw_newspaper_width_option',array(
        'default' => 'Full Width',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
	));
	$wp_customize->add_control(new VW_Newspaper_Image_Radio_Control($wp_customize, 'vw_newspaper_width_option', array(
        'type' => 'select',
        'label' => __('Width Layouts','vw-newspaper'),
        'description' => __('Here you can change the width layout of Website.','vw-newspaper'),
        'section' => 'vw_newspaper_left_right',
        'choices' => array(
            'Full Width' => esc_url(get_template_directory_uri()).'/images/full-width.png',
            'Wide Width' => esc_url(get_template_directory_uri()).'/images/wide-width.png',
            'Boxed' => esc_url(get_template_directory_uri()).'/images/boxed-width.png',
    ))));

	$wp_customize->add_setting('vw_newspaper_page_layout',array(
        'default' => 'One Column',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
	));
	$wp_customize->add_control('vw_newspaper_page_layout',array(
        'type' => 'select',
        'label' => __('Page Sidebar Layout','vw-newspaper'),
        'description' => __('Here you can change the sidebar layout for pages. ','vw-newspaper'),
        'section' => 'vw_newspaper_left_right',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-newspaper'),
            'Right Sidebar' => __('Right Sidebar','vw-newspaper'),
            'One Column' => __('One Column','vw-newspaper')
        ),
	) );

    $wp_customize->add_setting( 'vw_newspaper_single_page_breadcrumb',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_single_page_breadcrumb',array(
        'label' => esc_html__( 'Show / Hide Page Breadcrumb','vw-newspaper' ),
        'section' => 'vw_newspaper_left_right'
    )));

    $wp_customize->add_setting('vw_newspaper_bradcrumbs_alignment',array(
        'default' => 'Left',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_bradcrumbs_alignment',array(
        'type' => 'select',
        'label' => __('Breadcrumbs Alignment','vw-newspaper'),
        'section' => 'vw_newspaper_left_right',
        'choices' => array(
            'Left' => __('Left','vw-newspaper'),
            'Right' => __('Right','vw-newspaper'),
            'Center' => __('Center','vw-newspaper'),
        ),
    ) );

    //Wow Animation
    $wp_customize->add_setting( 'vw_newspaper_animation',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_animation',array(
        'label' => esc_html__( 'Show / Hide Animations','vw-newspaper' ),
        'description' => __('Here you can disable overall site animation effect','vw-newspaper'),
        'section' => 'vw_newspaper_left_right'
    )));

	//Pre-Loader
	$wp_customize->add_setting( 'vw_newspaper_loader_enable',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_loader_enable',array(
        'label' => esc_html__( 'Show / Hide Pre-Loader','vw-newspaper' ),
        'section' => 'vw_newspaper_left_right'
    )));

	$wp_customize->add_setting('vw_newspaper_preloader_bg_color', array(
        'default'           => '#fb9812',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_preloader_bg_color', array(
        'label'    => __('Pre-Loader Background Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_left_right',
    )));

    $wp_customize->add_setting('vw_newspaper_preloader_border_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_preloader_border_color', array(
        'label'    => __('Pre-Loader Border Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_left_right',
    )));

    $wp_customize->add_setting('vw_newspaper_preloader_bg_img',array(
        'default'   => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'vw_newspaper_preloader_bg_img',array(
        'label' => __('Preloader Background Image','vw-newspaper'),
        'section' => 'vw_newspaper_left_right'
    )));

    $wp_customize->add_setting( 'vw_newspaper_sticky_sidebar',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_sticky_sidebar',array(
      'label' => esc_html__( 'Show / Hide Sticky Sidebar','vw-newspaper' ),
      'section' => 'vw_newspaper_left_right'
    )));

    //404 Page Setting
	$wp_customize->add_section('vw_newspaper_404_page',array(
		'title'	=> __('404 Page Settings','vw-newspaper'),
		'panel' => 'vw_newspaper_other_panel_id',
	));	

	$wp_customize->add_setting('vw_newspaper_404_page_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_newspaper_404_page_title',array(
		'label'	=> __('Add Title','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( '404 Not Found', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_404_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_newspaper_404_page_content',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('vw_newspaper_404_page_content',array(
		'label'	=> __('Add Text','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( 'Looks like you have taken a wrong turn, Dont worry, it happens to the best of us.', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_404_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_newspaper_404_page_button_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_newspaper_404_page_button_text',array(
		'label'	=> __('Add Button Text','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( 'Return to the home page', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_404_page',
		'type'=> 'text'
	));

    //No Result Page Setting
    $wp_customize->add_section('vw_newspaper_no_results_page',array(
        'title' => __('No Results Page Settings','vw-newspaper'),
        'panel' => 'vw_newspaper_other_panel_id',
    )); 

    $wp_customize->add_setting('vw_newspaper_no_results_page_title',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('vw_newspaper_no_results_page_title',array(
        'label' => __('Add Title','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'Nothing Found', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_no_results_page',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_no_results_page_content',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('vw_newspaper_no_results_page_content',array(
        'label' => __('Add Text','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_no_results_page',
        'type'=> 'text'
    ));

	//Social Icon Setting
	$wp_customize->add_section('vw_newspaper_social_icon_settings',array(
		'title'	=> __('Social Icons Settings','vw-newspaper'),
		'panel' => 'vw_newspaper_other_panel_id',
	));	

	$wp_customize->add_setting('vw_newspaper_social_icon_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_newspaper_social_icon_font_size',array(
		'label'	=> __('Icon Font Size','vw-newspaper'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_newspaper_social_icon_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_newspaper_social_icon_padding',array(
		'label'	=> __('Icon Padding','vw-newspaper'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_newspaper_social_icon_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_newspaper_social_icon_width',array(
		'label'	=> __('Icon Width','vw-newspaper'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('vw_newspaper_social_icon_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('vw_newspaper_social_icon_height',array(
		'label'	=> __('Icon Height','vw-newspaper'),
		'description'	=> __('Enter a value in pixels. Example:20px','vw-newspaper'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
		'section'=> 'vw_newspaper_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'vw_newspaper_social_icon_border_radius', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
	) );
	$wp_customize->add_control( 'vw_newspaper_social_icon_border_radius', array(
		'label'       => esc_html__( 'Icon Border Radius','vw-newspaper' ),
		'section'     => 'vw_newspaper_social_icon_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Responsive Media Settings
	$wp_customize->add_section('vw_newspaper_responsive_media',array(
		'title'	=> __('Responsive Media','vw-newspaper'),
		'panel' => 'vw_newspaper_other_panel_id',
	));

    $wp_customize->add_setting( 'vw_newspaper_stickyheader_hide_show',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_stickyheader_hide_show',array(
      'label' => esc_html__( 'Show / Hide Sticky Header','vw-newspaper' ),
      'section' => 'vw_newspaper_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_newspaper_sidebar_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_sidebar_hide_show',array(
      'label' => esc_html__( 'Show / Hide Sidebar','vw-newspaper' ),
      'section' => 'vw_newspaper_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_newspaper_responsive_preloader_hide',array(
        'default' => false,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_responsive_preloader_hide',array(
        'label' => esc_html__( 'Show / Hide Preloader','vw-newspaper' ),
        'section' => 'vw_newspaper_responsive_media'
    )));

    $wp_customize->add_setting( 'vw_newspaper_resp_scroll_top_hide_show',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ));  
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_resp_scroll_top_hide_show',array(
      'label' => esc_html__( 'Show / Hide Scroll To Top','vw-newspaper' ),
      'section' => 'vw_newspaper_responsive_media'
    )));

    $wp_customize->add_setting('vw_newspaper_resp_menu_toggle_btn_bg_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'vw_newspaper_resp_menu_toggle_btn_bg_color', array(
        'label'    => __('Toggle Button Bg Color', 'vw-newspaper'),
        'section'  => 'vw_newspaper_responsive_media',
    )));

    $wp_customize->add_setting('vw_newspaper_res_open_menu_icon',array(
		'default'	=> 'fas fa-bars',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_res_open_menu_icon',array(
		'label'	=> __('Add Open Menu Icon','vw-newspaper'),
		'transport' => 'refresh',
		'section'	=> 'vw_newspaper_responsive_media',
		'setting'	=> 'vw_newspaper_res_open_menu_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('vw_newspaper_res_close_menu_icon',array(
		'default'	=> 'fas fa-times',
		'sanitize_callback'	=> 'sanitize_text_field'
	));	
	$wp_customize->add_control(new VW_Newspaper_Fontawesome_Icon_Chooser(
        $wp_customize,'vw_newspaper_res_close_menu_icon',array(
		'label'	=> __('Add Close Menu Icon','vw-newspaper'),
		'transport' => 'refresh',
		'section'	=> 'vw_newspaper_responsive_media',
		'setting'	=> 'vw_newspaper_res_close_menu_icon',
		'type'		=> 'icon'
	)));

	
    //Woocommerce settings
    $wp_customize->add_section('vw_newspaper_woocommerce_section', array(
        'title'    => __('WooCommerce Layout', 'vw-newspaper'),
        'priority' => null,
        'panel'    => 'woocommerce',
    ));

    //Shop Page Featured Image
    $wp_customize->add_setting( 'vw_newspaper_shop_featured_image_border_radius', array(
        'default'              => '0',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_shop_featured_image_border_radius', array(
        'label'       => esc_html__( 'Shop Page Featured Image Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_woocommerce_section',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial( 'vw_newspaper_woocommerce_shop_page_sidebar', array( 'selector' => '.post-type-archive-product .sidebar', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_woocommerce_shop_page_sidebar', ) );

    //Woocommerce Shop Page Sidebar
    $wp_customize->add_setting( 'vw_newspaper_woocommerce_shop_page_sidebar',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_woocommerce_shop_page_sidebar',array(
        'label' => esc_html__( 'Show / Hide Shop Page Sidebar','vw-newspaper' ),
        'section' => 'vw_newspaper_woocommerce_section'
    )));

    $wp_customize->add_setting('vw_newspaper_shop_page_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_shop_page_layout',array(
        'type' => 'select',
        'label' => __('Shop Page Sidebar Layout','vw-newspaper'),
        'section' => 'vw_newspaper_woocommerce_section',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-newspaper'),
            'Right Sidebar' => __('Right Sidebar','vw-newspaper'),
        ),
    ) );

    //Selective Refresh
    $wp_customize->selective_refresh->add_partial( 'vw_newspaper_woocommerce_single_product_page_sidebar', array( 'selector' => '.single-product .sidebar', 
        'render_callback' => 'vw_newspaper_customize_partial_vw_newspaper_woocommerce_single_product_page_sidebar', ) );

    //Woocommerce Single Product page Sidebar
    $wp_customize->add_setting( 'vw_newspaper_woocommerce_single_product_page_sidebar',array(
        'default' => 0,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_woocommerce_single_product_page_sidebar',array(
        'label' => esc_html__( 'Show / Hide Single Product Sidebar','vw-newspaper' ),
        'section' => 'vw_newspaper_woocommerce_section'
    )));

    $wp_customize->add_setting('vw_newspaper_single_product_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_single_product_layout',array(
        'type' => 'select',
        'label' => __('Single Product Sidebar Layout','vw-newspaper'),
        'section' => 'vw_newspaper_woocommerce_section',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','vw-newspaper'),
            'Right Sidebar' => __('Right Sidebar','vw-newspaper'),
        ),
    ) );

    //Products per page
    $wp_customize->add_setting('vw_newspaper_products_per_page',array(
        'default'=> '9',
        'sanitize_callback' => 'vw_newspaper_sanitize_float'
    ));
    $wp_customize->add_control('vw_newspaper_products_per_page',array(
        'label' => __('Products Per Page','vw-newspaper'),
        'description' => __('Display on shop page','vw-newspaper'),
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 0,
            'max'              => 50,
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'number',
    ));

    //Products per row
    $wp_customize->add_setting('vw_newspaper_products_per_row',array(
        'default'=> '3',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_products_per_row',array(
        'label' => __('Products Per Row','vw-newspaper'),
        'description' => __('Display on shop page','vw-newspaper'),
        'choices' => array(
            '2' => '2',
            '3' => '3',
            '4' => '4',
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'select',
    ));

    //Products padding
    $wp_customize->add_setting('vw_newspaper_products_padding_top_bottom',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_products_padding_top_bottom',array(
        'label' => __('Products Padding Top Bottom','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_products_padding_left_right',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_products_padding_left_right',array(
        'label' => __('Products Padding Left Right','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'text'
    ));

    //Products box shadow
    $wp_customize->add_setting( 'vw_newspaper_products_box_shadow', array(
        'default'              => '',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_products_box_shadow', array(
        'label'       => esc_html__( 'Products Box Shadow','vw-newspaper' ),
        'section'     => 'vw_newspaper_woocommerce_section',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    //Products border radius
    $wp_customize->add_setting( 'vw_newspaper_products_border_radius', array(
        'default'              => '',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_products_border_radius', array(
        'label'       => esc_html__( 'Products Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_woocommerce_section',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_products_btn_padding_top_bottom',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_products_btn_padding_top_bottom',array(
        'label' => __('Products Button Padding Top Bottom','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'text'
    ));

    $wp_customize->add_setting('vw_newspaper_products_btn_padding_left_right',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_products_btn_padding_left_right',array(
        'label' => __('Products Button Padding Left Right','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'text'
    ));

    $wp_customize->add_setting( 'vw_newspaper_products_button_border_radius', array(
        'default'              => 0,
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_products_button_border_radius', array(
        'label'       => esc_html__( 'Products Button Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_woocommerce_section',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    //Products Sale Badge
    $wp_customize->add_setting('vw_newspaper_woocommerce_sale_position',array(
        'default' => 'right',
        'sanitize_callback' => 'vw_newspaper_sanitize_choices'
    ));
    $wp_customize->add_control('vw_newspaper_woocommerce_sale_position',array(
        'type' => 'select',
        'label' => __('Sale Badge Position','vw-newspaper'),
        'section' => 'vw_newspaper_woocommerce_section',
        'choices' => array(
            'left' => __('Left','vw-newspaper'),
            'right' => __('Right','vw-newspaper'),
        ),
    ) );

    $wp_customize->add_setting('vw_newspaper_woocommerce_sale_font_size',array(
        'default'=> '',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('vw_newspaper_woocommerce_sale_font_size',array(
        'label' => __('Sale Font Size','vw-newspaper'),
        'description'   => __('Enter a value in pixels. Example:20px','vw-newspaper'),
        'input_attrs' => array(
            'placeholder' => __( '10px', 'vw-newspaper' ),
        ),
        'section'=> 'vw_newspaper_woocommerce_section',
        'type'=> 'text'
    ));

    $wp_customize->add_setting( 'vw_newspaper_woocommerce_sale_border_radius', array(
        'default'              => '100',
        'transport'            => 'refresh',
        'sanitize_callback'    => 'vw_newspaper_sanitize_number_range'
    ) );
    $wp_customize->add_control( 'vw_newspaper_woocommerce_sale_border_radius', array(
        'label'       => esc_html__( 'Sale Border Radius','vw-newspaper' ),
        'section'     => 'vw_newspaper_woocommerce_section',
        'type'        => 'range',
        'input_attrs' => array(
            'step'             => 1,
            'min'              => 1,
            'max'              => 50,
        ),
    ) );

    // Related Product
    $wp_customize->add_setting( 'vw_newspaper_related_product_show_hide',array(
        'default' => 1,
        'transport' => 'refresh',
        'sanitize_callback' => 'vw_newspaper_switch_sanitization'
    ) );
    $wp_customize->add_control( new VW_Newspaper_Toggle_Switch_Custom_Control( $wp_customize, 'vw_newspaper_related_product_show_hide',array(
        'label' => esc_html__( 'Show / Hide Related product','vw-newspaper' ),
        'section' => 'vw_newspaper_woocommerce_section'
    ))); 

    // Has to be at the top
	$wp_customize->register_panel_type( 'VW_Newspaper_WP_Customize_Panel' );
	$wp_customize->register_section_type( 'VW_Newspaper_WP_Customize_Section' );
}

add_action( 'customize_register', 'vw_newspaper_customize_register' );

load_template( trailingslashit( get_template_directory() ) . '/inc/logo/logo-resizer.php' );

if ( class_exists( 'WP_Customize_Panel' ) ) {
    class VW_Newspaper_WP_Customize_Panel extends WP_Customize_Panel {
        public $panel;
        public $type = 'vw_newspaper_panel';
        public function json() {

          $array = wp_array_slice_assoc( (array) $this, array( 'id', 'description', 'priority', 'type', 'panel', ) );
          $array['title'] = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
          $array['content'] = $this->get_content();
          $array['active'] = $this->active();
          $array['instanceNumber'] = $this->instance_number;
          return $array;
        }
    }
}

if ( class_exists( 'WP_Customize_Section' ) ) {
    class VW_Newspaper_WP_Customize_Section extends WP_Customize_Section {
        public $section;
        public $type = 'vw_newspaper_section';
        public function json() {

          $array = wp_array_slice_assoc( (array) $this, array( 'id', 'description', 'priority', 'panel', 'type', 'description_hidden', 'section', ) );
          $array['title'] = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
          $array['content'] = $this->get_content();
          $array['active'] = $this->active();
          $array['instanceNumber'] = $this->instance_number;

          if ( $this->panel ) {
            $array['customizeAction'] = sprintf( 'Customizing &#9656; %s', esc_html( $this->manager->get_panel( $this->panel )->title ) );
          } else {
            $array['customizeAction'] = 'Customizing';
          }
          return $array;
        }
    }
}

// Enqueue our scripts and styles
function vw_newspaper_customize_controls_scripts() {
  wp_enqueue_script( 'customizer-controls', get_theme_file_uri( '/js/customizer-controls.js' ), array(), '1.0', true );
}
add_action( 'customize_controls_enqueue_scripts', 'vw_newspaper_customize_controls_scripts' );

/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class VW_Newspaper_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	 */
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/inc/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'VW_Newspaper_Customize_Section_Pro' );

		// Register sections.
		$manager->add_section(new VW_Newspaper_Customize_Section_Pro($manager,'vw_newspaper_upgrade_pro_link',array(
			'priority'   => 1,
			'title'    => esc_html__( 'VW Newspaper Pro', 'vw-newspaper' ),
			'pro_text' => esc_html__( 'Upgrade Pro', 'vw-newspaper' ),
			'pro_url'  => esc_url('https://www.vwthemes.com/products/newspaper-wordpress-theme'),
		)));
	
		// Register sections.
		$manager->add_section(new VW_Newspaper_Customize_Section_Pro($manager,'vw_newspaper_get_started_link',array(
			'priority'   => 1,
			'title'    => esc_html__( 'Documentation', 'vw-newspaper' ),
			'pro_text' => esc_html__( 'Docs', 'vw-newspaper' ),
			'pro_url'  => esc_url('https://preview.vwthemesdemo.com/docs/free-vw-newspaper/')
		)));

        $manager->add_section(new VW_Newspaper_Customize_Section_Pro($manager,'vw_newspaper_get_bundle_link',array(
            'priority'   => 1,
            'title'    => esc_html__( '250+ Themes Bundle at $99', 'vw-newspaper' ),
            'pro_text' => esc_html__( 'Get Bundle', 'vw-newspaper' ),
            'pro_url'  => esc_url('https://www.vwthemes.com/products/wp-theme-bundle')
        )));
	}
	

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script( 'vw-newspaper-customize-controls', trailingslashit( esc_url(get_template_directory_uri()) ) . '/js/customize-controls.js', array( 'customize-controls' ) );

		wp_enqueue_style( 'vw-newspaper-customize-controls', trailingslashit( esc_url(get_template_directory_uri()) ) . '/css/customize-controls.css' );
	}
}

// Doing this customizer thang!
VW_Newspaper_Customize::get_instance();