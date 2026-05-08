<?php
/**
 * Plugin Name: CDT Custom Features
 * Description: Table of Contents and Author features for Cairns Discovery Tours
 * Version: 2.7.0
 * Author: Muhammad Abdullah
 * Author URI: mailto:callmeabdullahashfaq@gmail.com
 */

if (!defined('ABSPATH')) exit;


// Enqueue styles and scripts
function cdt_enqueue_assets() {
    if (is_single() || is_singular('cdt_author')) {
        wp_enqueue_style('cdt-features', plugin_dir_url(__FILE__) . 'assets/style.css', array(), '1.0.0');
        wp_enqueue_script('cdt-toc', plugin_dir_url(__FILE__) . 'assets/toc.js', array('jquery'), '1.0.0', true);
    }
}
add_action('wp_enqueue_scripts', 'cdt_enqueue_assets');

// Table of Contents Shortcode
function cdt_table_of_contents($atts) {
    global $post;
    
    $content = $post->post_content;
    preg_match_all('/<h2[^>]*>(.*?)<\/h2>/i', $content, $matches);
    
    if (empty($matches[1])) {
        return '';
    }
    
    $toc = '<div class="cdt-toc" id="cdt-toc">';
    $toc .= '<div class="cdt-toc-header">';
    $toc .= '<h3 class="cdt-toc-title">Table of Contents</h3>';
    $toc .= '<button class="cdt-toc-toggle" aria-label="Toggle Table of Contents">−</button>';
    $toc .= '</div>';
    $toc .= '<ul class="cdt-toc-list">';
    
    foreach ($matches[1] as $index => $heading) {
        $heading_text = strip_tags($heading);
        $anchor = sanitize_title($heading_text);
        $number = $index + 1;
        $toc .= '<li><a href="#' . $anchor . '"><span class="toc-number">' . $number . ':</span> ' . $heading_text . '</a></li>';
    }
    
    $toc .= '</ul></div>';
    
    return $toc;
}
add_shortcode('cdt_toc', 'cdt_table_of_contents');

// Desktop/Tablet TOC (hidden on mobile)
function cdt_toc_desktop() {
    $toc = cdt_table_of_contents(array());
    return '<div class="cdt-toc-desktop">' . $toc . '</div>';
}
add_shortcode('cdt_toc_desktop', 'cdt_toc_desktop');

// Mobile TOC (hidden on desktop/tablet)
function cdt_toc_mobile() {
    $toc = cdt_table_of_contents(array());
    return '<div class="cdt-toc-mobile">' . $toc . '</div>';
}
add_shortcode('cdt_toc_mobile', 'cdt_toc_mobile');

// Add anchor IDs to H2 tags
function cdt_add_heading_anchors($content) {
    if (!is_single()) return $content;
    
    $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/i', function($matches) {
        $heading_text = strip_tags($matches[2]);
        $anchor = sanitize_title($heading_text);
        
        if (strpos($matches[1], 'id=') === false) {
            return '<h2' . $matches[1] . ' id="' . $anchor . '">' . $matches[2] . '</h2>';
        }
        return $matches[0];
    }, $content);
    
    return $content;
}
add_filter('the_content', 'cdt_add_heading_anchors', 10);

// Register Custom Post Type for Authors
function cdt_register_author_cpt() {
    register_post_type('cdt_author', array(
        'labels' => array(
            'name' => 'Authors',
            'singular_name' => 'Author',
            'add_new' => 'Add New Author',
            'add_new_item' => 'Add New Author',
            'edit_item' => 'Edit Author',
            'all_items' => 'All Authors'
        ),
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-admin-users',
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_position' => 25,
        'has_archive' => false,
        'rewrite' => array('slug' => 'author', 'with_front' => false)
    ));
}
add_action('init', 'cdt_register_author_cpt');

// Add Author Meta Fields
function cdt_author_cpt_meta_boxes() {
    add_meta_box('cdt_author_details', 'Author Details', 'cdt_author_details_callback', 'cdt_author', 'normal', 'high');
}
add_action('add_meta_boxes', 'cdt_author_cpt_meta_boxes');

