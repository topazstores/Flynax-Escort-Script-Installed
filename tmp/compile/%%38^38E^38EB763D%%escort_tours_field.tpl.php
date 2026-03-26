<?php /* Smarty version 2.6.26, created on 2026-03-25 14:58:50
         compiled from blocks/escort_tours_field.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'geoAutocompleteAPI', 'blocks/escort_tours_field.tpl', 54, false),array('modifier', 'count', 'blocks/escort_tours_field.tpl', 57, false),)), $this); ?>
<!-- escort tours field -->

<?php $this->assign('escort_tours', $_POST['f']['escort_tours']); ?>

<div id="esf-tours-master-container">
    <div class="esf-tours-field-container">
        <?php $_from = $this->_tpl_vars['escort_tours']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['escortTours'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['escortTours']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['index'] => $this->_tpl_vars['tour']):
        $this->_foreach['escortTours']['iteration']++;
?>
            <div class="submit-cell">
                <div class="name">
                    <?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pName']]; ?>
 <?php echo $this->_foreach['escortTours']['iteration']; ?>

                    <?php if ($this->_tpl_vars['field']['Required']): ?><span class="red">&nbsp;*</span><?php endif; ?>
                    <?php if (! empty ( $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']] )): ?><img class="qtip" alt="" title="<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']]; ?>
" id="fd_<?php echo $this->_tpl_vars['field']['Key']; ?>
" src="<?php echo $this->_tpl_vars['rlTplBase']; ?>
img/blank.gif" /><?php endif; ?>
                </div>

                <div id="sf_field_<?php echo $this->_tpl_vars['field']['Key']; ?>
_<?php echo $this->_tpl_vars['index']; ?>
" class="field two-inline"><?php echo '<div><input type="text"placeholder="'; ?><?php echo $this->_tpl_vars['lang']['date_from']; ?><?php echo '"value="'; ?><?php echo $this->_tpl_vars['tour']['from']; ?><?php echo '"name="f[escort_tours]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][from]"class="esf-input-from date"autocomplete="off" /><input type="text"placeholder="'; ?><?php echo $this->_tpl_vars['lang']['date_to']; ?><?php echo '"value="'; ?><?php echo $this->_tpl_vars['tour']['to']; ?><?php echo '"name="f[escort_tours]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][to]"class="esf-input-to date"autocomplete="off" /><img class="remove" id="remove-tour-'; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '" src="'; ?><?php echo $this->_tpl_vars['rlTplBase']; ?><?php echo 'img/blank.gif" /></div><div><input type="text" value="'; ?><?php echo $this->_tpl_vars['tour']['location']; ?><?php echo '" name="f[escort_tours]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][location]" class="esf-input-location" /><input type="hidden" value="'; ?><?php echo $this->_tpl_vars['tour']['latitude']; ?><?php echo '" name="f[escort_tours]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][latitude]"/><input type="hidden" value="'; ?><?php echo $this->_tpl_vars['tour']['longitude']; ?><?php echo '" name="f[escort_tours]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][longitude]"/><input type="hidden" value="'; ?><?php echo $this->_tpl_vars['tour']['place_id']; ?><?php echo '" name="f[escort_tours]['; ?><?php echo $this->_tpl_vars['index']; ?><?php echo '][place_id]"/></div>'; ?>
</div>
            </div>
        <?php endforeach; endif; unset($_from); ?>
    </div>

    <div class="esf-tours-add-field-container">
        <div class="submit-cell buttons">
            <div class="name"></div>
            <div id="sf_field_add_<?php echo $this->_tpl_vars['field']['Key']; ?>
" class="field">
                <a href="javascript:escortTours.create(); escortTours.onChange(); escortTours.geoAutocomplete();" rel="nofollow"><?php echo $this->_tpl_vars['lang']['add_new_escort_tour']; ?>
</a>
            </div>
        </div>
    </div>
</div>

<?php echo rlSmarty::geoAutocompleteAPI(array(), $this);?>


<script class="fl-js-dynamic">
var escort_tours_count = parseInt('<?php echo count($this->_tpl_vars['escort_tours']); ?>
');
var escort_tours_submit = true;

<?php echo '
    var escortToursClass = function() {
        /* initialization */
        this.init = function() {
            $(\'img[id^="remove-tour-"]\').click(function() {
                escortTours.onRemove(parseInt($(this).attr(\'id\').split(\'-\')[2]));
            });

            if (escort_tours_count > 0) {
                $(\'.esf-tours-field-container .date\').datepicker({
                    showOn     : \'focus\',
                    dateFormat : \'yy-mm-dd\',
                    changeMonth: true,
                    changeYear : true,
                    yearRange  : \'-100:+30\'
                }).datepicker($.datepicker.regional[\''; ?>
<?php echo @RL_LANG_CODE; ?>
<?php echo '\']);
            }

            $(\'input.esf-input-location\').focus(function(){
                escort_tours_submit = false;
            }).blur(function(){
                escort_tours_submit = true;
            });

            $(\'input.esf-input-location:first\').closest(\'form\').on(\'submit\', function(){
                if (!escort_tours_submit) {
                    return false;
                }
            });

            escortTours.geoAutocomplete();
        }
        /* change tour names */
        this.onChange = function(){
            var tour_number = 0;

            $(\'.esf-tours-field-container .name\').each(function(){
                tour_number++;
                $(this).text(\''; ?>
<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pName']]; ?>
<?php echo ' \' + tour_number).append(
                    $(\'<span/>\', {
                        \'class\' : \'red\'
                    }).text(\''; ?>
<?php if ($this->_tpl_vars['field']['Required']): ?> *<?php else: ?><?php endif; ?><?php echo '\'),
                    $(\'<img/>\', {
                        \'class\' : \'qtip '; ?>
<?php if (empty ( $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']] )): ?>hide<?php endif; ?><?php echo '\',
                        \'title\' : \''; ?>
<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']]; ?>
<?php echo '\',
                        \'id\' : \'fd_'; ?>
<?php echo $this->_tpl_vars['field']['Key']; ?>
<?php echo '\',
                        \'src\' : rlConfig[\'tpl_base\'] + \'img/blank.gif\'
                    }).qtip({
                        content: \''; ?>
<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']]; ?>
<?php echo '\',
                        show: \'mouseover\',
                        hide: \'mouseout\',
                        position: {
                            corner: {
                                target: \'topMiddle\',
                                tooltip: \'bottomMiddle\'
                            }
                        },
                        style: tmp_style
                    })
                )
            });
        }

        /* remove tour */
        this.onRemove = function(index) {
            $(\'div#sf_field_escort_tours_\'+ index)
            .closest(\'div.submit-cell\')
            .fadeOut(\'fast\', function() {
                $(this).remove();
                escortTours.onChange();
            });
        }
        /* creatу a new tour */
        this.create = function() {
            var index = escort_tours_count++;

            $(\'<div/>\', {\'class\':\'submit-cell\'}).append(
                $(\'<div/>\', {\'class\': \'name\'}).text(\''; ?>
<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pName']]; ?>
<?php echo '\').append(
                    $(\'<span/>\', {
                        \'class\' : \'red\'
                    }).text(\''; ?>
<?php if ($this->_tpl_vars['field']['Required']): ?> *<?php else: ?><?php endif; ?><?php echo '\'),
                    $(\'<img/>\', {
                        \'class\' : \'qtip '; ?>
<?php if (empty ( $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']] )): ?>hide<?php endif; ?><?php echo '\',
                        \'title\' : \''; ?>
<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']]; ?>
<?php echo '\',
                        \'id\' : \'fd_'; ?>
<?php echo $this->_tpl_vars['field']['Key']; ?>
<?php echo '\',
                        \'src\' : rlConfig[\'tpl_base\'] + \'img/blank.gif\'
                    }).qtip({
                        content: \''; ?>
<?php echo $this->_tpl_vars['lang'][$this->_tpl_vars['field']['pDescription']]; ?>
<?php echo '\',
                        show: \'mouseover\',
                        hide: \'mouseout\',
                        position: {
                            corner: {
                                target: \'topMiddle\',
                                tooltip: \'bottomMiddle\'
                            }
                        },
                        style: tmp_style
                    })
                ),
                $(\'<div/>\', {\'class\':\'two-inline field\', \'id\':\'sf_field_escort_tours_\'+ index}).append(
                    $(\'<div/>\').append(
                        $(\'<input/>\', {
                            \'type\' : \'text\',
                            \'name\' : \'f[escort_tours][\' + index + \'][from]\',
                            \'class\' : \'esf-input-from date\',
                            \'placeholder\' : \''; ?>
<?php echo $this->_tpl_vars['lang']['date_from']; ?>
<?php echo '\'
                        }).datepicker({
                            showOn     : \'focus\',
                            dateFormat : \'yy-mm-dd\',
                            changeMonth: true,
                            changeYear : true,
                            yearRange  : \'-100:+30\'
                        }).datepicker($.datepicker.regional[\''; ?>
<?php echo @RL_LANG_CODE; ?>
<?php echo '\']),
                        $(\'<input/>\', {
                            \'type\' : \'text\',
                            \'name\' : \'f[escort_tours][\' + index + \'][to]\',
                            \'class\' : \'esf-input-to date\',
                            \'placeholder\' : \''; ?>
<?php echo $this->_tpl_vars['lang']['date_to']; ?>
<?php echo '\'
                        }).datepicker({
                            showOn     : \'focus\',
                            dateFormat : \'yy-mm-dd\',
                            changeMonth: true,
                            changeYear : true,
                            yearRange  : \'-100:+30\'
                        }).datepicker($.datepicker.regional[\''; ?>
<?php echo @RL_LANG_CODE; ?>
<?php echo '\']),
                        $(\'<img/>\', {
                            \'class\': \'remove\',
                            \'src\'  : rlConfig[\'tpl_base\'] + \'img/blank.gif\',
                            \'id\'   : \'remove-tour-\'+ index,
                            on: {
                                click: function() {
                                    escortTours.onRemove(index);
                                    escortTours.onChange();
                                }
                            }
                        })
                    ),
                    $(\'<div/>\').append(
                        $(\'<input/>\', {
                            \'type\' : \'text\',
                            \'name\' : \'f[escort_tours][\' + index + \'][location]\',
                            \'class\' : \'esf-input-location\'
                        }),
                        $(\'<input/>\', {
                            \'type\' : \'hidden\',
                            \'name\' : \'f[escort_tours][\' + index + \'][latitude]\'
                        }),
                        $(\'<input/>\', {
                            \'type\' : \'hidden\',
                            \'name\' : \'f[escort_tours][\' + index + \'][longitude]\'
                        }),
                        $(\'<input/>\', {
                            \'type\' : \'hidden\',
                            \'name\' : \'f[escort_tours][\' + index + \'][place_id]\'
                        })
                    )
                )
            ).appendTo(\'div.esf-tours-field-container\');
        }
        /* geolocation autocomplete */
        this.geoAutocomplete = function(){
            $(\'.esf-input-location\').each(function(){
                var $input = $(this);
                $input.geoAutocomplete({
                    onSelect: function(name, lat, lng){
                        $input.next().val(lat);
                        $input.next().next().val(lng);
                        $input.next().next().next().val(name);
                    }
                });
            });
        }
    }

    var tmp_style = jQuery.extend({}, qtip_style);
    tmp_style.tip = \'bottomMiddle\';

    var escortTours = new escortToursClass();

    $(document).ready(function(){
        escortTours.init();
    });
'; ?>

</script>

<!-- escort_tours.tpl end -->