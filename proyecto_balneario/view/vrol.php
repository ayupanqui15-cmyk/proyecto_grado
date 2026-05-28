<!-- ESTILOS PARA LOS CUADROS DE FIRMA (AÑADIR EN TU CSS O EN UN <style> TAG) -->
<style>
    .signature-box {
        border: 1px solid #ddd;
        border-radius: .25rem;
        padding: 1rem;
        text-align: center;
        margin-bottom: 0.5rem;
        min-height: 100px; /* Altura para el espacio de la firma */
    }
    .signature-box-label {
        font-weight: bold;
        color: #666;
    }
</style>

<!-- ENCABEZADO DEL MÓDULO -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Gestión de Muestras Vegetales - SENASAG</h1>
    <!-- BOTÓN SOLICITADO: NUEVA MUESTRA -->
    <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSenasag">
        <i class="fas fa-leaf fa-sm text-white-50"></i> Nueva Muestra Vegetales
    </button>
</div>

<!-- TABLA DE REGISTROS (VISTA PRINCIPAL) -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Listado de Actas de Muestreo</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Cód. Muestra</th>
                        <th>Fecha</th>
                        <th>Solicitante (Usuario)</th>
                        <th>Cultivo/Producto</th>
                        <th>Departamento</th>
                        <th>Diagnóstico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Ejemplo de fila de datos -->
                    <tr>
                        <td>SC-010938</td>
                        <td>2025-09-19</td>
                        <td>LEADGRAIN S.R.L.</td>
                        <td>Maíz (Zea mays)</td>
                        <td>Santa Cruz</td>
                        <td><span class="badge bg-info">Entomológico</span></td>
                        <td class="text-">
                            <a href="imprimir_acta.php?id=SC-010938" class="btn btn-primary btn-sm">Imprimir</a>
                            <a href="editar_acta.php?id=SC-010938" class="btn btn-warning btn-sm">Editar</a>
                            <a href="eliminar_acta.php?id=SC-010938" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este registro?');">Eliminar</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DEL FORMULARIO SENASAG (RÉPLICA EXACTA DEL DOCUMENTO) -->
<div class="modal fade" id="modalSenasag" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl"> <!-- modal-xl para que sea ancho como la hoja -->
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel">Acta de Muestreo - Material Vegetal (SENASAG)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="guardar_muestra.php" method="POST"> <!-- Ajusta tu action aquí -->
                <div class="modal-body">
                    
                    <!-- SECCIÓN 1: ENCABEZADO -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Cod. Muestra:</label>
                            <input type="text" class="form-control" name="cod_muestra" placeholder="" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Fecha:</label>
                            <input type="date" class="form-control" name="fecha_muestra" required>
                        </div>
                         <div class="col-md-4">
                            <label class="form-label">Origen</label>
                            <input type="text" class="form-control" name="origen" placeholder="">
                        </div>
                    </div>

                    <hr>

                    <!-- SECCIÓN 2: DATOS DEL USUARIO -->
                    <h6 class="text-primary fw-bold">DATOS DEL USUARIO</h6>
                    <div class="row mb-2">
                        <div class="col-md-8">
                            <label class="form-label">Nombre / Razón Social:</label>
                            <input type="text" class="form-control" name="nombre_usuario" placeholder="" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Registro (REG):</label>
                            <input type="text" class="form-control" name="registro_usuario" placeholder="">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Dirección:</label>
                            <input type="text" class="form-control" name="direccion" placeholder="">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tel/Email:</label>
                            <input type="text" class="form-control" name="contacto">
                        </div>
                    </div>

                    <!-- SECCIÓN 3: DATOS DE LA MUESTRA (GEOGRAFÍA) -->
                    <h6 class="text-primary fw-bold bg-light p-2">DATOS DE LA MUESTRA</h6>
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label>Departamento:</label>
                            <input type="text" class="form-control" name="departamento" value="Santa Cruz">
                        </div>
                        <div class="col-md-4">
                            <label>Provincia:</label>
                            <input type="text" class="form-control" name="provincia" value="A. Ibañez">
                        </div>
                        <div class="col-md-4">
                            <label>Municipio:</label>
                            <input type="text" class="form-control" name="municipio" value="SC">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><input type="text" class="form-control" placeholder="Latitud" name="latitud"></div>
                        <div class="col-md-4"><input type="text" class="form-control" placeholder="Longitud" name="longitud"></div>
                        <div class="col-md-4"><input type="text" class="form-control" placeholder="Altitud" name="altitud"></div>  
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><input type="text" class="form-control" placeholder="Inf.Adicional" name="Inf.Adicional"></div>
                    </div>

                    <!-- SECCIÓN 4: DETALLES BOTÁNICOS -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="fw-bold">N. Común:</label>
                            <input type="text" class="form-control" name="nombre_comun" placeholder="">
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">N. Científico:</label>
                            <input type="text" class="form-control" name="nombre_cientifico" placeholder="">
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">Variedad:</label>
                            <input type="text" class="form-control" name="variedad">
                        </div>
                    </div>

                    <!-- SECCIÓN 5: CHECKBOXES (FENOLOGÍA, TIPO, ETC) -->
                    <div class="row">
                        <!-- FASE FENOLÓGICA -->
                        <div class="col-md-12 mb-3">
                            <label class="fw-bold d-block border-bottom">Fase Fenológica:</label>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Emergencia"><label class="form-check-label">Emergencia</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Brotacion"><label class="form-check-label">Brotación</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Vegetativo"><label class="form-check-label">Vegetativo</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Floracion"><label class="form-check-label">Floración</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Fructificacion"><label class="form-check-label">Fructificación</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Maduracion"><label class="form-check-label">Maduración</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="fase" value="Poscosecha"><label class="form-check-label">Poscosecha</label></div>
                        </div>

                        <!-- TIPO DE MUESTRA -->
                        <div class="col-md-12 mb-3">
                            <label class="fw-bold d-block border-bottom">Tipo de Muestra:</label>
                            <div class="row">
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Afines"> Afines</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Flores"> Flores</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Frutas"> Frutas</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Granos"> Granos</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Hojas"> Hojas</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Insectos"> Insectos</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Plantas"> Plantas</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Semillas"> Semillas</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Raices"> Raíces</div>
                                <div class="col-2"><input type="checkbox" name="tipo[]" value="Suelos"> Suelos</div>
                            </div>
                        </div>

                        <!-- SÍNTOMAS -->
