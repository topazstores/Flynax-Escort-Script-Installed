<?php /* Smarty version 2.6.26, created on 2026-03-25 14:58:50
         compiled from blocks/escort_rates_field.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'df', 'blocks/escort_rates_field.tpl', 4, false),array('modifier', 'count', 'blocks/escort_rates_field.tpl', 84, false),)), $this); ?>
<!-- escort_rates.tpl -->

<?php if (! empty ( $this->_tpl_vars['field']['Condition'] )): ?>
    <?php $this->assign('df_source', ((is_array($_tmp=$this->_tpl_vars['field']['Condition'])) ? $this->_run_mod_handler('df', true, $_tmp) : smarty_modifier_df($_tmp))); ?>
<?php else: ?>
    <?php $this->assign('df_source', $this->_tpl_vars['field']['Values']); ?>
<?php endif; ?>

<?php $this->assign('escort_rates', $_POST['f']['escort_rates']); ?>
<?php $this->assign('df_currency', ((is_array($_tmp='currency')) ? $this->_run_mod_handler('df', true, $_tmp) : smarty_modifier_df($_tmp))); ?>
<?php $this->assign('esc_val', '*cust0m*'); ?>

<div id="esf-rates-master-container">
    <div class="esf-rates-field-container">
        <?php $_from = $this->_tpl_vars['escort_rates']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['index'] => $this->_tpl_vars['profile_rate']):
?>

        <?php $this->assign('custom_rate', false); ?>
        <?php if ($this->_tpl_vars['profile_rate']['rate'] == $this->_tpl_vars['esc_val']): ?>
            <?php $this->assign('custom_rate', true); ?>
        <?php endif; ?>

        <div class="submit-cell">
            <div class="name"></div>
            <div id="sf_field_<?php echo $this->_tpl_vars['field']['Key']; ?>
_<?php echo $this->_tpl_vars['index']; ?>
" class="esf field"><?php echo '<div class="esf-div-rates"><select name="f[escort_rates]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][rate]"class="esf-select-rates'; ?><?php if ($this->_tpl_vars['custom_rate']): ?><?php echo ' hide'; ?><?php endif; ?><?php echo '"index="'; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '"><option value="-1">'; ?><?php echo $this->_tpl_vars['lang']['not_available']; ?><?php echo '</option>'; ?><?php $_from = $this->_tpl_vars['df_source']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['erate']):
?><?php echo '<option '; ?><?php if ($this->_tpl_vars['erate']['Key'] == $this->_tpl_vars['profile_rate']['rate']): ?><?php echo 'selected '; ?><?php endif; ?><?php echo 'value="'; ?><?php echo $this->_tpl_vars['erate']['Key']; ?><?php echo '">'; ?><?php if ($this->_tpl_vars['erate']['name']): ?><?php echo ''; ?><?php echo $this->_tpl_vars['erate']['name']; ?><?php echo ''; ?><?php else: ?><?php echo ''; ?><?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['erate']['pName']]; ?><?php echo ''; ?><?php endif; ?><?php echo '</option>'; ?><?php endforeach; endif; unset($_from); ?><?php echo '<option '; ?><?php if ($this->_tpl_vars['custom_rate']): ?><?php echo 'selected'; ?><?php endif; ?><?php echo ' value="'; ?><?php echo $this->_tpl_vars['esc_val']; ?><?php echo '">'; ?><?php echo $this->_tpl_vars['lang']['escort_custom_rate']; ?><?php echo '</option></select><input type="text"value="'; ?><?php echo $this->_tpl_vars['profile_rate']['custom_rate']; ?><?php echo '"name="f[escort_rates]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][custom_rate]"class="esf-input-custom-rate '; ?><?php if (! $this->_tpl_vars['custom_rate']): ?><?php echo 'hide'; ?><?php endif; ?><?php echo '" /><img class="remove'; ?><?php if (! $this->_tpl_vars['custom_rate']): ?><?php echo ' hide'; ?><?php endif; ?><?php echo '"id="reset-rate-'; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '" src="'; ?><?php echo $this->_tpl_vars['rlTplBase']; ?><?php echo 'img/blank.gif" /></div><input placeholder="'; ?><?php echo $this->_tpl_vars['lang']['price']; ?><?php echo '" type="text" name="f[escort_rates]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][price]"value="'; ?><?php echo $this->_tpl_vars['profile_rate']['price']; ?><?php echo '"class="esf-input-price numeric" /><select name="f[escort_rates]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][currency]" class="esf-select-currency">'; ?><?php $_from = $this->_tpl_vars['df_currency']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['currency']):
?><?php echo '<option '; ?><?php if ($this->_tpl_vars['currency']['Key'] == $this->_tpl_vars['profile_rate']['currency']): ?><?php echo 'selected'; ?><?php endif; ?><?php echo ' value="'; ?><?php echo $this->_tpl_vars['currency']['Key']; ?><?php echo '">'; ?><?php echo $this->_tpl_vars['currency']['name']; ?><?php echo '</option>'; ?><?php endforeach; endif; unset($_from); ?><?php echo '</select><img class="remove" id="remove-rate-'; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '" src="'; ?><?php echo $this->_tpl_vars['rlTplBase']; ?><?php echo 'img/blank.gif" />'; ?>

            </div>
        </div>
        <?php endforeach; endif; unset($_from); ?>
    </div>

    <div class="esf-rates-add-field-container">
        <div class="submit-cell buttons">
            <div class="name"></div>
            <div id="sf_field_add_<?php echo $this->_tpl_vars['field']['Key']; ?>
" class="field">
                <a href="javascript:escortRates.create()" rel="nofollow"><?php echo $this->_tpl_vars['lang']['add_new_escort_rate']; ?>
</a>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
var escort_rates_count = parseInt('<?php echo count($this->_tpl_vars['escort_rates']); ?>
');
var df_source = '<option value="-1"><?php echo $this->_tpl_vars['lang']['not_available']; ?>
</option>';
var df_currency = '';

<?php $_from = $this->_tpl_vars['df_source']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['js_source']):
?>
    df_source += '<?php echo '<option value="'; ?><?php echo $this->_tpl_vars['js_source']['Key']; ?><?php echo '">'; ?><?php if ($this->_tpl_vars['js_source']['name']): ?><?php echo ''; ?><?php echo $this->_tpl_vars['js_source']['name']; ?><?php echo ''; ?><?php else: ?><?php echo ''; ?><?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['js_source']['pName']]; ?><?php echo ''; ?><?php endif; ?><?php echo '</option>'; ?>
';
<?php endforeach; endif; unset($_from); ?>
df_source += '<option value="<?php echo $this->_tpl_vars['esc_val']; ?>
"><?php echo $this->_tpl_vars['lang']['escort_custom_rate']; ?>
</option>';

<?php $_from = $this->_tpl_vars['df_currency']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['js_currency']):
?>
    df_currency += '<option value="<?php echo $this->_tpl_vars['js_currency']['Key']; ?>
"><?php echo $this->_tpl_vars['js_currency']['name']; ?>
</option>';
<?php endforeach; endif; unset($_from); ?>

<?php echo '
    var escortRatesClass = function() {
        // desc
        this.onChange = function(index, selector) {
            if ($(selector).val() == \''; ?>
<?php echo $this->_tpl_vars['esc_val']; ?>
<?php echo '\') {
                $(selector).fadeOut(\'fast\', function() {
                    $(\'input[name="f[escort_rates][\'+ index +\'][custom_rate]"]\').fadeIn(\'fast\');
                    $(\'img#reset-rate-\'+ index).fadeIn(\'fast\');
                });
            }
        }
        // desc
        this.onReset = function(index) {
            $(\'input[name="f[escort_rates][\'+ index +\'][custom_rate]"]\').fadeOut(\'fast\', function() {
                $(\'select[name="f[escort_rates][\'+ index +\'][rate]"] option:eq(0)\').attr(\'selected\', true);
                $(\'select[name="f[escort_rates][\'+ index +\'][rate]"]\').fadeIn(\'fast\');
                $(\'img[id^="reset-rate-\'+ index +\'"]\').hide();
            });
        }
        // desc
        this.onRemove = function(index) {
            $(\'div#sf_field_escort_rates_\'+ index)
            .closest(\'div.submit-cell\')
            .fadeOut(\'fast\', function() {
                $(this).remove()
            });
        }
        // desc
        this.create = function addEscortRate() {
            var index = escort_rates_count++;

            $(\'<div/>\', {\'class\':\'submit-cell\'}).append(
                $(\'<div/>\', {\'class\':\'name\'})).append(
                $(\'<div/>\', {\'class\':\'esf field\', \'id\':\'sf_field_escort_rates_\'+ index}).append(
                    $(\'<div/>\', {\'class\':\'esf-div-rates\'}).append(
                        $(\'<select/>\', {
                            \'class\': \'esf-select-rates\',
                            \'name\' : \'f[escort_rates][\'+ index +\'][rate]\',
                            on: {
                                change: function() {
                                    escortRates.onChange(index, this);
                                }
                            }
                        }).append(df_source),
                        $(\'<input/>\', {
                            \'type\' : \'text\',
                            \'class\': \'esf-input-custom-rate hide\',
                            \'name\' : \'f[escort_rates][\'+ index +\'][custom_rate]\'
                        }),
                        $(\'<img/>\', {
                            \'class\': \'remove hide\',
                            \'src\'  : rlConfig[\'tpl_base\'] + \'img/blank.gif\',
                            \'id\'   : \'reset-rate-\'+ index,
                            on: {
                                click: function() {
                                    escortRates.onReset(index);
                                }
                            }
                        })
                    ),
                    $(\'<input/>\', {
                        \'type\' : \'text\',
                        \'name\' : \'f[escort_rates][\'+ index +\'][price]\',
                        \'class\': \'esf-input-price\',
                        \'placeholder\': lang[\'price\']
                    }).numeric(),
                    $(\'<select/>\', {
                        \'class\': \'esf-select-currency\',
                        \'name\' : \'f[escort_rates][\'+ index +\'][currency]\',
                    }).append(df_currency),
                    $(\'<img/>\', {
                        \'class\': \'remove\',
                        \'src\'  : rlConfig[\'tpl_base\'] + \'img/blank.gif\',
                        \'id\'   : \'remove-rate-\'+ index,
                        on: {
                            click: function() {
                                escortRates.onRemove(index);
                            }
                        }
                    })
                )
            ).appendTo(\'div.esf-rates-field-container\');
        }
    }
    var escortRates = new escortRatesClass();

    $(\'select.esf-select-rates\').change(function() {
        var index = parseInt($(this).attr(\'index\'));
        escortRates.onChange(index, this);
    });
    $(\'img[id^="reset-rate-"]\').click(function() {
        var index = parseInt($(this).attr(\'id\').split(\'-\')[2]);
        escortRates.onReset(index);
    });
    $(\'img[id^="remove-rate-"]\').click(function() {
        var index = parseInt($(this).attr(\'id\').split(\'-\')[2]);
        escortRates.onRemove(index);
    });
'; ?>

</script>

<!-- escort_rates.tpl end -->