<?php

// Settings
$oum_disable_cluster = ( get_option( 'oum_disable_cluster' ) ? 'true' : 'false' );
$oum_disable_fullscreen = ( get_option( 'oum_disable_fullscreen' ) ? 'true' : 'false' );
$oum_disable_gmaps_link = ( get_option( 'oum_disable_gmaps_link' ) ? true : false );
$map_style = get_option( 'oum_map_style', 'Esri.WorldStreetMap' );
$marker_icon = get_option( 'oum_marker_icon', 'default' );
$marker_user_icon = get_option( 'oum_marker_user_icon', false );
$thankyou_headline = get_option( 'oum_thankyou_headline' );
$thankyou_text = get_option( 'oum_thankyou_text' );
$oum_enable_user_notification = ( get_option( 'oum_enable_user_notification' ) ? true : false );
$oum_enable_currentlocation = ( get_option( 'oum_enable_currentlocation' ) ? 'true' : 'false' );
$types = get_terms( array(
    'taxonomy'   => 'oum-type',
    'hide_empty' => false,
) );
$locations = get_posts( array(
    'post_type'      => 'oum-location',
    'posts_per_page' => -1,
    'fields'         => 'ids',
) );
$locations_list = array();
foreach ( $locations as $post_id ) {
    // Prepare data
    $location_meta = get_post_meta( $post_id, '_oum_location_key', true );
    $name = str_replace( "'", "\\'", htmlentities( get_the_title( $post_id ) ) );
    $address = ( isset( $location_meta['address'] ) ? str_replace( "'", "\\'", preg_replace( '/\\r|\\n/', '', $location_meta['address'] ) ) : '' );
    $text = ( isset( $location_meta["text"] ) ? str_replace( "'", "\\'", str_replace( array( "\r\n", "\r", "\n" ), "<br>", $location_meta["text"] ) ) : '' );
    $image = get_post_meta( $post_id, '_oum_location_image', true );
    $audio = get_post_meta( $post_id, '_oum_location_audio', true );
    // custom fields
    $custom_fields = [];
    $meta_custom_fields = ( isset( $location_meta['custom_fields'] ) ? $location_meta['custom_fields'] : false );
    $active_custom_fields = get_option( 'oum_custom_fields', false );
    if ( is_array( $meta_custom_fields ) && is_array( $active_custom_fields ) ) {
        foreach ( $active_custom_fields as $index => $active_custom_field ) {
            if ( isset( $meta_custom_fields[$index] ) ) {
                array_push( $custom_fields, array(
                    'label' => $active_custom_field['label'],
                    'val'   => $meta_custom_fields[$index],
                ) );
            }
        }
    }
    if ( !isset( $location_meta['lat'] ) && !isset( $location_meta['lng'] ) ) {
        continue;
    }
    $geolocation = array(
        'lat' => $location_meta['lat'],
        'lng' => $location_meta['lng'],
    );
    
    if ( $type ) {
        //get icon from oum-type taxonomy
        $marker_icon = get_term_meta( $type->term_id, 'oum_marker_icon', true );
        $marker_user_icon = get_term_meta( $type->term_id, 'oum_marker_user_icon', true );
    } else {
        //get icon from settings
        $marker_icon = get_option( 'oum_marker_icon', '' );
        $marker_user_icon = get_option( 'oum_marker_user_icon', '' );
    }
    
    
    if ( $marker_icon == 'user1' && $marker_user_icon ) {
        $icon = esc_url( $marker_user_icon );
    } else {
        $icon = esc_url( $this->plugin_url ) . 'src/leaflet/images/marker-icon_' . esc_attr( $marker_icon ) . '-2x.png';
    }
    
    // collect locations for JS use
    $locations_list[] = array(
        'post_id'       => $post_id,
        'name'          => $name,
        'address'       => $address,
        'lat'           => $geolocation['lat'],
        'lng'           => $geolocation['lng'],
        'text'          => $text,
        'image'         => $image,
        'audio'         => $audio,
        'icon'          => $icon,
        'custom_fields' => $custom_fields,
    );
}
// Set focus for map init

if ( isset( $block_attributes['lat'] ) && isset( $block_attributes['long'] ) && isset( $block_attributes['zoom'] ) ) {
    //get from shortcode attributes
    $start_lat = str_replace( ',', '.', $block_attributes['lat'] );
    $start_lng = str_replace( ',', '.', $block_attributes['long'] );
    $start_zoom = str_replace( ',', '.', $block_attributes['zoom'] );
} elseif ( get_option( 'oum_start_lat' ) !== '' && get_option( 'oum_start_lat' ) != null && (get_option( 'oum_start_lng' ) !== '' && get_option( 'oum_start_lng' ) != null) && (get_option( 'oum_start_zoom' ) !== '' && get_option( 'oum_start_zoom' ) != null) ) {
    //get from settings
    $use_settings_start_location = true;
    $start_lat = get_option( 'oum_start_lat' );
    $start_lng = get_option( 'oum_start_lng' );
    $start_zoom = get_option( 'oum_start_zoom' );
} elseif ( count( $locations_list ) > 0 ) {
    //get from first location
    $start_lat = $locations_list[0]['lat'];
    $start_lng = $locations_list[0]['lng'];
    $start_zoom = '5';
} else {
    //default
    $start_lat = '0';
    $start_lng = '0';
    $start_zoom = '1';
}

$i = 0;
// BUGFIX: resolves issue with non-unique ids when caching inline js with 3rd party plugins
// todo: allow multiple maps/shortcodes on same site
//$unique_id = uniqid();
$unique_id = 20210929;