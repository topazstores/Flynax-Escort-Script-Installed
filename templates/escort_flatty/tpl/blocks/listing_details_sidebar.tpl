<!-- listing details sidebar -->

{rlHook name='listing_details_sidebar'}

<!-- seller info -->
{if !$pageInfo.Listing_details_inactive}
    {if $seller_info.Escort_Type == 'personal' && $listing_type.Escort_Type == 'single'}
        {if $config.messages_module && ($isLogin || (!$isLogin && $config.messages_allow_free)) && $account_info.ID != $listing_data.Account_ID}
            <section class="stick content-padding">
                <a style="margin-bottom: 20px;" class="contact-seller button wide" {if !$allow_send_message}accesskey="no-access"{/if} href="javascript:void(0)" title="{if $seller_info.Type == 'personal'}{$lang.contact_person}{else}{$lang.contact_owner}{/if}">
                    {if $listing_data.full_name}
                        {assign var='replace_name' value=`$smarty.ldelim`name`$smarty.rdelim`}
                        {$lang.contact_profile_owner|replace:$replace_name:$listing_data.full_name}
                    {else}
                        {if $seller_info.Type == 'personal'}{$lang.contact_person}{else}{$lang.contact_owner}{/if}
                    {/if}
                </a>
            </section>
        {/if}
    {else}
        <section class="side_block no-header seller-short stick {if !$seller_info.Photo} no-picture{/if}">
        	<div>
        		{include file='blocks'|cat:$smarty.const.RL_DS|cat:'listing_details_seller.tpl' sidebar=true}
        	</div>
        </section>
    {/if}
{/if}
<!-- seller info end -->

<!-- map -->
{if $config.map_module && $location.direct}
	<section title="{$lang.expand_map}" class="side_block no-style map-capture">
		<img alt="{$lang.expand_map}" 
             src="{staticMap location=$location.direct zoom=$config.map_default_zoom width=480 height=180}" 
             srcset="{staticMap location=$location.direct zoom=$config.map_default_zoom width=480 height=180 scale=2} 2x" />
		<span class="media-enlarge"><span></span></span>
	</section>

    {include file='blocks'|cat:$smarty.const.RL_DS|cat:'listing_details_static_map.tpl'}
{/if}

<!-- availability chart -->
{if $listing.availability.Fields.availability.value|@count > 0}
	<section class="side_block stick seller-short">
		<h3>{$listing.availability.Fields.availability.name}</h3>
		<div class="clearfix">
			<ul class="availability-chart folding-grid">
			{foreach from=$listing.availability.Fields.availability.value item='availability_item'}
				<li class="clearfix">
					<div>{$availability_item.title}</div>
					<div>{$availability_item.from} - {$availability_item.to}</div>
				</li>
			{/foreach}
			</ul>
		</div>
	</section>
{/if}
<!-- availability chart end -->

<!-- escort rates chart -->
{if $listing.escort_rates.Fields.escort_rates.value|@count > 0}
    <section class="side_block stick seller-short">
        <h3>{$listing.escort_rates.Fields.escort_rates.name}</h3>
        <div class="clearfix">
            <ul class="availability-chart escort-rates-chart folding-grid">
            {foreach from=$listing.escort_rates.Fields.escort_rates.value item='escort_rates_item'}
                <li class="clearfix">
                    <div>{$escort_rates_item.title}</div>
                    <div>{$escort_rates_item.subtitle}</div>
                </li>
            {/foreach}
            </ul>
        </div>
    </section>
{/if}
<!-- escort rates chart end -->

<!-- tours chart -->
{if $config.map_module && $listing.escort_tours.Fields.escort_tours.value|@count > 0}
    {addCSS file=$rlTplBase|cat:'components/popup/popup.css'}

    {mapsAPI assign='mapAPI'}

    <script>
    rlConfig['mapAPI'] = [];
    rlConfig['mapAPI']['css'] = JSON.parse('{$mapAPI.css|@json_encode}');
    rlConfig['mapAPI']['js']  = JSON.parse('{$mapAPI.js|@json_encode}');
    </script>

    <section class="side_block stick seller-short">
        <h3>{$listing.escort_tours.name}</h3>
        <div class="clearfix">
            <ul class="availability-chart escort-tours-chart">
            {foreach from=$listing.escort_tours.Fields.escort_tours.value item='tour_item'}
                <li class="clearfix">
                    <div>
                        {$tour_item.from|date_format:$smarty.const.RL_DATE_FORMAT} - {$tour_item.to|date_format:$smarty.const.RL_DATE_FORMAT}
                        <span>{$tour_item.location}</span>
                    </div>
                </li>
            {/foreach}
            </ul>

            <a class="button show-tours-on-map w100 align-center" href="javascript: void(0)" title="{$lang.show_tours_on_map}">{$lang.show_tours_on_map}</a>
        </div>
    </section>

    <script class="fl-js-dynamic">
        var tours_locations = [];
        var tours_coordinates = [];

        {foreach from=$listing.escort_tours.Fields.escort_tours.value item='tour_item'}
            tours_locations.push({literal}{{/literal}
                latLng: [{$tour_item.latitude},{$tour_item.longitude}],
                content: '{$tour_item.location}'
            {literal}}{/literal});
            tours_coordinates.push([{$tour_item.latitude},{$tour_item.longitude}]);
        {/foreach}
        {literal}

        flUtil.loadScript(rlConfig['tpl_base'] + 'components/popup/_popup.js', function(){
            $('.show-tours-on-map').popup({
                fillEdge: true,
                scroll: false,
                content: '<div id="map_fullscreen"></div>',
                onShow: function(){
                    flUtil.loadStyle(rlConfig['mapAPI']['css']);
                    flUtil.loadScript(rlConfig['mapAPI']['js'], function(){
                        window.location.hash = 'map-fullscreen';

                        var flMapTours = new mapClass();

                        flMapTours.init($('#map_fullscreen'), {
                            control: 'topleft',
                            zoom: {/literal}{$config.map_default_zoom}{literal},
                            addresses: tours_locations,
                            idle: function(map){
                                var polyline = L.polyline(tours_coordinates, {
                                    color: '#ffffff',
                                    weight: 5,
                                    opacity: .6
                                }).addTo(map);

                                var polyline = L.polyline(tours_coordinates, {
                                    color: '#aa5db3',
                                    weight: 2
                                }).addTo(map);
                            }
                        });
                    });
                },
                onClose: function(){
                    history.pushState('', document.title, window.location.pathname + window.location.search);
                    this.destroy();
                }
            });
        });

        {/literal}
    </script>
{/if}
<!-- tours chart end -->

<!-- listing details sidebar end -->
