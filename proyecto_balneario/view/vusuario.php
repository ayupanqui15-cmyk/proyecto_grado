<!-- ESTILOS PERSONALIZADOS DE ALTO IMPACTO (MODERNO Y COLORIDO) -->
<style>
    :root {
        --color-primario: #1e4620; /* Verde bosque del Balneario */
        --color-primario-hover: #143015;
        --color-secundario: #f1b21c; /* Dorado / Amarillo */
        --color-secundario-hover: #d69b12;
        --color-fondo-tarjeta: #ffffff;
        --border-radius-lg: 16px;
        --border-radius-sm: 8px;
        --shadow-suave: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    /* Botón Nuevo Usuario */
    .btn-nuevo-usuario {
        background-color: var(--color-primario) !important;
        border: 2px solid var(--color-primario) !important;
        color: #ffffff !important;
        font-weight: 600;
        padding: 10px 24px;
        box-shadow: 0 4px 15px rgba(30, 70, 32, 0.2);
        transition: all 0.3s ease;
    }
    .btn-nuevo-usuario:hover {
        background-color: var(--color-secundario) !important;
        border-color: var(--color-secundario) !important;
        color: #1e4620 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(241, 178, 28, 0.3);
    }

    /* Tarjetas y Contenedores */
    .breadcome-list, .sparkline8-list {
        background: var(--color-fondo-tarjeta);
        border-radius: var(--border-radius-lg) !important;
        border: none !important;
        box-shadow: var(--shadow-suave) !important;
        padding: 24px !important;
        margin-bottom: 25px;
    }

    /* Tabla de Datos Premium */
    .static-table-list {
        border-radius: var(--border-radius-sm);
        overflow: hidden;
    }
    .table-striped {
        width: 100% !important;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-striped thead th {
        background-color: var(--color-primario) !important;
        color: #ffffff !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.8px;
        padding: 15px !important;
        border: none !important;
    }
    .table-striped tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-striped tbody tr:hover {
        background-color: rgba(241, 178, 28, 0.08) !important;
    }
    .table-striped tbody td {
        padding: 14px 15px !important;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        color: #495057;
        font-weight: 500;
    }

    /* Badges y Roles */
    .badge-rol {
        background-color: rgba(30, 70, 32, 0.1);
        color: var(--color-primario);
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: bold;
        display: inline-block;
        border: 1px solid rgba(30, 70, 32, 0.15);
    }

    /* Botones de Acción */
    .btn-editar-modern {
        background-color: var(--color-secundario) !important;
        color: #1e4620 !important;
        border: none;
        font-weight: 600;
        padding: 6px 16px;
        transition: all 0.2s;
    }
    .btn-editar-modern:hover {
        background-color: var(--color-secundario-hover) !important;
        transform: scale(1.05);
    }
    .btn-eliminar-modern {
        background-color: #e74c3c !important;
        color: #ffffff !important;
        border: none;
        font-weight: 600;
        padding: 6px 16px;
        transition: all 0.2s;
    }
    .btn-eliminar-modern:hover {
        background-color: #c0392b !important;
        transform: scale(1.05);
    }

    /* Estilos de Modales Modernos */
    .modal-content {
        border-radius: var(--border-radius-lg);
        border: none;
        box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .modal-header {
        border-bottom: none;
        padding: 20px 24px;
    }
    .modal-header.bg-primary {
        background-color: var(--color-primario) !important;
    }
    .modal-header.bg-danger {
        background-color: #e74c3c !important;
    }
    .modal-body {
        padding: 24px;
    }
    .form-control, .form-select {
        border-radius: var(--border-radius-sm);
        border: 1.5px solid #e0e0e0;
        padding: 10px 14px;
        transition: all 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--color-primario);
        box-shadow: 0 0 0 3px rgba(30, 70, 32, 0.15);
    }
    .modal-footer {
        border-top: none;
        padding: 15px 24px 24px;
    }

    /* 
       ESTILOS ELIMINA-CONFLICTOS PARA EL CAMPO DE CONTRASEÑA MODERNO
    */
    .custom-password-group {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        width: 100% !important;
        height: 42px !important;
        border: 1.5px solid #dcdcdc !important;
        border-radius: var(--border-radius-sm) !important;
        background-color: #ffffff !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
        padding: 0 !important;
        margin: 0 !important;
        transition: border-color 0.25s ease, box-shadow 0.25s ease !important;
    }
    
    /* El efecto focus se aplica estrictamente al contenedor padre */
    .custom-password-group:focus-within {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.15) !important;
    }

    /* Celda del Candado Izquierdo */
    .password-icon-left {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 44px !important;
        min-width: 44px !important;
        height: 100% !important;
        border: none !important;
        border-right: 1.5px solid #e5e7eb !important;
        background-color: #ffffff !important;
        box-sizing: border-box !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Input de Contraseña: Neutraliza bordes, outlines y sombras nativas del navegador */
    input.custom-password-input,
    input.custom-password-input:focus,
    input.custom-password-input:active {
        flex: 1 !important;
        width: 100% !important;
        height: 100% !important;
        border: none !important;
        outline: none !important;
        outline: 0 !important;
        box-shadow: none !important;
        padding: 0 14px !important;
        margin: 0 !important;
        background-color: transparent !important;
        background: transparent !important;
        font-size: 0.95rem !important;
        color: #334155 !important;
        border-radius: 0 !important;
        box-sizing: border-box !important;
    }

    /* Botón del Ojo Derecho */
    .btn-toggle-password-custom,
    .btn-toggle-password-custom:focus,
    .btn-toggle-password-custom:active {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 44px !important;
        min-width: 44px !important;
        height: 100% !important;
        border: none !important;
        border-left: 1.5px solid #e5e7eb !important;
        background-color: #ffffff !important;
        background: #ffffff !important;
        cursor: pointer !important;
        padding: 0 !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        outline: none !important;
        outline: 0 !important;
        box-shadow: none !important;
        transition: background-color 0.2s !important;
    }
    .btn-toggle-password-custom:hover {
        background-color: #f8fafc !important;
    }
</style>

<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcome-list shadow-reset">                
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="modal-area-button">
                                <button type="button" class="btn btn-nuevo-usuario rounded-pill" data-bs-toggle="modal" data-bs-target="#newusuario">
                                    <i class="fa fa-user-plus me-2"></i> Nuevo Usuario
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6">
                            <ul class="breadcome-menu">
                                <li><a href="#" style="color: var(--color-primario); font-weight: 600;">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod" style="color: #6c757d;">Usuario</span></li>
                            </ul>
                        </div>
                    </div>             
                </div>
            </div>
        </div>
    </div>
</div>

<div class="welcome-adminpro-area">
 <div class="static-table-area mg-b-15">
  <div class="container-fluid">
    <div class="card-body">
    <div class="sparkline8-list shadow-reset">
        <div class="sparkline8-graph">
          <div class="static-table-list">
          <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-unique-id="id_usuario">
                <thead>
                    <tr>
                        <th class="text-center">Login / Usuario</th>
                        <th class="text-center">Contraseña</th>
                        <th class="text-center">Rol Asignado</th>  
                        <th class="text-center">Acciones Disponibles</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $roles = $this->model->ListasDesplegable('rol');
                    $listaUsuarios = $this->model->Listar();
                    
                    if(!empty($listaUsuarios)):
                        foreach($listaUsuarios as $r): 
                    ?>
                    <tr>
                        <td class="text-center font-weight-bold"><strong><?php echo htmlspecialchars($r->login); ?></strong></td>
                        <td class="text-center text-muted">••••••••</td>
                        <td class="text-center">
                            <span class="badge-rol">
                                <i class="fa fa-shield me-1"></i> <?php echo htmlspecialchars($r->nombre_rol); ?>
                            </span>
                        </td>  
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="#edit_<?php echo $r->id_usuario; ?>" class="btn btn-sm btn-editar-modern rounded-pill me-2" data-bs-toggle="modal">
                                    <i class="fa fa-edit"></i> Editar
                                </a>
                                <a href="#delete_<?php echo $r->id_usuario; ?>" class="btn btn-sm btn-eliminar-modern rounded-pill" data-bs-toggle="modal">
                                    <i class="fa fa-trash"></i> Eliminar
                                </a>                
                            </div>    
                        </td>    
                    </tr>

                    <!-- MODAL EDITAR --> 
                    <div class="modal fade" id="edit_<?php echo $r->id_usuario; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h4 class="modal-title"><i class="fa fa-user-edit me-2"></i>Editar Usuario</h4>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="?c=usuario&a=InsEditar" method="post">
                                        <input type="hidden" name="id_usuario" value="<?php echo $r->id_usuario; ?>">
                                        <input type="hidden" name="id_empleado" value="<?php echo $r->id_empleado; ?>">
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-sm-3"><label class="form-label mb-0">Login</label></div>
                                            <div class="col-sm-9"><input type="text" name="login" class="form-control" value="<?php echo htmlspecialchars($r->login); ?>" required></div>
                                        </div>
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-sm-3"><label class="form-label mb-0">Nueva Contraseña</label></div>
                                            <div class="col-sm-9">
                                                <div class="custom-password-group">
                                                    <input type="password" name="password" class="custom-password-input" placeholder="Dejar vacío para no cambiar">
                                                    <button class="btn-toggle-password-custom" type="button" onclick="togglePasswordVisibility(this)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" style="color: #64748b; width: 18px; height: 18px; display: block;">
                                                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="password_actual" value="<?php echo $r->password; ?>">
                                            </div>
                                        </div>
                                        <div class="row mb-4 align-items-center">
                                            <div class="col-sm-3"><label class="form-label mb-0">Rol</label></div>
                                            <div class="col-sm-9">
                                                <select name="id_rol" class="form-select form-control" required>
                                                    <?php 
                                                    if($roles):
                                                        foreach($roles as $rol): 
                                                    ?>
                                                        <option value="<?php echo $rol->id_rol; ?>" <?php echo ($rol->id_rol == $r->id_rol) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($rol->nombre_rol); ?>
                                                        </option>
                                                    <?php 
                                                        endforeach;
                                                    endif; 
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer px-0 pb-0">
                                            <button type="submit" class="btn btn-nuevo-usuario rounded-pill">Guardar Cambios</button>
                                            <button type="button" class="btn btn-danger rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL ELIMINAR --> 
                    <div class="modal fade" id="delete_<?php echo $r->id_usuario; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h4 class="modal-title"><i class="fa fa-exclamation-triangle me-2"></i>Eliminar Usuario</h4>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center py-4">
                                    <i class="fa fa-times-circle text-danger mb-3" style="font-size: 3rem;"></i>
                                    <p class="fs-5">¿Está seguro de que desea eliminar al usuario <strong><?php echo htmlspecialchars($r->login); ?></strong>?</p>
                                </div>
                                <div class="modal-footer">
                                    <a href="?c=usuario&a=Eliminar&id_usuario=<?php echo $r->id_usuario; ?>" class="btn btn-danger rounded-pill px-4">SI, Eliminar</a>
                                    <button type="button" class="btn btn-primary rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php 
                        endforeach; 
                    else:
                    ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="fa fa-info-circle me-1"></i> No se encontraron usuarios registrados activos.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
          </table>
          </div>
        </div>
    </div>
  </div>
</div>
</div>

<!-- MODAL NUEVO USUARIO -->
<div class="modal fade" id="newusuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title"><i class="fa fa-user-plus me-2"></i>Nuevo Usuario</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="?c=usuario&a=Insertar" method="post">
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-3"><label class="form-label mb-0">Login</label></div>
                        <div class="col-sm-9"><input type="text" name="login" class="form-control" placeholder="Escriba el nombre de usuario" required></div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-3"><label class="form-label mb-0">Contraseña</label></div>
                        <div class="col-sm-9">
                            <div class="custom-password-group">
                                <input type="password" name="password" class="custom-password-input" placeholder="Ingresa la Contraseña" required>
                                <button class="btn-toggle-password-custom" type="button" onclick="togglePasswordVisibility(this)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" style="color: #64748b; width: 18px; height: 18px; display: block;">
                                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                        <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-3"><label class="form-label mb-0">Rol</label></div>
                        <div class="col-sm-9">
                            <select name="id_rol" class="form-select form-control" required>
                                <option value="" selected disabled>Seleccione un rol...</option>
                                <?php 
                                if($roles):
                                    foreach($roles as $rol): 
                                ?>
                                    <option value="<?php echo $rol->id_rol; ?>"><?php echo htmlspecialchars($rol->nombre_rol); ?></option>
                                <?php 
                                    endforeach;
                                endif; 
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer px-0 pb-0">
                        <button type="submit" class="btn btn-nuevo-usuario rounded-pill">Guardar Usuario</button>
                        <button type="button" class="btn btn-danger rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT SEGURO CON INTERCAMBIO DE SVG -->
<script>
    // Variables para guardar los códigos de los iconos SVG
    const svgEyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" style="color: #64748b; width: 18px; height: 18px; display: block;"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg>`;
    const svgEyeSlash = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" style="color: #64748b; width: 18px; height: 18px; display: block;"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822zm-4.12 2.851c-1.286-.19-2.207-1.11-2.397-2.397l.888.888c.03.3.18.58.438.838l.07.07c.258.258.538.408.838.438l.863.863z"/><path d="M4.654 4.13 1.14 1.14a.5.5 0 1 0-.708.708L3.21 4.564c-.397.4-.766.85-1.1 1.294C.83 6.94 0 8 0 8s3 5.5 8 5.5c1.173 0 2.285-.29 3.254-.788l1.635 1.636a.5.5 0 0 0 .708-.708l-9.143-9.144zM8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8c.028-.042.062-.09.1-.143l2.25 2.25a2.5 2.5 0 0 0 3.136 3.136l-.658-.658z"/></svg>`;

    function togglePasswordVisibility(button) {
        const passwordInput = button.closest('.custom-password-group').querySelector('input');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            button.innerHTML = svgEyeSlash;
        } else {
            passwordInput.type = 'password';
            button.innerHTML = svgEyeOpen;
        }
    }
</script>