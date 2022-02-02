document.addEventListener('DOMContentLoaded', function(e) {

  function iOS() {
    return [
        'iPad Simulator',
        'iPhone Simulator',
        'iPod Simulator',
        'iPad',
        'iPhone',
        'iPod'
      ].includes(navigator.platform)
      // iPad on iOS 13 detection
      ||
      (navigator.userAgent.includes("Mac") && "ontouchend" in document)
  }

  const enableFullscreen = (!iOS() && !oum_disable_fullscreen) ? true : false;
  const enableCurrentLocation = oum_enable_currentlocation ? true : false;

  const map = L.map(map_el, {
    gestureHandling: true,
    fullscreenControl: enableFullscreen,
    fullscreenControlOptions: {
      position: 'topleft',
      fullscreenElement: document.getElementById('add-location-overlay').parentNode
    }
  });
  const mapWidth = document.getElementById(map_el).offsetWidth;
  const zoomOffset = 1.5;

  // Render map
  (function() {
    //adjust zoom relative to map width 570
    let mapZoom = mapWidth / 570 + start_zoom - zoomOffset;
    mapZoom = mapZoom > 20 ? 20 : mapZoom < 0 ? 0 : mapZoom

    // Center map
    map.setView([start_lat, start_lng], start_zoom);

    // Set map style
    if (mapStyle == 'Custom1') {
      L.tileLayer('http://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}.png').addTo(map);
      L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
        tileSize: 512,
        zoomOffset: -1
      }).addTo(map);
    } else if (mapStyle == 'Custom2') {
      L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}.png').addTo(map);
      L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
        tileSize: 512,
        zoomOffset: -1
      }).addTo(map);
    } else if (mapStyle == 'Custom3') {
      L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}.png').addTo(map);
      L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
        tileSize: 512,
        zoomOffset: -1
      }).addTo(map);
    } else {
      // Default
      L.tileLayer.provider(mapStyle).addTo(map);
    }

    // Render locations
    let markers;
    if (oum_disable_cluster) {
      markers = L.layerGroup();
    } else {
      markers = L.markerClusterGroup({
        showCoverageOnHover: false,
        removeOutsideVisibleBounds: false,
        maxClusterRadius: 40
      });
    }

    for (let i = 0; i < locations.length; i++) {
      let marker = L.marker(
        [
          locations[i].lat,
          locations[i].lng
        ], {
          icon: L.icon({
            iconUrl: locations[i].icon,
            iconSize: [26, 41],
            iconAnchor: [13, 41],
            popupAnchor: [0, -25],
            shadowUrl: marker_shadow_url,
            shadowSize: [41, 41],
            shadowAnchor: [13, 41]
          })
        }
      );
      marker.bindPopup(locations[i].content);
      markers.addLayer(marker);
    }

    map.addLayer(markers);

    // Add control: get current location
    if (enableCurrentLocation) {
      L.control.locate({
        flyTo: true,
        initialZoomLevel: 12,
        drawCircle: false,
        drawMarker: false
      }).addTo(map);
    }

  })();

  // Event: "Add location" Button click
  if (document.getElementById('open-add-location-overlay') != null) {
    //init map
    const map2 = L.map('mapGetLocation', {
      gestureHandling: true
    });

    // Activate Map inside overlay
    (function() {

      let markerIsVisible = false;

      // Set map style
      if (mapStyle == 'Custom1') {
        L.tileLayer('http://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}.png').addTo(map2);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
          tileSize: 512,
          zoomOffset: -1
        }).addTo(map2);
      } else if (mapStyle == 'Custom2') {
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}.png').addTo(map2);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
          tileSize: 512,
          zoomOffset: -1
        }).addTo(map2);
      } else if (mapStyle == 'Custom3') {
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}.png').addTo(map2);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
          tileSize: 512,
          zoomOffset: -1
        }).addTo(map2);
      } else {
        // Default
        L.tileLayer.provider(mapStyle).addTo(map2);
      }

      const search = new GeoSearch.GeoSearchControl({
        style: 'bar',
        showMarker: false,
        provider: new GeoSearch.OpenStreetMapProvider(),
      });
      map2.addControl(search);

      // Add control: get current location
      if (enableCurrentLocation) {
        L.control.locate({
          flyTo: true,
          initialZoomLevel: 12,
          drawCircle: false,
          drawMarker: false
        }).addTo(map2);
      }

      //define marker

      // Marker Icon
      let markerIcon = L.icon({
        iconUrl: marker_icon_url,
        iconSize: [26, 41],
        iconAnchor: [13, 41],
        popupAnchor: [0, -25],
        shadowUrl: marker_shadow_url,
        shadowSize: [41, 41],
        shadowAnchor: [13, 41]
      });

      let locationMarker = L.marker([0, 0], {
        icon: markerIcon
      }, {
        'draggable': true
      });

      //initial map view
      map2.setView([start_lat, start_lng], start_zoom);

      //Event: click on map to set marker OR location found
      map2.on('click locationfound', function(e) {
        let coords = e.latlng;

        locationMarker.setLatLng(coords);

        if (!markerIsVisible) {
          locationMarker.addTo(map2);
          markerIsVisible = true;
        }

        setLocationLatLng(coords);
      });

      //Event: geosearch success
      map2.on('geosearch/showlocation', function(e) {
        let coords = e.marker._latlng;
        let label = e.location.label;

        locationMarker.setLatLng(coords);

        if (!markerIsVisible) {
          locationMarker.addTo(map2);
          markerIsVisible = true;
        }

        setLocationLatLng(coords);
        setAddress(label);
      });

      //Event: drag marker
      locationMarker.on('dragend', function(e) {
        setLocationLatLng(e.target.getLatLng());
      });

      //set lat & lng input fields
      function setLocationLatLng(markerLatLng) {
        console.log(markerLatLng);

        jQuery('#oum_location_lat').val(markerLatLng.lat);
        jQuery('#oum_location_lng').val(markerLatLng.lng);
      }

      //set address field
      function setAddress(label) {
        console.log(label);

        jQuery('#oum_location_address').val(label);
      }

    })();

    document.getElementById('open-add-location-overlay').addEventListener('click', function(event) {

      // show overlay
      document.getElementById('add-location-overlay').classList.add('active');

      //reposition map
      setTimeout(function() {
        map2.invalidateSize();
        map2.setView([start_lat, start_lng], start_zoom);
      }, 0);
    });

    // Event: notify on publish change
    if (document.getElementById('oum_location_notification') != null) {
      document.getElementById('oum_location_notification').addEventListener('change', function(event) {
        if (this.checked) {
          document.getElementById('oum_author').classList.add('active');
        } else {
          document.getElementById('oum_author').classList.remove('active');
        }
      });
    }

    // Event: close "Add location" overlay
    if (document.getElementById('close-add-location-overlay') != null) {
      document.getElementById('close-add-location-overlay').addEventListener('click', function(event) {
        document.getElementById('add-location-overlay').classList.remove('active');
      });
    }

    // Event: add another location
    document.getElementById('oum_add_another_location').addEventListener('click', function() {
      document.getElementById('oum_add_location').style.display = 'block';
      document.getElementById('oum_add_location_error').style.display = 'none';
      document.getElementById('oum_add_location_thankyou').style.display = 'none';

      //reposition map
      setTimeout(function() {
        map2.invalidateSize();
        map2.setView([start_lat, start_lng], start_zoom);
      }, 0);

      //reset media previews
      if(document.getElementById('oum_location_image')) {
        document.getElementById('oum_location_image').nextElementSibling.textContent = '';
      }

      if(document.getElementById('oum_location_audio')) {
        document.getElementById('oum_location_audio').nextElementSibling.textContent = '';
      }
    });

    if(document.getElementById('oum_location_image')) {
      document.getElementById('oum_location_image').addEventListener('change', updatePreview);
    }

    if(document.getElementById('oum_location_audio')) {
      document.getElementById('oum_location_audio').addEventListener('change', updatePreview)
    }

    function updatePreview() {
      this.nextElementSibling.textContent = this.files[0].name;
    }
  }

});
