<?php
class Principal extends Controller
{
    public function __construct()
    {
        parent::__construct();
        session_start();
    }

    public function index() {}

    //vista login
    public function login()
    {
        $data['title'] = 'login';
        $this->views->getView('principal', 'login', $data);
    }

    // --- AGREGAR ESTOS MÉTODOS ---

    public function alumno()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Panel del Alumno';
        $data['alumno'] = $_SESSION['alumno'];
        $this->views->getView('principal', 'alumno', $data);
    }

    public function profesor()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Panel del Profesor';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'profesor', $data);
    }

    // Agregar estos métodos al Controllers/Principal.php
    public function servicios()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Servicios Alumnos';
        $data['alumno'] = $_SESSION['alumno'];
        $this->views->getView('principal', 'servicios', $data);
    }

    public function calificaciones()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        // Cargar el modelo de calificaciones
        require_once 'Models/CalificacionesModel.php';
        $calificacionesModel = new CalificacionesModel();

        // Obtener información del alumno y sus calificaciones
        $id_alumno = $_SESSION['alumno']['id'];
        $infoAlumno = $calificacionesModel->getInfoAlumno($id_alumno);
        $calificaciones = $calificacionesModel->getCalificacionesAlumno($id_alumno);

        $data['title'] = 'Mis Calificaciones';
        $data['alumno'] = $_SESSION['alumno'];
        $data['infoAlumno'] = $infoAlumno;
        $data['calificaciones'] = $calificaciones;

        $this->views->getView('principal', 'calificaciones', $data);
    }

    public function perfil()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Mi Perfil';
        $data['alumno'] = $_SESSION['alumno'];
        $this->views->getView('principal', 'perfil', $data);
    }

    public function materias()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Mis Materias';
        $data['alumno'] = $_SESSION['alumno'];
        $this->views->getView('principal', 'materias', $data);
    }

    public function horario()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Mi Horario';
        $data['alumno'] = $_SESSION['alumno'];
        $this->views->getView('principal', 'horario', $data);
    }

    public function pagos()
    {
        if (!isset($_SESSION['alumno'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Pagos';
        $data['alumno'] = $_SESSION['alumno'];
        $this->views->getView('principal', 'pagos', $data);
    }

    // --- MÉTODOS PARA PROFESOR ---

    public function grupos()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        // Cargar el modelo de grupos
        require_once 'Models/GruposModel.php';
        $gruposModel = new GruposModel();

        // Obtener información del profesor y sus alumnos
        $id_profesor = $_SESSION['profesor']['id'];
        $alumnos = $gruposModel->getAlumnosPorProfesor($id_profesor);
        $grupoInfo = $gruposModel->getGrupoProfesor($id_profesor);
        $estadisticas = $gruposModel->getTotalAlumnosPorGrupo($id_profesor);

        $data['title'] = 'Gestión de Grupos';
        $data['profesor'] = $_SESSION['profesor'];
        $data['alumnos'] = $alumnos;
        $data['grupoInfo'] = $grupoInfo;
        $data['estadisticas'] = $estadisticas;

        $this->views->getView('principal', 'grupos', $data);
    }

    public function calificarAlumno()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        // Verificar que se haya enviado el ID del alumno
        if (!isset($_GET['alumno_id'])) {
            header("Location: " . BASE_URL . "principal/grupos");
            exit();
        }

        $alumno_id = $_GET['alumno_id'];
        $alumno_nombre = $_GET['alumno_nombre'] ?? 'Alumno';

        // Cargar modelo para obtener calificaciones del alumno
        require_once 'Models/CalificacionesModel.php';
        $calificacionesModel = new CalificacionesModel();

        // Obtener información del alumno y sus calificaciones actuales
        $infoAlumno = $calificacionesModel->getInfoAlumno($alumno_id);
        $calificaciones = $calificacionesModel->getCalificacionesAlumno($alumno_id);

        $data['title'] = 'Calificar Alumno';
        $data['profesor'] = $_SESSION['profesor'];
        $data['alumno_id'] = $alumno_id;
        $data['alumno_nombre'] = $alumno_nombre;
        $data['infoAlumno'] = $infoAlumno;
        $data['calificaciones'] = $calificaciones;

        $this->views->getView('principal', 'calificar-alumno', $data);
    }

    public function modificar()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        // Verificar que se haya enviado el ID del alumno
        if (!isset($_GET['alumno_id'])) {
            header("Location: " . BASE_URL . "principal/grupos");
            exit();
        }

        $alumno_id = $_GET['alumno_id'];
        $alumno_nombre = $_GET['alumno_nombre'] ?? 'Alumno';

        // Cargar modelo para obtener calificaciones del alumno
        require_once 'Models/CalificacionesModel.php';
        $calificacionesModel = new CalificacionesModel();

        // Obtener información del alumno y sus calificaciones actuales
        $infoAlumno = $calificacionesModel->getInfoAlumno($alumno_id);
        $calificaciones = $calificacionesModel->getCalificacionesAlumno($alumno_id);

        $data['title'] = 'Modificar Calificaciones';
        $data['profesor'] = $_SESSION['profesor'];
        $data['alumno_id'] = $alumno_id;
        $data['alumno_nombre'] = $alumno_nombre;
        $data['infoAlumno'] = $infoAlumno;
        $data['calificaciones'] = $calificaciones;

        $this->views->getView('principal', 'modificar', $data);
    }

    public function guardarCalificaciones()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        if ($_POST) {
            $alumno_id = $_POST['alumno_id'];
            $calificaciones = $_POST['calificaciones'] ?? [];

            // Cargar modelo para guardar calificaciones
            require_once 'Models/CalificacionesModel.php';
            $calificacionesModel = new CalificacionesModel();

            // Guardar las calificaciones en la base de datos
            $resultado = $calificacionesModel->guardarCalificaciones($alumno_id, $calificaciones);

            if ($resultado) {
                // Redirigir a calificar-alumno con mensaje de éxito
                header("Location: " . BASE_URL . "principal/calificarAlumno?alumno_id=" . $alumno_id . "&alumno_nombre=" . urlencode($_POST['alumno_nombre'] ?? 'Alumno') . "&guardado=1");
            } else {
                // Redirigir con mensaje de error
                header("Location: " . BASE_URL . "principal/calificarAlumno?alumno_id=" . $alumno_id . "&alumno_nombre=" . urlencode($_POST['alumno_nombre'] ?? 'Alumno') . "&error=1");
            }
            exit();
        }

        header("Location: " . BASE_URL . "principal/grupos");
        exit();
    }

    public function reportes()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Reportes Académicos';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'reportes', $data);
    }

    public function evaluaciones()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Evaluaciones';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'evaluaciones', $data);
    }

    public function incidencias()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Incidencias';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'incidencias', $data);
    }

    public function calificacionesProfesor()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Gestión de Calificaciones';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'calificaciones-profesor', $data);
    }

    public function alumnosProfesor()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Lista de Alumnos';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'alumnos-profesor', $data);
    }

    public function perfilProfesor()
    {
        if (!isset($_SESSION['profesor'])) {
            header("Location: " . BASE_URL . "principal/login");
            exit();
        }

        $data['title'] = 'Perfil del Profesor';
        $data['profesor'] = $_SESSION['profesor'];
        $this->views->getView('principal', 'perfil-profesor', $data);
    }
}
