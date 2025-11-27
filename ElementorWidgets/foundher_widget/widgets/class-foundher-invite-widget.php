<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class FoundHer_Invite_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'foundher_invite_widget'; }
    public function get_title() { return __( 'FoundHer Invitation', 'foundher' ); }
    public function get_icon() { return 'eicon-call-to-action'; }
    public function get_categories() { return [ 'foundher-category' ]; }
    protected function register_controls() {
        $this->start_controls_section('images_section',[ 'label'=>__( 'Images','foundher') ]);
        $this->add_control('head_background',[ 'label'=>__('Header Background','Header Background'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('guest_image_title',[ 'label'=>__('Guest Image Title','Header Background'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('guest_image',[ 'label'=>__('Guest Image','foundher'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('mic_image',[ 'label'=>__('Mic Icon','foundher'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('headset_image',[ 'label'=>__('Headset Icon','foundher'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('camera_image',[ 'label'=>__('Camera Icon','foundher'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('footer_background',[ 'label'=>__('Footer Background','Header Background'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
        $this->add_control('why_found_her',[ 'label'=>__('Why Found Her','Header Background'),'type'=>\Elementor\Controls_Manager::MEDIA ]);
      // Load CF7 forms for dropdown
        $cf7_forms = [];
        if ( class_exists( 'WPCF7_ContactForm' ) ) {
            $forms = WPCF7_ContactForm::find();
            if ( ! empty( $forms ) ) {
                foreach ( $forms as $form ) {
                    $cf7_forms[ $form->id() ] = $form->title();
                }
            }
        }

        $this->add_control(
            'cf7_form_select',
            [
                'label' => __('Select Contact Form 7', 'plugin-domain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $cf7_forms,
                'default' => '',
            ]
        );

        $this->end_controls_section();
    }
    protected function render() { 
        $s = $this->get_settings_for_display();
        $head_background = $s['head_background']['url'] ? $s['head_background']['url'] : '';
        $guest_image_title = $s['guest_image_title']['url'] ? $s['guest_image_title']['url'] : '';
        $guest_image = $s['guest_image']['url'] ? $s['guest_image']['url'] : '';
        $mic_image = $s['mic_image']['url'] ? $s['mic_image']['url'] : '';
        $headset_image = $s['headset_image']['url'] ? $s['headset_image']['url'] : '';
        $camera_image = $s['camera_image']['url'] ? $s['camera_image']['url'] : '';
        $footer_background =  $s['footer_background']['url'] ? $s['footer_background']['url'] : '';
        $why_found_her = $s['why_found_her']['url'] ? $s['why_found_her']['url'] : '';
        ?>
         <style>
        body {
            background-color: #0a0a1a;
            font-family: 'Inter', sans-serif;
        }

        .hero-section {
            background: linear-gradient(180deg, #000 0%, #161032 40%, #1B0F28 100%);
            background-image:url(<?php echo  $head_background; ?>);
            background-size:100%;
            color: white;
            padding: 19px 20px;
            text-align: center;
            background-repeat:no-repeat;
        }

        .hero-title {
            font-size: 60px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .sub-title {
            font-size: 28px;
            font-weight: 600;
            color: #ff5bc1;
            margin-top: -10px;
        }

        .invite-note {
            font-size: 18px;
            font-weight: 500;
            margin-top: 5px;
        }

        .intro-section {
            padding: 87px 20px;
            color: white;
            background: linear-gradient(to bottom, #2a1848, #150d28);
            background-image:url(<?php echo  $guest_image; ?>);
            background-size:100%;
            background-repeat:no-repeat;
        }

        .icon-section {
            padding: 50px 20px;
            color: white;
        }

        .icon-box img {
            width: 190px;
            height: 190px;
            margin-bottom: 15px;
        }

        .icon-title {
            font-size: 18px;
            font-weight: 700;
            color: #ff5bc1;
            margin-bottom: 5px;
        }

        .why-section {
            padding: 50px 20px;
            color: white;
        }

        .why-title {
            font-size: 32px;
            font-weight: 800;
            color: #ff7ea5;
        }
        .why_found_her{
            width:70%;
            margin:auto;
            display:block;
        }
    </style>

<!-- HERO -->
<section class="hero-section">
    <?php if($guest_image_title): ?><img src="<?php echo esc_url($guest_image_title);?>"><?php endif; ?>
</section>

<!-- INTRO -->
<section class="intro-section ">
    <div class="container">
          <div class="row align-items-center">
        <div class="col-lg-7">
            <p>
                FoundHer is excited to invite you to be part of our debut season. This is a brand-new podcast created to inspire young women to explore entrepreneurship and feel represented in business conversations.
            </p>
            <p>
                Hosted by <strong>Cameron (14-year-old freshman)</strong>, FoundHer was started to give young girls a place to learn from real stories and practical experiences. Since this will be our first season, your episode would help shape the foundation of the show.
            </p>
            <p>
                This is a simple, relaxed guest experience. You show up and share your story—we handle the rest: recording, editing, and preparing everything for publishing.
            </p>
        </div>

        <div class="col-lg-5 text-center">
        </div>
    </div>
    </div>
</section>
<div style="background-image:url(<?php echo $footer_background;?>); background-size:100%; background-repeat:no-repeat;">
<!-- ICON FEATURES -->
<section class="icon-section text-center">
    <div class="row justify-content-center">

        <div class="col-md-4">
            <?php if($mic_image): ?><img src="<?php echo esc_url($mic_image);?>" class="img-fluid about-title-image"><?php endif; ?>
            <p>Help shape the first season of FoundHer.</p>
        </div>

        <div class="col-md-4">
            <?php if($headset_image): ?><img src="<?php echo esc_url($headset_image);?>" class="img-fluid about-title-image"><?php endif; ?>
            <p>Inspire young girls who are exploring entrepreneurship.</p>
        </div>

        <div class="col-md-4">
            <?php if($camera_image): ?><img src="<?php echo esc_url($camera_image);?>" class="img-fluid about-title-image"><?php endif; ?>
            <p>You talk, and we take care of the rest.</p>
        </div>

    </div>
</section>

<!-- WHY -->
<section class="why-section">
    <div class="container text-center">
         <?php if( $why_found_her): ?><img src="<?php echo esc_url( $why_found_her);?>" class="why_found_her"><?php endif; ?>
      
        <p>
            FoundHer was created to give young women a place to learn and feel represented. Most business podcasts and videos are led by adults and often by men.
        </p>
        <p>
            Cameron wanted to create a space where girls her age could hear stories they relate to and feel confident imagining a future in business.
        </p>
        <p>
            As one of our first guests, you’ll help bring that mission to life by sharing your journey in a way that inspires the next generation.
        </p>
        <div class="row">
            <div class="col-md-10" style="margin:auto;">
                 <?php
                    if ( ! empty( $s['cf7_form_select'] ) ) {
                        echo '<div class="foundher-custom-form">';
                        echo do_shortcode('[contact-form-7 id="' . $s['cf7_form_select'] . '"]');
                        echo '</div>';
                    } ?>
            </div>
        </div>
    </div>
</section>
</div>

<?php }
}
