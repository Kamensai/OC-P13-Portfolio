<?php
$photos_per_page = 8;

$categories = get_terms(
    array(
        'taxonomy'   => 'categorie',
        'hide_empty' => true,
    )
);

$formats = get_terms(
    array(
        'taxonomy'   => 'format',
        'hide_empty' => true,
    )
);

$photos_query = new WP_Query(
    array(
        'post_type'      => 'photo',
        'posts_per_page' => $photos_per_page,
        'post_status'    => 'publish',
        'paged'          => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    )
);
?>

<section
    class="photo-list js-photo-list"
    data-action="mota_ajax_photos"
    data-nonce="<?php echo esc_attr( wp_create_nonce( 'mota_photos_nonce' ) ); ?>"
    data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
>
    <form class="photo-list__filters js-photo-filters">
        <div class="photo-list__filters-left">
            <select class="photo-list__select js-photo-category" name="category">
                <option value="">Catégories</option>

                <?php foreach ( $categories as $category ) : ?>
                    <option  value="<?php echo esc_attr( $category->term_id ); ?>">
                        <?php echo esc_html( $category->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select class="photo-list__select js-photo-format" name="format">
                <option value="">Formats</option>

                <?php foreach ( $formats as $format ) : ?>
                    <option value="<?php echo esc_attr( $format->term_id ); ?>">
                        <?php echo esc_html( $format->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <select class="photo-list__select js-photo-order" name="order">
            <option value="DESC">Trier par</option>
            <option value="DESC">À partir des plus récentes</option>
            <option value="ASC">À partir des plus anciennes</option>
        </select>
    </form>

    <div class="photo-list__grid js-photo-list-grid">
        <?php if ( $photos_query->have_posts() ) : ?>
            <?php while ( $photos_query->have_posts() ) : ?>
                <?php $photos_query->the_post(); ?>

                <?php get_template_part( 'template-parts/photo-block' ); ?>

            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p class="photo-list__empty">Aucune photo disponible pour le moment.</p>
        <?php endif; ?>
    </div>

    <?php if ( $photos_query->max_num_pages > 1 ) : ?>
        <button
            class="photo-list__load-more js-load-more-photos"
            type="button"
            data-page="1"
            data-max-pages="<?php echo esc_attr( $photos_query->max_num_pages ); ?>"
        >
            Charger plus
        </button>
    <?php endif; ?>
</section>