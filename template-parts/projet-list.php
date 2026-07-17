<?php
$projets_per_page = 8;

$categories = get_terms(
    array(
        'taxonomy'   => 'categorie_projet',
        'hide_empty' => true,
    )
);

$technologies = get_terms(
    array(
        'taxonomy'   => 'technologie',
        'hide_empty' => true,
    )
);

$projets_query = new WP_Query(
    array(
        'post_type'      => 'projet',
        'posts_per_page' => $projets_per_page,
        'post_status'    => 'publish',
        'paged'          => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    )
);
?>

<section
    class="photo-list js-photo-list"
    data-action="sai_ajax_projets"
    data-nonce="<?php echo esc_attr( wp_create_nonce( 'sai_projets_nonce' ) ); ?>"
    data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
>
<h2 class="photo-list__title">Projets</h2>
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

            <select class="photo-list__select js-photo-format" name="technology">
                <option value="">Technologies</option>

                <?php foreach ( $technologies as $technology ) : ?>
                    <option value="<?php echo esc_attr( $technology->term_id ); ?>">
                        <?php echo esc_html( $technology->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <select class="photo-list__select js-photo-order" name="order">
            <option value="DESC">Trier par</option>
            <option value="DESC">À partir des plus récents</option>
            <option value="ASC">À partir des plus anciens</option>
        </select>
    </form>

    <div class="photo-list__grid js-photo-list-grid">
        <?php if ( $projets_query->have_posts() ) : ?>
            <?php while ( $projets_query->have_posts() ) : ?>
                <?php $projets_query->the_post(); ?>

                <?php get_template_part( 'template-parts/projet-block' ); ?>

            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p class="photo-list__empty">Aucun projet disponible pour le moment.</p>
        <?php endif; ?>
    </div>

    <?php if ( $projets_query->max_num_pages > 1 ) : ?>
        <button
            class="photo-list__load-more js-load-more-photos"
            type="button"
            data-page="1"
            data-max-pages="<?php echo esc_attr( $projets_query->max_num_pages ); ?>"
        >
            Charger plus
        </button>
    <?php endif; ?>
</section>