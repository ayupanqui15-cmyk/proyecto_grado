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

    /* Botón Nuevo Producto */
    .btn-rounded {
        border-radius: 50px !important;
        padding: 10px 26px !important;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-nuevo-producto {
        background-color: var(--verde-principal) !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(26, 83, 51, 0.15);
    }
    .btn-nuevo-producto:hover {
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

    /* BADGES PERSONALIZADOS CON COLORES SUAVES Y ARMONIOSOS */
    .badge-precio-venta {
        background-color: #e2f5ec !important;
        color: #0d6840 !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #cbdcd4 !important;
        display: inline-block;
    }
    .badge-precio-compra {
        background-color: #fff3e0 !important;
        color: #b25900 !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #f0e1cf !important;
        display: inline-block;
    }
    .badge-stock {
        background-color: #e3f2fd !important;
        color: #0d47a1 !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #cfdbec !important;
        display: inline-block;
    }

    /* Botones de Acción Rediseñados */
    .btn-editar-producto {
        background-color: var(--morado-editar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-editar-producto:hover {
        background-color: var(--morado-editar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(112, 48, 160, 0.2);
    }
    .btn-eliminar-producto {
        background-color: var(--rojo-eliminar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-eliminar-producto:hover {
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

    /* Vista previa de imagen */
    .img-preview-box {
        text-align: center;
        margin-top: 15px;
        margin-bottom: 15px;
    }
    .img-preview-box img {
        border: 1.5px solid var(--borde-suave);
        border-radius: 12px;
        padding: 5px;
        background: #ffffff;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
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
                                <button type="button" class="btn btn-rounded btn-nuevo-producto" data-bs-toggle="modal" data-bs-target="#newproducto">
                                    <i class="fa fa-plus"></i>&nbsp; Nuevo producto
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod">Producto</span></li>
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
                            <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_producto">
                                <thead>
                                    <tr>
                                        <th>Nombre de Producto</th>
                                        <th>Descripción</th>
                                        <th>Precio de Venta</th>
                                        <th>Precio de Compra</th>
                                        <th>Marca del Producto</th>
                                        <th>Fecha de Vencimiento</th>
                                        <th>Foto de Producto</th>
                                        <th>Stock Actual</th>     
                                        <th>Acción de Funciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($this->model->Listar() as $r): ?>
                                    <tr>
                                        <td><strong><?php echo $r->nombre_producto; ?></strong></td>
                                        <td><?php echo $r->descripcion; ?></td>
                                        <td>
                                            <span class="badge badge-precio-venta"><?php echo $r->precio_venta; ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-precio-compra"><?php echo $r->precio_compra; ?></span>
                                        </td>
                                        <td><?php echo $r->marca; ?></td>
                                        <td><?php echo $r->fecha_vencimiento; ?></td>
                                        <td>
                                            <a href="<?php echo $r->imagen; ?>" target="_blank" data-lightbox="image-1">
                                                <img src="<?php echo $r->imagen; ?>" class="rounded" width="45px" height="45px" style="object-fit: cover; border: 1.5px solid #f1f5f9; cursor: pointer;">
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-stock"><?php echo $r->stock_actual; ?></span>
                                        </td>  
                                        <td>
                                            <div class="btn-group gap-1">
                                                <a href="#edit_<?php echo $r->id_producto; ?>" class="btn btn-sm btn-editar-producto" data-bs-toggle="modal">Editar</a>
                                                <a href="#delete_<?php echo $r->id_producto; ?>" class="btn btn-sm btn-eliminar-producto" data-bs-toggle="modal">Eliminar</a>                
                                            </div>    
                                        </td>    
                                    </tr>

                                    <!-- MODAL EDITAR PRODUCTO --> 
                                    <div class="modal fade" id="edit_<?php echo $r->id_producto; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-edit"></i>&nbsp; Editar Producto</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body bg-white text-start">
                                                    <form action="?c=producto&a=InsEditar" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                                                        <input type="hidden" name="id_producto" value="<?php echo $r->id_producto; ?>">
                                                        
                                                        <!-- SECCIÓN 1: DATOS BÁSICOS -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-box"></i> Información del Producto
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-tag"></i> Nombre Producto</label>
                                                                <input type="text" name="nombre_producto" class="form-control" value="<?php echo $r->nombre_producto; ?>" required pattern="[a-zA-ZÀ-ÿ\s]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-registered"></i> Marca</label>
                                                                <input type="text" name="marca" class="form-control" value="<?php echo $r->marca; ?>" required pattern="[a-zA-ZÀ-ÿ\s]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-boxes"></i> Stock Actual</label>
                                                                <input type="text" name="stock_actual" class="form-control" value="<?php echo $r->stock_actual; ?>" required pattern="[0-9]*\.?[0-9]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten números.</div>
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 2: PRECIOS Y LOGÍSTICA -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-dollar-sign"></i> Precios y Vencimiento
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="label-grid">Precio Venta</label>
                                                                <input type="text" name="precio_venta" class="form-control" value="<?php echo $r->precio_venta; ?>" required pattern="[0-9]*\.?[0-9]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten números.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid">Precio Compra</label>
                                                                <input type="text" name="precio_compra" class="form-control" value="<?php echo $r->precio_compra; ?>" required pattern="[0-9]*\.?[0-9]+">
                                                                <div class="invalid-feedback">En este campo solo se permiten números.</div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-calendar-alt"></i> Fecha Vencimiento</label>
                                                                <input type="date" name="fecha_vencimiento" class="form-control" value="<?php echo $r->fecha_vencimiento; ?>" required>
                                                                <div class="invalid-feedback">Por favor, seleccione una fecha.</div>
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 3: DETALLES ADICIONALES -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-info-circle"></i> Detalles y Multimedia
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-12">
                                                                <label class="label-grid">Descripción</label>
                                                                <textarea name="descripcion" class="form-control" rows="2" required><?php echo $r->descripcion; ?></textarea>
                                                                <div class="invalid-feedback">La descripción es obligatoria.</div>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-12">
                                                                <label class="label-grid"><i class="fa fa-image"></i> Subir Imagen</label>
                                                                <input type="file" name="imagen" class="form-control" accept="image/*">
                                                                <div class="img-preview-box">
                                                                    <img src="<?php echo $r->imagen; ?>" class="img-thumbnail" width="120px" height="120px" id="preview_edit_<?php echo $r->id_producto; ?>">
                                                                </div>
                                                                <input type="hidden" name="imagen_actual" value="<?php echo $r->imagen; ?>">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="modal-footer border-0 px-0 pb-0">
                                                            <button type="submit" name="actualizar" class="btn btn-rounded btn-nuevo-producto">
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

                                    <!-- MODAL ELIMINAR PRODUCTO -->
                                    <div class="modal fade" id="delete_<?php echo $r->id_producto; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-trash-alt"></i> Eliminar Producto</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center bg-white py-4">	
                                                    <p class="mb-2" style="font-size: 15px; color: #64748b;">¿Está seguro de que desea eliminar permanentemente este producto?</p>
                                                    <h3 class="text-danger font-weight-bold" style="font-size: 22px;"><?php echo $r->nombre_producto ?></h3>
                                                </div>
                                                <div class="modal-footer border-0 justify-content-center pt-0">
                                                    <a href="?c=producto&a=Eliminar&id_producto=<?php echo $r->id_producto; ?>" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i>&nbsp;&nbsp;Sí, Eliminar</a>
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

<!-- MODAL NUEVO PRODUCTO -->
<div class="modal fade" id="newproducto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fa fa-plus"></i>&nbsp; Registrar Nuevo Producto</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-white text-start">
                <form action="?c=producto&a=Insertar" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                    
                    <!-- SECCIÓN 1: DATOS BÁSICOS -->
                    <div class="form-section-title">
                        <i class="fa fa-box"></i> Información del Producto
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-tag"></i> Nombre Producto</label>
                            <input type="text" name="nombre_producto" class="form-control" placeholder="Ingrese el nombre del producto..." required pattern="[a-zA-ZÀ-ÿ\s]+">
                            <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-registered"></i> Marca</label>
                            <input type="text" name="marca" class="form-control" placeholder="Ingrese la marca del producto..." required pattern="[a-zA-ZÀ-ÿ\s]+">
                            <div class="invalid-feedback">En este campo solo se permiten letras.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-boxes"></i> Stock Actual</label>
                            <input type="text" name="stock_actual" class="form-control" placeholder="Ingrese el stock actual..." required pattern="[0-9]*\.?[0-9]+">
                            <div class="invalid-feedback">En este campo solo se permiten números.</div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: PRECIOS Y LOGÍSTICA -->
                    <div class="form-section-title">
                        <i class="fa fa-dollar-sign"></i> Precios y Vencimiento
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="label-grid">Precio Venta</label>
                            <input type="text" name="precio_venta" class="form-control" placeholder="Ingrese el precio de venta..." required pattern="[0-9]*\.?[0-9]+">
                            <div class="invalid-feedback">En este campo solo se permiten números.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid">Precio Compra</label>
                            <input type="text" name="precio_compra" class="form-control" placeholder="Ingrese el precio de compra..." required pattern="[0-9]*\.?[0-9]+">
                            <div class="invalid-feedback">En este campo solo se permiten números.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="label-grid"><i class="fa fa-calendar-alt"></i> Fecha Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" class="form-control" required>
                            <div class="invalid-feedback">Por favor, seleccione una fecha.</div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: DETALLES ADICIONALES -->
                    <div class="form-section-title">
                        <i class="fa fa-info-circle"></i> Detalles y Multimedia
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="label-grid">Descripción</label>
                            <textarea name="descripcion" class="form-control" placeholder="Ingrese una descripción detallada del producto..." rows="2" required></textarea>
                            <div class="invalid-feedback">La descripción es obligatoria.</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="label-grid"><i class="fa fa-image"></i> Foto del Producto</label>
                            <input type="file" id="imagen_nuevo" name="imagen" class="form-control" accept="image/*" required>
                            <div class="invalid-feedback">Debe subir una imagen del producto.</div>
                            <div class="img-preview-box">
                                <img src="view/img/default.jpg" class="img-thumbnail" width="120px" height="120px" id="preview_nuevo">
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0 px-0 pb-0">
                        <button type="submit" class="btn btn-rounded btn-nuevo-producto">
                            <i class="fa fa-save"></i>&nbsp;&nbsp;Registrar Producto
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
// SCRIPT DE VALIDACIÓN BOOTSTRAP (Sincronizado para todos los formularios)
(function () {
    'use strict'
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

// Preview de imagen para nuevo producto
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

// Preview de imagen para editar producto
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