<!-- modal login content -->

{if $loginAttemptsLeft > 0 && $config.security_login_attempt_user_module}
    <div class="attention">{$loginAttemptsMess}</div>
{elseif $loginAttemptsLeft <= 0 && $config.security_login_attempt_user_module}
    <div class="attention">
        {assign var='periodVar' value=`$smarty.ldelim`period`$smarty.rdelim`}
        {assign var='replace' value='<b>'|cat:$config.security_login_attempt_user_period|cat:'</b>'}
        {assign var='regReplace' value='<span class="red">$1</span>'}
        {$lang.login_attempt_error|replace:$periodVar:$replace|regex_replace:'/\[(.*)\]/':$regReplace}
    </div>
{/if}

<form {if $loginAttemptsLeft <= 0 && $config.security_login_attempt_user_module}onsubmit="return false;"{/if} action="{$rlBase}{if $config.mod_rewrite}{$pages.login}.html{else}?page={$pages.login}{/if}" method="post">
    <input type="hidden" name="action" value="login" />

    <div class="submit-cell">
        <div class="field">
            <input placeholder="{if $config.account_login_mode == 'email'}{$lang.mail}{else}{$lang.username}{/if}" {if $loginAttemptsLeft <= 0 && $config.security_login_attempt_user_module}disabled="disabled" class="disabled"{/if} type="text" name="username" maxlength="35" value="{$smarty.post.username}" />
        </div>
    </div>
    <div class="submit-cell">
        <div class="field">
            <input placeholder="{$lang.password}" {if $loginAttemptsLeft <= 0 && $config.security_login_attempt_user_module}disabled="disabled" class="disabled"{/if} type="password" name="password" maxlength="35" />
        </div>
    </div>

    <div class="submit-cell">
        <div class="field align-center">
            <div class="nowrap">
                <input type="submit" value="{$lang.login}" {if $loginAttemptsLeft <= 0 && $config.security_login_attempt_user_module}disabled="disabled"{/if} />
                <span class="hookUserNavbar">{rlHook name='tplUserNavbar'}</span>
            </div>
            
            {if $config.remember_me}
                <div class="remember-me">
                    <label><input type="checkbox" name="remember_me" checked="checked" />{$lang.remember_me}</label>
                </div>
            {/if}

            <div style="padding: 20px 0 0 0;">{$lang.forgot_pass} <a title="{$lang.remind_pass}" href="{$rlBase}{if $config.mod_rewrite}{$pages.remind}.html{else}?page={$pages.remind}{/if}">{$lang.remind}</a></div>
        </div>
    </div>

</form>

<!-- modal login content end -->
