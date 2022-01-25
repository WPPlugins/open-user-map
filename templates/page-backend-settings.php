<div class="wrap">
<h1>Open User Map</h1>

<form method="post" action="options.php">
    <?php 
settings_fields( 'open-user-map-settings-group' );
?>
    <?php 
do_settings_sections( 'open-user-map-settings-group' );
?>

    <!-- NAV -->
    <nav class="nav-tab-wrapper">
      <a href="#tab-1" class="nav-tab nav-tab-active"><?php 
echo  __( 'Design', 'open-user-map' ) ;
?></a>
      <a href="#tab-2" class="nav-tab"><?php 
echo  __( 'Settings', 'open-user-map' ) ;
?></a>
      <a href="#tab-3" class="nav-tab"><?php 
echo  __( 'Help', 'open-user-map' ) ;
?></a>
    </nav>


    <!-- TABS -->
    <div class="tab-content">
      
      <div id="tab-1" class="tab-pane active">
        <table class="form-table">

          <tr valign="top">
            <th scope="row">
              <?php 
echo  __( 'Map Style', 'open-user-map' ) ;
?>
            </th>
            <td>
              <div class="map_styles">
              <?php 
$map_style = ( get_option( 'oum_map_style' ) ? get_option( 'oum_map_style' ) : 'Esri.WorldStreetMap' );
$items = $this->map_styles;
//pro map styles
$pro_items = $this->pro_map_styles;
foreach ( $items as $val => $label ) {
    $selected = ( $map_style == $val ? 'checked' : '' );
    echo  "<label class='{$selected}'><div class='map_style_preview' data-style='{$val}'></div><input type='radio' name='oum_map_style' {$selected} value='{$val}'></label>" ;
}
?>

              <?php 
foreach ( $pro_items as $val => $label ) {
    $selected = ( $map_style == $val ? 'checked' : '' );
    echo  "<label class='{$selected}'><div class='map_style_preview' data-style='{$val}'></div><input type='radio' name='oum_map_style' {$selected} value='{$val}'></label>" ;
}
?>
              </div>

            </td>
          </tr>

          <tr valign="top">
            <th scope="row">
              <?php 
echo  __( 'Marker Icon', 'open-user-map' ) ;
?>
            </th>
            <td>
              <div class="marker_icons">
                <?php 
$marker_icon = ( get_option( 'oum_marker_icon' ) ? get_option( 'oum_marker_icon' ) : 'default' );
$items = $this->marker_icons;
foreach ( $items as $val ) {
    $selected = ( $marker_icon == $val ? 'checked' : '' );
    echo  "<label class='{$selected}'><div class='marker_icon_preview' data-style='{$val}'></div><input type='radio' name='oum_marker_icon' {$selected} value='{$val}'></label>" ;
}
?>

                <?php 
?>

                <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>

                  <?php 
    //pro marker icons
    $pro_items = $this->pro_marker_icons;
    foreach ( $pro_items as $val ) {
        echo  "<label class='pro-only label_marker_user_icon'><div class='marker_icon_preview' data-style='{$val}'></div>" ;
        echo  "\n                      <div class='icon_upload'>\n                        <button disabled class='button button-secondary'>" . __( 'Upload Icon', 'open-user-map' ) . "</button>\n                        <p class='description'>PNG, 50 x 82 Pixel</p>\n                      </div>\n                    " ;
        echo  "<a class='oum-gopro-text' href='" . oum_fs()->get_upgrade_url() . "'>" . __( 'Upgrade to PRO to use custom icons.', 'open-user-map' ) . "</a>" ;
        echo  "</label>" ;
    }
    ?>

                <?php 
}

?>

              </div>
            </td>
          </tr>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>

            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'Enable "Types" (marker categories) with individual marker icons', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO and use marker categories. Each category can have a custom marker icon.', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <input class="oum-switch" type="checkbox" disabled>
                <label></label>
              </td>
            </tr>

          <?php 
}

?>

        </table>
      </div>
      
      <div id="tab-2" class="tab-pane">

        <table class="form-table">

          <tr valign="top">
            <?php 
$oum_hide_address = get_option( 'oum_hide_address' );
?>
            <th scope="row"><?php 
echo  __( 'Don\'t show address inside location info', 'open-user-map' ) ;
?></th>
            <td>
              <input class="oum-switch" type="checkbox" name="oum_hide_address" id="oum_hide_address" <?php 
echo  ( $oum_hide_address ? 'checked' : '' ) ;
?>>
              <label for="oum_hide_address"></label><br><br>
            </td>
          </tr>

          <tr valign="top">
            <?php 
$oum_disable_gmaps_link = get_option( 'oum_disable_gmaps_link' );
?>
            <th scope="row"><?php 
