$(function() {
  $('#staff-kbn').change(function() {
    if ($(this).val() === '300') {
      $('#vendor-cd-div').show();
      $('#vendor-cd').prop('disabled', false);
    } else {
      $('#vendor-cd-div').hide();
      $('#vendor-cd').prop('disabled', true);
    }
  }).trigger('change')
});