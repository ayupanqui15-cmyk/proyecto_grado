<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Modal Nuevo Cliente</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <style>
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        .modal-header .close {
            color: white;
            opacity: 0.8;
        }
        .modal-header .close:hover {
            opacity: 1;
        }
        .text-danger {
            color: #dc3545 !important;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Prueba del Modal "Nuevo Cliente"</h1>
        
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newcliente">
            Nuevo cliente
        </button>

        <!-- MODAL NUEVO CLIENTE -->
        <div class="modal fade" id="newcliente" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h4>Nuevo Cliente</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="?c=cliente&a=Insertar" method="post" id="formNuevoCliente">
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">ID Cliente <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" name="id_cliente" class="form-control" required min="1" placeholder="Ingrese el ID del cliente">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">CI <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" name="ci" class="form-control" required min="1" placeholder="Ingrese el número de CI">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Nombre <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" name="nombre" class="form-control" required maxlength="100" placeholder="Ingrese el nombre">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Apellido Paterno <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" name="appaterno" class="form-control" required maxlength="100" placeholder="Ingrese el apellido paterno">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Apellido Materno <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" name="apmaterno" class="form-control" required maxlength="100" placeholder="Ingrese el apellido materno">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">NIT <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="number" name="nit" class="form-control" required min="1" placeholder="Ingrese el NIT">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Razón Social <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" name="razonsocial" class="form-control" required maxlength="200" placeholder="Ingrese la razón social">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Tipo <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <select name="tipo" class="form-control" required>
                                        <option value="">Seleccione el tipo</option>
                                        <option value="Natural">Natural</option>
                                        <option value="Jurídico">Jurídico</option>
                                        <option value="Estudiante">Estudiante</option>
                                        <option value="Cliente Temporal">Cliente Temporal</option>
                                        <option value="Residente Mensual">Residente Mensual</option>
                                        <option value="Huesped Diaria">Huesped Diaria</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="date" name="fecha_nac" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Teléfono <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" name="telefono" class="form-control" required maxlength="20" placeholder="Ingrese el teléfono">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Género <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <select name="genero" class="form-control" required>
                                        <option value="">Seleccione el género</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                        <option value="N/A">N/A</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label class="label-control">Email <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-sm-9">
                                    <input type="email" name="email" class="form-control" required maxlength="100" placeholder="Ingrese el email">
                                </div>
                            </div>
                            
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i>&nbsp;&nbsp;Guardar
                                </button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    <i class="fa fa-times"></i>&nbsp;&nbsp;Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- FIN DEL MODAL NUEVO CLIENTE -->
    </div>

    <script src="assets/js/vendor/jquery-1.11.3.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-generar razón social cuando se complete nombre y apellidos
        const formNuevo = document.getElementById('formNuevoCliente');
        if (formNuevo) {
            const nombre = formNuevo.querySelector('input[name="nombre"]');
            const appaterno = formNuevo.querySelector('input[name="appaterno"]');
            const apmaterno = formNuevo.querySelector('input[name="apmaterno"]');
            const razonsocial = formNuevo.querySelector('input[name="razonsocial"]');
            
            [nombre, appaterno, apmaterno].forEach(input => {
                if (input) {
                    input.addEventListener('input', function() {
                        if (nombre.value && appaterno.value && apmaterno.value) {
                            razonsocial.value = `${nombre.value} ${appaterno.value} ${apmaterno.value}`;
                        }
                    });
                }
            });
        }
        
        // Limpiar formulario cuando se cierre el modal
        $('#newcliente').on('hidden.bs.modal', function () {
            const form = document.getElementById('formNuevoCliente');
            if (form) {
                form.reset();
            }
        });
    });
    </script>
</body>
</html> 