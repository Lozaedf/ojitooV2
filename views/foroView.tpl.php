<?php
@component(head)
@component(sidebar)

<div class="main-content" id="mainContent">
    <header class="app-header">
        <h1>
            <i class="fas fa-comments"></i>
            {{forum_title}}
        </h1>
        
        <div class="user-info">
            {{ #if SESSION_LOGGED_IN }}
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newPostModal">
                    <i class="fas fa-plus"></i>
                    Nueva Publicación
                </button>
            {{ /if }}
        </div>
    </header>

    <main class="container py-4">
        <!-- Alertas -->
        {{ #if ERROR }}
            <div class="alert alert-danger">{{ERROR}}</div>
        {{ /if }}
        
        {{ #if SUCCESS }}
            <div class="alert alert-success">{{SUCCESS}}</div>
        {{ /if }}

        <!-- Lista de publicaciones -->
        <div class="forum-posts">
            {{ #if PUBLICACIONES }}
                {{ #each PUBLICACIONES }}
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">{{titulo}}</h5>
                            <p class="card-text">{{contenido}}</p>
                            <div class="post-meta text-muted">
                                <small>
                                    <i class="fas fa-user"></i> {{autor}}
                                    <i class="fas fa-clock ms-3"></i> {{fecha}}
                                </small>
                            </div>
                        </div>
                    </div>
                {{ /each }}
            {{ else }}
                <div class="alert alert-info">
                    No hay publicaciones disponibles.
                </div>
            {{ /if }}
        </div>

        <!-- Paginación -->
        {{ #if TOTAL_PAGES > 1 }}
            <nav aria-label="Navegación de páginas">
                <ul class="pagination justify-content-center">
                    {{ #for i in 1..TOTAL_PAGES }}
                        <li class="page-item {{#if i == CURRENT_PAGE}}active{{/if}}">
                            <a class="page-link" href="?slug=foro&page={{i}}">{{i}}</a>
                        </li>
                    {{ /for }}
                </ul>
            </nav>
        {{ /if }}
    </main>
</div>

<!-- Modal Nueva Publicación -->
<div class="modal fade" id="newPostModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva Publicación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    <div class="mb-3">
                        <label for="contenido" class="form-label">Contenido</label>
                        <textarea class="form-control" id="contenido" name="contenido" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="nueva_publicacion" class="btn btn-primary">Publicar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@component(footer)