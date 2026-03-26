<?php /* Smarty version 2.6.26, created on 2026-03-24 15:39:14
         compiled from head.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'lower', 'head.tpl', 2, false),array('modifier', 'strip_tags', 'head.tpl', 13, false),array('modifier', 'escape', 'head.tpl', 13, false),array('modifier', 'replace', 'head.tpl', 66, false),array('modifier', 'count', 'head.tpl', 66, false),array('function', 'displayCSS', 'head.tpl', 16, false),array('function', 'getRssUrl', 'head.tpl', 41, false),array('function', 'rlHook', 'head.tpl', 54, false),)), $this); ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?php echo ((is_array($_tmp=@RL_LANG_CODE)) ? $this->_run_mod_handler('lower', true, $_tmp) : smarty_modifier_lower($_tmp)); ?>
">
<head>

<title><?php if ($this->_tpl_vars['pageInfo']['meta_title']): ?><?php echo $this->_tpl_vars['pageInfo']['meta_title']; ?>
<?php else: ?><?php echo $this->_tpl_vars['pageInfo']['title']; ?>
<?php endif; ?></title>

<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="generator" content="Flynax Classifieds Software" />
<meta charset="UTF-8" />
<meta http-equiv="x-dns-prefetch-control" content="on" />
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1" />

<meta name="description" content="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['pageInfo']['meta_description'])) ? $this->_run_mod_handler('strip_tags', true, $_tmp) : smarty_modifier_strip_tags($_tmp)))) ? $this->_run_mod_handler('escape', true, $_tmp) : smarty_modifier_escape($_tmp)); ?>
" />
<meta name="Keywords" content="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['pageInfo']['meta_keywords'])) ? $this->_run_mod_handler('strip_tags', true, $_tmp) : smarty_modifier_strip_tags($_tmp)))) ? $this->_run_mod_handler('escape', true, $_tmp) : smarty_modifier_escape($_tmp)); ?>
" />

<?php echo rlStatic::displayCSS(array('mode' => 'header'), $this);?>


<link rel="shortcut icon" href="<?php echo $this->_tpl_vars['rlTplBase']; ?>
img/favicon.ico" type="image/x-icon" />

<?php if ($this->_tpl_vars['pageInfo']['canonical']): ?>
<link rel="canonical" href="<?php echo $this->_tpl_vars['pageInfo']['canonical']; ?>
" />
<?php endif; ?>
<?php if ($this->_tpl_vars['pageInfo']['rel_prev']): ?>
<link rel="prev" href="<?php echo $this->_tpl_vars['pageInfo']['rel_prev']; ?>
" />
<?php endif; ?>
<?php if ($this->_tpl_vars['pageInfo']['rel_next']): ?>
<link rel="next" href="<?php echo $this->_tpl_vars['pageInfo']['rel_next']; ?>
" />
<?php endif; ?>
<?php if ($this->_tpl_vars['pageInfo']['robots']): ?>
<?php $this->assign('meta_robots', $this->_tpl_vars['pageInfo']['robots']); ?>
<meta name="robots" content="<?php if ($this->_tpl_vars['meta_robots']['noindex']): ?>noindex<?php else: ?>index<?php endif; ?><?php if ($this->_tpl_vars['meta_robots']['nofollow']): ?>,nofollow<?php endif; ?>">
<?php endif; ?>

<?php if ($this->_tpl_vars['hreflang']): ?>
<?php $_from = $this->_tpl_vars['hreflang']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['code'] => $this->_tpl_vars['href']):
?>
<link rel="alternate" href="<?php echo $this->_tpl_vars['href']; ?>
" hreflang="<?php if ($this->_tpl_vars['config']['lang'] == $this->_tpl_vars['code']): ?>x-default<?php else: ?><?php echo $this->_tpl_vars['code']; ?>
<?php endif; ?>" />
<?php endforeach; endif; unset($_from); ?>
<?php endif; ?>

<?php if ($this->_tpl_vars['rss'] && $this->_tpl_vars['pages']['rss_feed']): ?>
<link rel="alternate" type="application/rss+xml" title="<?php echo $this->_tpl_vars['rss']['title']; ?>
" href="<?php echo rlSmarty::getRssUrl(array(), $this);?>
" />
<?php endif; ?>

<!--[if lte IE 9]>
<meta http-equiv="refresh" content="0; url=<?php echo $this->_tpl_vars['rlTplBase']; ?>
browser-upgrade.htx" />
<style><?php echo 'body { display: none!important; }'; ?>
</style>
<![endif]-->

<script src="<?php echo @RL_LIBS_URL; ?>
jquery/jquery.js"></script>
<script src="<?php echo @RL_LIBS_URL; ?>
javascript/system.lib.js"></script>
<script src="<?php echo @RL_LIBS_URL; ?>
jquery/jquery.ui.js"></script>
<script src="<?php echo @RL_LIBS_URL; ?>
jquery/datePicker/i18n/ui.datepicker-<?php echo ((is_array($_tmp=@RL_LANG_CODE)) ? $this->_run_mod_handler('lower', true, $_tmp) : smarty_modifier_lower($_tmp)); ?>
.js"></script>

<?php echo rlHook::load(array('name' => 'tplHeaderCommon'), $this);?>


<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'js_config.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<script src="<?php echo $this->_tpl_vars['rlTplBase']; ?>
js/lib.js"></script>

<?php echo rlHook::load(array('name' => 'tplHeader'), $this);?>


<?php echo $this->_tpl_vars['ajaxJavascripts']; ?>


</head>

<body class="large <?php echo ((is_array($_tmp=$this->_tpl_vars['pageInfo']['Key'])) ? $this->_run_mod_handler('replace', true, $_tmp, '_', '-') : smarty_modifier_replace($_tmp, '_', '-')); ?>
-page<?php if (! $this->_tpl_vars['side_bar_exists']): ?> no-sidebar<?php endif; ?><?php if (count($this->_tpl_vars['bread_crumbs']) > 2 && $this->_tpl_vars['pageInfo']['Key'] != 'home'): ?> bc-exists<?php endif; ?><?php if ($this->_tpl_vars['config']['header_banner_space']): ?> header-banner<?php endif; ?><?php if ($this->_tpl_vars['pageInfo']['Controller'] == 'listing_details' && $this->_tpl_vars['blocks']['get_more_details']): ?> get-details-box<?php endif; ?><?php if ($this->_tpl_vars['config']['general_simple_color'] != 'green'): ?> <?php echo $this->_tpl_vars['config']['general_simple_color']; ?>
-theme<?php endif; ?><?php if (! $this->_tpl_vars['config']['img_crop_thumbnail']): ?> listing-fit-contain<?php endif; ?>" <?php if (@RL_LANG_DIR == 'rtl'): ?>dir="rtl"<?php endif; ?>>