<div class="col-md-12 mb-3 bg-light p-3 border rounded">
    <label class="fw-bold d-block border-bottom mb-2">Síntomas:</label>
    <div class="row" style="font-size: 0.9rem;">
        <!-- Columna 1 -->
        <div class="col-md-2 col-6">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Agallas" id="sintAgallas"><label class="form-check-label" for="sintAgallas">Agallas</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Enrollamiento" id="sintEnrollamiento"><label class="form-check-label" for="sintEnrollamiento">Enrollamiento</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Necrosis" id="sintNecrosis"><label class="form-check-label" for="sintNecrosis">Necrosis</label></div>
        </div>
        <!-- Columna 2 -->
        <div class="col-md-2 col-6">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Amarillamiento" id="sintAmarillamiento"><label class="form-check-label" for="sintAmarillamiento">Amarillamiento</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Escoba" id="sintEscoba"><label class="form-check-label" for="sintEscoba">Escoba</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Pudricion" id="sintPudricion"><label class="form-check-label" for="sintPudricion">Pudrición</label></div>
        </div>
        <!-- Columna 3 -->
        <div class="col-md-2 col-6">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Cancros" id="sintCancros"><label class="form-check-label" for="sintCancros">Cancros</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Marchitez" id="sintMarchitez"><label class="form-check-label" for="sintMarchitez">Marchitez</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Quistes" id="sintQuistes"><label class="form-check-label" for="sintQuistes">Quistes</label></div>
        </div>
        <!-- Columna 4 -->
        <div class="col-md-2 col-6">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Clorosis" id="sintClorosis"><label class="form-check-label" for="sintClorosis">Clorosis</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Manchas" id="sintManchas"><label class="form-check-label" for="sintManchas">Manchas</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Sarna/Roña" id="sintSarna"><label class="form-check-label" for="sintSarna">Sarna/Roña</label></div>
        </div>
        <!-- Columna 5 -->
        <div class="col-md-2 col-6">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Carbón" id="sintCarbon"><label class="form-check-label" for="sintCarbon">Carbón</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Muerte" id="sintMuerte"><label class="form-check-label" for="sintMuerte">Muerte</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Roya" id="sintRoya"><label class="form-check-label" for="sintRoya">Roya</label></div>
        </div>
        <!-- Columna 6 -->
        <div class="col-md-2 col-6">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Cenizas" id="sintCenizas"><label class="form-check-label" for="sintCenizas">Cenizas</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Momificación" id="sintMomificacion"><label class="form-check-label" for="sintMomificacion">Momificación</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Tizon" id="sintTizon"><label class="form-check-label" for="sintTizon">Tizon</label></div>
        </div>
        <!-- Fila adicional para los restantes -->
        <div class="col-md-2 col-6 mt-2">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Debilitamiento" id="sintDebilitamiento"><label class="form-check-label" for="sintDebilitamiento">Debilitamiento</label></div>
        </div>
        <div class="col-md-2 col-6 mt-2">
             <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Deformación" id="sintDeformacion"><label class="form-check-label" for="sintDeformacion">Deformación</label></div>
        </div>
        <div class="col-md-2 col-6 mt-2">
             <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Mildiu" id="sintMildiu"><label class="form-check-label" for="sintMildiu">Mildiu</label></div>
        </div>
        <div class="col-md-2 col-6 mt-2">
             <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Mosaico" id="sintMosaico"><label class="form-check-label" for="sintMosaico">Mosaico</label></div>
        </div>
         <div class="col-md-2 col-6 mt-2">
             <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Virescencia" id="sintVirescencia"><label class="form-check-label" for="sintVirescencia">Virescencia</label></div>
        </div>
        <div class="col-md-2 col-6 mt-2">
             <div class="form-check"><input class="form-check-input" type="checkbox" name="sintoma[]" value="Otros" id="sintOtros"><label class="form-check-label" for="sintOtros">Otros</label></div>
        </div>
    </div>