echo  __( 'Don\'t link address to Google Maps', 'open-user-map' ) ;
?></th>
            <td>
              <input class="oum-switch" type="checkbox" name="oum_disable_gmaps_link" id="oum_disable_gmaps_link" <?php 
echo  ( $oum_disable_gmaps_link ? 'checked' : '' ) ;
?>>
              <label for="oum_disable_gmaps_link"></label><br><br>
            </td>
          </tr>

          <tr valign="top">
            <?php 
$oum_disable_address = get_option( 'oum_disable_address' );
?>
            <th scope="row"><?php 
echo  __( 'Disable address field', 'open-user-map' ) ;
?></th>
            <td>
              <input class="oum-switch" type="checkbox" name="oum_disable_address" id="oum_disable_address" <?php 
echo  ( $oum_disable_address ? 'checked' : '' ) ;
?>>
              <label for="oum_disable_address"></label><br><br>
            </td>
          </tr>

          <tr valign="top">
            <?php 
$oum_disable_description = get_option( 'oum_disable_description' );
?>
            <th scope="row"><?php 
echo  __( 'Disable description field', 'open-user-map' ) ;
?></th>
            <td>
              <input class="oum-switch" type="checkbox" name="oum_disable_description" id="oum_disable_description" <?php 
echo  ( $oum_disable_description ? 'checked' : '' ) ;
?>>
              <label for="oum_disable_description"></label><br><br>
            </td>
          </tr>

          <tr valign="top">
            <th scope="row"><?php 
echo  __( 'Custom fields', 'open-user-map' ) ;
?></th>
            <td>
              <div class="oum_custom_fields_wrapper">
                <?php 
$oum_custom_fields = get_option( 'oum_custom_fields' );
?>
                <div class="th-label"><?php 
echo  __( 'Label', 'open-user-map' ) ;
?></div>
                <div class="th-required"><?php 
echo  __( 'Required', 'open-user-map' ) ;
?></div>
                <div class="th-actions"></div>
                <?php 

if ( is_array( $oum_custom_fields ) ) {
    ?>
                  <?php 
    foreach ( $oum_custom_fields as $index => $custom_field ) {
        ?>
                    <div class="custom_field_row">
                      <div class="td-label"><input type="text" name="oum_custom_fields[<?php 
        echo  $index ;
        ?>][label]" placeholder="<?php 
        echo  __( 'Enter label', 'open-user-map' ) ;
        ?>" value="<?php 
        echo  esc_attr( $custom_field['label'] ) ;
        ?>" /></div>
                      <div class="td-required"><input type="checkbox" name="oum_custom_fields[<?php 
        echo  $index ;
        ?>][required]" <?php 
        echo  ( isset( $custom_field['required'] ) ? 'checked' : '' ) ;
        ?> /></div>
                      <div class="td-actions">
                        <a class="up" href="#"><span class="dashicons dashicons-arrow-up"></span></a>
                        <a class="down" href="#"><span class="dashicons dashicons-arrow-down"></span></a>
                        <a class="remove_button" href="#"><span class="dashicons dashicons-trash"></span></a>
                      </div>
                    </div>
                  <?php 
    }
    ?>
                <?php 
}

?>
              </div>
              <div>
                <a href="#" class="oum_add_button button" title="Add field">Add field</a>
              </div>
            </td>
          </tr>

          <tr valign="top">
            <?php 
$oum_disable_cluster = get_option( 'oum_disable_cluster' );
?>
            <th scope="row"><?php 
echo  __( 'Don\'t group markers that are close to each other (Clustering). ', 'open-user-map' ) ;
?></th>
            <td>
              <input class="oum-switch" type="checkbox" name="oum_disable_cluster" id="oum_disable_cluster" <?php 
echo  ( $oum_disable_cluster ? 'checked' : '' ) ;
?>>
              <label for="oum_disable_cluster"></label><br><br>
            </td>
          </tr>

          <tr valign="top">
            <?php 
$oum_disable_fullscreen = get_option( 'oum_disable_fullscreen' );
?>
            <th scope="row"><?php 
echo  __( 'Disable fullscreen control', 'open-user-map' ) ;
?></th>
            <td>
              <input class="oum-switch" type="checkbox" name="oum_disable_fullscreen" id="oum_disable_fullscreen" <?php 
echo  ( $oum_disable_fullscreen ? 'checked' : '' ) ;
?>>
              <label for="oum_disable_fullscreen"></label><br><br>
            </td>
          </tr>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>

            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'Enable current user location control', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO and display a button to get the users current location.', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <input class="oum-switch" type="checkbox" disabled>
                <label></label>
              </td>
            </tr>

          <?php 
}

?>

          <tr class="top">
            <th scope="row">
              <label for="lat"><?php 
echo  __( 'Initial Map Focus', 'open-user-map' ) ;
?></label>
            </th>
            <td>
              <?php 
