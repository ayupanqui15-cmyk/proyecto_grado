<!-- Breadcome start-->
<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcome-list shadow-reset">                
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="modal-area-button">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newreserva">
                                    Nueva Reserva
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span>
                                </li>
                                <li><span class="bread-blod">reserva</span>
                                </li>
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
        <div class="sparkline8-hd">
            <div class="main-sparkline8-hd">         
                <div class="sparkline8-outline-icon">
                    <span class="sparkline8-collapse-link"><i class="fa fa-chevron-up"></i></span>
                    <span><i class="fa fa-wrench"></i></span>
                    <span class="sparkline8-collapse-close"><i class="fa fa-times"></i></span>
                </div>
            </div>
        </div>
        <div class="sparkline8-graph">
          <div class="static-table-list">
          <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                <thead>
                    <tr>
                        <th>id_reserva</th>
                        <th>id_pago</th>
                        <th>id_habitacion</th>
                        <th>id_cliente</th>
                        <th>fecha_llegada</th> 
                        <th>fecha_salida</th>
                        <th>fecha_reserva</th>
               
                        <th>Accion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($this->model->Listar() as $r): ?>
                    <tr>
                        <td><?php echo $r->id_reserva; ?></td>
                        <td><?php echo $r->id_pago; ?></td>
                        <td><?php echo $r->id_habitacion; ?></td>
                        <td><?php echo $r->id_cliente; ?></td>
                        <td><?php echo $r->fecha_llegada; ?></td>
                        <td><?php echo $r->fecha_salida; ?></td>   
                        <td><?php echo $r->fecha_reserva; ?></td>  
                          
                
                        <td>
                            <div class="btn-group">
                                <a href="#edit_<?php echo $r->id_reserva; ?>" class="btn btn-primary btn-sm" data-toggle="modal">
                                    <i class="fa fa-edit fa-lg"></i>
                                </a>&nbsp;&nbsp;&nbsp;    
                                <a href="#delete_<?php echo $r->id_reserva; ?>" class="btn btn-danger btn-sm" data-toggle="modal"><i class="fa fa-trash fa-lg"></i></a>                    
                            </div>    
                        </td>    
                    </tr>
                    <!-- MODAL EDITAR RESERVA --> 
                    <div class="modal fade" id="edit_<?php echo $r->id_reserva; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id_reserva; ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h4>Editar reserva</h4>
                                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="frm-reserva-edit-<?php echo $r->id_reserva; ?>" action="?c=reserva&a=InsEditar" method="post" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">id_reserva</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="number" name="id_reserva" class="form-control" value="<?php echo $r->id_reserva; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">id_pago</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="number" name="id_pago" class="form-control" value="<?php echo $r->id_pago; ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">id_habitacion</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="number" name="id_habitacion" class="form-control" value="<?php echo $r->id_habitacion; ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">id_cliente</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="number" name="id_cliente" class="form-control" value="<?php echo $r->id_cliente; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">fecha_llegada</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="date" name="fecha_llegada" class="form-control" value="<?php echo $r->fecha_llegada; ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">fecha_salida</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="date" name="fecha_salida" class="form-control" value="<?php echo $r->fecha_salida; ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">fecha_reserva</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="date" name="fecha_reserva" class="form-control" value="<?php echo $r->fecha_reserva; ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="modal-footer">
                                            <button type="submit" name="actualizar" class="btn btn-primary">
                                                <i class="bi bi-pencil-square"></i>&nbsp;&nbsp;Guardar Cambios
                                            </button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">
                                                <i class="bi bi-trash-fill"></i>&nbsp;&nbsp;Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- FIN DEL MODAL EDITAR RESERVA -->
                    <!-- MODAL ELIMINAR RESERVA -->
                     <div class="modal fade" id="delete_<?php echo $r->id_reserva; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hcod_reservaden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                    <center><h4 class="modal-title" id="myModalLabel">Eliminar RESERVA</h4></center>
                                </div>
                                <div class="modal-body">	
                                    <p class="text-center">¿Esta seguro de ELIMINAR el registro?</p>
                                    <h2 class="text-center"><?php echo $r->id_pago ?></h2>
                                </div>
                                <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-dismiss="modal"><i class="bi bi-file-excel"></i>&nbsp;&nbsp;Cancelar</button>
                                <a href="?c=reserva&a=Eliminar&id_reserva=<?php echo $r->id_reserva; ?>" class="btn btn-danger"><i class="bi bi-trash-fill"></i>&nbsp;&nbsp;Eliminar</a>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- FIN DEL MODAL ELIMINAR RESERVA -->

                    <!-- FIN DEL foreach -->
                    <?php endforeach; ?>
                </tbody>
            </table>
          </div>
        </div>
    </div>
  </div>
</div>
</div>
<!-- MODAL NUEVO RESERVA -->
<div class="modal fade" id="newreserva" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nueva Reserva</h4>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="?c=reserva&a=Insertar" method="post" id="frm-nueva-reserva">
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">ID Reserva</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="id_reserva" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">ID Pago</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="id_pago" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">ID Habitación</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="id_habitacion" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">ID Cliente</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="id_cliente" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">Fecha Llegada</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="date" name="fecha_llegada" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">Fecha Salida</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="date" name="fecha_salida" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <label class="label-control">Fecha Reserva</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="date" name="fecha_reserva" class="form-control" required>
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
<!-- FIN DEL MODAL NUEVO RESERVA -->