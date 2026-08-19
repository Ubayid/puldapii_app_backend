<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h5 class="modal-title" id="deleteModalLabel">
          <i class="fas fa-trash mr-2"></i> Konfirmasi Hapus
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        Yakin ingin menghapus institution
        <strong id="deleteName">-</strong>?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
          Batal
        </button>

        <button type="button" class="btn btn-danger btn-sm" id="btnConfirmDelete">
          <i class="fas fa-trash mr-1"></i> Hapus
        </button>
      </div>
    </div>
  </div>
</div>