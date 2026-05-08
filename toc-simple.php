<?php
/**
 * Simple Responsive TOC
 * Add to main plugin or use as snippet
 */

// Shortcode: [toc]
function simple_toc() {
    global $post;
    if (!$post) return '';
    
    preg_match_all('/<h([2-3])[^>]*>(.*?)<\/h\1>/i', $post->post_content, $matches, PREG_SET_ORDER);
    if (empty($matches)) return '';
    
    $toc = '<nav class="toc"><button class="toc-toggle">Contents ▼</button><ul class="toc-list">';
    
    foreach ($matches as $i => $match) {
        $level = $match[1];
        $text = strip_tags($match[2]);
        $id = sanitize_title($text);
        $toc .= '<li class="toc-' . $level . '"><a href="#' . $id . '">' . $text . '</a></li>';
    }
    
    $toc .= '</ul></nav>';
    
    // Add IDs to headings
    add_filter('the_content', function($content) use ($matches) {
        foreach ($matches as $match) {
            $text = strip_tags($match[2]);
            $id = sanitize_title($text);
            $content = preg_replace(
                '/' . preg_quote($match[0], '/') . '/',
                str_replace('<h' . $match[1], '<h' . $match[1] . ' id="' . $id . '"', $match[0]),
                $content,
                1
            );
        }
        return $content;
    }, 9);
    
    return $toc;
}
add_shortcode('toc', 'simple_toc');

// Auto-enqueue styles
add_action('wp_footer', function() {
    if (!has_shortcode(get_post()->post_content ?? '', 'toc')) return;
    ?>
<style>
.toc{background:#f5f5f5;border-radius:8px;padding:20px;margin:20px 0;position:sticky;top:20px}
.toc-toggle{display:none;width:100%;background:#333;color:#fff;border:none;padding:12px;border-radius:5px;cursor:pointer;font-size:16px}
.toc-list{list-style:none;margin:0;padding:0}
.toc-list a{color:#333;text-decoration:none;display:block;padding:8px 0;transition:.2s}
.toc-list a:hover{color:#007bff;padding-left:10px}
.toc-2{padding-left:0}
.toc-3{padding-left:20px;font-size:14px}
@media(max-width:768px){
.toc{position:static;padding:15px}
.toc-toggle{display:block}
.toc-list{display:none;margin-top:15px}
.toc.open .toc-list{display:block}
.toc.open .toc-toggle::after{content:" ▲"}
}
</style>
<script>
document.querySelectorAll('.toc-toggle').forEach(btn=>btn.onclick=()=>btn.parentElement.classList.toggle('open'));
document.querySelectorAll('.toc-list a').forEach(a=>a.onclick=e=>{
e.preventDefault();
document.querySelector(a.getAttribute('href')).scrollIntoView({behavior:'smooth',block:'start'});
history.pushState(null,null,a.getAttribute('href'));
});
</script>
<?php
});
