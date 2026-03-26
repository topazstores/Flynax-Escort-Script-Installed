<?php /* Smarty version 2.6.26, created on 2026-03-25 14:20:26
         compiled from /home/admin/domains/naughtyhaughty.com/public_html/plugins/multiField/admin/tplHeader.tpl */ ?>
<!-- MultiField tpl header -->

<?php if ($this->_tpl_vars['multi_format_keys']): ?>
<script>
    var mfFields = new Array();
    var mfFieldVals = new Array();
    lang['select'] = "<?php echo $this->_tpl_vars['lang']['select']; ?>
";
    lang['not_available'] = "<?php echo $this->_tpl_vars['lang']['not_available']; ?>
";
</script>
<?php endif; ?>

<script>
    lang['any'] = "<?php echo $this->_tpl_vars['lang']['any']; ?>
";
    var mfGeoFields = new Array();
    if (typeof rlLang == 'undefined') var rlLang = '<?php echo @RL_LANG_CODE; ?>
';
</script>

<style>
<?php echo '

.mf-opt-label {
    margin-left: 20px;
}
.mf-opt-label.mf-disabled {
    filter: grayscale(.9);
    opacity: 0.70;
}
.mf-hint {
    padding: 15px 0;
}

'; ?>

</style>

<!-- MultiField tpl header end -->