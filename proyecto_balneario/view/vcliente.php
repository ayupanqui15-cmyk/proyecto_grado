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

    /* Botón Nuevo Cliente */
    .btn-rounded {
        border-radius: 50px !important;
        padding: 10px 26px !important;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.3px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-nuevo-cliente {
        background-color: var(--verde-principal) !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(26, 83, 51, 0.15);
    }
    .btn-nuevo-cliente:hover {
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
    .badge-tipo {
        background-color: #f3e8ff !important;
        color: #6b21a8 !important;
        font-weight: 600 !important;
        font-size: 12px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #e9d5ff !important;
        display: inline-block;
        text-transform: capitalize;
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
    .badge-email {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        font-weight: 600 !important;
        font-size: 12.5px !important;
        padding: 6px 14px !important;
        border-radius: 30px !important;
        border: 1px solid #bae6fd !important;
        display: inline-block;
    }

    /* Botones de Acción Rediseñados */
    .btn-editar-cliente {
        background-color: var(--morado-editar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-editar-cliente:hover {
        background-color: var(--morado-editar-hover) !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(112, 48, 160, 0.2);
    }
    .btn-eliminar-cliente {
        background-color: var(--rojo-eliminar) !important;
        color: white !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 6px 16px !important;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-eliminar-cliente:hover {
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
    
    /* Efecto hover en los inputs */
    .form-control:hover:not(:focus) {
        border-color: #cbd5e1;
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
                                <button type="button" class="btn btn-rounded btn-nuevo-cliente" data-bs-toggle="modal" data-bs-target="#newcliente">
                                    <i class="fa fa-user-plus"></i>&nbsp; Nuevo cliente
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod">Cliente</span></li>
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
                            <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_cliente">
                                <thead>
                                    <tr>
                                        <th>Numero de Identidad CI</th>
                                        <th>Nombre del Cliente</th>
                                        <th>Apellido Paterno</th>
                                        <th>Apellido Materno</th>
                                        <th>Numero de la Empresa</th>
                                        <th>Razon Social</th>
                                        <th>Tipo de Cliente</th>
                                        <th>Fecha de Nacimiento</th>
                                        <th>Direccion de Cliente</th>
                                        <th>Telefono/Celular</th>
                                        <th>Genero</th>
                                        <th>Correo Electronico</th>    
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
                                        <td><?php echo $r->nit; ?></td>
                                        <td><?php echo $r->razonsocial; ?></td>
                                        <td>
                                            <span class="badge badge-tipo"><?php echo $r->tipo; ?></span>
                                        </td>
                                        <td><?php echo $r->fecha_nac; ?></td>
                                        <td><?php echo $r->direccion; ?></td>
                                        <td>
                                            <span class="badge badge-telefono"><?php echo $r->telefono; ?></span>
                                        </td>
                                        <td><?php echo $r->genero; ?></td>
                                        <td>
                                            <span class="badge badge-email"><?php echo $r->email; ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group gap-1">
                                                <a href="#edit_<?php echo $r->id_cliente; ?>" class="btn btn-sm btn-editar-cliente" data-bs-toggle="modal">Editar</a>
                                                <a href="#delete_<?php echo $r->id_cliente; ?>" class="btn btn-sm btn-eliminar-cliente" data-bs-toggle="modal">Eliminar</a>                
                                            </div>    
                                        </td>    
                                    </tr>

                                    <!-- MODAL EDITAR CLIENTE --> 
                                    <div class="modal fade" id="edit_<?php echo $r->id_cliente; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-user-edit"></i>&nbsp; Editar cliente</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body bg-white text-start">
                                                    <form action="?c=cliente&a=InsEditar" method="post">
                                                        <input type="hidden" name="id_cliente" value="<?php echo $r->id_cliente; ?>">
                                                        
                                                        <!-- SECCIÓN 1: DATOS PERSONALES -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-user"></i> Información Personal
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="label-grid"><i class="fa fa-id-card"></i> N.CI</label>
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
                                                            <div class="col-md-6">
                                                                <label class="label-grid"><i class="fa fa-calendar-alt"></i> Fecha Nacimiento</label>
                                                                <input type="date" name="fecha_nacimiento" class="form-control" value="<?php echo $r->fecha_nacimiento; ?>" min="1980-01-01" max="<?php echo date('Y-m-d'); ?>">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="label-grid"><i class="fa fa-users"></i> Tipo Cliente</label>
                                                                <select name="tipo" class="form-control select2" required>
                                                                    <option value="visitante de dia" <?php echo ($r->tipo == 'visitante de dia') ? 'selected' : ''; ?>>Visitante de Día</option>
                                                                    <option value="turista" <?php echo ($r->tipo == 'turista') ? 'selected' : ''; ?>>Turista</option>
                                                                    <option value="familiar" <?php echo ($r->tipo == 'familiar') ? 'selected' : ''; ?>>Familiar</option>
                                                                    <option value="pareja" <?php echo ($r->tipo == 'pareja') ? 'selected' : ''; ?>>Pareja</option>
                                                                    <option value="institucional" <?php echo ($r->tipo == 'institucional') ? 'selected' : ''; ?>>Institucional</option>
                                                                    <option value="grupo estudiantil" <?php echo ($r->tipo == 'grupo estudiantil') ? 'selected' : ''; ?>>Grupo Estudiantil</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 2: DATOS CORPORATIVOS -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-building"></i> Datos de la Empresa (Opcional)
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="label-grid"><i class="fa fa-hashtag"></i> Nit Empresa</label>
                                                                <input type="number" name="nit" class="form-control" value="<?php echo $r->nit; ?>">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="label-grid"><i class="fa fa-signature"></i> Nombre Razón Social</label>
                                                                <input type="text" name="razonsocial" class="form-control" value="<?php echo $r->razonsocial; ?>">
                                                            </div>
                                                        </div>

                                                        <!-- SECCIÓN 3: CONTACTO Y UBICACIÓN -->
                                                        <div class="form-section-title">
                                                            <i class="fa fa-address-book"></i> Contacto y Ubicación
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="label-grid"><i class="fa fa-phone"></i> Teléfono</label>
                                                                <input type="text" name="telefono" class="form-control" value="<?php echo $r->telefono; ?>" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="label-grid"><i class="fa fa-envelope"></i> Email</label>
                                                                <input type="email" name="email" class="form-control" value="<?php echo $r->email; ?>" required>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-12">
                                                                <label class="label-grid"><i class="fa fa-map-marker-alt"></i> Dirección</label>
                                                                <textarea name="direccion" class="form-control" rows="2" required><?php echo $r->direccion; ?></textarea>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="modal-footer border-0 px-0 pb-0">
                                                            <button type="submit" name="actualizar" class="btn btn-rounded btn-nuevo-cliente">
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

                                    <!-- MODAL ELIMINAR CLIENTE -->
                                    <div class="modal fade" id="delete_<?php echo $r->id_cliente; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><i class="fa fa-trash-alt"></i> Eliminar Cliente</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center bg-white py-4">	
                                                    <p class="mb-2" style="font-size: 15px; color: #64748b;">¿Está seguro de que desea eliminar permanentemente a este cliente?</p>
                                                    <h3 class="text-danger font-weight-bold" style="font-size: 22px;"><?php echo $r->nombre ?></h3>
                                                </div>
                                                <div class="modal-footer border-0 justify-content-center pt-0">
                                                    <a href="?c=cliente&a=Eliminar&id_cliente=<?php echo $r->id_cliente; ?>" class="btn btn-danger btn-rounded"><i class="fa fa-trash"></i>&nbsp;&nbsp;Sí, Eliminar</a>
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

<!-- MODAL NUEVO CLIENTE -->
<div class="modal fade" id="newcliente" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fa fa-user-plus"></i>&nbsp; Registrar Nuevo Cliente</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-white text-start">
                <form action="?c=cliente&a=Insertar" method="post">
                    
                    <!-- SECCIÓN 1: DATOS PERSONALES -->
                    <div class="form-section-title">
                        <i class="fa fa-user"></i> Información Personal
                    </div>

                    <div class="row mb-3">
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

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="label-grid">Apellido Paterno</label>
                            <input type="text" name="appaterno" class="form-control" placeholder="Ingrese el apellido paterno..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-grid">Apellido Materno</label>
                            <input type="text" name="apmaterno" class="form-control" placeholder="Ingrese el apellido materno..." required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-calendar-alt"></i> Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" min="1950-01-01" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-users"></i> Tipo Cliente</label>
                            <select name="tipo" class="form-control select2" required>
                                <option value="">Seleccione una opción</option>
                                <option value="visitante de dia">Visitante de Día</option>
                                <option value="familiar">Familiar</option>
                                <option value="pareja">Pareja</option>
                                <option value="institucional">Institucional</option>
                                <option value="grupo estudiantil">Grupo Estudiantil</option>
                                <option value="turista">Turista</option>
                            </select>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: DATOS CORPORATIVOS -->
                    <div class="form-section-title">
                        <i class="fa fa-building"></i> Datos de la Empresa (Opcional)
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-hashtag"></i> Nit Empresa</label>
                            <input type="number" name="nit" class="form-control" placeholder="Ingrese el NIT de la empresa">
                        </div>
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-signature"></i> Nombre Razón Social</label>
                            <input type="text" name="razonsocial" class="form-control" placeholder="Colocar el nombre de la Empresa">
                        </div>
                    </div>

                    <!-- SECCIÓN 3: CONTACTO Y UBICACIÓN -->
                    <div class="form-section-title">
                        <i class="fa fa-address-book"></i> Contacto y Ubicación
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-phone"></i> Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Colocar el numero de telefono..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-grid"><i class="fa fa-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Colocar el correo electrónico..." required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="label-grid"><i class="fa fa-map-marker-alt"></i> Dirección</label>
                            <textarea name="direccion" class="form-control" placeholder="Colocar la direccion..." rows="2" required></textarea>
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0 px-0 pb-0">
                        <button type="submit" class="btn btn-rounded btn-nuevo-cliente">
                            <i class="fa fa-save"></i>&nbsp;&nbsp;Registrar Cliente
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