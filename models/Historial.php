<?php
class Historial extends DBAbstract {
    public function obtenerHistorial($idUsuario, $filtros = [], $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];

        // Construir consulta según filtros
        if (isset($filtros['tipo'])) {
            switch($filtros['tipo']) {
                case 'compras':
                    $where[] = "c.id_comprador = ?";
                    $params[] = $idUsuario;
                    break;
                case 'ventas':
                    $where[] = "d.id_usuario = ?";
                    $params[] = $idUsuario;
                    break;
                default:
                    $where[] = "(d.id_usuario = ? OR c.id_comprador = ?)";
                    $params[] = $idUsuario;
                    $params[] = $idUsuario;
            }
        }

        if (!empty($filtros['fecha_desde'])) {
            $where[] = "c.fecha_compra >= ?";
            $params[] = $filtros['fecha_desde'];
        }

        if (!empty($filtros['fecha_hasta'])) {
            $where[] = "c.fecha_compra <= ?";
            $params[] = $filtros['fecha_hasta'];
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $query = "SELECT c.*, d.titulo, d.imagen, d.precio, 
                        u_vendedor.username as vendedor,
                        u_comprador.username as comprador,
                        tm.nombre as tipo_material
                 FROM compras c 
                 JOIN desperdicios d ON c.id_desperdicio = d.id 
                 JOIN usuarios u_vendedor ON d.id_usuario = u_vendedor.id 
                 JOIN usuarios u_comprador ON c.id_comprador = u_comprador.id 
                 JOIN tipo_material tm ON d.id_tipo_material = tm.id 
                 {$whereClause}
                 ORDER BY c.fecha_compra DESC 
                 LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;

        return $this->query($query, $params);
    }

    public function obtenerEstadisticas($idUsuario) {
        $stats = [];

        // Total compras
        $query = "SELECT COUNT(*) as total, SUM(precio) as total_gastado 
                 FROM compras c 
                 WHERE id_comprador = ?";
        $result = $this->query($query, [$idUsuario]);
        $stats['compras'] = $result[0];

        // Total ventas
        $query = "SELECT COUNT(*) as total, SUM(c.precio) as total_ganado 
                 FROM compras c 
                 JOIN desperdicios d ON c.id_desperdicio = d.id 
                 WHERE d.id_usuario = ?";
        $result = $this->query($query, [$idUsuario]);
        $stats['ventas'] = $result[0];

        // Material más comprado
        $query = "SELECT tm.nombre, COUNT(*) as cantidad 
                 FROM compras c 
                 JOIN desperdicios d ON c.id_desperdicio = d.id 
                 JOIN tipo_material tm ON d.id_tipo_material = tm.id 
                 WHERE c.id_comprador = ? 
                 GROUP BY tm.id 
                 ORDER BY cantidad DESC 
                 LIMIT 1";
        $result = $this->query($query, [$idUsuario]);
        $stats['material_mas_comprado'] = $result[0] ?? null;

        return $stats;
    }
}