function cdt_author_details_callback($post) {
    wp_nonce_field('cdt_author_details', 'cdt_author_nonce');
    
    $job_title = get_post_meta($post->ID, '_cdt_job_title', true);
    $linkedin = get_post_meta($post->ID, '_cdt_linkedin', true);
    $short_bio = get_post_meta($post->ID, '_cdt_short_bio', true);
    $page_title = get_post_meta($post->ID, '_cdt_page_title', true);
    $meta_description = get_post_meta($post->ID, '_cdt_meta_description', true);
    
    echo '<style>.cdt-field{margin-bottom:20px;}.cdt-field label{display:block;font-weight:600;margin-bottom:5px;}.cdt-shortcode-box{background:#f0f0f0;padding:15px;border:1px solid #ddd;border-radius:5px;margin:20px 0;}.cdt-shortcode-box code{background:#fff;padding:8px 12px;display:inline-block;font-size:14px;border:1px solid #ccc;border-radius:3px;}.cdt-copy-btn{margin-left:10px;}</style>';
    
    // Show shortcode if post is published
    if ($post->post_status === 'publish' && $post->ID) {
        echo '<div class="cdt-shortcode-box">';
        echo '<h3 style="margin-top:0;">📋 Author Shortcode (Copy & Use)</h3>';
        echo '<p><strong>Use this shortcode to display this author\'s information:</strong></p>';
        echo '<code id="author-shortcode">[cdt_author id="' . $post->ID . '"]</code>';
        echo '<button type="button" class="button cdt-copy-btn" onclick="copyShortcode()">Copy Shortcode</button>';
        echo '<p class="description" style="margin-top:10px;">Paste this shortcode in any page or post to display this author\'s card with photo, bio, and LinkedIn link.</p>';
        echo '</div>';
        
        echo '<script>
        function copyShortcode() {
            var code = document.getElementById("author-shortcode").textContent;
            navigator.clipboard.writeText(code).then(function() {
                var btn = document.querySelector(".cdt-copy-btn");
                btn.textContent = "✓ Copied!";
                setTimeout(function() { btn.textContent = "Copy Shortcode"; }, 2000);
            });
        }
        </script>';
    }
    
    echo '<div class="cdt-field"><label>Author Photo:</label>';
    echo '<p>Set as <strong>Featured Image</strong> (right sidebar) →</p></div>';
    
    echo '<div class="cdt-field"><label>Job Title:</label>';
    echo '<input type="text" name="cdt_job_title" value="' . esc_attr($job_title) . '" style="width:100%;" placeholder="e.g., Founder & Travel Expert" /></div>';
    
    echo '<div class="cdt-field"><label>LinkedIn URL:</label>';
    echo '<input type="url" name="cdt_linkedin" value="' . esc_url($linkedin) . '" style="width:100%;" placeholder="https://linkedin.com/in/username" /></div>';
    
    echo '<div class="cdt-field"><label>Short Bio (for author card):</label>';
    echo '<textarea name="cdt_short_bio" rows="3" style="width:100%;" placeholder="Brief 1-2 sentence description">' . esc_textarea($short_bio) . '</textarea>';
    echo '<p class="description">This appears in the author card at the bottom of blog posts</p></div>';
    
    echo '<div class="cdt-field"><label>Full Bio:</label>';
    echo '<p>Use the <strong>main content editor above</strong> for the full author biography</p>';
    echo '<p class="description">This appears on the author page</p></div>';
    
    echo '<hr style="margin:30px 0;">';
    echo '<h3>SEO Settings</h3>';
    
    echo '<div class="cdt-field"><label>Page Title (SEO):</label>';
    echo '<input type="text" name="cdt_page_title" value="' . esc_attr($page_title) . '" style="width:100%;" placeholder="Author Name | Job Title | Site Name" />';
    echo '<p class="description">Leave empty to use default: "[Author Name] - [Site Name]"</p></div>';
    
    echo '<div class="cdt-field"><label>Meta Description (SEO):</label>';
    echo '<textarea name="cdt_meta_description" rows="3" style="width:100%;" placeholder="Brief description for search engines (150-160 characters)">' . esc_textarea($meta_description) . '</textarea>';
    echo '<p class="description">Recommended length: 150-160 characters</p></div>';
    
    echo '<hr style="margin:30px 0;">';
    echo '<h3>Author Slug</h3>';
    echo '<p>The URL slug is automatically generated from the author name. Edit it in the <strong>Permalink</strong> section above if needed.</p>';
    echo '<p class="description">Example: <code>' . home_url('/author/') . sanitize_title($post->post_title) . '/</code></p>';
}

