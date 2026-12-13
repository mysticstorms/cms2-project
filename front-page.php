<?php
/**
 * 1. Template hierarchy role: WordPress loads this template for the site's static front page (Settings -> Reading).
 * 2. Why separate file: The homepage has its own layout (bento hero, project cards, testimonials) that inner pages do not share.
 * 3. How it connects: Calls get_header() and get_footer(), loads template-parts/hero.php and template-parts/testimonials.php with get_template_part(), and prints the editable page content from the Loop.
 *
 * Layout: a row of Bootstrap pill tabs ("Overview", "Projects", "What people say") sits under the main menu.
 * All three sections are still printed by this file on the homepage; the tabs only show one at a time.
 */

get_header();

// Six project cards stored in an array of arrays and printed with foreach.
$projects = [
    ['title' => 'My Song Journal', 'tag' => 'Creative', 'text' => 'A JavaScript music journal app published on GitHub Pages.',               'url' => '#'],
    ['title' => 'CMS II Project theme',   'tag' => 'Web',      'text' => 'This custom classic WordPress theme, built from scratch.',        'url' => '#'],
    ['title' => 'Drupal 7 to AEM',        'tag' => 'Web',      'text' => 'Content analysis, information architecture and accessible components.', 'url' => '#'],
    ['title' => 'Connect 4 in Java',      'tag' => 'Software', 'text' => 'A two-player game with a clean class structure.',                  'url' => '#'],
    ['title' => 'Home Assistant homelab', 'tag' => 'Systems',  'text' => 'Mesh Wi-Fi, Raspberry Pi boards and home automation.',            'url' => '#'],
    ['title' => 'Ambient playlist videos','tag' => 'Creative', 'text' => 'Long-form cozy mixes published on YouTube.',                       'url' => '#'],
];
?>


<main id="main">
    <!-- Section tabs: Bootstrap nav-pills. Each button shows one tab-pane below (Bootstrap JS, enqueued in functions.php). -->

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
                <button class="nav-link" id="tab-contact" data-bs-toggle="pill" data-bs-target="#pane-contact" type="button" role="tab" aria-controls="pane-contact" aria-selected="false">Contact</button>
            </li>

        </ul>

    </nav>

    <div class="tab-content">

        <!-- section 1: hero banner (bento/card grid) + editable Home page content -->
        <div class="tab-pane fade show active" id="pane-overview" role="tabpanel" aria-labelledby="tab-overview" tabindex="0">

            <?php if (have_posts()) :
                while (have_posts()) : the_post();
                get_template_part('template-parts/hero');  
                if ('' !== trim(get_the_content())) : ?>
                
                <div class="home-content tile">
                            <?php the_content(); ?>
                        </div>

                    <?php endif; 
                 endwhile; 
                endif; ?>
        </div>

        <!-- Section 2: six Bootstrap project cards from the $projects array -->
        <div class="tab-pane fade" id="pane-projects" role="tabpanel" aria-labelledby="tab-projects" tabindex="0">
            <section class="cards-section" aria-labelledby="cards-heading">

                <h2 id="cards-heading">Projects</h2>
                <div class="row g-4">

                    <?php foreach ($projects as $project) : ?>
                        
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="card project-card h-100">
                                
                            <div class="ph card-img-top" aria-hidden="true">Project image</div>
                            <div class="card-body d-flex flex-column">
                                    
                                <span class="badge tag-badge align-self-start mb-2"><?php echo esc_html($project['tag']); ?></span>
                                    
                                <h3 class="card-title h5"><?php echo esc_html($project['title']); ?></h3>
                                    <p class="card-text flex-grow-1"><?php echo esc_html($project['text']); ?></p>
                                    <a class="btn btn-primary mt-2 align-self-start" href="<?php echo esc_url($project['url']); ?>">View project</a>
                            </div>
                            </article>
                        </div>
                    <?php 
                endforeach; 
                ?>
                </div>
            </section>
        </div>

        <!-- section 3: testimonials template part (array + foreach) -->
        <div class="tab-pane fade" id="pane-testimonials" role="tabpanel" aria-labelledby="tab-testimonials" tabindex="0">
            <?php get_template_part('template-parts/testimonials'); ?>
        </div>

                <!-- Section 4: the Contact page's content (form + info box), pulled in from WP Admin -->
        <?php $contact_page = get_page_by_path('contact'); // the page whose URL is /contact/ ?>
        <div class="tab-pane fade" id="pane-contact" role="tabpanel" aria-labelledby="tab-contact" tabindex="0">
            <?php if ($contact_page) : ?>
                <section aria-labelledby="contact-heading">
                    <h2 id="contact-heading"><?php echo esc_html(get_the_title($contact_page)); ?></h2>
                    <div class="page-content">
                        <?php echo apply_filters('the_content', $contact_page->post_content); ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
