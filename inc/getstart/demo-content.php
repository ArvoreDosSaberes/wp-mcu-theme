<div class="theme-offer">
	<?php 
        // Check if the demo import has been completed
        $vw_newspaper_demo_import_completed = get_option('vw_newspaper_demo_import_completed', false);

        // If the demo import is completed, display the "View Site" button
        if ($vw_newspaper_demo_import_completed) {
        echo '<p class="notice-text">' . esc_html__('Your demo import has been completed successfully.', 'vw-newspaper') . '</p>';
        echo '<span><a href="' . esc_url(home_url()) . '" class="button button-primary site-btn" target="_blank">' . esc_html__('View Site', 'vw-newspaper') . '</a></span>';
        }

		//POST and update the customizer and other related data
        if (isset($_POST['submit'])) {

            // ------- Create Nav Menu --------
            $vw_newspaper_menuname = 'Main Menus';
            $vw_newspaper_bpmenulocation = 'primary';
            $vw_newspaper_menu_exists = wp_get_nav_menu_object($vw_newspaper_menuname);

            if (!$vw_newspaper_menu_exists) {
                $vw_newspaper_menu_id = wp_create_nav_menu($vw_newspaper_menuname);

                // Create Home Page
                $vw_newspaper_home_title = 'Home';
                $vw_newspaper_home = array(
                    'post_type' => 'page',
                    'post_title' => $vw_newspaper_home_title,
                    'post_content' => '',
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_slug' => 'home'
                );
                $vw_newspaper_home_id = wp_insert_post($vw_newspaper_home);
                // Assign Home Page Template
                add_post_meta($vw_newspaper_home_id, '_wp_page_template', 'page-template/custom-home-page.php');
                // Update options to set Home Page as the front page
                update_option('page_on_front', $vw_newspaper_home_id);
                update_option('show_on_front', 'page');
                // Add Home Page to Menu
                wp_update_nav_menu_item($vw_newspaper_menu_id, 0, array(
                    'menu-item-title' => __('Home', 'vw-newspaper'),
                    'menu-item-classes' => 'home',
                    'menu-item-url' => home_url('/'),
                    'menu-item-status' => 'publish',
                    'menu-item-object-id' => $vw_newspaper_home_id,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type'
                ));

                // Create Pages Page with Dummy Content
                $vw_newspaper_pages_title = 'Pages';
                $vw_newspaper_pages_content = '
                <p>Explore all the pages we have on our website. Find information about our services, company, and more.</p>

                 Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                  All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
                $vw_newspaper_pages = array(
                    'post_type' => 'page',
                    'post_title' => $vw_newspaper_pages_title,
                    'post_content' => $vw_newspaper_pages_content,
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_slug' => 'pages'
                );
                $vw_newspaper_pages_id = wp_insert_post($vw_newspaper_pages);
                // Add Pages Page to Menu
                wp_update_nav_menu_item($vw_newspaper_menu_id, 0, array(
                    'menu-item-title' => __('Pages', 'vw-newspaper'),
                    'menu-item-classes' => 'pages',
                    'menu-item-url' => home_url('/pages/'),
                    'menu-item-status' => 'publish',
                    'menu-item-object-id' => $vw_newspaper_pages_id,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type'
                ));

                // Create About Us Page with Dummy Content
                $vw_newspaper_about_title = 'About Us';
                $vw_newspaper_about_content = 'GIRL FASHION LIFESTYLE...<br>

                         Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                            There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text.<br> 

                            All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
                $vw_newspaper_about = array(
                    'post_type' => 'page',
                    'post_title' => $vw_newspaper_about_title,
                    'post_content' => $vw_newspaper_about_content,
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_slug' => 'about-us'
                );
                $vw_newspaper_about_id = wp_insert_post($vw_newspaper_about);
                // Add About Us Page to Menu
                wp_update_nav_menu_item($vw_newspaper_menu_id, 0, array(
                    'menu-item-title' => __('About Us', 'vw-newspaper'),
                    'menu-item-classes' => 'about-us',
                    'menu-item-url' => home_url('/about-us/'),
                    'menu-item-status' => 'publish',
                    'menu-item-object-id' => $vw_newspaper_about_id,
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type'
                ));

                // Set the menu location if it's not already set
                if (!has_nav_menu($vw_newspaper_bpmenulocation)) {
                    $locations = get_theme_mod('nav_menu_locations'); // Use 'nav_menu_locations' to get locations array
                    if (empty($locations)) {
                        $locations = array();
                    }
                    $locations[$vw_newspaper_bpmenulocation] = $vw_newspaper_menu_id;
                    set_theme_mod('nav_menu_locations', $locations);
                }               
        }

         
            // Set the demo import completion flag
    		update_option('vw_newspaper_demo_import_completed', true);
    		// Display success message and "View Site" button
    		echo '<p class="notice-text">' . esc_html__('Your demo import has been completed successfully.', 'vw-newspaper') . '</p>';
    		echo '<span><a href="' . esc_url(home_url()) . '" class="button button-primary site-btn" target="_blank">' . esc_html__('View Site', 'vw-newspaper') . '</a></span>';
            //end 
           

            //Category Settings //
            set_theme_mod( 'vw_newspaper_headline_title', 'LOREM IPSUM');
            set_theme_mod( 'vw_newspaper_headline_category', 'category1');
 
            // Define post category names and post titles
            $vw_newspaper_category_names = array('category1', 'category2');
            $vw_newspaper_title_array = array(
                array("Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing"),
                array("Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing")
            );

            foreach ($vw_newspaper_category_names as $vw_newspaper_index => $vw_newspaper_category_name) {
                // Create or retrieve the post category term ID
                $vw_newspaper_term = term_exists($vw_newspaper_category_name, 'category');
                if ($vw_newspaper_term === 0 || $vw_newspaper_term === null) {
                    // If the term does not exist, create it
                    $vw_newspaper_term = wp_insert_term($vw_newspaper_category_name, 'category');
                }
                if (is_wp_error($vw_newspaper_term)) {
                    error_log('Error creating category: ' . $vw_newspaper_term->get_error_message());
                    continue; // Skip to the next iteration if category creation fails
                }

                for ($vw_newspaper_i = 0; $vw_newspaper_i < 4; $vw_newspaper_i++) {
                    // Create post content
                    $vw_newspaper_title = $vw_newspaper_title_array[$vw_newspaper_index][$vw_newspaper_i];
                    $vw_newspaper_content = 'Te Obtinuit ut adepto satis somno aliisque deliciae.';

                    // Create post post object
                    $vw_newspaper_my_post = array(
                        'post_title'    => wp_strip_all_tags($vw_newspaper_title),
                        'post_content'  => $vw_newspaper_content,
                        'post_status'   => 'publish',
                        'post_type'     => 'post', // Post type set to 'post'
                    );

                    // Insert the post into the database
                    $vw_newspaper_post_id = wp_insert_post($vw_newspaper_my_post);

                    update_post_meta($vw_newspaper_post_id, 'vw_newspaper_expertise', "OUR EXPERTISE");

                    if (is_wp_error($vw_newspaper_post_id)) {
                        error_log('Error creating post: ' . $vw_newspaper_post_id->get_error_message());
                        continue; // Skip to the next post if creation fails
                    }

                    // Assign the category to the post
                    wp_set_post_categories($vw_newspaper_post_id, array((int)$vw_newspaper_term['term_id']));

                    // Handle the featured image using media_sideload_image
                    $vw_newspaper_image_url = get_template_directory_uri() . '/images/headline-img' . ($vw_newspaper_i + 1) . '.png';
                    $vw_newspaper_image_id = media_sideload_image($vw_newspaper_image_url, $vw_newspaper_post_id, null, 'id');

                    if (is_wp_error($vw_newspaper_image_id)) {
                        error_log('Error downloading image: ' . $vw_newspaper_image_id->get_error_message());
                        continue; // Skip to the next post if image download fails
                    }
                    // Assign featured image to post
                    set_post_thumbnail($vw_newspaper_post_id, $vw_newspaper_image_id);
                }
            } 

            //Category2 Settings //
            set_theme_mod( 'vw_newspaper_category', 'Postcategory1');
 
            // Define post category names and post titles
            $vw_newspaper_category_names = array('Postcategory1', 'Postcategory2');
            $vw_newspaper_title_array = array(
                array("Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing"),
                array("Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing", "Lorem Ipsum is simply dummy text of the printing")
            );

            foreach ($vw_newspaper_category_names as $vw_newspaper_index => $vw_newspaper_category_name) {
                // Create or retrieve the post category term ID
                $vw_newspaper_term = term_exists($vw_newspaper_category_name, 'category');
                if ($vw_newspaper_term === 0 || $vw_newspaper_term === null) {
                    // If the term does not exist, create it
                    $vw_newspaper_term = wp_insert_term($vw_newspaper_category_name, 'category');
                }
                if (is_wp_error($vw_newspaper_term)) {
                    error_log('Error creating category: ' . $vw_newspaper_term->get_error_message());
                    continue; // Skip to the next iteration if category creation fails
                }

                for ($vw_newspaper_i = 0; $vw_newspaper_i < 4; $vw_newspaper_i++) {
                    // Create post content
                    $vw_newspaper_title = $vw_newspaper_title_array[$vw_newspaper_index][$vw_newspaper_i];
                    $vw_newspaper_content = ' Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book.';

                    // Create post post object
                    $vw_newspaper_my_post = array(
                        'post_title'    => wp_strip_all_tags($vw_newspaper_title),
                        'post_content'  => $vw_newspaper_content,
                        'post_status'   => 'publish',
                        'post_type'     => 'post', // Post type set to 'post'
                    );

                    // Insert the post into the database
                    $vw_newspaper_post_id = wp_insert_post($vw_newspaper_my_post);

                    if (is_wp_error($vw_newspaper_post_id)) {
                        error_log('Error creating post: ' . $vw_newspaper_post_id->get_error_message());
                        continue; // Skip to the next post if creation fails
                    }

                    // Assign the category to the post
                    wp_set_post_categories($vw_newspaper_post_id, array((int)$vw_newspaper_term['term_id']));

                    // Handle the featured image using media_sideload_image
                    $vw_newspaper_image_url = get_template_directory_uri() . '/images/post-img' . ($vw_newspaper_i + 1) . '.png';
                    $vw_newspaper_image_id = media_sideload_image($vw_newspaper_image_url, $vw_newspaper_post_id, null, 'id');

                    if (is_wp_error($vw_newspaper_image_id)) {
                        error_log('Error downloading image: ' . $vw_newspaper_image_id->get_error_message());
                        continue; // Skip to the next post if image download fails
                    }
                    // Assign featured image to post
                    set_post_thumbnail($vw_newspaper_post_id, $vw_newspaper_image_id);
                }
            } 


            //Copyright Text
            set_theme_mod( 'vw_newspaper_footer_text', 'By VWThemes' );  
     
        }
    ?>


    <p><?php esc_html_e('Please back up your website if it’s already live with data. This importer will overwrite your existing settings with the new customizer values for VW Newspaper', 'vw-newspaper'); ?></p>
    <form action="<?php echo esc_url(home_url()); ?>/wp-admin/themes.php?page=vw_newspaper_guide" method="POST" onsubmit="return validate(this);">
        <?php if (!get_option('vw_newspaper_demo_import_completed')) : ?>
            <input class="run-import" type="submit" name="submit" value="<?php esc_attr_e('Run Importer', 'vw-newspaper'); ?>" class="button button-primary button-large">
        <?php endif; ?>
        <div id="spinner" style="display:none;">         
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/spinner.png" alt="" />
        </div>
    </form>
    <script type="text/javascript">
        function validate(form) {
            if (confirm("Do you really want to import the theme demo content?")) {
                // Show the spinner
                document.getElementById('spinner').style.display = 'block';
                // Allow the form to be submitted
                return true;
            } 
            else {
                return false;
            }
        }
    </script>
</div>

