<?php /* Smarty version 2.6.26, created on 2026-03-24 16:49:53
         compiled from blocks/horizontal_search.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count', 'blocks/horizontal_search.tpl', 20, false),array('modifier', 'cat', 'blocks/horizontal_search.tpl', 23, false),array('function', 'phrase', 'blocks/horizontal_search.tpl', 23, false),)), $this); ?>
<!-- home page search box tpl -->

<div class="horizontal-search">
    <div class="search-block-content">
        <?php $_from = $this->_tpl_vars['search_forms']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['sformsF'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['sformsF']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['sf_key'] => $this->_tpl_vars['search_form']):
        $this->_foreach['sformsF']['iteration']++;
?>
            <?php $this->assign('spage_key', $this->_tpl_vars['listing_types'][$this->_tpl_vars['search_form']['listing_type']]['Page_key']); ?>
            <?php $this->assign('listing_type', $this->_tpl_vars['listing_types'][$this->_tpl_vars['search_form']['listing_type']]); ?>
            <?php $this->assign('post_form_key', $this->_tpl_vars['sf_key']); ?>
            
            <div id="area_<?php echo $this->_tpl_vars['sf_key']; ?>
" class="search_tab_area<?php if (! ($this->_foreach['sformsF']['iteration'] <= 1)): ?> hide<?php endif; ?>">
                <form class="row" method="<?php echo $this->_tpl_vars['listing_types'][$this->_tpl_vars['search_form']['listing_type']]['Submit_method']; ?>
" action="<?php echo $this->_tpl_vars['rlBase']; ?>
<?php if ($this->_tpl_vars['config']['mod_rewrite']): ?><?php echo $this->_tpl_vars['pages'][$this->_tpl_vars['spage_key']]; ?>
/<?php echo $this->_tpl_vars['search_results_url']; ?>
.html<?php else: ?>?page=<?php echo $this->_tpl_vars['pages'][$this->_tpl_vars['spage_key']]; ?>
&<?php echo $this->_tpl_vars['search_results_url']; ?>
<?php endif; ?>"><?php echo '<input type="hidden" name="action" value="search" /><input type="hidden" name="post_form_key" value="'; ?><?php echo $this->_tpl_vars['sf_key']; ?><?php echo '" />'; ?><?php if ($this->_tpl_vars['search_form']['arrange_field']): ?><?php echo '<input type="hidden" name="f['; ?><?php echo $this->_tpl_vars['search_form']['arrange_field']; ?><?php echo ']" value="'; ?><?php echo $this->_tpl_vars['search_form']['arrange_value']; ?><?php echo '" />'; ?><?php endif; ?><?php echo '<!-- tabs -->'; ?><?php if (count($this->_tpl_vars['search_forms']) > 1): ?><?php echo '<div class="search-form-cell form-switcher"><div class="align-items-end"><span>'; ?><?php if ($this->_tpl_vars['search_form']['arrange_field']): ?><?php echo ''; ?><?php echo rlLang::getPhrase(array('key' => ((is_array($_tmp='listing_fields+name+')) ? $this->_run_mod_handler('cat', true, $_tmp, $this->_tpl_vars['search_form']['arrange_field']) : smarty_modifier_cat($_tmp, $this->_tpl_vars['search_form']['arrange_field']))), $this);?><?php echo ''; ?><?php else: ?><?php echo ''; ?><?php echo $this->_tpl_vars['lang']['listing_type']; ?><?php echo ''; ?><?php endif; ?><?php echo '</span><div>'; ?><?php if (count($this->_tpl_vars['search_forms']) > 3): ?><?php echo '<select name="pills_'; ?><?php echo $this->_tpl_vars['sf_key']; ?><?php echo '">'; ?><?php $_from = $this->_tpl_vars['search_forms']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['pill_key'] => $this->_tpl_vars['search_pill']):
?><?php echo '<option value="'; ?><?php echo $this->_tpl_vars['pill_key']; ?><?php echo '"'; ?><?php if ($this->_tpl_vars['sf_key'] == $this->_tpl_vars['pill_key']): ?><?php echo ' selected="selected"'; ?><?php endif; ?><?php echo '>'; ?><?php echo $this->_tpl_vars['search_pill']['name']; ?><?php echo '</option>'; ?><?php endforeach; endif; unset($_from); ?><?php echo '</select>'; ?><?php else: ?><?php echo '<span class="pills d-flex" data-key="'; ?><?php echo $this->_tpl_vars['sf_key']; ?><?php echo '">'; ?><?php $_from = $this->_tpl_vars['search_forms']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['pill_key'] => $this->_tpl_vars['search_pill']):
?><?php echo '<label class="flex-fill" data-key="'; ?><?php echo $this->_tpl_vars['pill_key']; ?><?php echo '" title="'; ?><?php echo $this->_tpl_vars['search_pill']['name']; ?><?php echo '"><input type="radio" value="'; ?><?php echo $this->_tpl_vars['pill_key']; ?><?php echo '" name="pills_'; ?><?php echo $this->_tpl_vars['sf_key']; ?><?php echo '" '; ?><?php if ($this->_tpl_vars['sf_key'] == $this->_tpl_vars['pill_key']): ?><?php echo 'checked="checked"'; ?><?php endif; ?><?php echo ' />'; ?><?php echo $this->_tpl_vars['search_pill']['name']; ?><?php echo '</label>'; ?><?php endforeach; endif; unset($_from); ?><?php echo '</span>'; ?><?php endif; ?><?php echo '</div></div></div>'; ?><?php endif; ?><?php echo '<!-- tabs end -->'; ?><?php $_from = $this->_tpl_vars['search_form']['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?><?php echo ''; ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp='blocks')) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'fields_search_horizontal.tpl') : smarty_modifier_cat($_tmp, 'fields_search_horizontal.tpl')), 'smarty_include_vars' => array('fields' => $this->_tpl_vars['item']['Fields'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php echo ''; ?><?php endforeach; endif; unset($_from); ?><?php echo '<div class="search-form-cell two-fields d-flex flex-column justify-content-end ml-auto"><div class="align-items-end"><span></span><div><input type="submit" value="'; ?><?php echo $this->_tpl_vars['lang']['search']; ?><?php echo '" />'; ?><?php if ($this->_tpl_vars['listing_types'][$this->_tpl_vars['search_form']['listing_type']]['Advanced_search'] && $this->_tpl_vars['listing_types'][$this->_tpl_vars['search_form']['listing_type']]['Advanced_search_availability']): ?><?php echo '<a class="button advanced-search" title="'; ?><?php echo $this->_tpl_vars['lang']['advanced_search']; ?><?php echo '" href="'; ?><?php echo $this->_tpl_vars['rlBase']; ?><?php echo ''; ?><?php if ($this->_tpl_vars['config']['mod_rewrite']): ?><?php echo ''; ?><?php echo $this->_tpl_vars['pages'][$this->_tpl_vars['spage_key']]; ?><?php echo '/'; ?><?php echo $this->_tpl_vars['advanced_search_url']; ?><?php echo '.html'; ?><?php else: ?><?php echo '?page='; ?><?php echo $this->_tpl_vars['pages'][$this->_tpl_vars['spage_key']]; ?><?php echo '&'; ?><?php echo $this->_tpl_vars['advanced_search_url']; ?><?php echo ''; ?><?php endif; ?><?php echo '">'; ?><?php echo $this->_tpl_vars['lang']['advanced_search']; ?><?php echo '</a>'; ?><?php endif; ?><?php echo '</div></div></div>'; ?>
</form>
            </div>
        <?php endforeach; endif; unset($_from); ?>

        <?php if (count($this->_tpl_vars['search_forms']) > 1): ?>
        <script class="fl-js-dynamic">
        <?php echo '

        (function(){
            $(\'.form-switcher label\').click(function(e){
                e.stopPropagation();
                searchFormSwitcher($(this).data(\'key\'));
                return false;
            });

            $(\'.form-switcher select\').change(function(e){
                e.stopPropagation();
                searchFormSwitcher($(this).val());
                return false;
            });

            var searchFormSwitcher = function(key){
                $(\'.search-block-content > .search_tab_area\').addClass(\'hide\');
                $(\'#area_\' + key).removeClass(\'hide\');
            }
        })();

        '; ?>

        </script>
        <?php endif; ?>
    </div>
</div>

<!-- home page search box tpl end -->