<?php
/**
 * @package OpenUserMapPlugin
 */

namespace OpenUserMapPlugin\Base;

use OpenUserMapPlugin\Base\BaseController;

class LocationController extends BaseController
{
    public $settings;

    public function register()
    {
        // CPT: Location
        add_action('init', array($this, 'location_cpt'));
        add_action('add_meta_boxes', array($this, 'add_meta_box'));
        add_action('save_post', array($this, 'save_custom_fields'));
        add_action('manage_oum-location_posts_columns', array($this, 'set_custom_location_columns'));
        add_action('manage_oum-location_posts_custom_column', array($this, 'set_custom_location_columns_data'), 10, 2); // this method has 2 attributes
        add_action('admin_menu', array($this, 'add_pending_counter_to_menu'));
    }

    /**
     * CPT: Location
     */

    public static function location_cpt()
    {
        $labels = array(
            'name' => __('Locations', 'open-user-map'),
            'singular_name' => __('Location', 'open-user-map'),
            'add_new' => __('Add location', 'open-user-map'),
            'add_new_item' => __('Add new location', 'open-user-map'),
            'edit_item' => __('Edit location', 'open-user-map'),
            'new_item' => __('New location', 'open-user-map'),
            'all_items' => __('All locations', 'open-user-map'),
            'view_item' => __('View location', 'open-user-map'),
            'search_items' => __('Search locations', 'open-user-map'),
            'not_found' => __('No locations found', 'open-user-map'),
            'not_found_in_trash' => __('No location in trash', 'open-user-map'),
            'parent_item_colon' => '',
            'menu_name' => __('Open User Map', 'open-user-map'),
        );
        $args = array(
            'labels' => $labels,
            'description' => __('Location', 'open-user-map'),
            'public' => false,
            'publicly_queryable' => false,
            'show_ui' => true,
            'exclude_from_search' => true,
            'show_in_nav_menus' => false,
            'has_archive' => false,
            'menu_position' => 20,
            'menu_icon' => 'dashicons-location-alt',
            'supports' => array('title'),
        );

        register_post_type('oum-location', $args);
    }

    public function add_meta_box()
    {
        add_meta_box(
            'location_customfields',
            __('Location', 'open-user-map'),
            array($this, 'render_customfields_box'),
            'oum-location',
            'normal'
        );
    }

    public function render_customfields_box($post)
    {
        wp_nonce_field('oum_location', 'oum_location_nonce');

        $data = get_post_meta($post->ID, '_oum_location_key', true);

        $address = isset($data['address']) ? $data['address'] : '';
        $lat = isset($data['lat']) ? $data['lat'] : '';
        $lng = isset($data['lng']) ? $data['lng'] : '';
        $text = isset($data['text']) ? $data['text'] : '';
        
        $image = get_post_meta($post->ID, '_oum_location_image', true);
        $has_image = (isset($image) && $image != '')? 'has-image' : '';
        $image_tag = ($has_image)? '<img src="'.esc_attr($image).'" style="width: 100%;">' : '';

        $audio = get_post_meta($post->ID, '_oum_location_audio', true);
        $has_audio = (isset($audio) && $audio != '')? 'has-audio' : '';
        $audio_tag = ($has_audio)? do_shortcode('[audio mp3="' . esc_attr($audio) . '"][/audio]') : '';

        // Set map style
        if(get_option('oum_map_style') !== '' && get_option('oum_map_style') != null) {
            $map_style = get_option('oum_map_style');
        }else{
            $map_style = 'Esri.WorldStreetMap';
        }

        $marker_icon = get_option('oum_marker_icon', 'default');

        // TODO: Move to template
        ?>

        <div class="section geo-coordinates-wrap">
            <div class="map-wrap">
                <div id="mapGetLocation" class="leaflet-map map-style_<?php echo esc_attr($map_style); ?>"></div>
            </div>
            <div class="input-wrap">
                <div class="geo-coordinates-hint">
                    <div class="hint"><?php echo __('Click on the map to set a location marker or <a href="#" id="showLatLngInputs">edit GPS coordinates manually</a>.', 'open-user-map'); ?></div>

                    <div class="latlng-wrap" id="latLngInputs" style="display: none;">
                        <div class="hint"><?php echo __('Edit GPS coordinates manually:', 'open-user-map'); ?></div>
                        <div>
                            <div>
                                <label class="meta-label" for="oum_location_lat">
                                    <?php echo __('Lat', 'open-user-map'); ?>
                                </label>
                                <input type="text" class="widefat" id="oum_location_lat" name="oum_location_lat" value="<?php echo esc_attr($lat); ?>"></input>
                            </div>
                            <div>
                                <label class="meta-label" for="oum_location_lng">
                                    <?php echo __('Lng', 'open-user-map'); ?>
                                </label>
                                <input type="text" class="widefat" id="oum_location_lng" name="oum_location_lng" value="<?php echo esc_attr($lng); ?>"></input>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <script>
            const lat = '<?php echo esc_attr($lat); ?>';
            const lng = '<?php echo esc_attr($lng); ?>';
            const zoom = '13';
            const mapStyle = '<?php echo esc_attr($map_style); ?>';
            const marker_icon_url = '<?php echo esc_url($this->plugin_url); ?>src/leaflet/images/marker-icon_<?php echo esc_attr($marker_icon); ?>-2x.png';
            const marker_shadow_url = '<?php echo esc_url($this->plugin_url); ?>src/leaflet/images/marker-shadow.png';
            </script>

            <?php wp_enqueue_script('oum_backend_location_js', esc_url($this->plugin_url) . 'src/js/backend-location.js', array('wp-polyfill', 'oum_leaflet_geosearch_js'), esc_attr($this->plugin_version)); ?>
        </div>

        <div class="section">
            <label class="meta-label" for="oum_location_address">
                <?php echo __('Address', 'open-user-map'); ?>
            </label>
            <input type="text" class="widefat" id="oum_location_address" name="oum_location_address" value="<?php echo esc_attr($address); ?>"></input>
        </div>

        <div class="section">
          <label class="meta-label" for="oum_location_image"><?php echo __('Image', 'open-user-map'); ?></label>
          <table>
            <tr>
              <td><a href="#" class="oum_upload_image_button button button-secondary"><?php echo __('Upload Image', 'open-user-map'); ?></a></td>
              <td><input type="hidden" class="widefat" id="oum_location_image" name="oum_location_image" value="<?php echo esc_attr($image); ?>"></input></td>
            </tr>
          </table>
          <div id="oum_location_image_preview" class="<?php echo $has_image; ?>"><?php echo $image_tag; ?></div>
        </div>

        <div class="section">
          <label class="meta-label" for="oum_location_audio"><?php echo __('Audio', 'open-user-map'); ?></label>
          <table>
            <tr>
              <td><a href="#" class="oum_upload_audio_button button button-secondary"><?php echo __('Upload Audio', 'open-user-map'); ?></a></td>
              <td><input type="hidden" class="widefat" id="oum_location_audio" name="oum_location_audio" value="<?php echo esc_attr($audio); ?>"></input></td>
            </tr>
          </table>
          <div id="oum_location_audio_preview" class="<?php echo $has_audio; ?>">
            <?php echo $audio_tag; ?>
          </div>
        </div>

        <div class="section">
            <label class="meta-label" for="oum_location_text">
                <?php echo __('Text', 'open-user-map'); ?>
            </label>
            <?php wp_editor($text, 'oum_location_text'); ?>
        </div>

        <?php
        
    }

