<?php 

// Register Custom Navigation Walker
require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';
require_once get_template_directory() . '/customs/ds_carousel.php';
require_once get_template_directory() . '/customs/ConsultationModal.php';

class Footer_Walker extends Walker_Nav_Menu {
    public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $output .= '<li class="mb-2">';
        
        $attributes  = ! empty($item->attr_title) ? ' title="'  . esc_attr($item->attr_title) .'"' : '';
        $attributes .= ! empty($item->target)     ? ' target="' . esc_attr($item->target) .'"' : '';
        $attributes .= ! empty($item->xfn)        ? ' rel="'    . esc_attr($item->xfn) .'"' : '';
        $attributes .= ! empty($item->url)        ? ' href="'   . esc_url($item->url) .'"' : '';
        $attributes .= ' class="text-white text-decoration-none"';
        
        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}


class elderTemplate {
    
    public function __construct()
    {
        add_action('after_setup_theme', array($this, 'register_my_menu'));
        add_action('widgets_init', array($this, 'golden_years_footer_widgets'));
        add_action('init', array($this,'create_services_post_type'));
        add_action('init', array($this, 'create_service_categories'), 0);
        //add_action('init',array($this, 'create_teams_post_type'),0);
        //add_action('init', array($this, 'create_faq_post_type'));
        //add_action('init', array($this,'create_services_testimony_type'));
        add_action('init', array($this, 'create_faq_categories'), 0);
        add_action('ds_carousel',array($this,'ds_carousel'));
        add_action('ds_modal', array($this,'ds_modal'));
        add_shortcode('driven_by_care_australia_teams', array($this,'teams'));
        wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true);
    
        // Add theme support for Elementor
        
        add_action('after_setup_theme', array($this,'my_theme_add_elementor_support'));
        //add_action('elementor/theme/register_locations', array($this, 'register_elementor_locations'));
        add_action('wp_enqueue_scripts', array($this,'my_theme_elementor_styles'));
        
