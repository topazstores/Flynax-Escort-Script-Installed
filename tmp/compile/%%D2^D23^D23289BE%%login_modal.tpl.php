<?php /* Smarty version 2.6.26, created on 2026-03-24 15:46:12
         compiled from blocks/login_modal.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'blocks/login_modal.tpl', 8, false),array('modifier', 'replace', 'blocks/login_modal.tpl', 10, false),array('modifier', 'regex_replace', 'blocks/login_modal.tpl', 10, false),)), $this); ?>
<!-- modal login content -->

<?php if ($this->_tpl_vars['loginAttemptsLeft'] > 0 && $this->_tpl_vars['config']['security_login_attempt_user_module']): ?>
    <div class="attention"><?php echo $this->_tpl_vars['loginAttemptsMess']; ?>
</div>
<?php elseif ($this->_tpl_vars['loginAttemptsLeft'] <= 0 && $this->_tpl_vars['config']['security_login_attempt_user_module']): ?>
    <div class="attention">
        <?php $this->assign('periodVar', ('{')."period".('}')); ?>
        <?php $this->assign('replace', ((is_array($_tmp=((is_array($_tmp='<b>')) ? $this->_run_mod_handler('cat', true, $_tmp, $this->_tpl_vars['config']['security_login_attempt_user_period']) : smarty_modifier_cat($_tmp, $this->_tpl_vars['config']['security_login_attempt_user_period'])))) ? $this->_run_mod_handler('cat', true, $_tmp, '</b>') : smarty_modifier_cat($_tmp, '</b>'))); ?>
        <?php $this->assign('regReplace', '<span class="red">$1</span>'); ?>
        <?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['lang']['login_attempt_error'])) ? $this->_run_mod_handler('replace', true, $_tmp, $this->_tpl_vars['periodVar'], $this->_tpl_vars['replace']) : smarty_modifier_replace($_tmp, $this->_tpl_vars['periodVar'], $this->_tpl_vars['replace'])))) ? $this->_run_mod_handler('regex_replace', true, $_tmp, '/\[(.*)\]/', $this->_tpl_vars['regReplace']) : smarty_modifier_regex_replace($_tmp, '/\[(.*)\]/', $this->_tpl_vars['regReplace'])); ?>

    </div>
<?php endif; ?>

<form <?php if ($this->_tpl_vars['loginAttemptsLeft'] <= 0 && $this->_tpl_vars['config']['security_login_attempt_user_module']): ?>onsubmit="return false;"<?php endif; ?> action="<?php echo $this->_tpl_vars['rlBase']; ?>
<?php if ($this->_tpl_vars['config']['mod_rewrite']): ?><?php echo $this->_tpl_vars['pages']['login']; ?>
.html<?php else: ?>?page=<?php echo $this->_tpl_vars['pages']['login']; ?>
<?php endif; ?>" method="post">
    <input type="hidden" name="action" value="login" />

    <div class="submit-cell">
        <div class="name"><?php echo $this->_tpl_vars['lang']['username']; ?>
</div>
        <div class="field">
            <input <?php if ($this->_tpl_vars['loginAttemptsLeft'] <= 0 && $this->_tpl_vars['config']['security_login_attempt_user_module']): ?>disabled="disabled" class="disabled"<?php endif; ?> type="text" name="username" maxlength="35" value="<?php echo $_POST['username']; ?>
" />
        </div>
    </div>
    <div class="submit-cell">
        <div class="name"><?php echo $this->_tpl_vars['lang']['password']; ?>
</div>
        <div class="field">
            <input <?php if ($this->_tpl_vars['loginAttemptsLeft'] <= 0 && $this->_tpl_vars['config']['security_login_attempt_user_module']): ?>disabled="disabled" class="disabled"<?php endif; ?> type="password" name="password" maxlength="35" />
        </div>
    </div>

    <div class="submit-cell buttons">
        <div class="name"></div>
        <div class="field">
            <input <?php if ($this->_tpl_vars['loginAttemptsLeft'] <= 0 && $this->_tpl_vars['config']['security_login_attempt_user_module']): ?>disabled="disabled" class="disabled"<?php endif; ?> type="submit" value="<?php echo $this->_tpl_vars['lang']['login']; ?>
" />

            <div style="padding: 10px 0 0 0;"><?php echo $this->_tpl_vars['lang']['forgot_pass']; ?>
 <a title="<?php echo $this->_tpl_vars['lang']['remind_pass']; ?>
" class="brown_12" href="<?php echo $this->_tpl_vars['rlBase']; ?>
<?php if ($this->_tpl_vars['config']['mod_rewrite']): ?><?php echo $this->_tpl_vars['pages']['remind']; ?>
.html<?php else: ?>?page=<?php echo $this->_tpl_vars['pages']['remind']; ?>
<?php endif; ?>"><?php echo $this->_tpl_vars['lang']['remind']; ?>
</a></div>
        </div>
    </div>
</form>

<!-- modal login content end -->