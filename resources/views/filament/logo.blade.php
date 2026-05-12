@if(request()->routeIs('filament.admin.auth.login'))
    {{-- TAMPILAN KHUSUS HALAMAN LOGIN (Menurun) --}}
    <div class="flex flex-col items-center justify-center gap-3">
        <span class="text-lg font-bold text-gray-900 dark:text-white whitespace-nowrap text-center">
            CV. Heimon Food Anugrah Pangan
        </span>
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo CV Heimon" class="h-16 w-auto rounded">
    </div>
@else
    {{-- TAMPILAN KHUSUS SIDEBAR DASHBOARD (Menyamping) --}}
    <div class="flex items-center gap-2">
        <span class="text-base font-bold text-gray-900 dark:text-white whitespace-nowrap">
            CV. Heimon Food Anugrah Pangan
        </span>
    </div>
@endif