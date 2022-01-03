=== Open User Map - Users can add locations from the frontend ===
Contributors: 100plugins , freemius
Tags: map, location, user, frontend, leaflet, marker, audio
Requires at least: 4.6
Tested up to: 5.8
Requires PHP: 5.6
Stable tag: 1.2.4
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Let your visitors add locations directly from within the map. They drop a marker on the map and provide some location details. After submit the location proposal will be "pending" and wait for your review approval to get published.

== Description ==

**2022 special: PRO version released! ✨🚀✨**

**We've taken your feature requests seriously and turned them into actual code with the new PRO version. Thanks for your awesome suggestions and taking active part in development. You have more features in mind that aren't baked in yet? Please [send me your feature requests](https://www.open-user-map.com/)!

=== What does it do? ===
Let your visitors add locations directly from within the map. They drop a marker on the map and provide some location details. After submit the location proposal will be "pending" and wait for your review approval to get published.

[Demo](https://www.open-user-map.com/demo/)

The map is based on [Leaflet JS](https://leafletjs.com/) and offers you many free map styles. So you do not need an API Key, Access Token or any other external registration. There are no API request limits. 

Adding locations (backend and frontend) is as simple as dropping a location marker on a map. You can search for addresses worldwide to quickly find the right spots. Use the Gutenberg Block to integrate your map or place the shortcode anywhere on your site. Close by locations will group together in clusters. This is optional.

**FUN feature:**
Let your visitors upload sound to their locations. After your approval audio players will show up. 🎵

=== Your visitors can add locations directly inside the map (frontend): ===
Just by clicking a "+"-Button a form will popup to let them enter location details the same comfortable way you do it in the backend. After submit the location proposal will be "pending" and wait for your review approval to get published.

https://www.youtube.com/watch?v=kvIBY48yNgA

=== List of free Features: ===
- frontend adding
- Admin approval for pending locations
- based on Leaflet
- no API Keys
- multiple map styles
- multiple marker styles
- locations with images & audio (NEW!)
- Shortcode with optional attributes
- Gutenberg Block
- marker clustering
- fullscreen option
- custom "Thank you"-message

=== 🚀 PRO features: ===
- user gets notified by email after their location has been approved (optional)
- restrict "Add location" feature to registered users only (optional)
- "auto-publish" for registered users (optional)
- add "Add location" feature to WordPress user registration form (optional)
- customize max. filesize for image/audio uploads (default: 10MB)
- use your own custom marker icon
- add a button that relocates the map to the users current location (optional)

=== A possible use case: ===
You want to build a map service where your visitors can add locations on their own. This could be a travel blog or a something like our [map with 500+ kite and windsurfing spots worldwide](https://surfspots.locations-and-areas.com).

=== Another use case: ===
Offer your audience a soundmap. The page visitors can not only upload text and images to their locations but audio as well! This way e.g urban (or remote) areas can be discovered by its specific soundscape. 

**The possibilities are endless. We are very curious about what you are building with the help of our plugin. Please don't hesitate to let us know or ask for feature requests in the support forum. As this plugin is under constant development we are keen to know what are the features that you need? Contact us!**

== Thanks: ==
neophytexx, dbark9, bergblume, angie77, stom1, opnavisuals and many more for your feature requests that turned into actual functionality.

== Installation ==
From your WordPress dashboard

1. Visit Plugins > Add New
2. Search for “Open User Map”
3. Install and activate Open User Map from your Plugins page
4. Click on the new menu item “Open User Map” and create your first location!
5. Use the Gutenberg Block "Open User Map" (category "Widgets") or just use the shortcode `[open-user-map]` to show the map on your site.

== Frequently Asked Questions ==
= Do I need an API Key or some external registration? =
No, the plugin is based on Leaflet.js and offers you free map styles that don’t need any kind of registration.

= How to integrate the map? =
Use the Gutenberg Block "Open User Map" or just place the shortcode `[open-user-map]` anywhere in your content or integrate it within your theme template with PHP:

`echo do_shortcode("[open-user-map]")`

you can also override the initial map focus with shortcode attributes:

`[open-user-map lat="51.50665732176545" long="-0.12752251529432854" zoom="13"]`

= Can I set the initial map position individualy? =
If you want to override the initial map focus (settings) just use the shortcode with attributes:

`[open-user-map lat="51.50665732176545" long="-0.12752251529432854" zoom="13"]`

= Do I need GPS coordinates? =
No. Add a new location simply by droping a marker on the map. You can search for addresses as well. If you want to use GPS coordinates though, there is an option for that.

= Can I use Gutenberg? =
Yes! You will find the "Open User Map"-Block under widgets.

= Can I use marker clustering? =
Yes! This is enabled by default. You can disable it in the settings.

= Can I go fullscreen? =
Yes! There is a fullscreen control button on the top left of the map. You can disable it in the settings.

= Can I use custom styles? =
Yes, we encourage you to do so. This plugin is supposed to be developer friendly. Feel free to override the .open-user-map class in css to create your own awesome design.

= Can my users upload audio files? =
Yes! This is a new fun feature. Your visitors can upload mp3 files and after your approval little audio players will be attached to the locations. The world needs soundmaps!

= Is there a max. filesize for image/audio uploads? =
Yes, per default it is 10MB. You customize that with the PRO version. Be aware that that you may need to increase **upload_max_filesize** and **post_max_size** on your server accordingly as they set the general limit for uploading files.

= Can I disable specific form fields? =
Yes, it is legit to just hide them via css. Just set "display: none" for the form fields you don't need.

= I want to submit a feature request. =
Please do so! You can use the support forum to let us know about your ideas helping to make this plugin better. 

== Screenshots ==
1. Your map in the frontend
2. Show detail information on every location
3. Maybe try a different map style
4. ...or another one
5. Let your visitors add locations
6. The frontend popup form
7. The users Locations will be pending and wait for your approval
8. Use Marker clustering for locations that are close to each other
9. Edit Screen for Locations
10. Settings Screen
11. Settings Screen
12. Settings Screen
13. Integrate the map with Gutenberg Block Editor
14. X-mas Feature: visitors can upload audio files

== Changelog ==

= 1.2.4 =
* Bugfix: enabling current user location

= 1.2.3 =
* Bugfix: UI settings page

= 1.2.2 =
* PRO: use your own custom marker icon
* PRO: add a button that relocates the map to the users current location (optional)

= 1.2.1 =
* wording

= 1.2.0 =
* major update provides access to PRO version
* better code structure
* limit max. filesize for image/audio uploads to 10MB
* PRO: user email notification after approval (optional)
* PRO: customize max. filesize for image/audio uploads
* PRO: auto-publish for registered users (optional)
* PRO: restrict "Add location" feature to registered users only (optional)
* PRO: add "Add location" feature to WordPress registration (optional)

= 1.1.10 =
* bugfix: dashicons

= 1.1.9 =
* FUN FEATURE: let your visitors upload audio to locations (xmas feature request)
* better frontend form
* code optimization

= 1.1.8 =
* new feature: use shortcode attributes to set initial map focus

= 1.1.7 =
* bugfix: escaping quotes

= 1.1.6 =
* escaping single quotes from HTML input

= 1.1.5 =
* better initial map position when adding new locations
* adding plugin contributers (thanks!)

= 1.1.4 =
* bugfix: fullscreen on ios
* better initial map position when adding another location
* better responsive styles for small screens

= 1.1.3 =
* style fixes

= 1.1.2 =
* style fixes

= 1.1.1 =
* better styling for overlay

= 1.1.0 =
* Add Fullscreen control
* Settings: custom "Thank you"-message
* better opt-in screen

= 1.0.0 =
* basic free features
* media assets & readme