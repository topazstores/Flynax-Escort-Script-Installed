<!-- welcome screen -->

<section class="welcome">
	<div>
		<div id="logo">
			<a href="{$rlBase}" title="{$config.site_name}">
				<img alt="{$config.site_name}" 
                    src="{$rlTplBase}img/logo{if $is_dark}-dark{/if}.png" 
                    srcset="{$rlTplBase}img/@2x/logo{if $is_dark}-dark{/if}.png 2x" />
			</a>
		</div>

		<h3>{$lang.welcome_label_text}</h3>

		<nav class="buttons">
			<a href="javascript:enter();" class="button enter">{$lang.welcome_enter}</a>
			<a class="exit" title="{$lang.welcome_exit}" href="{$config.exit_url}">{$lang.welcome_exit}</a>
		</nav>

		<div class="message">{$lang.welcome_page_message}</div>
		<div class="cp">&copy; {$smarty.now|date_format:'%Y'}, {$lang.powered_by} <a title="{$lang.powered_by} {$lang.copy_rights}" href="{$lang.flynax_url}">{$lang.copy_rights}</a></div>
	</div>
</section>

<script type="text/javascript">
{literal}
function enter() {
	createCookie('content_accepted', 'true', 31);
	location.reload();
}
{/literal}
</script>

<!-- welcome screen end -->
