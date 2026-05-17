@extends('layouts.app')
@section('title', 'Kontak Kami')
@section('content')

<section class="page-title-section" style="background-image: linear-gradient(135deg, rgba(15,27,45,0.8), rgba(30,58,95,0.6)), url('{{ asset('aset/slider-2.jpg') }}');">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <p>Kami siap menerima laporan, pertanyaan, dan masukan dari Anda 24 jam.</p>
    </div>
</section>

<section class="page-content-section">
    <div class="container">
        <div class="contact-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: flex-start;">

            {{-- Kolom Kiri: Info Kontak & Peta --}}
            <div class="animate-on-scroll">
                <div class="main-content" style="margin-bottom:1.5rem;">
                    <h2><i class="fas fa-info-circle" style="color:var(--accent-blue);margin-right:0.5rem;"></i>Informasi Kontak</h2>
                    
                    <div style="display:flex; flex-direction:column; gap:1.25rem;">
                        <div style="display:flex; align-items:flex-start; gap:1rem; padding:1rem; background:var(--bg-section); border-radius:10px;">
                            <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,var(--accent-orange),var(--accent-orange-hover));display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <strong style="font-size:0.9rem;">Alamat Kantor</strong>
                                <p style="font-size:0.88rem; color:#64748b; margin-top:0.25rem;">Jl. Mawar No. 5, Way Mengaku, Kecamatan Balik Bukit, Liwa, Kabupaten Lampung Barat</p>
                            </div>
                        </div>

                        <div style="display:flex; align-items:flex-start; gap:1rem; padding:1rem; background:var(--bg-section); border-radius:10px;">
                            <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,var(--accent-blue),var(--accent-blue-light));display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <strong style="font-size:0.9rem;">Kontak Darurat (24 Jam)</strong>
                                <p style="font-size:0.88rem; color:#64748b; margin-top:0.25rem;">
                                    <a href="tel:08117287288" style="color:var(--accent-orange); font-weight:600;">08117287288</a>
                                </p>
                            </div>
                        </div>

                        <div style="display:flex; align-items:flex-start; gap:1rem; padding:1rem; background:var(--bg-section); border-radius:10px;">
                            <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,var(--accent-orange),var(--accent-orange-hover));display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <strong style="font-size:0.9rem;">Email Resmi</strong>
                                <p style="font-size:0.88rem; color:#64748b; margin-top:0.25rem;">
                                    <a href="mailto:pusdalops.lambar@gmail.com" style="color:var(--accent-blue);">pusdalops.lambar@gmail.com</a>
                                </p>
                            </div>
                        </div>

                        <div style="display:flex; align-items:flex-start; gap:1rem; padding:1rem; background:var(--bg-section); border-radius:10px;">
                            <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg, #E4405F, #fd1d1d);display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div>
                                <strong style="font-size:0.9rem;">Instagram</strong>
                                <p style="font-size:0.88rem; color:#64748b; margin-top:0.25rem;">
                                    <a href="https://www.instagram.com/pusdalops.pb.bpbd_lambar" target="_blank" style="color:var(--accent-orange);">@pusdalops.pb.bpbd_lambar</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="main-content" style="padding:0; overflow:hidden;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d810.7437678466487!2d104.05864447025634!3d-5.018062795822504!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e478f1c90763ed1%3A0x5aaf8c45a40f3f92!2sBPBD%20KAB.%20LAMPUNG%20BARAT!5e1!3m2!1sen!2sid!4v1763579580572!5m2!1sen!2sid" width="100%" height="300" style="border:0; display:block;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            {{-- Kolom Kanan: Form Kontak --}}
            <div class="main-content animate-on-scroll">
                <h2><i class="fas fa-paper-plane" style="color:var(--accent-orange);margin-right:0.5rem;"></i>Kirim Pesan Langsung</h2>
                <p style="color:#64748b; font-size:0.9rem; margin-bottom:1.5rem;">Pesan Anda akan dikirim langsung ke email BPBD Lampung Barat. Kami akan merespons secepatnya.</p>
                
                <form id="contactForm" onsubmit="return sendEmail(event)">
                    {{-- Hidden field untuk EmailJS --}}
                    <input type="hidden" name="to_email" value="eristkha@gmail.com">

                    <div style="margin-bottom: 1.25rem;">
                        <label for="contact-name" style="display: block; font-weight: 600; margin-bottom: 0.4rem; font-size:0.9rem;">Nama Lengkap</label>
                        <input type="text" id="contact-name" name="from_name" required placeholder="Masukkan nama lengkap Anda" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 0.9rem; transition: all 0.3s; outline:none; background:white;" onfocus="this.style.borderColor='var(--accent-blue)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.1)'" onblur="this.style.borderColor='var(--border-color)';this.style.boxShadow='none'">
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label for="contact-email" style="display: block; font-weight: 600; margin-bottom: 0.4rem; font-size:0.9rem;">Alamat Email</label>
                        <input type="email" id="contact-email" name="from_email" required placeholder="contoh@email.com" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 0.9rem; transition: all 0.3s; outline:none; background:white;" onfocus="this.style.borderColor='var(--accent-blue)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.1)'" onblur="this.style.borderColor='var(--border-color)';this.style.boxShadow='none'">
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label for="contact-subject" style="display: block; font-weight: 600; margin-bottom: 0.4rem; font-size:0.9rem;">Subjek</label>
                        <input type="text" id="contact-subject" name="subject" required placeholder="Subjek pesan" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 0.9rem; transition: all 0.3s; outline:none; background:white;" onfocus="this.style.borderColor='var(--accent-blue)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.1)'" onblur="this.style.borderColor='var(--border-color)';this.style.boxShadow='none'">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="contact-message" style="display: block; font-weight: 600; margin-bottom: 0.4rem; font-size:0.9rem;">Pesan Anda</label>
                        <textarea id="contact-message" name="message" rows="5" required placeholder="Tulis pesan Anda di sini..." style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 0.9rem; resize: vertical; transition: all 0.3s; outline:none; background:white;" onfocus="this.style.borderColor='var(--accent-blue)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.1)'" onblur="this.style.borderColor='var(--border-color)';this.style.boxShadow='none'"></textarea>
                    </div>

                    <button type="submit" id="submitBtn" class="news-button" style="border: none; cursor: pointer; width:100%; text-align:center; padding:0.85rem; font-size:0.95rem; border-radius:10px; position:relative;">
                        <span id="btnText"><i class="fas fa-paper-plane" style="margin-right:0.5rem;"></i> Kirim Pesan</span>
                        <span id="btnLoading" style="display:none;"><i class="fas fa-spinner fa-spin" style="margin-right:0.5rem;"></i> Mengirim...</span>
                    </button>
                </form>

                {{-- Success State --}}
                <div id="formSuccess" style="display:none; padding:1.5rem; background:linear-gradient(135deg,#ecfdf5,#d1fae5); border:1px solid #6ee7b7; border-radius:12px; margin-top:1rem; text-align:center;">
                    <div style="width:56px;height:56px;border-radius:50%;background:#10b981;display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem;">
                        <i class="fas fa-check" style="color:white; font-size:1.5rem;"></i>
                    </div>
                    <p style="color:#065f46; font-weight:700; font-size:1.05rem;">Pesan Berhasil Dikirim!</p>
                    <p style="color:#047857; font-size:0.88rem; margin-top:0.4rem;">Terima kasih telah menghubungi kami. Tim BPBD akan merespons pesan Anda secepatnya.</p>
                    <button onclick="resetForm()" style="margin-top:1rem; padding:0.6rem 1.5rem; border:1px solid #6ee7b7; border-radius:8px; background:white; color:#065f46; font-weight:600; font-size:0.85rem; cursor:pointer; font-family:'Inter',sans-serif;">
                        <i class="fas fa-redo" style="margin-right:0.4rem;"></i> Kirim Pesan Lagi
                    </button>
                </div>

                {{-- Error State --}}
                <div id="formError" style="display:none; padding:1rem; background:#fef2f2; border:1px solid #fca5a5; border-radius:10px; margin-top:1rem; text-align:center;">
                    <i class="fas fa-exclamation-circle" style="color:#dc2626; font-size:1.25rem; margin-bottom:0.5rem;"></i>
                    <p style="color:#991b1b; font-weight:600;">Gagal mengirim pesan.</p>
                    <p id="errorDetail" style="color:#b91c1c; font-size:0.85rem; margin-top:0.25rem;"></p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
{{-- EmailJS SDK --}}
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script>
    // ===================================================================
    // KONFIGURASI EMAIL JS
    // ===================================================================
    // Untuk mengaktifkan pengiriman email langsung, ikuti langkah berikut:
    // 1. Buat akun gratis di https://www.emailjs.com/
    // 2. Tambahkan Email Service (Gmail) dan catat SERVICE_ID
    // 3. Buat Email Template dengan variabel: @{{ from_name }}, @{{ from_email }}, @{{ subject }}, @{{ message }}, @{{ to_email }}
    // 4. Ambil Public Key dari Account > API Keys
    // 5. Isi 3 nilai di bawah ini:
    // ===================================================================
    const EMAILJS_PUBLIC_KEY  = '';  // Contoh: 'abc123xyz'
    const EMAILJS_SERVICE_ID  = '';  // Contoh: 'service_bpbd'
    const EMAILJS_TEMPLATE_ID = '';  // Contoh: 'template_kontak'
    
    // Email tujuan untuk uji coba
    const TARGET_EMAIL = 'eristkha@gmail.com';

    // Inisialisasi EmailJS jika key tersedia
    if (EMAILJS_PUBLIC_KEY) {
        emailjs.init({ publicKey: EMAILJS_PUBLIC_KEY });
    }

    function sendEmail(e) {
        e.preventDefault();
        
        const form = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnLoading = document.getElementById('btnLoading');
        const formSuccess = document.getElementById('formSuccess');
        const formError = document.getElementById('formError');

        // Reset states
        formError.style.display = 'none';

        // Jika EmailJS belum dikonfigurasi, gunakan mailto sebagai fallback
        if (!EMAILJS_PUBLIC_KEY || !EMAILJS_SERVICE_ID || !EMAILJS_TEMPLATE_ID) {
            const name = document.getElementById('contact-name').value;
            const email = document.getElementById('contact-email').value;
            const subject = document.getElementById('contact-subject').value;
            const message = document.getElementById('contact-message').value;

            const body = `Nama: ${name}%0AEmail Pengirim: ${email}%0A%0A${message}`;
            const mailtoLink = `mailto:${TARGET_EMAIL}?subject=${encodeURIComponent(subject)}&body=${body}`;
            
            window.location.href = mailtoLink;
            
            form.style.display = 'none';
            formSuccess.style.display = 'block';
            return false;
        }

        // Tampilkan loading state
        btnText.style.display = 'none';
        btnLoading.style.display = 'inline';
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';

        // Kirim via EmailJS
        emailjs.sendForm(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, form)
            .then(function() {
                // Sukses
                form.style.display = 'none';
                formSuccess.style.display = 'block';
            })
            .catch(function(error) {
                // Error
                console.error('EmailJS Error:', error);
                formError.style.display = 'block';
                document.getElementById('errorDetail').textContent = 
                    'Silakan coba lagi atau hubungi kami langsung via telepon.';
            })
            .finally(function() {
                // Reset button
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
            });

        return false;
    }

    function resetForm() {
        const form = document.getElementById('contactForm');
        const formSuccess = document.getElementById('formSuccess');
        form.reset();
        form.style.display = 'block';
        formSuccess.style.display = 'none';
    }
</script>
@endpush