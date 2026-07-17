<?php
/**
 * Template d’affichage d’un projet individuel.
 *
 * @package sai-theme
 */

get_header();
?>

<main id="primary" class="single-project">

    <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : ?>
            <?php
            the_post();

            /*
             * Récupération de l’identifiant du projet actuellement affiché.
             */
            $project_id = get_the_ID();

            /*
             * Récupération des champs personnalisés.
             *
             * Attention :
             * les chaînes 'url_github' et 'url_site' doivent correspondre
             * exactement aux noms de tes champs dans SCF.
             */
            $github_url = get_post_meta(
                $project_id,
                'url_github',
                true
            );

            $website_url = get_post_meta(
                $project_id,
                'url_site',
                true
            );

            /*
             * Récupération des taxonomies liées au projet.
             */
            $categories = get_the_terms(
                $project_id,
                'categorie_projet'
            );

            $technologies = get_the_terms(
                $project_id,
                'technologie'
            );
            ?>

            <article
                id="post-<?php the_ID(); ?>"
                <?php post_class( 'single-project__article' ); ?>
            >

                <header class="single-project__header">

                    <p class="single-project__eyebrow">
                        Étude de cas
                    </p>

                    <h1 class="single-project__title">
                        <?php the_title(); ?>
                    </h1>

                    <?php
                    /*
                     * Les catégories sont affichées uniquement
                     * si WordPress en a trouvé.
                     */
                    if (
                        $categories
                        && ! is_wp_error( $categories )
                    ) :
                        ?>
                        <ul
                            class="single-project__categories"
                            aria-label="Catégories du projet"
                        >
                            <?php foreach ( $categories as $category ) : ?>

                                <li class="single-project__category">
                                    <?php echo esc_html( $category->name ); ?>
                                </li>

                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                </header>

                <?php if ( has_post_thumbnail() ) : ?>

                    <figure class="single-project__visual">

                        <?php
                        the_post_thumbnail(
                            'large',
                            array(
                                'class'         => 'single-project__image',
                                'loading'       => 'eager',
                                'fetchpriority' => 'high',
                                'sizes'         => '(max-width: 768px) 100vw, 1200px',
                            )
                        );
                        ?>

                    </figure>

                <?php endif; ?>

                <div class="single-project__layout">

                    <section
                        class="single-project__content"
                        aria-labelledby="single-project-description-title"
                    >

                        <h2
                            id="single-project-description-title"
                            class="single-project__section-title"
                        >
                            Le projet
                        </h2>

                        <div class="single-project__description">
                            <?php the_content(); ?>
                        </div>

                    </section>

                    <aside
                        class="single-project__sidebar"
                        aria-label="Informations complémentaires du projet"
                    >

                        <?php
                        if (
                            $technologies
                            && ! is_wp_error( $technologies )
                        ) :
                            ?>

                            <div class="single-project__information">

                                <h2 class="single-project__information-title">
                                    Technologies
                                </h2>

                                <ul class="single-project__technologies">

                                    <?php foreach ( $technologies as $technology ) : ?>

                                        <li class="single-project__technology">
                                            <?php echo esc_html( $technology->name ); ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            </div>

                        <?php endif; ?>

                        <?php if ( $github_url || $website_url ) : ?>

                            <div class="single-project__links">

                                <?php if ( $website_url ) : ?>

                                    <a
                                        class="single-project__button single-project__button--primary"
                                        href="<?php echo esc_url( $website_url ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Voir le site

                                        <span aria-hidden="true">
                                            ↗
                                        </span>
                                    </a>

                                <?php endif; ?>

                                <?php if ( $github_url ) : ?>

                                    <a
                                        class="single-project__button single-project__button--secondary"
                                        href="<?php echo esc_url( $github_url ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Voir sur GitHub

                                        <span aria-hidden="true">
                                            ↗
                                        </span>
                                    </a>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                    </aside>

                </div>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <div class="single-project__empty">

            <h1>Projet introuvable</h1>

            <p>
                Aucun projet ne correspond à cette adresse.
            </p>

        </div>

    <?php endif; ?>

</main>

<?php get_footer(); ?>