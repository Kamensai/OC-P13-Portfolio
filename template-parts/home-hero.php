<?php
$hero_image_id = get_field('hero_image');
?>

<section class="home-hero">
    <?php
    if ($hero_image_id) {
        echo wp_get_attachment_image(
            $hero_image_id,
            'full',
            false,
            [
                'class' => 'home-hero__image',
            ]
        );
    }
    ?>

    <h1 class="home-hero__title">Photographe Event</h1>
</section>