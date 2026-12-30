@props(['title' => 'Tes - RS Azra', 'heading' => 'Tes', 'position' => null, 'meta' => null, 'protect' => false])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($protect)
        <style>
            body {
                -webkit-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
                -webkit-touch-callout: none;
            }

            input,
            textarea,
            select {
                -webkit-user-select: text;
                -moz-user-select: text;
                -ms-user-select: text;
                user-select: text;
            }

            img {
                -webkit-user-drag: none;
            }
        </style>
    @endif
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <header class="sticky top-0 z-50 w-full border-b border-line bg-white">
        <div class="ui-shell flex items-center justify-between gap-4 py-3">
            <div class="flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="RS Azra" class="h-9 w-9 shrink-0 object-contain">
                <div class="min-w-0">
                    <p class="text-[14px] font-semibold text-ink">{{ $heading }}</p>
                    @if ($position)
                        <p class="truncate text-[13px] text-ink-3">{{ $position }}</p>
                    @endif
                </div>
            </div>
            @if ($meta)
                <div class="shrink-0 text-[13px] font-semibold text-ink-2">{{ $meta }}</div>
            @endif
        </div>
    </header>

    <main class="ui-shell w-full py-6 sm:py-8">
        {{ $slot }}
    </main>

    @if ($protect)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const isEditableTarget = function (target) {
                    if (!(target instanceof Element)) {
                        return false;
                    }

                    if (target.closest('input, textarea, select, [contenteditable="true"]')) {
                        return true;
                    }

                    return Boolean(target.closest('[role="textbox"]'));
                };

                document.addEventListener('contextmenu', function (event) {
                    if (!isEditableTarget(event.target)) {
                        event.preventDefault();
                    }
                });

                document.addEventListener('copy', function (event) {
                    if (!isEditableTarget(event.target)) {
                        event.preventDefault();
                    }
                });

                document.addEventListener('cut', function (event) {
                    if (!isEditableTarget(event.target)) {
                        event.preventDefault();
                    }
                });

                // Paste is blocked everywhere on protected exam pages,
                // including answer fields (no pasting ready-made answers in).
                document.addEventListener('paste', function (event) {
                    event.preventDefault();
                });

                document.addEventListener('drop', function (event) {
                    if (event.target instanceof Element && event.target.closest('input[type="file"]')) {
                        return;
                    }

                    event.preventDefault();
                });

                document.addEventListener('dragstart', function (event) {
                    if (!isEditableTarget(event.target)) {
                        event.preventDefault();
                    }
                });

                document.addEventListener('selectstart', function (event) {
                    if (!isEditableTarget(event.target)) {
                        event.preventDefault();
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (isEditableTarget(event.target)) {
                        return;
                    }

                    const key = (event.key || '').toLowerCase();
                    const blockedCombos = (
                        (event.ctrlKey && ['c', 'x', 'a', 's', 'p', 'u'].includes(key)) ||
                        (event.metaKey && ['c', 'x', 'a', 's', 'p'].includes(key)) ||
                        (event.ctrlKey && event.shiftKey && ['i', 'j', 'c'].includes(key)) ||
                        key === 'f12'
                    );

                    if (blockedCombos) {
                        event.preventDefault();
                    }
                });
            });
        </script>
    @endif
</body>
</html>
