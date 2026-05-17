document.addEventListener('DOMContentLoaded', function() {
    fetchDataGempa();
    // Auto-refresh setiap 60 detik
    setInterval(fetchDataGempa, 60000);
});

const gempaContainer = document.getElementById('gempa-widget');

// Helper: Format waktu menjadi "relatif" (misal: "5 menit lalu")
function formatWaktuRelatif(tanggalStr, jamStr) {
    try {
        // Format BMKG: "17 Mei 2026", "09:30:15 WIB"
        const bulanMap = {
            'Jan':'01','Feb':'02','Mar':'03','Apr':'04','Mei':'05','Jun':'06',
            'Jul':'07','Agu':'08','Sep':'09','Okt':'10','Nov':'11','Des':'12'
        };
        const parts = tanggalStr.split(' ');
        const day = parts[0].padStart(2, '0');
        const month = bulanMap[parts[1]] || '01';
        const year = parts[2];
        const time = jamStr.replace(' WIB', '').replace(' WITA', '').replace(' WIT', '');
        const dateObj = new Date(`${year}-${month}-${day}T${time}+07:00`);
        const now = new Date();
        const diffMs = now - dateObj;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);

        if (diffMins < 1) return 'Baru saja';
        if (diffMins < 60) return `${diffMins} menit lalu`;
        if (diffHours < 24) return `${diffHours} jam lalu`;
        if (diffDays < 7) return `${diffDays} hari lalu`;
        return `${tanggalStr}`;
    } catch(e) {
        return `${tanggalStr}, ${jamStr}`;
    }
}

// Helper: Tentukan level keparahan berdasarkan magnitudo
function getMagnitudeLevel(mag) {
    const m = parseFloat(mag);
    if (m >= 7.0) return { label: 'Sangat Kuat', color: '#7f1d1d', bg: '#fef2f2', border: '#fca5a5', icon: 'fas fa-exclamation-triangle' };
    if (m >= 5.0) return { label: 'Kuat', color: '#dc2626', bg: '#fef2f2', border: '#fca5a5', icon: 'fas fa-exclamation-circle' };
    if (m >= 3.0) return { label: 'Sedang', color: '#d97706', bg: '#fffbeb', border: '#fcd34d', icon: 'fas fa-info-circle' };
    return { label: 'Ringan', color: '#059669', bg: '#ecfdf5', border: '#6ee7b7', icon: 'fas fa-check-circle' };
}

// Fungsi utama untuk mengambil data
async function fetchDataGempa() {
    if (gempaContainer && gempaContainer.innerHTML.includes('loading-text')) {
        gempaContainer.innerHTML = '<p class="gempa-loading"><i class="fas fa-spinner fa-spin"></i> Memuat data gempa terkini...</p>';
    }

    try {
        const response = await fetch('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        const data = await response.json();
        const gempa = data.Infogempa.gempa;
        renderData(gempa);
    } catch (error) {
        console.error("Gagal mengambil data gempa:", error);
        if (gempaContainer) {
            gempaContainer.innerHTML = `
                <div class="gempa-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p><strong>Gagal memuat data</strong></p>
                    <p style="font-size:0.82rem;margin-top:0.25rem;">Periksa koneksi internet Anda atau coba beberapa saat lagi.</p>
                    <button onclick="fetchDataGempa()" class="gempa-retry-btn">
                        <i class="fas fa-redo"></i> Coba Lagi
                    </button>
                </div>`;
        }
    }
}

// Render data gempa dengan tampilan yang ramah masyarakat
function renderData(gempa) {
    if (!gempaContainer) return;

    const shakemapUrl = gempa.Shakemap ? `https://data.bmkg.go.id/DataMKG/TEWS/${gempa.Shakemap}` : null;
    const isTsunami = !gempa.Potensi.toLowerCase().includes('tidak');
    const magLevel = getMagnitudeLevel(gempa.Magnitude);
    const waktuRelatif = formatWaktuRelatif(gempa.Tanggal, gempa.Jam);

    const htmlContent = `
        <div class="gempa-card-modern">
            <!-- Header: Magnitude besar + Level -->
            <div class="gempa-mag-header" style="background:${magLevel.bg}; border:1px solid ${magLevel.border};">
                <div class="gempa-mag-circle" style="background:${magLevel.color};">
                    <span class="gempa-mag-number">${gempa.Magnitude}</span>
                    <span class="gempa-mag-unit">SR</span>
                </div>
                <div class="gempa-mag-info">
                    <span class="gempa-mag-label" style="color:${magLevel.color};">
                        <i class="${magLevel.icon}"></i> Gempa ${magLevel.label}
                    </span>
                    <span class="gempa-mag-time">
                        <i class="far fa-clock"></i> ${waktuRelatif}
                    </span>
                </div>
            </div>

            <!-- Detail Info Grid -->
            <div class="gempa-info-grid">
                <div class="gempa-info-item">
                    <div class="gempa-info-icon" style="background:linear-gradient(135deg,#3b82f6,#60a5fa);">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <span class="gempa-info-label">Waktu Kejadian</span>
                        <span class="gempa-info-value">${gempa.Tanggal}</span>
                        <span class="gempa-info-sub">${gempa.Jam}</span>
                    </div>
                </div>
                <div class="gempa-info-item">
                    <div class="gempa-info-icon" style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);">
                        <i class="fas fa-arrows-alt-v"></i>
                    </div>
                    <div>
                        <span class="gempa-info-label">Kedalaman</span>
                        <span class="gempa-info-value">${gempa.Kedalaman}</span>
                    </div>
                </div>
                <div class="gempa-info-item gempa-info-location">
                    <div class="gempa-info-icon" style="background:linear-gradient(135deg,#e8651a,#ff7a2e);">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <span class="gempa-info-label">Lokasi Pusat Gempa</span>
                        <span class="gempa-info-value">${gempa.Wilayah}</span>
                        <span class="gempa-info-sub">${gempa.Lintang}, ${gempa.Bujur}</span>
                    </div>
                </div>
            </div>

            <!-- Status Tsunami -->
            <div class="gempa-tsunami-badge ${isTsunami ? 'gempa-tsunami-yes' : 'gempa-tsunami-no'}">
                <i class="fas ${isTsunami ? 'fa-exclamation-triangle' : 'fa-shield-alt'}"></i>
                <span>${gempa.Potensi}</span>
            </div>

            <!-- Peta Guncangan -->
            ${shakemapUrl ? `
            <details class="gempa-shakemap-details">
                <summary>
                    <i class="fas fa-map"></i> Lihat Peta Guncangan (Shakemap)
                </summary>
                <div class="gempa-shakemap-img">
                    <a href="${shakemapUrl}" target="_blank" rel="noopener noreferrer">
                        <img src="${shakemapUrl}" alt="Peta Guncangan Gempa" loading="lazy">
                    </a>
                </div>
            </details>
            ` : ''}

            <!-- Footer -->
            <div class="gempa-card-footer">
                <span><i class="fas fa-broadcast-tower"></i> Sumber: BMKG Indonesia</span>
                <span class="gempa-live-dot"></span>
                <span>Data real-time</span>
            </div>
        </div>
    `;

    gempaContainer.innerHTML = htmlContent;
}