<footer class="footer-dark pt-5 pb-4">
    <div class="container">

        <div class="row align-items-start mb-5">

            <!-- LEFT SIDE -->
            <div class="col-md-5 mb-4">
                <img src="<?php echo bloginfo('template_url');?>/images/logo2.webp" style="width:300px;">
                <div class="footer-email-box mt-4 mb-3">
                    <?php echo get_option('company_email_address');?>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-md-7">
                
                <h2 class="footer-heading mb-3">Join the community</h2>
                <p class="footer-desc">
                    Sign up for our newsletter to stay updated, receive free resources, and get bonus content!
                </p>
            <form class="footer-form d-flex mt-3 mb-4">
                <input class="footer-input" type="email" placeholder="Enter your email">
                <button class="footer-btn" type="submit">→</button>
            </form>

                <div class="row">

                    <!-- NAVIGATE -->
                    <div class="col-6 col-md-4 mb-4">
                        <div class="footer-subtitle">NAVIGATE</div>
                        <ul class="footer-links">
                            <li><a href="<?php echo get_home_url(); ?>">HOME</a></li>
                            <li><a href="#podcast">EPISODES</a></li>
                            <li><a href="#">DICTIONARY</a></li>
                        </ul>
                    </div>

                    <!-- ABOUT -->
                    <div class="col-6 col-md-4 mb-4">
                        <div class="footer-subtitle">ABOUT</div>
                        <ul class="footer-links">
                            <li><a href="#">STORY</a></li>
                            <li><a href="#">HOST</a></li>
                            <li><a href="#">IMPACT</a></li>
                        </ul>
                    </div>

                    <!-- SUBSCRIBE -->
                    <div class="col-6 col-md-4 mb-4">
                        <div class="footer-subtitle">SUBSCRIBE</div>
                        <ul class="footer-links">
                            <li><a href="<?php echo get_option('company_website_spotify');?>" target="_blank">SPOTIFY</a></li>
                            <li><a href="<?php echo get_option('company_website_youtube');?>" target="_blank">YOUTUBE</a></li>
                            <li><a href="<?php echo get_option('company_website_tiktok');?>" target="_blank">TIKTOK</a></li>
                            <li><a href="<?php echo get_option('company_website_instagram');?>" target="_blank">INSTAGRAM</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <!-- BOTTOM -->
        <div class="footer-bottom d-flex justify-content-between align-items-center pt-3">

            <div class="footer-copy">© 2025 <?php echo get_option('company_website_title');?>.</div>

            <div class="footer-policy">
                <a href="#">PRIVACY POLICY</a>
                <span class="mx-3"></span>
                <a href="#">TERMS OF SERVICE</a>
            </div>

        </div>

    </div>

    <?php wp_footer(); ?>
</footer>
</body>
</html>
