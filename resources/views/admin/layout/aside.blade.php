 <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <!-- Logo JPG -->
            <img src="{{ asset('assets/img/icon_bichu.png') }}" 
                alt="Logo Bicho" 
                class="app-brand-logo demo me-1" 
                style="height:40px;">

            <!-- Texto ao lado do logo -->
            <span class="app-brand-text demo menu-text fw-semibold ms-2">
            Bicho Chic
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="align-middle menu-toggle-icon d-xl-inline-block"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="py-1 menu-inner">
        <li class="menu-header mt-7">
            <span class="menu-header-text">Agendamentos</span>
        </li>
        <li class="menu-item {{ request()->routeIs('calendars.*') ? 'active open' : '' }}">
            <a href="{{ route('calendars.index') }}" class="menu-link">
               <i class="fa-solid fa-calendar-days menu-icon"></i>
                <div data-i18n="Email">Agenda</div>
            </a>
        </li>

    <!-- Dashboards -->
      <li class="menu-header mt-7">   
            <span class="menu-header-text">Clientes</span>
        </li>
        <li class="menu-item {{ request()->routeIs('clients.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="fa-solid fa-user-group menu-icon"></i>
                    <div data-i18n="Clientes">Clientes</div>
                </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('clients.index') ? 'active' : '' }}">
                    <a href="{{ route('clients.index') }}" class="menu-link">
                        <div data-i18n="CRM">Listar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('clients.create') ? 'active' : '' }}">
                    <a href="{{ route('clients.create') }}" class="menu-link">
                        <div data-i18n="CRM">Cadastrar</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ request()->routeIs('pets.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="fa-solid fa-paw menu-icon"></i>
                    <div data-i18n="Clientes">Pets</div>
                </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('pets.index') ? 'active' : '' }}">
                    <a href="{{ route('pets.index') }}" class="menu-link">
                        <div data-i18n="CRM">Listar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('pets.create') ? 'active' : '' }}">
                    <a href="{{ route('pets.create') }}" class="menu-link">
                        <div data-i18n="CRM">Cadastrar</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-header mt-7">
            <span class="menu-header-text">Administrativo</span>
        </li>
        <li class="menu-item {{ request()->routeIs('dashboard.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="fa-solid fa-people-group menu-icon"></i>
                    <div data-i18n="Clientes">Funcionário</div>
                </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('properties.*') ? 'active' : '' }}">
                    <a href="{{ route('properties.index') }}" class="menu-link">
                        <div data-i18n="CRM">Listar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <a href="{{ route('users.create') }}" class="menu-link">
                        <div data-i18n="CRM">Cadastrar</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ request()->routeIs('dashboard.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="fa-solid fa-money-bill-wave menu-icon"></i>
                    <div data-i18n="Clientes">Financeiro</div>
                </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('properties.*') ? 'active' : '' }}">
                    <a href="{{ route('properties.index') }}" class="menu-link">
                        <div data-i18n="CRM">Listar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <a href="{{ route('users.create') }}" class="menu-link">
                        <div data-i18n="CRM">Cadastrar</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ request()->routeIs('dashboard.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="fa-solid fa-gears menu-icon"></i>
                    <div data-i18n="Clientes">Configurações</div>
                </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('properties.*') ? 'active' : '' }}">
                    <a href="{{ route('properties.index') }}" class="menu-link">
                        <div data-i18n="CRM">Listar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <a href="{{ route('clients.index') }}" class="menu-link">
                        <div data-i18n="CRM">Cadastrar</div>
                    </a>
                </li>
            </ul>
        </li>

        {{-- <li class="menu-item {{ request()->routeIs('properties.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                <div data-i18n="Layouts">Propiedades</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('properties.index') ? 'active' : '' }}">
                    <a href="{{ route('properties.index') }}" class="menu-link">
                        <div data-i18n="Without menu">Listar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('properties.create') ? 'active' : '' }}">
                    <a href="{{ route('properties.create') }}" class="menu-link">
                        <div data-i18n="Without navbar">Cadastrar</div>
                    </a>
                </li>
            </ul>
        </li> --}}

        {{-- <!-- Front Pages -->
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon icon-base ri ri-file-copy-line"></i>
            <div data-i18n="Front Pages">Front Pages</div>
            <div class="badge rounded-pill bg-label-primary fs-tiny ms-auto">Pro</div>
            </a>
            <ul class="menu-sub">
            <li class="menu-item">
                <a
                href="https://demos.themeselection.com/materio-bootstrap-html-admin-template/html/front-pages/landing-page.html"
                class="menu-link"
                target="_blank">
                <div data-i18n="Landing">Landing</div>
                </a>
            </li>
            <li class="menu-item">
                <a
                href="https://demos.themeselection.com/materio-bootstrap-html-admin-template/html/front-pages/pricing-page.html"
                class="menu-link"
                target="_blank">
                <div data-i18n="Pricing">Pricing</div>
                </a>
            </li>
            <li class="menu-item">
                <a
                href="https://demos.themeselection.com/materio-bootstrap-html-admin-template/html/front-pages/payment-page.html"
                class="menu-link"
                target="_blank">
                <div data-i18n="Payment">Payment</div>
                </a>
            </li>
            <li class="menu-item">
                <a
                href="https://demos.themeselection.com/materio-bootstrap-html-admin-template/html/front-pages/checkout-page.html"
                class="menu-link"
                target="_blank">
                <div data-i18n="Checkout">Checkout</div>
                </a>
            </li>
            <li class="menu-item">
                <a
                href="https://demos.themeselection.com/materio-bootstrap-html-admin-template/html/front-pages/help-center-landing.html"
                class="menu-link"
                target="_blank">
                <div data-i18n="Help Center">Help Center</div>
                </a>
            </li>
            </ul>
        </li> --}}

        <!-- Apps & Pages -->
        {{-- <li class="menu-header mt-7">
            <span class="menu-header-text">Apps &amp; Pages</span>
        </li>
        <li class="menu-item">
            <a
            href="https://demos.themeselection.com/materio-bootstrap-html-admin-template/html/vertical-menu-template/app-email.html"
            target="_blank"
            class="menu-link">
            <i class="menu-icon icon-base ri ri-mail-open-line"></i>
            <div data-i18n="Email">Email</div>
            <div class="badge rounded-pill bg-label-primary fs-tiny ms-auto">Pro</div>
            </a>
        </li> --}}

    </ul>
</aside>
