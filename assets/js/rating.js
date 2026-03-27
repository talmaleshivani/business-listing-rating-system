$(function () {

  let score = 0;
  const modal = new bootstrap.Modal('#ratingModal');

  $('#userRating').raty({
    half: true,
    click: r => score = r
  });

  $(document).on('click', '.rateBtn', function () {
    $('#ratingForm')[0].reset();
    score = 0;
    $('#userRating').raty('score', 0);
    $('[name=business_id]').val($(this).data('id'));
    modal.show();
  });

  $('#ratingForm').submit(function (e) {
    e.preventDefault();
    if (!score) return alert('Please select rating');

    $.post('ajax/rating.php',
      $(this).serialize() + '&rating=' + score,
      () => {
        modal.hide();
        $('#businessTable').load('ajax/business.php?action=fetch', () => {
          $('.avg-rating').raty({ readOnly: true, half: true });
        });
      }
    );
  });

});