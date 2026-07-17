<?php
/**
 * Section des compétences de la page d'accueil.
 *
 * @package sai-theme
 */

$skills = array(
    array(
        'name' => 'HTML',
        'icon' => 'html5.svg',
    ),
    array(
        'name' => 'CSS',
        'icon' => 'css3.svg',
    ),
    array(
        'name' => 'JavaScript',
        'icon' => 'javascript.svg',
    ),
    array(
        'name' => 'Sass',
        'icon' => 'sass.svg',
    ),
    array(
        'name' => 'GitHub',
        'icon' => 'github.svg',
    ),
    array(
        'name' => 'WordPress',
        'icon' => 'wordpress.svg',
    ),
    array(
        'name' => 'PHP',
        'icon' => 'php.svg',
    ),
);
?>

<section
    id="competences"
    class="home-skills"
    aria-labelledby="home-skills-title"
>
    <div class="home-skills__container">

    <h2
        id="home-skills-title"
        class="home-skills__title"
    >
        Mes compétences
    </h2>

        <ul
            class="home-skills__list"
            aria-label="Technologies maîtrisées"
        >
            <?php foreach ( $skills as $skill ) : ?>
                <li class="home-skills__item">

                    <div class="home-skills__icon-wrapper">
                        <img
                            class="home-skills__icon"
                            src="<?php echo esc_url(
                                get_template_directory_uri()
                                . '/assets/images/skills/'
                                . $skill['icon']
                            ); ?>"
                            alt=""
                            width="72"
                            height="72"
                            loading="lazy"
                        >
                    </div>

                    <span class="home-skills__name">
                        <?php echo esc_html( $skill['name'] ); ?>
                    </span>

                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>