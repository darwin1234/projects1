<?php
class ConsultationModal {
    protected $id;
    protected $title;
    protected $backgroundStyle;
    protected $contactFormShortcode;
    protected $closeButtonLabel;
    protected $extraClasses;
    protected $size;

    public function __construct(array $config = []) {
        $this->id = $config['id'] ?? 'consultationModal';
        $this->title = $config['title'] ?? '';
        $this->backgroundStyle = $config['backgroundStyle'] ?? 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)';
        $this->contactFormShortcode = $config['contactFormShortcode'] ?? '';
        $this->closeButtonLabel = $config['closeButtonLabel'] ?? 'Close';
        $this->extraClasses = $config['extraClasses'] ?? '';
        $this->size = $config['size'] ?? ''; // 'sm', 'lg', 'xl' or empty for default
    }

    public function render() {
        $sizeClass = $this->size ? "modal-{$this->size}" : '';
        
        return <<<HTML
<div class="modal fade {$this->extraClasses}" id="{$this->id}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered {$sizeClass}">
        <div class="modal-content rounded-4 overflow-hidden">
            <!-- Header with close button -->
            <div class="modal-header border-0 position-relative" style="background: {$this->backgroundStyle};">
                <div class="w-100 text-center">
                    <h3 class="modal-title text-white mb-0">{$this->title}</h3>
                </div>
                <button type="button" 
                        class="btn-close btn-close-white position-absolute end-0 me-3" 
                        data-bs-dismiss="modal" 
                        aria-label="{$this->closeButtonLabel}">
                </button>
            </div>
            <!-- Form body -->
            <div class="modal-body p-4 p-lg-5">
                {$this->renderContactForm()}
            </div>
        </div>
    </div>
</div>
HTML;
    }

    protected function renderContactForm() {
        if (empty($this->contactFormShortcode)) {
            return '<p class="text-danger">No contact form configured</p>';
        }
        
        if (strpos($this->contactFormShortcode, '[') === 0) {
            // It's already a shortcode
            return do_shortcode($this->contactFormShortcode);
        }
        
        // Assume it's a Contact Form 7 ID
        return do_shortcode("[contact-form-7 id='{$this->contactFormShortcode}']");
    }
}