function cdt_save_author_details($post_id) {
    if (!isset($_POST['cdt_author_nonce']) || !wp_verify_nonce($_POST['cdt_author_nonce'], 'cdt_author_details')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    if (isset($_POST['cdt_job_title'])) {
        update_post_meta($post_id, '_cdt_job_title', sanitize_text_field($_POST['cdt_job_title']));
    }
    
    if (isset($_POST['cdt_linkedin'])) {
        update_post_meta($post_id, '_cdt_linkedin', esc_url_raw($_POST['cdt_linkedin']));
    }
    
    if (isset($_POST['cdt_short_bio'])) {
        update_post_meta($post_id, '_cdt_short_bio', sanitize_textarea_field($_POST['cdt_short_bio']));
    }
    
    if (isset($_POST['cdt_page_title'])) {
        update_post_meta($post_id, '_cdt_page_title', sanitize_text_field($_POST['cdt_page_title']));
    }
    
    if (isset($_POST['cdt_meta_description'])) {
        update_post_meta($post_id, '_cdt_meta_description', sanitize_textarea_field($_POST['cdt_meta_description']));
    }
}
add_action('save_post_cdt_author', 'cdt_save_author_details');

// Add shortcode column to Authors list
function cdt_author_columns($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['shortcode'] = 'Shortcode';
        }
    }
    return $new_columns;
}
add_filter('manage_cdt_author_posts_columns', 'cdt_author_columns');

function cdt_author_column_content($column, $post_id) {
    if ($column === 'shortcode') {
        echo '<code style="background:#f0f0f0;padding:5px 10px;border-radius:3px;font-size:12px;display:inline-block;">[cdt_author id="' . $post_id . '"]</code>';
        echo '<button type="button" class="button button-small" style="margin-left:8px;" onclick="copyToClipboard' . $post_id . '()">Copy</button>';
        echo '<script>
        function copyToClipboard' . $post_id . '() {
            navigator.clipboard.writeText(\'[cdt_author id="' . $post_id . '"]\').then(function() {
                alert(\'Shortcode copied!\');
            });
        }
        </script>';
    }
}
add_action('manage_cdt_author_posts_custom_column', 'cdt_author_column_content', 10, 2);

// Assign Author to Post
function cdt_add_author_selector_meta_box() {
    add_meta_box('cdt_select_author', 'Select Author', 'cdt_author_selector_callback', 'post', 'side', 'high');
}
add_action('add_meta_boxes', 'cdt_add_author_selector_meta_box');

function cdt_author_selector_callback($post) {
    wp_nonce_field('cdt_select_author', 'cdt_select_author_nonce');
    
    $selected_author = get_post_meta($post->ID, '_cdt_selected_author', true);
    
    $authors = get_posts(array(
        'post_type' => 'cdt_author',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    ));
    
    echo '<select name="cdt_selected_author" style="width:100%;">';
    echo '<option value="">-- Select Author --</option>';
    
    foreach ($authors as $author) {
        $selected = ($selected_author == $author->ID) ? 'selected' : '';
        echo '<option value="' . $author->ID . '" ' . $selected . '>' . esc_html($author->post_title) . '</option>';
    }
    
    echo '</select>';
}

