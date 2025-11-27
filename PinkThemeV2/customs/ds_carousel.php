<?php
class CarouselSlide {
    protected $title;
    protected $description;
    protected $buttonText;
    protected $buttonLink;
    protected $imageUrl;
    protected $logoUrl;
    protected $backgroundColor;
    protected $isActive;
    protected $slideType;

    public function __construct($data) {
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->buttonText = $data['buttonText'] ?? '';
        $this->buttonLink = $data['buttonLink'] ?? '#';
        $this->imageUrl = $data['imageUrl'] ?? '';
        $this->logoUrl = $data['logoUrl'] ?? '';
        $this->backgroundColor = $data['backgroundColor'] ?? 'rgba(72, 101, 160, 0.95)';
        $this->isActive = $data['isActive'] ?? false;
        $this->slideType = $data['slideType'] ?? 'standard'; // 'standard' or 'features'
    }

    public function render() {
        if ($this->slideType === 'features') {
            return $this->renderFeaturesSlide();
        }
        return $this->renderStandardSlide();
    }

    protected function renderStandardSlide() {
        $activeClass = $this->isActive ? 'active' : '';

        $args = array(
            'post_type' => 'services',
            'posts_per_page' => -1,
            'order' => 'ASC'
        );

        $services = new WP_Query($args);

        $output = '';

        // Left-aligned header version
        $output .= '
        <section>
            <div class="container p-0">
                <h4 class="section-title-2 display-5 fw-bold p-0 text-white" style="font-size:25px;">Our Services</h4>
            </div>
        </section>';

        $output .= '<ul class="services-list">';

        if ($services->have_posts()) :
            while ($services->have_posts()) : $services->the_post();
                $service_icon = get_field("ds_icon");
                $service_permalink = get_the_permalink();

                $output .= '
                <li class="services-list-item">
                    <div class="service-item-card">
                        <div class="service-icon-title">
                            <div class="service-icon-wrapper">
                                <i class="fas ' . esc_attr($service_icon) . '"></i>
                            </div>
                            <h4 class="service-title" style="font-size:17px;">' . get_the_title() . '</h4>
                        </div>
                    </div>
                </li>';

            endwhile;
            wp_reset_postdata();
        endif;

        $output .= '</ul>';




        return <<<HTML
        <div class="carousel-item {$activeClass} h-100">
            <div class="row g-0 h-100">
                <!-- Text Column -->
                <div class="col-lg-6 carousel-text-col d-flex align-items-center" style="background-color: {$this->backgroundColor};">
                     <div class="text-white w-100 px-4 px-lg-5 py-5">
                        {$output}
                     </div>
                </div>
                <!-- Image Column -->
                <div class="col-lg-6 carousel-img-col position-relative h-100" style="background-image:url({$this->imageUrl}); background-size:100%;">
                    <div class="text-white w-100 px-4 px-lg-5 py-5">
                        <h1 class="display-3 fw-bold mb-4 py-5">{$this->title}</h1>
                        <p class="lead mb-5 fs-4">{$this->description}</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{$this->buttonLink}" class="btn btn-warning btn-lg px-4 py-3 fw-bold">{$this->buttonText}</a>
                        </div>
                    </div>
                    <!---<img src="{$this->imageUrl}" 
                         class="h-100 w-100 object-fit-cover" 
                         alt="{$this->title}">
                    <img src="{$this->logoUrl}" 
                         class="position-absolute bottom-0 end-0 m-4 d-none d-lg-block border-white shadow-lg" 
                         style="width: 100px; height: 100px; object-fit: contain; background: white; padding: 5px;" 
                         alt="Company Logo">--->
                </div>
            </div>
        </div>
HTML;
    }

    protected function renderFeaturesSlide() {
        $activeClass = $this->isActive ? 'active' : '';
        
        return <<<HTML
        <div class="carousel-item {$activeClass} h-100">
            <div class="row g-0 h-100" style="background-image: url('{$this->imageUrl}');">
                <div class="col-lg-3 mb-5 mb-lg-0" style="background-color: {$this->backgroundColor};">
                    <div class="position-relative p-2">
                        <div class="">
                            <div class="col-md-12 mt-5">
                                <div class="d-flex align-items-start bg-light p-3">
                                    <i class="fas fa-shield-alt text-primary fs-4 mt-1 me-3"></i>
                                    <div>
                                        <h4 class="h5 mb-2">Licensed & Bonded</h4>
                                        <p class="small text-muted mb-0">All caregivers are thoroughly screened and certified</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="d-flex align-items-start bg-light 3 p-3">
                                    <i class="fas fa-clock text-primary fs-4 mt-1 me-3"></i>
                                    <div>
                                        <h4 class="h5 mb-2">24/7 Availability</h4>
                                        <p class="small text-muted mb-0">Emergency support whenever you need it</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="d-flex align-items-start bg-light  p-3">
                                    <i class="fas fa-user-edit text-primary fs-4 mt-1 me-3"></i>
                                    <div>
                                        <h4 class="h5 mb-2">Customized Plans</h4>
                                        <p class="small text-muted mb-0">Tailored to individual needs and preferences</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="d-flex align-items-start bg-light  p-3">
                                    <i class="fas fa-graduation-cap text-primary fs-4 mt-1 me-3"></i>
                                    <div>
                                        <h4 class="h5 mb-2">Continuous Training</h4>
                                        <p class="small text-muted mb-0">Caregivers receive ongoing education</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 ps-lg-5 pt-5">
                    <h3 class="display-5 fw-bold mb-4 mt-5">
                        {$this->title} <span class="text-gradient-primary">Since 2010</span>
                    </h3>
                    <div class="mb-4">
                        <p class="lead">
                            {$this->description}
                        </p>
                        <p>
                            Founded in 2010, our mission has been to provide exceptional in-home care that allows seniors to maintain their independence while receiving the support they need. We understand that each individual has unique needs and preferences, which is why we create personalized care plans for every client.
                        </p>
                        <p>
                            Our team of compassionate professionals is dedicated to enhancing quality of life through respectful, person-centered care that honors each individual's life experiences.
                        </p>
                    </div>
                </div>
            </div>
        </div>
HTML;
    }
}

class Carousel {
    protected $slides = [];
    protected $height = '90vh';

    public function __construct($height = '90vh') {
        $this->height = $height;
    }

    public function addSlide(CarouselSlide $slide) {
        $this->slides[] = $slide;
    }

    public function render() {
        $output = '<div class="carousel-inner" style="height: ' . $this->height . ';">';
        
        foreach ($this->slides as $slide) {
            $output .= $slide->render();
        }
        
        $output .= '</div>';
        
        return $output;
    }
}

// Usage example:
$templateUrl = get_bloginfo('template_url');

