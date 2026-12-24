<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header>
  <div class="container nav">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="brand-logo">
      <?php if (has_custom_logo()) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/logo.png'); ?>" alt="VPDL Careers" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
        <span class="brand-text" style="display:none;">VP<span>DL</span> Careers</span>
      <?php endif; ?>
    </a>

    <?php if (is_singular('vpdl_job')) : ?>
      <a href="<?php echo esc_url(home_url('/#jobs')); ?>" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        Back to All Jobs
      </a>
    <?php else : ?>
      <nav class="nav-links">
        <a href="<?php echo esc_url(home_url('/#jobs')); ?>">Open Roles</a>
        <a href="<?php echo esc_url(home_url('/#culture')); ?>">Culture</a>
        <a href="<?php echo esc_url(home_url('/#projects')); ?>">Projects</a>
        <a href="<?php echo esc_url(home_url('/#values')); ?>">Values</a>
        <a href="<?php echo esc_url(home_url('/#locations')); ?>">Offices</a>
      </nav>
      <a href="<?php echo esc_url(home_url('/#jobs')); ?>" class="btn btn-primary">
        View Open Roles
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    <?php endif; ?>
  </div>
</header>