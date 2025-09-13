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

  $comportamiento_ = $_GET["comportamiento"];
  $nombre_comportamiento_ = $_GET["nombre_comportamiento"];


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
    $orden = $_POST["orden"];
    if (trim($id) == "") {
      $query =  mysqli_query($link, "SELECT nombre FROM lista_precios WHERE nombre = '$nombre';");
      $rows = mysqli_num_rows($query);
      if ($rows >= 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "INSERT INTO lista_precios (nombre,orden) VALUES ('$nombre',$orden)";
        $result = mysqli_query($link, $query);

        $query = "SELECT id_lista_precios FROM lista_precios WHERE nombre='$nombre'";
        $result = mysqli_query($link, $query);
        if ($row = mysqli_fetch_assoc($result)) {
          $id_list = $row["id_lista_precios"];
        }

        $query = "INSERT INTO precio_cilindros (id_lista_precios) VALUES ('$id_list')";
        $result = mysqli_query($link, $query);
        $recorded = 1;
      }
    } else {
      $query =  mysqli_query($link, "SELECT nombre FROM lista_precios WHERE id_lista_precios!=$id AND nombre = '$nombre';");

      $rows = mysqli_num_rows($query);

      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "UPDATE lista_precios SET nombre='$nombre',orden='$orden' WHERE id_lista_precios=$id";
        $result = mysqli_query($link, $query);
        $updated = 1;
      }
    }
    // Limpia Variables
    $id = "";
    $nombre = "";
    $orden = "";
    $id_list = "";
  }
  // ************************************************************************

  //  ACTUALIZA REGISTRO  
  // ************************************************************************
  if ($comportamiento_ == 1) {
    $query = "UPDATE lista_precios SET $nombre_comportamiento_=0";
    $result = mysqli_query($link, $query);
    $query = "UPDATE lista_precios SET $nombre_comportamiento_=1 WHERE id_lista_precios=$id";
    $result = mysqli_query($link, $query);
    $updated = 1;
  } else if ($comportamiento_ == 2) {

    $query = "SELECT $nombre_comportamiento_ FROM `lista_precios` WHERE id_lista_precios=$id";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {
      $valor_ = $row[$nombre_comportamiento_];
    }

    if ($valor_ == 0) {
      $valor_ = 1;
    } else {
      $valor_ = 0;
    }

    $query = "UPDATE lista_precios SET $nombre_comportamiento_= $valor_ WHERE id_lista_precios=$id";
    $result = mysqli_query($link, $query);
    $updated = 1;

    $id = "";
  }



  // 

  // ************************************************************************
  //  ELIMINA REGISTRO  
  // ************************************************************************
  if ($elimina == 1) {
    $query = "DELETE FROM lista_precios WHERE id_lista_precios=$id";
    $result = mysqli_query($link, $query);
    $query = "DELETE FROM precio_cilindros WHERE id_lista_precios=$id";
    $result = mysqli_query($link, $query);
    $delete = 1;
    $id = "";
  }
  // ************************************************************************

  // ************************************************************************
  //  RECUPERA DATOS SEGUN ID
  // ************************************************************************
  $query = "SELECT id_lista_precios,nombre,orden FROM lista_precios WHERE id_lista_precios='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $id = $row["id_lista_precios"];
    $nombre = $row["nombre"];
    $orden = $row["orden"];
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
            <h6><i class="fa-solid fa-file-lines"></i> Lista de Precios</h6>
          </div>
          <div class="card-body">
            <form name="datos" method="POST" class="was-validated" action="lista_precios.php">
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
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control " id="nombre" aria-describedby="texto_nombre" name="nombre" value="<?php echo $nombre ?>" maxlength="50" required>

                    <label for="orden">Orden</label>
                    <input type="number" class="form-control " id="orden" aria-describedby="texto_orden" name="orden" value="<?php echo $orden ?>" maxlength="50" required>

                    <small id="texto_nombre" class="form-text text-muted">El nombre debe hacer referencia a la Comuna/lista_precios a donde se realizan despachos de pedidos telef&oacute;nicos</small>
                  </div>
                  <button type="submit" class="btn btn-primary mb-3">Grabar</button>
                </div>
              </div>
            </form>
            <hr>
            <table class="table table-hover mt-1">
              <thead class="thead-light">
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col" class="text-center">
                    <span class="d-none d-md-block">Editar</span>
                    <span class="d-block d-md-none">Edit</span>
                  </th>
                  <th scope="col" class="text-center">
                    <span class="d-none d-md-block">Eliminar</span>
                    <span class="d-block d-md-none">Del</span>
                  </th>
                  <th scope="col">Orden</th>
                  <th scope="col">Nombre</th>
                  <th scope="col">Venta Telef&oacute;nica</th>
                  <th scope="col">Venta Local</th>
                  <th scope="col">L&iacute;nea 800</th>
                  <th scope="col">Pedidos Telef&oacute;nicos</th>
                  <th scope="col">Listas Venta Local</th>
                  <th scope="col">Venta Empresa</th>
                  <th scope="col">Cr&eacute;dito Empresa</th>

                </tr>
              </thead>
              <tbody>
              <tbody>

                <?
                $numero_linea = 0;
                $query = "SELECT `id_lista_precios`, `orden`, `nombre`, `venta_telefonica`, `venta_local`, `linea_800`, `pedido_telefonico`, `listas_venta_local`, `venta_empresa`, `credito_empresa` FROM `lista_precios` ORDER BY orden,nombre ";
                $result = mysqli_query($link, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  $id_ = $row["id_lista_precios"];
                  $orden_ = $row["orden"];
                  $nombre_ = $row["nombre"];
                  $venta_telefonica_ = $row["venta_telefonica"];
                  $venta_local_ = $row["venta_local"];
                  $linea_800_ = $row["linea_800"];
                  $pedido_telefonico_ = $row["pedido_telefonico"];
                  $listas_venta_local_ = $row["listas_venta_local"];
                  $venta_empresa_ = $row["venta_empresa"];
                  $credito_empresa_ = $row["credito_empresa"];

                  $numero_linea += 1;
                ?>
                  <tr>
                    <th scope="row"><?php echo $id_ ?></th>
                    <td class="text-center">
                      <button type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>';"><span class="d-block"><i class="far fa-edit" style="color:white;"></i></span></button>
                    </td>
                    <td class="text-center">
                      <!-- Button modal REGISTRO -->
                      <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_ ?>"><span class="d-block ">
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
                              <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&elimina=<?php echo 1 ?>';">Eliminar <i class="far fa-trash-alt" style="color:white;"></i></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Fin Modal -->
                    </td>
                    <td><?php echo $orden_ ?></td>
                    <td><?php echo $nombre_ ?></td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="option1<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=1&nombre_comportamiento=venta_telefonica';" <? if ($venta_telefonica_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="option1<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input " id="option2<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=1&nombre_comportamiento=venta_local';" <? if ($venta_local_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="option2<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="option3<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=1&nombre_comportamiento=linea_800';" <? if ($linea_800_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="option3<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="Check1<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=pedido_telefonico';" <? if ($pedido_telefonico_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="Check1<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="Check2<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=listas_venta_local';" <? if ($listas_venta_local_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="Check2<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="Check3<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=venta_empresa';" <? if ($venta_empresa_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="Check3<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="Check4<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=credito_empresa';" <? if ($credito_empresa_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="Check4<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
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