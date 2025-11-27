<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Darwin_Podcast_Hero_Widget extends Widget_Base {

    public function get_name() {
        return 'darwin_podcast_hero';
    }

    public function get_title() {
        return 'Podcast Hero Section';
    }

    public function get_icon() {
        return 'eicon-slider-full-screen';
    }

    public function get_categories() {
        return ['darwin-category'];
    }

    protected function register_controls() {

        $this->start_controls_section('section_bg', ['label' => __('Background', 'darwin')]);
        $this->add_control('background_image', ['label' => __('Background Image', 'darwin'), 'type' => Controls_Manager::MEDIA]);
        $this->end_controls_section();

        $this->start_controls_section('section_content', ['label' => __('Content', 'darwin')]);
        $this->add_control('main_title_image', ['label' => __('Main Title Image', 'darwin'), 'type' => Controls_Manager::MEDIA]);
        $this->add_control('subtitle', [
            'label' => __('Subtitle', 'darwin'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => ''
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_stats', ['label' => __('Stats', 'darwin')]);
        $this->add_control('episodes', ['label' => __('Episodes'), 'type' => Controls_Manager::TEXT, 'default' => '2']);
        $this->add_control('listeners', ['label' => __('Listeners'), 'type' => Controls_Manager::TEXT, 'default' => '14K+']);
        $this->add_control('ratings', ['label' => __('Ratings'), 'type' => Controls_Manager::TEXT, 'default' => '5★']);
        $this->add_control('ds_button', ['label' => __('Button'), 'type' => Controls_Manager::TEXT, 'default' => 'Launching Soon, Join the Community']);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $bg = !empty($s['background_image']['url']) ? $s['background_image']['url'] : '';
        $title_img = !empty($s['main_title_image']['url']) ? $s['main_title_image']['url'] : '';
        ?>

<section class="podcast-hero-section" style="background-image:url('<?php echo esc_url($bg); ?>'); background-repeat:no-repeat;">
    <div class="container podcast-hero-content">
        <div class="hero-badge-podcast">
            <span class="new-tag">🎙 PODCAST</span>
            <span class="badge-divider"></span>
            <span class="pink-text">#1 For Young Founders</span>
        </div>

        <?php if ($title_img): ?>
            <img src="<?php echo esc_url($title_img); ?>" class="main-title">
        <?php endif; ?>

        <p class="podcast-subtitle"><?php echo esc_html($s['subtitle']); ?></p>

        <div class="hero-actions mt-4">
            <a class="btn-podcast-primary" style="visibility:hidden;">
                <i class="fas fa-headphones me-2"></i> Listen Now
                <div class="btn-shine"></div>
            </a>

            <a href="#podcast" class="btn-podcast-secondary text-white" style="text-decoration:none;">
               <?php echo esc_html($s['ds_button']); ?>
            </a>
        </div>

        <div class="hero-stats-podcast">
            <div class="stat-item"><div class="stat-number"><?php echo esc_html($s['episodes']); ?></div><div class="stat-label">Episodes</div></div>
            <div class="stat-item"><div class="stat-number"><?php echo esc_html($s['listeners']); ?></div><div class="stat-label">Listeners</div></div>
            <div class="stat-item"><div class="stat-number"><?php echo esc_html($s['ratings']); ?></div><div class="stat-label">Rated</div></div>
        </div>

        <div class="scroll-indicator-podcast">
            <a href="#podcast" class="text-white" style="text-decoration:none;">
                <span>Scroll for Episodes</span><i class="fas fa-chevron-down"></i>
            </a>
        </div>
    </div>
</section>

<?php
    }
}
