document.addEventListener('DOMContentLoaded', function(e) {
  
  // Event: "Add Location"-Form send
  jQuery('#oum_add_location').submit(function(event) {

    event.preventDefault();
    let formData = new FormData(this);

    formData.append('action','oum_add_location_from_frontend');

    jQuery.ajax({
      type: 'POST',
      url: oum_ajax.ajaxurl,
      cache: false,
      contentType: false,
      processData: false,
      data: formData,
      success: function (response, textStatus, XMLHttpRequest) {
        if(response.success == false) {
          oumShowError(response.data);
        }
        if(response.success == true) {
          jQuery('#oum_add_location').trigger('reset');
          oumShowThankYou();
        }
      },
      error: function (XMLHttpRequest, textStatus, errorThrown) { 
        console.log(errorThrown);
      }
    });
  });

  // Event: "Add another location" click
  jQuery('#oum_add_another_location').on('click', function() {
    jQuery('#oum_add_location').show();
    jQuery('#oum_add_location_error').hide();
    jQuery('#oum_add_location_thankyou').hide();
  });

  function oumShowThankYou() {
    jQuery('#oum_add_location').hide();
    jQuery('#oum_add_location_error').hide();
    jQuery('#oum_add_location_thankyou').show();
  }

  function oumShowError(errors) {
    const errorWrapEl = jQuery('#oum_add_location_error');
    errorWrapEl.html('');
    errors.forEach(error => {
      errorWrapEl.append(error.message + '<br>');
    });
    errorWrapEl.show();
  }
});