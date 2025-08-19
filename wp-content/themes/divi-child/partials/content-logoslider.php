<?php if( have_rows('logo_gallery') ): ?>
    <div class="swiper-container swiper-logo">
        <div class="swiper-wrapper">
            <?php 
            $images = get_field('logo_gallery');
            if( $images ): ?>
                <?php foreach( $images as $image ): ?>
                    <div class="swiper-slide">
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <!-- Add Navigation -->
        <div class="swiper-button-next swiper-logo-next"></div>
        <div class="swiper-button-prev swiper-logo-prev"></div>
    </div>
<?php endif; ?>