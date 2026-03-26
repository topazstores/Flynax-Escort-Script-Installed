<?php /* Smarty version 2.6.26, created on 2026-03-24 15:39:15
         compiled from welcome.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'welcome.tpl', 21, false),)), $this); ?>
<!-- welcome screen -->

<section class="welcome">
	<div>
		<div id="logo">
			<a href="<?php echo $this->_tpl_vars['rlBase']; ?>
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

		<h3><?php echo $this->_tpl_vars['lang']['welcome_label_text']; ?>
</h3>

		<nav class="buttons">
			<a href="javascript:enter();" class="button enter"><?php echo $this->_tpl_vars['lang']['welcome_enter']; ?>
</a>
			<a class="exit" title="<?php echo $this->_tpl_vars['lang']['welcome_exit']; ?>
" href="<?php echo $this->_tpl_vars['config']['exit_url']; ?>
"><?php echo $this->_tpl_vars['lang']['welcome_exit']; ?>
</a>
		</nav>

		<div class="message"><?php echo $this->_tpl_vars['lang']['welcome_page_message']; ?>
</div>
		<div class="cp">&copy; <?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%Y') : smarty_modifier_date_format($_tmp, '%Y')); ?>
, <?php echo $this->_tpl_vars['lang']['powered_by']; ?>
 <a title="<?php echo $this->_tpl_vars['lang']['powered_by']; ?>
 <?php echo $this->_tpl_vars['lang']['copy_rights']; ?>
" href="<?php echo $this->_tpl_vars['lang']['flynax_url']; ?>
"><?php echo $this->_tpl_vars['lang']['copy_rights']; ?>
</a></div>
	</div>
</section>

<script type="text/javascript">
<?php echo '
function enter() {
	createCookie(\'content_accepted\', \'true\', 31);
	location.reload();
}
'; ?>

</script>

<!-- welcome screen end -->