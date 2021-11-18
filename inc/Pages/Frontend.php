<?php
/**
 * @package OpenUserMapPlugin
 */

namespace OpenUserMapPlugin\Pages;

use \OpenUserMapPlugin\Base\BaseController;

class Frontend extends BaseController
{
    public function register()
    { 
      // Shortcodes
      add_action('init', array($this, 'set_shortcodes'));

      // Gutenberg Blocks
      add_action('init', array($this, 'set_gutenberg_blocks'));

      // Frontend Location Adding
      add_action('wp_ajax_nopriv_oum_add_location_from_frontend', array($this, 'ajax_add_location_from_frontend'));
      add_action('wp_ajax_oum_add_location_from_frontend', array($this, 'ajax_add_location_from_frontend'));
    }

    /**
     * Setup Shortcode
     */
    public function set_shortcodes()
    {
      add_shortcode('open-user-map', array($this, 'render_block_map'));
    }

    /**
     * Setup Gutenberg Blocks
     */
    public function set_gutenberg_blocks()
    {   
        // register JS for Gutenberg Blocks
        $asset_file = include( $this->plugin_path . 'blocks/build/index.asset.php');
        wp_register_script(
            'oum_blocks_script', 
            $this->plugin_url . 'blocks/build/index.js', 
            $asset_file['dependencies'],
            $asset_file['version']
        );

        // Register Block: Open User Map
        register_block_type( 'open-user-map/map', array(
            'api_version' => 2,
            'editor_script' => 'oum_blocks_script',
            'render_callback' => is_admin() ? null : array($this, 'render_block_map')
        ) );

        // add JS translation for Gutenberg Blocks script
        /*
         Pay Attention: 
         - currently doesnt work with wordpress.org translation --> use local translation file 
         - Translation file needs to be called "open-user-map-de_DE-oum_blocks_script.json"
         - Howto: https://developer.wordpress.org/block-editor/how-to-guides/internationalization/
         */
        wp_set_script_translations( 
            'oum_blocks_script', 
            'open-user-map', 
            $this->plugin_path . 'languages' 
        );
    }

    /**
     * Render the map
     */
    public function render_block_map( $block_attributes, $content )
    {   
        // error_log(print_r($block_attributes, true));
        // error_log(print_r($content, true));

        ob_start();

        wp_enqueue_style('oum_frontend_css', $this->plugin_url . 'assets/frontend.css', array(), $this->plugin_version);
        wp_enqueue_style('oum_leaflet_css', $this->plugin_url . 'src/leaflet/leaflet.css', array(), $this->plugin_version);
        wp_enqueue_style('oum_leaflet_gesture_css', $this->plugin_url . 'src/leaflet/leaflet-gesture-handling.min.css', array(), $this->plugin_version);
        wp_enqueue_style('oum_leaflet_markercluster_css', $this->plugin_url . 'src/leaflet/leaflet-markercluster.css', array(), $this->plugin_version);
        wp_enqueue_style('oum_leaflet_markercluster_default_css', $this->plugin_url . 'src/leaflet/leaflet-markercluster.default.css', array(), $this->plugin_version);
        wp_enqueue_style('oum_leaflet_geosearch_css', $this->plugin_url . 'src/leaflet/geosearch.css', array(), $this->plugin_version); //https://unpkg.com/leaflet-geosearch@3.1.0/dist/geosearch.css
        wp_enqueue_style('oum_leaflet_fullscreen_css', $this->plugin_url . 'src/leaflet/control.fullscreen.css', array(), $this->plugin_version); //https://github.com/brunob/leaflet.fullscreen

        wp_enqueue_script('oum_leaflet_js', $this->plugin_url . 'src/leaflet/leaflet.js', array(), $this->plugin_version);
        wp_enqueue_script('oum_leaflet_providers_js', $this->plugin_url . 'src/leaflet/leaflet-providers.js', array('oum_leaflet_js'), $this->plugin_version);
        wp_enqueue_script('oum_leaflet_gesture_js', $this->plugin_url . 'src/leaflet/leaflet-gesture-handling.min.js', array('oum_leaflet_js'), $this->plugin_version);
        wp_enqueue_script('oum_leaflet_markercluster_js', $this->plugin_url . 'src/leaflet/leaflet-markercluster.js', array('oum_leaflet_js'), $this->plugin_version);
        wp_enqueue_script('oum_leaflet_polyfill_unfetch_js', $this->plugin_url . 'src/js/polyfills/unfetch.js', array('oum_leaflet_js'), $this->plugin_version);
        wp_enqueue_script('oum_leaflet_geosearch_js', $this->plugin_url . 'src/leaflet/geosearch.js', array('oum_leaflet_polyfill_unfetch_js'), $this->plugin_version);//https://unpkg.com/leaflet-geosearch@3.1.0/dist/bundle.min.js
        wp_enqueue_script('oum_leaflet_fullscreen_js', $this->plugin_url . 'src/leaflet/control.fullscreen.js', array('oum_leaflet_polyfill_unfetch_js'), $this->plugin_version);

        require_once "$this->plugin_path/templates/block-map.php";

        wp_enqueue_script('oum_frontend_block_map_js', $this->plugin_url . 'src/js/frontend-block-map.js', array('oum_leaflet_providers_js', 'oum_leaflet_gesture_js', 'oum_leaflet_markercluster_js'), $this->plugin_version);
        wp_enqueue_script('oum_frontend_ajax_js', $this->plugin_url . 'src/js/frontend-ajax.js', array('jquery', 'oum_frontend_block_map_js'), $this->plugin_version);
        wp_localize_script('oum_frontend_ajax_js', 'oum_ajax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
        ));

