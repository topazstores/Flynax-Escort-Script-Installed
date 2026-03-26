	{if $smarty.cookies.content_accepted}
		<footer class="page-footer">
			<div class="point1 clearfix">
				<span class="scroll-top"></span>

				<nav class="footer-menu">
					{include file='menus'|cat:$smarty.const.RL_DS|cat:'footer_menu.tpl'}
				</nav>

				{include file='footer_data.tpl'}
			</div>
		</footer>
		
		{rlHook name='tplFooter'}
	{/if}

	</div>

	{*if !$isLogin && $smarty.cookies.content_accepted}
		<div id="login_modal_source" class="hide">
			<div class="tmp-dom">
				<div class="caption_padding">{$lang.login}</div>
				
				{include file='blocks'|cat:$smarty.const.RL_DS|cat:'login_modal.tpl'}
			</div>
		</div>
	{/if*}
	
	{displayCSS mode='footer'}

	{displayJS}
</body>
</html>