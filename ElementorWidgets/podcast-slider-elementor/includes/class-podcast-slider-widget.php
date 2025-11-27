<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined('ABSPATH') ) exit;

class Podcast_Slider_Widget extends Widget_Base {

    public function get_name() {
        return 'podcast_slider_widget';
    }

    public function get_title() {
        return 'Podcast Slider';
    }

    public function get_icon() {
        return 'eicon-slider-push';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {

        $this->start_controls_section('content', [
            'label' => 'Content'
        ]);

        $this->add_control('podcast_image_title', [
            'type' => Controls_Manager::MEDIA,
            'label' => 'Podcast Header Image'
        ]);

        $this->end_controls_section();
    }
protected function render() {
    $settings = $this->get_settings_for_display();

    $img = !empty($settings['podcast_image_title']['url'])
        ? esc_url($settings['podcast_image_title']['url'])
        : '';

         $placeholder = get_template_directory_uri() . '/images/female-placeholder.jpg';
         $podcasts = new WP_Query([
            'post_type'      => 'podcast',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'ID',
            'order'          => 'ASC',
         ]);

    ?>

    <section id="podcast">
        <div class="fluid-container">
            <div class="episodes-wrapper-scrap" style="border-radius:0;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-10" style="margin:auto;">
                                            <?php if ($img) : ?>
                        <img src="<?php echo $img; ?>" class="img-fluid podcast-title-image">
                    <?php endif; ?>

                    <?php if ( $podcasts->have_posts() ) :
                        $count = 0;
                        ?>
                         <?php while ( $podcasts->have_posts() ) : $podcasts->the_post(); 

                            $title = get_the_title();
                            $placeholder = get_template_directory_uri() . '/images/female-placeholder.jpg';
                            $date        = get_the_date( 'M j, Y' );
                            $count++;

                        ?>

                            <!-- PODCAST ITEM -->
                            <div class="podcast-item py-4 border-bottom">
                                <div class="row align-items-center">

                                    <div class="col-md-1 col-3">
                                        <img src="<?php echo esc_url($placeholder); ?>"  class="img-fluid rounded" alt="">
                                    </div>

                                    <div class="col-md-10 col-9">
                                        <h5 class="fw-semibold mb-1" style="color:#FF4DAC;"><?php  echo get_the_title();?></h5>
                                        <p class="text-primary small mb-1">
                                           <span class="text-muted" style="color:#FF4DAC!important; display:block;"><?php echo $date; ?> · Episode <?php echo $count;?></span>
                                        </p>
                                        <p class="text-muted mb-0">
                                           <?php echo get_the_content(); ?>
                                        </p>
                                    </div> 

                                    <div class="col-md-1 text-end d-none d-md-block">
                                        <a href="<?php echo get_the_permalink();?>"
                                                class="btn btn-ep-listen-scrap"
                                            >
                                                LISTEN NOW 
                                            </a>
                                    </div>
 
                                </div>
                            </div>
                       <?php endwhile; ?>
                    <?php endif; ?>


                    <?php wp_reset_postdata(); ?>
                        </div>
                    </div>
                </div><!-- /.container -->
            </div><!-- /.episodes-wrapper-scrap -->
        </div><!-- /.fluid-container -->
    </section>

    <?php
}


}
