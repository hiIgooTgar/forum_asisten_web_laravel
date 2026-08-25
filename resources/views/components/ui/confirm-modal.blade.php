<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-body text-center p-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                    style="width: 72px; height: 72px; background-color: #fef3c7; color: #d97706;">
                    <i class="fa fa-exclamation-triangle fa-2x"></i>
                </div>

                <h4 class="font-weight-bold mb-2" id="confirmModalTitle" style="color: #1e293b;">Apakah Anda Yakin?</h4>
                <p class="text-muted mb-4" id="confirmModalText" style="font-size: 14px; line-height: 1.5;">
                    Data yang dihapus tidak dapat dikembalikan!
                </p>

                <div class="d-flex justify-content-center gap-2" style="gap: 12px;">
                    <button type="button" class="btn btn-secondary px-4 py-2 font-weight-bold" data-dismiss="modal"
                        style="border-radius: 8px;">
                        Batal
                    </button>
                    <button type="button" id="confirmModalSubmitBtn" class="btn btn-danger px-4 py-2 font-weight-bold"
                        style="border-radius: 8px;">
                        Ya, Hapus!
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function showConfirmModal(options) {
            const title = options.title || 'Apakah Anda Yakin?';
            const text = options.text || 'Data yang dihapus tidak dapat dikembalikan!';
            const actionUrl = options.actionUrl;
            const method = options.method || 'POST';

            $('#confirmModalTitle').text(title);
            $('#confirmModalText').text(text);

            $('#confirmModalSubmitBtn').off('click').on('click', function() {
                let dynamicForm = $('#dynamicConfirmForm');
                if (dynamicForm.length === 0) {
                    dynamicForm = $('<form>', {
                        id: 'dynamicConfirmForm',
                        method: 'POST',
                        style: 'display:none;'
                    }).appendTo('body');
                } else {
                    dynamicForm.empty();
                }

                dynamicForm.attr('action', actionUrl);

                $('<input>').attr({
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }).appendTo(dynamicForm);

                if (method.toUpperCase() !== 'POST') {
                    $('<input>').attr({
                        type: 'hidden',
                        name: '_method',
                        value: method.toUpperCase()
                    }).appendTo(dynamicForm);
                }

                dynamicForm.submit();
            });

            $('#confirmModal').modal('show');
        }
    </script>
@endpush
