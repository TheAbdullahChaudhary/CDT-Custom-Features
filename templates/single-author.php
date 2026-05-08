<?php
/**
 * Template for Single Author Page
 */

get_header();

global $post;

$author_name = $post->post_title;
$author_bio = $post->post_content;
$author_linkedin = get_post_meta($post->ID, '_cdt_linkedin', true);
$author_job_title = get_post_meta($post->ID, '_cdt_job_title', true);
$author_image = get_the_post_thumbnail_url($post->ID, 'large');

if (!$author_image) {
    $author_image = get_avatar_url(1, array('size' => 400));
}
?>

<style>
.cdt-author-page {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
}

.cdt-author-header-section {
    display: flex;
    gap: 40px;
    align-items: flex-start;
    margin-bottom: 40px;
}

.cdt-author-page-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}

.cdt-author-page-info {
    flex: 1;
}

.cdt-author-page-name {
    font-size: 36px;
    margin: 0 0 10px 0;
}

.cdt-author-page-title {
    font-size: 18px;
    color: #666;
    margin: 0 0 20px 0;
    font-style: italic;
}

.cdt-author-page-bio {
    font-size: 16px;
    line-height: 1.8;
    color: #333;
    margin-bottom: 30px;
}

.cdt-author-page-linkedin {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: #0077b5;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 600;
    transition: background 0.2s;
}

.cdt-author-page-linkedin:hover {
    background: #005885;
}

@media (max-width: 768px) {
    .cdt-author-header-section {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .cdt-author-page-name {
        justify-content: center;
    }
}
</style>

<div class="cdt-author-page">
    <div class="cdt-author-header-section">
        <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" class="cdt-author-page-image">
        
        <div class="cdt-author-page-info">
            <h1 class="cdt-author-page-name">
                <?php echo esc_html($author_name); ?>
            </h1>
            
            <?php if ($author_job_title): ?>
                <p class="cdt-author-page-title"><?php echo esc_html($author_job_title); ?></p>
            <?php endif; ?>
            
            <?php if ($author_linkedin): ?>
                <a href="<?php echo esc_url($author_linkedin); ?>" class="cdt-author-page-linkedin" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="white">
                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                    </svg>
                    Connect on LinkedIn
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if ($author_bio): ?>
        <div class="cdt-author-page-bio">
            <?php echo wp_kses_post($author_bio); ?>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
