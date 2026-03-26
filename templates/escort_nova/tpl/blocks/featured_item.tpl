{strip}{php}
global $page_info;

$block = $this -> get_template_vars('block');
$side_bar_exists = $this -> get_template_vars('side_bar_exists');
$class = 'col-lg-3 col-md-4 col-sm-6 ';

if (in_array($block['Side'], array('middle', 'bottom', 'top'))) {
    $class = $side_bar_exists ? 'col-sm-4' : 'col-lg-3 col-md-4 col-sm-6';
} elseif (in_array($block['Side'], array('middle_left', 'middle_right'))) {
    $class = 'col-lg-6';
}

$this -> assign('box_item_class', $class);
{/php}

{rlHook name='featuredItemTop'}

<li {if $featured_listing.ID}id="fli_{$featured_listing.ID}"{/if} class="{$box_item_class}{if !$featured_listing.Main_photo} no-picture{/if}">
    <div class="picture{if !$featured_listing.Main_photo} no-picture{/if}">
        {if $listing_types.$type.Photo}
    		<a title="{$featured_listing.listing_title}" {if $config.featured_new_window}target="_blank"{/if} href="{$featured_listing.url}">
                <img src="{if $featured_listing.Main_photo}{$smarty.const.RL_FILES_URL}{$featured_listing.Main_photo}{else}{$rlTplBase}img/blank_10x7.gif{/if}"
                    {if $featured_listing.Main_photo_x2}srcset="{$smarty.const.RL_FILES_URL}{$featured_listing.Main_photo_x2} 2x"{/if}
                    alt="{$featured_listing.listing_title}" />
                {rlHook name='tplFeaturedItemPhoto'}
    		</a>
        {/if}

        <ul class="ad-info">
            <li class="fields">
                {foreach from=$featured_listing.fields item='item' key='field' name='fieldsF'}
                    {if empty($item.value) || !$item.Details_page || ($item.Key == $config.price_tag_field || $item.Key|in_array:$tpl_settings.listing_grid_except_fields)}{continue}{/if}

                    <span id="flf_{$featured_listing.ID}_{$item.Key}">{$item.value}</span>
                {/foreach}
            </li>

            <li class="title" title="{$featured_listing.listing_title|strip_tags}">
                <a title="{$featured_listing.listing_title}" {if $config.featured_new_window}target="_blank"{/if} href="{$featured_listing.url}">
                    {$featured_listing.listing_title}
                </a>
            </li>

            <li class="icons">
                {rlHook name='tplFeaturedItemIcon'}

                <span id="fav_{$featured_listing.ID}" class="favorite add" title="{$lang.add_to_favorites}">
                    <span class="icon"></span>
                </span>
            </li>

            {rlHook name='tplFeaturedItemAdInfo'}
        </ul>
    </div>
</li>

{rlHook name='featuredItemBottom'}

{/strip}