</div>
                        
                        <!-- DISTRIBUCION Y DAÑO -->
                        <div class="col-md-12 mb-3">
                            <div class="row align-items-center border-top pt-3">
                                <!-- Opciones de Distribución (7 columnas) -->
                                <div class="col-md-7">
                                    <label class="fw-bold d-inline">Distribución:</label>
                                    <div class="form-check form-check-inline ms-2">
                                        <input class="form-check-input" type="radio" name="distribucion" id="distDisperso" value="Disperso">
                                        <label class="form-check-label" for="distDisperso">Disperso</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="distribucion" id="distLocalizado" value="Localizado">
                                        <label class="form-check-label" for="distLocalizado">Localizado</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="distribucion" id="distLineal" value="Lineal">
                                        <label class="form-check-label" for="distLineal">Lineal</label>
                                    </div>
                                     <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="distribucion" id="distMarginal" value="Marginal">
                                        <label class="form-check-label" for="distMarginal">Marginal</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="distribucion" id="distMarginal" value="Uniforme">
                                        <label class="form-check-label" for="distMarginal">Uniforme</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="distribucion" id="distMarginal" value="Aislada">
                                        <label class="form-check-label" for="distMarginal">Aislada</label>
                                    </div>
                                </div>
                                <!-- Campo Daño (5 columnas) -->
                                <div class="col-md-5">
                                    <div class="input-group">
                                        <label class="input-group-text fw-bold" for="dano">Daño:</label>
                                        <input type="text" class="form-control" id="dano" name="dano">
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 6: CANTIDADES Y EMBALAJE -->
                    <div class="row mb-3 border-top pt-2">
                        <div class="col-md-3">
                            <label>Cantidad:</label>
                            <input type="number" class="form-control" name="cantidad" step="0.01">
                        </div>
                        <div class="col-md-2">
                            <label>Unidad:</label>
                            <select class="form-select" name="unidad">
                                <option value="kg">Kg</option>
                                <option value="gr">Gr</option>
                                <option value="unidad">Unidad</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Lote:</label>
                            <input type="text" class="form-control" name="lote">
                        </div>
                        <div class="col-md-4">
                            <label>Embalaje:</label>
                            <div class="d-flex gap-2">
                                <div><input type="radio" name="embalaje" value="Bolsa"> Bolsa</div>
                                <div><input type="radio" name="embalaje" value="Caja"> Caja</div>
                                <div><input type="radio" name="embalaje" value="Terno"> Terno</div>
                                <div><input type="radio" name="embalaje" value="Sobre"> Sobre</div>
                                <div><input type="radio" name="embalaje" value="Otro"> Otro</div>
                                
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 7: DIAGNÓSTICO SOLICITADO -->
                    <div class="alert alert-info">
                        <label class="fw-bold d-block">DIAGNÓSTICO SOLICITADO:</label>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Acarologico"> Acarológico</div>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Bacteriolocico"> Bacteriolócico</div>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Entomologico" checked> Entomológico</div>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Malacolócico"> Malacolócico</div>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Malherbologico"> Malherbologico</div> 
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Micologico"> Micologico</div> 
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Nematologico"> Nematológico</div>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Virologico"> Virológico</div>
                        <div class="form-check form-check-inline"><input type="checkbox" name="analisis[]" value="Otros"> Otros</div>
                    </div>

                    <!-- SECCIÓN 8: LABORATORIO -->
                    <div class="row mb-3">
                         <div class="col-md-6">
                             <label class="fw-bold">Laboratorio:</label>
                             <input type="text" class="form-control" name="laboratorio" value="">
                         </div>
                         <div class="col-md-6">
                             <label class="fw-bold">Aptitud:</label>
                             <br>
                             <div class="form-check form-check-inline"><input type="radio" name="aptitud" value="Aceptada" checked> Aceptada</div>
                             <div class="form-check form-check-inline"><input type="radio" name="aptitud" value="Rechazada"> Rechazada</div>
                         </div>
                    </div>

                    <!-- ============================================= -->
                    <!-- INICIO: SECCIÓN DE TRAZABILIDAD MODIFICADA -->
                    <!-- ============================================= -->
                    <h6 class="text-primary fw-bold bg-light p-2 mt-3">TRAZABILIDAD DE LA MUESTRA</h6>
                    <div class="row mb-2 text-center">
                        <!-- Columna Usuario -->
                        <div class="col-md-4">
                            <label class="signature-box-label">USUARIO</label>
                            <div class="signature-box">
                                <hr> <!-- LÍNEA DE FIRMA -->
                            </div> 
                            <input type="text" class="form-control mt-1" name="traz_usuario_resp" placeholder="Nombre del Responsable" required>
                        </div>
                        <!-- Columna SENASAG -->
                        <div class="col-md-4">
                            <label class="signature-box-label">SENASAG</label>
                            <div class="signature-box">
                                <hr> <!-- LÍNEA DE FIRMA -->
                            </div> 
                            <input type="text" class="form-control mt-1" name="traz_senasag_resp" placeholder="Nombre del Responsable" required>
                        </div>
                        <!-- Columna Laboratorio -->
                        <div class="col-md-4">
                             <label class="signature-box-label">LABORATORIO</label>
                             <div class="signature-box">
                                <hr> <!-- LÍNEA DE FIRMA -->
                             </div> 
                             <input type="text" class="form-control mt-1" name="traz_lab_resp" placeholder="Nombre del Responsable" required>
                             <label class="form-label mt-2">Cód. Recepción:</label>
                             <input type="text" class="form-control" name="traz_lab_codigo" placeholder="" maxlength="4" pattern="\d{4}">
                        </div>

                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Fecha de Muestreo:</label>
                            <input type="date" class="form-control" name="traz_fecha_muestreo">
                        </div>
                        <div class="col-md-4">
                            <label>Fecha de Envío:</label>
                            <input type="date" class="form-control" name="traz_fecha_envio">
                        </div>
                        <div class="col-md-4">
                            <label>Fecha y Hora de Recepción:</label>
                            <input type="datetime-local" class="form-control" name="traz_fecha_recepcion">
                        </div>
                    </div>
                    <!-- ============================================= -->
                    <!-- FIN: SECCIÓN DE TRAZABILIDAD MODIFICADA -->
                    <!-- ============================================= -->

                    <!-- ============================================= -->
                    <!-- INICIO: SECCIÓN DE OBSERVACIONES -->
                    <!-- ============================================= -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label for="observaciones" class="form-label fw-bold">Observaciones:</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" placeholder="Escriba su observacion"></textarea>
                        </div>
                    </div>
                    <!-- ============================================= -->
                    <!-- FIN: SECCIÓN DE OBSERVACIONES -->
                    <!-- ============================================= -->


                </div> <!-- Fin Modal Body -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-info" onclick="imprimirActaDesdeModal()">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                    <button type="submit" class="btn btn-success">Guardar Registro</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- ============================================= -->
