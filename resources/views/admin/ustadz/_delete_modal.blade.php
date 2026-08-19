{{-- resources/views/admin/ustadz/_delete_modal.blade.php --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-trash mr-2"></i> Konfirmasi Hapus
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        Yakin hapus <b id="deleteName">data ini</b>?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" id="btnConfirmDelete">
          <i class="fas fa-trash mr-1"></i> Hapus
        </button>
      </div>
    </div>
  </div>
</div>

@push('js')
<script>
  (function () {
    let activeFormId = null;

    $(document).on('click', '.btn-delete', function () {
      const id = $(this).data('id');
      const name = $(this).data('name') || 'data ini';

      activeFormId = 'deleteForm-' + id;
      $('#deleteName').text(name);
      $('#deleteModal').modal('show');
    });

    $('#btnConfirmDelete').on('click', function () {
      if (!activeFormId) return;
      const form = document.getElementById(activeFormId);
      if (form) form.submit();
    });
  })();
</script>
@endpush
