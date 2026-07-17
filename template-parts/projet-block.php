<?php
$photo_id = get_the_ID();

$categories = get_the_terms( $photo_id, 'categorie_projet' );
$category_name = '';

if ( $categories && ! is_wp_error( $categories ) ) {
    $category_name = $categories[0]->name;
}

$full_image_url = '';

if ( has_post_thumbnail() ) {
    $full_image_url = wp_get_attachment_image_url( get_post_thumbnail_id( $photo_id ), 'full' );
}
?>

<article class="photo-block">
    <div class="photo-block__image-wrapper">
        <?php
        if ( has_post_thumbnail() ) {
            the_post_thumbnail(
                'large',
                array(
                    'class' => 'photo-block__image',
                )
            );
        }
        ?>

        <div class="photo-block__overlay">

            <a class="photo-block__eye" href="<?php the_permalink(); ?>" aria-label="Voir la photo">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/icon_eye.svg' ); ?>" alt="">
            </a>

            <button 
                class="photo-block__fullscreen js-lightbox-open" 
                type="button" aria-label="Afficher en plein écran"
                data-full="<?php echo esc_url( $full_image_url ); ?>"
                data-title="<?php echo esc_attr( get_the_title() ); ?>"
                data-category="<?php echo esc_attr( $category_name ); ?>"
                >
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/icon_fullscreen.svg' ); ?>" alt="">
            </button>

            <div class="photo-block__footer">
                <p class="photo-block__title"><?php the_title(); ?></p>

                <?php if ( $category_name ) : ?>
                    <p class="photo-block__category"><?php echo esc_html( $category_name ); ?></p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</article>