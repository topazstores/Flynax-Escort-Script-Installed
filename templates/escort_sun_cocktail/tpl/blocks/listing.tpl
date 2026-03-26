<!-- listing item -->

{rlHook name='listingTop'}

{if $listing.Listing_type}
	{assign var='listing_type' value=$listing_types[$listing.Listing_type]}
{/if}

<article class="item{if $listing.Featured} featured{/if}{if !$listing_type.Photo} no-image{/if} two-inline {if !$side_bar_exists} col-md-2{/if} col-sm-3 {rlHook name='tplListingItemClass'}">
	<div class="navigation-column">
		<div class="before-nav">{rlHook name='listingBeforeStats'}</div>

		<span class="category-info hide">
            <a href="{$rlBase}{if $config.mod_rewrite}{$pages[$listing_type.Page_key]}/{$listing.Path}{if $listing_type.Cat_postfix}.html{else}/{/if}{else}?page={$pages[$listing_type.Page_key]}&category={$listing.Category_ID}{/if}">
                {$listing.name}
            </a>
		</span>
	</div>

	<div class="main-column clearfix">
		{if $listing_type.Photo}
			<a title="{$listing.listing_title}" {if $config.view_details_new_window}target="_blank"{/if} href="{$listing.url}">
				<div class="picture{if !$listing.Main_photo} no-picture{/if}">
                    <img src="{if $listing.Main_photo}{$smarty.const.RL_FILES_URL}{$listing.Main_photo}{else}{$rlTplBase}img/blank_10x7.gif{/if}"
                        {if $listing.Main_photo_x2}srcset="{$smarty.const.RL_FILES_URL}{$listing.Main_photo_x2} 2x"{/if}
                        alt="{$listing.listing_title}" />
                    {rlHook name='tplListingItemPhoto'}

					{if !empty($listing.Main_photo) && $config.grid_photos_count}
						<span accesskey="{$listing.Photos_count}"></span>
					{/if}
				</div>
			</a>
		{/if}

		<ul class="ad-info{if $config.sf_display_fields} with-names{/if}">
			<li class="title">
				<a title="{$listing.listing_title}" 
                    {if $config.view_details_new_window}target="_blank"{/if} 
                    href="{$listing.url}">
                    {$listing.listing_title}
                </a>
			</li>
			
			<li class="fields">
				{foreach from=$listing.fields item='item' key='field' name='fListings'}
					{if empty($item.value) || !$item.Details_page || ($item.Key == $config.price_tag_field || $item.Key|in_array:$tpl_settings.listing_grid_except_fields)}{continue}{/if}

					{if $config.sf_display_fields}
						<div class="table-cell small clearfix">
							<div class="name">{$item.name}</div>
							<div class="value">{$item.value}</div>
						</div>
					{else}
					<span>{$item.value}</span>
					{/if}
				{/foreach}

				{rlHook name='listingAfterFields'}
			</li>

			<li id="fav_{$listing.ID}" class="favorite add" title="{$lang.add_to_favorites}">
				<span class="icon"></span>
			</li>
		</ul>

        <div class="statistic">
            <div>
                <span class="date">{$listing.Date|date_format:$smarty.const.RL_DATE_FORMAT}</span>
                {if $listing.Shows}<span class="shows">{$listing.Shows}</span>{/if}
            </div>

            <ul class="nav-column">{rlHook name='listingNavIcons'}</ul>
        </div>
	</div>
</article>

<!-- listing item end -->
