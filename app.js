$(function(){
  $('#regForm').on('submit', function(e){
    // basic client-side validation
    var name = $.trim($('[name="fullname"]').val());
    var email = $.trim($('[name="email"]').val());
    if(!name || !email){
      e.preventDefault();
      $('#formMsg').text('Please fill required fields: name and email.');
      return;
    }
    // If you prefer AJAX submission (uncomment below and comment default form submit)
    /*
    e.preventDefault();
    var $form = $(this);
    $.post($form.attr('action'), $form.serialize(), function(html){
      // server returns HTML of result; show it in a new window or replace page
      $('body').html(html);
    }).fail(function(){
      $('#formMsg').text('Submission failed — try again later.');
    });
    */
  });
});
