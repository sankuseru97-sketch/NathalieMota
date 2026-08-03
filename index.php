<?php get_header(); ?>

<main class="site-main">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="content-entry">
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>
    <?php endwhile; else : ?>
        <p>Aucun contenu à afficher.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>