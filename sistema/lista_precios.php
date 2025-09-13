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
  $id_lista = $_POST["id_lista"];
  if (trim($id_lista) == "") {
    $id_lista = $_GET["id_lista"];
  }
  $graba_detalle = $_POST["graba_detalle"];
  if (trim($graba_detalle) == "") {
    $graba_detalle = $_GET["graba_detalle"];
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
    $desactivar = $_GET["desactivar"];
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


  if ($graba_detalle == 1) {
    $fecha =date("Y-m-d");
 
    $query2 ="SELECT `fecha`,id_producto FROM `lista_precios_detalle` WHERE id_lista_precios = $id_lista ORDER BY fecha DESC LIMIT 0,1 ";
    $result2 = mysqli_query($link, $query2);
    $row = mysqli_fetch_assoc($result2);
    $fecha_ = $row["fecha"];

    if($fecha_ == $fecha){

      $query2 = "DELETE FROM `lista_precios_detalle` WHERE id_lista_precios = $id_lista AND fecha = '$fecha'";
      $result2 = mysqli_query($link, $query2);
  
      }

    $query = "SELECT `id_producto`, `nombre` FROM `producto` ORDER BY nombre ";
    $result = mysqli_query($link, $query);
    while ($row = mysqli_fetch_assoc($result)) {

      $id_p = $row["id_producto"];
      $id_producto = $_GET["id_producto".$id_p];
      $precio = $_GET["precio".$id_p];

      if($precio  ==""){
        $precio  = "0";
      }

      if($fecha_ == $fecha){
        if($precio != 0){
          $query2 = "INSERT INTO lista_precios_detalle(`id_lista_precios`, `id_producto`, `fecha`, `precio`) VALUES ($id_lista,$id_producto,'$fecha',$precio)";
          $result2 = mysqli_query($link, $query2);
        }
      }else if($fecha_ != $fecha){

        if($precio != 0){
      $query2 = "INSERT INTO lista_precios_detalle(`id_lista_precios`, `id_producto`, `fecha`, `precio`) VALUES ($id_lista,$id_producto,'$fecha',$precio)";
      $result2 = mysqli_query($link, $query2);

    }
  }

  }
}

  if ($graba == 1) {
    // Variables POST
    $nombre = $_POST["nombre"];
    if (trim($id) == "") {
      $query =  mysqli_query($link, "SELECT nombre FROM lista_precios WHERE nombre = '$nombre';");
      $rows = mysqli_num_rows($query);
      if ($rows >= 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "INSERT INTO lista_precios (nombre) VALUES ('$nombre')";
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
        $query = "UPDATE lista_precios SET nombre='$nombre' WHERE id_lista_precios=$id";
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

  //  desactivar / activar conductor  
  // ************************************************************************
  if ($desactivar == 1) {

    $query = "SELECT activo FROM `lista_precios` WHERE id_lista_precios=$id";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {
      $valor_ = $row["activo"];
    }

    if ($valor_ == 1) {
      $valor_ = 0;
    } else {
      $valor_ = 1;
    }

    $query = "UPDATE lista_precios SET activo = $valor_ WHERE id_lista_precios=$id";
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
  $query = "SELECT id_lista_precios,nombre FROM lista_precios WHERE id_lista_precios='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $id = $row["id_lista_precios"];
    $nombre = $row["nombre"];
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

                  </div>
                 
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
                   <th scope="col" class="text-center">Estado</th>
                  <th scope="col" class="text-center">
                    <span class="d-none d-md-block">Precios</span>
                    <span class="d-block d-md-none">Del</span>
                  </th>
              
                  <th scope="col">Nombre</th>
                  <th scope="col">Venta Telef&oacute;nica</th>
                  <th scope="col">Venta Local</th>
                  <th scope="col">Venta Empresa</th>
                  <th scope="col">Lista Base</th>

                </tr>
              </thead>
              <tbody>
              <tbody>

                <?
                $numero_linea = 0;
                $query = "SELECT `id_lista_precios`, `activo`, `nombre`, `venta_telefonica`, `venta_local`, `venta_empresa`, `lista_base` FROM `lista_precios` ORDER BY nombre ";
                $result = mysqli_query($link, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  $id_ = $row["id_lista_precios"];
                  $activo_ = $row["activo"];
                  $nombre_ = $row["nombre"];
                  $venta_telefonica_ = $row["venta_telefonica"];
                  $venta_local_ = $row["venta_local"];
                  $venta_empresa_ = $row["venta_empresa"];
                  $lista_base_ = $row["lista_base"];

                  $numero_linea += 1;
                ?>
                  <? if ($activo_ == 1) { ?><tr><? } else { ?>
                    <tr class="table-danger"> <? } ?>
                    <th scope="row"><?php echo $id_ ?></th>
                    <td class="text-center">
                      <button type="button" <? if ($activo_ == 0) { ?> disabled <? } ?> class="btn btn-sm btn-primary" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>';"><span class="d-block"><i class="far fa-edit" style="color:white;"></i></span></button>
                    </td>

                    <? if ($activo_ == 0) { ?>

                      <td class="text-center ">
                        <!-- Button modal REGISTRO -->
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_ ?>"><span class="d-block">
                            Des <i class="far fa-times-circle" style="color:white;"></i></span>
                        </button>
                        <!-- Modal desactivar -->
                        <div class="modal fade" id="Modal<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel">Activar lista</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body" id="modal-body">
                                Esta seguro que desea activar  <strong><?php echo $nombre_ ?></strong>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-success" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>&';">Activar <i class="far fa-check-circle" style="color:white;"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->
                      </td>

                    <? } else if ($activo_ == 1) { ?>

                      <td class="text-center ">
                        <!-- Button modal REGISTRO -->
                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_ ?>"><span class="d-block">
                            Act <i class="far fa-check-circle" style="color:white;"></i></span>
                        </button>
                        <!-- Modal activar -->
                        <div class="modal fade" id="Modal<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel">Desactivar lista</h5>
                                <button type="button" class="close" datadismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body" id="modal-body">
                                Esta seguro que desea desactivar <strong><?php echo $nombre_ ?></strong>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>';">Desactivar <i class="far fa-times-circle" style="color:white;"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->
                      </td>
                    <? } ?>


                    <td class="text-center">
                      <!-- Button modal REGISTRO -->
                    
                              <button <? if ($activo_ == 0) { ?> disabled <? } ?>  type="button" class="btn btn-success" onclick="javascript:window.location.href='lista_precios_detalle.php?id=<? echo $id_ ?>';">Precios <i class="fa-solid fa-dollar-sign"></i></button>
                      <!-- Fin Modal -->
                    </td>

                    <td><?php echo $nombre_ ?></td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" <? if ($activo_ == 0) { ?> disabled <? } ?> id="option1<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=venta_telefonica';" <? if ($venta_telefonica_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="option1<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input " <? if ($activo_ == 0) { ?> disabled <? } ?> id="option2<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=venta_local';" <? if ($venta_local_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="option2<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>

                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" <? if ($activo_ == 0) { ?> disabled <? } ?> id="Check3<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=2&nombre_comportamiento=venta_empresa';" <? if ($venta_empresa_ == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" for="Check3<?php echo $numero_linea ?>"></label>
                      </div>
                    </td>
                    <td class=" text-center ">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" <? if ($activo_ == 0) { ?> disabled <? } ?> id="Check4<?php echo $numero_linea ?>" onclick="javascript:window.location.href='lista_precios.php?id=<? echo $id_ ?>&comportamiento=1&nombre_comportamiento=lista_base';" <? if ($lista_base_ == 1) { ?>checked<? } ?>>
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