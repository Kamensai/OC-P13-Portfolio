<?php
$hero_image_id = get_field('profil_image');
?>

<section class="home-hero" aria-labelledby="home-hero-title">
    <div class="home-hero__container">

        <div class="home-hero__content">
            <h1
                id="home-hero-title"
                class="home-hero__title"
            >
                Salut, moi c'est Saï
            </h1>

            <p class="home-hero__job">
                Développeur Wordpress
            </p>

            <p class="home-hero__description">
                Je conçois des sites web modernes, accessibles et adaptés
                aux besoins de chaque projet.
            </p>

            <div class="home-hero__actions">
                <button
                    class="home-hero__button home-hero__button--primary js-open-contact-modal"
                    type="button"
                >
                    Me contacter
                </button>

            </div>
        </div>

        <?php if ($hero_image_id) : ?>
            <div class="home-hero__visual">
                <?php
                echo wp_get_attachment_image(
                    $hero_image_id,
                    'large',
                    false,
                    [
                        'class'   => 'home-hero__image',
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                    ]
                );
                ?>
            </div>
        <?php endif; ?>

    </div>
</section>