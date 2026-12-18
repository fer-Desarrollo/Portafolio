<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portafolio extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Contacto_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function index() {
        $data['perfil'] = array(
            'nombre'       => 'Fernando García Torres',
            'titulo'       => 'Ingeniero en Sistemas Computacionales',
            'subtitulo'    => 'Desarrollo de Software · Análisis de Sistemas · Bases de Datos · Soporte TI',
            'ubicacion'    => 'CDMX y Estado de México',
            'modalidad'    => 'Presencial / Híbrido / Disponibilidad para traslado',
            'estatus_tit'  => 'Egresado Universidad Bancaria de México (2022–2026) — Título y cédula en trámite',
            'correo'       => 'fernandoGT.Desarrollo@hotmail.com',
            'telefono'     => '(55) 1706-7026',
            'linkedin'     => 'https://www.linkedin.com/in/fernando-garcia-torres-dev/',
            'github'       => 'https://github.com/fer-Desarrollo',
            'foto'         => 'assets/img/perfil.jpg',
            'resumen'      => 'Ingeniero en Sistemas Computacionales con experiencia en análisis de requerimientos, diseño y gestión de bases de datos relacionales, desarrollo de software y soporte técnico. He participado en proyectos de automatización de procesos administrativos, implementación de sistemas internos y capacitación a usuarios finales. Perfil analítico, orientado a resultados y con facilidad para comunicarse con áreas operativas y técnicas, con capacidad de adaptación a diferentes tecnologías, metodologías y entornos organizacionales.'
        );

        $data['skills_categorias'] = array(
            array(
                'codigo' => '01',
                'titulo' => 'Desarrollo de Software',
                'items'  => array(
                    array('nombre' => 'PHP (CodeIgniter 3 MVC)', 'icono' => 'devicon-php-plain colored'),
                    array('nombre' => 'JavaScript',              'icono' => 'devicon-javascript-plain colored'),
                    array('nombre' => 'Java',                    'icono' => 'devicon-java-plain colored'),
                    array('nombre' => 'Python',                  'icono' => 'devicon-python-plain colored'),
                    array('nombre' => 'Spring Boot',             'icono' => 'devicon-spring-plain colored'),
                    array('nombre' => 'React',                   'icono' => 'devicon-react-original colored'),
                    array('nombre' => 'HTML5 / CSS3',            'icono' => 'devicon-html5-plain colored'),
                    array('nombre' => 'APIs y webhooks',         'icono' => 'devicon-nodejs-plain colored'),
                    array('nombre' => 'Códigos QR',              'icono' => 'devicon-qrcode-plain colored')
                )
            ),
            array(
                'codigo' => '02',
                'titulo' => 'Bases de Datos & Arquitectura',
                'items'  => array(
                    array('nombre' => 'SQL Server',              'icono' => 'devicon-microsoftsqlserver-plain colored'),
                    array('nombre' => 'MySQL',                   'icono' => 'devicon-mysql-plain colored'),
                    array('nombre' => 'Normalización de BD',     'icono' => 'devicon-database-plain colored'),
                    array('nombre' => 'Integración de datos',    'icono' => 'devicon-database-plain colored'),
                    array('nombre' => 'Arquitectura MVC',        'icono' => 'devicon-codeigniter-plain colored'),
                    array('nombre' => 'Documentación técnica',   'icono' => 'devicon-markdown-original colored')
                )
            ),
            array(
                'codigo' => '03',
                'titulo' => 'Análisis, Soporte & Infraestructura',
                'items'  => array(
                    array('nombre' => 'Análisis de requerimientos',   'icono' => 'devicon-git-plain colored'),
                    array('nombre' => 'Soporte técnico',              'icono' => 'devicon-windows8-original colored'),
                    array('nombre' => 'Ubuntu Server / Linux',        'icono' => 'devicon-ubuntu-plain colored'),
                    array('nombre' => 'Redes locales (LAN)',          'icono' => 'devicon-networkx-original colored'),
                    array('nombre' => 'Manuales y capacitación',      'icono' => 'devicon-readthedocs-original colored')
                )
            ),
            array(
                'codigo' => '04',
                'titulo' => 'Metodología, Perfil & Idiomas',
                'items'  => array(
                    array('nombre' => 'ISO/IEC 27001:2022',           'icono' => 'devicon-linux-plain colored'),
                    array('nombre' => 'Scrum Fundamentals (SFC™)',    'icono' => 'devicon-trello-plain colored'),
                    array('nombre' => 'Enfoque analítico',            'icono' => 'devicon-git-plain colored'),
                    array('nombre' => 'Trabajo bajo presión',         'icono' => 'devicon-git-plain colored'),
                    array('nombre' => 'Español nativo',               'icono' => 'devicon-git-plain colored'),
                    array('nombre' => 'Inglés técnico',               'icono' => 'devicon-git-plain colored')
                )
            )
        );

        $data['competencias'] = array(
            'Análisis y resolución de problemas',
            'Comunicación con áreas técnicas y operativas',
            'Adaptabilidad tecnológica',
            'Documentación y orden',
            'Trabajo colaborativo y bajo presión'
        );

        $data['proyectos'] = array(
            array(
                'nombre' => 'Herramienta de gestión documental con códigos QR',
                'desc'   => 'Automatización de validaciones institucionales mediante generación y lectura de códigos QR.',
                'stack'  => array(
                    array('nombre' => 'PHP',        'icono' => 'devicon-php-plain colored'),
                    array('nombre' => 'SQL Server', 'icono' => 'devicon-microsoftsqlserver-plain colored'),
                    array('nombre' => 'QR',         'icono' => 'devicon-qrcode-plain colored')
                )
            ),
            array(
                'nombre' => 'Plataforma E-Learning "Multilearn"',
                'desc'   => 'Gestión de usuarios, cursos, inscripciones y pagos con base de datos normalizada. Backend en Spring Boot, frontend en React y persistencia en SQL Server.',
                'stack'  => array(
                    array('nombre' => 'Spring Boot', 'icono' => 'devicon-spring-plain colored'),
                    array('nombre' => 'React',       'icono' => 'devicon-react-original colored'),
                    array('nombre' => 'SQL Server',  'icono' => 'devicon-microsoftsqlserver-plain colored')
                )
            ),
            array(
                'nombre' => 'Módulos administrativos internos',
                'desc'   => 'Desarrollo e integración con áreas operativas para control de procesos internos.',
                'stack'  => array(
                    array('nombre' => 'PHP',        'icono' => 'devicon-php-plain colored'),
                    array('nombre' => 'JavaScript', 'icono' => 'devicon-javascript-plain colored'),
                    array('nombre' => 'HTML/CSS',   'icono' => 'devicon-html5-plain colored')
                )
            )
        );

        $data['experiencias'] = array(
            array(
                'puesto'  => 'Auxiliar de TI y Desarrollo',
                'empresa' => 'CTPS Precision Steel S.A. de C.V.',
                'periodo' => 'Junio 2026 - Octubre 2026',
                'stack'   => array(
                    array('nombre' => 'PHP',        'icono' => 'devicon-php-plain colored'),
                    array('nombre' => 'JavaScript', 'icono' => 'devicon-javascript-plain colored'),
                    array('nombre' => 'HTML/CSS',   'icono' => 'devicon-html5-plain colored'),
                    array('nombre' => 'Redes Locales', 'icono' => 'devicon-networkx-original colored'),
                    array('nombre' => 'ISO/IEC 27001:2022', 'icono' => 'devicon-linux-plain colored'),
                    array('nombre' => 'Python',     'icono' => 'devicon-python-plain colored')
                ),
                'logros'  => array(
                    'Levantamiento de información y análisis funcional con áreas operativas para módulos administrativos internos.',
                    'Integración de datos, pruebas funcionales, resolución de incidencias y aseguramiento de red local.',
                    'Apoyo en documentación y adopción del estándar ISO/IEC 27001:2022 y capacitación a personal operativo.',
                    'Desarrollo de scripts en Python para automatizar la generación de reportes operativos.'
                )
            ),
            array(
                'puesto'  => 'Programador y Analista Junior',
                'empresa' => 'Universidad Bancaria de México',
                'periodo' => 'Julio 2024 - Abril 2026',
                'stack'   => array(
                    array('nombre' => 'SQL Server',  'icono' => 'devicon-microsoftsqlserver-plain colored'),
                    array('nombre' => 'PHP',         'icono' => 'devicon-php-plain colored'),
                    array('nombre' => 'Códigos QR',  'icono' => 'devicon-qrcode-plain colored'),
                    array('nombre' => 'Soporte Crítico', 'icono' => 'devicon-windows8-original colored'),
                    array('nombre' => 'Documentación', 'icono' => 'devicon-markdown-original colored')
                ),
                'logros'  => array(
                    'Análisis, diseño y soporte de sistemas administrativos institucionales.',
                    'Identificación y documentación de requerimientos con stakeholders.',
                    'Diseño y gestión de bases de datos en SQL Server.',
                    'Desarrollo de herramienta de gestión documental con códigos QR.',
                    'Soporte técnico y consultoría a usuarios finales en plataformas críticas.',
                    'Elaboración de manuales de usuario y guías técnicas.'
                )
            ),
            array(
                'puesto'  => 'Desarrollador Full Stack (Proyecto Personal)',
                'empresa' => 'Plataforma E-Learning "Multilearn"',
                'periodo' => '2023 - 2024',
                'stack'   => array(
                    array('nombre' => 'Spring Boot', 'icono' => 'devicon-spring-plain colored'),
                    array('nombre' => 'React',       'icono' => 'devicon-react-original colored'),
                    array('nombre' => 'SQL Server',  'icono' => 'devicon-microsoftsqlserver-plain colored'),
                    array('nombre' => 'Normalización BD', 'icono' => 'devicon-database-plain colored'),
                    array('nombre' => 'Pruebas de Integración', 'icono' => 'devicon-git-plain colored')
                ),
                'logros'  => array(
                    'Diseño e implementación de plataforma para gestión automatizada de inscripciones y pagos con backend en Spring Boot y frontend en React.',
                    'Diseño y normalización de base de datos relacional en SQL Server para gestión estructurada de usuarios y cursos.',
                    'Ejecución de pruebas de integración para garantizar estabilidad antes del despliegue.'
                )
            )
        );

        $this->load->view('portafolio_view', $data);
    }

    public function enviar_mensaje() {
        $this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|min_length[3]|max_length[120]',
            array(
                'required'   => 'El campo Nombre es obligatorio.',
                'min_length' => 'El Nombre debe tener al menos 3 caracteres.',
                'max_length' => 'El Nombre no puede exceder 120 caracteres.'
            )
        );

        $this->form_validation->set_rules('correo', 'Correo electrónico', 'trim|required|valid_email|max_length[150]',
            array(
                'required'    => 'El campo Correo electrónico es obligatorio.',
                'valid_email' => 'Ingresa un correo electrónico válido.',
                'max_length'  => 'El Correo no puede exceder 150 caracteres.'
            )
        );

        $this->form_validation->set_rules('empresa', 'Empresa', 'trim|max_length[120]',
            array(
                'max_length' => 'La Empresa no puede exceder 120 caracteres.'
            )
        );

        $this->form_validation->set_rules('asunto', 'Asunto', 'trim|required|min_length[4]|max_length[150]',
            array(
                'required'   => 'El campo Asunto es obligatorio.',
                'min_length' => 'El Asunto debe tener al menos 4 caracteres.',
                'max_length' => 'El Asunto no puede exceder 150 caracteres.'
            )
        );

        $this->form_validation->set_rules('mensaje', 'Mensaje', 'trim|required|min_length[10]',
            array(
                'required'   => 'El campo Mensaje es obligatorio.',
                'min_length' => 'El Mensaje debe tener al menos 10 caracteres.'
            )
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect(base_url('#contacto'));
        } else {
            $datos = array(
                'nombre'    => $this->input->post('nombre', TRUE),
                'correo'    => $this->input->post('correo', TRUE),
                'empresa'   => $this->input->post('empresa', TRUE),
                'asunto'    => $this->input->post('asunto', TRUE),
                'mensaje'   => $this->input->post('mensaje', TRUE),
                'ip_origen' => $this->input->ip_address()
            );

            if ($this->Contacto_model->guardar_mensaje($datos)) {
                $this->session->set_flashdata('exito', 'Mensaje enviado correctamente. Me pondré en contacto contigo a la brevedad.');
            } else {
                $this->session->set_flashdata('error', 'Ocurrió un error al enviar el mensaje. Por favor intenta de nuevo.');
            }
            redirect(base_url('#contacto'));
        }
    }
}