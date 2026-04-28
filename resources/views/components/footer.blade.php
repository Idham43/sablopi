<!-- resources/views/components/footer.blade.php -->

<style>
.footer {
    background: #000; /* Hitam elegan */
    color: white;
    padding: 40px 20px 20px;
    font-family: 'Poppins', sans-serif;
}

.footer-content {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 40px;
    max-width: 1200px;
    margin: auto;
}

.footer-section {
    text-align: center;
    flex: 1 1 250px;
}

.footer-section h4 {
    margin-bottom: 20px;
    font-size: 18px;
    color: #ffffffff; /* Gold aksen */
    position: relative;
    padding-bottom: 5px;
}

.footer-section h4::after {
    content: "";
    display: block;
    width: 40px;
    height: 2px;
    background: #FFD700;
    margin: 8px auto 0;
}

.footer-section ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-section li {
    margin: 8px 0;
}

.footer-section a {
    text-decoration: none;
    color: white;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.footer-section a:hover {
    color: #FFD700;
    transform: translateX(4px);
}

.payment-methods {
    display: flex;
    justify-content: center;
     background: white:
    flex-wrap: wrap;
    gap: 15px;
}

.payment-item {
    display: flex;
    align-items: center;
    gap: 6px;
    background: white:;
    padding: 6px 12px;
    border-radius: 8px;
}

.contact-info p {
    margin: 6px 0;
    line-height: 1.5;
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.social-links a {
    font-size: 20px;
    color: white;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    transition: 0.3s;
}

.social-links a:hover {
    background: #FFD700;
    color: black;
}

.footer-bottom {
    text-align: center;
    margin-top: 30px;
    padding-top: 15px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 14px;
    color: rgba(255,255,255,0.8);
}
</style>

<footer class="footer">
    <div class="footer-content">
        <!-- Quick Links -->
        <div class="footer-section quick-links">
            <h4><i class="fas fa-link"></i> Quick Links</h4>
            <ul>
                <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="{{ route('home') }}#main-gallery"><i class="fas fa-palette"></i> Desain</a></li>
                <li><a href="{{ route('riwayat') }}"><i class="fas fa-history"></i> Riwayat</a></li>
            </ul>
        </div>

        <!-- Payment Methods -->
        <div class="footer-section">
            <h4><i class="fas fa-credit-card"></i> Pembayaran</h4>
            <div class="payment-methods">
                <div class="payment-item">
                    <i class="fas fa-mobile-alt" style="color: #118EEA;"></i>
                    <span>DANA</span>
                </div>
                <div class="payment-item">
                    <i class="fas fa-motorcycle" style="color: #00AED6;"></i>
                    <span>GoPay</span>
                </div>
                <div class="payment-item">
                    <i class="fas fa-university" style="color: #003d7a;"></i>
                    <span>BCA</span>
                </div>
                <div class="payment-item">
                    <i class="fas fa-qrcode" style="color: #FF6B35;"></i>
                    <span>QRIS</span>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="footer-section contact-info">
            <h4><i class="fas fa-info-circle"></i> Kontak</h4>
            <p><i class="fas fa-map-marker-alt"></i> ODDI DESIGN, Jl. Kp. Sawah, RT.002/RW.003, Lengkong Kulon, Kec. Pagedangan, Kabupaten Tangerang, Banten 15331</p>
            <p><i class="fas fa-clock"></i> Sen-Sab: 08.00–22.00</p>
            <p><i class="fas fa-phone"></i> 0821-1271-4140</p>
            <p><i class="fas fa-envelope"></i> oddidesignproject@gmail.com</p>
        </div>

        <!-- Social Media -->
        <div class="footer-section">
            <h4><i class="fas fa-share-alt"></i> Follow Us</h4>
            <div class="social-links"> 
                <a href="https://wa.me/6281234567890" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="https://instagram.com/username" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="mailto:info@perusahaan.com" title="Email"><i class="fas fa-envelope"></i></a>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <p>&copy; 2025 Oddi Design. All rights reserved.</p>
    </div>
</footer>
