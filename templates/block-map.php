<?php

// Settings
$oum_disable_cluster = get_option('oum_disable_cluster') ? 'true' : 'false';
$oum_disable_fullscreen = get_option('oum_disable_fullscreen') ? 'true' : 'false';
$oum_disable_gmaps_link = get_option('oum_disable_gmaps_link') ? true : false;
$map_style = get_option('oum_map_style', 'Esri.WorldStreetMap');
$marker_icon = get_option('oum_marker_icon', 'default');
$thankyou_headline = get_option('oum_thankyou_headline');
$thankyou_text = get_option('oum_thankyou_text');

$locations = get_posts(array(
    'post_type' => 'oum-location',
    'posts_per_page' => -1,
    'fields' => 'ids',
));

$locations_list = array();
foreach ($locations as $post_id) {
    // Prepare data
    $location_meta = get_post_meta($post_id, '_oum_location_key', true);

    $name = str_replace("'", "\'", htmlentities(get_the_title($post_id)));
    $address = isset($location_meta['address'])? str_replace("'", "\'", (preg_replace('/\r|\n/', '', $location_meta['address']))) : '';
    $text = isset($location_meta["text"])? str_replace("'", "\'", str_replace(array("\r\n", "\r", "\n"),"<br>",$location_meta["text"])) : '';

    $image = get_post_meta($post_id, '_oum_location_image', true);
    $audio = get_post_meta($post_id, '_oum_location_audio', true);

    if (!isset($location_meta['lat']) && !isset($location_meta['lng'])) {
        continue;
    }

    $geolocation = array(
        'lat' => $location_meta['lat'],
        'lng' => $location_meta['lng'],
    );

    // collect locations for JS use
    $locations_list[] = array(
        'post_id' => $post_id,
        'name' => $name,
        'address' => $address,
        'lat' => $geolocation['lat'],
        'lng' => $geolocation['lng'],
        'text' => $text,
        'image' => $image,
        'audio' => $audio,
    );
}

