<div class="section geo-coordinates-wrap">
    <div class="map-wrap">
        <div id="mapGetLocation" class="leaflet-map map-style_<?php 
echo  esc_attr( $map_style ) ;
?>"></div>
    </div>
    <div class="input-wrap">
        <div class="geo-coordinates-hint">
            <div class="hint"><?php 
echo  __( 'Click on the map to set a location marker or <a href="#" id="showLatLngInputs">edit GPS coordinates manually</a>.', 'open-user-map' ) ;
?></div>

            <div class="latlng-wrap" id="latLngInputs" style="display: none;">
                <div class="hint"><?php 
echo  __( 'Edit GPS coordinates manually:', 'open-user-map' ) ;
?></div>
                <div>
                    <div>
                        <label class="meta-label" for="oum_location_lat">
                            <?php 
echo  __( 'Lat', 'open-user-map' ) ;
?>
                        </label>
                        <input type="text" class="widefat" id="oum_location_lat" name="oum_location_lat" value="<?php 
echo  esc_attr( $lat ) ;
?>"></input>
                    </div>
                    <div>
                        <label class="meta-label" for="oum_location_lng">
                            <?php 
echo  __( 'Lng', 'open-user-map' ) ;
?>
                        </label>
                        <input type="text" class="widefat" id="oum_location_lng" name="oum_location_lng" value="<?php 
echo  esc_attr( $lng ) ;
?>"></input>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    const lat = '<?php 
echo  esc_attr( $lat ) ;
?>';
    const lng = '<?php 
echo  esc_attr( $lng ) ;
?>';
    const zoom = '13';
    const mapStyle = '<?php 
echo  esc_attr( $map_style ) ;
?>';
    const oum_enable_currentlocation = '<?php 
echo  ( get_option( 'oum_enable_currentlocation' ) ? true : false ) ;
?>';
    const enableCurrentLocation = oum_enable_currentlocation ? true : false;
    

    <?php 

if ( $marker_icon == 'user1' && $marker_user_icon ) {
    ?>
        const marker_icon_url = `<?php 
    echo  esc_url( $marker_user_icon ) ;
    ?>`;
    <?php 
} else {
    ?>
        const marker_icon_url = `<?php 
    echo  esc_url( $this->plugin_url ) ;
    ?>src/leaflet/images/marker-icon_<?php 
    echo  esc_attr( $marker_icon ) ;
    ?>-2x.png`;
    <?php 
}

?>

    const marker_shadow_url = '<?php 
echo  esc_url( $this->plugin_url ) ;
?>src/leaflet/images/marker-shadow.png';
    </script>

    <?php 
wp_enqueue_script(
    'oum_backend_location_js',
    esc_url( $this->plugin_url ) . 'src/js/backend-location.js',
    array( 'wp-polyfill', 'oum_leaflet_geosearch_js' ),
    esc_attr( $this->plugin_version )
);
?>
</div>

<div class="section">
    <label class="meta-label" for="oum_location_address">
        <?php 
echo  __( 'Address', 'open-user-map' ) ;
?>
    </label>
    <input type="text" class="widefat" id="oum_location_address" name="oum_location_address" value="<?php 
echo  esc_attr( $address ) ;
?>"></input>
</div>

<div class="section">
  <label class="meta-label" for="oum_location_image"><?php 
echo  __( 'Image', 'open-user-map' ) ;
?></label>
  <table>
    <tr>
      <td><a href="#" class="oum_upload_image_button button button-secondary"><?php 
echo  __( 'Upload Image', 'open-user-map' ) ;
?></a></td>
      <td><input type="hidden" class="widefat" id="oum_location_image" name="oum_location_image" value="<?php 
echo  esc_attr( $image ) ;
?>"></input></td>
    </tr>
  </table>
  <div id="oum_location_image_preview" class="<?php 
echo  $has_image ;
?>"><?php 
echo  $image_tag ;
?></div>
</div>

<div class="section">
  <label class="meta-label" for="oum_location_audio"><?php 
echo  __( 'Audio', 'open-user-map' ) ;
?></label>
  <table>
    <tr>
      <td><a href="#" class="oum_upload_audio_button button button-secondary"><?php 
echo  __( 'Upload Audio', 'open-user-map' ) ;
?></a></td>
      <td><input type="hidden" class="widefat" id="oum_location_audio" name="oum_location_audio" value="<?php 
echo  esc_attr( $audio ) ;
?>"></input></td>
    </tr>
  </table>
  <div id="oum_location_audio_preview" class="<?php 
echo  $has_audio ;
?>">
    <?php 
echo  $audio_tag ;
?>
  </div>
</div>

<div class="section">
    <label class="meta-label" for="oum_location_text">
        <?php 
echo  __( 'Text', 'open-user-map' ) ;
?>
    </label>
    <?php 
wp_editor( $text, 'oum_location_text' );
?>
</div>

<?php 
?>

<?php 
?>


<?php 

if ( is_array( $meta_custom_fields ) && is_array( $active_custom_fields ) ) {
    ?>
    <?php 
    foreach ( $active_custom_fields as $index => $active_custom_field ) {
        ?>
        <?php 
        
        if ( isset( $meta_custom_fields[$index] ) ) {
            ?>
            <div class="section">
                <label class="meta-label"><?php 
            echo  esc_attr( $active_custom_field['label'] ) ;
            ?></label>
                <input type="text" class="regular-text" name="oum_location_custom_fields[<?php 
            echo  $index ;
            ?>]" value="<?php 
            echo  esc_attr( $meta_custom_fields[$index] ) ;
            ?>"></input>
            </div>
        <?php 
        }
        
        ?>
    <?php 
    }
}
