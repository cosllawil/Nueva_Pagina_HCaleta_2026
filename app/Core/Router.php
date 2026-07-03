<?php

class Router
{
    public function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        // Base path fallback
        $basePublic = '/Nueva_Pagina_HCaleta_2026/public';
        $baseRoot = '/Nueva_Pagina_HCaleta_2026';
        if (strpos($uri, $basePublic) === 0) {
            $uri = substr($uri, strlen($basePublic));
        } elseif (strpos($uri, $baseRoot) === 0) {
            $uri = substr($uri, strlen($baseRoot));
        }
        if ($uri == '') {
            $uri = '/';
        }

        if ($uri === '/') {
            require_once '../app/Controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
        } elseif ($uri === '/login') {
            require_once '../app/Controllers/LoginController.php';
            $controller = new LoginController();
            $controller->index();
        } elseif ($uri === '/mvision') {
            require_once '../app/Controllers/MvisionController.php';
            $controller = new MvisionController();
            $controller->index();
        } elseif ($uri === '/api/chat') {
            require_once '../app/Controllers/ChatController.php';
            $controller = new ChatController();
            $controller->handle();
        } elseif ($uri === '/api/subscribe') {
            require_once '../app/Controllers/NewsletterController.php';
            $controller = new NewsletterController();
            $controller->subscribe();
        } elseif ($uri === '/api/cronograma') {
            require_once '../app/Controllers/CronogramaController.php';
            $controller = new CronogramaController();
            $controller->getActivo();
        } elseif ($uri === '/api/horario') {
            require_once '../app/Controllers/HorarioController.php';
            $controller = new HorarioController();
            $controller->getActivo();
        } elseif ($uri === '/hclinica') {
            require_once '../app/Controllers/HClinicaController.php';
            $controller = new HClinicaController();
            $controller->index();
        } elseif ($uri === '/api/hclinica/buscar') {
            require_once '../app/Controllers/HClinicaController.php';
            $controller = new HClinicaController();
            $controller->buscar();
        } elseif ($uri === '/reclamaciones') {
            require_once '../app/Controllers/ReclamacionesController.php';
            $controller = new ReclamacionesController();
            $controller->index();
        } elseif ($uri === '/api/reclamaciones/guardar') {
            require_once '../app/Controllers/ReclamacionesController.php';
            $controller = new ReclamacionesController();
            $controller->guardar();
        } elseif ($uri === '/api/reclamaciones/consultar') {
            require_once '../app/Controllers/ReclamacionesController.php';
            $controller = new ReclamacionesController();
            $controller->consultar();
        } elseif ($uri === '/agendarcita') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->index();
        } elseif ($uri === '/api/agendarcita/especialidades') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->getEspecialidades();
        } elseif ($uri === '/api/agendarcita/medicos') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->getMedicos();
        } elseif ($uri === '/api/agendarcita/fechas') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->getFechas();
        } elseif ($uri === '/api/agendarcita/horarios') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->getHorarios();
        } elseif ($uri === '/api/agendarcita/upload') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->uploadReferencia();
        } elseif ($uri === '/api/agendarcita/registrar-particular') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->registrarParticular();
        } elseif ($uri === '/api/agendarcita/consultar-estado') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->consultarEstado();
        } elseif ($uri === '/api/agendarcita/buscar-sigh') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->buscarSIGH();
        } elseif ($uri === '/api/agendarcita/sis/iniciar') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->iniciarSIS();
        } elseif ($uri === '/api/agendarcita/sis/captcha') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->mostrarCaptchaSIS();
        } elseif ($uri === '/api/agendarcita/sis/validar') {
            require_once '../app/Controllers/AgendarCitaController.php';
            $controller = new AgendarCitaController();
            $controller->validarSIS();
        } elseif ($uri === '/consultacita') {
            require_once '../app/Controllers/ConsultacitaController.php';
            $controller = new ConsultacitaController();
            $controller->index();
        } elseif ($uri === '/api/consultacita/buscar') {
            require_once '../app/Controllers/ConsultacitaController.php';
            $controller = new ConsultacitaController();
            $controller->buscar();
        } elseif ($uri === '/api/consultacita/ticket') {
            require_once '../app/Controllers/ConsultacitaController.php';
            $controller = new ConsultacitaController();
            $controller->generarTicket();
        } elseif ($uri === '/cuposdisponibles') {
            require_once '../app/Controllers/CuposDisponiblesController.php';
            $controller = new CuposDisponiblesController();
            $controller->index();
        } elseif ($uri === '/api/cuposdisponibles/buscar') {
            require_once '../app/Controllers/CuposDisponiblesController.php';
            $controller = new CuposDisponiblesController();
            $controller->buscar();
        } elseif ($uri === '/convocatorias') {
            require_once '../app/Controllers/ConvocatoriasController.php';
            $controller = new ConvocatoriasController();
            $controller->index();
        } elseif ($uri === '/api/convocatorias/buscar') {
            require_once '../app/Controllers/ConvocatoriasController.php';
            $controller = new ConvocatoriasController();
            $controller->buscar();
        } elseif ($uri === '/controlinterno') {
            require_once '../app/Controllers/ControlInternoController.php';
            $controller = new ControlInternoController();
            $controller->index();
        } elseif ($uri === '/api/controlinterno/buscar') {
            require_once '../app/Controllers/ControlInternoController.php';
            $controller = new ControlInternoController();
            $controller->buscar();
        } elseif ($uri === '/historialpaciente') {
            require_once '../app/Controllers/HistorialPacienteController.php';
            $controller = new HistorialPacienteController();
            $controller->index();
        } elseif ($uri === '/api/historialpaciente/buscar') {
            require_once '../app/Controllers/HistorialPacienteController.php';
            $controller = new HistorialPacienteController();
            $controller->buscar();
        } elseif ($uri === '/api/historialpaciente/pdf') {
            require_once '../app/Controllers/HistorialPacienteController.php';
            $controller = new HistorialPacienteController();
            $controller->generarPdfDetalle();
        } elseif ($uri === '/resultadolab') {
            require_once '../app/Controllers/ResultadoLabController.php';
            $controller = new ResultadoLabController();
            $controller->index();
        } elseif ($uri === '/api/resultadolab/buscar') {
            require_once '../app/Controllers/ResultadoLabController.php';
            $controller = new ResultadoLabController();
            $controller->buscar();
        } elseif ($uri === '/api/resultadolab/detalle') {
            require_once '../app/Controllers/ResultadoLabController.php';
            $controller = new ResultadoLabController();
            $controller->getDetalleExamen();
        } elseif ($uri === '/api/resultadolab/pdf') {
            require_once '../app/Controllers/ResultadoLabController.php';
            $controller = new ResultadoLabController();
            $controller->generarPdf();
        } elseif ($uri === '/farmacia') {
            require_once '../app/Controllers/FarmaciaController.php';
            $controller = new FarmaciaController();
            $controller->index();
        } elseif ($uri === '/api/farmacia/buscar') {
            require_once '../app/Controllers/FarmaciaController.php';
            $controller = new FarmaciaController();
            $controller->buscar();
        } elseif ($uri === '/resoluciones') {
            require_once '../app/Controllers/ResolucionesController.php';
            $controller = new ResolucionesController();
            $controller->index();
        } elseif ($uri === '/api/resoluciones/buscar') {
            require_once '../app/Controllers/ResolucionesController.php';
            $controller = new ResolucionesController();
            $controller->buscar();
        } elseif ($uri === '/procedimientos') {
            require_once '../app/Controllers/ProcedimientoController.php';
            $controller = new ProcedimientoController();
            $controller->index();
        } elseif ($uri === '/api/procedimientos/buscar') {
            require_once '../app/Controllers/ProcedimientoController.php';
            $controller = new ProcedimientoController();
            $controller->buscar();
        } elseif ($uri === '/contacto') {
            require_once '../app/Controllers/ContactoController.php';
            $controller = new ContactoController();
            $controller->index();
        } elseif ($uri === '/api/contacto/enviar') {
            require_once '../app/Controllers/ContactoController.php';
            $controller = new ContactoController();
            $controller->enviar();
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}
