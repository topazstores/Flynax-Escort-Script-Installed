{if $smarty.cookies.content_accepted}
<footer class="page-footer content-padding">
    <div class="point1 clearfix">
        <div class="row">
            {if $plugins.massmailer_newsletter}
                <div class="newsletter col-12 col-xl-3 order-xl-2">
                    <div class="row mb-0 mb-md-4">
                        <p class="newsletter__text col-xl-12 col-md-6">{$lang.nova_newsletter_text}</p>
                        <div class="col-xl-12 col-md-6" id="nova-newsletter-cont">
                            
                        </div>
                    </div>
                </div>
            {/if}

            <nav class="footer-menu col-12 col-xl-9">
                <div class="row">
                    {include file='menus'|cat:$smarty.const.RL_DS|cat:'footer_menu.tpl'}

                    <div class="mobile-apps col-sm-6 col-md-3">
                        <h4 class="footer__menu-title">{$lang.nova_mobile_apps}</h4>
                        <a class="d-inline-block pt-0 pt-sm-2" target="_blank" href="{$config.ios_app_url}">
                            <img src="{$rlTplBase}img/app-store-icon.svg" alt="App store icon" />
                        </a>
                        <a class="d-inline-block mt-0 mt-sm-3" target="_blank" href="{$config.android_app_url}">
                            <img src="{$rlTplBase}img/play-market-icon.svg" alt="Play market icon" />
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        {include file='footer_data.tpl'}
    </div>
</footer>

{include file='../img/gallery.svg'}

{rlHook name='tplFooter'}
{/if}
</div>

{if !$isLogin && $smarty.cookies.content_accepted}
    <div id="login_modal_source" class="hide">
        <div class="tmp-dom">
            <div class="caption_padding">{$lang.login}</div>
            
            {include file='blocks'|cat:$smarty.const.RL_DS|cat:'login_modal.tpl'}
        </div>
    </div>
{/if}

{displayCSS mode='footer'}

{displayJS}

<script>
{literal}
(function(){
    $('#nova-newsletter-cont').append($('#tmp-newsletter > div'));
    $('#newsletter_name').val('Guest');
})();

// Homepage slider initialization (only runs if .featured-slider exists)
$(document).ready(function() {
    var $slider = $('.featured-slider');
    if ($slider.length === 0) return; // Exit if slider not present (e.g., not on homepage)

    var $track = $('.slider-track');
    var $cards = $('.slider-card');
    var $prevBtn = $('.slider-arrow.prev');
    var $nextBtn = $('.slider-arrow.next');

    function getVisibleCards() {
        if (window.innerWidth >= 1200) return 5;
        if (window.innerWidth >= 992) return 4;
        if (window.innerWidth >= 768) return 3;
        if (window.innerWidth >= 480) return 2;
        return 1;
    }

    var visibleCards = getVisibleCards();
    var currentIndex = 0;
    var cardWidth = 0;

    function updateDimensions() {
        cardWidth = $cards.first().outerWidth(true);
        var maxIndex = $cards.length - visibleCards;
        if (currentIndex > maxIndex) currentIndex = maxIndex;
        if (currentIndex < 0) currentIndex = 0;
        return maxIndex;
    }

    function updateArrows(maxIndex) {
        $prevBtn.prop('disabled', currentIndex === 0);
        $nextBtn.prop('disabled', currentIndex >= maxIndex);
    }

    function slideTo(index) {
        var maxIndex = $cards.length - visibleCards;
        index = Math.min(Math.max(index, 0), maxIndex);
        currentIndex = index;
        var translateX = - (currentIndex * cardWidth);
        $track.css('transform', 'translateX(' + translateX + 'px)');
        updateArrows(maxIndex);
    }

    function refreshSlider() {
        visibleCards = getVisibleCards();
        cardWidth = $cards.first().outerWidth(true);
        slideTo(currentIndex);
    }

    $prevBtn.click(function() {
        if (currentIndex > 0) slideTo(currentIndex - 1);
    });

    $nextBtn.click(function() {
        var maxIndex = $cards.length - visibleCards;
        if (currentIndex < maxIndex) slideTo(currentIndex + 1);
    });

    // Auto-slide from right to left (optional)
    var autoSlideInterval = setInterval(function() {
        var maxIndex = $cards.length - visibleCards;
        if (currentIndex < maxIndex) {
            slideTo(currentIndex + 1);
        } else {
            slideTo(0);
        }
    }, 5000);

    $slider.hover(function() {
        clearInterval(autoSlideInterval);
    }, function() {
        autoSlideInterval = setInterval(function() {
            var maxIndex = $cards.length - visibleCards;
            if (currentIndex < maxIndex) {
                slideTo(currentIndex + 1);
            } else {
                slideTo(0);
            }
        }, 5000);
    });

    $(window).resize(function() {
        refreshSlider();
    });

    setTimeout(function() {
        refreshSlider();
    }, 100);
});
{/literal}
</script>

</body>
</html>