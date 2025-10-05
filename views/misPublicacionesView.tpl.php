<?php
<div class="container mt-4">
    <?php if (!empty($SUCCESS)): ?>
        <div class="alert alert-success"><?php echo $SUCCESS; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($ERROR)): ?>
        <div class="alert alert-danger"><?php echo $ERROR; ?></div>
    <?php endif; ?>

    <h2>Mis Publicaciones</h2>
    
    <div class="row">
        <?php if (empty($PUBLICACIONES)): ?>
            <div class="col-12">
                <div class="alert alert-info">No tienes publicaciones activas.</div>
            </div>
        <?php else: ?>
            <?php foreach ($PUBLICACIONES as $publicacion): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($publicacion['imagen']); ?>" class="card-img-top" alt="Imagen del producto">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($publicacion['titulo'], ENT_QUOTES, 'UTF-8'); ?></h5>
                            <p class="card-text">
                                <strong>Precio:</strong> $<?php echo number_format($publicacion['precio'], 2); ?><br>
                                <strong>Material:</strong> <?php echo htmlspecialchars($publicacion['tipo_material']); ?><br>
                                <strong>Estado:</strong> <?php echo htmlspecialchars($publicacion['estado']); ?>
                            </p>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="id_desperdicio" value="<?php echo $publicacion['id']; ?>">
                                <button type="submit" name="eliminar_publicacion" class="btn btn-danger">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if ($TOTAL_PAGES > 1): ?>
        <nav aria-label="Navegación de páginas">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $TOTAL_PAGES; $i++): ?>
                    <li class="page-item <?php echo $i == $CURRENT_PAGE ? 'active' : ''; ?>">
                        <a class="page-link" href="?slug=mis-publicaciones&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
>