{{-- Mobile Overlay --}}
<div id="sidebar-overlay" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden" onclick="toggleSidebar()"></div>

<aside id="admin-sidebar" class="w-[260px] h-screen fixed left-0 top-0 bg-sidebar text-slate-400 z-50 flex flex-col font-sans transition-transform duration-300 lg:translate-x-0 -translate-x-full lg:translate-x-0">
    
    {{-- HEADER --}}
    <div class="h-[60px] flex items-center gap-3 px-5 border-b border-white/[0.06]">
        <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center shadow-sm flex-shrink-0">
            <img src="{{ asset('aset/logo.png') }}" alt="Logo" class="h-6 w-auto">
        </div>
        <div class="min-w-0">
            <span class="block font-bold text-white text-sm leading-tight truncate">BPBD Lambar</span>
            <span class="block text-[10px] text-slate-500 font-medium">Admin Panel</span>
        </div>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 py-5 px-3 space-y-1 overflow-y-auto sidebar-scroll">
        
        <div class="px-3 mb-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">
            Menu
        </div>

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" 
           class="group flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
           {{ request()->routeIs('dashboard') 
              ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' 
              : 'hover:bg-white/[0.06] hover:text-white' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors
                {{ request()->routeIs('dashboard') ? 'bg-white/20' : 'bg-white/[0.04] group-hover:bg-white/[0.08]' }}">
                <i class="fas fa-th-large text-xs"></i>
            </div>
            <span class="font-medium text-[13px]">Dashboard</span>
        </a>

        {{-- Berita --}}
        <a href="{{ route('admin.berita.index') }}" 
           class="group flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
           {{ request()->routeIs('admin.berita.*') 
              ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' 
              : 'hover:bg-white/[0.06] hover:text-white' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors
                {{ request()->routeIs('admin.berita.*') ? 'bg-white/20' : 'bg-white/[0.04] group-hover:bg-white/[0.08]' }}">
                <i class="fas fa-newspaper text-xs"></i>
            </div>
            <span class="font-medium text-[13px]">Berita</span>
        </a>

        {{-- Dokumen --}}
        <a href="{{ route('admin.dokumen.index') }}" 
           class="group flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
           {{ request()->routeIs('admin.dokumen.*') 
              ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' 
              : 'hover:bg-white/[0.06] hover:text-white' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors
                {{ request()->routeIs('admin.dokumen.*') ? 'bg-white/20' : 'bg-white/[0.04] group-hover:bg-white/[0.08]' }}">
                <i class="fas fa-file-alt text-xs"></i>
            </div>
            <span class="font-medium text-[13px]">Dokumen</span>
        </a>

        {{-- Pegawai --}}
        <a href="{{ route('admin.pegawai.index') }}" 
           class="group flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
           {{ request()->routeIs('admin.pegawai.*') 
              ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' 
              : 'hover:bg-white/[0.06] hover:text-white' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors
                {{ request()->routeIs('admin.pegawai.*') ? 'bg-white/20' : 'bg-white/[0.04] group-hover:bg-white/[0.08]' }}">
                <i class="fas fa-users text-xs"></i>
            </div>
            <span class="font-medium text-[13px]">Pegawai</span>
        </a>

        {{-- Galeri --}}
        <a href="{{ route('admin.gallery.index') }}" 
           class="group flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
           {{ request()->routeIs('admin.gallery.*') 
              ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' 
              : 'hover:bg-white/[0.06] hover:text-white' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors
                {{ request()->routeIs('admin.gallery.*') ? 'bg-white/20' : 'bg-white/[0.04] group-hover:bg-white/[0.08]' }}">
                <i class="fas fa-images text-xs"></i>
            </div>
            <span class="font-medium text-[13px]">Galeri</span>
        </a>

    </nav>

    {{-- FOOTER --}}
    <div class="p-3 border-t border-white/[0.06]">
        <a href="{{ url('/') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 bg-white/[0.04] hover:bg-white/[0.08] text-slate-400 hover:text-white rounded-lg text-xs font-medium transition-all duration-200">
            <i class="fas fa-external-link-alt text-[10px]"></i>
            <span>Lihat Website</span>
        </a>
    </div>

</aside>