function cdt_save_selected_author($post_id) {
    if (!isset($_POST['cdt_select_author_nonce']) || !wp_verify_nonce($_POST['cdt_select_author_nonce'], 'cdt_select_author')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    if (isset($_POST['cdt_selected_author'])) {
        update_post_meta($post_id, '_cdt_selected_author', intval($_POST['cdt_selected_author']));
    }
}
add_action('save_post_post', 'cdt_save_selected_author');

// Author header shortcode
function cdt_author_header() {
    global $post;
    
    $author_id = get_post_meta($post->ID, '_cdt_selected_author', true);
    
    if (!$author_id) return '';
    
    $author = get_post($author_id);
    if (!$author) return '';
    
    $author_name = $author->post_title;
    $author_image = get_the_post_thumbnail_url($author_id, 'thumbnail');
    $author_url = get_permalink($author_id);
    
    if (!$author_image) {
        $author_image = get_avatar_url(1, array('size' => 50));
    }
    
    $output = '<div class="cdt-author-header">';
    $output .= '<img src="' . esc_url($author_image) . '" alt="' . esc_attr($author_name) . '" class="cdt-author-avatar">';
    $output .= '<div class="cdt-author-info">';
    $output .= '<span class="cdt-author-label">Written by</span>';
    $output .= '<a href="' . esc_url($author_url) . '" class="cdt-author-name">' . esc_html($author_name) . '</a>';
    $output .= '</div></div>';
    
    return $output;
}
add_shortcode('cdt_author_header', 'cdt_author_header');

// Author card shortcode
function cdt_author_card() {
    $author_name = 'Maryanne Jacques';
    $author_url = 'https://www.cairnsdiscoverytours.com/author/maryanne-jacques/';
    $author_bio = 'Travel expert and founder of Cairns Discovery Tours, passionate about showcasing the best of tropical North Queensland.';
    $author_image = get_avatar_url(1, array('size' => 100));
    
    $output = '<div class="cdt-author-card">';
    $output .= '<img src="' . esc_url($author_image) . '" alt="' . esc_attr($author_name) . '" class="cdt-author-card-image">';
    $output .= '<div class="cdt-author-card-content">';
    $output .= '<h3 class="cdt-author-card-name"><a href="' . esc_url($author_url) . '">' . esc_html($author_name) . '</a></h3>';
    $output .= '<div class="cdt-author-card-bio">' . esc_html($author_bio) . '</div>';
    $output .= '</div></div>';
    
    return $output;
}
add_shortcode('cdt_author_card', 'cdt_author_card');

// Standalone author shortcode (for any page)
function cdt_author_standalone($atts) {
    $atts = shortcode_atts(array('id' => 0), $atts);
    
    $author_id = intval($atts['id']);
    
    if (!$author_id) return '';
    
    $author = get_post($author_id);
    if (!$author || $author->post_type !== 'cdt_author') return '';
    
    $author_name = $author->post_title;
    $author_short_bio = get_post_meta($author_id, '_cdt_short_bio', true);
    $author_full_bio = $author->post_content;
    $author_linkedin = get_post_meta($author_id, '_cdt_linkedin', true);
    $author_job_title = get_post_meta($author_id, '_cdt_job_title', true);
    $author_image = get_the_post_thumbnail_url($author_id, 'medium');
    $author_url = get_permalink($author_id);
    
    if (!$author_short_bio) {
        $author_short_bio = wp_trim_words($author_full_bio, 30, '...');
    }
    
    if (!$author_image) {
        $author_image = get_avatar_url(1, array('size' => 100));
    }
    
    $unique_id = 'author-' . $author_id . '-' . rand(1000, 9999);
    
    $output = '<div class="cdt-author-card">';
    $output .= '<img src="' . esc_url($author_image) . '" alt="' . esc_attr($author_name) . '" class="cdt-author-card-image">';
    $output .= '<div class="cdt-author-card-content">';
    
    // Article by label
    $output .= '<p class="cdt-author-label">Article by:</p>';
    
    // Name with LinkedIn icon
    $output .= '<h3 class="cdt-author-card-name">';
    $output .= '<a href="' . esc_url($author_url) . '">' . esc_html($author_name) . '</a>';
    
    if ($author_linkedin) {
        $output .= ' <a href="' . esc_url($author_linkedin) . '" class="cdt-author-linkedin-icon" target="_blank" rel="noopener" aria-label="LinkedIn Profile">';
        $output .= '<svg width="18" height="18" viewBox="0 0 24 24" fill="#0077b5"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>';
        $output .= '</a>';
    }
    
    $output .= '</h3>';
    
    if ($author_job_title) {
        $output .= '<p class="cdt-author-job-title">' . esc_html($author_job_title) . '</p>';
    }
    
    if ($author_short_bio) {
        $output .= '<div class="cdt-author-card-bio">' . wp_kses_post($author_short_bio) . '</div>';
    }
    
    // Full bio (hidden by default)
    if ($author_full_bio && $author_full_bio !== $author_short_bio) {
        $output .= '<div class="cdt-author-full-bio" id="' . $unique_id . '" style="display:none;margin-top:15px;">';
        $output .= wp_kses_post($author_full_bio);
        $output .= '</div>';
        $output .= '<button class="cdt-view-bio-btn" onclick="toggleBio(\'' . $unique_id . '\', this)">View Full Bio</button>';
    }
    
    $output .= '</div></div>';
    
    // Add toggle script
    $output .= '<script>
    function toggleBio(id, btn) {
        var bio = document.getElementById(id);
        if (bio.style.display === "none") {
            bio.style.display = "block";
            btn.textContent = "Hide Full Bio";
        } else {
            bio.style.display = "none";
            btn.textContent = "View Full Bio";
        }
    }
    </script>';
    
    return $output;
}
add_shortcode('cdt_author', 'cdt_author_standalone');

// Post meta shortcode (date + author)
function cdt_post_meta() {
    global $post;
    
    if (!$post) return '';
    
    $published_date = get_the_date('F j, Y');
    
    $output = '<div class="cdt-post-meta">';
    $output .= '<span class="cdt-post-date">' . esc_html($published_date) . '</span>';
    $output .= ' <span class="cdt-meta-separator">•</span> ';
    $output .= '<span class="cdt-post-author">By <a href="https://www.cairnsdiscoverytours.com/author/maryanne-jacques/">Maryanne Jacques</a></span>';
    $output .= '</div>';
    
    return $output;
}
add_shortcode('cdt_post_meta', 'cdt_post_meta');

// Add SEO meta tags to author pages
function cdt_author_seo_meta() {
    if (!is_singular('cdt_author')) return;
    
    global $post;
    
    $page_title = get_post_meta($post->ID, '_cdt_page_title', true);
    $meta_description = get_post_meta($post->ID, '_cdt_meta_description', true);
    
    // Default page title if not set
    if (!$page_title) {
        $page_title = $post->post_title . ' - ' . get_bloginfo('name');
    }
    
    // Default meta description if not set
    if (!$meta_description) {
        $meta_description = wp_trim_words(wp_strip_all_tags($post->post_content), 25, '...');
    }
    
    echo '<title>' . esc_html($page_title) . '</title>' . "\n";
    echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
}
add_action('wp_head', 'cdt_author_seo_meta', 1);

// Add Person Schema to author pages
function cdt_author_schema() {
    if (!is_singular('cdt_author')) return;
    
    global $post;
    
    $author_name = $post->post_title;
    $author_bio = $post->post_content;
    $author_url = get_permalink($post->ID);
    $linkedin = get_post_meta($post->ID, '_cdt_linkedin', true);
    $image = get_the_post_thumbnail_url($post->ID, 'large');
    
    if (!$image) {
        $image = get_avatar_url(1, array('size' => 400));
    }
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $author_name,
        'url' => $author_url,
        'image' => $image,
        'description' => wp_strip_all_tags($author_bio)
    );
    
    if ($linkedin) {
        $schema['sameAs'] = array($linkedin);
    }
    
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
}
add_action('wp_head', 'cdt_author_schema');

