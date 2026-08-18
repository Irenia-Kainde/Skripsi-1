<style>
    .footer-premium {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #94a3b8;
        padding: 40px 0 20px;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .footer-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #10b981, #3b82f6, #f59e0b, #10b981);
        background-size: 300% 100%;
        animation: footer-gradient 6s ease infinite;
    }
    @keyframes footer-gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .footer-brand img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 2px solid rgba(255,255,255,0.15);
        padding: 2px;
        background: rgba(255,255,255,0.05);
    }
    .footer-brand h5 {
        font-weight: 700;
        font-size: 1rem;
        color: #f8fafc;
        margin-bottom: 2px;
    }
    .footer-brand p {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-bottom: 0;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }
    .footer-desc {
        font-size: 0.8rem;
        line-height: 1.6;
        color: #64748b;
        margin-top: 12px;
        max-width: 320px;
    }
    .footer-title {
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #f8fafc;
        margin-bottom: 16px;
        position: relative;
        padding-bottom: 8px;
    }
    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 24px;
        height: 2px;
        background: #3b82f6;
        border-radius: 2px;
    }
    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 0.82rem;
    }
    .footer-contact-item .contact-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(59, 130, 246, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
        color: #60a5fa;
    }
    .footer-contact-item span {
        line-height: 1.5;
        color: #94a3b8;
    }
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.06);
        margin-top: 30px;
        padding-top: 16px;
        font-size: 0.78rem;
        color: #64748b;
    }
    .creator-badge {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 4px 12px;
        border-radius: 50px;
        font-weight: 500;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .creator-badge span {
        color: #ffca2c;
        font-weight: 600;
    }
</style>

<footer class="footer-premium">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <!-- Brand & Info -->
            <div class="col-lg-5 col-md-6">
                <div class="footer-brand d-flex align-items-center gap-3 mb-2">
                    <img src="./logo.png" alt="Logo">
                    <div>
                        <h5>Dinas Pangan</h5>
                        <p>Kota Tomohon</p>
                    </div>
                </div>
                <p class="footer-desc">
                    Sistem Monitoring & Forecasting Pasokan Beras untuk mendukung ketahanan pangan dan stabilitas harga di Kota Tomohon.
                </p>
            </div>

            <!-- Kontak & Lokasi -->
            <div class="col-lg-5 col-md-6">
                <div class="footer-title">Kontak & Lokasi</div>
                <div class="footer-contact-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <span>Jl. Raya Tomohon, Kota Tomohon, Sulawesi Utara</span>
                </div>
                <div class="footer-contact-item">
                    <div class="contact-icon"><i class="fas fa-phone"></i></div>
                    <span>(0431) 123-456</span>
                </div>
                <div class="footer-contact-item">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <span>dinaspangan@tomohon.go.id</span>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>&copy; <?= date('Y'); ?> Dinas Pangan Kota Tomohon. All rights reserved.</span>
            <div class="creator-badge">
                <i class="fas fa-code text-warning"></i> Dibuat oleh <span>Irenia Kainde</span>
            </div>
        </div>
    </div>
</footer>
