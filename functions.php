<?php
if (!defined('ABSPATH')) exit;

/**
 * Theme Setup
 */
function vpdl_careers_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // 2 Dynamic Menus: Main Menu & Footer Menu
    register_nav_menus(array(
        'main_menu'   => __('Main Menu', 'vpdl-careers'),
        'footer_menu' => __('Footer Menu', 'vpdl-careers'),
    ));
}
add_action('after_setup_theme', 'vpdl_careers_setup');

/**
 * Enqueue Styles & Scripts
 */
function vpdl_careers_assets() {
    wp_enqueue_style('vpdl-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('vpdl-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    wp_enqueue_script('vpdl-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'vpdl_careers_assets');

/**
 * Register Custom Post Types: Job & Application
 */
function vpdl_register_cpts() {
    // 1. Jobs CPT
    register_post_type('vpdl_job', array(
        'labels' => array(
            'name'          => 'Jobs',
            'singular_name' => 'Job',
            'add_new_item'  => 'Add New Job',
            'edit_item'     => 'Edit Job',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'jobs'),
        'menu_icon'    => 'dashicons-businessman',
        'supports'     => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    ));

    // Department Taxonomy
    register_taxonomy('job_department', 'vpdl_job', array(
        'labels' => array(
            'name'          => 'Departments',
            'singular_name' => 'Department',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));

    // 2. Job Applications CPT (Admin only)
    register_post_type('vpdl_application', array(
        'labels' => array(
            'name'          => 'Applications',
            'singular_name' => 'Application',
        ),
        'public'          => false,
        'show_ui'         => true,
        'capability_type' => 'post',
        'menu_icon'       => 'dashicons-email-alt',
        'supports'        => array('title', 'editor', 'custom-fields'),
    ));
}
add_action('init', 'vpdl_register_cpts');

/**
 * Custom Meta Boxes for Job Details
 */
function vpdl_job_meta_boxes() {
    add_meta_box('vpdl_job_details', 'Job Details', 'vpdl_job_meta_callback', 'vpdl_job', 'normal', 'high');
}
add_action('add_meta_boxes', 'vpdl_job_meta_boxes');

function vpdl_job_meta_callback($post) {
    wp_nonce_field('vpdl_save_job_meta', 'vpdl_job_nonce');
    $fields = array(
        'location'         => 'Location (e.g., Remote, London, Newport)',
        'work_mode'        => 'Work Mode (e.g., Remote, Hybrid)',
        'job_type'         => 'Job Type (e.g., Full-time)',
        'salary'           => 'Salary (e.g., £50,000 – £65,000 or Competitive)',
        'experience'       => 'Experience Needed (e.g., 3+ Years)',
        'software'         => 'Core Software / Skills (e.g., Revit, AutoCAD, Rhino)',
        'responsibilities' => 'Primary Responsibilities (One per line)',
        'qualifications'   => 'Required Qualifications (One per line)',
        'benefits'         => 'Compensation & Benefits (One per line)',
    );
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $val = get_post_meta($post->ID, '_vpdl_' . $key, true);
        echo '<tr><th><label for="vpdl_' . esc_attr($key) . '">' . esc_html($label) . '</label></th><td>';
        if (in_array($key, array('responsibilities', 'qualifications', 'benefits'), true)) {
            echo '<textarea name="vpdl_' . esc_attr($key) . '" id="vpdl_' . esc_attr($key) . '" rows="4" class="large-text">' . esc_textarea($val) . '</textarea>';
        } else {
            echo '<input type="text" name="vpdl_' . esc_attr($key) . '" id="vpdl_' . esc_attr($key) . '" value="' . esc_attr($val) . '" class="regular-text" />';
        }
        echo '</td></tr>';
    }
    echo '</table>';
}

function vpdl_save_job_meta($post_id) {
    if (!isset($_POST['vpdl_job_nonce']) || !wp_verify_nonce($_POST['vpdl_job_nonce'], 'vpdl_save_job_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    $keys = array('location', 'work_mode', 'job_type', 'salary', 'experience', 'software', 'responsibilities', 'qualifications', 'benefits');
    foreach ($keys as $key) {
        if (isset($_POST['vpdl_' . $key])) {
            $value = in_array($key, array('responsibilities', 'qualifications', 'benefits'), true)
                ? sanitize_textarea_field($_POST['vpdl_' . $key])
                : sanitize_text_field($_POST['vpdl_' . $key]);
            update_post_meta($post_id, '_vpdl_' . $key, $value);
        }
    }
}
add_action('save_post_vpdl_job', 'vpdl_save_job_meta');

/**
 * Handle Job Application Form Submission
 */
function vpdl_handle_application() {
    if (!isset($_POST['vpdl_apply_nonce']) || !wp_verify_nonce($_POST['vpdl_apply_nonce'], 'vpdl_apply_action')) {
        wp_die('Security check failed.');
    }

    if (empty($_POST['gdpr_consent'])) {
        wp_die('Please agree to the Privacy Policy to submit your application.');
    }

    $job_title = sanitize_text_field($_POST['applied_role'] ?? 'General');
    $first     = sanitize_text_field($_POST['first_name'] ?? '');
    $last      = sanitize_text_field($_POST['last_name'] ?? '');
    $email     = sanitize_email($_POST['email'] ?? '');
    $phone     = sanitize_text_field($_POST['phone'] ?? '');
    $linkedin  = esc_url_raw($_POST['linkedin'] ?? '');
    $portfolio = esc_url_raw($_POST['portfolio'] ?? '');
    $work_auth = sanitize_text_field($_POST['work_auth'] ?? '');
    $notice    = sanitize_text_field($_POST['notice'] ?? '');
    $salary    = sanitize_text_field($_POST['salary_exp'] ?? '');
    $cover     = sanitize_textarea_field($_POST['cover_letter'] ?? '');

    $content  = "Role: $job_title\n";
    $content .= "Name: $first $last\nEmail: $email\nPhone: $phone\n";
    $content .= "LinkedIn: $linkedin\nPortfolio: $portfolio\n";
    $content .= "Right to Work: $work_auth\nNotice Period: $notice\nExpected Salary: $salary\n\n";
    $content .= "Cover Letter:\n$cover\n";

    $cv_url = '';
    $attachments = array();
    if (!empty($_FILES['resume']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        $allowed_mimes = array(
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        );
        $upload = wp_handle_upload($_FILES['resume'], array(
            'test_form' => false,
            'mimes'     => $allowed_mimes,
        ));
        if (isset($upload['error'])) {
            wp_die('Invalid file upload: ' . esc_html($upload['error']));
        }
        if (isset($upload['url'])) {
            $cv_url = $upload['url'];
            $attachments[] = $upload['file'];
            $content .= "\nCV File: $cv_url\n";
        }
    }

    // Save to WP Admin -> Applications
    wp_insert_post(array(
        'post_type'    => 'vpdl_application',
        'post_title'   => "$first $last - $job_title",
        'post_content' => $content,
        'post_status'  => 'publish',
    ));

    // Send email notification to admin
    $to = get_option('admin_email');
    $subject = "New Job Application: $job_title ($first $last)";
    wp_mail($to, $subject, $content, array('Content-Type: text/plain; charset=UTF-8'), $attachments);

    $redirect = wp_get_referer() ? add_query_arg('applied', '1', wp_get_referer()) : home_url('/');
    wp_safe_redirect($redirect);
    exit;
}
add_action('admin_post_nopriv_vpdl_submit_application', 'vpdl_handle_application');
add_action('admin_post_vpdl_submit_application', 'vpdl_handle_application');

/**
 * Flush Rewrite Rules on Theme Activation (No Demo Data Seeded)
 */
function vpdl_theme_activation() {
    vpdl_register_cpts();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'vpdl_theme_activation');