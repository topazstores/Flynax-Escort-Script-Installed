<?php /* Smarty version 2.6.26, created on 2026-03-24 15:46:12
         compiled from footer_data.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'getRssUrl', 'footer_data.tpl', 8, false),array('modifier', 'date_format', 'footer_data.tpl', 13, false),)), $this); ?>
<!-- footer data tpl -->

<div class="footer-data row mt-4">
    <div class="icons col-12 col-sm-4 order-sm-2">
        <a class="facebook" target="_blank" title="<?php echo $this->_tpl_vars['lang']['join_us_on_facebook']; ?>
" href="<?php echo $this->_tpl_vars['config']['facebook_page']; ?>
"></a>
        <a class="twitter ml-4" target="_blank" title="<?php echo $this->_tpl_vars['lang']['join_us_on_twitter']; ?>
" href="<?php echo $this->_tpl_vars['config']['twitter_page']; ?>
"></a>
        <?php if ($this->_tpl_vars['pages']['rss_feed']): ?>
            <a class="rss ml-4" title="<?php echo $this->_tpl_vars['lang']['subscribe_rss']; ?>
" href="<?php echo rlSmarty::getRssUrl(array('mode' => 'footer'), $this);?>
" target="_blank"></a>
        <?php endif; ?>
    </div>

    <div class="align-self-center col-12 mt-4 mt-sm-0 col-sm-8 font-size-xs">
        &copy; <?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%Y') : smarty_modifier_date_format($_tmp, '%Y')); ?>
, <?php echo $this->_tpl_vars['lang']['powered_by']; ?>

        <a title="<?php echo $this->_tpl_vars['lang']['powered_by']; ?>
 <?php echo $this->_tpl_vars['lang']['copy_rights']; ?>
" href="<?php echo $this->_tpl_vars['lang']['flynax_url']; ?>
"><?php echo $this->_tpl_vars['lang']['copy_rights']; ?>
</a>
    </div>
</div>

<!-- footer data tpl end -->