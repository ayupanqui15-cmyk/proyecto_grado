<!-- Estilos personalizados avanzados para el módulo de Empleados -->
<style>
    :root {
        --verde-principal: #1a5333; /* Color verde oscuro del menú lateral */
        --verde-hover: #113621;
        --verde-claro-accent: #2c8551;
        --gris-fondo-inputs: #f8fafc;
        --gris-textos: #4a5568;
        --borde-suave: #e2e8f0;
        
        --morado-editar: #7030a0;
        --morado-editar-hover: #5a2582;
        --rojo-eliminar: #e53e3e;
        --rojo-eliminar-hover: #c53030;
    }

    /* Contenedores de la Interfaz */
    .breadcome-list {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03) !important;
        padding: 24px !important;
    }
    .sparkline8-list {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.04) !important;
        padding: 24px;
    }

    /* Botón Nuevo Empleado */
    .btn-rounded {
        border-radius: 50px !important;
        padding: 10px 26px !important;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-nuevo-empleado {
        background-color: var(--verde-principal) !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(26, 83, 51, 0.15);
    }
    .btn-nuevo-empleado:hover {
        background-color: var(--verde-hover) !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(26, 83, 51, 0.25);
    }

    /* Tabla con Estilo Flat Premium */
    #table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
    }
    #table thead th {
        background-color: #f1f5f9 !important;
        color: #334155 !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.7px;
        border: none !important;
        padding: 16px 12px !important;
    }
    #table tbody tr {
        transition: all 0.2s ease;
    }
    #table tbody tr:hover {
        background-color: rgba(26, 83, 51, 0.03) !important;
    }
    #table tbody td {
        vertical-align: middle !important;
        font-size: 13.5px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 14px 12px !important;
    }

    /* BADGES DE ATRIBUTOS (Colores pasteles suaves y armoniosos) */
    .badge-ci {
        background-color: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 700 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e2e8f0 !important;
        display: inline-block;
    }
    .badge-nacionalidad {
        background-color: #eef2ff !important;
        color: #4f46e5 !important;
        font-weight: 600 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e0e7ff !important;
        display: inline-block;
    }
    .badge-cargo {
        background-color: #e2f5ec !important;
        color: #0d6840 !important;
        font-weight: 700 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #cbdcd4 !important;
        display: inline-block;
    }
    .badge-direccion {
        background-color: #fffbeb !important;
        color: #b45309 !important;
        font-weight: 500 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #fde68a !important;
        display: inline-block;
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
    }
    .badge-correo {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        font-weight: 600 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #bae6fd !important;
        display: inline-block;
    }
    .badge-observaciones {
        background-color: #f3e8ff !important;
        color: #6b21a8 !important;
        font-weight: 500 !important;
        font-size: 12px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e9d5ff !important;
        display: inline-block;
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
    }

    /* Imagen o Avatar del Empleado */
    .avatar-table {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid var(--verde-claro-accent);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }
    .avatar-table:hover {
        transform: scale(1.1);
    }

    /* Botones de Acción en Tabla */
    .btn-editar-empleado {
        background-color: var(--morado-editar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-editar-empleado:hover {
        background-color: var(--morado-editar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(112, 48, 160, 0.2);
    }
    .btn-eliminar-empleado {
        background-color: var(--rojo-eliminar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-eliminar-empleado:hover {
        background-color: var(--rojo-eliminar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(229, 62, 98, 0.2);
    }

    /* Estilo de los Modales */
    .modal-content {
        border-radius: 20px !important;
        border: none !important;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
    }
    .modal-header {
        background: linear-gradient(135deg, var(--verde-principal) 0%, #257547 100%) !important;
        color: white !important;
        border-bottom: none;
        padding: 24px 30px !important;
    }
    .modal-header .modal-title, .modal-header h4 {
        font-weight: 700;
        font-size: 19px;
        letter-spacing: 0.3px;
        color: white !important;
    }
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
        opacity: 0.8;
    }
    .modal-body {
        padding: 30px !important;
    }
    .modal-footer {
        background-color: #f8fafc;
        border-top: 1px solid #edf2f7 !important;
        padding: 20px 30px !important;
    }

    /* Secciones dentro de Formularios */
    .form-section-title {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--verde-principal);
        letter-spacing: 1px;
        margin: 20px 0 12px 0;
        padding-bottom: 6px;
        border-bottom: 2px solid rgba(26, 83, 51, 0.08);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-section-title:first-of-type {
        margin-top: 0;
    }

    /* Inputs y Elementos de Formulario */
    .label-grid {
        font-weight: 700;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        color: var(--gris-textos);
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .label-grid i {
        color: var(--verde-claro-accent);
        font-size: 12px;
    }
    .form-control {
        height: 44px;
        border-radius: 10px !important;
        border: 1.5px solid var(--borde-suave);
        padding: 10px 14px;
        font-size: 13.5px;
        color: #334155;
        background-color: var(--gris-fondo-inputs);
        transition: all 0.25s ease-in-out;
    }
    .form-control:focus {
        background-color: #ffffff;
        border-color: var(--verde-claro-accent) !important;
        box-shadow: 0 0 0 4px rgba(44, 133, 81, 0.12) !important;
        outline: none;
    }
    textarea.form-control {
        height: auto !important;
        min-height: 80px;
    }
    .form-control:hover:not(:focus) {
        border-color: #cbd5e1;
    }

    /* Previsualización de Imagen */
    .img-preview-box {
        border: 2px dashed var(--borde-suave);
        border-radius: 12px;
        padding: 12px;
        background-color: var(--gris-fondo-inputs);
        display: inline-block;
    }
    .img-preview-box img {
        border-radius: 8px;
        object-fit: cover;
    }

    /* Ajustes del Breadcrumb */
    .breadcome-menu {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        font-size: 14px;
    }
    .breadcome-menu li a {
        color: var(--verde-principal);
        text-decoration: none;
        font-weight: 500;
    }
    .breadcome-menu li a:hover {
        color: var(--verde-hover);
    }
    .breadcome-menu .bread-blod {
        color: #6c757d;
        font-weight: 500;
    }
    .bread-slash {
        margin: 0 8px;
        color: #dee2e6;
    }
</style>

<!-- Breadcome Start-->
<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcome-list shadow-reset">                
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="modal-area-button">
                                <button type="button" class="btn btn-rounded btn-nuevo-empleado" data-bs-toggle="modal" data-bs-target="#newempleado">
                                    <i class="fa fa-user-plus"></i>&nbsp; Nuevo empleado
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod">Empleado</span></li>
                            </ul>
                        </div>
                    </div>             
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcome End-->

<div class="welcome-adminpro-area">
 <div class="static-table-area mg-b-15">
  <div class="container-fluid">
    <div class="card-body">
    <div class="sparkline8-list shadow-reset">
        <div class="sparkline8-graph">
          <div class="static-table-list">
          <div id="toolbar">
            <div class="btn-group" role="group"></div>
          </div>
          <div class="table-responsive"> 
          <table id="table" class="table-striped" 
                 data-bs-toggle="table" 
                 data-pagination="true" 
                 data-search="true" 
                 data-show-columns="true" 
                 data-show-pagination-switch="true" 
                 data-show-refresh="true" 
                 data-key-events="true" 
                 data-show-toggle="true" 
                 data-resizable="true" 
                 data-cookie="true" 
                 data-cookie-id-table="saveId" 
                 data-show-export="true" 
                 data-click-to-select="true" 
                 data-toolbar="#toolbar" 
                 data-unique-id="id_empleado"
                 data-locale="es-ES">
                <thead>
                    <tr>
                        <th>Numero de Identidad CI/P</th>
                        <th>Nombre de Empleado</th>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Género</th>
                        <th>Foto de Empleado</th>
                        <th>Estado Civil</th>
                        <th>Nacionalidad</th>
                        <th>Cargo del Empleado</th>
                        <th>Teléfono/Celular</th>
                        <th>Dirección de Empleado</th>
                        <th>Correo Electronico</th> 
                        <th>Observaciones</th>      
                        <th>Acción de Funciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($this->model->Listar() as $r): ?>
                    <tr>
                        <td>
                            <span class="badge badge-ci"><?php echo $r->ci; ?></span>
                        </td>
                        <td><strong><?php echo $r->nombre; ?></strong></td>
                        <td><?php echo $r->appaterno; ?></td>
                        <td><?php echo $r->apmaterno; ?></td>
                        <td><?php echo $r->fecha_nac; ?></td>
                        <td><span class="badge bg-light text-dark"><?php echo $r->genero; ?></span></td>
                        <td>
                            <a href="<?php echo $r->imagen; ?>" target="_blank" data-lightbox="image-1">
                                <img src="<?php echo $r->imagen; ?>" class="avatar-table">
                            </a>
                        </td>
                        <td><?php echo $r->estado_civil; ?></td>
                        <td>
                            <span class="badge badge-nacionalidad"><?php echo $r->nacionalidad; ?></span>
                        </td>
                        <td>
                            <span class="badge badge-cargo"><?php echo $r->cargo; ?></span>
                        </td>
                        <td><?php echo $r->telefono; ?></td>
                        <td>
                            <span class="badge badge-direccion" title="<?php echo $r->direccion; ?>"><?php echo $r->direccion; ?></span>
                        </td>
                        <td>
                            <span class="badge badge-correo"><?php echo $r->correo; ?></span>
                        </td>
                        <td>
                            <span class="badge badge-observaciones" title="<?php echo $r->observaciones; ?>"><?php echo $r->observaciones; ?></span>
                        </td>
                        <td>
                            <div class="btn-group gap-1">
                                <a href="#edit_<?php echo $r->id_empleado; ?>" class="btn btn-sm btn-editar-empleado" data-bs-toggle="modal">Editar</a>
                                <a href="#delete_<?php echo $r->id_empleado; ?>" class="btn btn-sm btn-eliminar-empleado" data-bs-toggle="modal">Eliminar</a>                
                            </div>    
                        </td>      
                    </tr>
                    
                    <!-- MODAL EDITAR EMPLEADO --> 
                    <div class="modal fade" id="edit_<?php echo $r->id_empleado; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title"><i class="fa fa-user-edit"></i> Editar Empleado</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-start">
                                    <form action="?c=empleado&a=InsEditar" method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="id_empleado" value="<?php echo $r->id_empleado; ?>">

                                        <!-- SECCIÓN 1: DATOS PERSONALES -->
                                        <div class="form-section-title">
                                            <i class="fa fa-user"></i> Información Personal
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-id-card"></i> CI</label>
                                                <input type="number" name="ci" class="form-control" value="<?php echo $r->ci; ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-user"></i> Nombre</label>
                                                <input type="text" name="nombre" class="form-control" value="<?php echo $r->nombre; ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-venus-mars"></i> Género</label>
                                                <select name="genero" class="form-control select2" required>
                                                    <option value="Masculino" <?php echo ($r->genero == 'Masculino') ? 'selected' : ''; ?>>MASCULINO</option>
                                                    <option value="Femenino" <?php echo ($r->genero == 'Femenino') ? 'selected' : ''; ?>>FEMENINO</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="label-grid">Apellido Paterno</label>
                                                <input type="text" name="appaterno" class="form-control" value="<?php echo $r->appaterno; ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="label-grid">Apellido Materno</label>
                                                <input type="text" name="apmaterno" class="form-control" value="<?php echo $r->apmaterno; ?>" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-calendar-alt"></i> Fecha Nacimiento</label>
                                                <input type="date" name="fecha_nac" class="form-control" value="<?php echo $r->fecha_nac; ?>" min="1980-01-01" max="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-heart"></i> Estado Civil</label>
                                                <select name="estado_civil" class="form-control select2" required>
                                                    <option value="Soltero" <?php echo ($r->estado_civil == 'Soltero') ? 'selected' : ''; ?>>SOLTERO</option>
                                                    <option value="Casado" <?php echo ($r->estado_civil == 'Casado') ? 'selected' : ''; ?>>CASADO</option>
                                                    <option value="Divorciado" <?php echo ($r->estado_civil == 'Divorciado') ? 'selected' : ''; ?>>DIVORCIADO</option>
                                                    <option value="Viudo" <?php echo ($r->estado_civil == 'Viudo') ? 'selected' : ''; ?>>VIUDO</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-globe"></i> Nacionalidad</label>
                                                <input type="text" name="nacionalidad" class="form-control" value="<?php echo $r->nacionalidad; ?>" required>
                                            </div>
                                        </div>

                                        <!-- SECCIÓN 2: PUESTO Y CONTACTO -->
                                        <div class="form-section-title">
                                            <i class="fa fa-briefcase"></i> Puesto y Contacto
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-user-tag"></i> Cargo</label>
                                                <select name="cargo" class="form-control select2" required>
                                                    <option value="Administrador General" <?php echo ($r->cargo == 'Administrador General') ? 'selected' : ''; ?>>Administrador General</option>
                                                    <option value="Recepcionista" <?php echo ($r->cargo == 'Recepcionista') ? 'selected' : ''; ?>>Recepcionista</option>
                                                    <option value="Mantenimiento" <?php echo ($r->cargo == 'Mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
                                                    <option value="Personal de Limpieza" <?php echo ($r->cargo == 'Personal de Limpieza') ? 'selected' : ''; ?>>Personal de Limpieza</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-phone"></i> Teléfono</label>
                                                <input type="text" name="telefono" class="form-control" value="<?php echo $r->telefono; ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="label-grid"><i class="fa fa-envelope"></i> Correo</label>
                                                <input type="email" name="correo" class="form-control" value="<?php echo $r->correo; ?>" required>
                                            </div>
                                        </div>

                                        <!-- SECCIÓN 3: ARCHIVOS Y DIRECCIÓN -->
                                        <div class="form-section-title">
                                            <i class="fa fa-folder-open"></i> Archivos y Dirección
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="label-grid"><i class="fa fa-image"></i> Fotografía del Empleado</label>
                                                <input type="file" name="imagen" class="form-control mb-2" accept="image/*">
                                                <div class="text-center mt-2">
                                                    <div class="img-preview-box">
                                                        <img src="<?php echo $r->imagen; ?>" width="100px" height="100px" id="preview_<?php echo $r->id_empleado; ?>">
                                                    </div>
                                                    <input type="hidden" name="imagen_actual" value="<?php echo $r->imagen; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="label-grid"><i class="fa fa-map-marker-alt"></i> Dirección de Domicilio</label>
                                                <textarea name="direccion" class="form-control" rows="4" required><?php echo $r->direccion; ?></textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <label class="label-grid"><i class="fa fa-comments"></i> Observaciones o Notas</label>
                                                <textarea name="observaciones" class="form-control" rows="2"><?php echo $r->observaciones; ?></textarea>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 px-0 pb-0">
                                            <button type="submit" name="actualizar" class="btn btn-rounded btn-nuevo-empleado">
                                                <i class="fa fa-check"></i> Guardar Cambios
                                            </button>
                                            <button type="button" class="btn btn-danger btn-rounded" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- MODAL ELIMINAR EMPLEADO -->
                     <div class="modal fade" id="delete_<?php echo $r->id_empleado; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title"><i class="fa fa-trash-alt"></i> Eliminar Registro</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center bg-white py-4">	
                                    <p class="mb-2" style="font-size: 15px; color: #64748b;">¿Está seguro de que desea eliminar permanentemente a este empleado del sistema?</p>
                                    <h3 class="text-danger font-weight-bold" style="font-size: 22px;"><?php echo $r->nombre ?></h3>
                                </div>
                                <div class="modal-footer border-0 justify-content-center pt-0">
                                    <a href="?c=empleado&a=Eliminar&id_empleado=<?php echo $r->id_empleado; ?>" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i>&nbsp;&nbsp;Sí, Eliminar</a>
                                    <button type="button" class="btn btn-primary btn-rounded" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
          </div>
        </div>
    </div>
  </div>
</div>
</div>

<!-- MODAL NUEVO EMPLEADO -->
<div class="modal fade" id="newempleado" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fa fa-user-plus"></i> Registrar Nuevo Empleado</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start bg-white">
                <form action="?c=empleado&a=Insertar" method="post" enctype="multipart/form-data" id="formNuevoEmpleado">
                    
                    <!-- SECCIÓN 1: DATOS PERSONALES -->
                    <div class="form-section-title">
                        <i class="fa fa-user"></i> Información Personal
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-id-card"></i> N.CI</label>
                            <input type="number" name="ci" class="form-control" placeholder="Ingrese el número de identidad..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-user"></i> Nombre</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ingrese el nombre..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-venus-mars"></i> Género</label>
                            <select name="genero" class="form-control select2" required>
                                <option value="">Seleccione género</option>
                                <option value="Masculino">MASCULINO</option>
                                <option value="Femenino">FEMENINO</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="label-grid">Apellido Paterno</label>
                            <input type="text" name="appaterno" class="form-control" placeholder="Ingrese el apellido paterno..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-grid">Apellido Materno</label>
                            <input type="text" name="apmaterno" class="form-control" placeholder="Ingrese el apellido materno..." required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-calendar-alt"></i> Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nac" class="form-control" min="1990-01-01" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-heart"></i> Estado Civil</label>
                            <select name="estado_civil" class="form-control select2" required>
                                <option value="">Seleccione estado civil</option>
                                <option value="Soltero">SOLTERO</option>
                                <option value="Casado">CASADO</option>
                                <option value="Divorciado">DIVORCIADO</option>
                                <option value="Viudo">VIUDO</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-globe"></i> Nacionalidad</label>
                            <input type="text" name="nacionalidad" class="form-control" placeholder="Ingrese la nacionalidad..." required>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: PUESTO Y CONTACTO -->
                    <div class="form-section-title">
                        <i class="fa fa-briefcase"></i> Puesto y Contacto
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-user-tag"></i> Cargo</label>
                            <select name="cargo" class="form-control select2" required>
                                <option value="">Seleccione un Cargo</option>
                                <option value="Administrador General">Administrador General</option>
                                <option value="Recepcionista">Recepcionista</option>
                                <option value="Mantenimiento">Mantenimiento</option>
                                <option value="Personal de Limpieza">Personal de Limpieza</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-phone"></i> Teléfono</label>
                            <input type="number" name="telefono" class="form-control" placeholder="Ingrese el número de contacto..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-envelope"></i> Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control" placeholder="Ingrese el correo electrónico..." required>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: ARCHIVOS Y DIRECCIÓN -->
                    <div class="form-section-title">
                        <i class="fa fa-folder-open"></i> Archivos y Dirección
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-image"></i> Subir Foto de Perfil</label>
                            <input type="file" id="imagen" name="imagen" class="form-control mb-2" accept="image/*" required>
                            <div class="text-center mt-2">
                                <div class="img-preview-box">
                                    <img src="view/img/default.jpg" width="100px" height="100px" id="preview" style="object-fit: cover;">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-map-marker-alt"></i> Dirección de Domicilio</label>
                            <textarea name="direccion" class="form-control" rows="4" placeholder="Ingrese la dirección completa..." required></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="label-grid"><i class="fa fa-comments"></i> Observaciones o Notas</label>
                            <textarea name="observaciones" class="form-control" rows="2" placeholder="Ingrese observaciones o notas adicionales..." required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-0 pb-0">
                        <button type="submit" class="btn btn-rounded btn-nuevo-empleado">
                            <i class="fa fa-save"></i>&nbsp;&nbsp;Guardar Empleado
                        </button>
                        <button type="button" class="btn btn-danger btn-rounded" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>