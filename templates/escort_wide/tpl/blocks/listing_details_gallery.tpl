<!-- horizontal gallery for single listing type -->

{if $listing_type.Photo && $photos && $listing_type.Escort_Type == 'single'}
    <div class="wide-gallery">
        <ul class="swiper-wrapper">
        {foreach from=$photos item='photo' name='photosF'}{strip}
            <li class="swiper-slide{if $photo.Type == 'video'} video-slide{else} picture-slide{/if}{if !$allow_photos && !$smarty.foreach.photosF.first} locked{/if}">
            {if $photo.Type == 'video'}
                {if $photo.Original == 'youtube'}
                    <img src="{$rlTplBase}img/blank16x10.gif" />
                    <iframe width="680" height="315" src="{if $allow_photos || $smarty.foreach.photosF.first}//www.youtube.com/embed/{$photo.Photo}?rel=0{/if}" frameborder="0" allowfullscreen></iframe>
                {else}
                    <img src="{$rlTplBase}img/blank16x10.gif" />
                    <video controls>
                        <source src="{$photo.href}" type="video/mp4">
                    </video>
                {/if}
            {else}
                <img alt="{if $photo.Description}{$photo.Description}{else}{$pageInfo.name}{/if}" title="{if $photo.Description}{$photo.Description}{else}{$pageInfo.name}{/if}" src="{if $allow_photos || $smarty.foreach.photosF.first}{$photo.Photo}{else}{$rlTplBase}img/blank.gif{/if}" />
            {/if}

            {rlHook name='tplListingDetailsGalleryPreview'}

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

<!-- horizontal gallery for single listing type end -->
