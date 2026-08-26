<div class="modal fade" id="warningModal" tabindex="-1" role="dialog" aria-labelledby="warningModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-body text-center p-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                    style="width: 72px; height: 72px; background-color: #fee2e2; color: #dc2626;">
                    <i class="fa fa-exclamation-circle fa-2x"></i>
                </div>

                <h4 class="font-weight-bold mb-2" id="warningModalTitle" style="color: #1e293b;">Peringatan</h4>
                <p class="text-muted mb-4" id="warningModalText" style="font-size: 14px; line-height: 1.5;">
                    Pesan peringatan akan muncul di sini.
                </p>

                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-danger px-4 py-2 font-weight-bold" data-dismiss="modal"
                        style="border-radius: 8px;">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function showWarningModal(options) {
            const title = options.title || 'Peringatan!';
            const text = options.text || 'Terjadi kesalahan, silakan periksa kembali inputan Anda.';

            $('#warningModalTitle').text(title);
            $('#warningModalText').text(text);
            $('#warningModal').modal('show');
        }
    </script>
@endpush
