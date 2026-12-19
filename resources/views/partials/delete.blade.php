<form action="{{ $action }}" method="POST" class="d-inline form-delete" data-confirm="{{ $confirm ?? 'Yakin ingin menghapus data ini?' }}">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
</form>
