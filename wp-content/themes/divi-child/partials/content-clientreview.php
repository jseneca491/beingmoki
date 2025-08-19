<?php if( have_rows('client_review') ): ?>
    <div class="swiper-container swiper-testimonial">
        <div class="swiper-wrapper">
            <?php while( have_rows('client_review') ): the_row(); 
                $testimonial = get_sub_field('testimonial');
                $client_name = get_sub_field('client_name');
                $sub_title = get_sub_field('sub_title');
            ?>
                <div class="swiper-slide">
                    <div class="testimonial-content">
                        <p class="testimonial"><?php echo esc_html($testimonial); ?></p>
                        <p class="client-name"><?php echo esc_html($client_name); ?></p>
                        <p class="sub-title"><?php echo esc_html($sub_title); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <!-- Add Navigation -->
        <div class="swiper-button-next swiper-testimonial-next"></div>
        <div class="swiper-button-prev swiper-testimonial-next"></div>
    </div>
<?php endif; ?>