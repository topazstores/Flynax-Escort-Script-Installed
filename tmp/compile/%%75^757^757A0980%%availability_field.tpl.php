<?php /* Smarty version 2.6.26, created on 2026-03-25 14:58:50
         compiled from blocks/availability_field.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'blocks/availability_field.tpl', 8, false),)), $this); ?>
<!-- availability_field.tpl -->

<div class="availability-field-container">
    <?php $_from = $this->_tpl_vars['availability']['days']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['wd_item']):
?>
        <div class="submit-cell">
            <div class="name"><?php echo $this->_tpl_vars['wd_item']['title']; ?>
</div>
            <div id="sf_field_<?php echo $this->_tpl_vars['field']['Key']; ?>
" class="field two-fields">
                <?php $this->assign('sp_day', ((is_array($_tmp='availability_')) ? $this->_run_mod_handler('cat', true, $_tmp, $this->_tpl_vars['wd_item']['day']) : smarty_modifier_cat($_tmp, $this->_tpl_vars['wd_item']['day']))); ?>
                <?php $this->assign('spAvailability', $_POST['f'][$this->_tpl_vars['sp_day']]); ?>

                <select name="f[availability_<?php echo $this->_tpl_vars['wd_item']['day']; ?>
][from]">
                    <option value="-1"><?php echo $this->_tpl_vars['lang']['not_available']; ?>
</option>
                    <?php $_from = $this->_tpl_vars['availability']['time_range']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['at_key'] => $this->_tpl_vars['at_item']):
?>
                        <option <?php if ($this->_tpl_vars['spAvailability']['from'] == $this->_tpl_vars['at_key']): ?>selected<?php endif; ?> value="<?php echo $this->_tpl_vars['at_key']; ?>
"><?php echo $this->_tpl_vars['lang']['from']; ?>
 <?php echo $this->_tpl_vars['at_item']; ?>
</option>
                    <?php endforeach; endif; unset($_from); ?>
                </select><select name="f[availability_<?php echo $this->_tpl_vars['wd_item']['day']; ?>
][to]">
                    <option value="-1"><?php echo $this->_tpl_vars['lang']['not_available']; ?>
</option>
                    <?php $_from = $this->_tpl_vars['availability']['time_range']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['at_key'] => $this->_tpl_vars['at_item']):
?>
                        <option <?php if ($this->_tpl_vars['spAvailability']['to'] == $this->_tpl_vars['at_key']): ?>selected<?php endif; ?> value="<?php echo $this->_tpl_vars['at_key']; ?>
"><?php echo $this->_tpl_vars['lang']['to']; ?>
 <?php echo $this->_tpl_vars['at_item']; ?>
</option>
                    <?php endforeach; endif; unset($_from); ?>
                </select>
            </div>
        </div>
    <?php endforeach; endif; unset($_from); ?>
</div>

<!-- availability_field.tpl end -->