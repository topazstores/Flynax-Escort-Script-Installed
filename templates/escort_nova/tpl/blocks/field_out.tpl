<!-- field output tpl -->

{if $item.Type == 'text' && $item.Key == 'availability'}
	{foreach from=$item.value item='availability'}
		<div class="table-cell clearfix" id="df_field_availability_{$availability.day}">
			<div class="name">{$availability.title}:</div>
			<div class="value">{$availability.from} - {$availability.to}</div>
		</div>
	{/foreach}
{else}
	<div class="{strip}table-cell clearfix
            {if $group.Key == 'about_me'} col-md-6 col-sm-6 col-xs-12 two-columns{/if}
            {if $small} small{/if}
            {if ($item.Type == 'checkbox' && $item.Opt1) || $item.Type == 'textarea'} wide-field
                {if $item.Type == 'textarea'} textarea{/if}
            {/if}
            {if $item.Type == 'phone'} phone{/if}{/strip}" 
        id="df_field_{$item.Key}">
		{if $item.Type == 'image' && $small}{else}
			<div class="name" title="{$item.name}">{if !$small}<div><span>{$item.name}</span></div>{else}{if $item.name}{$item.name}{else}{$lang[$item.pName]}{/if}{/if}</div>
		{/if}
		<div class="value{if $item.Type == 'image'} image{/if}">
		{include file='blocks'|cat:$smarty.const.RL_DS|cat:'field_out_value.tpl'}
		</div>
	</div>
{/if}

<!-- field output tpl end -->