<!-- INICIO: SCRIPT DE IMPRESIÓN (AÑADIR AL FINAL) -->
<!-- ============================================= -->
<script>
function imprimirActaDesdeModal() {
  
    var contenidoParaImprimir = document.getElementById('modal-body-printable').innerHTML;
    
    
    var ventanaImpresion = window.open('', 'PRINT', 'height=800,width=1000');

    ventanaImpresion.document.write('<html><head><title>Acta de Muestreo - SENASAG</title>');
  
    ventanaImpresion.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
    ventanaImpresion.document.write(`
        <style>
            body { padding: 2rem; }
            .form-control, .form-select { border: none; border-bottom: 1px dotted #000; border-radius: 0; padding-left: 0; }
            input[type="date"]::-webkit-calendar-picker-indicator { display: none; }
            input[type="radio"], input[type="checkbox"] { margin-right: 5px; }
            .signature-box { border: 1px solid #000; min-height: 120px; }
            h6 { margin-top: 1.5rem; }
        </style>
    `);
    ventanaImpresion.document.write('</head><body>');
    ventanaImpresion.document.write('<h1>Acta de Muestreo - Material Vegetal</h1>');
    ventanaImpresion.document.write(contenidoParaImprimir);
    ventanaImpresion.document.write('</body></html>');

    ventanaImpresion.document.close();
    ventanaImpresion.focus();

    setTimeout(function(){
        ventanaImpresion.print();
        ventanaImpresion.close();
    }, 500);
}
</script>
<!-- ============================================= -->
<!-- FIN: SCRIPT DE IMPRESIÓN -->
<!-- ============================================= -->