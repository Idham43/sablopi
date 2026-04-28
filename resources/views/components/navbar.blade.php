<!-- ================= HEADER NAVIGATION ================= -->
<style>
/* Umum untuk Header dan Navigasi */
.site-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(10px);
    color: #ffffff;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 2000;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo-area a {
    font-family: 'Anton', sans-serif;
    font-size: 1.8rem;
    font-weight: bold;
    text-decoration: none;
    color: #ffffff;
    transform: skewX(-6deg);
    display: inline-block;
    background: linear-gradient(45deg, #ffffffff, #ffffffff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transition: transform 0.3s ease;
}

.logo-area a:hover {
    transform: skewX(-6deg) scale(1.05);
}

.main-nav {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
}

.main-nav li {
    margin-left: 25px;
    position: relative;
}

.main-nav a {
    text-decoration: none;
    color: #ffffff;
    font-weight: 600;
    padding: 10px 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
    overflow: hidden;
}

.main-nav a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.5s ease;
}

.main-nav a:hover::before {
    left: 100%;
}

.main-nav a:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Styling khusus untuk icon keranjang */
.cart-link { position: relative; }
.cart-icon { font-size: 1.2rem; transition: transform 0.3s ease; }
.cart-link:hover .cart-icon { transform: scale(1.1); }

/* Badge untuk jumlah item di keranjang */
.cart-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: bold;
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.nav-icon { font-size: 1.1rem; }

/* DROPDOWN PROFIL (klik, bukan hover) */
.dropdown-menu {
    display: none;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(10px);
    list-style: none;
    padding: 0;
    margin: 0;
    min-width: 180px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    z-index: 1000;
}
.dropdown-menu li a {
    color: #fff;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    font-weight: normal;
    transition: all 0.2s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.dropdown-menu li:last-child a { border-bottom: none; }
.dropdown-menu li a:hover {
    background: rgba(102, 126, 234, 0.1);
    transform: translateX(5px);
}
.dropdown-menu.show { display: block; }

/* Hamburger menu */
.hamburger {
    display: none;
    font-size: 1.5rem;
    background: none;
    border: none;
    cursor: pointer;
    color: #fff;
    padding: 10px;
    border-radius: 8px;
    transition: background 0.3s ease;
}
.hamburger:hover { background: rgba(255, 255, 255, 0.1); }

/* MOBILE */
@media (max-width: 768px) {
    .main-nav {
        display: none;
        flex-direction: column;
        width: 100%;
        position: absolute;
        top: 70px;
        left: 0;
        background: rgba(0, 0, 0, 0.98);
        backdrop-filter: blur(15px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        padding: 20px 0;
        z-index: 999;
        border-radius: 0 0 20px 20px;
    }
    .main-nav.nav-active { display: flex; }
    .main-nav li { margin: 0; text-align: center; width: 100%; }
    .main-nav li a {
        padding: 15px 0;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #ffffff;
        margin: 5px 20px;
        border-radius: 12px;
    }
    .hamburger { display: block; }
    .dropdown-menu { position: static; box-shadow: none; border-radius: 0; border: none; }
}
</style>

<header class="site-header">
    <div class="logo-area">
        <a href="{{ route('home') }}">Oddi Design</a>
    </div>
    <nav>
        <ul class="main-nav" id="mainNav">
            <li><a href="{{ route('home') }}"><i class="fas fa-home nav-icon"></i><span> Home</span></a></li>
            <li><a href="{{ route('produk') }}"><i class="fas fa-box nav-icon"></i><span> Produk</span></a></li>
            <li>
                <a href="{{ route('keranjang') }}" class="cart-link">
                    <i class="fas fa-shopping-cart cart-icon"></i>
                    @if($cartCount > 0)
                        <span class="cart-badge" id="cartBadge">{{ $cartCount }}</span>
                    @endif
                </a>
            </li>
            <li><a href="{{ route('riwayat') }}"><i class="fas fa-history nav-icon"></i><span> Riwayat</span></a></li>
            
            @guest
                <li><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt nav-icon"></i><span> Login</span></a></li>
            @else
                <!-- Dropdown Profil -->
                <li class="dropdown" id="profileDropdown">
                    <a href="javascript:void(0)" class="dropdown-toggle" onclick="toggleProfileDropdown()">
                        <i class="fas fa-user nav-icon"></i>
                        <span>{{ Auth::user()->name }}</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ route('profil') }}">
                                <i class="fas fa-user-circle"></i><span> Profil Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('password.edit') }}">
                                <i class="fas fa-key"></i><span> Ganti Password</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i><span> Logout</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            @endguest
        </ul>
    </nav>
    <button class="hamburger" onclick="toggleNav()"><i class="fa fa-bars"></i></button>
</header>

<script>
function toggleNav() {
    document.getElementById('mainNav').classList.toggle('nav-active');
}
function toggleProfileDropdown() {
    document.querySelector("#profileDropdown .dropdown-menu").classList.toggle("show");
}
document.addEventListener("click", function(e) {
    const dropdown = document.getElementById("profileDropdown");
    if (dropdown && !dropdown.contains(e.target)) {
        const menu = dropdown.querySelector(".dropdown-menu");
        if (menu) menu.classList.remove("show");
    }
});
function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    }
}
</script>
