
<footer class="footer">
    <div class="footer-grid">
        <div>
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                <div class="brand-icon">🕌</div>
                <div class="brand-text">
                    <span class="brand-name" style="color:white;font-size:1.2rem;">Katsina Tourism</span>
                    <span class="brand-tagline" style="font-size:0.7rem;">Ancient City Awaits</span>
                </div>
            </div>
            <p style="font-size:0.9rem;line-height:1.8;margin-bottom:20px;">Discover the rich cultural heritage, historical monuments, and natural beauty of Katsina State — one of Nigeria's most fascinating destinations.</p>
            <div style="display:flex;gap:12px;">
                <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:background 0.2s;" onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fab fa-facebook-f"></i></a>
                <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:background 0.2s;" onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fab fa-twitter"></i></a>
                <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:background 0.2s;" onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fab fa-instagram"></i></a>
                <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:background 0.2s;" onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <div>
            <h4 class="footer-title">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="index.php"><i class="fas fa-chevron-right" style="font-size:0.7rem;margin-right:6px;"></i>Home</a></li>
                <li><a href="attractions.php"><i class="fas fa-chevron-right" style="font-size:0.7rem;margin-right:6px;"></i>Attractions</a></li>
                <li><a href="hotels.php"><i class="fas fa-chevron-right" style="font-size:0.7rem;margin-right:6px;"></i>Hotels</a></li>
                <li><a href="packages.php"><i class="fas fa-chevron-right" style="font-size:0.7rem;margin-right:6px;"></i>Tour Packages</a></li>
                <li><a href="book.php"><i class="fas fa-chevron-right" style="font-size:0.7rem;margin-right:6px;"></i>Book Now</a></li>
                <li><a href="contact.php"><i class="fas fa-chevron-right" style="font-size:0.7rem;margin-right:6px;"></i>Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h4 class="footer-title">Destinations</h4>
            <ul class="footer-links">
                <li><a href="#">Katsina City</a></li>
                <li><a href="#">Daura</a></li>
                <li><a href="#">Dutsin-Ma</a></li>
                <li><a href="#">Ingawa</a></li>
                <li><a href="#">Mani</a></li>
                <li><a href="#">Jibia</a></li>
            </ul>
        </div>

        <div>
            <h4 class="footer-title">Contact Info</h4>
            <ul class="footer-links" style="display:flex;flex-direction:column;gap:10px;">
                <li style="display:flex;gap:10px;align-items:flex-start;">
                    <i class="fas fa-map-marker-alt" style="color:var(--gold);margin-top:3px;"></i>
                    <span>Katsina State Ministry of Tourism, Culture & Hospitality, Katsina City, Nigeria</span>
                </li>
                <li style="display:flex;gap:10px;align-items:center;">
                    <i class="fas fa-phone" style="color:var(--gold);"></i>
                    <span>+234 064 123 4567</span>
                </li>
                <li style="display:flex;gap:10px;align-items:center;">
                    <i class="fas fa-envelope" style="color:var(--gold);"></i>
                    <span>info@katsinatourism.gov.ng</span>
                </li>
                <li style="display:flex;gap:10px;align-items:center;">
                    <i class="fas fa-clock" style="color:var(--gold);"></i>
                    <span>Mon - Fri: 8am - 5pm</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Katsina State Tourism Board. All Rights Reserved.</p>
        <p>Designed for Katsina State Government of Nigeria 🇳🇬</p>
    </div>
</footer>

<script>
// Mobile menu toggle
document.querySelector('.hamburger').addEventListener('click', function() {
    const nav = document.querySelector('.nav-links');
    if (nav.style.display === 'flex') {
        nav.style.display = 'none';
    } else {
        nav.style.cssText = 'display:flex;flex-direction:column;position:absolute;top:70px;left:0;right:0;background:white;padding:20px;box-shadow:0 8px 24px rgba(0,0,0,0.1);z-index:999;';
    }
});

// Auto-hide flash messages
setTimeout(() => {
    const flash = document.querySelector('.flash-msg');
    if (flash) {
        flash.style.opacity = '0';
        flash.style.transition = 'opacity 0.5s';
        setTimeout(() => flash.remove(), 500);
    }
}, 4000);
</script>
</body>
</html>
