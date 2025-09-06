$(document).ready(function(){
  // trigger file input click
  $('#text_input_span_id, #text_input_id').on('click', function () {
    $("#file_input_id").trigger('click');
  });

  // show selected file name in text input
  $("#file_input_id").on('change', function () {
    const fileName = this.files.length > 0 ? this.files[0].name : '';
    $('#text_input_id').val(fileName);
  });
});