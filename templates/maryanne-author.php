<?php
/**
 * Maryanne Jacques Author Page
 */

get_header();

// Find Maryanne Jacques author post
$author_post = get_posts(array(
    'post_type' => 'cdt_author',
    'name' => 'maryanne-jacques',
    'posts_per_page' => 1
));

if ($author_post) {
    $author = $author_post[0];
    $author_name = $author->post_title;
    $author_bio = $author->post_content;
    $author_linkedin = get_post_meta($author->ID, '_cdt_linkedin', true);
    $author_image = get_the_post_thumbnail_url($author->ID, 'large');
} else {
    $author_name = 'Maryanne Jacques';
    $author_bio = '';
    $author_linkedin = '';
    $author_image = '';
}
?>

<style>
.cdt-author-page{max-width:1200px;margin:60px auto;padding:0 20px}
.cdt-author-header{display:flex;gap:40px;align-items:flex-start;margin-bottom:40px}
.cdt-author-image{width:200px;height:200px;border-radius:50%;object-fit:cover}
.cdt-author-info{flex:1}
.cdt-author-name{font-size:36px;margin:0 0 20px 0;display:flex;align-items:center;gap:15px}
.cdt-linkedin-icon{display:inline-flex;align-items:center}
.cdt-linkedin-icon svg{width:32px;height:32px}
.cdt-author-bio{font-size:18px;line-height:1.8;color:#333}
@media(max-width:768px){
.cdt-author-header{flex-direction:column;align-items:center;text-align:center}
.cdt-author-name{font-size:28px;justify-content:center}
}
</style>

<div class="cdt-author-page">
    <div class="cdt-author-header">
        <?php if ($author_image): ?>
            <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" class="cdt-author-image">
        <?php endif; ?>
        <div class="cdt-author-info">
            <h1 class="cdt-author-name">
                <?php echo esc_html($author_name); ?>
                <?php if ($author_linkedin): ?>
                    <a href="<?php echo esc_url($author_linkedin); ?>" class="cdt-linkedin-icon" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" fill="#0077b5">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </h1>
            <?php if ($author_bio): ?>
                <div class="cdt-author-bio"><?php echo wp_kses_post(wpautop($author_bio)); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
