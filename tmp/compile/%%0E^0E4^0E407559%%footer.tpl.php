<?php /* Smarty version 2.6.26, created on 2026-03-26 08:00:36
         compiled from footer.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'footer.tpl', 18, false),array('function', 'rlHook', 'footer.tpl', 39, false),array('function', 'displayCSS', 'footer.tpl', 53, false),array('function', 'displayJS', 'footer.tpl', 55, false),)), $this); ?>
<?php if ($_COOKIE['content_accepted']): ?>
<footer class="page-footer content-padding">
    <div class="point1 clearfix">
        <div class="row">
            <?php if ($this->_tpl_vars['plugins']['massmailer_newsletter']): ?>
                <div class="newsletter col-12 col-xl-3 order-xl-2">
                    <div class="row mb-0 mb-md-4">
                        <p class="newsletter__text col-xl-12 col-md-6"><?php echo $this->_tpl_vars['lang']['nova_newsletter_text']; ?>
</p>
                        <div class="col-xl-12 col-md-6" id="nova-newsletter-cont">
                            
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <nav class="footer-menu col-12 col-xl-9">
                <div class="row">
                    <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='menus')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'footer_menu.tpl') : smarty_modifier_cat($_tmp, 'footer_menu.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

                    <div class="mobile-apps col-sm-6 col-md-3">
                        <h4 class="footer__menu-title"><?php echo $this->_tpl_vars['lang']['nova_mobile_apps']; ?>
</h4>
                        <a class="d-inline-block pt-0 pt-sm-2" target="_blank" href="<?php echo $this->_tpl_vars['config']['ios_app_url']; ?>
">
                            <img src="<?php echo $this->_tpl_vars['rlTplBase']; ?>
img/app-store-icon.svg" alt="App store icon" />
                        </a>
                        <a class="d-inline-block mt-0 mt-sm-3" target="_blank" href="<?php echo $this->_tpl_vars['config']['android_app_url']; ?>
">
                            <img src="<?php echo $this->_tpl_vars['rlTplBase']; ?>
img/play-market-icon.svg" alt="Play market icon" />
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'footer_data.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
    </div>
</footer>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => '../img/gallery.svg', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<?php echo rlHook::load(array('name' => 'tplFooter'), $this);?>

<?php endif; ?>
</div>

<?php if (! $this->_tpl_vars['isLogin'] && $_COOKIE['content_accepted']): ?>
    <div id="login_modal_source" class="hide">
        <div class="tmp-dom">
            <div class="caption_padding"><?php echo $this->_tpl_vars['lang']['login']; ?>
</div>
            
            <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'login_modal.tpl') : smarty_modifier_cat($_tmp, 'login_modal.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
        </div>
    </div>
<?php endif; ?>

<?php echo rlStatic::displayCSS(array('mode' => 'footer'), $this);?>


<?php echo rlStatic::displayJS(array(), $this);?>


<script>
<?php echo '
(function(){
    $(\'#nova-newsletter-cont\').append($(\'#tmp-newsletter > div\'));
    $(\'#newsletter_name\').val(\'Guest\');
})();

// Homepage slider initialization (only runs if .featured-slider exists)
$(document).ready(function() {
    var $slider = $(\'.featured-slider\');
    if ($slider.length === 0) return; // Exit if slider not present (e.g., not on homepage)

    var $track = $(\'.slider-track\');
    var $cards = $(\'.slider-card\');
    var $prevBtn = $(\'.slider-arrow.prev\');
    var $nextBtn = $(\'.slider-arrow.next\');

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
        $prevBtn.prop(\'disabled\', currentIndex === 0);
        $nextBtn.prop(\'disabled\', currentIndex >= maxIndex);
    }

    function slideTo(index) {
        var maxIndex = $cards.length - visibleCards;
        index = Math.min(Math.max(index, 0), maxIndex);
        currentIndex = index;
        var translateX = - (currentIndex * cardWidth);
        $track.css(\'transform\', \'translateX(\' + translateX + \'px)\');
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
'; ?>

</script>

</body>
</html>