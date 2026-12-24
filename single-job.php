<?php get_header(); ?>
<?php
while (have_posts()) : the_post();
  $terms = get_the_terms(get_the_ID(), 'job_department');
  $dept_name = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : 'General';
  $location   = get_post_meta(get_the_ID(), '_vpdl_location', true) ?: 'Remote';
  $work_mode  = get_post_meta(get_the_ID(), '_vpdl_work_mode', true) ?: 'Remote';
  $job_type   = get_post_meta(get_the_ID(), '_vpdl_job_type', true) ?: 'Full-time';
  $salary     = get_post_meta(get_the_ID(), '_vpdl_salary', true) ?: 'Competitive';
  $experience = get_post_meta(get_the_ID(), '_vpdl_experience', true) ?: '2+ Years';
  $software   = get_post_meta(get_the_ID(), '_vpdl_software', true) ?: 'Revit / AutoCAD';
  $resp_raw   = get_post_meta(get_the_ID(), '_vpdl_responsibilities', true);
  $qual_raw   = get_post_meta(get_the_ID(), '_vpdl_qualifications', true);
  $ben_raw    = get_post_meta(get_the_ID(), '_vpdl_benefits', true);
  $hero_bg    = get_template_directory_uri() . '/assets/images/d.jpg';
?>

<section class="job-hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
  <div class="hero-inner">
    <span class="dept-badge"><?php echo esc_html($dept_name); ?></span>
    <h1 class="job-title"><?php the_title(); ?></h1>
    <div class="hero-meta">
      <span class="hero-pill"><?php echo esc_html($location . ' (' . $work_mode . ')'); ?></span>
      <span class="hero-pill"><?php echo esc_html($job_type); ?></span>
      <span class="hero-pill"><?php echo esc_html($salary); ?></span>
    </div>
  </div>
</section>

<main class="layout">
  <div>
    <?php if (isset($_GET['applied']) && $_GET['applied'] === '1') : ?>
      <div class="alert-success">Application submitted successfully! Our recruitment desk will review your profile shortly.</div>
    <?php endif; ?>

    <div class="highlights-grid">
      <div class="hl-box"><div class="hl-label">Experience</div><div class="hl-value"><?php echo esc_html($experience); ?></div></div>
      <div class="hl-box"><div class="hl-label">Work Mode</div><div class="hl-value"><?php echo esc_html($work_mode); ?></div></div>
      <div class="hl-box"><div class="hl-label">Core Software</div><div class="hl-value"><?php echo esc_html($software); ?></div></div>
    </div>

    <div class="content-card">
      <h2><span class="heading-bar"></span>About the Role</h2>
      <?php the_content(); ?>
    </div>

    <?php if ($resp_raw) : ?>
    <div class="content-card">
      <h2><span class="heading-bar"></span>Primary Responsibilities</h2>
      <ul class="check-list">
        <?php foreach (array_filter(array_map('trim', explode("
", $resp_raw))) as $line) : ?>
          <li><span><?php echo esc_html($line); ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <?php if ($qual_raw) : ?>
    <div class="content-card">
      <h2><span class="heading-bar"></span>Required Qualifications</h2>
      <ul class="check-list">
        <?php foreach (array_filter(array_map('trim', explode("
", $qual_raw))) as $line) : ?>
          <li><span><?php echo esc_html($line); ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <?php if ($ben_raw) : ?>
    <div class="content-card">
      <h2><span class="heading-bar"></span>Compensation & Benefits</h2>
      <ul class="check-list">
        <?php foreach (array_filter(array_map('trim', explode("
", $ben_raw))) as $line) : ?>
          <li><span><?php echo esc_html($line); ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <section class="apply-card" id="apply">
      <div class="apply-header">
        <div><h2>Apply for <?php the_title(); ?></h2></div>
        <span class="req-note"><span>*</span> Required fields</span>
      </div>

      <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="vpdl_submit_application" />
        <input type="hidden" name="applied_role" value="<?php echo esc_attr(get_the_title()); ?>" />
        <?php wp_nonce_field('vpdl_apply_action', 'vpdl_apply_nonce'); ?>

        <div class="form-grid">
          <div class="form-group"><label>First Name <span class="star">*</span></label><input type="text" name="first_name" required /></div>
          <div class="form-group"><label>Last Name <span class="star">*</span></label><input type="text" name="last_name" required /></div>
          <div class="form-group"><label>Email <span class="star">*</span></label><input type="email" name="email" required /></div>
          <div class="form-group"><label>Phone <span class="star">*</span></label><input type="tel" name="phone" required /></div>
          <div class="form-group full">
            <label>Resume / CV <span class="star">*</span></label>
            <div class="file-upload-box">
              <input type="file" name="resume" accept=".pdf,.doc,.docx" required />
              <span class="file-hint">PDF, DOC, DOCX</span>
            </div>
          </div>
          <div class="form-group full"><label>Cover Letter</label><textarea name="cover_letter" rows="4"></textarea></div>
        </div>

        <hr class="divider" />

        <div class="form-grid">
          <div class="form-group"><label>LinkedIn Profile</label><input type="url" name="linkedin" /></div>
          <div class="form-group"><label>Portfolio Link</label><input type="url" name="portfolio" /></div>
          <div class="form-group">
            <label>Right to Work in the UK? <span class="star">*</span></label>
            <select name="work_auth" required>
              <option value="">Select...</option>
              <option value="Yes">Yes, full right to work</option>
              <option value="Sponsorship">Require sponsorship</option>
              <option value="Remote">Applying for Remote / Dhaka Desk</option>
            </select>
          </div>
          <div class="form-group"><label>Notice Period <span class="star">*</span></label><input type="text" name="notice" required /></div>
          <div class="form-group full"><label>Expected Salary</label><input type="text" name="salary_exp" /></div>
          <div class="form-group full">
            <label class="gdpr-check">
              <input type="checkbox" name="gdpr_consent" required />
              <span>I agree to the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank">Privacy Policy</a> and consent to VPDL storing my CV for recruitment purposes under UK GDPR.</span>
            </label>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-red" style="width:auto; padding:13px 34px;">Submit Application</button>
        </div>
      </form>
    </section>
  </div>

  <aside class="sidebar">
    <div class="summary-card">
      <h3>Role Overview</h3>
      <div class="summary-row"><span>Department</span><strong><?php echo esc_html($dept_name); ?></strong></div>
      <div class="summary-row"><span>Location</span><strong><?php echo esc_html($location); ?></strong></div>
      <div class="summary-row"><span>Work Mode</span><strong><?php echo esc_html($work_mode); ?></strong></div>
      <div class="summary-row"><span>Employment</span><strong><?php echo esc_html($job_type); ?></strong></div>
      <div class="summary-row"><span>Salary</span><strong><?php echo esc_html($salary); ?></strong></div>
      <a href="#apply" class="btn btn-red">Apply for This Role</a>
    </div>
  </aside>
</main>

<?php endwhile; get_footer(); ?>
