  <aside class="sidebar-container sidebar-transition glass-panel">
            <!-- Brand -->
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <svg class="brand-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="brand-name">
                    E-commerce
                </span>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <p class="nav-section-title">Core</p>


                    <a href="{{ route('dashboard') }}"
    class="nav-item group {{ request()->routeIs('dashboard') ? 'nav-item-active active' : '' }}">
    <div class="nav-icon-wrapper">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
    </div>
    <span x-show="sidebarOpen" class="nav-label">Dashboard</span>
</a>

                    <a href="{{ URL('categories') }}" class="nav-item group">
                        <div class="nav-icon-wrapper">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                        </div>
                        <span x-show="sidebarOpen" class="nav-label">Categories</span>
                    </a>

                    <a href="{{ URL('brands') }}" class="nav-item group">
                        <div class="nav-icon-wrapper">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <span x-show="sidebarOpen" class="nav-label">Brands</span>
                    </a>

                    <a href="{{ route('products.index') }}"
                        class="nav-item group {{ request()->routeIs('products.*') ? 'nav-item-active active' : '' }}">
                        <div class="nav-icon-wrapper">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <span x-show="sidebarOpen" class="nav-label">Products</span>
                    </a>
                </div>


                <a href="{{ route('admin.tags.index') }}"
    class="nav-item group {{ request()->routeIs('admin.tags.*') ? 'nav-item-active active' : '' }}">
    <div class="nav-icon-wrapper">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
        </svg>
    </div>
    <span x-show="sidebarOpen" class="nav-label">Tags</span>
</a>
            </nav>
        </aside>
