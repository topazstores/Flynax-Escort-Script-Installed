<?php /* Smarty version 2.6.26, created on 2026-03-25 14:58:50
         compiled from blocks/fieldset_header.tpl */ ?>
<!-- fieldset block -->

<div class="fieldset<?php if (! $this->_tpl_vars['id']): ?> light<?php endif; ?><?php if ($this->_tpl_vars['hide']): ?> hidden-default<?php endif; ?>" <?php if ($this->_tpl_vars['id']): ?>id="fs_<?php echo $this->_tpl_vars['id']; ?>
"<?php endif; ?>>
	<header <?php if ($this->_tpl_vars['class']): ?>class="<?php echo $this->_tpl_vars['class']; ?>
"<?php endif; ?>><?php if ($this->_tpl_vars['id']): ?><span class="arrow"></span><?php endif; ?><?php echo $this->_tpl_vars['name']; ?>
</header>
		
	<div class="body">
		<div>