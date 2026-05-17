<header class="site-header">
    <div class="container header-content">
        
        {{-- 1. LOGO --}}
        <a href="{{ url('/') }}" class="logo-container">
            <img src="{{ asset('aset/logo.png') }}" alt="Logo BPBD">
        </a>

        {{-- 2. MENU NAVIGASI UTAMA --}}
        <nav class="main-nav" id="mainNav">
            <button class="mobile-close" onclick="document.getElementById('mainNav').classList.remove('active')">
                <i class="fas fa-times"></i>
            </button>
            <ul>
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Beranda
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="dropdown-toggle {{ request()->is('profil/*') ? 'active' : '' }}">
                        Profil <i class="fas fa-chevron-down" style="font-size:0.65rem"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('profil/sejarah') }}">Sejarah & Visi Misi</a></li>
                        <li><a href="{{ url('profil/struktur') }}">Struktur Organisasi</a></li>
                        <li><a href="{{ url('profil/pegawai') }}">Data Pegawai</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="dropdown-toggle {{ request()->is('bidang/*') ? 'active' : '' }}">
                        Bidang <i class="fas fa-chevron-down" style="font-size:0.65rem"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/bidang/pencegahan') }}">Pencegahan & Kesiapsiagaan</a></li>
                        <li><a href="{{ url('/bidang/kedaruratan') }}">Kedaruratan & Logistik</a></li>
                        <li><a href="{{ url('/bidang/rehabilitasi') }}">Rehabilitasi & Rekonstruksi</a></li>
                        <li><a href="{{ url('/bidang/sekretariat') }}">Sekretariat</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/berita') }}" class="{{ request()->is('berita*') ? 'active' : '' }}">Berita</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="dropdown-toggle {{ request()->is('gallery/*') ? 'active' : '' }}">
                        Galeri <i class="fas fa-chevron-down" style="font-size:0.65rem"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/gallery/foto') }}">Foto</a></li>
                        <li><a href="{{ url('/gallery/video') }}">Video</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="dropdown-toggle {{ request()->is('informasi/*') ? 'active' : '' }}">
                        Informasi <i class="fas fa-chevron-down" style="font-size:0.65rem"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/informasi/peringatan-dini') }}">Peringatan Dini</a></li>
                        <li><a href="{{ url('/informasi/dokumen') }}">Dokumen</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/pelayanan-publik') }}" class="{{ request()->is('pelayanan-publik') ? 'active' : '' }}">Layanan</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/kontak') }}" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
                </li>
            </ul>
        </nav>

        {{-- 3. USER ACTION + MOBILE TOGGLE --}}
        <div style="display:flex; align-items:center; gap:0.5rem;">
            <div class="user-actions">
                @auth
                    <div class="nav-item dropdown">
                        <a class="dropdown-toggle" style="cursor: pointer;">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }} <i class="fas fa-chevron-down" style="font-size:0.6rem"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a href="{{ route('profile.edit') }}">Edit Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); this.closest('form').submit();">
                                        Log Out
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
            <button class="mobile-toggle" onclick="document.getElementById('mainNav').classList.add('active')">
                <i class="fas fa-bars"></i>
            </button>
        </div>

    </div>
</header>