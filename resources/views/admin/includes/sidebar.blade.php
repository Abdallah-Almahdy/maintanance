<aside class="main-sidebar sidebar-dark-primary elevation-4">


    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('imgs/blank-profile-picture-973460_1280.png') }}" class="img-circle elevation-2"
                    alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Add icons to the links using the . class
                     with font-awesome or any other icon font library -->

                <li class="nav-item">
                    <a href="{{ route('transactions.index') }}"
                        class="nav-link {{ Route::is('transactions.*') ? 'active' : '' }}">
                        <i class="fa  fa-paper-plane" aria-hidden="true"></i>
                        <p>الحركات </p>
                    </a>

                </li>


                <li class="nav-item">
                    <a href="{{ route('items.index') }}" class="nav-link {{ Route::is('items.*') ? 'active' : '' }}">
                        <i class="fa fa-truck" aria-hidden="true"></i>
                        <p>الاصناف </p>
                    </a>

                </li>
                @if (auth()->user()->id == 1)
                    <li class="nav-item">
                        <a href="{{ route('warehouse.index') }}"
                            class="nav-link {{ Route::is('warehouse.*') ? 'active' : '' }}">
                            <i class="fa fa-warehouse" aria-hidden="true"></i>
                            <p>المخزن </p>
                        </a>

                    </li>
                @endif


                <li
                    class="nav-item has-treeview {{ Route::is('customers.*') ||
                    Route::is('maintenance_center.*') ||
                    Route::is('transactions_names.*') ||
                    Route::is('items_types.*') ||
                    Route::is('items_names.*') ||
                    Route::is('items_owners.*')
                        ? 'menu-open'
                        : '' }} ">
                    <a href="#"
                        class="nav-link {{ Route::is('customers.*') ||
                        Route::is('maintenance_center.*') ||
                        Route::is('transactions_names.*') ||
                        Route::is('items_types.*') ||
                        Route::is('items_names.*') ||
                        Route::is('items_owners.*')
                            ? 'active'
                            : '' }}">
                        <i class="nav-icon fas fa-solid fa-server"></i>
                        <p>
                            المعلومات
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('customers.index') }}"
                                class="nav-link {{ Route::is('customers.*') ? 'active' : '' }}">
                                <i class="fa fa-users" aria-hidden="true"></i>
                                <p>العملاء </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('maintenance_center.index') }}"
                                class="nav-link  {{ Route::is('maintenance_center.*') ? 'active' : '' }}">
                                <i class="fa fa-wrench" aria-hidden="true"></i>
                                <p>مراكز الصيانة </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('items_types.index') }}"
                                class="nav-link {{ Route::is('items_types.*') ? 'active' : '' }}">
                                <i class="fa fa-table" aria-hidden="true"></i>
                                <p>فئات الاصناف </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('items_names.index') }}"
                                class="nav-link {{ Route::is('items_names.*') ? 'active' : '' }}">
                                <i class="fa fa-credit-card" aria-hidden="true"></i>
                                <p>الماركات </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('transactions_names.index') }}"
                                class="nav-link {{ Route::is('transactions_names.*') ? 'active' : '' }}">
                                <i class="fa fa-reply" aria-hidden="true"></i>
                                <p>انواع الحركات </p>
                            </a>
                        </li>


                    </ul>

                </li>
                <li>


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
