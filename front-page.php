<?php get_header(); ?>
<?php
$hero_bg = get_template_directory_uri() . '/assets/images/d.jpg';
$jobs_query = new WP_Query(array(
    'post_type'      => 'vpdl_job',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
));
$depts = get_terms(array(
    'taxonomy'   => 'job_department',
    'hide_empty' => true,
));
?>

<!-- Hero -->
<section class="hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
  <div class="container hero-grid">
    <div>
      <span class="hero-badge">Careers at VPDL • Since 2013</span>
      <h1>Build the Future of <span>Planning, Architecture</span> & Engineering</h1>
      <p>Join our multidisciplinary team of chartered structural engineers, town planners, BIM designers, and project managers delivering residential and commercial projects across the UK and internationally.</p>
      <div class="hero-actions">
        <a href="#jobs" class="btn btn-primary">Explore Open Positions</a>
        <a href="#culture" class="btn btn-outline">View Our Work</a>
      </div>
    </div>

    <div class="hero-visual">
      <div class="glass-card accent-red">
        <div class="num">£28M+</div>
        <span>Delivered Project GDV</span>
      </div>
      <div class="glass-card accent-purple">
        <div class="num">2013</div>
        <span>Active UK Track Record</span>
      </div>
      <div class="glass-card accent-blue">
        <div class="num">4 Hubs</div>
        <span>London, Newport, Bristol, North</span>
      </div>
      <div class="glass-card accent-red">
        <div class="num">5 Units</div>
        <span>Under One Accountable Roof</span>
      </div>
    </div>
  </div>
</section>

<!-- Open Roles Section -->
<section id="jobs" class="jobs-section">
  <div class="container">
    <div class="section-head">
      <span class="live-pill"><span class="live-dot"></span> Actively Hiring • <span id="roleCount"><?php echo esc_html($jobs_query->found_posts); ?></span> Open Roles</span>
      <h2>Find Your Next Role at VPDL</h2>
      <p>Filter by department or location, then click any role to view details and apply directly.</p>
    </div>

    <div class="filters-bar">
      <input type="text" id="searchInput" placeholder="Search job title (e.g. BIM, Precast, Rhino, Accountant)...">
      <select id="deptFilter">
        <option value="all">All Departments</option>
        <?php if (!is_wp_error($depts)) : foreach ($depts as $dept) : ?>
          <option value="<?php echo esc_attr($dept->name); ?>"><?php echo esc_html($dept->name); ?></option>
        <?php endforeach; endif; ?>
      </select>
      <select id="locFilter">
        <option value="all">All Locations</option>
        <option value="Remote">Remote</option>
        <option value="London">London</option>
        <option value="Newport">Newport</option>
        <option value="Bristol">Bristol</option>
        <option value="Dhaka Desk / Remote">Dhaka Desk / Remote</option>
      </select>
    </div>

    <div class="jobs-grid" id="jobsGrid">
      <?php if ($jobs_query->have_posts()) : while ($jobs_query->have_posts()) : $jobs_query->the_post();
        $terms = get_the_terms(get_the_ID(), 'job_department');
        $dept_name = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : 'General';
        $location = get_post_meta(get_the_ID(), '_vpdl_location', true) ?: 'Remote';
        $work_mode = get_post_meta(get_the_ID(), '_vpdl_work_mode', true) ?: 'Remote';
        $job_type = get_post_meta(get_the_ID(), '_vpdl_job_type', true) ?: 'Full-time';
        $salary = get_post_meta(get_the_ID(), '_vpdl_salary', true) ?: 'Competitive';
        $is_remote = stripos($location, 'remote') !== false || stripos($work_mode, 'remote') !== false;
      ?>
        <a href="<?php the_permalink(); ?>" class="job-card"
           data-title="<?php echo esc_attr(get_the_title()); ?>"
           data-dept="<?php echo esc_attr($dept_name); ?>"
           data-loc="<?php echo esc_attr($location); ?>">
          <div>
            <div class="job-top">
              <span class="job-dept"><?php echo esc_html($dept_name); ?></span>
              <span class="job-salary"><?php echo esc_html($salary); ?></span>
            </div>
            <h3>
              <?php the_title(); ?>
              <?php if ($is_remote) : ?><span class="job-badge-remote">Remote</span><?php endif; ?>
            </h3>
            <div class="job-meta">
              <span class="meta-item"><?php echo esc_html($location); ?></span>
              <span class="meta-item"><?php echo esc_html($job_type . ' • ' . $work_mode); ?></span>
            </div>
          </div>
          <div class="job-footer">
            <span class="job-cta">View Details & Apply →</span>
          </div>
        </a>
      <?php endwhile; wp_reset_postdata(); else : ?>
        <p style="grid-column:1/-1; text-align:center;">No open roles found right now.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Culture -->
<section id="culture">
  <div class="container split">
    <div>
      <div class="section-kicker">Working at VPDL</div>
      <h2 style="font-size:2.2rem; color:var(--black); margin-bottom:16px;">One Integrated Team. Real Impact.</h2>
      <p style="color:var(--muted); margin-bottom:14px;">At Volume Planning and Developments Ltd (VPDL), architects, structural engineers, town planners, party wall surveyors, and JCT project managers collaborate directly from day one.</p>
      <div class="pill-row">
        <span>Hybrid & Remote</span>
        <span>BIM & Revit</span>
        <span>Eurocode Rigour</span>
        <span>Chartership Support</span>
      </div>
    </div>
    <div class="culture-collage">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/1.jpg'); ?>" alt="VPDL 3D Proposal">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/2.jpg'); ?>" alt="VPDL Extension Design">
    </div>
  </div>
</section>

<!-- Office Locations -->
<section id="locations">
  <div class="container">
    <div class="section-head">
      <div class="section-kicker">Office Locations</div>
      <h2>Where We Work</h2>
    </div>
    <div class="tabs" id="officeTabs">
      <button class="tab-btn active" data-office="london">London Head Office</button>
      <button class="tab-btn" data-office="newport">South Wales & Newport</button>
      <button class="tab-btn" data-office="bristol">Bristol & West</button>
      <button class="tab-btn" data-office="north">Northern England</button>
      <button class="tab-btn" data-office="dhaka">Dhaka Desk</button>
    </div>
    <div class="office-panel" id="officePanel">
      <h3>London Head Office</h3>
      <p>ESL Office 256B, 182-184 High Street North, London, E6 2JA, UK</p>
      <p style="margin-top:8px; font-weight:600; color:var(--purple);">Executive Desk • Planning, Architecture & Party Wall</p>
    </div>
  </div>
</section>

<?php get_footer(); ?>