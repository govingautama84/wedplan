@if(session('success') || session('status') || $errors->any())
    <div id="wedplan-toast" class="fixed bottom-5 right-5 z-[100] max-w-md space-y-2 transition-all duration-300 no-print">
        @if(session('success') || session('status'))
            <div class="flex items-start gap-3 rounded-2xl border border-[#BCE0CA] bg-[#E5F2EA] px-4 py-3 text-sm text-[#1E633D] shadow-lg">
                <i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0"></i>
                <div class="flex-1 font-medium">{{ session('success') ?? session('status') }}</div>
                <button type="button" onclick="this.closest('#wedplan-toast').remove()" class="text-[#1E633D]/70 hover:text-[#1E633D]">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="flex items-start gap-3 rounded-2xl border border-[#E6BDBD] bg-[#F6E4E4] px-4 py-3 text-sm text-[#8F2222] shadow-lg">
                <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>
                <div class="flex-1">
                    <div class="font-semibold">Periksa kembali input Anda:</div>
                    <ul class="mt-1 list-disc pl-4 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" onclick="this.closest('#wedplan-toast').remove()" class="text-[#8F2222]/70 hover:text-[#8F2222]">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        @endif
    </div>
@endif
