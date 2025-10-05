<?php
<div class="container mt-4">
    <h2>Historial de Transacciones</h2>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Estadísticas</h5>
                    <ul class="list-unstyled">
                        <li>Total Compras: <?php echo $ESTADISTICAS['compras']['total']; ?></li>
                        <li>Total Gastado: $<?php echo number_format($ESTADISTICAS['compras']['total_gastado'], 2); ?></li>
                        <li>Total Ventas: <?php echo $ESTADISTICAS['ventas']['total']; ?></li>
                        <li>Total Ganado: $<?php echo number_format($ESTADISTICAS['ventas']['total_ganado'], 2); ?></li>
                        <li>Material más comprado: <?php echo htmlspecialchars($ESTADISTICAS['material_mas_comprado']['nombre']); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <form method="GET" class="row g-3">
            <input type="hidden" name="slug" value="historial">
            <div class="col-md-3">
                <label class="form-label">Tipo:</label>
                <select name="tipo" class="form-select">
                    <option value="todos" <?php echo ($FILTROS['tipo'] == 'todos') ? 'selected' : ''; ?>>Todos</option>
                    <option value="compras" <?php echo ($FILTROS['tipo'] == 'compras') ? 'selected' : ''; ?>>Compras</option>
                    <option value="ventas" <?php echo ($FILTROS['tipo'] == 'ventas') ? 'selected' : ''; ?>>Ventas</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Desde:</label>
                <input type="date" name="fecha_desde" class="form-control" value="<?php echo $FILTROS['fecha_desde']; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hasta:</label>
                <input type="date" name="fecha_hasta" class="form-control" value="<?php echo $FILTROS['fecha_hasta']; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">Filtrar</button>
            </div>
        </form>
    </div>

    <?php if (empty($HISTORIAL)): ?>
        <div class="alert alert-info">No hay transacciones para mostrar.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Producto</th>
                        <th>Vendedor/Comprador</th>
                        <th>Material</th>
                        <th>Precio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($HISTORIAL as $item): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($item['fecha_compra'])); ?></td>
                            <td><?php echo $item['id_comprador'] == $_SESSION['user_id'] ? 'Compra' : 'Venta'; ?></td>
                            <td><?php echo htmlspecialchars($item['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($item['id_comprador'] == $_SESSION['user_id'] ? $item['vendedor'] : $item['comprador']); ?></td>
                            <td><?php echo htmlspecialchars($item['tipo_material']); ?></td>
                            <td>$<?php echo number_format($item['precio'], 2); ?></td>
                            <td><?php echo htmlspecialchars($item['estado']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($TOTAL_PAGES > 1): ?>
        <nav aria-label="Navegación de páginas">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $TOTAL_PAGES; $i++): ?>
                    <li class="page-item <?php echo $i == $CURRENT_PAGE ? 'active' : ''; ?>">
                        <a class="page-link" href="?slug=historial&page=<?php echo $i; ?>&tipo=<?php echo $FILTROS['tipo']; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>