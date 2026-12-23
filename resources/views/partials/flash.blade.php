@if (session('status') || session('error'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 7000)" x-show="show"
         x-transition:leave="transition duration-500 ease-weighted"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-x-0 top-24 z-30 flex justify-center px-4" role="status">
        <p class="body-5 flex max-w-xl items-center gap-2 rounded-xl border bg-ink-700 px-3 py-2 {{ session('error') ? 'border-red-400' : 'border-brand-500/60' }}">
            <i class="ph {{ session('error') ? 'ph-warning-circle text-red-300' : 'ph-check-circle text-brand-400' }} shrink-0 text-xl" aria-hidden="true"></i>
            {{ session('error') ?? session('status') }}
        </p>
    </div>
@endif