// Set focus for map init
if(isset($block_attributes['lat']) && isset($block_attributes['long']) && isset($block_attributes['zoom'])) {
  //get from shortcode attributes
  $start_lat = str_replace(',', '.', $block_attributes['lat']);
  $start_lng = str_replace(',', '.', $block_attributes['long']);
  $start_zoom = str_replace(',', '.', $block_attributes['zoom']);
}elseif((get_option('oum_start_lat') !== '' && get_option('oum_start_lat') != null) 
  && (get_option('oum_start_lng') !== '' && get_option('oum_start_lng') != null)
  && (get_option('oum_start_zoom') !== '' && get_option('oum_start_zoom') != null)) {
  //get from settings
  $use_settings_start_location = true;
  $start_lat = get_option('oum_start_lat');
  $start_lng = get_option('oum_start_lng');
  $start_zoom = get_option('oum_start_zoom');
}elseif(count($locations_list) > 0){
  //get from first location
  $start_lat = $locations_list[0]['lat'];
  $start_lng = $locations_list[0]['lng'];
  $start_zoom = '5';
}else{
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

?>

<div class="open-user-map">

  <div id="add-location-overlay" class="add-location">
    <div id="close-add-location-overlay">&times;</div>
    <div class="location-overlay-content">
      <form id="oum_add_location" enctype="multipart/form-data">
        <h2><?php echo __('Add a new location', 'open-user-map'); ?></h2>
        <?php wp_nonce_field('oum_location', 'oum_location_nonce'); ?>
        <input type="text" id="oum_location_title" name="oum_location_title" required placeholder="<?php echo __('Title', 'open-user-map'); ?>*" />
        
        <label><?php echo __('Click on the map to set a marker', 'open-user-map'); ?>:</label>
        <div class="map-wrap">
          <div id="mapGetLocation" class="leaflet-map map-style_<?php echo $map_style; ?>"></div>
        </div>
        <input type="hidden" id="oum_location_lat" name="oum_location_lat" required placeholder="<?php echo __('Latitude', 'open-user-map'); ?>*" />
        <input type="hidden" id="oum_location_lng" name="oum_location_lng" required placeholder="<?php echo __('Longitude', 'open-user-map'); ?>*" />

        <input type="text" id="oum_location_address" name="oum_location_address" placeholder="<?php echo __('Address', 'open-user-map'); ?>" />
        <textarea id="oum_location_text" name="oum_location_text" placeholder="<?php echo __('Description', 'open-user-map'); ?>"></textarea>
        <div class="oum_media">
          <div class="media-upload">
            <label for="oum_location_image" title="<?php echo __('Upload Image', 'open-user-map'); ?>"><span class="dashicons dashicons-format-image"></span></label>
            <input type="file" id="oum_location_image" name="oum_location_image" accept="image/*" multiple="false" />
            <div class="preview"></div>
          </div>
          <div class="media-upload">
            <label for="oum_location_audio" title="<?php echo __('Upload Audio', 'open-user-map'); ?>"><span class="dashicons dashicons-format-audio"></span></label>
            <input type="file" id="oum_location_audio" name="oum_location_audio" accept="audio/*" multiple="false" />
            <div class="preview"></div>
          </div>
        </div>
        <input type="submit" value="<?php echo __('Submit location for review', 'open-user-map'); ?>" />
      </form>

      <div id="oum_add_location_error" style="display: none"></div>

      <div id="oum_add_location_thankyou" style="display: none">
        <h3><?php echo $thankyou_headline ? $thankyou_headline : __('Thank you!', 'open-user-map'); ?></h3>
        <p><?php echo $thankyou_text ? $thankyou_text : __('We will check your location suggestion and release it as soon as possible.', 'open-user-map'); ?></p>
        <button id="oum_add_another_location" type="button"><?php echo __('Add another location', 'open-user-map'); ?></button>
      </div>
    </div>
  </div>
  
  <div class="box-wrap">
    <div class="map-wrap">
      <div id="map-<?php echo $unique_id; ?>" class="leaflet-map map-style_<?php echo esc_attr($map_style); ?>"></div>
      
      <div id="open-add-location-overlay"><span class="btn_icon">+</span><span class="btn_text"><?php echo __('Add location', 'open-user-map'); ?></span></div>

      <script>
        // INFO: The following JS code does not work with IE11 because of template literals
        //VARS
        var map_el = `map-<?php echo $unique_id; ?>`;
        var marker_icon_url = `<?php echo esc_url($this->plugin_url); ?>src/leaflet/images/marker-icon_<?php echo esc_attr($marker_icon); ?>-2x.png`;
        var marker_shadow_url = `<?php echo esc_url($this->plugin_url); ?>src/leaflet/images/marker-shadow.png`;

        if(document.getElementById(map_el)) {

          var mapStyle = `<?php echo esc_attr($map_style); ?>`;
          var oum_disable_cluster = <?php echo $oum_disable_cluster; ?>;
          var oum_disable_fullscreen = <?php echo $oum_disable_fullscreen; ?>;
          var locations = [];

          <?php foreach ($locations_list as $location): ?>
            <?php
            $img_tag = $location['image']? '<div class="oum_location_image" style="background-image: url('. esc_url_raw($location['image']) .')"></div>' : '';

            $audio_tag = $location['audio']? do_shortcode('[audio mp3="' . esc_attr($location['audio']) . '"][/audio]') : '';
            
            $address_tag = ($location['address'] && !get_option('oum_hide_address'))? esc_attr($location['address']) : '';
            
            if(!$oum_disable_gmaps_link && $address_tag) {
              $address_tag = '<a title="' . __('go to Google Maps', 'open-user-map') . '" href="https://www.google.com/maps/search/?api=1&amp;query=' . esc_attr($location['lat']) . '%2C' . esc_attr($location['lng']) . '" target="_blank">' . $address_tag . '</a>';
            }
            
            $address_tag = ($address_tag)? '<div class="oum_location_address">'. $address_tag .'</div>' : '';
            ?>

            locations.push(
              {
                lat: `<?php echo esc_attr($location["lat"]); ?>`,
                lng: `<?php echo esc_attr($location["lng"]); ?>`,
                content: `<?php echo $img_tag; ?><div class="oum_location_text"><?php echo $address_tag; ?><h3 class="oum_location_name"><?php echo esc_attr($location['name']); ?></h3><div><?php echo wp_kses_post($location['text']); ?></div><?php echo $audio_tag; ?></div>`,
              }
            );

          <?php endforeach; ?>

          var start_lat = `<?php echo esc_attr($start_lat); ?>`;
          var start_lng = `<?php echo esc_attr($start_lng); ?>`;
          var start_zoom = `<?php echo esc_attr($start_zoom); ?>`;
      }

      </script>
    </div>

  </div>
</div>