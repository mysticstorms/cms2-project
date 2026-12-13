<?php
/**
 * Template part: testimonials.php
 *
 * a. What's in it:
 *    My testimonials, stored as an array of arrays, and a foreach loop
 *    that turns each one into a Bootstrap card.
 *
 * b. Why I pulled it out into a template part:
 *    It keeps the quotes and the markup out of front-page.php, so it's
 *    easier to edit and I could reuse it on another page.
 *
 * c. Where it's called from:
 *    front-page.php, with get_template_part('template-parts/testimonials').
 */

// Each testimonial has a name, a role and the quote.
$testimonials = [
    [
        'name'  => 'Supervisor',
        'role'  => 'Web Services team',
        'quote' => 'I need to find you work at the speed you\'re going.',
    ],
    [
        'name'  => 'Instructor',
        'role'  => 'Algonquin College',
        'quote' => 'You are an amazing team player!',
    ],
    [
        'name'  => 'Classmate',
        'role'  => 'Group project',
        'quote' => 'You are our professional of the team.',
    ],
];
?>

<section aria-labelledby="testimonials-heading">

    <h2 id="testimonials-heading">What people say</h2>

    <div class="row g-4">
        <?php foreach ($testimonials as $item) : ?>
            <div class="col-12 col-md-4">

                <figure class="card testimonial-card h-100 p-3">
                    <blockquote class="blockquote mb-2">
                        <p class="mb-0">&ldquo;<?php echo esc_html($item['quote']); ?>&rdquo;</p>
                    </blockquote>

                    <figcaption class="blockquote-footer mt-auto mb-0">
                        <?php echo esc_html($item['name']); ?> &mdash;
                        <cite><?php echo esc_html($item['role']); ?></cite>
                    </figcaption>
                </figure>

            </div>
        <?php endforeach; ?>
    </div>

</section>