        return ob_get_clean();
    }

    /**
     * Add location from frontend (AJAX)
     */
    public function ajax_add_location_from_frontend() 
    {        
        if(!empty($_POST['action'] && $_POST['action'] == 'oum_add_location_from_frontend')) {

            // Initialize error handling
            $error = new \WP_Error;

            // Dont save without nonce
            if (!isset($_POST['oum_location_nonce'])) {
                die();
            }

            // Dont save if nonce is incorrect
            $nonce = $_POST['oum_location_nonce'];
            if (!wp_verify_nonce($nonce, 'oum_location')) {
                die();
            }

            $data['oum_location_title'] = sanitize_text_field(wp_strip_all_tags($_POST['oum_location_title']));
            $data['oum_location_lat'] = sanitize_text_field(wp_strip_all_tags($_POST['oum_location_lat']));
            $data['oum_location_lng'] = sanitize_text_field(wp_strip_all_tags($_POST['oum_location_lng']));
            $data['oum_location_address'] = sanitize_text_field(wp_strip_all_tags($_POST['oum_location_address']));
            $data['oum_location_text'] = wp_kses_post($_POST['oum_location_text']);


            if(!$data['oum_location_title']) {
                $error->add('001', 'Missing or incorrect Title value.');
            }

            if(!$data['oum_location_lat'] || !$data['oum_location_lng']) {
                $error->add('002', 'Missing or incorrect location. Click on the map to set a marker.');
            }

            if(isset($_FILES['oum_location_image']['name']) && $_FILES['oum_location_image']['name'] != '') {
            $valid_extensions = array('jpeg', 'jpg', 'png'); // valid extensions

            $img = sanitize_file_name($_FILES['oum_location_image']['name']);
            $tmp = sanitize_text_field($_FILES['oum_location_image']['tmp_name']); 

            // get uploaded file's extension
            $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
            //error_log(print_r($_FILES, true));

            // check internal upload handling
            if($tmp == '')
            {
                $error->add('003', 'Something went wrong with file upload. Use a valid image file.');
            }

            // check's valid format
            if(in_array($ext, $valid_extensions)) 
            { 
                $data['oum_location_image_src'] = $tmp;
                $data['oum_location_image_ext'] = $ext;
            } else {
                $error->add('004', 'Invalid Image file extension. Please use .jpg, .jpeg or .png.');
            }
            }
            
            if($error->has_errors()) {

                wp_send_json_error( $error );

            } else {

                $new_post = array(
                    'post_title' => $data['oum_location_title'],
                    'post_type' => 'oum-location',
                    'post_status' => 'pending',
                    'comment_status' => 'closed'
                );
    
                $post_id = wp_insert_post($new_post);
    
                if($post_id) {
                    // update meta
    
                    // Validation
                    $lat_validated = floatval(str_replace(',', '.', $data['oum_location_lat']));
                    if(!$lat_validated) {
                        $lat_validated = '';
                    }
    
                    $lng_validated = floatval(str_replace(',', '.', $data['oum_location_lng']));
                    if(!$lng_validated) {
                        $lng_validated = '';
                    }
    
                    $data_meta = array(
                        'address' => $data['oum_location_address'],
                        'lat' => $lat_validated,
                        'lng' => $lng_validated,
                        'text' => $data['oum_location_text'],
                    );
                    update_post_meta($post_id, '_oum_location_key', $data_meta);
    
                    // update image
                    if(isset($data['oum_location_image_src']) && isset($data['oum_location_image_ext'])) {
                    //set uploads dir
                    $uploads_dir = trailingslashit( wp_upload_dir()['basedir'] ) . 'oum-useruploads/';
                    wp_mkdir_p( $uploads_dir );

                    $file_name = $post_id.'.'.$data['oum_location_image_ext'];
                    $file_fullpath = $uploads_dir.$file_name;

                    // save file to wp-content/uploads/oum-useruploads/
                    if(move_uploaded_file($data['oum_location_image_src'], $file_fullpath)) {
                        $oum_location_image_url = wp_upload_dir()['baseurl'] . '/oum-useruploads/' . $file_name;
                        $data_image = esc_url_raw($oum_location_image_url);
                        update_post_meta($post_id, '_oum_location_image', $data_image);
                    };
                    }
                }
    
                wp_send_json_success( array(
                    'message' => 'Ok, the location is now pending review.',
                    'post_id' => $post_id
                ));
            }
        }

        die(); //necessary for correct ajax return in WordPress plugins
    }
}
