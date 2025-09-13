<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/fontello.css">
  <link rel="stylesheet" href="css/estilos.css">
  <title>SysPos - de Gesti&oacute;n para Puntos de Venta</title>
  <link rel="icon" href="img/favicon.svg" type="image/svg" />
  <script src="https://kit.fontawesome.com/6a84b49c1b.js" crossorigin="anonymous"></script>
</head>

<body>
  <?php
  include("library/abre_coneccion.php");
  // SEGURIDAD
  $link = Conectarse();

  $id = $_POST["id"];
  if (trim($id) == "") {
    $id = $_GET["id"];
  }
  $graba = $_POST["graba"];
  if (trim($graba) == "") {
    $graba = $_GET["graba"];
  }
  $edita = $_POST["edita"];
  if (trim($edita) == "") {
    $edita = $_GET["edita"];
  }
  $elimina = $_POST["elimina"];
  if (trim($elimina) == "") {
    $elimina = $_GET["elimina"];
  }
  $desactivar = $_POST["desactivar"];
  if (trim($desactivar) == "") {
    $desactivar= $_GET["desactivar"];
  }

  // ************************************************************************
  // CONTROL DE ACCESO
  // ************************************************************************
  // ************************************************************************

  // ************************************************************************
  //  GRABA REGISTRO
  // ************************************************************************
  if ($graba == 1) {
    // Variables POST
    $nombre = $_POST["nombre"];
    $id_lista_precios = $_POST["opcion_venta"];
    $credito = $_POST["credito"];

    if ($id_lista_precios == "seleccione...") {
      $id_lista_precios = 0;
    }

    if (trim($id) == "") {
      $query =  mysqli_query($link, "SELECT nombre FROM cliente_particular WHERE nombre = '$nombre';");
      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "INSERT INTO cliente_particular (id_lista_precios,nombre,credito) VALUES ('$id_lista_precios','$nombre',$credito)";
        $result = mysqli_query($link, $query);
        $recorded = 1;
      }
    } else {
      $query = mysqli_query($link, "SELECT nombre FROM cliente_particular WHERE id_cliente_particular!=$id AND nombre = '$nombre';");
      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "UPDATE cliente_particular SET nombre = '$nombre',id_lista_precios='$id_lista_precios',credito='$credito' WHERE id_cliente_particular=$id";
        $result = mysqli_query($link, $query);
        $updated = 1;
      }
    }


    // Limpia Variables
    $id = "";
    $nombre = "";
    $activo = "";
    $id_lista_precios = "";
    $credito = "";
  }
  // ************************************************************************


  //  desactivar / activar conductor  
  // ************************************************************************
  if ($desactivar == 1) {

    $query = "SELECT activo FROM `cliente_particular` WHERE id_cliente_particular=$id";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {
      $valor_ = $row["activo"];
    }

    if ($valor_ == 1) {
      $valor_ = 0;
    } else {
      $valor_ = 1;
    }

    $query = "UPDATE cliente_particular SET activo = $valor_ WHERE id_cliente_particular=$id";
    $result = mysqli_query($link, $query);
    $updated = 1;
    $id = "";
  }
  // ************************************************************************
  // ************************************************************************
  //  ELIMINA REGISTRO  
  // ************************************************************************
  if ($elimina == 1) {
    $query = "DELETE FROM cliente_particular WHERE id_cliente_particular=$id";
    $result = mysqli_query($link, $query);
    $delete = 1;
    $id = "";
  }
  // ************************************************************************

  // ************************************************************************
  //  RECUPERA DATOS SEGUN ID
  // ************************************************************************

  $query = "SELECT id_cliente_particular,id_lista_precios,nombre,credito FROM cliente_particular WHERE id_cliente_particular='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $id = $row["id_cliente_particular"];
    $nombre = $row["nombre"];
    $id_lista_precios = $row["id_lista_precios"];
    $credito = $row["credito"];
  }
  // ************************************************************************
  ?>
  <div class="container-fluid">
    <!-- ENCABEZADO -->
    <!-- ENCABEZADO -->

    <!-- div para espaciado que se oculta en lg -->
    <div class="row">
      <div class="col bg-success d-lg-none" style="height: 50px;">&nbsp;</div>
    </div>
    <!-- div para espaciado que se oculta en lg -->

    <div class="row">
      <!-- MENU -->
      <!-- MENU -->

      <!-- CONTENIDO -->
      <div class="col-lg-9 col-xl-10">

        <!-- BARRA NAVEGACION -->
        <!-- FIN BARRA NAVEGACION -->

        <!-- CONFIGURACION -->
        <div class="card mt-3">
          <div class="card-header">
            <h6><i class="fa-solid fa-address-book"></i> Cliente Particular
            </h6>
          </div>
          <div class="card-body">
            <form name="datos" method="POST" action="cliente_particular.php" class="was-validated">
              <input type="hidden" name="id" value="<?php echo $id; ?>">
              <input type="hidden" name="graba" value="<?php echo 1; ?>">
              <? if ($edita == 1) { ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong>Modo Edici&oacute;n!</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <? if ($updated == 1) { ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong>Registro Actualizado!</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <? if ($recorded == 1) { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Registro Grabado!</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <? if ($delete == 1) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Registro Eliminado!</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <? if ($repeated == 1) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Registro Repetido</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <button class="btn btn-primary btn-sm" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample" <? if ($edita == 1) { ?>style="display:none" <? } ?>>
                Crea nuevo registro
              </button>
              <div class="collapse <? if ($edita == 1) { ?>show<? } ?>" id="collapseExample">
                <div class="card card-body">
                  <div class="form-group">

                    <label for="nombre">Lista de precios :</label>
                    <br>
                    <select class="custom-select mr-sm-2 w-25" id="inlineFormCustomSelect" name="opcion_venta" required>
                      <option value="">seleccione...</option>
                      <?
                      $consu = "SELECT id_lista_precios,nombre FROM lista_precios;";
                      $resu = mysqli_query($link, $consu);
                      while ($row = mysqli_fetch_array($resu)) {
                        $id_lista_precios_ = $row['id_lista_precios'];
                        $nombre_ = $row['nombre'];
                      ?>
                        <option <? if ($id_lista_precios == $id_lista_precios_) { ?>selected<? } ?> value=<? echo $id_lista_precios_; ?>> <? echo $nombre_; ?></option>;
                      <?
                      }
                      ?>
                    </select>

                    <br>

                    <label class=" mt-3" for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" aria-describedby="texto_nombre" name="nombre" value="<?php echo $nombre ?>" maxlength="50" required>
                    

                    <label class=" mt-3" for="nombre">Credito</label>
                    <input type="number" min="0" step="1" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="credito" value="<?php echo $credito ?>"  required>
                  </div>
                  <button type="submit" class="btn btn-primary mb-3">Grabar</button>
                </div>
              </div>
            </form>
            <hr>
            <table class="table table-hover mt-1">
              <thead class="thead-light">
                <tr>
                  <th scope="col">#</th>
                  <th scope="col" class="text-center">
                    <span class="d-none d-md-block">Editar</span>
                    <span class="d-block d-md-none">Edit</span>
                  </th>
                  <th scope="col" class="text-center">
                    <span class="d-none d-md-block">Eliminar</span>
                    <span class="d-block d-md-none">Del</span>
                  </th>
                  <th scope="col">Estado</th>
                  <th scope="col">Nombre</th>

                  <th scope="col">Canal de Ventas</th>

                  <th scope="col">Credito</th>


              </thead>
              <tbody>
                <?

                $numero_linea = 0;
                $query = "SELECT `id_cliente_particular`, `id_lista_precios`, `activo`, `nombre`, credito FROM `cliente_particular` order by activo desc,id_cliente_particular";
                $result = mysqli_query($link, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  $id_ = $row["id_cliente_particular"];
                  $nombre_ = $row["nombre"];
                  $activo_ = $row["activo"];
                  $id_lista_precios_ = $row["id_lista_precios"];
                  $credito_ = $row["credito"];
              

                  $numero_linea += 1;

                ?>
                  <?if($activo_ == 1){?><tr> <?}else{?><tr class="table-danger"> <?}?>
                    <td><?php echo $numero_linea ?></td>
                    <td class="text-center">
                      <button <?if($activo_ == 0){?> disabled <?}?> type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='cliente_particular.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>';"><span class="d-block"><i class="far fa-edit" style="color:white;"></i></span></button>
                    </td>
                    <td class="text-center">
                      <!-- Button modal REGISTRO -->
                      <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_ ?>"><span class="d-block">
                          <i class="far fa-trash-alt" style="color:white;"></i></span>
                      </button>
                      <!-- Modal -->
                      <div class="modal fade" id="Modal<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="ModalLabel">Elimina Registro!</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body" id="modal-body">
                              Esta seguro que desea eliminar <strong><?php echo $nombre_ ?></strong> del listado?
                              <small id="texto_nombre" class="form-text text-muted mt-2">Al eliminar un registro se pierde tambien la informaci&oacute;n asociada a su hist&oacute;rico</small>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                              <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='cliente_particular.php?id=<? echo $id_ ?>&elimina=<?php echo 1 ?>';">Eliminar <i class="far fa-trash-alt" style="color:white;"></i></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Fin Modal -->
                    </td>
                    <? if ($activo_ == 0) { ?>

                      <td>
                        <!-- Button modal REGISTRO -->
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal1<?php echo $id_ ?>"><span class="d-block">
                            Des <i class="far fa-times-circle" style="color:white;"></i></span>
                        </button>
                        <!-- Modal desactivar -->
                        <div class="modal fade" id="Modal1<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel">Activar Cliente</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body" id="modal-body">
                                Esta seguro que desea activar a <strong><?php echo $nombre_ ?></strong>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-success" onclick="javascript:window.location.href='cliente_particular.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>';">Activar <i class="far fa-check-circle" style="color:white;"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->
                      </td>

                    <? } else if ($activo_ == 1) { ?>

                      <td>
                        <!-- Button modal REGISTRO -->
                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Modal2<?php echo $id_ ?>"><span class="d-block">
                            Act <i class="far fa-check-circle" style="color:white;"></i></span>
                        </button>
                        <!-- Modal activar -->
                        <div class="modal fade" id="Modal2<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel">Desactivar Cliente</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body" id="modal-body">
                                Esta seguro que desea desactivar a <strong><?php echo $nombre_ ?></strong>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='cliente_particular.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>';">Desactivar <i class="far fa-times-circle" style="color:white;"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->
                      </td>
                    <? } ?>

                    <td><?php echo $nombre_ ?></td>
                    <td><?php

                        $query2 = "SELECT nombre as n FROM lista_precios where $id_lista_precios_ = id_lista_precios ";
                        $result2 = mysqli_query($link, $query2);
                        $row2 = mysqli_fetch_assoc($result2);
                        $nombre_venta = $row2["n"];

                        echo $nombre_venta;

                        ?></td>
                               <td><?php echo number_format($credito_) ?></td>
                  </tr>
                <?
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- FIN CONFIGURACION -->
      </div>
      <!-- CONTENIDO -->
    </div>
  </div>

  <script src="js/jquery-3.2.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <? include("library/cierra_coneccion.php"); ?>
</body>

</html>