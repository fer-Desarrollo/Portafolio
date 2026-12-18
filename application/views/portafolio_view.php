<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $perfil['nombre']; ?> | Portafolio Profesional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>

    <header class="ide-topbar">
        <div class="container topbar-inner">
            <div class="brand-code">
                <span class="dot red"></span>
                <span class="dot yellow"></span>
                <span class="dot green"></span>
                <span class="file-tab">FernandoGarcia.php</span>
            </div>
            <nav class="nav-links">
                <a href="#perfil">01. Perfil</a>
                <a href="#stack">02. Habilidades</a>
                <a href="#proyectos">03. Proyectos</a>
                <a href="#experiencia">04. Experiencia</a>
                <a href="#certificaciones">05. Certificaciones</a>
                <a href="#contacto" class="btn-nav">06. Contacto</a>
            </nav>
        </div>
    </header>

    <main class="container">

        <!-- SECCIÓN 01: PERFIL -->
        <section id="perfil" class="code-window hero-section">
            <div class="window-header">
                <span>~/portafolio/src/Controllers/DeveloperProfile.php</span>
                <span class="badge-status">● Búsqueda activa · CDMX &amp; EdoMéx</span>
            </div>

            <div class="hero-content hero-with-photo">
                <div class="hero-text">
                    <span class="role-pill"><?php echo $perfil['subtitulo']; ?></span>
                    <h1><?php echo $perfil['nombre']; ?></h1>
                    <h2><?php echo $perfil['titulo']; ?></h2>
                    <p class="hero-summary"><?php echo $perfil['resumen']; ?></p>

                    <div class="meta-strip">
                        <span><strong>Ubicación:</strong> <?php echo $perfil['ubicacion']; ?></span>
                        <span><strong>Formación:</strong> <?php echo $perfil['estatus_tit']; ?></span>
                    </div>

                    <div class="hero-actions">
                        <a href="#contacto" class="btn-primary">Contactar</a>
                        <a href="<?php echo $perfil['linkedin']; ?>" target="_blank" rel="noopener" class="btn-secondary">
                            <i class="devicon-linkedin-plain"></i> LinkedIn
                        </a>
                        <a href="<?php echo $perfil['github']; ?>" target="_blank" rel="noopener" class="btn-secondary">
                            <i class="devicon-github-original"></i> GitHub
                        </a>
                        <a href="<?php echo base_url('assets/docs/GARCIA_TORRES_FERNANDO_CV.pdf'); ?>" download class="btn-outline">Descargar CV (PDF)</a>
                    </div>
                </div>

                <div class="hero-photo">
                    <div class="photo-frame">
                        <img src="<?php echo base_url($perfil['foto']); ?>"
                             alt="Foto de perfil de <?php echo $perfil['nombre']; ?>"
                             onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Fernando+Garcia+Torres&size=320&background=1f2937&color=ffffff&bold=true';">
                    </div>
                </div>
            </div>

            <div class="code-body">
                <div class="code-line"><span class="ln">01</span><span class="kw">&lt;?php</span> <span class="cm">// Resumen estructurado de perfil técnico</span></div>
                <div class="code-line"><span class="ln">02</span><span class="var">$perfil</span> = [</div>
                <div class="code-line"><span class="ln">03</span>    <span class="str">'perfil'</span>       =&gt; <span class="str">'Ingeniero en Sistemas Computacionales'</span>,</div>
                <div class="code-line"><span class="ln">04</span>    <span class="str">'enfoque'</span>      =&gt; [<span class="str">'Desarrollo'</span>, <span class="str">'Análisis'</span>, <span class="str">'Bases de Datos'</span>, <span class="str">'Soporte TI'</span>],</div>
                <div class="code-line"><span class="ln">05</span>    <span class="str">'stack_core'</span>   =&gt; [<span class="str">'PHP'</span>, <span class="str">'JavaScript'</span>, <span class="str">'Java'</span>, <span class="str">'Python'</span>, <span class="str">'SQL Server'</span>, <span class="str">'MySQL'</span>],</div>
                <div class="code-line"><span class="ln">06</span>    <span class="str">'valor'</span>        =&gt; <span class="str">'Automatización de procesos y soluciones confiables'</span></div>
                <div class="code-line"><span class="ln">07</span>];</div>
            </div>
        </section>

        <!-- SECCIÓN 02: HABILIDADES -->
        <section id="stack" class="section-block">
            <div class="section-title">
                <span class="line-tag">// 02</span>
                <h3>Habilidades Técnicas, Operativas y Perfil Profesional</h3>
            </div>
            <div class="grid-2">
                <?php foreach ($skills_categorias as $cat): ?>
                <div class="code-card">
                    <div class="card-top">
                        <span class="ln"><?php echo $cat['codigo']; ?></span>
                        <strong><?php echo $cat['titulo']; ?></strong>
                    </div>
                    <ul class="skill-list">
                        <?php foreach ($cat['items'] as $item): ?>
                            <li>
                                <i class="<?php echo $item['icono']; ?>"></i>
                                <span><?php echo $item['nombre']; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SECCIÓN 03: PROYECTOS -->
        <section id="proyectos" class="section-block">
            <div class="section-title">
                <span class="line-tag">// 03</span>
                <h3>Proyectos Destacados</h3>
            </div>
            <div class="grid-3">
                <?php foreach ($proyectos as $idx => $proy): ?>
                <div class="code-card">
                    <div class="card-top">
                        <span class="ln">0<?php echo $idx + 1; ?></span>
                        <strong><?php echo $proy['nombre']; ?></strong>
                    </div>
                    <p><?php echo $proy['desc']; ?></p>
                    <div class="tags">
                        <?php foreach ($proy['stack'] as $tech): ?>
                            <span class="tag"><i class="<?php echo $tech['icono']; ?>"></i> <?php echo $tech['nombre']; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SECCIÓN 04: EXPERIENCIA -->
        <section id="experiencia" class="section-block">
            <div class="section-title">
                <span class="line-tag">// 04</span>
                <h3>Experiencia Profesional</h3>
            </div>

            <?php foreach ($experiencias as $index => $exp): ?>
            <article class="code-window exp-card">
                <div class="window-header">
                    <span>[0<?php echo $index + 1; ?>] <?php echo $exp['empresa']; ?></span>
                    <span class="period"><?php echo $exp['periodo']; ?></span>
                </div>
                <div class="exp-body">
                    <h4><?php echo $exp['puesto']; ?></h4>
                    <div class="code-list">
                        <?php foreach ($exp['logros'] as $l_idx => $logro): ?>
                        <div class="code-line">
                            <span class="ln">0<?php echo $l_idx + 1; ?></span>
                            <span><?php echo $logro; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="tags">
                        <?php foreach ($exp['stack'] as $tech): ?>
                            <span class="tag"><i class="<?php echo $tech['icono']; ?>"></i> <?php echo $tech['nombre']; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </section>

        <!-- SECCIÓN 05: CERTIFICACIONES Y COMPETENCIAS -->
        <section id="certificaciones" class="section-block">
            <div class="section-title">
                <span class="line-tag">// 05</span>
                <h3>Certificaciones, Formación y Competencias</h3>
            </div>
            <div class="grid-2">
                <div class="code-card">
                    <div class="card-top"><span class="ln">2026</span> <strong>ISO/IEC 27001:2022</strong></div>
                    <p>Sistemas de Gestión de Seguridad de la Información — Global STD Certification.</p>
                </div>
                <div class="code-card">
                    <div class="card-top"><span class="ln">2025</span> <strong>Scrum Fundamentals Certified (SFC™)</strong></div>
                    <p>Metodologías ágiles y trabajo colaborativo — SCRUMstudy.</p>
                </div>
            </div>

            <div class="code-card competencias-card">
                <div class="card-top"><span class="ln">++</span> <strong>Competencias Transversales</strong></div>
                <div class="tags">
                    <?php foreach ($competencias as $comp): ?>
                        <span class="tag"><?php echo $comp; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 06: CONTACTO -->
        <section id="contacto" class="section-block">
            <div class="section-title">
                <span class="line-tag">// 06</span>
                <h3>Contacto Directo</h3>
            </div>

            <div class="code-window contact-wrapper">
                <div class="window-header">
                    <span>Formulario de contacto</span>
                </div>

                <div class="contact-grid">
                    <div class="contact-info">
                        <div class="code-line"><span class="ln">01</span><span class="cm">// Canales directos</span></div>
                        <div class="code-line"><span class="ln">02</span><span class="var">$correo</span>   = <span class="str">"<?php echo $perfil['correo']; ?>"</span>;</div>
                        <div class="code-line"><span class="ln">03</span><span class="var">$telefono</span> = <span class="str">"<?php echo $perfil['telefono']; ?>"</span>;</div>
                        <div class="code-line"><span class="ln">04</span><span class="var">$linkedin</span> = <span class="str">"fernando-garcia-torres-dev"</span>;</div>
                        <div class="code-line"><span class="ln">05</span><span class="var">$github</span>   = <span class="str">"fer-Desarrollo"</span>;</div>
                        <p class="info-note">Abierto a oportunidades en desarrollo de software, análisis de sistemas, bases de datos, automatización y soporte TI. Me pondré en contacto contigo a la brevedad.</p>
                    </div>

                    <div class="contact-form-box">
                        <?php if ($this->session->flashdata('exito')): ?>
                            <div class="alert success"><?php echo $this->session->flashdata('exito'); ?></div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert error"><?php echo $this->session->flashdata('error'); ?></div>
                        <?php endif; ?>

                        <?php echo form_open('enviar-mensaje', array('class' => 'ide-form')); ?>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nombre">01. Nombre completo *</label>
                                    <input type="text" id="nombre" name="nombre" required minlength="3" maxlength="120" placeholder="Ej. Lic. Carlos Méndez">
                                </div>
                                <div class="form-group">
                                    <label for="correo">02. Correo electrónico *</label>
                                    <input type="email" id="correo" name="correo" required maxlength="150" placeholder="reclutamiento@empresa.com">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="empresa">03. Empresa / Organización</label>
                                    <input type="text" id="empresa" name="empresa" maxlength="120" placeholder="Nombre de la empresa">
                                </div>
                                <div class="form-group">
                                    <label for="asunto">04. Asunto *</label>
                                    <input type="text" id="asunto" name="asunto" required minlength="4" maxlength="150" placeholder="Oportunidad profesional">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="mensaje">05. Mensaje *</label>
                                <textarea id="mensaje" name="mensaje" rows="4" required minlength="10" placeholder="Comparte detalles de la vacante, modalidad o entrevista..."></textarea>
                            </div>

                            <button type="submit" class="btn-primary full-btn">Enviar mensaje</button>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="ide-footer">
        <div class="container footer-inner">
            <span>Fernando García Torres &copy; <?php echo date('Y'); ?> — Todos los derechos reservados.</span>
            <span class="footer-links">
                <a href="<?php echo $perfil['github']; ?>" target="_blank" rel="noopener"><i class="devicon-github-original"></i> GitHub</a>
                <a href="<?php echo $perfil['linkedin']; ?>" target="_blank" rel="noopener"><i class="devicon-linkedin-plain"></i> LinkedIn</a>
            </span>
        </div>
    </footer>

</body>
</html>