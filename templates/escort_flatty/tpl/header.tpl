{include file='head.tpl'}

	<div id="floor">
	{if $smarty.cookies.content_accepted}
	<header>
		<section>
			<div class="point1">
				<div id="hline1"></div>
				<div id="hline2"></div>

				<div id="logo">
					<a href="{$rlBase}" title="{$config.site_name}">
						<img alt="{$config.site_name}" 
                            src="{$rlTplBase}img/logo.png" 
                            srcset="{$rlTplBase}img/@2x/logo.png 2x" />
					</a>
				</div>

				<div id="top-navigation" class="clearfix">
					{include file='blocks'|cat:$smarty.const.RL_DS|cat:'user_navbar.tpl'}
					{include file='blocks'|cat:$smarty.const.RL_DS|cat:'lang_selector.tpl'}

					{rlHook name='tplHeaderUserNav'}
				</div>

				{rlHook name='tplHeaderNav'}
			</div>
		</section>
		<section class="main-menu">
			<nav class="point1">
				<div id="mline1"></div>
				<div id="mline2"></div>

				{include file='menus'|cat:$smarty.const.RL_DS|cat:'main_menu.tpl'}
			</nav>
		</section>
	</header>
	{/if}
