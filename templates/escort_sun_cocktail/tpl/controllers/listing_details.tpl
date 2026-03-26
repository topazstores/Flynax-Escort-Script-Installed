<!-- listing details -->

{if !$errors}

{if $config.map_module && $location.direct}
    {mapsAPI assign='mapAPI'}

    <script>
    rlConfig['mapAPI'] = [];
    rlConfig['mapAPI']['css'] = JSON.parse('{$mapAPI.css|@json_encode}');
    rlConfig['mapAPI']['js']  = JSON.parse('{$mapAPI.js|@json_encode}');
    </script>
{/if}

<div class="listing-details details {if $config.map_module && $location.direct}loc-exists{/if}">
    <h1>
        {$pageInfo.name}
		<div class="top-navigation">
            <div class="icons">{strip}
                {if $listing_data.Account_ID == $account_info.ID}
                    <a class="button low" href="{$rlBase}{if $config.mod_rewrite}{$pages.edit_listing}.html?id={$listing_data.ID}{else}?page={$pages.edit_listing}&id={$listing_data.ID}{/if}">{$lang.edit_listing}</a>
                {else}
                    {rlHook name='listingDetailsNavIcons'}

                    <a rel="nofollow" target="_blank" href="{$rlBase}{if $config.mod_rewrite}{$pages.print}.html?item=listing&id={$listing_data.ID}{else}?page={$pages.print}&item=listing&id={$listing_data.ID}{/if}" title="{$lang.print_page}" class="print"><span></span></a>
                    <span id="fav_{$listing_data.ID}" class="favorite add" title="{$lang.add_to_favorites}"><span class="icon"></span></span>
                {/if}
            {/strip}
            </div>
        </div>
    </h1>

	{rlHook name='listingDetailsTopTpl'}

	<!-- tabs -->
    {if $tabs|@count > 1}
        <ul class="tabs tabs-hash">
            {foreach from=$tabs item='tab' name='tabF'}{strip}
                <li {if $smarty.foreach.tabF.first}class="active"{/if} id="tab_{$tab.key}">
                    <a href="#{$tab.key}" data-target="{$tab.key}">{$tab.name}</a>
                </li>
            {/strip}{/foreach}
        </ul>
    {/if}
	<!-- tabs end -->

	<!-- tabs content -->

	<!-- listing details -->
	<div id="area_listing" class="tab_area">
		{rlHook name='listingDetailsPreFields'}

        {if !$allow_photos && $photos}
        <div id="restricted_content_source" class="hide">
            <div id="picture_locked" flWidth="{$config.pg_upload_large_width}" flHeight="{$config.pg_upload_large_height}">
                <div>
                    <div class="restricted-content">
                    <img src="{$rlTplBase}img/blank.gif" />
                    {if $isLogin}
                        <p>{$lang.view_picture_not_available}</p>
                        <span>
                            <a class="button" title="{$lang.registration}" href="{pageUrl key='my_profile'}#membership">{$lang.change_plan}</a>
                        </span>
                    {else}
                        <p>{$lang.view_picture_hint}</p>
                        <span>
                            <a href="javascript://" class="button login">{$lang.sign_in}</a> <span>{$lang.or}</span> <a title="{$lang.registration}" href="{pageUrl key='registration'}">{$lang.sign_up}</a>
                        </span>
                    {/if}
                    </div>
                </div>
            </div>
        </div>
        {/if}

        <div class="row">
            {if $photos}
            <div class="col-sm-6 col-lg-5">
                <script class="fl-js-dynamic">
    			var fb_slideshow = {if $config.gallery_slideshow}{literal}{}{/literal}{else}false{/if};
    			var fb_slideshow_delay = {if $config.gallery_slideshow_delay}{$config.gallery_slideshow_delay}*1000{else}5000{/if};

    			var photos_source = new Array();
				{foreach from=$photos item='photo' name='photosFJ'}
					photos_source.push({literal} { {/literal}
						large: '{$photo.Thumbnail}',
						locked: {if $allow_photos || $smarty.foreach.photosFJ.first}false{else}true{/if},
						{if $photo.Type == 'video'}
							href: '{$photo.href}',
							type: 'iframe',
							local: {if $photo.Original == 'youtube'}false{else}true{/if}
						{else}
							href: '{if $smarty.foreach.photosFJ.first || $allow_photos}{$photo.Photo}{else}{$rlTplBase}img/locked-large.png{/if}',
							title: '{if $photo.Description}{$photo.Description|escape:"javascript"}{else}{$pageInfo.name|escape:"javascript"}{/if}',
							type: 'image'
						{/if}
					{literal} } {/literal});
				{/foreach}
    			</script>

                <div class="gallery">
                    <ul class="thumbs">
                        {foreach from=$photos item='photoItem' name='photosF'}{strip}
                            <li class="{if $photoItem.Type == 'video'}video{/if}{if !$allow_photos && !$smarty.foreach.photosF.first} locked{/if}">
                                <a rel="group" 
                                {if $allow_photos || $smarty.foreach.photosF.first}
                                    {if $photoItem.Type == 'video'}
                                   target="_blank" 
                                   class="fancybox.iframe" 
                                   href="{if $photoItem.Original == 'youtube'}//www.youtube.com/embed/{$photoItem.Photo}?autoplay=1{elseif $photoItem.Type == 'video'}{$photoItem.Original}{/if}"
                                    {else}
                                   href="{$photoItem.Photo}"
                                    {/if}
                                {/if}
                                   title="{if $photoItem.Description}{$photoItem.Description}{else}{$pageInfo.name}{/if}">
                                    <img title="{if $photoItem.Description}{$photoItem.Description}{else}{$pageInfo.name}{/if}" 
                                        alt="{if $photoItem.Description}{$photoItem.Description}{else}{$pageInfo.name}{/if}" 
                                        src="{strip}
                                        {if $photoItem.Thumbnail && ($allow_photos || $smarty.foreach.photosF.first)}
                                            {if $smarty.foreach.photosF.first}
                                                {if $photoItem.Original == 'youtube'}
                                                    {$photoItem.Thumbnail|replace:'mqdefault':'hqdefault'}
                                                {else}
                                                    {$photoItem.Photo}
                                                {/if}
                                            {else}
                                                {$photoItem.Thumbnail}
                                            {/if}
                                        {else}
                                            {$rlTplBase}img/blank_10x13.gif
                                        {/if}
                                        {/strip}" 
                                        {if !$smarty.foreach.photosF.first && $photoItem.Thumbnail_x2 && ($allow_photos || $smarty.foreach.photosF.first)}srcset="{$photoItem.Thumbnail_x2} 2x"{/if} />
                                    
                                    {rlHook name='tplListingDetailsPhotoPreview'}

                                    {if $photoItem.Type == 'video'}<span class="play"></span>{/if}

                                    {if $smarty.foreach.photosF.first}<span class="media-enlarge"><span></span></span>{/if}
                                </a>
                            </li>
                        {/strip}{/foreach}{strip}

                        {if $smarty.foreach.photosF.total > 6}
                            <li class="see-more"><a href=""><img src="{$rlTplBase}img/blank_10x13.gif" /><span>{if $lang.see_more_pictures}{$lang.see_more_pictures}{else}See more pictures{/if}</span></a></li>
                        {/if}
                        {/strip}
                    </ul>
                </div>
            </div>
            {/if}

            <div{if $listing_type.Photo && $photos|@count > 0} class="col-sm-6 col-lg-7"{/if}>
                <div class="content-padding">
                    {rlHook name='listingDetailsPreFields'}

                    {foreach from=$listing item='group'}
                        {if $group.Key == 'availability' || $group.Key == 'escort_rates' || $group.Key == 'escort_tours'}{continue}{/if}
                        <div class="{if $group.Key}{$group.Key}{else}no-group{/if}">
							{if $group.Group_ID}
								{assign var='hide' value=true}
								{if $group.Fields && $group.Display}
                                {assign var='hide' value=false}
                                {/if}

                                {assign var='value_counter' value='0'}
                                {foreach from=$group.Fields item='group_values' name='groupsF'}
                                    {if $group_values.value == '' || !$group_values.Details_page}
                                        {assign var='value_counter' value=$value_counter+1}
                                    {/if}
                                {/foreach}

                                {if !empty($group.Fields) && ($smarty.foreach.groupsF.total != $value_counter)}
									{include file='blocks'|cat:$smarty.const.RL_DS|cat:'fieldset_header.tpl' id=$group.ID name=$group.name}

                                    {foreach from=$group.Fields item='item' key='field' name='fListings'}
                                        {if !empty($item.value) && $item.Details_page}
                                            {include file='blocks'|cat:$smarty.const.RL_DS|cat:'field_out.tpl'}
                                        {/if}
                                    {/foreach}

                                    {include file='blocks'|cat:$smarty.const.RL_DS|cat:'fieldset_footer.tpl'}
                                {/if}
                            {else}
                                {if $group.Fields}
                                    {foreach from=$group.Fields item='item'}
                                        {if !empty($item.value) && $item.Details_page}
                                            {include file='blocks'|cat:$smarty.const.RL_DS|cat:'field_out.tpl'}
                                        {/if}
                                    {/foreach}
                                {/if}
                            {/if}
                        </div>
                    {/foreach}
                </div>
            </div>
            
            <div class="plugins-inline">{rlHook name='listingDetailsBeforeStats'}</div>
        </div>

    	<script class="fl-js-dynamic">
    	{if isset($smarty.get.highlight)}
    		flynaxTpl.highlightResults("{$smarty.session.keyword_search_data.keyword_search}", true);
    	{/if}

    	var ld_inactive = {if $pageInfo.Listing_details_inactive}'{$lang.ld_inactive_notice}'{else}false{/if};

    	{literal}
    		if ($('#df_field_vin .value').length > 0) {
    			var html = '<a style="font-size: 14px;" href="javascript:void(0);">{/literal}{if $lang.check_vin}{$lang.check_vin}{else}Check Vin{/if}{literal}</a>';
    			var vin = trim( $('#df_field_vin .value').text() );
    			var frame = '<iframe scrolling="auto" height="600" frameborder="0" width="100%" src="http://www.carfax.com/cfm/check_order.cfm?vin='+vin+'" style="border: 0pt none;overflow-x: hidden; overflow-y: auto;background: white;"></iframe>';
    			var source = '';
    		}	
    	{/literal}
    	</script>

    	{rlHook name='listingDetailsBottomJs'}

    	<script class="fl-js-static">
    	{literal}

		$(document).ready(function(){
			if (ld_inactive) {
				printMessage('warning', ld_inactive, false, true);
			}

			if (media_query != 'mobile') {
                flynaxTpl.picGallery();
            }

            flynaxTpl.contactSeller();
        });

    	{/literal}
    	</script>

        <!-- contact seller form tpl -->
        <div id="contact_owner_form" class="hide">
            <div class="tmp-dom">
                <div class="caption">
                    {if $seller_info.Type == 'personal'}
                        {if $listing_data.full_name}
                            {assign var='replace_name' value=`$smarty.ldelim`name`$smarty.rdelim`}
                            {$lang.contact_profile_owner|replace:$replace_name:$listing_data.full_name}
                        {else}
                            {phrase key='contact_person'}
                        {/if}
                    {else}
                        {phrase key='contact_owner'}
                    {/if}
                </div>
                {if $allow_send_message}
                    {include file='blocks'|cat:$smarty.const.RL_DS|cat:'contact_seller_form.tpl'}
                {else}
                    <div class="restricted-content">
                        {if $isLogin}
                            <p>{$lang.contact_form_not_available}</p>
                            <span>
                                <a class="button" title="{$lang.registration}" href="{pageUrl key='my_profile'}#membership">{$lang.change_plan}</a>
                            </span>
                        {else}
                            <p style="margin-bottom: 20px;">{$lang.contact_owner_hint}</p>
                            {include file='blocks'|cat:$smarty.const.RL_DS|cat:'login_modal.tpl'}
                        {/if}
                    </div>
                {/if}
            </div>
        </div>
        <!-- contact seller form tpl end -->

    </div>
	<!-- listing details end -->	

	{if $config.tell_a_friend_tab}
		<!-- tell a friend tab -->
		<div id="area_tell_friend" class="tab_area hide">
			<div class="content-padding">
				<div class="submit-cell">
					<div class="name">{$lang.friend_name} <span class="red">*</span></div>
					<div class="field"><input class="wauto" type="text" id="friend_name" name="friend_name" maxlength="50" size="30" value="{$smarty.post.friend_name}" /></div>
				</div>

				<div class="submit-cell">
					<div class="name">{$lang.friend_email} <span class="red">*</span></div>
					<div class="field"><input class="wauto" type="text" id="friend_email" name="friend_email" maxlength="50" size="30" value="{$smarty.post.friend_email}" /></div>
				</div>

				<div class="submit-cell">
					<div class="name">{$lang.your_name}</div>
					<div class="field"><input class="wauto" type="text" id="your_name" name="your_name" maxlength="100" size="30" value="{$account_info.Full_name}" /></div>
				</div>

				<div class="submit-cell">
					<div class="name">{$lang.your_email}</div>
					<div class="field"><input class="wauto" type="text" id="your_email" name="your_email" maxlength="30" size="30" value="{$account_info.Mail}" /></div>
				</div>

				<div class="submit-cell">
					<div class="name">{$lang.message}</div>
					<div class="field"><textarea id="message" name="message" rows="6" cols="50">{$smarty.post.message}</textarea></div>
				</div>

				{if $config.security_img_tell_friend}
				<div class="submit-cell">
					<div class="name">{$lang.security_code} <span class="red">*</span></div>
					<div class="field">
						{include file='captcha.tpl' no_caption=true}
					</div>
				</div>
				{/if}

				<div class="submit-cell buttons">
					<div class="name"></div>
					<div class="field"><input onclick="xajax_tellFriend($('#friend_name').val(), $('#friend_email').val(), $('#your_name').val(), $('#your_email').val(), $('#message').val(), $('#security_code').val(), '{$print.id}');$(this).val('{$lang.loading}');" type="button" name="finish" value="{$lang.send}" /></div>
				</div>
			</div>
		</div>
		<!-- tell a friend tab end -->
	{/if}

	{rlHook name='listingDetailsBottomTpl'}

	<!-- tabs content end -->	

	<!-- statistics area -->
	<section class="side_block no-header statistics clearfix">
        <div class="body">
            <div class="row">
                <ul class="col-sm-4 counters">
                    {if $config.count_listing_visits}<li><span class="count">{$listing_data.Shows}</span> {$lang.shows}</li>{/if}
                    {if $listing_data.comments_count}<li><a href="#comments"><span class="count">{$listing_data.comments_count}</span> {$lang.comment_tab}</a></li>{/if}
                    {rlHook name='listingDetailsCounters'}
                </ul>
        		<ul class="col-sm-8 controls">
        			<li>
        				<!-- AddThis Button BEGIN -->
        				<div class="addthis_toolbox addthis_default_style addthis_32x32_style">
        				<a class="addthis_button_preferred_1"></a>
        				<a class="addthis_button_preferred_2"></a>
        				<a class="addthis_button_preferred_3"></a>
        				<a class="addthis_button_preferred_4"></a>
        				<a class="addthis_button_compact"></a>
        				<a class="addthis_counter addthis_bubble_style"></a>
        				</div>
        				<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=xa-52d66a9b40223211"></script>
        				<!-- AddThis Button END -->
        			</li>
        			{rlHook name='listingDetailsAfterStats'}
        		</ul>
            </div>
        </div>
	</section>
	<!-- statistics area end -->

	{if !$allow_photos}
        <div id="picture_locked_mobile" class="hide">
            <div class="tmp-dom">
                <div class="restricted-content">
                {if $isLogin}
                    <p class="picture-hint hide">{$lang.view_picture_not_available}</p>
                    <p class="video-hint hide">{$lang.watch_video_not_available}</p>
                    <span>
                        <a class="button" title="{$lang.registration}" href="{pageUrl key='my_profile'}#membership">{$lang.change_plan}</a>
                    </span>
                {else}
                    <p class="picture-hint hide">{$lang.view_picture_hint}</p>
                    <p class="video-hint hide">{$lang.watch_video_hint}</p>
                    <span>
                        {include file='blocks'|cat:$smarty.const.RL_DS|cat:'login_modal.tpl'}
                    </span>
                {/if}
                </div>
            </div>
        </div>
	{/if}

</div>
{else}
	<!-- TODO HERE -->
{/if}

<!-- listing details end -->
