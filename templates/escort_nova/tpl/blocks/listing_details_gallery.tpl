<!-- horizontal gallery for single listing type -->

{if $listing_type.Escort_Type == 'single'}
    <div class="point1 m-auto profile-header">
        <div class="d-flex flex-wrap-reverse flex-sm-nowrap">
            <div class="d-flex flex-fill flex-column">
                <div class="d-flex align-items-baseline">
                    <h1>{$pageInfo.name}</h1>
                    <nav class="icons d-flex">
                        <span id="fav_{$listing_data.ID}" class="favorite add ml-3" title="{$lang.add_to_favorites}">
                            <span class="icon"></span>
                        </span>

                        {rlHook name='listingDetailsNavIcons'}
                    </nav>
                </div>
                <span class="fields">{$location.search|replace:"\'":"'"}</span>
            </div>

            <div class="d-flex">
                {if $listing_data.Account_ID == $account_info.ID}
                    <a class="button" href="{$rlBase}{if $config.mod_rewrite}{$pages.edit_listing}.html?id={$listing_data.ID}{else}?page={$pages.edit_listing}&id={$listing_data.ID}{/if}">{$lang.edit_listing}</a>
                {elseif $config.messages_module && ($isLogin || (!$isLogin && $config.messages_allow_free)) && $account_info.ID != $listing_data.Account_ID}
                    <a class="contact-seller button" {if !$allow_send_message}accesskey="no-access"{/if} href="javascript:void(0)" title="{if $seller_info.Escort_Type == 'personal'}{$lang.contact_person}{else}{$lang.contact_owner}{/if}">
                        {if $listing_data.full_name && $seller_info.Escort_Type == 'personal'}
                            {assign var='replace_name' value=`$smarty.ldelim`name`$smarty.rdelim`}
                            {$lang.contact_profile_owner|replace:$replace_name:$listing_data.full_name}
                        {else}
                            {if $seller_info.Escort_Type == 'personal'}{$lang.contact_person}{else}{$lang.contact_owner}{/if}
                        {/if}
                    </a>
                {/if}
            </div>
        </div>
    </div>

    {if $listing_type.Photo && $photos}
        <div class="wide-gallery">
            <ul class="swiper-wrapper">
            {foreach from=$photos item='photo' name='photosF'}{strip}
                <li class="swiper-slide{if $photo.Type == 'video'} video-slide{else} picture-slide{/if}{if !$allow_photos && !$smarty.foreach.photosF.first} locked{/if}">
                {if $photo.Type == 'video'}
                    <img src="{$rlTplBase}img/blank16x10.gif" />
                    {if $photo.Original == 'youtube'}
                        <iframe width="680" height="315" src="{if $allow_photos || $smarty.foreach.photosF.first}//www.youtube.com/embed/{$photo.youtube_key}?rel=0{/if}" frameborder="0" allowfullscreen></iframe>
                    {else}
                        <video controls>
                            <source src="{$photo.href}" type="video/mp4">
                        </video>
                    {/if}
                {else}
                    <img alt="{if $photo.Description}{$photo.Description}{else}{$pageInfo.name}{/if}" title="{if $photo.Description}{$photo.Description}{else}{$pageInfo.name}{/if}" src="{if $allow_photos || $smarty.foreach.photosF.first}{$photo.Photo}{else}{$rlTplBase}img/blank.gif{/if}" />
                    {rlHook name='tplListingDetailsGalleryPreview'}
                {/if}

                {if !$allow_photos && !$smarty.foreach.photosF.first}
                    <div id="picture_locked">
                        <div>
                            <div class="restricted-content">
                            <img src="{$rlTplBase}img/blank.gif" />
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
                                    <a href="javascript://" class="button login">{$lang.sign_in}</a> <span>{$lang.or}</span> <a title="{$lang.registration}" href="{pageUrl key='registration'}">{$lang.sign_up}</a>
                                </span>
                            {/if}
                            </div>
                        </div>
                    </div>
                {/if}
                </li>
            {/strip}{/foreach}
            </ul>
            <div class="swiper-scrollbar"></div>
        </div>
    {/if}
{/if}

<!-- horizontal gallery for single listing type end -->
