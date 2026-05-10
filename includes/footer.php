<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">🤲 حرفة</div>
                <p style="color:var(--text-secondary);font-size:0.9rem;max-width:300px;">
                    أول ماركت بليس مصري للأشغال اليدوية من طلبة الجامعات. كل منتج عندنا محصلش بالصدفة، ده حد حطّ فيه قلبه وموهبته.
                </p>
            </div>
            <div>
                <h4>روابط سريعة</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">الرئيسية</a></li>
                    <li><a href="<?= SITE_URL ?>/products.php">المنتجات</a></li>
                    <li><a href="<?= SITE_URL ?>/cart.php">السلة</a></li>
                </ul>
            </div>
            <div>
                <h4>حسابك</h4>
                <ul>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="<?= SITE_URL ?>/login.php">تسجيل دخول</a></li>
                        <li><a href="<?= SITE_URL ?>/register.php">حساب جديد</a></li>
                    <?php else: ?>
                        <li><a href="<?= SITE_URL ?>/profile.php">حسابي</a></li>
                        <li><a href="<?= SITE_URL ?>/orders.php">طلباتي</a></li>
                        <li><a href="<?= SITE_URL ?>/logout.php">تسجيل خروج</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h4>تواصل معانا</h4>
                <ul>
                    <li><i class="fas fa-envelope" style="color:var(--accent-gold);margin-left:8px;"></i> info@herfa.com</li>
                    <li><i class="fas fa-phone" style="color:var(--accent-gold);margin-left:8px;"></i> 01000000000</li>
                    <li style="display:flex;gap:15px;margin-top:15px;">
                        <a href="#" style="color:var(--text-secondary);font-size:1.2rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color:var(--text-secondary);font-size:1.2rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color:var(--text-secondary);font-size:1.2rem;"><i class="fab fa-twitter"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> حرفة — كل الحقوق محفوظة ❤️ صنع بحب من طلبة مصر</p>
        </div>
    </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
