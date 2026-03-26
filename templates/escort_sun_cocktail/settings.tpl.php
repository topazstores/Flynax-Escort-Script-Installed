<?php

/******************************************************************************
 *  
 *  PROJECT: Flynax Classifieds Software
 *  VERSION: 4.8.1
 *  
 *  PRODUCT: Escort Classifieds
 *  DOMAIN: testdomain.com
 *  FILE: SETTINGS.TPL.PHP
 *  
 *  The software is a commercial product delivered under single, non-exclusive,
 *  non-transferable license for one domain or IP address. Therefore distribution,
 *  sale or transfer of the file in whole or in part without permission of Flynax
 *  respective owners is considered to be illegal and breach of Flynax License End
 *  User Agreement.
 *  
 *  You are not allowed to remove this information from the file without permission
 *  of Flynax respective owners.
 *  
 *  Flynax Classifieds Software 2020 | All copyrights reserved.
 *  
 *  http://www.flynax.com/
 ******************************************************************************/

/* template settings */
$tpl_settings = array(
	'type' => 'responsive_42', // DO NOT CHANGE THIS SETTING
	'version' => 1.0,
	'name' => 'escort_sun_cocktails_wide', // _flatty_wide - is necessary postfix
	'inventory_menu' => false,
	'right_block' => false,
	'long_top_block' => false,
	'featured_price_tag' => true,
	'ffb_list' => false, //field bound boxes plugins list
	'fbb_custom_tpl' => true,
	'header_banner' => true,
    'header_banner_size_hint' => '728x90',
	'home_page_gallery' => false,
	'autocomplete_tags' => true,
	'category_banner' => false,
	'shopping_cart_use_sidebar' => false,
	'listing_details_anchor_tabs' => false,
	'search_on_map_page' => false,
	'browse_add_listing_icon' => true,
	'listing_grid_except_fields' => array('title', 'time_frame', 'phone'),
    'sidebar_sticky_pages' => array('listing_details'),
    'sidebar_restricted_pages' => array(),
    'svg_icon_fill' => true,
    'qtip' => array(
        'background' => 'cb5600',
        'b_color'    => 'cb5600',
    ),
);

if ( is_object($rlSmarty) ) {
	$rlSmarty -> assign_by_ref('tpl_settings', $tpl_settings);
}
