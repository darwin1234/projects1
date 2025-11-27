<?php 
/*
    Template Name: Page Full Width
*/
get_header(); 
?>

    <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>">
                        
                        <!-- Page Header -->
                        <header class="page-header">
                           
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="featured-image">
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

<?php get_footer(); ?>