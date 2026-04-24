<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Country Phone Numbers</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-container": "#5c6274",
                        "on-tertiary-container": "#fffbff",
                        "error": "#ba1a1a",
                        "tertiary": "#924700",
                        "on-secondary-fixed-variant": "#404758",
                        "surface-bright": "#f9f9ff",
                        "on-error": "#ffffff",
                        "on-secondary": "#ffffff",
                        "on-error-container": "#93000a",
                        "tertiary-fixed": "#ffdcc6",
                        "surface-container-low": "#f0f3ff",
                        "on-surface": "#151c27",
                        "primary": "#0058be",
                        "surface-container-high": "#e2e8f8",
                        "surface-container-highest": "#dce2f3",
                        "outline": "#727785",
                        "on-surface-variant": "#424754",
                        "on-primary-container": "#fefcff",
                        "on-primary-fixed": "#001a42",
                        "on-tertiary-fixed-variant": "#723600",
                        "on-tertiary": "#ffffff",
                        "on-primary": "#ffffff",
                        "surface-dim": "#d3daea",
                        "surface-container": "#e7eefe",
                        "secondary-fixed-dim": "#c0c6db",
                        "surface-container-lowest": "#ffffff",
                        "primary-container": "#2170e4",
                        "outline-variant": "#c2c6d6",
                        "primary-fixed": "#d8e2ff",
                        "tertiary-container": "#b75b00",
                        "inverse-on-surface": "#ebf1ff",
                        "inverse-primary": "#adc6ff",
                        "tertiary-fixed-dim": "#ffb786",
                        "inverse-surface": "#2a313d",
                        "secondary": "#575e70",
                        "background": "#f9f9ff",
                        "error-container": "#ffdad6",
                        "secondary-fixed": "#dce2f7",
                        "on-background": "#151c27",
                        "surface": "#f9f9ff",
                        "secondary-container": "#d9dff5",
                        "on-primary-fixed-variant": "#004395",
                        "surface-variant": "#dce2f3",
                        "on-secondary-fixed": "#141b2b",
                        "on-tertiary-fixed": "#311400",
                        "surface-tint": "#005ac2",
                        "primary-fixed-dim": "#adc6ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-md": "12px",
                        "stack-lg": "24px",
                        "base": "8px",
                        "gutter": "24px",
                        "container-padding": "32px",
                        "stack-sm": "4px"
                    },
                    "fontFamily": {
                        "h1": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-caps": ["Inter"],
                        "h2": ["Inter"],
                        "display": ["Inter"],
                        "mono-data": ["monospace"],
                        "body-base": ["Inter"]
                    },
                    "fontSize": {
                        "h1": ["24px", { "lineHeight": "1.3", "letterSpacing": "-0.015em", "fontWeight": "600" }],
                        "body-sm": ["13px", { "lineHeight": "1.5", "letterSpacing": "0", "fontWeight": "400" }],
                        "label-caps": ["11px", { "lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "h2": ["18px", { "lineHeight": "1.4", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "display": ["32px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "mono-data": ["14px", { "lineHeight": "1", "letterSpacing": "0", "fontWeight": "400" }],
                        "body-base": ["14px", { "lineHeight": "1.6", "letterSpacing": "0", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #F8FAFC;
            min-height: max(884px, 100dvh);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .card-shadow {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.04);
        }
    </style>
    @stack('head')
</head>

<body class="font-body-base text-on-surface antialiased">
    <!-- Top Navigation Anchor -->
    <header class="bg-white border-b border-slate-100 card-shadow sticky top-0 z-50">
        <div class="max-w-[1280px] mx-auto px-container-padding py-4 flex items-center justify-between">
            <div class="flex items-center gap-base">
                <span class="text-primary material-symbols-outlined text-[28px]"
                    data-icon="cell_tower">cell_tower</span>
                <span class="font-h1 text-on-surface tracking-tight">Country Phone Numbers</span>
            </div>
            <div class="flex items-center gap-gutter">
                <nav class="hidden md:flex items-center gap-gutter">
                    <a class="text-primary font-semibold border-b-2 border-primary pb-1 font-body-sm"
                        href="#">Dashboard</a>
                </nav>
                <div class="flex items-center gap-base border-l border-slate-100 pl-gutter">
                    <button class="p-base rounded-full hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-on-surface-variant"
                            data-icon="notifications">notifications</span>
                    </button>
                    <div
                        class="h-8 w-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs ring-2 ring-white">
                        JD
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-[1280px] mx-auto px-container-padding py-stack-lg space-y-stack-lg">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 mt-stack-lg">
        <div
            class="max-w-[1280px] mx-auto px-container-padding py-12 flex flex-col md:flex-row justify-between items-center gap-base">
            <div class="flex items-center gap-base">
                <span class="font-h2 text-on-surface tracking-tight">Country Phone Numbers</span>
                <span class="font-body-sm text-on-secondary-container">© 2026 Country Phone Numbers. All rights
                    reserved.</span>
            </div>
            <div class="flex items-center gap-gutter">
                <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Privacy
                    Policy</a>
                <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Terms of
                    Service</a>
                <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="#">API
                    Documentation</a>
                <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors"
                    href="#">Support</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>