jQuery(document).ready(function($){
    jQuery('.celebrities-slider').slick({
        infinite: true,
        slidesToShow: 5,   // 👈 now showing 4
        slidesToScroll: 1,
        centerMode: true,
        centerPadding: '0px',
        autoplay: true,
        autoplaySpeed: 100500,
        dots: false,
        arrows: true,
        prevArrow:'<button class="slick-prev"><img src="/wp-content/uploads/2024/04/left-arrow.svg"></button>',
        nextArrow:'<button class="slick-next"><img src="/wp-content/uploads/2024/04/right-arrow.svg"></button>',
        responsive: [
            {
                breakpoint: 1200,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 992,
                settings: { slidesToShow: 2 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 1, centerMode: true }
            }
        ]
    });
});
 