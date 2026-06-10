<!DOCTYPE html>
@php
    use Carbon\Carbon;
@endphp
<html lang="en" class="light-style layout-menu-fixed layout-compact dark-style" dir="ltr"
    data-theme="theme-default" data-admin-assets-path="../admin-assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="../admin-assets/img/favicon/favicon.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../admin-assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="../admin-assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../admin-assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../admin-assets/css/demo.css" />
    <link rel="stylesheet" href="../admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../admin-assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="../admin-assets/vendor/css/buttons.bootstrap5.css" />
    <link rel="stylesheet" href="../admin-assets/vendor/css/datatables.bootstrap5.css" />
    <script src="../admin-assets/vendor/js/helpers.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet" />
    <script src="../admin-assets/js/config.js"></script>
    <script src="../admin-assets/js/Validation.js"></script>
    <style>
        ::-webkit-scrollbar {
            width: 3px;
        }
        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #0099cc;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0099cc;
        }
        .row_tree ul li {
            list-style: none;
            position: relative;
        }
        .row_tree ul li span.tree_li:before {
            content: "+";
            position: absolute;
            top: 0px;
            left: -17px;
            font-family: fantasy;
        }
        .row_tree ul li span.tree_li:after {
            content: "-";
            position: absolute;
            top: 0px;
            left: -17px;
            font-family: fantasy;
            display: none;
        }
        .row_tree ul li span.tree_li.active:after {
            display: block;
        }
        .row_tree ul li span.tree_li.active:before {
            display: none;
        }
        ul.sub_ul li {
            margin: 5px 0;
        }
    </style>
    @yield('headerscripts')
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        @php
            $menuData = app(\App\Http\Controllers\AdminLoginController::class)->getMenu();
        @endphp
        <div class="layout-container">
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="/mohit-minerals-admin/home" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <img src="../admin-assets/img/favicon/logo.svg" alt="Avatar" style="width: 95px;" />
                        </span>
                    </a>
                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    {{-- 🔥 DYNAMIC MENU START --}}
                    @foreach($menuData as $header => $items)
                        @if($items->count() > 1)
                                {{-- MULTI MENU --}}
                                <li class="menu-item {{
                                    $items->contains(function($item) {
                                        return request()->is(trim($item->PageUrl, '/')) || request()->is(trim($item->AddPageUrl, '/'));
                                    }) ? 'active open' : ''
                                }}">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                                        <i class="menu-icon tf-icons {{ $items->first()->Icone }}"></i>
                                        <div>{{ $header }}</div>
                                    </a>

                                    <ul class="menu-sub">
                                        @foreach($items as $item)
                                            <li class="menu-item {{ request()->is(trim($item->PageUrl, '/')) || request()->is(trim($item->AddPageUrl, '/')) ? 'active' : '' }}">
                                                <a href="{{ url($item->PageUrl) }}" class="menu-link">
                                                    <div>{{ $item->PageName }}</div>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                            @else
                            {{-- SINGLE MENU --}}
                            @php $item = $items->first(); @endphp
                            <li class="menu-item {{ request()->is(trim($item->PageUrl, '/')) || request()->is(trim($item->AddPageUrl, '/')) ? 'active' : '' }}">
                                <a href="{{ url($item->PageUrl) }}" class="menu-link">
                                    <i class="menu-icon tf-icons {{ $item->Icone }}"></i>
                                    <div>{{ $item->PageName }}</div>
                                </a>
                            </li>
                        @endif
                    @endforeach
                    {{-- 🔥 DYNAMIC MENU END --}}
                    {{-- STATIC LAST MENU --}}
                    <li class="menu-item">
                        <a href="/mohit-minerals-admin/logout" class="menu-link" onclick="return confirm('Are you sure you want to log out?')">
                            <i class="menu-icon tf-icons bx bx-power-off"></i>
                            <div>Log Out</div>
                        </a>
                    </li>
                </ul>
            </aside>
            <div class="layout-page">
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center"><span>Mohit Minerals Web Adminstration Panel</span></div>
                        </div>
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar me-2 avatar-online">
                                        @if (Session::has('ProfileImage'))
                                            <img src="{{ asset('BackEndImage/ProfileImage/' . Session::get('ProfileImage')) }}" alt class="rounded-circle" />
                                        @else
                                             <span class="avatar-initial rounded-circle bg-label-dark">{{ Session::get('NameKeywords') }}</span>
                                        @endif
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)">
                                            <div class="d-flex">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar avatar-online">
                                                    @if (Session::has('ProfileImage'))
                                                        <img src="{{ asset('BackEndImage/ProfileImage/' . Session::get('ProfileImage')) }}" alt class="rounded-circle" />
                                                    @else
                                                        <span class="avatar-initial rounded-circle bg-label-dark">{{ Session::get('NameKeywords') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="fw-medium d-block">{{ Session::get('FullName') }}</span>
                                                <small class="text-muted">
                                                    @if (Session::has('loginID') == 1)
                                                        Super Admin
                                                    @else
                                                        Admin
                                                    @endif
                                                </small>
                                            </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                    <li><a class="dropdown-item" href="/mohit-minerals-admin/change-password"><i class="bx bx-cog me-2"></i><span class="align-middle">Change Password</span></a></li>
                                    <li>
                                    <li><div class="dropdown-divider"></div></li>
                                    <li><a class="dropdown-item" href="/mohit-minerals-admin/logout" onclick="return confirm('Are you sure you want to log out?')"><i class="bx bx-power-off me-2"></i><span class="align-middle">Log Out</span></a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('Heading')
                        @yield('content')
                        <hr class="my-5" />
                    </div>
                    <footer class="content-footer footer bg-footer-theme">
                        <div
                            class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                ©
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>, made with ❤️ by
                                <a href="https://www.prettifycreative.com" target="_blank"
                                    class="footer-link fw-medium">Prettify Creative</a>
                            </div>
                        </div>
                    </footer>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <div class="over_lay1"></div>
    <script src="../admin-assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../admin-assets/vendor/libs/popper/popper.js"></script>
    <script src="../admin-assets/vendor/js/bootstrap.js"></script>
    <script src="../admin-assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../admin-assets/vendor/js/menu.js"></script>
    <script src="../admin-assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="../admin-assets/js/main.js"></script>
    <script src="../admin-assets/js/dashboards-analytics.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script>
        $('.sub_active.active').parents('.active_Submenu_by_js').addClass("active open");
        $(function() {
            $('.modal-open1').on('click', function(e) {
                e.preventDefault();
                var mod = $(this).attr('data-bs-target1');
                var s = "<div class='modal-backdrop fade show'></div>";
                $('.msg_show1[data-id="' + mod + '"]').addClass('show').show();
                $(".over_lay1").append(s);
            });
            let modal = bootstrap.Modal.getOrCreateInstance(document.querySelector('.a_notification'));
            $('.notification_close').on('click', function(e) {
                e.preventDefault();
                $(this).parents('.model_notification').removeClass('show').hide();
                $('.ul_notification').addClass('show');
                $(".over_lay1").html('');
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
