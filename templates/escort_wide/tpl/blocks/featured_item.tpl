{strip}{php}
global $page_info;

$block = $this -> get_template_vars('block');
$side_bar_exists = $this -> get_template_vars('side_bar_exists');
$class = 'col-md-3 col-sm-4';

if ($page_info['Key'] == 'home') {
    if (in_array($block['Side'], array('middle_left', 'middle_right'))) {
        $class = 'col-md-6 col-sm-4';
    }
} else {
    if ( in_array($block['Side'], array('middle', 'bottom', 'top'))) {
        $class = $side_bar_exists ? 'col-sm-4' : 'col-md-3 col-sm-4';
    } elseif (in_array($block['Side'], array('middle_left', 'middle_right'))) {
        $class = 'col-md-12 col-sm-4';
    }
}

$this -> assign('box_item_class', $class);
{/php}

{rlHook name='featuredItemTop'}

<li {if $featured_listing.ID}id="fli_{$featured_listing.ID}"{/if} class="{$box_item_class}{if !$featured_listing.Main_photo} no-picture{/if}">
	{if $listing_types.$type.Photo}
        <div class="picture">
    		<a title="{$featured_listing.listing_title}" {if $config.featured_new_window}target="_blank"{/if} href="{$featured_listing.url}">
                <img src="{if $featured_listing.Main_photo}{$smarty.const.RL_FILES_URL}{$featured_listing.Main_photo}{else}{$rlTplBase}img/blank_10x7.gif{/if}"
                    {if $featured_listing.Main_photo_x2}srcset="{$smarty.const.RL_FILES_URL}{$featured_listing.Main_photo_x2} 2x"{/if}
                    alt="{$featured_listing.listing_title}" />
                {rlHook name='tplFeaturedItemPhoto'}
    		</a>
        </div>
	{/if}

	<ul class="ad-info">
		<li class="title" title="{$featured_listing.fields.title.value|strip_tags}">
			<a {if $config.featured_new_window}target="_blank"{/if} href="{$featured_listing.url}">
				{$featured_listing.listing_title}
			</a>
		</li>

		<li class="two-inline fields">
            <nav class="icons">
                {rlHook name='tplFeaturedItemIcon'}

                <span id="fav_{$featured_listing.ID}" class="favorite add" title="{$lang.add_to_favorites}">
                    <span class="icon"></span>
                </span>
            </nav>

            <div>
			{foreach from=$featured_listing.fields item='item' key='field' name='fieldsF'}
				{if empty($item.value) || !$item.Details_page || ($item.Key == $config.price_tag_field || $item.Key|in_array:$tpl_settings.listing_grid_except_fields)}{continue}{/if}

				<span id="flf_{$featured_listing.ID}_{$item.Key}">{$item.value}</span>
			{/foreach}
            </div>
		</li>

        {rlHook name='tplFeaturedItemAdInfo'}
	</ul>
</li>

{rlHook name='featuredItemBottom'}

{/strip}
