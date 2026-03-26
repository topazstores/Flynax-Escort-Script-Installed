<?php /* Smarty version 2.6.26, created on 2026-03-24 15:46:12
         compiled from blocks/shopping_cart.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'blocks/shopping_cart.tpl', 6, false),array('modifier', 'count', 'blocks/shopping_cart.tpl', 11, false),array('modifier', 'number_format', 'blocks/shopping_cart.tpl', 11, false),array('modifier', 'cat', 'blocks/shopping_cart.tpl', 15, false),)), $this); ?>
<!-- shopping cart tpl | template file -->

<?php if ($this->_tpl_vars['config']['shc_module'] && ! $this->_tpl_vars['config']['shc_use_box'] && $this->_tpl_vars['aHooks']['shoppingCart']): ?>
    <?php $this->assign('shc_total', '0.00'); ?>
    <?php $_from = $this->_tpl_vars['shcItems']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
        <?php echo smarty_function_math(array('equation' => "total + (price * quantity)",'total' => $this->_tpl_vars['shc_total'],'quantity' => $this->_tpl_vars['item']['Quantity'],'price' => $this->_tpl_vars['item']['Price'],'assign' => 'shc_total'), $this);?>
  
    <?php endforeach; endif; unset($_from); ?>

    <span class="circle cart-box-container selector">
        <span class="default">
            <span class="button"><span class="count"><?php echo count($this->_tpl_vars['shcItems']); ?>
</span>&nbsp;<?php echo $this->_tpl_vars['lang']['shc_count_items']; ?>
 / <span class="summary"><?php echo ((is_array($_tmp=$this->_tpl_vars['shc_total'])) ? $this->_run_mod_handler('number_format', true, $_tmp) : number_format($_tmp)); ?>
 <?php echo $this->_tpl_vars['config']['system_currency']; ?>
</span></span>
        </span>
        <span class="content hide">
            <ul id="shopping_cart_block" class="cart-items">
                <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => ((is_array($_tmp=((is_array($_tmp=((is_array($_tmp=@RL_PLUGINS)) ? $this->_run_mod_handler('cat', true, $_tmp, 'shoppingCart') : smarty_modifier_cat($_tmp, 'shoppingCart')))) ? $this->_run_mod_handler('cat', true, $_tmp, @RL_DS) : smarty_modifier_cat($_tmp, @RL_DS)))) ? $this->_run_mod_handler('cat', true, $_tmp, 'cart_items_responsive_42.tpl') : smarty_modifier_cat($_tmp, 'cart_items_responsive_42.tpl')), 'smarty_include_vars' => array('shcItems' => $this->_tpl_vars['shcItems'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
            </ul>
        </span>
    </span>

    <script type="text/javascript">
        var shc_template = '<?php echo $this->_tpl_vars['config']['template']; ?>
';

        <?php echo ' 
        $(document).ready(function() {
            $(\'.clear-cart\').live(\'click\', function() {
                $(\'.clear-cart\').flModal({
                    caption: \'\',
                    content: \''; ?>
<?php echo $this->_tpl_vars['lang']['shc_do_you_want_clear_cart']; ?>
<?php echo '\',
                    prompt: \'xajax_clearShoppingCart\',
                    width: \'auto\',
                    height: \'auto\',
                    click: false
                });
            });
        });
        '; ?>
 
    </script>
<?php endif; ?>

<!-- shopping cart tpl end -->