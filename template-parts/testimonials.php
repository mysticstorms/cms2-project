<?php
/**
 * Template Part: Testimonials (template-parts/testimonials.php)
 * a. What this template part contains: A PHP array of testimonials (array of arrays) and a foreach loop that prints each quote as a Bootstrap card.
 * b. Why extracted instead of kept inline: Separates the data and markup from front-page.php, so it is easy to edit and can be reused on another page.
 * c. Where it is called from: front-page.php via get_template_part('template-parts/testimonials').
 *
 * TODO: replace the placeholder quotes with real feedback before submitting.
 */
$testimonials = [
    [
        'name'  => 'Colleague',
        'role'  => 'Web Services team',
        'quote' => 'Placeholder: replace with a real line from a supervisor or teammate.',
    ],
    [
        'name'  => 'Instructor',
        'role'  => 'Algonquin College',
        'quote' => 'Placeholder: replace with real feedback from an instructor.',
    ],
    [
        'name'  => 'Classmate',
        'role'  => 'Group project',
        'quote' => 'Placeholder: replace with a comment about working together.',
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
                        <?php echo esc_html($item['name']); ?> &mdash; <cite><?php echo esc_html($item['role']); ?></cite>
                    </figcaption>
                </figure>
            </div>
        <?php endforeach; ?>
    </div>
</section>
