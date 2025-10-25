@include('layouts.dash_header')
@if (Auth::user()->role == 'admin')
    @include('layouts.admin_sidebar')
@else
    @include('layouts.user_sidebar')
@endif
<div class="app-content content kanban-application">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper container-xxl p-0">
        <div class="content-header row">
            @yield('dash-header')
        </div>
        <div class="content-body">
            @yield('dash-content')
        </div>
    </div>
</div>
@include('layouts.dash_footer')