$start_lat = get_option( 'oum_start_lat' );
$start_lng = get_option( 'oum_start_lng' );
$start_zoom = get_option( 'oum_start_zoom' );
?>
              <div class="form-field geo-coordinates-wrap">
                  <div class="map-wrap">
                      <div id="mapGetInitial" class="leaflet-map map-style_<?php 
echo  esc_attr( $map_style ) ;
?>"></div>
                  </div>
                  <div class="input-wrap">
                      <div class="latlng-wrap" style="display: none">
                          <div class="form-field lat-wrap">
                              <label class="meta-label" for="lat">
                                  <?php 
echo  __( 'Lat', 'open-user-map' ) ;
?>
                              </label>
                              <input type="text" readonly class="widefat" id="oum_start_lat" name="oum_start_lat" value="<?php 
echo  ( esc_attr( $start_lat ) ? esc_attr( $start_lat ) : '' ) ;
?>"></input>
                          </div>
                          <div class="form-field lng-wrap">
                              <label class="meta-label" for="lng">
                                  <?php 
echo  __( 'Lng', 'open-user-map' ) ;
?>
                              </label>
                              <input type="text" readonly class="widefat" id="oum_start_lng" name="oum_start_lng" value="<?php 
echo  ( esc_attr( $start_lng ) ? esc_attr( $start_lng ) : '' ) ;
?>"></input>
                          </div>
                          <div class="form-field zoom-wrap">
                              <label class="meta-label" for="zoom">
                                  <?php 
echo  __( 'Zoom', 'open-user-map' ) ;
?>
                              </label>
                              <input type="number" readonly min="0" max="19" class="widefat" id="oum_start_zoom" name="oum_start_zoom" value="<?php 
echo  ( esc_attr( $start_zoom ) ? esc_attr( $start_zoom ) : '' ) ;
?>"></input>
                          </div>
                      </div>

                      <div class="geo-coordinates-hint">
                          <strong><?php 
echo  __( 'How to adjust the initial view:', 'open-user-map' ) ;
?></strong>
                          <ol>
                              <li><?php 
echo  __( 'Use the map on the left to find your spot', 'open-user-map' ) ;
?></li>
                              <li><?php 
echo  __( 'Zoom and move the map to find the perfect view', 'open-user-map' ) ;
?></li>
                          </ol>
                      </div>
                  </div>

                  <script>
                  const lat = '<?php 
echo  ( esc_attr( $start_lat ) ? esc_attr( $start_lat ) : '0' ) ;
?>';
                  const lng = '<?php 
echo  ( esc_attr( $start_lng ) ? esc_attr( $start_lng ) : '0' ) ;
?>';
                  const zoom = '<?php 
echo  ( esc_attr( $start_zoom ) ? esc_attr( $start_zoom ) : '1' ) ;
?>';
                  const mapStyle = '<?php 
echo  $map_style ;
?>';
                  </script>

                  <?php 
wp_enqueue_script(
    'oum_backend_settings_js',
    $this->plugin_url . 'src/js/backend-settings.js',
    array( 'wp-polyfill', 'oum_leaflet_geosearch_js' ),
    $this->plugin_version
);
?>
                  
              </div>
            </td>
          </tr>

          <tr valign="top">
            <?php 
$oum_thankyou_headline = get_option( 'oum_thankyou_headline' );
$oum_thankyou_text = get_option( 'oum_thankyou_text' );
?>
            <th scope="row"><?php 
echo  __( 'Text after successful submit', 'open-user-map' ) ;
?></th>
            <td>
              <input class="regular-text" type="text" name="oum_thankyou_headline" id="oum_thankyou_headline" placeholder="<?php 
echo  __( 'Thank you!', 'open-user-map' ) ;
?>" value="<?php 
echo  $oum_thankyou_headline ;
?>"></input><br><br>
              <textarea class="regular-text" name="oum_thankyou_text" id="oum_thankyou_text" rows="4" cols="50" placeholder="<?php 
echo  __( 'We will check your location suggestion and release it as soon as possible.', 'open-user-map' ) ;
?>"><?php 
echo  $oum_thankyou_text ;
?></textarea>
            </td>
          </tr>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>
            
            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'Max upload size', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO to set the maximum file size for image and audio uploads.', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <div class="oum_2cols">
                  <div>
                    <strong><?php 
    echo  __( 'Image' ) ;
    ?>:</strong><br>
                    <input disabled class="small-text" type="number" min="1" value="10"></input>MB
                  </div>
                  <div>
                    <strong><?php 
    echo  __( 'Audio' ) ;
    ?>:</strong><br>
                    <input disabled class="small-text" type="number" min="1" value="10"></input>MB
                  </div>
                </div>
              </td>
            </tr>

          <?php 
}

