<?php
class Compras extends DBAbstract {
    public function crear($datos) {
        return $this->transaction(function() use ($datos) {
            // Verificar stock
            $desperdicio = $this->query(
                "SELECT cantidad FROM desperdicios WHERE id = ? AND estado = 'disponible'", 
                [$datos['id_desperdicio']]
            );
            
            if (empty($desperdicio) || $desperdicio[0]['cantidad'] < $datos['cantidad']) {
                throw new Exception('Stock no disponible');
            }

            // Primera operación: Insertar la compra
            $query = "INSERT INTO compras (id_desperdicio, id_comprador, fecha_compra, precio, estado) 
                     VALUES (?, ?, NOW(), ?, 'pendiente')";
            
            $result = $this->query($query, [
                $datos['id_desperdicio'],
                $datos['id_comprador'],
                $datos['precio']
            ]);

            // Segunda operación: Actualizar el estado del desperdicio
            $query = "UPDATE desperdicios SET estado = 'vendido' WHERE id = ?";
            $this->query($query, [$datos['id_desperdicio']]);

            return $this->setResponse('success', 'Compra exitosa', 'La compra se realizó correctamente');
        });
    }

    public function listarPorComprador($idComprador, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $query = "SELECT c.*, d.titulo, d.imagen, d.precio, u.username as vendedor 
                 FROM compras c 
                 JOIN desperdicios d ON c.id_desperdicio = d.id 
                 JOIN usuarios u ON d.id_usuario = u.id 
                 WHERE c.id_comprador = ? 
                 ORDER BY c.fecha_compra DESC 
                 LIMIT ? OFFSET ?";
                 
        return $this->query($query, [$idComprador, $limit, $offset]);
    }

    public function contarPorComprador($idComprador) {
        $query = "SELECT COUNT(*) as total FROM compras WHERE id_comprador = ?";
        $result = $this->query($query, [$idComprador]);
        return $result[0]['total'];
    }
}