        //theme option
        add_action( 'admin_init', array($this,'my_theme_register_settings'));
        add_action( 'admin_menu', array($this, 'my_theme_add_menu' ));
        //thumbnail
        add_theme_support( 'post-thumbnails' );

    }

    public function register_elementor_locations($elementor_theme_manager) {
            $elementor_theme_manager->register_location('header');
            $elementor_theme_manager->register_location('footer');
            $elementor_theme_manager->register_location('single');
            $elementor_theme_manager->register_location('archive');
    }


    public function my_theme_elementor_styles() {
        wp_enqueue_style('my-theme-elementor', get_stylesheet_directory_uri() . '/elementor.css');
    }

    public function my_theme_add_elementor_support() {
            add_theme_support('elementor');
    }
    
    public function ds_carousel(){
        global $post;
        $carousel = new Carousel('90vh');
        $templateUrl = get_stylesheet_directory_uri();

        $ID = $post->ID;

        $url = get_the_post_thumbnail_url( $ID,'full');
        // Slide 1
        $carousel->addSlide(new CarouselSlide([
            'title' => get_the_title(),
            'description' => get_the_content(),
            'buttonText' => 'Professional Care Service',
            'buttonLink' => '#services',
            'imageUrl' => $url, //$templateUrl . '/images/slide-1.jpg',
            'logoUrl' => $templateUrl . '/images/professional.png',
            'backgroundColor' => 'rgba(72, 101, 160, 0.95)',
            'isActive' => true
        ]));
        // Output the carousel
         echo $carousel->render();

    }

    public function ds_modal(){
        $modal = new ConsultationModal([
            'id' => 'consultationModal',
            'title' => 'Get Free Quote',
            'backgroundStyle' => 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)',
            'contactFormShortcode' => "973e563", // Can be full shortcode or just CF7 ID
            'size' => 'lg', // Optional size
            'extraClasses' => 'custom-modal-class' // Optional additional classes
        ]);
        echo $modal->render();
    }

    public function register_my_menu() {
        register_nav_menu('primary', __('Primary Menu'));
        register_nav_menu('pod_cast', __('Pod Cast'));
        register_nav_menu('quick_links', __('Quick Links'));
    }

    public function golden_years_footer_widgets() {
        register_sidebar(array(
            'name'          => 'Contact Form',
            'id'            => 'ds-contact-form-7',
            'description'   => 'First footer column with about text and social icons',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="text-white mb-4">',
            'after_title'   => '</h3>',
        ));

        register_sidebar(array(
            'name'          => 'Footer Column 1 (About)',
            'id'            => 'footer-1',
            'description'   => 'First footer column with about text and social icons',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="text-white mb-4">',
            'after_title'   => '</h3>',
        ));
        
        register_sidebar(array(
            'name'          => 'Footer Column 2 (Quick Links)',
            'id'            => 'footer-2',
            'description'   => 'Second footer column with quick links',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h5 class="text-white mb-4">',
            'after_title'   => '</h5>',
        ));
        
        register_sidebar(array(
            'name'          => 'Footer Column 3 (Services)',
            'id'            => 'footer-3',
            'description'   => 'Third footer column with services links',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h5 class="text-white mb-4">',
            'after_title'   => '</h5>',
        ));
        
        register_sidebar(array(
            'name'          => 'Footer Column 4 (Newsletter)',
            'id'            => 'footer-4',
            'description'   => 'Fourth footer column with newsletter form',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h5 class="text-white mb-4">',
            'after_title'   => '</h5>',
        ));
        
        register_sidebar(array(
            'name'          => 'Footer Bottom (Copyright)',
            'id'            => 'footer-bottom',
            'description'   => 'Footer bottom section with copyright and links',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h5 class="text-white mb-4">',
            'after_title'   => '</h5>',
        ));
    }
    public function create_services_post_type() {
        $labels = array(
            'name'               => _x('Services', 'post type general name'),
            'singular_name'      => _x('Service', 'post type singular name'),
            'menu_name'          => _x('Pod Cast', 'admin menu'),
            'name_admin_bar'     => _x('Service', 'add new on admin bar'),
            'add_new'            => _x('Add New', 'service'),
            'add_new_item'       => __('Add New Service'),
            'new_item'           => __('New Service'),
            'edit_item'          => __('Edit Service'),
            'view_item'          => __('View Service'),
            'all_items'          => __('All Services'),
            'search_items'       => __('Search Services'),
            'parent_item_colon'  => __('Parent Services:'),
            'not_found'          => __('No services found.'),
            'not_found_in_trash' => __('No services found in Trash.')
        );

        $args = array(
            'labels'             => $labels,
            'description'       => __('Senior care services we offer'),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'services'),
            'capability_type'   => 'post',
            'has_archive'       => true,
            'hierarchical'      => false,
            'menu_position'     => 5,
            'menu_icon'         => 'dashicons-heart',
            'supports'          => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
            'show_in_rest'      => true // Enable Gutenberg editor
        );

        register_post_type('services', $args);
    }

      public function create_services_testimony_type() {
        $labels = array(
            'name'               => _x('testimonies', 'post type general name'),
            'singular_name'      => _x('Testimony', 'post type singular name'),
            'menu_name'          => _x('Our Testimonies', 'admin menu'),
            'name_admin_bar'     => _x('Testimony', 'add new on admin bar'),
            'add_new'            => _x('Add New', 'Testimony'),
            'add_new_item'       => __('Add New Testimony'),
            'new_item'           => __('New Testimony'),
            'edit_item'          => __('Edit Testimony'),
            'view_item'          => __('View Testimony'),
            'all_items'          => __('All Testimonies'),
            'search_items'       => __('Search Testimonies'),
            'parent_item_colon'  => __('Parent Testimonies:'),
            'not_found'          => __('No Testimonies found.'),
            'not_found_in_trash' => __('No servTestimoniesices found in Trash.')
        );

        $args = array(
            'labels'             => $labels,
            'description'       => __('Senior care testimonies we offer'),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'testimonies'),
            'capability_type'   => 'post',
            'has_archive'       => true,
            'hierarchical'      => false,
            'menu_position'     => 5,
            'menu_icon'         => 'dashicons-heart',
            'supports'          => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
            'show_in_rest'      => true // Enable Gutenberg editor
        );

        register_post_type('testimonies', $args);
    }
    
        public function create_teams_post_type() {
        $labels = array(
            'name'               => _x('Teams', 'post type general name'),
            'singular_name'      => _x('teams', 'post type singular name'),
            'menu_name'          => _x('Our Teams', 'admin menu'),
            'name_admin_bar'     => _x('Team', 'add new on admin bar'),
            'add_new'            => _x('Add New', 'Team'),
            'add_new_item'       => __('Add New Team'),
            'new_item'           => __('New Team'),
            'edit_item'          => __('Edit Team'),
            'view_item'          => __('View Team'),
            'all_items'          => __('All Teams'),
            'search_items'       => __('Search Teams'),
            'parent_item_colon'  => __('Parent Teams:'),
            'not_found'          => __('No Teams found.'),
            'not_found_in_trash' => __('No Teams found in Trash.')
        );

        $args = array(
            'labels'             => $labels,
            'description'       => __('Senior care teams we offer'),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'teams'),
            'capability_type'   => 'post',
            'has_archive'       => true,
            'hierarchical'      => false,
            'menu_position'     => 5,
            'menu_icon'         => 'dashicons-heart',
            'supports'          => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
            'show_in_rest'      => true // Enable Gutenberg editor
        );

        register_post_type('teams', $args);
    }

    public function create_service_categories() {
        $labels = array(
            'name'              => _x('Service Categories', 'taxonomy general name'),
            'singular_name'     => _x('Service Category', 'taxonomy singular name'),
            'search_items'      => __('Search Service Categories'),
            'all_items'         => __('All Service Categories'),
            'parent_item'       => __('Parent Service Category'),
            'parent_item_colon' => __('Parent Service Category:'),
            'edit_item'         => __('Edit Service Category'),
            'update_item'       => __('Update Service Category'),
            'add_new_item'      => __('Add New Service Category'),
            'new_item_name'     => __('New Service Category Name'),
            'menu_name'         => __('Service Categories'),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'service-category'),
        );

        register_taxonomy('service_category', array('services'), $args);
    }
    // Register FAQ Custom Post Type
    public function create_faq_post_type() {
        $labels = array(
            'name'               => _x('FAQs', 'post type general name'),
            'singular_name'      => _x('FAQ', 'post type singular name'),
            'menu_name'          => _x('FAQs', 'admin menu'),
            'name_admin_bar'     => _x('FAQ', 'add new on admin bar'),
            'add_new'            => _x('Add New', 'faq'),
            'add_new_item'       => __('Add New FAQ'),
            'new_item'           => __('New FAQ'),
            'edit_item'          => __('Edit FAQ'),
            'view_item'          => __('View FAQ'),
            'all_items'          => __('All FAQs'),
            'search_items'       => __('Search FAQs'),
            'parent_item_colon'  => __('Parent FAQs:'),
            'not_found'          => __('No FAQs found.'),
            'not_found_in_trash' => __('No FAQs found in Trash.')
        );

        $args = array(
            'labels'             => $labels,
            'description'       => __('Frequently Asked Questions'),
            'public'            => true,
            'publicly_queryable' => true,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'faq'),
            'capability_type'   => 'post',
            'has_archive'       => true,
            'hierarchical'      => false,
            'menu_position'     => 6,
            'menu_icon'         => 'dashicons-editor-help',
            'supports'          => array('title', 'editor', 'page-attributes'),
            'show_in_rest'      => true
        );

        register_post_type('faq', $args);
    }


    // Register FAQ Categories Taxonomy
    public function create_faq_categories() {
        $labels = array(
            'name'              => _x('FAQ Categories', 'taxonomy general name'),
            'singular_name'     => _x('FAQ Category', 'taxonomy singular name'),
            'search_items'      => __('Search FAQ Categories'),
            'all_items'         => __('All FAQ Categories'),
            'parent_item'       => __('Parent FAQ Category'),
            'parent_item_colon' => __('Parent FAQ Category:'),
            'edit_item'         => __('Edit FAQ Category'),
            'update_item'       => __('Update FAQ Category'),
            'add_new_item'      => __('Add New FAQ Category'),
            'new_item_name'     => __('New FAQ Category Name'),
            'menu_name'         => __('FAQ Categories'),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'faq-category'),
        );

        register_taxonomy('faq_category', array('faq'), $args);
    }

    //Theme option
    
    public function my_theme_register_settings() {
        register_setting( 'my_theme_options_group', 'company_name' );
        register_setting( 'my_theme_options_group', 'company_phone_number' );
        register_setting( 'my_theme_options_group', 'company_email_address' );
        register_setting( 'my_theme_options_group', 'company_address' );
        register_setting( 'my_theme_options_group', 'company_office_hours' );
        register_setting( 'my_theme_options_group', 'company_short_info' );
        /* Start Here */
        register_setting( 'my_theme_options_group', 'company_website_title' );
        register_setting( 'my_theme_options_group', 'company_website_subtitle' );
        register_setting( 'my_theme_options_group', 'company_website_shortdesc' );
        /* Social Links */
        register_setting( 'my_theme_options_group', 'company_website_youtube' );
        register_setting( 'my_theme_options_group', 'company_website_tiktok' );
        register_setting( 'my_theme_options_group', 'company_website_instagram' );
        register_setting( 'my_theme_options_group', 'company_website_spotify' );
    }
  
    
    public function my_theme_add_menu() {
        add_theme_page( 'My Theme Options', 'Company Info', 'edit_theme_options', 'my-theme-options', array($this,'my_theme_options_page'));
    }
  

    // The function that creates the actual page content
    public function my_theme_options_page() { ?>
        <div class="wrap">
            <h2>My Theme Options</h2>
            <form method="post" action="options.php">
                <?php settings_fields( 'my_theme_options_group' ); ?>
                <?php do_settings_sections( 'my_theme_options_group' ); ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Company Name:</th>
                        <td><input type="text" name="company_name" value="<?php echo esc_attr( get_option('company_name') ); ?>"  style="width:50%;"/></td>
                    </tr>
                     <tr valign="top">
                        <th scope="row">Short Information:</th>
                        <td><input type="text" name="company_short_info" value="<?php echo esc_attr( get_option('company_short_info') ); ?>"   style="width:50%;"/></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Phone Number:</th>
                        <td><input type="text" name="company_phone_number" value="<?php echo esc_attr( get_option('company_phone_number') ); ?>"   style="width:50%;"/></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Email Address:</th>
                        <td><input type="text" name="company_email_address" value="<?php echo esc_attr( get_option('company_email_address') ); ?>"   style="width:50%;"/></td>
                    </tr>
                     <tr valign="top">
                        <th scope="row">Company Address:</th>
                        <td><textarea type="text" name="company_address"  style="width:50%;"><?php echo esc_attr( get_option('company_address') ); ?></textarea></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Office Hours:</th>
                        <td><input type="text" name="company_office_hours" value="<?php echo esc_attr( get_option('company_office_hours') ); ?>"  style="width:50%;"></td>
                    </tr>

                     <tr valign="top">
                        <th scope="row">Website Title:</th>
                        <td><input type="text" name="company_website_title" value="<?php echo esc_attr( get_option('company_website_title') ); ?>"  style="width:50%;"></td>
                    </tr>

                    <tr valign="top">
                        <th scope="row">Website Sub title:</th>
                        <td><input type="text" name="company_website_subtitle" value="<?php echo esc_attr( get_option('company_website_subtitle') ); ?>"  style="width:50%;"></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Website Short Desc</th>
                        <td><input type="text" name="company_website_shortdesc" value="<?php echo esc_attr( get_option('company_website_shortdesc') ); ?>"  style="width:50%;"></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row">Youtube</th>
                        <td><input type="text" name="company_website_youtube" value="<?php echo esc_attr( get_option('company_website_youtube') ); ?>"  style="width:50%;"></td>
                    </tr>
                     <tr valign="top">
                        <th scope="row">Tiktok</th>
                        <td><input type="text" name="company_website_tiktok" value="<?php echo esc_attr( get_option('company_website_tiktok') ); ?>"  style="width:50%;"></td>
                    </tr>
                     <tr valign="top">
                        <th scope="row">Instagram</th>
                        <td><input type="text" name="company_website_instagram" value="<?php echo esc_attr( get_option('company_website_instagram') ); ?>"  style="width:50%;"></td>
                    </tr>
                      <tr valign="top">
                        <th scope="row">Spotify</th>
                        <td><input type="text" name="company_website_spotify" value="<?php echo esc_attr( get_option('company_website_spotify') ); ?>"  style="width:50%;"></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
    <?php }


    public function teams(){
        $templateUrl = get_stylesheet_directory_uri();
        $profile =  $templateUrl . "/images/profile-placeholder.jpg";
        
        $loop = new WP_Query( array( 'post_type' => 'teams' ) );
        $html = "<div class='container'>";
        $html .= "<div class='row'>";
        if ( $loop->have_posts() ) :
            while ( $loop->have_posts() ) : $loop->the_post();
                $html .="<div class='col-md-6 mb-5'>";
                $html .="<div class='card p-4' style='width: 100%;'>";
                if(has_post_thumbnail()){
                        $url = get_the_post_thumbnail_url( get_the_ID(),'thumbnail');
                        $html .="<img src='".$url."' class='card-img-top' alt'...' style='width:200px; display:block; margin:auto;'>";
                }else{
                    $html .="<img src='".$profile."' class='card-img-top' alt'...' style='width:200px; display:block; margin:auto;'>";
                }
             
                $html .="    <div class='card-body'>"; // Fixed: removed semicolon
                $html .="        <h5 class='card-title'>". get_the_title() . "</h5>";
                $html .="       <h6 class='card-subtitle mb-2 text-body-secondary'><strong>". get_field('position') . "</strong></h6>";
                $html .="       <p class='card-text'>" . get_the_content() . "</p>";
                $html .="    </div>";
              //  $html .="<i class='fa-solid fa-phone'>1300-193-172</i>";
                $html .="</div>";
                $html .="</div>";
            endwhile;
        endif;
        $html .="</div>";
        $html .="</div>"; // Added closing container div
        echo $html;
        wp_reset_postdata();
    }
   
    

}


new elderTemplate;

// First: Create a function to append your custom HTML
function add_custom_menu_item($items, $args) {
    if ($args->theme_location == 'primary') {
        $items .= '<li class="nav-item menu-button d-lg-flex align-items-center ms-lg-4">';
        $items .= '<a href="#podcast" class="btn btn-light rounded-pill px-4 fw-bold text-white shadow-sm"  style="background: linear-gradient(
135deg,
    rgba(254, 78, 172, 1) 0%,
    rgba(254, 78, 172, 1) 100%
);;">Listen</a>';
        $items .= '</li>';
    }
    return $items;
}

// Then: Add the filter right before your menu output
add_filter('wp_nav_menu_items', 'add_custom_menu_item', 10, 2);

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );


function load_bootstrap_icons() {
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css',
        [],
        '1.11.1'
    );
}
add_action('wp_enqueue_scripts', 'load_bootstrap_icons');


function my_theme_enqueue_styles() {
    wp_enqueue_style( 'my_theme_style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue_styles' );