    public static function save_custom_fields($post_id)
    {
        // Dont save without nonce
        if (!isset($_POST['oum_location_nonce'])) {
            return $post_id;
        }

        // Dont save if nonce is incorrect
        $nonce = $_POST['oum_location_nonce'];
        if (!wp_verify_nonce($nonce, 'oum_location')) {
            return $post_id;
        }

        // Dont save if wordpress just auto-saves
        if (defined('DOING AUTOSAVE') && DOING_AUTOSAVE) {
            return $post_id;
        }

        // Dont save if user is not allowed to do
        if (!current_user_can('edit_post', $post_id)) {
            return $post_id;
        }

        // Validation
        $lat_validated = floatval(str_replace(',', '.', sanitize_text_field($_POST['oum_location_lat'])));
        if(!$lat_validated) {
            $lat_validated = '';
        }

        $lng_validated = floatval(str_replace(',', '.', sanitize_text_field($_POST['oum_location_lng'])));
        if(!$lng_validated) {
            $lng_validated = '';
        }

        $data = array(
            'address' => sanitize_text_field($_POST['oum_location_address']),
            'lat' => $lat_validated,
            'lng' => $lng_validated,
            'text' => wp_kses_post($_POST['oum_location_text']),
        );
        update_post_meta($post_id, '_oum_location_key', $data);

        // validate & store image seperately (to avoid serialized URLs [bad for search & replace due to domain change])
        $data_image = esc_url_raw($_POST['oum_location_image']);
        update_post_meta($post_id, '_oum_location_image', $data_image);

        // validate & store audio seperately (to avoid serialized URLs [bad for search & replace due to domain change])
        $data_audio = esc_url_raw($_POST['oum_location_audio']);
        update_post_meta($post_id, '_oum_location_audio', $data_audio);
    }

    public static function set_custom_location_columns($columns)
    {
        // preserve default columns
        $title = $columns['title'];
        $date = $columns['date'];
        unset($columns['title'], $columns['date']);

        $columns['title'] = $title;
        $columns['text'] = __('Text', 'open-user-map');
        $columns['address'] = __('Address', 'open-user-map');
        $columns['geocoordinates'] = __('Coordinates', 'open-user-map');
        $columns['date'] = $date;

        return $columns;
    }

    public static function set_custom_location_columns_data($column, $post_id)
    {
        $data = get_post_meta($post_id, '_oum_location_key', true);

        $text = isset($data['text']) ? $data['text'] : '';
        $address = isset($data['address']) ? $data['address'] : '';
        $lat = isset($data['lat']) ? $data['lat'] : '';
        $lng = isset($data['lng']) ? $data['lng'] : '';

        switch ($column) {
            case 'text':
                echo esc_html($text);
                break;
            case 'address':
                echo esc_html($address);
                break;
            case 'geocoordinates':
                echo esc_attr($lat) . ', ' . esc_attr($lng);
                break;
            default:
                break;
        }
    }

    public function add_pending_counter_to_menu()
    {
        global $menu;
        $count = count(get_posts(array(
            'post_type' => 'oum-location',
            'post_status' => 'pending',
            'posts_per_page' => -1,
            'fields' => 'ids'
        ))); 
        
        $menu_item = wp_list_filter(
            $menu,
            array( 2 => 'edit.php?post_type=oum-location' ) // 2 is the position of an array item which contains URL, it will always be 2!
        );
    
        if ( ! empty( $menu_item )  && $count >= 1) {
            $menu_item_position = key( $menu_item ); // get the array key (position) of the element
            $menu[ $menu_item_position ][0] .= ' <span class="awaiting-mod">' . $count . '</span>';
        }
    }
}
