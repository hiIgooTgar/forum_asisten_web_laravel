@if (session('success') || session('error') || $errors->any())
<div id="toast-container"
    x-data="{ show: true }"
    x-show="show"
    x-init="setTimeout(() => { show = false; document.getElementById('toast-container')?.remove(); }, 6000)"
    class="fixed top-5 right-5 z-[9999] max-w-sm w-full rounded-md shadow-2xl text-white transition-all duration-500 border border-white/20 backdrop-blur-md overflow-hidden
    @if(session('success')) bg-emerald-600 @else bg-rose-600 @endif">

    <div class="p-4 flex items-start justify-between gap-3">
        <div class="flex items-start gap-2.5">
            @if (session('success'))
            <svg class="w-5 h-5 text-white shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            @else
            <svg class="w-5 h-5 text-white shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            @endif

            <div class="text-xs sm:text-sm font-medium leading-relaxed">
                @if (session('success'))
                {{ session('success') }}
                @elseif (session('error'))
                {{ session('error') }}
                @elseif ($errors->any())
                @if ($errors->count() === 1)
                {{ $errors->first() }}
                @else
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @endif
                @endif
            </div>
        </div>

        <button type="button"
            @click="show = false"
            onclick="this.closest('#toast-container').remove()"
            class="text-white/70 hover:text-white p-1 rounded-lg transition-colors shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="w-full bg-black/20 h-1 overflow-hidden">
        <div id="toast-progress-bar" class="bg-white/80 h-full w-full"></div>
    </div>
</div>

<style>
    #toast-progress-bar {
        animation: toastCountdown 6s linear forwards;
    }

    @keyframes toastCountdown {
        from {
            width: 100%;
        }

        to {
            width: 0%;
        }
    }
</style>

<script>
    setTimeout(function() {
        var toast = document.getElementById('toast-container');
        if (toast) {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.5s ease';
            setTimeout(function() {
                toast.remove();
            }, 500);
        }
    }, 6000);
</script>
@endif
