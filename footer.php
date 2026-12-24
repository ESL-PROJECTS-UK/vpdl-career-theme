<footer>
  <div class="container footer-plain">
    <span>© <?php echo date('Y'); ?> Volume Planning & Developments Ltd (Company No: 08456916)</span>
    <?php
      wp_nav_menu(array(
          'theme_location' => 'footer_menu',
          'container'      => false,
          'menu_class'     => 'footer-links',
          'fallback_cb'    => false,
      ));
    ?>
    <span><a href="mailto:vpdl.uk@gmail.com">vpdl.uk@gmail.com</a> • +44 (0) 3333 44 5807</span>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>