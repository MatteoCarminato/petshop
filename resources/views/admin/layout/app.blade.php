<!doctype html>
<html lang="pt-BR">
<head>
    @include('admin.layout.header')
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            {{-- Menu lateral (aside) --}}
            @include('admin.layout.aside')

            {{-- Conteúdo principal --}}
            <div class="layout-page">

                 {{-- Navbar --}}
                @include('admin.layout.nav')

                <div class="content-wrapper">
                    @yield('content')
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

     {{-- Rodapé --}}
     @include('admin.layout.footer')
</body>
</html>
