<?php
/**
 * Author Archive Template
 */

get_header();

$author_id = get_queried_object_id();
$author_first = get_the_author_meta('first_name', $author_id);
$author_last = get_the_author_meta('last_name', $author_id);
$author_name = trim($author_first . ' ' . $author_last);

if (empty($author_name)) {
    $author_name = get_the_author_meta('display_name', $author_id);
}

$author_bio = get_the_author_meta('description', $author_id);
$author_image = get_avatar_url($author_id, array('size' => 200));
?>

<style>
.cdt-author-page{max-width:1200px;margin:60px auto;padding:0 20px}
.cdt-author-header{display:flex;gap:40px;align-items:flex-start;margin-bottom:40px}
.cdt-author-image{width:200px;height:200px;border-radius:50%;object-fit:cover}
.cdt-author-info{flex:1}
.cdt-author-name{font-size:36px;margin:0 0 20px 0}
.cdt-author-bio{font-size:16px;line-height:1.8;color:#333}
.cdt-author-posts{margin-top:40px}
.cdt-author-posts h2{font-size:24px;margin-bottom:20px}
.post-list{list-style:none;padding:0}
.post-list li{margin-bottom:15px}
.post-list a{color:#333;text-decoration:none;font-size:18px}
.post-list a:hover{color:#007bff}
@media(max-width:768px){
.cdt-author-header{flex-direction:column;align-items:center;text-align:center}
.cdt-author-name{font-size:28px}
}
</style>

<div class="cdt-author-page">
    <div class="cdt-author-header">
        <img src="<?php echo esc_url($author_image); ?>" alt="<?php echo esc_attr($author_name); ?>" class="cdt-author-image">
        <div class="cdt-author-info">
            <h1 class="cdt-author-name"><?php echo esc_html($author_name); ?></h1>
            <?php if ($author_bio): ?>
                <div class="cdt-author-bio"><?php echo wp_kses_post(wpautop($author_bio)); ?></div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="cdt-author-posts">
        <h2>Articles by <?php echo esc_html($author_name); ?></h2>
        <?php if (have_posts()): ?>
            <ul class="post-list">
                <?php while (have_posts()): the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        <span style="color:#666;font-size:14px;margin-left:10px"><?php echo get_the_date(); ?></span>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>No articles yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
