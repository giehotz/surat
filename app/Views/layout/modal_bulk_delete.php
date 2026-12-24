<!-- Modal Konfirmasi Hapus Massal -->
<div class="modal modal-blur fade" id="modal-bulk-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="ti ti-alert-triangle me-2"></i>Konfirmasi Hapus Massal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger mb-3" role="alert">
                    <div class="d-flex">
                        <div>
                            <i class="ti ti-trash icon alert-icon"></i>
                        </div>
                        <div>
                            <h4 class="alert-title">Tindakan Permanen</h4>
                            <div class="text-secondary">
                                Anda akan menghapus <strong id="bulk-delete-count">0</strong> <?= esc($entityLabel ?? 'data') ?> yang dipilih beserta berkas lampiran lokalnya (jika ada).
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    Data yang sudah dihapus <strong>tidak dapat dipulihkan kembali</strong>. Apakah Anda yakin ingin melanjutkan?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btn-confirm-bulk-delete" class="btn btn-danger">
                    <i class="ti ti-trash me-1.5"></i>Ya, Hapus Data
                </button>
            </div>
        </div>
    </div>
</div>
