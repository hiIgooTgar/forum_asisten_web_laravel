<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered px-3" role="document"
        style="max-width: 520px; width: 100%; margin: 0 auto;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 6px; overflow: hidden; background: #ffffff;">

            <div class="modal-body text-center px-4 py-5 px-sm-5">
                <div id="confirmModalIconWrapper"
                    class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle"
                    style="width: 88px; height: 88px; background-color: #fef3c7; color: #d97706; box-shadow: 0 12px 24px -6px rgba(217, 119, 6, 0.25); transition: all 0.3s ease;">
                    <i id="confirmModalIcon" class="fa fa-exclamation-triangle fa-3x"></i>
                </div>

                <h3 class="font-weight-bold mb-2" id="confirmModalTitle"
                    style="color: #0f172a; font-size: 1.4rem; letter-spacing: -0.02em;">
                    Apakah Anda Yakin?
                </h3>
                <p class="text-muted mb-4 mx-auto" id="confirmModalText"
                    style="font-size: 0.95rem; line-height: 1.6; color: #64748b; max-width: 400px;">
                    Data yang dihapus tidak dapat dikembalikan!
                </p>

                <div class="d-flex flex-column-reverse flex-sm-row justify-content-center align-items-center"
                    style="gap: 12px;">
                    <button type="button" class="btn btn-light w-100 w-sm-auto px-4 py-2-5 font-weight-bold"
                        data-dismiss="modal"
                        style="border-radius: 3px; min-width: 140px; color: #475569; background-color: #f1f5f9; border: none; font-size: 0.95rem;">
                        Batal
                    </button>
                    <button type="button" id="confirmModalSubmitBtn"
                        class="btn btn-danger w-100 w-sm-auto px-4 py-2-5 font-weight-bold shadow-sm"
                        style="border-radius: 3px; min-width: 140px; font-size: 0.95rem;">
                        Ya, Hapus!
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function showConfirmModal(options = {}) {
            const title = options.title || 'Apakah Anda Yakin?';
            const text = options.text || 'Data yang dihapus tidak dapat dikembalikan!';
            const confirmText = options.confirmText || 'Ya, Hapus!';
            const confirmBtnClass = options.confirmBtnClass || 'btn-danger';
            const iconClass = options.iconClass || 'fa-exclamation-triangle';
            const iconBgColor = options.iconBgColor || '#fef3c7';
            const iconColor = options.iconColor || '#d97706';
            const actionUrl = options.actionUrl || null;
            const method = options.method || 'POST';

            $('#confirmModalTitle').text(title);
            $('#confirmModalText').text(text);
            $('#confirmModalSubmitBtn')
                .text(confirmText)
                .attr('class', 'btn w-100 w-sm-auto px-4 py-2-5 font-weight-bold shadow-sm ' + confirmBtnClass);

            $('#confirmModalIcon').attr('class', 'fa ' + iconClass + ' fa-3x');
            $('#confirmModalIconWrapper').css({
                'background-color': iconBgColor,
                'color': iconColor,
                'box-shadow': '0 12px 24px -6px ' + iconColor + '40'
            });

            $('#confirmModalSubmitBtn').off('click').on('click', function() {
                if (typeof options.onConfirm === 'function') {
                    $('#confirmModal').modal('hide');
                    options.onConfirm();
                    return;
                }

                if (actionUrl) {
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

                    $('#confirmModal').modal('hide');
                    dynamicForm.submit();
                } else {
                    $('#confirmModal').modal('hide');
                }
            });

            $('#confirmModal').modal('show');
        }
    </script>
@endpush
