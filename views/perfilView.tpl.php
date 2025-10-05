<?php
// filepath: c:\xampp\htdocs\nose\views\perfilView.tpl.php
@component(head)
@component(sidebar)

<div class="main-content" id="mainContent">
    <header class="app-header">
        <h1>
            <i class="fas fa-user"></i>
            Mi Perfil
        </h1>
    </header>

    <main class="container py-4">
        {{ #if ERROR_PERFIL }}
            <div class="alert alert-danger">{{ERROR_PERFIL}}</div>
        {{ /if }}
        
        {{ #if SUCCESS_PERFIL }}
            <div class="alert alert-success">{{SUCCESS_PERFIL}}</div>
        {{ /if }}

        <div class="row">
            <!-- Información del Perfil -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Información Personal</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="?slug=perfil">
                            <input type="hidden" name="update_profile">
                            <div class="mb-3">
                                <label for="username" class="form-label">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="username" 
                                       name="username" value="{{USER_NAME}}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" 
                                       name="email" value="{{USER_EMAIL}}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Actualizar Perfil
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cambio de Contraseña -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Cambiar Contraseña</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="?slug=perfil">
                            <input type="hidden" name="change_password">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Contraseña Actual</label>
                                <input type="password" class="form-control" id="current_password" 
                                       name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="new_password" 
                                       name="new_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmar Nueva Contraseña</label>
                                <input type="password" class="form-control" id="confirm_password" 
                                       name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i>
                                Cambiar Contraseña
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@component(footer)