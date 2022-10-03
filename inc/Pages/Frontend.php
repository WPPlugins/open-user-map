<?php

/**
 * @package OpenUserMapPlugin
 */
namespace OpenUserMapPlugin\Pages;

use  OpenUserMapPlugin\Base\BaseController ;
class Frontend extends BaseController
{
    public function register()
    {
        // Shortcodes
        add_action( 'init', array( $this, 'set_shortcodes' ) );
    }
    
    /**
     * Setup Shortcodes
     */
    public function set_shortcodes()
    {
        // don't render shortcodes inside Elementor Editor (iFrame)
        $elementor_editor_active = isset( $_GET['elementor-preview'] );
        
        if ( $elementor_editor_active ) {
            error_log( 'OUM: prevented shortcode rendering inside Elementor' );
            return;
        }
        
        // Render Map
        add_shortcode( 'open-user-map', array( $this, 'render_block_map' ) );
    }

}