<?php get_header(); ?>
<main class="legal-container">
  <?php while (have_posts()) : the_post(); ?>
    <article class="legal-card">
      <h1><?php the_title(); ?></h1>
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
