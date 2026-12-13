<?php

/**
 * Template Part: Home page hero (the six-tile "bento" grid).
 * a. What this template part contains: The hero banner as six tiles: intro, featured project, career snapshot, stack, cat photo and side quests.
 * b. Why extracted instead of kept inline: It is the longest block on the homepage; a separate file keeps front-page.php readable and lets me edit tile content in one place.
 * c. Where it is called from: Inside the Loop in front-page.php via get_template_part('template-parts/hero').
 */

// Tile content lives in arrays so each list is printed with foreach.
$featured = [
    'title' => 'Interactive Blacksmith forge',
    'text'  => 'A JavaScript forge app, live on GitHub Pages.',
    'live'  => '#', // TODO: GitHub Pages URL
    'repo'  => '#', // TODO: GitHub repository URL
];

$career = [
    ['role' => 'Junior Web Advisor',               'where' => 'Corporate Communications & Web Services'],
    ['role' => 'Interactive Media Design',         'where' => 'Algonquin College, term 3'],
    ['role' => 'Drupal 7 to AEM migration',        'where' => 'UX, IA and WET-BOEW components'],
    ['role' => 'UX & project management courses',  'where' => 'LinkedIn Learning certificates'],
];

$stack       = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Java', 'MySQL', 'WordPress', 'Drupal', 'Adobe Experience Manager', 'Adobe Creative Cloud', 'Figma', 'Git'];

$side_quests = ['Home Assistant and Raspberry Pi homelab', 'Car, appliance and laptop repair', 'Ambient playlist videos on YouTube'];
?>


<section class="bento" aria-label="About me at a glance">

    <article class="tile tile-intro">
        <div>
            <p class="tile-label">// hello</p>
            <h1>
                <?php bloginfo('name'); ?>
            </h1>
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

    <article class="tile tile--green tile-feature">
        <p class="tile-label">// featured work</p>
        <?php
        // Banner image: uses the Home page's Featured Image when one is set (managed in WP Admin),
        // otherwise a file from assets/images/, otherwise a labelled placeholder.
        if (has_post_thumbnail()) {
            the_post_thumbnail('large', ['class' => 'tile-photo']);
        } else {
            echo cms2_theme_image('blacksmith.jpg', 'Screenshot of the Interactive Blacksmith app', 'Screenshot: Interactive Blacksmith');
        }
        ?>
        <h2 class="h5 mb-0"><?php echo esc_html($featured['title']); ?></h2>
        <p class="small mb-0"><?php echo esc_html($featured['text']); ?></p>
        <p class="small mb-0">
            <a href="<?php echo esc_url($featured['live']); ?>">Live demo</a> &middot;
            <a href="<?php echo esc_url($featured['repo']); ?>">GitHub</a>
        </p>
    </article>

    <article class="tile tile--brown tile-career">
        <p class="tile-label">// career snapshot</p>
        <ul class="career-list">
            <?php foreach ($career as $item) : ?>
                <li><strong><?php echo esc_html($item['role']); ?></strong><br><?php echo esc_html($item['where']); ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="btn btn-sm btn-light" href="<?php echo esc_url(home_url('/resume/')); ?>">Open resume</a>
    </article>

    <article class="tile tile-stack">
        <p class="tile-label">// stack</p>
        <?php foreach ($stack as $skill) : ?>
            <span class="tile-pill"><?php echo esc_html($skill); ?></span>
        <?php endforeach; ?>
    </article>

    <!-- Cat tile: flips on hover or keyboard focus (tabindex makes a tap focus it on phones). Pure CSS, no JavaScript. -->
    <div class="tile tile--flip tile-cats" tabindex="0" role="group" aria-label="Meet the cats: hover or focus to flip">
        <div class="flip-inner">
            <div class="flip-face flip-front">
                <p class="tile-label">// the co-workers</p>
                <?php echo cms2_theme_image('cats.jpg', 'My two cats on the couch', 'Photo: the two cats'); ?>
            </div>
            <div class="flip-face flip-back">
                <h2 class="h5 mb-0">Chief QA Supervisors</h2>
                <p class="small mb-0">[Cat 1] and [Cat 2]. Favourite napping spot: the warm keyboard.</p>
            </div>
        </div>
    </div>

    <article class="tile tile-side">
        <p class="tile-label">// side quests</p>
        <ul class="small ps-3 mb-0">
            <?php foreach ($side_quests as $quest) : ?>
                <li><?php echo esc_html($quest); ?></li>
            <?php endforeach; ?>
        </ul>
    </article>
</section>
