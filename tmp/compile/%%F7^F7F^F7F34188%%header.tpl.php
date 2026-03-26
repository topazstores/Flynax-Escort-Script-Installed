<?php /* Smarty version 2.6.26, created on 2026-03-24 15:39:14
         compiled from header.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'header.tpl', 3, false),array('modifier', 'md5_file', 'header.tpl', 3, false),array('function', 'rlHook', 'header.tpl', 19, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'head.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

    <?php $this->assign('logo_hash', md5_file(((is_array($_tmp=((is_array($_tmp=((is_array($_tmp=@RL_ROOT)) ? $this->_run_mod_handler('cat', true, $_tmp, 'templates/') : smarty_modifier_cat($_tmp, 'templates/')))) ? $this->_run_mod_handler('cat', true, $_tmp, $this->_tpl_vars['config']['template']) : smarty_modifier_cat($_tmp, $this->_tpl_vars['config']['template'])))) ? $this->_run_mod_handler('cat', true, $_tmp, '/img/logo-dark.png') : smarty_modifier_cat($_tmp, '/img/logo-dark.png')))); ?>

    <?php if ($this->_tpl_vars['logo_hash'] == 'b68e961fd9435c676897c25bb09a4fc5' && $this->_tpl_vars['config']['escort_nova_color'] == 'dark'): ?>
        <?php $this->assign('is_dark', true); ?>
    <?php endif; ?>

    <div class="main-wrapper d-flex flex-column">
        <?php if ($_COOKIE['content_accepted']): ?>
            <header class="page-header<?php if ($this->_tpl_vars['pageInfo']['Key'] == 'search_on_map'): ?> fixed-menu<?php endif; ?>">
                <div class="page-header-mask"></div>

                <div class="point1">
                    <div class="top-navigation">
                        <div class="point1 h-100 d-flex align-items-center">
                            <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'lang_selector.tpl') : smarty_modifier_cat($_tmp, 'lang_selector.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

                            <?php echo rlHook::load(array('name' => 'tplHeaderUserNav'), $this);?>


                            <span class="header-contacts d-none d-md-block font-size-xs font-weight-semibold">
                                <?php if ($this->_tpl_vars['lang']['contact_email']): ?>
                                    <a class="color-light contacts__email mx-3" href="mailto: <?php echo $this->_tpl_vars['lang']['contact_email']; ?>
">
                                        <svg viewBox="0 0 12 10" class="mr-1">
                                            <use xlink:href="#envelope-small"></use>
                                        </svg>
                                        <?php echo $this->_tpl_vars['lang']['contact_email']; ?>

                                    </a>
                                <?php endif; ?>
                                <?php if ($this->_tpl_vars['lang']['phone_number']): ?>
                                    <a class="color-light contacts__handset mx-3" href="tel: <?php echo $this->_tpl_vars['lang']['phone_number']; ?>
">
                                        <svg viewBox="0 0 12 12" class="mr-1">
                                            <use xlink:href="#handset"></use>
                                        </svg>
                                        <?php echo $this->_tpl_vars['lang']['phone_number']; ?>

                                    </a>
                                <?php endif; ?>
                            </span>

                            <nav class="d-flex flex-fill shrink-fix h-100 justify-content-end user-navbar">
                                <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'shopping_cart.tpl') : smarty_modifier_cat($_tmp, 'shopping_cart.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
                                <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'user_navbar.tpl') : smarty_modifier_cat($_tmp, 'user_navbar.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

                                <span class="menu-button d-flex d-lg-none align-items-center" title="<?php echo $this->_tpl_vars['lang']['menu']; ?>
">
                                    <svg viewBox="0 0 20 14" class="mr-2">
                                        <use xlink:href="#mobile-menu"></use>
                                    </svg>
                                    <?php echo $this->_tpl_vars['lang']['menu']; ?>

                                </span>
                            </nav>
                        </div>
                    </div>
                    <section class="header-nav d-flex">
                        <div class="point1 d-flex align-items-center">
                            <div>
                                <div class="mx-0 md-x-3" id="logo">
                                    <a class="d-inline-block" href="<?php echo $this->_tpl_vars['rlBase']; ?>
" title="<?php echo $this->_tpl_vars['config']['site_name']; ?>
">
                                        <img alt="<?php echo $this->_tpl_vars['config']['site_name']; ?>
" 
                                            src="<?php echo $this->_tpl_vars['rlTplBase']; ?>
img/logo<?php if ($this->_tpl_vars['is_dark']): ?>-dark<?php endif; ?>.png" 
                                            srcset="<?php echo $this->_tpl_vars['rlTplBase']; ?>
img/@2x/logo<?php if ($this->_tpl_vars['is_dark']): ?>-dark<?php endif; ?>.png 2x" />
                                    </a>
                                </div>
                            </div>
                            <div class="main-menu flex-fill">
                                <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='menus')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'main_menu.tpl') : smarty_modifier_cat($_tmp, 'main_menu.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
                            </div>
                        </div>
                    </section>

                    <?php if ($this->_tpl_vars['pageInfo']['Key'] == 'home'): ?>
                        <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'home_content.tpl') : smarty_modifier_cat($_tmp, 'home_content.tpl')), 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
                    <?php endif; ?>
                </div>
            </header>
        <?php endif; ?>