<?php
/**
 * front-page.php
 *
 * 1. Role in the template hierarchy:
 *    WordPress uses this for my homepage, because Home is set as the
 *    static front page in Settings > Reading. It wins over page.php and index.php.
 *
 * 2. Why it's its own file:
 *    My homepage looks different from every other page: the bento hero,
 *    project cards, testimonials and the tab buttons.
 *
 * 3. How it connects:
 *    Uses get_header() and get_footer(). Pulls in template-parts/hero.php and
 *    template-parts/testimonials.php with get_template_part(). The Inspo and
 *    Contact tabs pull in the content of those pages from WP Admin.
 *
 * The homepage has 5 tabs: Overview, Projects, Testimonials, Inspo and Contact.
 * Everything is still on this one page, the tabs just show one section at a time.
 */

get_header();

// My 6 project cards. I loop through these further down.
$projects = [
    [
        'title' => 'My Song Journal',
        'tag'   => 'Creative',
        'text'  => 'A JavaScript music journal app published on GitHub Pages.',
        'url'   => '#',
    ],
    [
        'title' => 'CMS II Project theme',
        'tag'   => 'Web',
        'text'  => 'This custom classic WordPress theme, built from scratch.',
        'url'   => '#',
    ],
    [
        'title' => 'Drupal 7 to AEM',
        'tag'   => 'Web',
        'text'  => 'Content analysis, information architecture and accessible components.',
        'url'   => '#',
    ],
    [
        'title' => 'Connect 4 in Java',
        'tag'   => 'Software',
        'text'  => 'A two-player game with a clean class structure.',
        'url'   => '#',
    ],
    [
        'title' => 'Home Assistant homelab',
        'tag'   => 'Systems',
        'text'  => 'Mesh Wi-Fi, Raspberry Pi boards and home automation.',
        'url'   => '#',
    ],
    [
        'title' => 'Ambient playlist videos',
        'tag'   => 'Creative',
        'text'  => 'Long-form cozy mixes published on YouTube.',
        'url'   => '#',
    ],
];

// The Inspo and Contact pages, found by their URL slug.
$inspo_page   = get_page_by_path('my-design-inspo');
$contact_page = get_page_by_path('contact');
?>

<main id="main">

    <!-- Tab buttons. Bootstrap's JS (loaded in functions.php) does the switching. -->
    <nav class="section-tabs" aria-label="Homepage sections">
        <ul class="nav nav-pills" id="home-tabs" role="tablist">

            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-overview" data-bs-toggle="pill" data-bs-target="#pane-overview" type="button" role="tab" aria-controls="pane-overview" aria-selected="true">Overview</button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-projects" data-bs-toggle="pill" data-bs-target="#pane-projects" type="button" role="tab" aria-controls="pane-projects" aria-selected="false">Projects</button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-testimonials" data-bs-toggle="pill" data-bs-target="#pane-testimonials" type="button" role="tab" aria-controls="pane-testimonials" aria-selected="false">Testimonials</button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-inspo" data-bs-toggle="pill" data-bs-target="#pane-inspo" type="button" role="tab" aria-controls="pane-inspo" aria-selected="false">Inspo</button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-contact" data-bs-toggle="pill" data-bs-target="#pane-contact" type="button" role="tab" aria-controls="pane-contact" aria-selected="false">Contact</button>
            </li>

        </ul>
    </nav>


    <div class="tab-content">

        <!-- Tab 1: Overview. The bento hero + anything I write on the Home page. -->
        <div class="tab-pane fade show active" id="pane-overview" role="tabpanel" aria-labelledby="tab-overview" tabindex="0">

            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>

                    <?php get_template_part('template-parts/hero'); ?>

                    <?php // Only show this box if the Home page actually has text in it. ?>
                    <?php if ('' !== trim(get_the_content())) : ?>
                        <div class="home-content tile">
                            <?php the_content(); ?>
                        </div>
                    <?php endif; ?>

                <?php endwhile; ?>
            <?php endif; ?>

        </div>


        <!-- Tab 2: Projects. 6 Bootstrap cards from the $projects array. -->
        <div class="tab-pane fade" id="pane-projects" role="tabpanel" aria-labelledby="tab-projects" tabindex="0">
            <section class="cards-section" aria-labelledby="cards-heading">

                <h2 id="cards-heading">Projects</h2>

                <div class="row g-4">
                    <?php foreach ($projects as $project) : ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="card project-card h-100">

                                <div class="ph card-img-top" aria-hidden="true">Project image</div>

                                <div class="card-body d-flex flex-column">
                                    <span class="badge tag-badge align-self-start mb-2">
                                        <?php echo esc_html($project['tag']); ?>
                                    </span>

                                    <h3 class="card-title h5">
                                        <?php echo esc_html($project['title']); ?>
                                    </h3>

                                    <p class="card-text flex-grow-1">
                                        <?php echo esc_html($project['text']); ?>
                                    </p>

                                    <a class="btn btn-primary mt-2 align-self-start" href="<?php echo esc_url($project['url']); ?>">View project</a>
                                </div>

                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>

            </section>
        </div>


        <!-- Tab 3: Testimonials (template part) -->
        <div class="tab-pane fade" id="pane-testimonials" role="tabpanel" aria-labelledby="tab-testimonials" tabindex="0">
            <?php get_template_part('template-parts/testimonials'); ?>
        </div>


        <!-- Tab 4: Inspo. Shows my "My Design Inspo" page. -->
        <div class="tab-pane fade" id="pane-inspo" role="tabpanel" aria-labelledby="tab-inspo" tabindex="0">
            <?php if ($inspo_page) : ?>
                <section aria-labelledby="inspo-heading">
                    <h2 id="inspo-heading">
                        <?php echo esc_html(get_the_title($inspo_page)); ?>
                    </h2>

                    <div class="page-content">
                        <?php echo apply_filters('the_content', $inspo_page->post_content); ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>


        <!-- Tab 5: Contact. Shows my Contact page (the form + info box). -->
        <div class="tab-pane fade" id="pane-contact" role="tabpanel" aria-labelledby="tab-contact" tabindex="0">
            <?php if ($contact_page) : ?>
                <section aria-labelledby="contact-heading">
                    <h2 id="contact-heading">
                        <?php echo esc_html(get_the_title($contact_page)); ?>
                    </h2>

                    <div class="page-content">
                        <?php
                        // the_content filter is what makes the form shortcode actually turn into a form here.
                        echo apply_filters('the_content', $contact_page->post_content);
                        ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>

    </div><!-- end tab-content -->

</main>

<?php get_footer(); ?>
