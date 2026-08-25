@if (session('success') || session('error') || (isset($errors) && $errors->any() && count($errors->all()) > 0))
    <div id="toast-container" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => {
        show = false;
        setTimeout(() => $el.remove(), 500);
    }, 6000)" class="position-fixed"
        style="top: 20px; right: 20px; z-index: 9999; width: calc(100% - 40px); max-width: 380px; transition: all 0.5s ease-in-out;">

        <div class="shadow-lg text-white overflow-hidden"
            style="border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); background-color: @if (session('success')) #059669 @else #e11d48 @endif;">

            <div class="p-3 d-flex align-items-start justify-content-between" style="gap: 12px;">
                <div class="d-flex align-items-start" style="gap: 10px; width: 100%;">

                    <div class="flex-shrink-0 mt-1">
                        @if (session('success'))
                            <svg style="width: 20px; height: 20px; fill: none; stroke: currentColor;"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @else
                            <svg style="width: 20px; height: 20px; fill: none; stroke: currentColor;"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @endif
                    </div>

                    <div style="font-size: 13.5px; line-height: 1.5; font-weight: 500;" class="w-100 pr-2">
                        @if (session('success'))
                            {{ session('success') }}
                        @elseif (session('error'))
                            {{ session('error') }}
                        @elseif (isset($errors) && count($errors->all()) > 0)
                            @if ($errors->count() === 1)
                                {{ $errors->first() }}
                            @else
                                <ul class="mb-0 pl-3 mt-1" style="list-style-type: disc;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endif
                    </div>
                </div>

                <button type="button"
                    @click="show = false; setTimeout(() => $el.closest('#toast-container').remove(), 500)"
                    onclick="this.closest('#toast-container').remove()"
                    class="border-0 bg-transparent text-white p-0 flex-shrink-0 cursor-pointer"
                    style="opacity: 0.75; outline: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.75'">
                    <svg style="width: 16px; height: 16px; fill: none; stroke: currentColor;" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="w-100" style="height: 4px; background-color: rgba(0, 0, 0, 0.2); overflow: hidden;">
                <div id="toast-progress-bar"
                    style="height: 100%; background-color: rgba(255, 255, 255, 0.85); width: 100%; animation: toastCountdown 6s linear forwards;">
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes toastCountdown {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        @media (max-width: 576px) {
            #toast-container {
                top: 15px !important;
                right: 15px !important;
                left: 15px !important;
                width: calc(100% - 30px) !important;
                max-width: 100% !important;
            }
        }
    </style>

    <script>
        setTimeout(function() {
            var toast = document.getElementById('toast-container');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-10px)';
                setTimeout(function() {
                    if (toast) toast.remove();
                }, 500);
            }
        }, 6000);
    </script>
@endif
