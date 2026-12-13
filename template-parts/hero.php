<?php
/**
 * Template part: hero.php (the bento grid at the top of my homepage)
 *
 * a. What's in it:
 *    The hero banner, split into 6 tiles: intro, featured project,
 *    career snapshot, my stack, the cat flip card and side quests.
 *
 * b. Why I pulled it out into a template part:
 *    It's the longest chunk of my homepage. Keeping it here makes
 *    front-page.php way easier to read, and I can edit the tiles in one place.
 *
 * c. Where it's called from:
 *    front-page.php, inside the Loop, with get_template_part('template-parts/hero').
 */

// Tile content. Lists are in arrays so I can loop through them.
$featured = [
    'title' => 'My Song Journal',
    'text'  => 'A JavaScript music journal app, live on GitHub Pages.',
    'live'  => '#',
    'repo'  => '#',
];

$career = [
    ['role' => 'Junior Web Advisor',              'where' => 'Corporate Communications & Web Services'],
    ['role' => 'Interactive Media Design',        'where' => 'Algonquin College, term 3'],
    ['role' => 'Drupal 7 to AEM migration',       'where' => 'UX, IA and WET-BOEW components'],
    ['role' => 'UX & project management courses', 'where' => 'LinkedIn Learning certificates'],
];

$stack = [
    'HTML',
    'CSS',
    'JavaScript',
    'PHP',
    'MySQL',
    'Java',
    'WordPress',
    'Drupal',
    'Adobe Experience Manager',
    'Adobe Creative Suite',
    'Figma',
];

$side_quests = [
    'Home Assistant and Raspberry Pi homelab',
    'Car, appliance and laptop repair',
    'Ambient playlist videos on YouTube',
];
?>

<section class="bento" aria-label="About me at a glance">

    <!-- Intro tile -->
    <article class="tile tile-intro">
        <div>
            <p class="tile-label">// hello</p>

            <h1><?php bloginfo('name'); ?></h1>

            <p class="lead">Interactive media student and junior web advisor. I build accessible sites, migrations and small tools, then go home and tinker with a homelab.</p>

            <span class="tile-pill">Bilingual EN / FR</span>
            <span class="tile-pill">Algonquin IMD</span>
            <span class="tile-pill">Quebec, Canada</span>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
            <a class="btn btn-primary" href="<?php echo esc_url(home_url('/resume/')); ?>">View full resume</a>
            <a class="btn btn-outline-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Get in touch</a>
        </div>
    </article>


    <!-- Featured project tile -->
    <article class="tile tile--green tile-feature">
        <p class="tile-label">// featured work</p>

        <?php
        // If the Home page has a featured image I use that.
        // If not, I use the screenshot in assets/images/.
        if (has_post_thumbnail()) {
            the_post_thumbnail('large', ['class' => 'tile-photo']);
        } else {
            echo cms2_theme_image('mysongjournal.jpg', 'Screenshot of the My Song Journal app', 'Screenshot: My Song Journal App');
        }
        ?>

        <h2 class="h5 mb-0"><?php echo esc_html($featured['title']); ?></h2>

        <p class="small mb-0"><?php echo esc_html($featured['text']); ?></p>

        <p class="small mb-0">
            <a href="<?php echo esc_url($featured['live']); ?>">Live demo</a>
            &middot;
            <a href="<?php echo esc_url($featured['repo']); ?>">GitHub</a>
        </p>
    </article>


    <!-- Career timeline tile -->
    <article class="tile tile--brown tile-career">
        <p class="tile-label">// career snapshot</p>

        <ul class="career-list">
            <?php foreach ($career as $item) : ?>
                <li>
                    <strong><?php echo esc_html($item['role']); ?></strong><br>
                    <?php echo esc_html($item['where']); ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <a class="btn btn-sm btn-light" href="<?php echo esc_url(home_url('/resume/')); ?>">Open resume</a>
    </article>


    <!-- Stack tile -->
    <article class="tile tile-stack">
        <p class="tile-label">// stack</p>

        <?php foreach ($stack as $skill) : ?>
            <span class="tile-pill"><?php echo esc_html($skill); ?></span>
        <?php endforeach; ?>
    </article>


    <!-- Cat tile. Flips when you hover or tab to it (tabindex lets phones tap it). CSS only. -->
    <div class="tile tile--flip tile-cats" tabindex="0" role="group" aria-label="Meet the cats: hover or focus to flip">
        <div class="flip-inner">

            <div class="flip-face flip-front">
                <p class="tile-label">// the co-workers</p>
                <?php echo cms2_theme_image('cats.png', 'My two cats', 'Photo: the two cats'); ?>
            </div>

            <div class="flip-face flip-back">
                <h2 class="h5 mb-0">Chief QA Supervisors</h2>
                <p class="small mb-0">Finch and Psycho. Favourite napping spot: my warm laptop keyboard.</p>
            </div>

        </div>
    </div>


    <!-- Side quests tile -->
    <article class="tile tile-side">
        <p class="tile-label">// side quests</p>

        <ul class="small ps-3 mb-0">
            <?php foreach ($side_quests as $quest) : ?>
                <li><?php echo esc_html($quest); ?></li>
            <?php endforeach; ?>
        </ul>
    </article>

</section>
