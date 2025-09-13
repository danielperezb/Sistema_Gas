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
    $desactivar = $_GET["desactivar"];
  }
  $fijo = $_POST["fijo"];
  if (trim($fijo) == "") {
    $fijo = $_GET["fijo"];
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
 
    $tipo_producto = $_POST["tipo_producto"];
    $equivalencia_envase = $_POST["equivalencia_envase"];
    $fijo_ = $_POST["fijo"];

    if (trim($id) == "") {
      $query =  mysqli_query($link, "SELECT nombre FROM producto WHERE nombre = '$nombre';");
      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "INSERT INTO  producto (  tipo_producto , fijo , nombre,equivalencia_envase ) VALUES ($tipo_producto,$fijo,'$nombre',$equivalencia_envase)";
        $result = mysqli_query($link, $query);
        $recorded = 1;
      }
    } else {
      $query =  mysqli_query($link, "SELECT nombre FROM producto WHERE id_producto!=$id AND nombre = '$nombre';");
      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "UPDATE  producto  SET  tipo_producto = $tipo_producto, fijo = $fijo, nombre ='$nombre',equivalencia_envase=$equivalencia_envase WHERE id_producto=$id";
        $result = mysqli_query($link, $query);
        $updated = 1;
      }
    }
    // Limpia Variables
    $nombre = "";
   
    $tipo_producto = "";
    $fijo = "";
    $id = "";
  }
  // ************************************************************************

  //  ACTUALIZA REGISTRO  
  // ************************************************************************
  if ($desactivar == 1) {
    if ($fijo == 1) {
      $pfijo = 1;
    } else {
      $query = "SELECT activo FROM  producto  WHERE id_producto=$id";
      $result = mysqli_query($link, $query);
      if ($row = mysqli_fetch_assoc($result)) {
        $valor_ = $row["activo"];
      }

      if ($valor_ == 1) {
        $valor_ = 0;
      } else {
        $valor_ = 1;
      }

      $query = "UPDATE producto SET activo = $valor_ WHERE id_producto=$id";
      $result = mysqli_query($link, $query);
      $updated = 1;
      $id = "";
      $fijo = "";
    }
  }

  // 

  // ************************************************************************
  //  ELIMINA REGISTRO  
  // ************************************************************************
  if ($elimina == 1) {
    if ($fijo == 1) {
      $pfijo = 1;
    } else {
      $query = "DELETE FROM producto WHERE id_producto=$id";
      $result = mysqli_query($link, $query);
      $delete = 1;
      $id = "";
      $fijo = "";
    }
  }
  // ************************************************************************

  // ************************************************************************
  //  RECUPERA DATOS SEGUN ID
  // ************************************************************************
  $query = "SELECT  id_producto  ,  tipo_producto ,  fijo ,  nombre ,equivalencia_envase FROM  producto  WHERE id_producto='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $id = $row["id_producto"];
    $nombre = $row["nombre"];
    $tipo_producto = $row["tipo_producto"];
    $equivalencia_envase = $row["equivalencia_envase"];
    $fijo = $row["fijo"];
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
            <h6><i class="fa-solid fa-boxes-stacked"></i> Productos</h6>
          </div>
          <div class="card-body">
            <form name="datos" method="POST" class="was-validated" action="producto.php">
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
              <? if ($pfijo == 1) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Producto Fijo. </strong>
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
                    <label class="mt-2" for="nombre">Tipo de producto</label><br>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="tipo_producto" id="inlineRadio3" value="1" required <? if ($tipo_producto == 1) { ?>checked<? } ?>>
                      <label class="form-check-label" for="inlineRadio3">De relleno</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="tipo_producto" id="inlineRadio4" value="2" required <? if ($tipo_producto == 2) { ?>checked<? } ?>>
                      <label class="form-check-label" for="inlineRadio4">Venta directa</label>
                    </div><br>


                    <div class="form-group">
                      <label class="mt-2" for="nombre">Producto fijo</label><br>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="fijo" id="inlineRadio5" value="1" required <? if ($fijo == 1) { ?>checked<? } ?>>
                        <label class="form-check-label" for="inlineRadio5">Si <small>(no se puede eliminar)</small></label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="fijo" id="inlineRadio6" value="2" required <? if ($fijo == 2) { ?>checked<? } ?>>
                        <label class="form-check-label" for="inlineRadio6">No</label>
                      </div><br>
                    </div>

                    <label for="orden">Equivalencia envase</label>
                    <input type="number" class="form-control " id="equivalencia" aria-describedby="texto_orden" name="equivalencia_envase" value="<?php echo $equivalencia_envase ?>" maxlength="50">


                    <hr>
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control " id="nombre" aria-describedby="texto_nombre" name="nombre" value="<?php echo $nombre ?>" maxlength="50" required>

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
                
                  <th scope="col">Tipo de producto</th>
                  <th scope="col">Equivalencia envase</th>
                  <th scope="col">Fijo</th>

                </tr>
              </thead>
              <tbody>
                <?

                $numero_linea = 0;
                $query = "SELECT  id_producto ,   tipo_producto ,equivalencia_envase,  fijo ,  activo ,  nombre  FROM  producto  ORDER BY activo desc ,nombre ";
                $result = mysqli_query($link, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  $id_ = $row["id_producto"];
                  $nombre_ = $row["nombre"];
                  $activo_ = $row["activo"];
                 
                  $tipo_producto_ = $row["tipo_producto"];
                  $equivalencia_envase_ = $row["equivalencia_envase"];
                  $fijo_ = $row["fijo"];

                  $numero_linea += 1;
                ?>
                  <? if ($activo_ == 1) { ?><tr> <? } else { ?>
                    <tr class="table-danger"> <? } ?>
                    <th scope="row"><?php echo $numero_linea ?></th>
                    <td class="text-center">
                      <button <? if ($activo_ == 0) { ?>disabled<? } ?> type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='producto.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>';"><span class="d-block d-md-none"><i class="far fa-edit" style="color:white;"></i></span><span class="d-none d-md-block">Edit <i class="far fa-edit" style="color:white;"></i></span></button>
                    </td>
                    <td class="text-center">
                      <!-- Button modal REGISTRO -->
                      <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal1<?php echo $id_ ?>"><span class="d-block d-md-none">
                          <i class="far fa-trash-alt" style="color:white;"></i></span><span class="d-none d-md-block">
                          Del <i class="far fa-trash-alt" style="color:white;"></i></span>
                      </button>
                      <!-- Modal -->
                      <div class="modal fade" id="Modal1<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="ModalLabel">Elimina Registro!</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body" id="modal-body">
                              Esta seguro que desea eliminar <strong><?php echo $nombre_ ?></strong> del listado?<br>
                              <small>productos fijos no se pueden eliminar</small>

                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                              <button <? if ($fijo_ == 1) { ?>disabled<? } ?> type="button" class="btn btn-danger" onclick="javascript:window.location.href='producto.php?id=<? echo $id_ ?>&elimina=<?php echo 1 ?>&fijo=<?php echo $fijo_ ?>';">Eliminar <i class="far fa-trash-alt" style="color:white;"></i></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Fin Modal -->
                    </td>

                    <? if ($activo_ == 0) { ?>

                      <td>
                        <!-- Button modal REGISTRO -->
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal2<?php echo $id_ ?>"><span class="d-block">
                            Des <i class="far fa-times-circle" style="color:white;"></i></span>
                        </button>
                        <!-- Modal desactivar -->
                        <div class="modal fade" id="Modal2<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel">Activar Chofer</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body" id="modal-body">
                                Esta seguro que desea activar a <strong><?php echo $nombre_ ?></strong>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button <? if ($fijo_ == 1) { ?>disabled<? } ?> type="button" class="btn btn-success" onclick="javascript:window.location.href='producto.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>&fijo=<?php echo $fijo_ ?>';">Activar <i class="far fa-check-circle" style="color:white;"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->
                      </td>

                    <? } else if ($activo_ == 1) { ?>

                      <td>
                        <!-- Button modal REGISTRO -->
                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Modal3<?php echo $id_ ?>"><span class="d-block">
                            Act <i class="far fa-check-circle" style="color:white;"></i></span>
                        </button>
                        <!-- Modal activar -->
                        <div class="modal fade" id="Modal3<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="ModalLabel">Desactivar Chofer</h5>
                                <button type="button" class="close" datadismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body text-center" id="modal-body">
                                Esta seguro que desea desactivar a <strong><?php echo $nombre_ ?></strong><br>
                                <small>productos fijos no se pueden desactivar</small>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button <? if ($fijo_ == 1) { ?>disabled<? } ?> type="button" class="btn btn-danger" onclick="javascript:window.location.href='producto.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>&fijo=<?php echo $fijo_ ?>';">Desactivar <i class="far fa-times-circle" style="color:white;"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Fin Modal -->
                      </td>
                    <? } ?>
                    <td><?php echo $nombre_ ?></td>

                
                    <td><?php if ($tipo_producto_ == 1) {
                          echo "De relleno";
                        } else {
                          echo "Venta directa";
                        } ?></td>
                    <td><?php echo number_format($equivalencia_envase_) ?></td>


                    <td><?php if ($fijo_ == 1) {
                          echo "Si";
                        } else {
                          echo "No";
                        } ?></td>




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