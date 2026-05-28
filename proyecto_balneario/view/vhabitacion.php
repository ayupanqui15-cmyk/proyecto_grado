<!-- Estilos personalizados avanzados para el módulo de Habitaciones -->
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

    /* Botón Nueva Habitación */
    .btn-rounded {
        border-radius: 50px !important;
        padding: 10px 26px !important;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-nuevo-habitacion {
        background-color: var(--verde-principal) !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(26, 83, 51, 0.15);
    }
    .btn-nuevo-habitacion:hover {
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

    /* BADGES PARA CAMPOS DE HABITACIONES (Colores suaves y armoniosos) */
    .badge-numero-habitacion {
        background-color: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 700 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e2e8f0 !important;
        display: inline-block;
    }
    .badge-capacidad {
        background-color: #fffbeb !important;
        color: #b45309 !important;
        font-weight: 700 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #fde68a !important;
        display: inline-block;
    }

    /* Imagen o Preview de la Habitación en la Tabla */
    .img-table-habitacion {
        width: 55px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        border: 1.5px solid var(--borde-suave);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        transition: transform 0.2s ease;
    }
    .img-table-habitacion:hover {
        transform: scale(1.1);
    }

    /* Botones de Acción en Tabla */
    .btn-editar-habitacion {
        background-color: var(--morado-editar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-editar-habitacion:hover {
        background-color: var(--morado-editar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(112, 48, 160, 0.2);
    }
    .btn-eliminar-habitacion {
        background-color: var(--rojo-eliminar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-eliminar-habitacion:hover {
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

    /* Secciones del Formulario */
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
        text-align: center;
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
                                <button type="button" class="btn btn-rounded btn-nuevo-habitacion" data-bs-toggle="modal" data-bs-target="#newhabitacion">
                                    <i class="fa fa-plus"></i>&nbsp; Nueva Habitación
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod">Habitaciones</span></li>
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
                            <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_habitacion">
                                <thead>
                                    <tr>
                                        <th>Tipo de Habitación</th>
                                        <th>Numero de Habitación E Nom.Habitacion</th>
                                        <th>Descripción de la habitacion</th>
                                        <th>Capacidad o cantidad de Personas</th>
                                        <th>Foto de la Habitacion</th>   
                                        <th>Acción de Funciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($this->model->Listar() as $r): ?>
                                    <tr>
                                        <td><strong><?php echo $r->tipo_habitacion; ?></strong></td>
                                        <td>
                                            <span class="badge badge-numero-habitacion"><?php echo $r->numero_habitacion; ?></span>
                                        </td>
                                        <td><?php echo $r->descripcion; ?></td>
                                        <td>
                                            <span class="badge badge-capacidad"><?php echo $r->capacidad; ?> Personas.</span>
                                        </td>
                                        <td>
                                            <a href="<?php echo $r->imagen; ?>" target="_blank" data-lightbox="image-1">
                                                <img src="<?php echo $r->imagen; ?>" class="img-table-habitacion">
                                            </a>
                                        </td> 
                                        <td>
                                            <div class="btn-group gap-1">
                                                <a href="#edit_<?php echo $r->id_habitacion; ?>" class="btn btn-sm btn-editar-habitacion" data-bs-toggle="modal">Editar</a>
                                                <a href="#delete_<?php echo $r->id_habitacion; ?>" class="btn btn-sm btn-eliminar-habitacion" data-bs-toggle="modal">Eliminar</a>                
                                            </div>    
                                        </td>    
                                    </tr>

                                    <!-- MODAL EDITAR HABITACION --> 
                                    <div class="modal fade" id="edit_<?php echo $r->id_habitacion; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-bed"></i> Editar Habitación</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body bg-white text-start">
                                                    <form id="frm-id_habitacion-edit-<?php echo $r->id_habitacion; ?>" action="?c=habitacion&a=InsEditar" method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="id_habitacion" value="<?php echo $r->id_habitacion; ?>">
                                                        
                                                        <!-- SECCIÓN 1: DETALLES GENERALES -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-info-circle"></i> Especificaciones de la Habitación
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-door-open"></i> Tipo Habitación</label>
                                                                <input type="text" name="tipo_habitacion" class="form-control" value="<?php echo $r->tipo_habitacion; ?>" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-hashtag"></i> Número Habitación</label>
                                                                <input type="number" name="numero_habitacion" class="form-control" value="<?php echo $r->numero_habitacion; ?>" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-users"></i> Capacidad Máxima</label>
                                                                <input type="number" name="capacidad" class="form-control" value="<?php echo $r->capacidad; ?>" required>
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 2: CARACTERÍSTICAS -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-align-left"></i> Detalles y Servicios de la Habitación
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-12">
                                                                <label class="label-grid">Descripción General</label>
                                                                <textarea name="descripcion" class="form-control" rows="3" required><?php echo $r->descripcion; ?></textarea>
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 3: ARCHIVO / GALERÍA -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-image"></i> Fotografía del Ambiente
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-12">
                                                                <label class="label-grid">Subir Nueva Imagen</label>
                                                                <input type="file" name="imagen" class="form-control mb-3" accept="image/*">
                                                                <div class="text-center">
                                                                    <div class="img-preview-box">
                                                                        <img src="<?php echo $r->imagen; ?>" width="160px" height="110px" id="preview_edit_<?php echo $r->id_habitacion; ?>">
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="imagen_actual" value="<?php echo $r->imagen; ?>">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="modal-footer border-0 px-0 pb-0">
                                                            <button type="submit" name="actualizar" class="btn btn-rounded btn-nuevo-habitacion">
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

                                    <!-- MODAL ELIMINAR HABITACION -->
                                    <div class="modal fade" id="delete_<?php echo $r->id_habitacion; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-trash-alt"></i> Eliminar Registro</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center bg-white py-4">	
                                                    <p class="mb-2" style="font-size: 15px; color: #64748b;">¿Está seguro de que desea eliminar permanentemente esta habitación del sistema?</p>
                                                    <h3 class="text-danger font-weight-bold" style="font-size: 20px;"><?php echo $r->tipo_habitacion ?> - Habitación <?php echo $r->numero_habitacion ?></h3>
                                                </div>
                                                <div class="modal-footer border-0 justify-content-center pt-0">
                                                    <a href="?c=habitacion&a=Eliminar&id_habitacion=<?php echo $r->id_habitacion; ?>" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i>&nbsp;&nbsp;Sí, Eliminar</a>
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

<!-- MODAL NUEVO HABITACION -->
<div class="modal fade" id="newhabitacion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Registrar Nueva Habitación</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-white text-start">
                <form action="?c=habitacion&a=Insertar" method="post" enctype="multipart/form-data">
                    
                    <!-- SECCIÓN 1: DETALLES GENERALES -->
                    <div class="form-section-title">
                        <i class="fa fa-info-circle"></i> Especificaciones de la Habitación
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-door-open"></i> Tipo Habitación</label>
                            <input type="text" name="tipo_habitacion" class="form-control" placeholder="Colocar el Tipo de habitacion..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-hashtag"></i> Número Habitación</label>
                            <input type="number" name="numero_habitacion" class="form-control" placeholder="Numero de habitacion..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-users"></i> Capacidad Máxima</label>
                            <input type="number" name="capacidad" class="form-control" placeholder="la cantidad de personas..." required>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: CARACTERÍSTICAS -->
                    <div class="form-section-title">
                        <i class="fa fa-align-left"></i> Detalles y Servicios de la Habitación
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="label-grid">Descripción General</label>
                            <textarea name="descripcion" class="form-control" placeholder="Escribir la descripcion..." rows="3" required></textarea>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: ARCHIVO / GALERÍA -->
                    <div class="form-section-title">
                        <i class="fa fa-image"></i> Fotografía del Ambiente
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="label-grid">Subir Imagen</label>
                            <input type="file" id="imagen_nuevo" name="imagen" class="form-control mb-3" accept="image/*" required>
                            <div class="text-center">
                                <div class="img-preview-box">
                                    <img src="view/img/default.jpg" width="160px" height="110px" id="preview_nuevo" style="object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0 px-0 pb-0">
                        <button type="submit" class="btn btn-rounded btn-nuevo-habitacion">
                            <i class="fa fa-save"></i>&nbsp;&nbsp;Guardar Habitación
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

<script>
// Preview de imagen para nueva Habitacion
document.getElementById('imagen_nuevo')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview_nuevo').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// Preview de imagen para editar habitacion (Soporta múltiples modales)
document.addEventListener('DOMContentLoaded', function() {
    const editImageInputs = document.querySelectorAll('input[name="imagen"]');
    editImageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const modal = input.closest('.modal');
                    const preview = modal.querySelector('img[id^="preview_edit"]');
                    if (preview) {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
});
</script>