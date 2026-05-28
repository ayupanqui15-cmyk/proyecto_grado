<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcome-list shadow-reset">                
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="modal-area-button">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newcategoria">
                                    Nuevo categoria
                                </button>
                            </div>
                        </div>                        
                        <div class="col-lg-6">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span>
                                </li>
                                <li><span class="bread-blod">Categoria</span>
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
          <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_categoria">
                <thead>
                    <tr>
                        <th>ID Categoria</th>
                        <th>Nombre</th>
                        <th>Categoria</th>
                        <th>Accion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($this->model->Listar() as $r): ?>
                    <tr>
                        <td><?php echo $r->id_categoria; ?></td>
                        <td><?php echo $r->nombre; ?></td>
                        <td><?php echo $r->categoria; ?></td>
                
                        <td>
                            <div class="btn-group">
                                <a href="#edit_<?php echo $r->id_categoria; ?>" class="btn btn-sm" data-bs-toggle="modal">
                                    <i class="mdc-button mdc-button--primary mdc-button--dense edit-button">Editar</i>
                                </a>
                                <a href="#delete_<?php echo $r->id_categoria; ?>" class="btn btn-sm" data-bs-toggle="modal"><i class="mdc-button mdc-button--danger mdc-button--dense delete-button">Eliminar</i></a>                
                            </div>    
                        </td>    
                    </tr>
                    <!-- MODAL EDITAR CATEGORIA --> 
                    <div class="modal fade" id="edit_<?php echo $r->id_categoria; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id_categoria; ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h4>Editar Categoria</h4>
                                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="frm-id_categoria-edit-<?php echo $r->id_categoria; ?>" action="?c=categoria&a=InsEditar" method="post" enctype="multipart/form-data" class="formEditarCategoria">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">ID Categoria</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="number" name="id_categoria" class="form-control" value="<?php echo $r->id_categoria; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">Nombre</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="text" name="nombre" class="form-control" value="<?php echo $r->nombre; ?>" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label class="label-control">categoria</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input type="text" name="categoria" class="form-control" value="<?php echo $r->categoria; ?>" >
                                            </div>
                                        </div>
                                    
                                        <div class="modal-footer">
                                            <button type="submit" name="actualizar" class="btn btn-primary">
                                                <i class="bi bi-pencil-square"></i>&nbsp;&nbsp;Guardar Cambios
                                            </button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                                <i class="bi bi-trash-fill"></i>&nbsp;&nbsp;Cancelar
                                            </button>
                                            
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- FIN DEL MODAL EDITAR CATEGORIA -->
                     <!-- MODAL ELIMINAR CATEGORIA -->
                     <div class="modal fade" id="delete_<?php echo $r->id_categoria; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hcod_categoriaden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                    <center><h4 class="modal-title" id="myModalLabel">Eliminar Categoria</h4></center>
                                </div>
                                <div class="modal-body">	
                                    <p class="text-center">¿Esta seguro de ELIMINAR el registro?</p>
                                    <h2 class="text-center"><?php echo $r->nombre ?></h2>
                                </div>
                                <div class="modal-footer">
                                <a href="?c=categoria&a=Eliminar&id_categoria=<?php echo $r->id_categoria; ?>" class="btn btn-danger"><i class="bi bi-trash-fill"></i>&nbsp;&nbsp;Eliminar</a>
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal"><i class="bi bi-file-excel"></i>&nbsp;&nbsp;Cancelar</button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- FIN DEL MODAL ELIMINAR CATEGORIA -->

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
<!-- MODAL NUEVO CATEGORIA -->
<div class="modal fade" id="newcategoria" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo Categoria</h4>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="?c=categoria&a=Insertar" method="post" enctype="multipart/form-data" id="formNuevoCategoria">
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">ID Categoria</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="id_categoria" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">Nombre</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="label-control">categoria</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" name="categoria" class="form-control" required>
                        </div>
                    </div>
                    
                    

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil-square"></i>&nbsp;&nbsp;Guardar
                        </button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                            <i class="bi bi-trash-fill"></i>&nbsp;&nbsp;Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- FIN DEL MODAL NUEVO CATEGORIA -->