<?php
<div class="container mt-4">
    <h2>Mis Compras</h2>

    <div class="mb-4">
        <form method="GET" class="row g-3">
            <input type="hidden" name="slug" value="mis-compras">
            <div class="col-md-4">
                <label class="form-label">Desde:</label>
                <input type="date" name="fecha_desde" class="form-control" value="<?php echo $FILTROS['fecha_desde'] ?? ''; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hasta:</label>
                <input type="date" name="fecha_hasta" class="form-control" value="<?php echo $FILTROS['fecha_hasta'] ?? ''; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">Filtrar</button>
            </div>
        </form>
    </div>

    <?php if (empty($COMPRAS)): ?>
        <div class="alert alert-info">No has realizado ninguna compra aún.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Vendedor</th>
                        <th>Precio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($COMPRAS as $compra): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($compra['fecha_compra'])); ?></td>
                            <td><?php echo htmlspecialchars($compra['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($compra['vendedor']); ?></td>
                            <td>$<?php echo number_format($compra['precio'], 2); ?></td>
                            <td><?php echo htmlspecialchars($compra['estado']); ?></td>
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
                        <a class="page-link" href="?slug=mis-compras&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>