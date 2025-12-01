$(document).ready(function() {

  $('#date-input').datepicker({
    language: 'ja'
  }).on('change', function(e) {
    $(this).datepicker('hide');
  });

  let csrf = $('input[name=_csrfToken]').val();

  $('#center-select').change(function(e) {
    let centerId  = $(this).val();

    $.ajax({
      type: 'POST',
      datatype: 'JSON',
      url: BASE_URL + 'mobile/tana/locationsSelect',
      data: {
        center_id: centerId
      },
      beforeSend: function (xhr) {
        xhr.setRequestHeader('X-CSRF-Token', csrf);
      },
      success: function(html, status, xhr) {
        $('div#location-select-div').replaceWith(html);
        $('#location-select').trigger('change')
      },
      error: function(XMLHttpRequest, textStatus, errorThrown)
      {
        alert('Error : ' + errorThrown + "\n" +
          XMLHttpRequest.status + "\n" +
          XMLHttpRequest.statusText + "\n" +
          textStatus );
      }
    })
  });

  $(document).on('change', '#date-input, #location-select', function() {
    let centerId = $('#center-select').val();
    let locationCd = $('#location-select').val();
    let date = $('#date-input').val();

    $.ajax({
      type: 'POST',
      datatype: 'JSON',
      url: BASE_URL + 'mobile/tana/check-created.json',
      data: {
        'center_id': centerId,
        'location_cd': locationCd,
        'date': date
      },
      // contentType: 'application/json',
      beforeSend: function (xhr) {
        xhr.setRequestHeader('X-CSRF-Token', csrf);
      },
      success: function(json_data) {
        $('input[type=submit]').prop('disabled', json_data.isCreated || false);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown)
      {
        alert('Error : ' + errorThrown + "\n" +
          XMLHttpRequest.status + "\n" +
          XMLHttpRequest.statusText + "\n" +
          textStatus );
      }
    })
  });

  $('#date-input').trigger('change');
});