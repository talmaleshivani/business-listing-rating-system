$(function () {

  const modal = new bootstrap.Modal('#businessModal');

  function loadTable() {
    $('#businessTable').load('ajax/business.php?action=fetch', function () {
      $('.avg-rating').raty({ readOnly: true, half: true });
    });
  }

  loadTable();

  $('#addBusiness').click(() => {
    $('#businessForm')[0].reset();
    $('[name=id]').val('');
    modal.show();
  });

  $(document).on('click', '.editBtn', function () {
    const b = $(this).data('json');
    Object.keys(b).forEach(k => $(`[name=${k}]`).val(b[k]));
    modal.show();
  });

  $('#businessForm').submit(function (e) {
    e.preventDefault();
    $.post('ajax/business.php',
      $(this).serialize() + '&action=save',
      () => {
        modal.hide();
        loadTable();
      }
    );
  });

  $(document).on('click', '.deleteBtn', function () {
    if (!confirm('Delete business?')) return;

    $.post('ajax/business.php', {
      action: 'delete',
      id: $(this).data('id')
    }, loadTable);
  });

});