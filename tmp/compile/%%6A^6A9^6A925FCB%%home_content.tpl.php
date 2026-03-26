<?php /* Smarty version 2.6.26, created on 2026-03-24 16:49:53
         compiled from blocks/home_content.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'blocks/home_content.tpl', 11, false),)), $this); ?>
<!-- home page content tpl -->

<section class="horizontal-search<?php if ($this->_tpl_vars['config']['home_page_h1']): ?> h1-exists<?php endif; ?>">
    <div class="point1">
        <?php if ($this->_tpl_vars['config']['home_page_h1']): ?>
            <h1 class="align-center"><?php if ($this->_tpl_vars['pageInfo']['h1']): ?><?php echo $this->_tpl_vars['pageInfo']['h1']; ?>
<?php else: ?><?php echo $this->_tpl_vars['pageInfo']['name']; ?>
<?php endif; ?></h1>
        <?php endif; ?>

        <?php if ($this->_tpl_vars['search_forms']): ?>
            <div id="search_area">
                <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'horizontal_search.tpl') : smarty_modifier_cat($_tmp, 'horizontal_search.tpl')), 'smarty_include_vars' => array('search_form' => $this->_tpl_vars['search_forms'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
                <?php $this->assign('spage_key', $this->_tpl_vars['listing_types'][$this->_tpl_vars['search_form_type']]['Page_key']); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- home page content tpl end -->