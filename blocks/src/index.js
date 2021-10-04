import 'core-js';
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { Dashicon } from '@wordpress/components';


registerBlockType( 'open-user-map/map', {
    apiVersion: 2,
    title: __( 'Open User Map', 'open-user-map' ),
    description: __('Let your visitors add locations directly from within the map.', 'open-user-map'),
    icon: 'location-alt',
    category: 'widgets',
    example: {},
    attributes: {},
    edit: ({attributes, setAttributes}) => {
        const blockProps = useBlockProps();

        // Render
        return ([
            <div { ...blockProps }>
                <div class="hint">
                    <h5>{ __('Open User Map', 'open-user-map') }</h5>
                    <p>
                        { __('This block will show your', 'open-user-map') } <a href="edit.php?post_type=oum-location">{ __('Locations', 'open-user-map') }</a> { __('on a map in the front end.', 'open-user-map') } <a class="link-oum-settings" href="options-general.php?page=open_user_map"><Dashicon icon="admin-generic" />{ __('Settings', 'open-user-map') }</a>
                    </p>
                </div>
            </div>
        ]);
    },
    save: () => { 
        return null // use PHP
    } 
} );