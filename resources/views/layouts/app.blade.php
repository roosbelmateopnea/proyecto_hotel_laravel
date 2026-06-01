<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('global/css/style.css') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />

        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-menu')

            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        @livewireScripts

        {{-- WIDGET LOGS --}}
        <div id="log-widget" style="position: fixed !important; bottom: 15px !important; right: 15px !important; z-index: 999999 !important; width: 450px; font-family: monospace; transition: all 0.2s ease;">
            <div style="background-color: #212529; color: #fff; border-radius: 0.375rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.3); border: 1px solid #343a40; overflow: hidden;">
                <div id="log-widget-header" style="background-color: #6c757d; padding: 0.5rem 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #495057; cursor: move;">
                    <span style="color: #fff; font-size: 13px; font-weight: bold; font-family: monospace; user-select: none;">>_ Logs Live</span>
                    <div style="display: flex; gap: 14px; align-items: center;">
                        <button type="button" onclick="toggleLogBody()" id="btn-toggle-log" style="background: none; border: none; color: #fff; cursor: pointer; padding: 0; font-size: 16px; font-weight: bold;">—</button>
                        <button type="button" onclick="maximizeLog()" id="btn-maximize-log" style="background: none; border: none; color: #fff; cursor: pointer; padding: 0; font-size: 12px;">⬜</button>
                        <button type="button" onclick="closeLog()" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; font-size: 14px; font-weight: bold;">X</button>
                    </div>
                </div>
                <div id="log-widget-body" style="display: block; margin: 0; padding: 0;">
                    <pre id="log-output" style="background-color: #000 !important; color: #198754 !important; padding: 1rem; margin: 0; font-family: monospace; height: 250px; overflow-y: auto; font-size: 11px; white-space: pre-wrap; text-align: left; line-height: 1.4; border: none;"></pre>
                </div>
            </div>
        </div>

        <script>
            let isMaximized = false;
            function toggleLogBody() {
                const body = document.getElementById('log-widget-body');
                const widget = document.getElementById('log-widget');
                const btn = document.getElementById('btn-toggle-log');
                if (body.style.display === 'none') {
                    body.style.display = 'block';
                    btn.innerHTML = '—';
                    widget.style.width = isMaximized ? '96vw' : '450px';
                } else {
                    body.style.display = 'none';
                    btn.innerHTML = '+';
                    widget.style.width = '200px';
                }
            }
            function maximizeLog() {
                const body = document.getElementById('log-widget-body');
                const widget = document.getElementById('log-widget');
                const btn = document.getElementById('btn-maximize-log');
                const output = document.getElementById('log-output');
                if (body.style.display === 'none') {
                    body.style.display = 'block';
                    document.getElementById('btn-toggle-log').innerHTML = '—';
                }
                if (!isMaximized) {
                    widget.style.width = '96vw';
                    widget.style.right = '2vw';
                    output.style.height = '75vh';
                    btn.innerHTML = '🗗';
                    isMaximized = true;
                } else {
                    widget.style.width = '450px';
                    widget.style.right = '15px';
                    output.style.height = '250px';
                    btn.innerHTML = '⬜';
                    isMaximized = false;
                }
            }
            function closeLog() {
                document.getElementById('log-widget').style.display = 'none';
            }
            function fetchLogs() {
                if (document.getElementById('log-widget').style.display === 'none' ||
                    document.getElementById('log-widget-body').style.display === 'none') return;
                fetch("/logs/stream")
                    .then(response => response.json())
                    .then(data => {
                        const consoleOutput = document.getElementById('log-output');
                        const isScrolledToBottom = consoleOutput.scrollHeight - consoleOutput.clientHeight <= consoleOutput.scrollTop + 1;
                        consoleOutput.textContent = data.logs;
                        if (isScrolledToBottom) consoleOutput.scrollTop = consoleOutput.scrollHeight;
                    })
                    .catch(err => console.error(err));
            }
            setInterval(fetchLogs, 3000);
            document.addEventListener("DOMContentLoaded", fetchLogs);

    
            const widget = document.getElementById("log-widget");
            const header = document.getElementById("log-widget-header");

            let posX = 0, posY = 0, mouseX = 0, mouseY = 0;

            header.onmousedown = dragMouseDown;

            function dragMouseDown(e) {
                e = e || window.event;
                if (isMaximized) return; 
                e.preventDefault();

                widget.style.transition = "none";

                const rect = widget.getBoundingClientRect();
                widget.style.top = rect.top + "px";
                widget.style.left = rect.left + "px";
                
                widget.style.bottom = "auto";
                widget.style.right = "auto";

                mouseX = e.clientX;
                mouseY = e.clientY;
                
                document.onmouseup = closeDragElement;
                document.onmousemove = elementDrag;
            }

            function elementDrag(e) {
                e = e || window.event;
                e.preventDefault();
                
                posX = mouseX - e.clientX;
                posY = mouseY - e.clientY;
                mouseX = e.clientX;
                mouseY = e.clientY;
                
                widget.style.top = (widget.offsetTop - posY) + "px";
                widget.style.left = (widget.offsetLeft - posX) + "px";
            }

            function closeDragElement() {

                widget.style.transition = "all 0.2s ease";
                
                document.onmouseup = null;
                document.onmousemove = null;
            }
        </script>
    </body>
</html>