<?php get_header(); ?>

<div class="fluid-container mt-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>">
                        
                        <!-- Page Header -->
                        <header class="page-header mb-4">
                           
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="featured-image mb-4">
                                    <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded shadow')); ?>
                                </div>
                            <?php endif; ?>
                        </header>

                        <!-- Page Content -->
                        <div class="page-content">
                            <?php the_content(); ?>
                            
                            <?php
                            // Pagination for multi-page posts
                            wp_link_pages(array(
                                'before' => '<nav class="page-links mt-4"><ul class="pagination justify-content-center">',
                                'after' => '</ul></nav>',
                                'link_before' => '<span class="page-link">',
                                'link_after' => '</span>',
                                'pagelink' => '%',
                                'separator' => '',
                            ));
                            ?>
                        </div>
                        
                    </article>

                    <!-- Comments Section -->
                    <?php if (comments_open() || get_comments_number()) : ?>
                        <section class="comments-section mt-5">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h3 class="h5 mb-0">
                                        <i class="fas fa-comments me-2"></i>
                                        Comments
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <?php comments_template(); ?>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>

                <?php endwhile; ?>

            <?php else : ?>
                
                <!-- No content found -->
                <div class="no-content text-center py-5">
                    <div class="alert alert-warning">
                        <h2 class="h4">No Content Found</h2>
                        <p class="mb-0">Sorry, but the page you are looking for does not exist.</p>
                    </div>
                    <a href="<?php echo home_url(); ?>" class="btn btn-primary mt-3">
                        <i class="fas fa-home me-2"></i>Return to Homepage
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php get_footer(); ?>