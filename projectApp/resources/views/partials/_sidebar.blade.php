    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <a href="{{route('dashboard')}}"><i class="menu-icon fa fa-laptop"></i>Dashboard </a>
                    </li>
                    
                    <li class="menu-item-has-children dropdown {{ request()->is('admin/categories*') ? 'active' : '' }}">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cogs"></i>Categories</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-cogs"></i><a href="{{route('categories')}}">All Categories</a></li>
                            <li><i class="fa fa-table"></i><a href="{{route('add_category')}}">New categories</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown {{ request()->is('admin/subcategories*') ? 'active' : '' }}">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-table"></i>Sub Categories</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-table"></i><a href="{{route('subcategories')}}">All Sub Categories</a></li>
                            <li><i class="fa fa-table"></i><a href="{{route('add_sub')}}">New Sub Categories</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown {{ request()->is('admin/product*') ? 'active' : '' }}">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-th"></i>Products</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-th"></i><a href="{{route('admin.product')}}">All Product</a></li>
                            <li><i class="menu-icon fa fa-th"></i><a href="{{route('admin.add.product')}}">New Product</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="{{route('logout')}}" aria-expanded="false"> <i class="menu-icon fa fa-glass"></i>Logout</a>
                    </li>
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside>
    <!-- /#left-panel -->