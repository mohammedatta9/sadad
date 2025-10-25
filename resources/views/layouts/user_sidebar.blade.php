<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto"><a class="navbar-brand" href="{{ route('user.dashboard') }}">
                     <h2 class="brand-text">{{ Auth::user()->name }}</h2>
                </a></li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse"><i
                        class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i
                        class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc"
                        data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            <li class="{{ Route::is('user.dashboard') ? 'active' : '' }} nav-item"><a class="d-flex align-items-center"
                    href="{{ route('user.dashboard') }}"><i data-feather="home"></i><span
                        class="menu-title text-truncate">{{ __('dash.dashboard') }}</span></a>
            </li>
            <li class="{{ Route::is('user.account.*') ? 'active' : '' }} nav-item"><a
                    class="d-flex align-items-center" href="{{ route('user.account.index') }}"><i
                        data-feather='users'></i><span
                        class="menu-title text-truncate">{{ __('العملاء') }}</span></a>
            </li>
            <li class="{{ Route::is('user.sale.*') ? 'active' : '' }} nav-item"><a
                    class="d-flex align-items-center" href="{{ route('user.sale.index') }}"><i
                        data-feather='shopping-cart'></i><span
                        class="menu-title text-truncate">{{ __('المبيعات') }}</span></a>
            </li>
            <li class="{{ Route::is('user.purchase.*') ? 'active' : '' }} nav-item"><a
                    class="d-flex align-items-center" href="{{ route('user.purchase.index') }}"><i
                        data-feather='box'></i><span
                        class="menu-title text-truncate">{{ __('المشتريات') }}</span></a>
            </li>
            <li class="{{ Route::is('user.transaction.*') ? 'active' : '' }} nav-item"><a
                    class="d-flex align-items-center" href="{{ route('user.transaction.index') }}"><i
                        data-feather='dollar-sign'></i><span
                        class="menu-title text-truncate">{{ __('الحوالات') }}</span></a>
            </li>


        </ul>
    </div>
</div>
