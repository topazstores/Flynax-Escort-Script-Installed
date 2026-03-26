	{if $smarty.cookies.content_accepted}
		<footer>
			<div>
				<div class="point1">
					<nav class="footer-menu">{include file='menus'|cat:$smarty.const.RL_DS|cat:'footer_menu.tpl'}</nav>
					<span class="scroll-top"></span>

					<div id="fline2"></div>
				</div>
			</div>
			<div>
				<div class="two-inline point1">
					<div class="icons">
						{if $pages.rss_feed}
						<a title="{$lang.subscribe_rss}" href="{getRssUrl mode='footer'}" target="_blank"><img alt="RSS Feed" src="{$rlTplBase}img/blank.gif" class="rss" /></a>
					{/if}
					<a target="_blank" title="{$lang.join_us_on_facebook}" href="{$config.facebook_page}"><img alt="facebook" src="{$rlTplBase}img/blank.gif" class="facebook" /></a>
					<a target="_blank" title="{$lang.join_us_on_twitter}" href="{$config.twitter_page}"><img alt="twitter" src="{$rlTplBase}img/blank.gif" class="twitter" /></a>
					</div>
					<div class="cp">&copy; {$smarty.now|date_format:'%Y'}, {$lang.powered_by} <a title="{$lang.powered_by} {$lang.copy_rights}" href="{$lang.flynax_url}">{$lang.copy_rights}</a></div>

					<div id="fline1"></div>
				</div>
			</div>
		</footer>
		
		{rlHook name='tplFooter'}
	{/if}
	</div>
	
	{displayCSS mode='footer'}

	{displayJS}
</body>
</html>