?>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>
            
            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'User email notification', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO to notify your users after their location proposal has been approved!', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <input class="oum-switch" type="checkbox" disabled>
                <label></label><br><br>
                
                <strong><?php 
    echo  __( 'Subject' ) ;
    ?>:</strong><br>
                <input disabled class="regular-text" type="text" placeholder="<?php 
    echo  __( 'Your location has been approved', 'open-user-map' ) ;
    ?>"></input><br><br>

                <strong><?php 
    echo  __( 'Message' ) ;
    ?>:</strong><br>
                <textarea disabled class="regular-text" rows="8" cols="50" placeholder="<?php 
    echo  __( 'Hey %name%! Your location proposal on %website_url% has been published!', 'open-user-map' ) ;
    ?>"></textarea><br><br>
                <span class="description"><?php 
    echo  __( 'Available tags' ) ;
    ?>: %name%, %website_url%, %website_name%</span>
              </td>
            </tr>

          <?php 
}

?>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>
            
            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'Restrict „Add location“ to registered users only', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO to enable the „Add location“ feature only to logged in users!', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <input class="oum-switch" type="checkbox" disabled>
                <label></label>
              </td>
            </tr>

          <?php 
}

?>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>
            
            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'Auto-publish for registered users', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO to auto-publish location proposals from registered users without your approval!', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <input class="oum-switch" type="checkbox" disabled>
                <label></label>
              </td>
            </tr>

          <?php 
}

?>

          <?php 
?>

          <?php 

if ( !oum_fs()->can_use_premium_code() ) {
    ?>
            
            <tr valign="top" class="oum-gopro-tr">
              <th scope="row">
                <?php 
    echo  __( 'Enable „Add location“ within WordPress user registration', 'open-user-map' ) ;
    ?>
                <br><span class="oum-pro">PRO</span><br>
                <a class="oum-gopro-text" href="<?php 
    echo  oum_fs()->get_upgrade_url() ;
    ?>"><?php 
    echo  __( 'Upgrade to PRO to allow users to add their location within registration. Create a map of your registered users!', 'open-user-map' ) ;
    ?></a>
              </th>
              <td>
                <input class="oum-switch" type="checkbox" disabled>
                <label></label>
              </td>
            </tr>

          <?php 
}

?>

        </table>

      </div>
      
      <div id="tab-3" class="tab-pane">

        <table class="form-table">

          <!-- <tr valign="top">
            <th scope="row"><?php 
// echo __('Export all locations', 'open-user-map');
?></th>
            <td>
              <?php 
// $all_oum_locations = get_posts(array(
//   'post_type' => 'oum-location',
//   'posts_per_page' => -1,
//   'fields' => 'ids',
// ));
// $locations_list = array();
// foreach ($all_oum_locations as $post_id) {
//   // Prepare data
//   $location_meta = get_post_meta($post_id, '_oum_location_key', true);
//   $name = str_replace("'", "\'", htmlentities(get_the_title($post_id)));
//   $address = isset($location_meta['address'])? str_replace("'", "\'", (preg_replace('/\r|\n/', '', $location_meta['address']))) : '';
//   $text = isset($location_meta["text"])? str_replace("'", "\'", str_replace(array("\r\n", "\r", "\n"),"<br>",$location_meta["text"])) : '';
//   $image = get_post_meta($post_id, '_oum_location_image', true);
//   $audio = get_post_meta($post_id, '_oum_location_audio', true);
//   if (!isset($location_meta['lat']) && !isset($location_meta['lng'])) {
//       continue;
//   }
//   $geolocation = array(
//       'lat' => $location_meta['lat'],
//       'lng' => $location_meta['lng'],
//   );
//   // collect locations for JS use
//   $locations_list[] = array(
//       'post_id' => $post_id,
//       'name' => $name,
//       'address' => $address,
//       'lat' => $geolocation['lat'],
//       'lng' => $geolocation['lng'],
//       'text' => $text,
//       'image' => $image,
//       'audio' => $audio,
//   );
// }
// error_log(print_r($locations_list, true));
?>

            </td>
          </tr> -->

          <tr valign="top">
            <th scope="row"><?php 
echo  __( 'Place the shortcode anywhere in your content or integrate it within your theme template with PHP', 'open-user-map' ) ;
?></th>
            <td>
              <strong>Shortcode:</strong><br><br>
              <code>[open-user-map]</code><br><br>
              <strong><?php 
echo  __( 'you can also override the initial map focus with shortcode attributes:', 'open-user-map' ) ;
?></strong><br><br>
              <code>[open-user-map lat="51.50665732176545" long="-0.12752251529432854" zoom="13"]</code><br><br>
              <strong>PHP:</strong><br><br>
              <code>&lt;?php echo do_shortcode('[open-user-map]'); ?&gt;</code>
            </td>
          </tr>

        </table>

      </div>

    </div>

    <?php 
submit_button();
?>

</form>
</div>