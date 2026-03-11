<div class="sidebar-wrapper active">
    <div class="sidebar-header">
        <div class="d-flex justify-content-between">
            <div class="logo">
                <a href="#"><img src="assets/images/logo/logo.png" alt="Logo" srcset=""></a>
            </div>
            <div class="toggler">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
            </div>
        </div>
    </div>
    <div class="sidebar-menu">
        <ul class="menu">
            <li class="sidebar-title">Menu</li>


            <li class="sidebar-item <?= ($page == 'dashboard') ? 'active' : ''; ?>">
                <a href="dashboard" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item <?= ($page == 'product') ? 'active' : ''; ?>">
                <a href="product" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="sidebar-item <?= ($page == 'category') ? 'active' : ''; ?>">
                <a href="category" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li class="sidebar-item <?= ($page == 'stock') ? 'active' : ''; ?>">
                <a href="stock" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Stock Manage</span>
                </a>
            </li>

            <li class="sidebar-item <?= ($page == 'transaction') ? 'active' : ''; ?>">
                <a href="transaction" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Transaction</span>
                </a>
            </li>

        </ul>
    </div>
    <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
</div>