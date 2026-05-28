<!-- Estilos personalizados avanzados para un diseño moderno y minimalista -->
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

    /* Contenedores Principales */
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

    /* Botón Nuevo Proveedor */
    .btn-rounded {
        border-radius: 50px !important;
        padding: 10px 26px !important;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-nuevo-proveedor {
        background-color: var(--verde-principal) !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(26, 83, 51, 0.15);
    }
    .btn-nuevo-proveedor:hover {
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
    .badge-contacto {
        background-color: #f3e8ff !important;
        color: #6b21a8 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e9d5ff !important;
        display: inline-block;
    }
    .badge-telefono {
        background-color: #e2f5ec !important;
        color: #0d6840 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #cbdcd4 !important;
        display: inline-block;
    }
    .badge-direccion {
        background-color: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 500 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e2e8f0 !important;
        display: inline-block;
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
    }
    .badge-correo {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #bae6fd !important;
        display: inline-block;
    }

    /* Botones de Acción Rediseñados */
    .btn-editar-proveedor {
        background-color: var(--morado-editar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-editar-proveedor:hover {
        background-color: var(--morado-editar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(112, 48, 160, 0.2);
    }
    .btn-eliminar-proveedor {
        background-color: var(--rojo-eliminar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-eliminar-proveedor:hover {
        background-color: var(--rojo-eliminar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(229, 62, 98, 0.2);
    }

    /* Modales Estilo Moderno */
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

    /* Secciones dentro de los Formularios */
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
        font-size: 11px;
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

    /* Remoción de estilos predeterminados de Bootstrap para feedback */
    .form-control, 
    .was-validated .form-control:invalid, 
    .was-validated .form-control:valid, 
    .form-control.is-invalid, 
    .form-control.is-valid {
        background-image: none !important; 
        box-shadow: none !important;
    }

    .invalid-feedback {
        font-size: 11px;
        font-weight: 600;
        color: var(--rojo-eliminar);
        margin-top: 4px;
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
                                <button type="button" class="btn btn-rounded btn-nuevo-proveedor" data-bs-toggle="modal" data-bs-target="#newproveedor">
                                    <i class="fa fa-truck"></i>&nbsp; Nuevo Proveedor
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod">Proveedor</span></li>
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
                            <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_proveedor">
                                <thead>
                                    <tr>
                                        <th>Nom.Empresa de Proveedor</th>
                                        <th>Nombre de Contacto</th>
                                        <th>Telefono de Contacto</th>
                                        <th>Direccion de la Empresa</th>
                                        <th>Numero Identificación de Empresa</th>
                                        <th>Razon Social</th>
                                        <th>Correo Electronico</th> 
                                        <th>Acción de Funciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($this->model->Listar() as $r): ?>
                                    <tr>
                                        <td><strong><?php echo $r->nombre_proveedor; ?></strong></td>
                                        <td>
                                            <span class="badge badge-contacto"><?php echo $r->contacto; ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-telefono"><?php echo $r->telefono; ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-direccion" title="<?php echo $r->direccion; ?>"><?php echo $r->direccion; ?></span>
                                        </td>
                                        <td><?php echo $r->nit; ?></td>
                                        <td><?php echo $r->razon_social; ?></td>
                                        <td>
                                            <span class="badge badge-correo"><?php echo $r->correo; ?></span>
                                        </td>  
                                        <td>
                                            <div class="btn-group gap-1">
                                                <a href="#edit_<?php echo $r->id_proveedor; ?>" class="btn btn-sm btn-editar-proveedor" data-bs-toggle="modal">Editar</a>
                                                <a href="#delete_<?php echo $r->id_proveedor; ?>" class="btn btn-sm btn-eliminar-proveedor" data-bs-toggle="modal">Eliminar</a>                
                                            </div>    
                                        </td>    
                                    </tr>

                                    <!-- MODAL EDITAR PROVEEDOR --> 
                                    <div class="modal fade" id="edit_<?php echo $r->id_proveedor; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-edit"></i>&nbsp; Editar Proveedor</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body bg-white text-start">
                                                    <form action="?c=proveedor&a=InsEditar" method="post" class="needs-validation" novalidate>
                                                        <input type="hidden" name="id_proveedor" value="<?php echo $r->id_proveedor; ?>">
                                                        
                                                        <!-- SECCIÓN 1: DATOS DE LA EMPRESA -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-building"></i> Datos de la Empresa
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-industry"></i> Nom.Empresa Proveedor</label>
                                                                <input type="text" name="nombre_proveedor" class="form-control" value="<?php echo $r->nombre_proveedor; ?>" required pattern="[a-zA-ZÀ-ÿ\s]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-hashtag"></i> NIT</label>
                                                                <input type="text" name="nit" class="form-control" value="<?php echo $r->nit; ?>" pattern="[0-9]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten números.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-signature"></i> Razón Social</label>
                                                                <input type="text" name="razon_social" class="form-control" value="<?php echo $r->razon_social; ?>" pattern="[a-zA-ZÀ-ÿ\s]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 2: CONTACTO Y UBICACIÓN -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-address-book"></i> Contacto y Ubicación
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-user"></i> Nombre Contacto</label>
                                                                <input type="text" name="contacto" class="form-control" value="<?php echo $r->contacto; ?>" required pattern="[a-zA-ZÀ-ÿ\s]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-phone"></i> Teléfono</label>
                                                                <input type="text" name="telefono" class="form-control" value="<?php echo $r->telefono; ?>" pattern="[0-9]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten números.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-envelope"></i> Correo Electrónico</label>
                                                                <input type="email" name="correo" class="form-control" value="<?php echo $r->correo; ?>">
                                                                <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-12">
                                                                <label class="label-grid"><i class="fa fa-map-marker-alt"></i> Dirección</label>
                                                                <textarea name="direccion" class="form-control" rows="2"><?php echo $r->direccion; ?></textarea>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="modal-footer border-0 px-0 pb-0">
                                                            <button type="submit" name="actualizar" class="btn btn-rounded btn-nuevo-proveedor">
                                                                <i class="fa fa-check"></i>&nbsp;&nbsp;Guardar Cambios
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

                                    <!-- MODAL ELIMINAR PROVEEDOR -->
                                    <div class="modal fade" id="delete_<?php echo $r->id_proveedor; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-trash-alt"></i> Eliminar Proveedor</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center bg-white py-4">	
                                                    <p class="mb-2" style="font-size: 15px; color: #64748b;">¿Está seguro de que desea eliminar permanentemente a este proveedor?</p>
                                                    <h3 class="text-danger font-weight-bold" style="font-size: 22px;"><?php echo $r->nombre_proveedor ?></h3>
                                                </div>
                                                <div class="modal-footer border-0 justify-content-center pt-0">
                                                    <a href="?c=proveedor&a=Eliminar&id_proveedor=<?php echo $r->id_proveedor; ?>" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i>&nbsp;&nbsp;Sí, Eliminar</a>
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

<!-- MODAL NUEVO PROVEEDOR -->
<div class="modal fade" id="newproveedor" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fa fa-truck"></i>&nbsp; Registrar Nuevo Proveedor</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-white text-start">
                <form action="?c=proveedor&a=Insertar" method="post" class="needs-validation" novalidate>
                    
                    <!-- SECCIÓN 1: DATOS DE LA EMPRESA -->
                    <div class="form-section-title">
                        <i class="fa fa-building"></i> Datos de la Empresa
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-industry"></i> Nom.Empresa Proveedor</label>
                            <input type="text" name="nombre_proveedor" class="form-control" placeholder="Ingrese el nombre de la empresa proveedora..." required pattern="[a-zA-ZÀ-ÿ\s]+">
                            <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-hashtag"></i> NIT</label>
                            <input type="text" name="nit" class="form-control" placeholder="Ingrese el NIT..." pattern="[0-9]+">
                            <div class="invalid-feedback">En este campo solo se permiten números.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-signature"></i> Razón Social</label>
                            <input type="text" name="razon_social" class="form-control" placeholder="Ingrese la razón social..." pattern="[a-zA-ZÀ-ÿ\s]+">
                            <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: CONTACTO Y UBICACIÓN -->
                    <div class="form-section-title">
                        <i class="fa fa-address-book"></i> Contacto y Ubicación
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-user"></i> Nombre Contacto</label>
                            <input type="text" name="contacto" class="form-control" placeholder="Ingrese el nombre de contacto..." required pattern="[a-zA-ZÀ-ÿ\s]+">
                            <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-phone"></i> Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Ingrese el número de teléfono..." pattern="[0-9]+">
                            <div class="invalid-feedback">En este campo solo se permiten números.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-envelope"></i> Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control" placeholder="Ingrese el correo electrónico..." required>
                            <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="label-grid"><i class="fa fa-map-marker-alt"></i> Dirección</label>
                            <textarea name="direccion" class="form-control" placeholder="Ingrese la dirección completa del proveedor..." rows="2"></textarea>
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0 px-0 pb-0">
                        <button type="submit" class="btn btn-rounded btn-nuevo-proveedor">
                            <i class="fa fa-save"></i>&nbsp;&nbsp;Registrar Proveedor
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
    (function () {
        'use strict'
        // Selecciona TODOS los formularios con la clase needs-validation (tanto Nuevo como Editar)
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>