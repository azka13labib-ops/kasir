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
    <body class="font-sans antialiased text-black bg-[#f5f0e8] min-h-screen flex flex-col w-full overflow-x-hidden">
        <div class="min-h-screen flex flex-col justify-between w-full min-w-0">
            <div class="w-full min-w-0 flex-1">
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
                <main class="py-12 w-full min-w-0">
                    {{ $slot }}
                </main>
            </div>
            </div>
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
                    popup: 'border-4 border-black rounded-[12px] shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] bg-white font-sans text-black p-6',
                    title: 'font-black text-2xl uppercase tracking-tight text-black mb-4',
                    htmlContainer: 'font-bold text-sm text-gray-700 uppercase tracking-wide mb-6',
                    confirmButton: 'bg-neupurple text-black border-4 border-black px-6 py-2.5 font-black uppercase text-xs tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all mx-2 rounded-[8px] cursor-pointer',
                    cancelButton: 'bg-neulavender text-black border-4 border-black px-6 py-2.5 font-black uppercase text-xs tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all mx-2 rounded-[8px] cursor-pointer',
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
                    const actionAttr = $(this).attr('action') || '';
                    const isLogoutForm = actionAttr.toLowerCase().includes('logout');

                    if ((onsubmitAttr && onsubmitAttr.includes('confirm(')) || isLogoutForm) {
                        let message = 'Apakah Anda yakin?';
                        if (onsubmitAttr) {
                            $(this).removeAttr('onsubmit');
                            const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                            if (match) message = match[1];
                        } else if (isLogoutForm) {
                            message = 'Apakah Anda yakin ingin keluar dari aplikasi?';
                        }
                        $(this).addClass('to-confirm');
                        $(this).data('confirm-message', message);
                    }
                });

                $(document).on('submit', 'form.to-confirm', function(e) {
                    e.preventDefault();
                    const form = this;
                    const message = $(form).data('confirm-message') || 'Apakah Anda yakin?';
                    const messageLower = message.toLowerCase();
                    const actionAttr = ($(form).attr('action') || '').toLowerCase();
                    
                    const isDelete = messageLower.includes('hapus') || ($(form).find('input[name="_method"]').val() || '').toUpperCase() === 'DELETE';
                    const isLogout = messageLower.includes('keluar') || messageLower.includes('logout') || actionAttr.includes('logout');
                    const isDestructive = isDelete || isLogout;

                    let title = 'KONFIRMASI';
                    let confirmText = 'Ya, Lanjutkan!';
                    let icon = 'warning';

                    if (isDelete) {
                        title = 'KONFIRMASI HAPUS';
                        confirmText = 'Ya, Hapus!';
                        icon = 'error';
                    } else if (isLogout) {
                        title = 'KONFIRMASI KELUAR';
                        confirmText = 'Ya, Keluar!';
                        icon = 'error';
                    }

                    const confirmBtnColorClass = isDestructive ? 'bg-red-400 hover:bg-red-500' : 'bg-neupurple hover:bg-neulavender';
                    const cancelBtnColorClass = 'bg-neulavender hover:bg-neupurple';

                    SwalBrutal.fire({
                        title: title,
                        html: message,
                        icon: icon,
                        showCancelButton: true,
                        confirmButtonText: confirmText,
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            popup: 'border-4 border-black rounded-[12px] shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] bg-white font-sans text-black p-6',
                            title: 'font-black text-2xl uppercase tracking-tight text-black mb-4',
                            htmlContainer: 'font-bold text-sm text-gray-700 uppercase tracking-wide mb-6',
                            confirmButton: confirmBtnColorClass + ' text-black border-4 border-black px-6 py-2.5 font-black uppercase text-xs tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all mx-2 rounded-[8px] cursor-pointer',
                            cancelButton: cancelBtnColorClass + ' text-black border-4 border-black px-6 py-2.5 font-black uppercase text-xs tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all mx-2 rounded-[8px] cursor-pointer',
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $(form).removeClass('to-confirm');
                            form.submit();
                        }
                    });
                });
            });
            // Handle global skeleton loading
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.skeleton-placeholder').forEach(function(el) {
                    el.style.display = 'none';
                });
                document.querySelectorAll('.real-content').forEach(function(el) {
                    el.style.display = '';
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
