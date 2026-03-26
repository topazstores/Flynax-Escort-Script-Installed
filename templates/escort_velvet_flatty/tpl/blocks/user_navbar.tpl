<!-- user navigation bar -->

<span class="user-navigation-bar">
	{if $isLogin}
		<span class="circle selector" id="user-navbar">
			<span class="default">{$isLogin}<span></span></span>
			<span class="content hide">
				<ul>
					{foreach from=$account_menu item='mItem'}
					{if $mItem.Key == 'my_messages' && !$config.messages_module}{continue}{/if}
					<li{if $page == $mItem.Path} class="active"{/if}>
						<a title="{$mItem.title}" href="{if $mItem.Page_type == 'external'}{$mItem.Controller}{else}{$rlBase}{if $config.mod_rewrite}{if $mItem.Path != ''}{$mItem.Path}.html{$mItem.Get_vars}{/if}{else}{if $mItem.Path != ''}?page={$mItem.Path}{$mItem.Get_vars|replace:'?':'&'}{/if}{/if}{/if}">{$mItem.name}</a>
						{if $mItem.Key == 'my_messages' && $new_messages}
							<a class="counter" title="{$lang.new_message_available|replace:'[count]':$new_messages}" href="{$rlBase}{if $config.mod_rewrite}{$pages.my_messages}.html{else}?page={$pages.my_messages}{/if}">{$new_messages}</a>
						{/if}
					</li>
					{/foreach}
					<li><a class="logout" title="{$lang.title_logout}" href="{$rlBase}{if $config.mod_rewrite}{$pages.login}.html?action=logout{else}?page={$pages.login}&amp;action=logout{/if}">{$lang.logout}</a></li>
				</ul>
					
				{rlHook name='tplAfterAccountMenu'}
			</span>
		</span>
	{else}
		{if $pages.registration}
			<a class="circle registration" title="{$lang.create_account}" href="{$rlBase}{if $config.mod_rewrite}{$pages.registration}.html{else}?page={$pages.registration}{/if}">{$lang.registration}</a>
		{/if}
		<a class="circle login" title="{$lang.login}" href="javascript://">{$lang.login}</a>
	{/if}
</span>

<script class="fl-js-static">{literal}
$(document).ready(function(){
	$('a.login').flModal({
		width : 300,
		height: 'auto',
		source: '#login_modal_source'
	});
});
{/literal}</script>

{if !$isLogin}
	<div id="login_modal_source" class="hide">
		<div class="tmp-dom">
			<div class="caption_padding">{$lang.login}</div>
			
			{include file='blocks'|cat:$smarty.const.RL_DS|cat:'login_modal.tpl'}
		</div>
	</div>
{/if}

<!-- user navigation bar end -->
