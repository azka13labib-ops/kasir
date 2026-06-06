<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Toastr CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-black bg-neublue bg-grid min-h-screen flex flex-col">
        <div class="min-h-screen flex flex-col justify-between">
            <div>
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b-4 border-black">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="py-12">
                    {{ $slot }}
                </main>
            </div>

            <!-- Footer -->
            <footer class="w-full max-w-7xl mx-auto border-t-4 border-black p-6 flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-black uppercase tracking-wider bg-white shadow-brutal border-4 border-black mb-6 mt-12">
                <div>
                    &copy; 2026 Neubrutalist Portal. All rights reserved.
                </div>
                <div class="flex gap-6">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-neupurple border border-black inline-block"></span> Kategori
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-neugreen border border-black inline-block"></span> Barang
                    </div>
                </div>
            </footer>
        </div>

        <!-- jQuery & Toastr JS -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <!-- SweetAlert2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Toastr global configurations
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };

            // Neo-Brutalist SweetAlert2 Custom Styling
            const SwalBrutal = Swal.mixin({
                customClass: {
                    popup: 'border-4 border-black rounded-none shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] bg-white font-sans text-black p-6',
                    title: 'font-black text-2xl uppercase tracking-tight text-black mb-4',
                    htmlContainer: 'font-bold text-sm text-gray-700 uppercase tracking-wide mb-6',
                    confirmButton: 'bg-neugreen text-black border-4 border-black px-6 py-2.5 font-black uppercase text-xs tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all mx-2 rounded-none cursor-pointer',
                    cancelButton: 'bg-red-400 text-black border-4 border-black px-6 py-2.5 font-black uppercase text-xs tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all mx-2 rounded-none cursor-pointer',
                },
                buttonsStyling: false
            });

            // Override global alert function
            window.alert = function(message) {
                SwalBrutal.fire({
                    title: 'Pemberitahuan',
                    html: message,
                    icon: 'info'
                });
            };

            // Intercept standard form confirm submittals and replace with SwalBrutal
            $(document).ready(function() {
                $('form').each(function() {
                    const onsubmitAttr = $(this).attr('onsubmit');
                    if (onsubmitAttr && onsubmitAttr.includes('confirm(')) {
                        $(this).removeAttr('onsubmit');
                        const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                        const message = match ? match[1] : 'Apakah Anda yakin?';
                        $(this).addClass('to-confirm');
                        $(this).data('confirm-message', message);
                    }
                });

                $(document).on('submit', 'form.to-confirm', function(e) {
                    e.preventDefault();
                    const form = this;
                    const message = $(form).data('confirm-message');

                    SwalBrutal.fire({
                        title: 'Konfirmasi',
                        html: message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Lanjutkan!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $(form).removeClass('to-confirm');
                            form.submit();
                        }
                    });
                });
            });
        </script>

        @if (session('success'))
            <script>toastr.success("{{ session('success') }}")</script>
        @endif
        @if (session('error'))
            <script>toastr.error("{{ session('error') }}")</script>
        @endif
    </body>
</html>
