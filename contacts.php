<?php
/**
 * Страница "Контакты"
 */
require_once 'includes/db.php';
require_once 'includes/auth_check.php';
$pageTitle = 'Контакты — «Знайка»';
$currentPage = 'contacts';
require_once 'includes/header.php';
?>

<section class="contacts-hero">
    <div class="container">
        <h1>📞 Контакты</h1>
        <p>Свяжитесь с нами любым удобным способом</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contacts-grid">
            <div class="contact-card">
                <span class="contact-card-icon">📍</span>
                <h3>Адрес</h3>
                <p>г. Бишкек, ул. Абдрахманова 150<br>2 этаж, офис 205</p>
            </div>
            <div class="contact-card">
                <span class="contact-card-icon">📞</span>
                <h3>Телефон</h3>
                <p>+996 (555) 123-456<br>+996 (700) 987-654</p>
            </div>
            <div class="contact-card">
                <span class="contact-card-icon">✉️</span>
                <h3>Email</h3>
                <p>info@znaika-center.kg<br>enroll@znaika-center.kg</p>
            </div>
            <div class="contact-card">
                <span class="contact-card-icon">🕐</span>
                <h3>Режим работы</h3>
                <p>Пн–Пт: 09:00–19:00<br>Сб–Вс: 10:00–16:00</p>
            </div>
            <div class="contact-card">
                <span class="contact-card-icon">💬</span>
                <h3>WhatsApp</h3>
                <p>+996 (555) 123-456<br>Пишите в любое время</p>
            </div>
            <div class="contact-card">
                <span class="contact-card-icon">📱</span>
                <h3>Социальные сети</h3>
                <p>Instagram: @znaika_center<br>Facebook: Знайка Бишкек</p>
            </div>
        </div>

        <div style="margin-top: 50px; text-align: center;">
            <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 20px;">📍 Как нас найти</h2>
            <div style="background: var(--color-bg-card); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-card); border: 1px solid var(--color-border);">
                <p style="color: var(--color-text-light); font-size: 1.05rem; line-height: 1.8;">
                    Наш центр расположен в центре города Бишкек, на пересечении улиц Абдрахманова и Киевской. 
                    Рядом находятся остановки общественного транспорта «ЦУМ» и «Площадь Ала-Тоо». 
                    Удобная парковка доступна во дворе здания.
                </p>
                <p style="color: var(--color-text-light); font-size: 1.05rem; line-height: 1.8; margin-top: 16px;">
                    <strong>Ориентир:</strong> здание банка «Бакай», 2 этаж. Вход со стороны двора.
                </p>
            </div>
        </div>

        <!-- CTA -->
        <div class="cta-block" style="margin-top: 50px;">
            <h2>Остались вопросы?</h2>
            <p>Позвоните нам или запишитесь на бесплатное пробное занятие!</p>
            <?php if (isLoggedIn()): ?>
                <a href="apply.php" class="btn">Записаться на курс</a>
            <?php else: ?>
                <a href="auth.php" class="btn">Зарегистрироваться</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
