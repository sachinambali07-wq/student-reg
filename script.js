$(function () {
  const $form = $('#regForm'), $error = $('#error'), $btn = $form.find('[type=submit]');

  $form.on('submit', function (e) {
    e.preventDefault();
    $error.text('');
    $form.find('.invalid').removeClass('invalid');

    const $bad = $form.find(':invalid').not('fieldset');
    if ($bad.length) {
      $bad.addClass('invalid').first().trigger('focus');
      $error.text('Fill in or correct the highlighted fields.');
      return;
    }

    $btn.prop('disabled', true);
    $.post('submit.php', $form.serialize(), null, 'json')
      .done(function (res) {
        const $table = $('#result table').empty();
        $.each(res.data, function (label, value) {
          // .text() prevents user input from running as HTML
          $table.append($('<tr>').append($('<th>').text(label), $('<td>').text(value)));
        });
        $form.hide();
        $('#result').prop('hidden', false);
      })
      .fail(function (xhr) {
        const errors = xhr.responseJSON && xhr.responseJSON.errors;
        $error.text(errors ? errors.join(' ') : 'Could not reach the server. Try again.');
      })
      .always(function () { $btn.prop('disabled', false); });
  });

  $('#print').on('click', () => window.print());
  $('#again').on('click', function () {
    $form[0].reset();
    $('#result').prop('hidden', true);
    $form.show();
  });
});
