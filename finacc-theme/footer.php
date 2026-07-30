<footer id="contact" class="main-footer footer-modern footer-video-footer">
        <video class="footer-video-bg" autoplay loop muted playsinline preload="auto">
            <source src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/video/Puerto-1.mp4" type="video/mp4">
        </video>
        <div class="footer-video-overlay"></div>

        <div class="container relative-z">
            <div class="footer-top-grid">
                <!-- Column 1: Brand Logo & Mission -->
                <div class="footer-col footer-col-brand reveal-on-scroll fade-up">
                    <a href="#hero" class="footer-logo">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-black.png" alt="Finacc Logo" class="footer-logo-img">
                    </a>
                    <p class="footer-brand-desc">
                        Asesorías de alta fidelidad en contabilidad, finanzas e impuestos. Especialistas en optimización y capacitación en el módulo contable CargoWise (WiseTech Global).
                    </p>
                </div>

                <!-- Column 2: Navegación -->
                <div class="footer-col reveal-on-scroll fade-up" style="animation-delay: 0.1s;">
                    <h4 class="footer-col-title">Navegación</h4>
                    <ul class="footer-nav-list">
                        <li><a href="#hero">Inicio</a></li>
                        <li><a href="#aliado">Nosotros</a></li>
                        <li><a href="#reporting-highlight">CargoWise Services</a></li>
                        <li><a href="#cargowise">Servicios de Apoyo Empresarial</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contacto Directo & Redes -->
                <div class="footer-col footer-col-contact reveal-on-scroll fade-up" style="animation-delay: 0.3s;">
                    <h4 class="footer-col-title">Contacto Directo</h4>
                    <div class="footer-contact-items">
                        <a href="mailto:info@finacc.cl" class="contact-item-link">
                            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <span>info@finacc.cl</span>
                        </a>
                        <a href="tel:+56999213864" class="contact-item-link">
                            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <span>+56 9 9921 3864</span>
                        </a>
                        <a href="https://www.linkedin.com/in/patricia-erazo-pizarro-1017a952/" target="_blank" rel="noopener noreferrer" class="contact-item-link linkedin-btn">
                            <svg class="contact-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9v8.37H9.25V10.9H6.46M7.86 6.74a1.64 1.64 0 1 0 0 3.28 1.64 1.64 0 0 0 0-3.28z"/></svg>
                            <span>Conectar en LinkedIn &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <p class="footer-copy">&copy; <?php echo date("Y"); ?> <?php bloginfo("name"); ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Scroll to Top -->
    <button id="scroll-to-top" class="scroll-to-top-btn" aria-label="Scroll to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"></polyline></svg>
    </button>

    <?php wp_footer(); ?>
</body>
</html>