// Add Article Schema
function cdt_article_schema() {
    if (!is_single()) return;
    
    global $post;
    
    $author_id = get_post_meta($post->ID, '_cdt_selected_author', true);
    
    if (!$author_id) return;
    
    $author = get_post($author_id);
    if (!$author) return;
    
    $author_name = $author->post_title;
    $author_url = get_permalink($author_id);
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => get_the_title(),
        'datePublished' => get_the_date('c'),
        'dateModified' => get_the_modified_date('c'),
        'author' => array(
            '@type' => 'Person',
            'name' => $author_name,
            'url' => $author_url
        ),
        'publisher' => array(
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'logo' => array(
                '@type' => 'ImageObject',
                'url' => get_site_icon_url()
            )
        )
    );
    
    if (has_post_thumbnail()) {
        $schema['image'] = get_the_post_thumbnail_url($post->ID, 'full');
    }
    
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
}
add_action('wp_head', 'cdt_article_schema');

// Add custom rewrite rule for Maryanne Jacques author page
function cdt_add_author_rewrite() {
    add_rewrite_rule('^author/maryanne-jacques/?$', 'index.php?cdt_author_page=1', 'top');
}
add_action('init', 'cdt_add_author_rewrite');

// Add query var
function cdt_query_vars($vars) {
    $vars[] = 'cdt_author_page';
    return $vars;
}
add_filter('query_vars', 'cdt_query_vars');

// Custom template for author pages
function cdt_author_page_template($template) {
    if (is_singular('cdt_author')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-author.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }
    
    // Hardcoded author page
    if (get_query_var('cdt_author_page')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/maryanne-author.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }
    
    return $template;
}
add_filter('template_include', 'cdt_author_page_template');

// Flush rewrite rules on activation
function cdt_activate() {
    cdt_add_author_rewrite();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'cdt_activate');

// Flush rewrite rules on deactivation
function cdt_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'cdt_deactivate');
