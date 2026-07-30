<?php
/**
 * Template Name: Front Page Landing
 * @package FinAcc_Theme
 */
get_header();
?>

<main class="site-main-content">
        <!-- Hero Section with Background Video Wallpaper & Parallax -->
        <section id="hero" class="hero-section hero-with-video">
            <video class="hero-video-bg" autoplay loop muted playsinline preload="auto">
                <source src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/video/header_video.mp4" type="video/mp4">
            </video>
            <div class="hero-video-overlay"></div>
            
            <div class="container hero-container-center">
                <div class="hero-center-content reveal-on-scroll fade-up">
                    <h1 class="hero-title-bold">
                        Gestión contable y financiera inteligente.
                    </h1>
                    <p class="hero-subtitle-text">
                        Asesorías de alta fidelidad en contabilidad, finanzas, impuestos y remuneraciones.
                    </p>
                    <div class="hero-pill-actions">
                        <a href="#reporting-highlight" class="btn btn-pill btn-primary-blue">CargoWise Services &rarr;</a>
                        <a href="#cargowise" class="btn btn-pill btn-outline-dark">Servicios de Apoyo</a>
                    </div>
                </div>
            </div>
            
            <!-- Mouse Scroll Indicator -->
            <div class="scroll-indicator">
                <div class="mouse">
                    <div class="wheel"></div>
                </div>
                <span>Desliza para explorar</span>
            </div>
        </section>

        <!-- Section 2: Nosotros -->
        <section id="aliado" class="section-aliado section-padding">
            <div class="container">
                <!-- Story Block 1: Intro & Logística -->
                <div class="split-grid aliando-grid story-block-1">
                    <div class="split-text-content reveal-on-scroll fade-left">
                        <h2 class="split-heading-white">
                            El aliado estratégico que tu negocio necesita para crecer con control y eficiencia.
                        </h2>
                        <p class="split-paragraph-gray">
                            Guiamos a equipos en la optimización de sus procesos Contables-Financieros para el crecimiento de su Empresa, con asesorías de alta fidelidad en las distintas áreas de F&A. Cumplimiento absoluto bajo la normativa vigente.
                        </p>
                        <p class="split-paragraph-gray">
                            Certificación Profesional en sistema Multinacional CargoWise, ofreciendo capacitación y soporte especializado en el buen uso de sus módulos administrativos-contables.
                        </p>
                    </div>
                    <div class="split-images-column reveal-on-scroll fade-right">
                        <div class="split-image-wrapper zoom-on-scroll">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/port_containers.png" alt="Terminal Marítimo y Logística CargoWise" class="split-rounded-img">
                        </div>
                    </div>
                </div>

                <!-- Story Block 2: Consultores & CargoWise Expertise -->
                <div class="split-grid aliando-grid story-block-2 reverse-on-desktop">
                    <div class="split-images-column reveal-on-scroll fade-left">
                        <div class="split-image-wrapper zoom-on-scroll">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/about_us_team.png" alt="Equipo de Consultores FinAcc y CargoWise" class="split-rounded-img">
                        </div>
                        <div class="split-experience-card">
                            <div class="exp-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            </div>
                            <div class="exp-text">
                                <strong>WiseTech Academy Certified</strong>
                                <span>Operator, Specialist & Professional</span>
                            </div>
                        </div>
                    </div>
                    <div class="split-text-content reveal-on-scroll fade-right">
                        <p class="split-paragraph-gray">
                            Profesionales en Contabilidad y Administración Financiera, con experiencia en empresas de logística, tecnología y comercio internacional, liderando implementaciones de sistemas contables, auditorías internas y mejoras de procesos administrativos.
                        </p>
                        <p class="split-paragraph-gray">
                            Consultores en módulos contables de CargoWise (Receivables, Payables, Cash Book, Job Costing y General Ledger), apoyando a las empresas en la optimización de sus procesos operativo–contables y en la correcta adopción del sistema.
                        </p>
                        <p class="split-paragraph-gray">
                            Nuestro enfoque es integrar las áreas del negocio en una misma plataforma, reduciendo tiempos y aumentando la eficiencia, siempre desde una perspectiva contable experta.
                        </p>
                        <p class="split-paragraph-gray">
                            Nuestra experiencia en CargoWise se respalda por años de trabajo en el rubro, certificaciones en WiseTech Academy (Operator, Specialist & Professional) y nuestro rol como consultores externo del módulo Accounting en estos 2 últimos años, participando en implementaciones y asesorías en Chile y el extranjero.
                        </p>
                        <div class="split-action" style="margin-top: 1.5rem;">
                            <a href="#reporting-highlight" class="btn btn-pill btn-primary-blue">CargoWise Services &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: CargoWise Services -->
        <section id="reporting-highlight" class="section-blue-sector section-padding">
            <div class="container">
                <div class="section-header text-center reveal-on-scroll fade-up" style="text-align: center; max-width: 900px; margin: 0 auto 3.5rem auto;">
                    <h2 class="visual-section-title" style="font-size: 2.85rem; font-weight: 300; color: #0F172A; margin-bottom: 0.5rem; letter-spacing: -0.02em;">CargoWise</h2>
                    <h3 class="cw-subtitle-heading" style="font-size: 1.4rem; font-weight: 400; color: var(--brand-blue); margin-bottom: 1.25rem;">
                        Optimizando procesos, impulsando resultados
                    </h3>
                    <p class="visual-section-subtitle" style="font-size: 1.1rem; color: #334155; line-height: 1.7; font-weight: 300; margin-bottom: 0;">
                        Apoyamos a tu empresa en la configuración, optimización y uso de CargoWise Accounting, entregando soluciones que mejoran la eficiencia de los procesos financieros y la calidad de la información para la toma de decisiones.
                    </p>
                </div>

                <div class="minimal-dual-grid">
                    <!-- Block 1: Capacitación en Módulos -->
                    <div class="minimal-card reveal-on-scroll fade-up">
                        <div class="minimal-card-header">
                            <span class="minimal-tag-blue">📚 CAPACITACIÓN EN MÓDULOS</span>
                            <h3 class="minimal-title" style="font-size: 1.65rem;">Módulos CargoWise Accounting</h3>
                            <p class="minimal-desc" style="margin-bottom: 1.5rem;">
                                Capacitación práctica y personalizada en los principales módulos de CargoWise Accounting:
                            </p>
                            <ul class="cw-feature-list">
                                <li><strong>Maintain</strong></li>
                                <li><strong>Accounts Receivable (AR)</strong></li>
                                <li><strong>Accounts Payable (AP)</strong></li>
                                <li><strong>Cash Book</strong></li>
                                <li><strong>Job Costing</strong></li>
                                <li><strong>General Ledger</strong></li>
                                <li><strong>Budget</strong></li>
                            </ul>
                        </div>
                        <div class="minimal-img-wrapper zoom-hover" style="margin-top: 2rem;">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/advisors_office.png" alt="Capacitación Módulos CargoWise" class="minimal-img">
                        </div>
                    </div>

                    <!-- Block 2: Reportería Financiera y Automatización -->
                    <div class="minimal-card reveal-on-scroll fade-up" style="animation-delay: 0.2s;">
                        <div class="minimal-card-header">
                            <span class="minimal-tag-blue">📊 REPORTERÍA FINANCIERA Y AUTOMATIZACIÓN</span>
                            <h3 class="minimal-title" style="font-size: 1.65rem;">Reportes & Dashboards</h3>
                            <p class="minimal-desc" style="margin-bottom: 1.5rem;">
                                Diseñamos, personalizamos y automatizamos reportes financieros en CargoWise Accounting, permitiendo que tu equipo acceda a información precisa, oportuna y alineada con las necesidades del negocio. Además, capacitamos a los usuarios para aprovechar al máximo cada reporte y configuramos envíos automáticos que simplifican el seguimiento de los principales indicadores financieros.
                            </p>
                            <ul class="cw-feature-list">
                                <li><strong>P&L</strong> (Actual vs Budget & Last Year)</li>
                                <li><strong>P&L by month</strong></li>
                                <li><strong>Balance</strong></li>
                                <li><strong>Financial Statements</strong></li>
                                <li><strong>AR/AP Aging</strong></li>
                                <li><strong>Job Costing</strong> (Profit per Shipment)</li>
                                <li><strong>Dashboards en PBI</strong></li>
                                <li><strong>Envíos automáticos programados</strong> (diarios, semanales o mensuales)</li>
                            </ul>
                        </div>
                        <div class="minimal-img-wrapper zoom-hover" style="margin-top: 2rem;">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/finance_laptop.png" alt="Reportería Financiera y Dashboards PBI" class="minimal-img">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 5: Soluciones de Asesoría Integral -->
        <!-- Section 5: Servicios de Apoyo Empresarial -->
        <section id="cargowise" class="cargowise-section section-padding visual-services-section">
            <div class="container">
                <div class="section-header text-center reveal-on-scroll fade-up" style="text-align: center; max-width: 900px; margin: 0 auto 3.5rem auto;">
                    <h2 class="visual-section-title" style="font-size: 2.85rem; font-weight: 300; color: #0F172A; margin-bottom: 1.25rem; letter-spacing: -0.02em;">Servicios de Apoyo Empresarial</h2>
                    <p class="visual-section-subtitle" style="font-size: 1.1rem; color: #334155; line-height: 1.7; font-weight: 300; margin-bottom: 0;">Complementamos nuestra especialización en CargoWise con servicios de outsourcing en Contabilidad, Finanzas, Auditoría y Recursos Humanos. Nos adaptamos a las necesidades de cada empresa, aportando experiencia, eficiencia y continuidad en la gestión de sus procesos administrativos y financieros.</p>
                </div>

                <div class="support-services-dual-grid">
                    <!-- Image Card 1: Estrategia -->
                    <div class="support-service-card reveal-on-scroll fade-up">
                        <div class="support-card-img-wrapper">
                            <span class="visual-notch-tag">Estrategia</span>
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/service_finanzas.png" alt="Estrategia Financiera" class="support-card-img">
                        </div>
                    </div>

                    <!-- Image Card 2: Cumplimiento -->
                    <div class="support-service-card reveal-on-scroll fade-up" style="animation-delay: 0.15s;">
                        <div class="support-card-img-wrapper">
                            <span class="visual-notch-tag">Cumplimiento</span>
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/service_auditorias.png" alt="Cumplimiento y Auditoría" class="support-card-img">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php get_footer(); ?>
