<div class="box-wrap">
    <div class="map-wrap">
      <div id="map-<?php 
echo  $unique_id ;
?>" class="leaflet-map map-style_<?php 
echo  esc_attr( $map_style ) ;
?>"></div>
      
      <?php 
?>

      <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>

        <div id="open-add-location-overlay" style="background-color: <?php 
    echo  $oum_ui_color ;
    ?>"><span class="btn_icon">+</span><span class="btn_text"><?php 
    echo  __( 'Add location', 'open-user-map' ) ;
    ?></span></div>

      <?php 
}

?>


      <?php 
?>

      <script>
        // INFO: The following JS code does not work with IE11 because of template literals
        //VARS
        var map_el = `map-<?php 
echo  $unique_id ;
?>`;
        <?php 

if ( $marker_icon == 'user1' && $marker_user_icon ) {
    ?>
          var marker_icon_url = `<?php 
    echo  esc_url( $marker_user_icon ) ;
    ?>`;
        <?php 
} else {
    ?>
          var marker_icon_url = `<?php 
    echo  esc_url( $this->plugin_url ) ;
    ?>src/leaflet/images/marker-icon_<?php 
    echo  esc_attr( $marker_icon ) ;
    ?>-2x.png`;
        <?php 
}

?>
        var marker_shadow_url = `<?php 
echo  esc_url( $this->plugin_url ) ;
?>src/leaflet/images/marker-shadow.png`;

        if(document.getElementById(map_el)) {

          var mapStyle = `<?php 
echo  esc_attr( $map_style ) ;
?>`;
          var oum_disable_cluster = <?php 
echo  $oum_disable_cluster ;
?>;
          var oum_disable_fullscreen = <?php 
echo  $oum_disable_fullscreen ;
?>;
          var oum_enable_currentlocation = <?php 
echo  $oum_enable_currentlocation ;
?>;
          var locations = [];

          <?php 
foreach ( $locations_list as $location ) {
    ?>
            <?php 
    $name_tag = '<h3 class="oum_location_name">' . esc_attr( $location['name'] ) . '</h3>';
    $img_tag = ( $location['image'] ? '<div class="oum_location_image" style="background-image: url(' . esc_url_raw( $location['image'] ) . ')"></div>' : '' );
    $audio_tag = ( $location['audio'] ? do_shortcode( '[audio mp3="' . esc_attr( $location['audio'] ) . '"][/audio]' ) : '' );
    
    if ( !get_option( 'oum_disable_address' ) ) {
        $address_tag = ( $location['address'] && !get_option( 'oum_hide_address' ) ? esc_attr( $location['address'] ) : '' );
        if ( !$oum_disable_gmaps_link && $address_tag ) {
            $address_tag = '<a title="' . __( 'go to Google Maps', 'open-user-map' ) . '" href="https://www.google.com/maps/search/?api=1&amp;query=' . esc_attr( $location['lat'] ) . '%2C' . esc_attr( $location['lng'] ) . '" target="_blank">' . $address_tag . '</a>';
        }
    }
    
    $address_tag = ( isset( $address_tag ) ? '<div class="oum_location_address">' . $address_tag . '</div>' : '' );
    
    if ( !get_option( 'oum_disable_description' ) ) {
        $description_tag = '<div>' . wp_kses_post( $location['text'] ) . '</div>';
    } else {
        $description_tag = '';
    }
    
    $custom_fields = '';
    
    if ( isset( $location['custom_fields'] ) && is_array( $location['custom_fields'] ) ) {
        $custom_fields .= '<div class="oum_location_custom_fields">';
        foreach ( $location['custom_fields'] as $custom_field ) {
            
            if ( is_array( $custom_field['val'] ) ) {
                $custom_fields .= '<div class="oum_custom_field"><strong>' . $custom_field['label'] . ':</strong> ' . implode( ', ', $custom_field['val'] ) . '</div>';
            } else {
                
                if ( wp_http_validate_url( $custom_field['val'] ) ) {
                    //URL
                    $custom_fields .= '<div class="oum_custom_field"><strong>' . $custom_field['label'] . ':</strong> <a href="' . $custom_field['val'] . '">' . $custom_field['val'] . '</a></div>';
                } else {
                    //Text
                    $custom_fields .= '<div class="oum_custom_field"><strong>' . $custom_field['label'] . ':</strong> ' . $custom_field['val'] . '</div>';
                }
            
            }
        
        }
        $custom_fields .= '</div>';
    }
    
    // building bubble block
    $content = $img_tag;
    $content .= '<div class="oum_location_text">';
    $content .= $address_tag;
    $content .= $name_tag;
    $content .= $custom_fields;
    $content .= $description_tag;
    $content .= $audio_tag;
    $content .= '</div>';
    ?>

            locations.push(
              {
                lat: `<?php 
    echo  esc_attr( $location["lat"] ) ;
    ?>`,
                lng: `<?php 
    echo  esc_attr( $location["lng"] ) ;
    ?>`,
                content: `<?php 
    echo  $content ;
    ?>`,
                icon: `<?php 
    echo  esc_attr( $location["icon"] ) ;
    ?>`,
              }
            );

          <?php 
}
?>

          var start_lat = `<?php 
echo  esc_attr( $start_lat ) ;
?>`;
          var start_lng = `<?php 
echo  esc_attr( $start_lng ) ;
?>`;
          var start_zoom = `<?php 
echo  esc_attr( $start_zoom ) ;
?>`;
      }

      </script>
    </div>

  </div>