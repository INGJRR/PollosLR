<?php
require_once 'conexion.php';

header('Content-Type: application/json; charset=utf-8');

class GranjaControlador {
    private $pdo;

    public function __construct($conexion) {
        $this->pdo = $conexion;
    }

    // 1. Obtener toda la información de los galpones y estadísticas generales
    public function obtenerInformacion() {
        try {
            $sql = "SELECT id, nombre, estado, creado, fecha_ultimo_ciclo FROM galpones ORDER BY nombre ASC";
            $stmt = $this->pdo->query($sql);
            $galpones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $total_galpones = count($galpones);
            $galpones_activos = 0;
            $total_pollos = 0;
            $suma_dias = 0;
            $conteo_activos_dias = 0;

            // Enriquecer cada galpón con su lote activo y estadísticas rápidas
            foreach ($galpones as &$g) {
                $stmtLote = $this->pdo->prepare("SELECT id, cantidad_inicial, cantidad_actual, fecha_ingreso, DATEDIFF(CURDATE(), fecha_ingreso) AS dias FROM lotes WHERE galpon_id = ? AND estado = 'activo' LIMIT 1");
                $stmtLote->execute([$g['id']]);
                $lote = $stmtLote->fetch(PDO::FETCH_ASSOC);

                if ($lote) {
                    $g['lote_activo'] = $lote;
                    $g['cantidad_pollos'] = (int)$lote['cantidad_actual'];
                    $g['dias'] = (int)$lote['dias'];
                    $galpones_activos++;
                    $total_pollos += (int)$lote['cantidad_actual'];
                    $suma_dias += (int)$lote['dias'];
                    $conteo_activos_dias++;
                } else {
                    $g['lote_activo'] = null;
                    $g['cantidad_pollos'] = 0;
                    $g['dias'] = 0;
                }
            }
            unset($g);

            $promedio_dias = $conteo_activos_dias > 0 ? round($suma_dias / $conteo_activos_dias) : 0;

            echo json_encode([
                'success' => true,
                'stats' => [
                    'total_galpones' => $total_galpones,
                    'galpones_activos' => $galpones_activos,
                    'galpones_vacios' => $total_galpones - $galpones_activos,
                    'total_pollos' => $total_pollos,
                    'promedio_dias' => $promedio_dias
                ],
                'galpones' => $galpones
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // 2. Crear un nuevo galpón y su lote inicial opcional
    public function crearGalpon($nombre, $capacidad, $fecha_creacion = null) {
        try {
            $this->pdo->beginTransaction();
    
            // Si se proporciona una fecha, la usamos; si no, usamos la fecha/hora actual del sistema
            $fechaCreacion = !empty($fecha_creacion) ? $fecha_creacion : date('Y-m-d H:i:s');
    
            // Insertamos el galpon con los campos solicitados
            // Por ahora, fecha_ultimo_ciclo y ciclos se dejan vacíos (NULL)
            $stmtGalpon = $this->pdo->prepare("
                INSERT INTO galpones (nombre, estado, creado, fecha_ultimo_ciclo, ciclos, capacidad) 
                VALUES (?, 'activo', ?, NULL, NULL, ?)
            ");
            
            $stmtGalpon->execute([$nombre, $fechaCreacion, $capacidad]);
    
            $this->pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Galpón creado con éxito']);
        } catch (Exception $e) {
            $this->pdo->rollBack();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // 3. Eliminar galpón (Cascada en BD elimina lotes y registros relacionados)
    public function eliminarGalpon($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM galpones WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Galpón eliminado con éxito']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // 4. Obtener detalles completos de un galpón y su lote activo
    public function obtenerDetalleGalpon($galpon_id) {
        try {
            $stmtGalpon = $this->pdo->prepare("SELECT * FROM galpones WHERE id = ?");
            $stmtGalpon->execute([$galpon_id]);
            $galpon = $stmtGalpon->fetch(PDO::FETCH_ASSOC);

            if (!$galpon) {
                echo json_encode(['success' => false, 'error' => 'Galpón no encontrado']);
                return;
            }

            $stmtLote = $this->pdo->prepare("SELECT *, DATEDIFF(CURDATE(), fecha_ingreso) AS dias FROM lotes WHERE galpon_id = ? AND estado = 'activo' LIMIT 1");
            $stmtLote->execute([$galpon_id]);
            $lote = $stmtLote->fetch(PDO::FETCH_ASSOC);

            $datosLote = null;
            if ($lote) {
                $lote_id = $lote['id'];

                $stmtAlimento = $this->pdo->prepare("SELECT SUM(kilos_consumidos) as total_kilos, SUM(costo_total) as costo_alimento FROM consumo_alimento WHERE lote_id = ?");
                $stmtAlimento->execute([$lote_id]);
                $alimento = $stmtAlimento->fetch(PDO::FETCH_ASSOC);

                $stmtMortalidad = $this->pdo->prepare("SELECT * FROM mortalidad WHERE lote_id = ? ORDER BY fecha_registro DESC");
                $stmtMortalidad->execute([$lote_id]);
                $mortalidad = $stmtMortalidad->fetchAll(PDO::FETCH_ASSOC);

                $datosLote = [
                    'lote_id' => $lote_id,
                    'cantidad_inicial' => $lote['cantidad_inicial'],
                    'cantidad_actual' => $lote['cantidad_actual'],
                    'fecha_ingreso' => $lote['fecha_ingreso'],
                    'dias' => $lote['dias'],
                    'total_kilos_alimento' => $alimento['total_kilos'] ?? 0,
                    'costo_alimento' => $alimento['costo_alimento'] ?? 0,
                    'mortalidad' => $mortalidad
                ];
            }

            echo json_encode([
                'success' => true,
                'galpon' => $galpon,
                'lote' => $datosLote
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // 5. Registrar mortalidad
    public function registrarMortalidad($lote_id, $cantidad, $motivo) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("INSERT INTO mortalidad (lote_id, cantidad_muertos, motivo, fecha_registro) VALUES (?, ?, ?, CURDATE())");
            $stmt->execute([$lote_id, $cantidad, $motivo]);

            $stmtLote = $this->pdo->prepare("UPDATE lotes SET cantidad_actual = GREATEST(0, cantidad_actual - ?) WHERE id = ?");
            $stmtLote->execute([$cantidad, $lote_id]);

            $this->pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Mortalidad registrada con éxito']);
        } catch (Exception $e) {
            $this->pdo->rollBack();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // 6. Registrar consumo de alimento
    public function registrarGastoAlimento($lote_id, $kilos, $tipo_alimento, $costo_total) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO consumo_alimento (lote_id, kilos_consumidos, tipo_alimento, costo_total, fecha_registro) VALUES (?, ?, ?, ?, CURDATE())");
            $stmt->execute([$lote_id, $kilos, $tipo_alimento, $costo_total]);
            echo json_encode(['success' => true, 'message' => 'Consumo de alimento registrado']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // 7. Finalizar ciclo de lote
    public function finalizarCiclo($lote_id, $galpon_id) {
        try {
            $this->pdo->beginTransaction();

            $stmtLote = $this->pdo->prepare("UPDATE lotes SET estado = 'finalizado' WHERE id = ?");
            $stmtLote->execute([$lote_id]);

            $stmtGalpon = $this->pdo->prepare("UPDATE galpones SET fecha_ultimo_ciclo = CURDATE() WHERE id = ?");
            $stmtGalpon->execute([$galpon_id]);

            $this->pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Ciclo finalizado con éxito']);
        } catch (Exception $e) {
            $this->pdo->rollBack();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}

$controlador = new GranjaControlador($pdo);
$accion = $_GET['accion'] ?? 'obtener';

switch ($accion) {
    case 'obtener':
        $controlador->obtenerInformacion();
        break;
    case 'crear':
        $nombre = $_POST['nombre'] ?? '';
        $capacidad = (int)($_POST['capacidad'] ?? 0);
        $fecha = $_POST['fecha_creacion'] ?? null;
        $controlador->crearGalpon($nombre, $capacidad, $fecha);
        break;
    case 'eliminar':
        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        $controlador->eliminarGalpon($id);
        break;
    case 'detalle':
        $id = $_GET['id'] ?? 0;
        $controlador->obtenerDetalleGalpon($id);
        break;
    case 'mortalidad':
        $lote_id = $_POST['lote_id'] ?? 0;
        $cantidad = (int)($_POST['cantidad'] ?? 0);
        $motivo = $_POST['motivo'] ?? 'Causa Natural';
        $controlador->registrarMortalidad($lote_id, $cantidad, $motivo);
        break;
    case 'alimento':
        $lote_id = $_POST['lote_id'] ?? 0;
        $kilos = (float)($_POST['kilos'] ?? 0);
        $tipo = $_POST['tipo'] ?? 'Iniciación';
        $costo = (float)($_POST['costo'] ?? 0);
        $controlador->registrarGastoAlimento($lote_id, $kilos, $tipo, $costo);
        break;
    case 'finalizar_ciclo':
        $lote_id = $_POST['lote_id'] ?? 0;
        $galpon_id = $_POST['galpon_id'] ?? 0;
        $controlador->finalizarCiclo($lote_id, $galpon_id);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Acción no encontrada']);
        break;
}
?>