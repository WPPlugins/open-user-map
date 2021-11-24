<div class="wrap">
<h1>Open User Map</h1>

<form method="post" action="options.php">
    <?php settings_fields('open-user-map-settings-group');?>
    <?php do_settings_sections('open-user-map-settings-group');?>
    <table class="form-table">
        <tr valign="top">
          <th scope="row">
            <?php echo __('Map Style', 'open-user-map'); ?>
          </th>
          <td>
            <div class="map_styles">
            <?php
            $map_style = (get_option('oum_map_style')) ? get_option('oum_map_style') : 'Esri.WorldStreetMap';
            $items = $this->map_styles;

            //pro map styles
            $pro_items = $this->pro_map_styles;

            foreach($items as $val => $label) {
              $selected = ($map_style==$val) ? 'checked' : '';
              echo "<label class='$selected'><div class='map_style_preview' data-style='$val'></div><input type='radio' name='oum_map_style' $selected value='$val'></label>";
            }

            ?>

            <?php
            foreach($pro_items as $val => $label) {
              $selected = ($map_style==$val) ? 'checked' : '';
              echo "<label class='$selected'><div class='map_style_preview' data-style='$val'></div><input type='radio' name='oum_map_style' $selected value='$val'></label>";
            }
            ?>
            </div>

          </td>
        </tr>

        <tr valign="top">
          <th scope="row">
            <?php echo __('Marker Icon', 'open-user-map'); ?>
          </th>
          <td>
            <div class="marker_icons">
              <?php
              $marker_icon = get_option('oum_marker_icon', 'default');
              $items = $this->marker_icons;

              //pro marker icons
              $pro_items = $this->pro_marker_icons;

              foreach($items as $val) {
                $selected = ($marker_icon==$val) ? 'checked' : '';
                echo "<label class='$selected'><div class='marker_icon_preview' data-style='$val'></div><input type='radio' name='oum_marker_icon' $selected value='$val'></label>";
              }

              ?>

              <?php
              foreach($pro_items as $val) {
                $selected = ($marker_icon==$val) ? 'checked' : '';
                echo "<label class='$selected'><div class='marker_icon_preview' data-style='$val'></div><input type='radio' name='oum_marker_icon' $selected value='$val'></label>";
              }
              ?>

            </div>
          </td>
        </tr>

        <tr valign="top">
          <?php
          $oum_hide_address = get_option('oum_hide_address');
          ?>
          <th scope="row"><?php echo __('Don\'t show Address', 'open-user-map'); ?></th>
          <td>
            <input type="checkbox" name="oum_hide_address" id="oum_hide_address" <?php echo ($oum_hide_address)? 'checked' : ''; ?>>
          </td>
        </tr>

        <tr valign="top">
          <?php
          $oum_disable_gmaps_link = get_option('oum_disable_gmaps_link');
          ?>
          <th scope="row"><?php echo __('Don\'t link address to Google Maps', 'open-user-map'); ?></th>
          <td>
            <input type="checkbox" name="oum_disable_gmaps_link" id="oum_disable_gmaps_link" <?php echo ($oum_disable_gmaps_link)? 'checked' : ''; ?>>
          </td>
        </tr>

        <tr valign="top">
          <?php
          $oum_disable_cluster = get_option('oum_disable_cluster');
          ?>
          <th scope="row"><?php echo __('Don\'t group markers that are close to each other (Clustering). ', 'open-user-map'); ?></th>
          <td>
            <input type="checkbox" name="oum_disable_cluster" id="oum_disable_cluster" <?php echo ($oum_disable_cluster)? 'checked' : ''; ?>>
          </td>
        </tr>

        <tr valign="top">
          <?php
          $oum_disable_fullscreen = get_option('oum_disable_fullscreen');
          ?>
          <th scope="row"><?php echo __('Disable fullscreen control', 'open-user-map'); ?></th>
          <td>
            <input type="checkbox" name="oum_disable_fullscreen" id="oum_disable_fullscreen" <?php echo ($oum_disable_fullscreen)? 'checked' : ''; ?>>
          </td>
        </tr>

        <tr class="top">
          <th scope="row">
            <label for="lat"><?php echo __('Initial Map Focus', 'open-user-map'); ?></label>
          </th>
          <td>
            <?php
            $start_lat = get_option('oum_start_lat');
            $start_lng = get_option('oum_start_lng');
            $start_zoom = get_option('oum_start_zoom');
            ?>
            <div class="form-field geo-coordinates-wrap">
                <div class="map-wrap">
                    <div id="mapGetInitial" class="leaflet-map map-style_<?php echo esc_attr($map_style); ?>"></div>
                </div>
                <div class="input-wrap">
                    <div class="latlng-wrap" style="display: none">
                        <div class="form-field lat-wrap">
                            <label class="meta-label" for="lat">
                                <?php echo __('Lat', 'open-user-map'); ?>
                            </label>
                            <input type="text" readonly class="widefat" id="oum_start_lat" name="oum_start_lat" value="<?php echo esc_attr($start_lat) ? esc_attr($start_lat) : ''; ?>"></input>
                        </div>
                        <div class="form-field lng-wrap">
                            <label class="meta-label" for="lng">
                                <?php echo __('Lng', 'open-user-map'); ?>
                            </label>
                            <input type="text" readonly class="widefat" id="oum_start_lng" name="oum_start_lng" value="<?php echo esc_attr($start_lng) ? esc_attr($start_lng) : ''; ?>"></input>
                        </div>
                        <div class="form-field zoom-wrap">
                            <label class="meta-label" for="zoom">
                                <?php echo __('Zoom', 'open-user-map'); ?>
                            </label>
                            <input type="number" readonly min="0" max="19" class="widefat" id="oum_start_zoom" name="oum_start_zoom" value="<?php echo esc_attr($start_zoom) ? esc_attr($start_zoom) : ''; ?>"></input>
                        </div>
                    </div>

                    <div class="geo-coordinates-hint">
                        <strong><?php echo __('How to adjust the initial view:', 'open-user-map'); ?></strong>
                        <ol>
                            <li><?php echo __('Use the map on the left to find your spot', 'open-user-map'); ?></li>
                            <li><?php echo __('Zoom and move the map to find the perfect view', 'open-user-map'); ?></li>
                        </ol>
                    </div>
                </div>

                <script>
                const lat = '<?php echo esc_attr($start_lat) ? esc_attr($start_lat) : '0'; ?>';
                const lng = '<?php echo esc_attr($start_lng) ? esc_attr($start_lng) : '0'; ?>';
                const zoom = '<?php echo esc_attr($start_zoom) ? esc_attr($start_zoom) : '1'; ?>';
                const mapStyle = '<?php echo $map_style; ?>';
                </script>

                <?php wp_enqueue_script('oum_backend_settings_js', $this->plugin_url . 'src/js/backend-settings.js', array('wp-polyfill', 'oum_leaflet_geosearch_js'), $this->plugin_version); ?>
                
            </div>
          </td>
        </tr>

        <tr valign="top">
          <?php
          $oum_thankyou_headline = get_option('oum_thankyou_headline');
          $oum_thankyou_text = get_option('oum_thankyou_text');
          ?>
          <th scope="row"><?php echo __('Text after successful submit', 'open-user-map'); ?></th>
          <td>
            <input type="text" name="oum_thankyou_headline" id="oum_thankyou_headline" placeholder="<?php echo __('Thank you!', 'open-user-map'); ?>" value="<?php echo $oum_thankyou_headline; ?>"></input><br><br>
            <textarea name="oum_thankyou_text" id="oum_thankyou_text" rows="4" cols="50" placeholder="<?php echo __('We will check your location suggestion and release it as soon as possible.', 'open-user-map'); ?>"><?php echo $oum_thankyou_text; ?></textarea>
          </td>
        </tr>

        <tr valign="top">
          <th scope="row"><?php echo __('Place the shortcode anywhere in your content or integrate it within your theme template with PHP', 'open-user-map'); ?></th>
          <td>
            <strong>Shortcode:</strong><br><br>
            <code>[open-user-map]</code><br><br>
            <strong><?php echo __('you can also override the initial map focus with shortcode attributes:', 'open-user-map'); ?></strong><br><br>
            <code>[open-user-map lat="51.50665732176545" long="-0.12752251529432854" zoom="13"]</code><br><br>
            <strong>PHP:</strong><br><br>
            <code>&lt;?php echo do_shortcode('[open-user-map]'); ?&gt;</code>
          </td>
        </tr>
    </table>

    <?php submit_button();?>

</form>
</div>