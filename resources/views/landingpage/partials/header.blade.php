<header class="header modern-navbar">
    <div class="header__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header__top__inner">
                        <div class="header__top__left">
                            <ul>
                                @guest
                                    <li>
                                        <a href="/login" class="modern-btn modern-btn-login">
                                            <i class="fa fa-sign-in-alt me-2"></i>
                                            <span>Login</span>
                                        </a>
                                    </li>
                                @endguest
                                @auth
                                    <li>
                                        <a href="/profile-user" class="modern-btn modern-btn-profile">
                                            <i class="fa fa-user-circle me-2"></i>
                                            <span>Profil</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form action="/logout" method="post" class="d-inline">
                                            @csrf
                                            <button type="submit" class="modern-btn modern-btn-logout">
                                                <i class="fa fa-sign-out-alt me-2"></i>
                                                <span>Logout</span>
                                            </button>
                                        </form>
                                    </li>
                                @endauth
                            </ul>
                        </div>
                        <div class="header__logo logo-container">
                            <a href="/" class="logo-link">
                                <img src="{{ asset('assets/img/logoo.png') }}" width="120px" height="72px" alt="Logo">
                                <div class="logo-glow"></div>
                            </a>
                        </div>
                        <div class="header__top__right">
                            <div class="header__top__right__cart modern-cart-icon">
                                <a href="/cart" class="cart-link" title="Keranjang Belanja">
                                    <i class="fa fa-shopping-cart"></i>
                                    @if (isset(auth()->user()->id))
                                        <span class="cart-badge">
                                            {{ App\Models\Keranjang::where('user_id', auth()->user()->id)->count() }}
                                        </span>
                                    @endif
                                </a>
                            </div>
                            <a href="/pesanan" class="modern-order-icon" title="Pesanan Saya">
                                <i class="fa fa-clipboard-list"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="canvas__open modern-mobile-toggle">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav class="header__menu mobile-menu modern-nav-menu">
                    <ul>
                        <li class="{{ Request::is('/') ? 'active' : '' }}">
                            <a href="/">
                                <i class="fa fa-home nav-icon"></i>
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('about') ? 'active' : '' }}">
                            <a href="/about">
                                <i class="fa fa-info-circle nav-icon"></i>
                                <span>Tentang Kami</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('shop') ? 'active' : '' }}">
                            <a href="/shop">
                                <i class="fa fa-shopping-bag nav-icon"></i>
                                <span>Belanja</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
