<?php get_header(); ?>

<main id="primary" class="page-content">

    <div class="page-content__container">

        <?php
        if ( have_posts() ) :

            while ( have_posts() ) :
                the_post();
                ?>

                <article
                    id="post-<?php the_ID(); ?>"
                    <?php post_class( 'page-content__article' ); ?>
                >

                    <header class="page-content__header">
                        <h1 class="page-content__title">
                            <?php the_title(); ?>
                        </h1>
                    </header>

                    <div class="page-content__body">
                        <?php the_content(); ?>
                    </div>

                </article>

                <?php

            endwhile;

        endif;
        ?>

    </div>

</main>

<?php get_footer(); ?>