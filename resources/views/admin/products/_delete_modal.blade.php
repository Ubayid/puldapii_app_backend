<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-trash-alt text-danger mr-2"></i> Konfirmasi Hapus
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="d-flex align-items-start">
          <div class="mr-3">
            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                 style="width:42px;height:42px;">
              <i class="fas fa-exclamation-triangle"></i>
            </div>
          </div>
          <div>
            <div class="font-weight-bold mb-1">Yakin mau hapus produk ini?</div>
            <div class="text-muted">
              Produk: <span class="font-weight-bold" id="deleteProductName">-</span><br>
              Tindakan ini tidak bisa dibatalkan.
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fas fa-times mr-1"></i> Batal
        </button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
          <i class="fas fa-trash mr-1"></i> Hapus
        </button>
      </div>

    </div>
  </div>
</div>

{{-- Script Modal Delete (AdminLTE/Bootstrap + jQuery) --}}
@section('js')
@parent
<script>
  // Support kalau partial ini di-include di banyak halaman
  window.__deleteModalState = window.__deleteModalState || { currentId: null };

  $(document).on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    const name = $(this).data('name') || '-';

    window.__deleteModalState.currentId = id;
    $('#deleteProductName').text(name);
    $('#deleteModal').modal('show');
  });

  $('#confirmDeleteBtn').on('click', function () {
    const id = window.__deleteModalState.currentId;
    if (!id) return;

    const form = document.getElementById('deleteForm-' + id);
    if (form) form.submit();
  });

  $('#deleteModal').on('hidden.bs.modal', function () {
    window.__deleteModalState.currentId = null;
    $('#deleteProductName').text('-');
  });
</script>
@endsection