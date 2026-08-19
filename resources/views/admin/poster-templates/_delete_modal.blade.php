<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h5 class="modal-title" id="deleteModalLabel">
          <i class="fas fa-trash mr-2"></i> Hapus Template Poster
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        Yakin ingin menghapus template poster
        <strong id="deleteName">ini</strong>?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          Batal
        </button>

        <button type="button" class="btn btn-danger" id="confirmDelete">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>
</div>

@push('js')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let selectedId = null;

    document.querySelectorAll('.btn-delete').forEach(function (button) {
      button.addEventListener('click', function () {
        selectedId = this.dataset.id;

        const name = this.dataset.name || 'ini';
        document.getElementById('deleteName').textContent = name;

        $('#deleteModal').modal('show');
      });
    });

    document.getElementById('confirmDelete').addEventListener('click', function () {
      if (selectedId) {
        document.getElementById('deleteForm-' + selectedId).submit();
      }
    });
  });
</script>
@endpush