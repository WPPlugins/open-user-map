<div id="add-location-overlay" class="add-location">
    <div id="close-add-location-overlay">&times;</div>
    <div class="location-overlay-content">
      <form id="oum_add_location" enctype="multipart/form-data">
        <h2><?php 
echo  __( 'Add a new location', 'open-user-map' ) ;
?></h2>
        <?php 
wp_nonce_field( 'oum_location', 'oum_location_nonce' );
?>
        <input type="text" id="oum_location_title" name="oum_location_title" required placeholder="<?php 
echo  __( 'Title', 'open-user-map' ) ;
?>*" />
        
        <label><?php 
echo  __( 'Click on the map to set a marker', 'open-user-map' ) ;
?>:</label>
        <div class="map-wrap">
          <div id="mapGetLocation" class="leaflet-map map-style_<?php 
echo  $map_style ;
?>"></div>
        </div>
        <input type="hidden" id="oum_location_lat" name="oum_location_lat" required placeholder="<?php 
echo  __( 'Latitude', 'open-user-map' ) ;
?>*" />
        <input type="hidden" id="oum_location_lng" name="oum_location_lng" required placeholder="<?php 
echo  __( 'Longitude', 'open-user-map' ) ;
?>*" />

        <?php 
?>

        
        <?php 
$oum_custom_fields = get_option( 'oum_custom_fields', false );
?>
        <?php 

if ( is_array( $oum_custom_fields ) ) {
    ?>
          <div class="oum_custom_fields_wrapper">
          <?php 
    foreach ( $oum_custom_fields as $index => $custom_field ) {
        ?>
            <?php 
        if ( $custom_field['label'] == '' ) {
            continue;
        }
        ?>
            <div>
              <input type="text" name="oum_location_custom_fields[<?php 
        echo  $index ;
        ?>]" placeholder="<?php 
        echo  esc_attr( $custom_field['label'] ) ;
        echo  ( isset( $custom_field['required'] ) ? '*' : '' ) ;
        ?>" <?php 
        echo  ( isset( $custom_field['required'] ) ? 'required' : '' ) ;
        ?> value="" />
            </div>
          <?php 
    }
    ?>
          </div>
        <?php 
}

?>
        

        <?php 

if ( !get_option( 'oum_disable_address' ) ) {
    ?>
          <input type="text" id="oum_location_address" name="oum_location_address" placeholder="<?php 
    echo  __( 'Address', 'open-user-map' ) ;
    ?>" />
        <?php 
}

?>

        <?php 

if ( !get_option( 'oum_disable_description' ) ) {
    ?>
          <textarea id="oum_location_text" name="oum_location_text" placeholder="<?php 
    echo  __( 'Description', 'open-user-map' ) ;
    ?>"></textarea>
        <?php 
}

?>
        
        <div class="oum_media">
          <div class="media-upload">
            <label for="oum_location_image" title="<?php 
echo  __( 'Upload Image', 'open-user-map' ) ;
?>"><span class="dashicons dashicons-format-image"></span></label>
            <input type="file" id="oum_location_image" name="oum_location_image" accept="image/*" multiple="false" />
            <div class="preview"></div>
          </div>
          <div class="media-upload">
            <label for="oum_location_audio" title="<?php 
echo  __( 'Upload Audio', 'open-user-map' ) ;
?>"><span class="dashicons dashicons-format-audio"></span></label>
            <input type="file" id="oum_location_audio" name="oum_location_audio" accept="audio/*" multiple="false" />
            <div class="preview"></div>
          </div>
        </div>

        <?php 
?>

        <input type="submit" value="<?php 
echo  __( 'Submit location for review', 'open-user-map' ) ;
?>" />
      </form>

      <div id="oum_add_location_error" style="display: none"></div>

      <div id="oum_add_location_thankyou" style="display: none">
        <h3><?php 
echo  ( $thankyou_headline ? $thankyou_headline : __( 'Thank you!', 'open-user-map' ) ) ;
?></h3>
        <p><?php 
echo  ( $thankyou_text ? $thankyou_text : __( 'We will check your location suggestion and release it as soon as possible.', 'open-user-map' ) ) ;
?></p>
        <button id="oum_add_another_location" type="button"><?php 
echo  __( 'Add another location', 'open-user-map' ) ;
?></button>
      </div>
    </div>
  </div>