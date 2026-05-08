jQuery(document).ready(function($) {
    var toc = $('#cdt-toc');
    if (!toc.length) return;
    
    // Toggle expand/collapse
    $('.cdt-toc-toggle').on('click', function() {
        $(this).closest('.cdt-toc').toggleClass('collapsed');
        var isCollapsed = $(this).closest('.cdt-toc').hasClass('collapsed');
        $(this).text(isCollapsed ? '+' : '−');
    });
    
    // Smooth scroll to anchors
    $('.cdt-toc-list a').on('click', function(e) {
        e.preventDefault();
        var target = $(this.getAttribute('href'));
        
        if (target.length) {
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 500);
        }
    });
    
    // Highlight active section on scroll
    var headings = $('h2[id]');
    var tocLinks = $('.cdt-toc-list a');
    
    if (headings.length === 0) return;
    
    function updateActiveLink() {
        var scrollPos = $(window).scrollTop() + 200;
        var currentIndex = -1;
        
        headings.each(function(index) {
            var headingTop = $(this).offset().top;
            
            if (scrollPos >= headingTop) {
                currentIndex = index;
            }
        });
        
        tocLinks.removeClass('active');
        if (currentIndex >= 0) {
            tocLinks.eq(currentIndex).addClass('active');
        }
    }
    
    $(window).on('scroll', updateActiveLink);
    updateActiveLink();
});
