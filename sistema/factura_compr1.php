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

  $pagina_activa = $_POST["pagina_activa"];
  if (trim($pagina_activa) == "") {
    $pagina_activa = $_GET["pagina_activa"];
  }

  // ************************
  // CONTROL DE ACCESO
  // ************************
  // ************************

  // ************************
  //  GRABA REGISTRO
  // ************************
  if ($graba == 1) {
    // Variables POST

    $id_marca = $_POST["id_marca"];
    $fecha_documento = $_POST["fecha_documento"];
    $numero_documento = $_POST["numero_documento"];
    $fecha_hora_ingreso = $_POST["fecha_ingreso"];
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . $_POST["hora_ingreso"];

    $observaciones = $_POST["observaciones"];

    $cantidad_2 = $_POST["cantidad_2"];
    $cantidad_5 = $_POST["cantidad_5"];
    $cantidad_11 = $_POST["cantidad_11"];
    $cantidad_15 = $_POST["cantidad_15"];
    $cantidad_45 = $_POST["cantidad_45"];
    $cantidad_h15_aluminio = $_POST["cantidad_h15_aluminio"];
    $cantidad_h15_fierro = $_POST["cantidad_h15_fierro"];
    $cantidad_5_catalitico = $_POST["cantidad_5_catalitico"];
    $cantidad_11_catalitico = $_POST["cantidad_11_catalitico"];
    $cantidad_15_catalitico = $_POST["cantidad_15_catalitico"];
    $cantidad_45_catalitico = $_POST["cantidad_45_catalitico"];

    if ($cantidad_2 == "") {
      $cantidad_2 = 0;
    }
    if ($cantidad_5  == "") {
      $cantidad_5  = 0;
    }
    if ($cantidad_11 == "") {
      $cantidad_11 = 0;
    }
    if ($cantidad_15 == "") {
      $cantidad_15 = 0;
    }
    if ($cantidad_45 == "") {
      $cantidad_45 = 0;
    }
    if ($cantidad_h15_aluminio == "") {
      $cantidad_h15_aluminio = 0;
    }
    if ($cantidad_h15_fierro == "") {
      $cantidad_h15_fierro = 0;
    }
    if ($cantidad_5_catalitico == "") {
      $cantidad_5_catalitico = 0;
    }
    if ($cantidad_11_catalitico == "") {
      $cantidad_11_catalitico = 0;
    }
    if ($cantidad_15_catalitico == "") {
      $cantidad_15_catalitico = 0;
    }
    if ($cantidad_45_catalitico == "") {
      $cantidad_45_catalitico = 0;
    }

    $valor_2 = $_POST["valor_2"];
    $valor_5 = $_POST["valor_5"];
    $valor_11 = $_POST["valor_11"];
    $valor_15 = $_POST["valor_15"];
    $valor_45 = $_POST["valor_45"];
    $valor_h15_aluminio = $_POST["valor_h15_aluminio"];
    $valor_h15_fierro = $_POST["valor_h15_fierro"];
    $valor_5_catalitico = $_POST["valor_5_catalitico"];
    $valor_11_catalitico = $_POST["valor_11_catalitico"];
    $valor_15_catalitico = $_POST["valor_15_catalitico"];
    $valor_45_catalitico = $_POST["valor_45_catalitico"];


    if ($valor_2 == "") {
      $valor_2 = 0;
    }
    if ($valor_5  == "") {
      $valor_5  = 0;
    }
    if ($valor_11 == "") {
      $valor_11 = 0;
    }
    if ($valor_15 == "") {
      $valor_15 = 0;
    }
    if ($valor_45 == "") {
      $valor_45 = 0;
    }
    if ($valor_h15_aluminio == "") {
      $valor_h15_aluminio = 0;
    }
    if ($valor_h15_fierro == "") {
      $valor_h15_fierro = 0;
    }
    if ($valor_5_catalitico == "") {
      $valor_5_catalitico = 0;
    }
    if ($valor_11_catalitico == "") {
      $valor_11_catalitico = 0;
    }
    if ($valor_15_catalitico == "") {
      $valor_15_catalitico = 0;
    }
    if ($valor_45_catalitico == "") {
      $valor_45_catalitico = 0;
    }

    $impuestos = $_POST["impuestos"];
    $descuentos = $_POST["descuentos"];

    if ($impuestos == "") {
      $impuestos = 0;
    }
    if ($descuentos == "") {
      $descuentos = 0;
    }

    if (trim($id) == "") {
      $query =  mysqli_query($link, "SELECT numero_documento FROM factura_compra WHERE numero_documento = $numero_documento;");

      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "INSERT INTO factura_compra( id_marca ,  fecha_hora_ingreso ,  fecha_documento ,  numero_documento ,  observaciones ,  cantidad_2 ,  cantidad_5 ,  cantidad_5_catalitico ,  cantidad_11 ,  cantidad_11_catalitico ,  cantidad_15 ,  cantidad_15_catalitico ,  cantidad_45 ,  cantidad_45_catalitico ,  cantidad_h15_aluminio ,  cantidad_h15_fierro ,  valor_2 ,  valor_5 ,  valor_5_catalitico ,  valor_11 ,  valor_11_catalitico ,  valor_15 ,  valor_15_catalitico ,  valor_45 ,  valor_45_catalitico ,  valor_h15_aluminio ,  valor_h15_fierro ,  impuestos ,  descuentos ) VALUES ($id_marca,'$fecha_hora_ingreso','$fecha_documento',$numero_documento,  '$observaciones',$cantidad_2,$cantidad_5,$cantidad_5_catalitico,$cantidad_11,$cantidad_11_catalitico,$cantidad_15 , $cantidad_15_catalitico,$cantidad_45 , $cantidad_45_catalitico,$cantidad_h15_aluminio,$cantidad_h15_fierro,$valor_2,$valor_5,$valor_5_catalitico,$valor_11,$valor_11_catalitico,$valor_15,$valor_15_catalitico,$valor_45,$valor_45_catalitico,$valor_h15_aluminio,$valor_h15_fierro,$impuestos,$descuentos)";
        $result = mysqli_query($link, $query);
        $recorded = 1;
      }
    } else {
      $query = mysqli_query($link, "SELECT numero_documento FROM factura_compra WHERE id_factura_compra!=$id AND numero_documento = '$numero_documento';");
      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }
      if ($repeated != 1) {
        $query = "UPDATE  factura_compra  SET  id_marca =$id_marca, fecha_hora_ingreso ='$fecha_hora_ingreso', fecha_documento ='$fecha_documento', numero_documento =$numero_documento, observaciones ='$observaciones', cantidad_2 =$cantidad_2, cantidad_5 =$cantidad_5, cantidad_5_catalitico =$cantidad_5_catalitico, cantidad_11 =$cantidad_11, cantidad_11_catalitico =$cantidad_11_catalitico, cantidad_15 =$cantidad_15 , cantidad_15_catalitico =$cantidad_15_catalitico, cantidad_45 =$cantidad_45, cantidad_45_catalitico =$cantidad_45_catalitico, cantidad_h15_aluminio =$cantidad_h15_aluminio, cantidad_h15_fierro =$cantidad_h15_fierro, valor_2 =$valor_2, valor_5 =$valor_5, valor_5_catalitico =$valor_5_catalitico, valor_11 =$valor_11, valor_11_catalitico =$valor_11_catalitico, valor_15 =$valor_15, valor_15_catalitico =$valor_15_catalitico, valor_45 =$valor_45, valor_45_catalitico =$valor_45_catalitico, valor_h15_aluminio =$valor_h15_aluminio, valor_h15_fierro =$valor_h15_fierro, impuestos =$impuestos, descuentos =$descuentos WHERE id_factura_compra=$id";

        $result = mysqli_query($link, $query);
    
        $updated = 1;
      }
    }
    // Limpia Variables

    $id_marca = "";
    $fecha_documento ="";;
    $numero_documento = "";
    $fecha_hora_ingreso = "";
    $fecha_hora_ingreso = "";

    $observaciones = "";

    $cantidad_2 = "";
    $cantidad_5 = "";
    $cantidad_11 ="";
    $cantidad_15 = "";
    $cantidad_45 = "";
    $cantidad_h15_aluminio = "";
    $cantidad_h15_fierro = "";
    $cantidad_5_catalitico = "";
    $cantidad_11_catalitico = "";
    $cantidad_15_catalitico = "";
    $cantidad_45_catalitico ="";
    $valor_2 = "";
    $valor_5 = "";
    $valor_11 = "";
    $valor_15 = "";
    $valor_45 = "";
    $valor_h15_aluminio = "";
    $valor_h15_fierro = "";
    $valor_5_catalitico = "";
    $valor_11_catalitico = "";
    $valor_15_catalitico = "";
    $valor_45_catalitico = "";

    $impuestos = "";
    $descuentos = "";

  }
  // ************************


  //  desactivar / activar conductor  
  // ************************
  if ($desactivar == 1) {

    $query = "SELECT activo FROM `factura_compra` WHERE id_factura_compra=$id";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {
      $valor_ = $row["activo"];
    }

    if ($valor_ == 1) {
      $valor_ = 0;
    } else {
      $valor_ = 1;
    }

    $query = "UPDATE factura_compra SET activo = $valor_ WHERE id_factura_compra=$id";
    $result = mysqli_query($link, $query);
    $updated = 1;
    
    $id = "";
  }
  // ************************

  // ************************
  //  ELIMINA REGISTRO  
  // ************************
  if ($elimina == 1) {
  }
  // ************************

  // ************************
  //  RECUPERA DATOS SEGUN ID
  // ************************

  $query = "SELECT  id_factura_compra ,  id_marca ,  fecha_hora_ingreso ,  fecha_documento ,  activo ,  numero_documento ,  observaciones ,  cantidad_2 ,  cantidad_5 ,  cantidad_5_catalitico ,  cantidad_11 ,  cantidad_11_catalitico ,  cantidad_15 ,  cantidad_15_catalitico ,  cantidad_45 ,  cantidad_45_catalitico ,  cantidad_h15_aluminio ,  cantidad_h15_fierro ,  valor_2 ,  valor_5 ,  valor_5_catalitico ,  valor_11 ,  valor_11_catalitico ,  valor_15 ,  valor_15_catalitico ,  valor_45 ,  valor_45_catalitico ,  valor_h15_aluminio ,  valor_h15_fierro ,  impuestos ,  descuentos  FROM  factura_compra  WHERE id_factura_compra ='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {

    $id_marca =  $row["id_marca"];
    $fecha_documento =  $row["fecha_documento"];
    $numero_documento =  $row["numero_documento"];
    $fecha_hora_ingreso =  $row["fecha_hora_ingreso"];

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones =  $row["observaciones"];

    $cantidad_2 =  $row["cantidad_2"];
    $cantidad_5 =  $row["cantidad_5"];
    $cantidad_11 =  $row["cantidad_11"];
    $cantidad_15 =  $row["cantidad_15"];
    $cantidad_45 =  $row["cantidad_45"];
    $cantidad_h15_aluminio =  $row["cantidad_h15_aluminio"];
    $cantidad_h15_fierro =  $row["cantidad_h15_fierro"];
    $cantidad_5_catalitico =  $row["cantidad_5_catalitico"];
    $cantidad_11_catalitico =  $row["cantidad_11_catalitico"];
    $cantidad_15_catalitico =  $row["cantidad_15_catalitico"];
    $cantidad_45_catalitico =  $row["cantidad_45_catalitico"];
    $valor_2 =  $row["valor_2"];
    $valor_5 =  $row["valor_5"];
    $valor_11 =  $row["valor_11"];
    $valor_15 =  $row["valor_15"];
    $valor_45 =  $row["valor_45"];
    $valor_h15_aluminio =  $row["valor_h15_aluminio"];
    $valor_h15_fierro =  $row["valor_h15_fierro"];
    $valor_5_catalitico =  $row["valor_5_catalitico"];
    $valor_11_catalitico =  $row["valor_11_catalitico"];
    $valor_15_catalitico =  $row["valor_15_catalitico"];
    $valor_45_catalitico =  $row["valor_45_catalitico"];
    $impuestos =  $row["impuestos"];
    $descuentos =  $row["descuentos"];
  }
  // ************************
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
            <h6><i class="fa-solid fa-file-invoice-dollar"></i> Factura compras
            </h6>
          </div>
          <div class="card-body">
            <form name="datos" method="POST" action="factura_compra.php" class="was-validated">
              <input type="hidden" name="id" value="<?php echo $id; ?>">
              <input type="hidden" name="graba" value="<?php echo 1; ?>">
              <input type="hidden" name="pagina_activa" value="<?php echo $pagina_activa;?>"> 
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
                Nuevo registro
              </button>
              <div class="collapse <? if ($edita == 1) { ?>show<? } ?>" id="collapseExample">
                <div class="card card-body">
                  <div class="form-group">

                    <label for="nombre">Marca :</label>
                    <br>
                    <select class="custom-select mr-sm-2 w-25" id="inlineFormCustomSelect" name="id_marca" required>
                      <option value="">seleccione...</option>
                      <?
                      $consu = "SELECT id_marca,nombre FROM marca where activo = 1;";
                      $resu = mysqli_query($link, $consu);
                      while ($row = mysqli_fetch_array($resu)) {
                        $id_marca_ = $row['id_marca'];
                        $nombre_ = $row['nombre'];
                      ?>
                        <option <? if ($id_marca == $id_marca_) { ?>selected<? } ?> value=<? echo $id_marca_; ?>> <? echo $nombre_; ?></option>;
                      <?
                      }
                      ?>
                    </select>
                    <br>

                    <label for="nombre" class="mt-3">Fecha Factura</label>
                    <input type="date" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="fecha_documento" value="<?php echo $fecha_documento ?>" maxlength="50" required>

                    <label for="nombre" class="mt-3">Numero Factura</label>
                    <input type="number" min="0" step="1" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="numero_documento" value="<?php echo $numero_documento ?>" required>

                    <label for="nombre" class="mt-3">Fecha Ingreso Bodega</label>
                    <input type="date" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="fecha_ingreso" value="<?php echo $fecha_hora[0] ?>" maxlength="50" required>

                    <label for="nombre" class="mt-3">Hora Ingreso Bodega</label>
                    <input type="time" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="hora_ingreso" value="<?php echo $fecha_hora[1] ?>" maxlength="50" required>


                    <label for="exampleFormControlTextarea1" class="mt-3">Observaciones</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="observaciones" value="<?php echo $observaciones ?>"></textarea>

                    <hr>
                    <p class="mt-2 mb-2 text-center">DESGLOSE DE LA COMPRA</p>
                    <hr>

                    <div class="container">



                      <div class="container">
                        <div class="row">

                          <tr>

                            <div class="col-md-3 col-sm-12">
                              <th scope=>Cantidad</th>
                            </div>
                            <div class="col-md-3 col-sm-12">
                              <th scope=>Precio Unitario</th>
                            </div>

                            <div class="col-md-3 col-sm-12">
                              <th class="" scope=>Cantidad</th>
                            </div>
                            <div class="col-md-3 col-sm-12">
                              <th class="" scope=>Precio Unitario</th>
                            </div>
                        </div>
                        </tr>
                      </div>

                      <tr>
                        <div class="row">

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">2K</span>
                                </div>
                                <input type="number" class="form-control mt-2" min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_2" value="<?php echo $cantidad_2 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>
                                <input type="number" class="form-control mt-2" min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_2" value="<?php echo $valor_2 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>



                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">5K</span>
                                </div>
                                <input type="number" class="form-control mt-2" min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_5" value="<?php echo $cantidad_5 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>
                                <input type="number" class="form-control mt-2" min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_5" value="<?php echo $valor_5 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                        </div>

                        <div class="row">

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">11K</span>
                                </div>
                                <input type="number" class="form-control mt-2   " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_11" value="<?php echo $cantidad_11 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_11" value="<?php echo $valor_11 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>


                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">15K</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_15" value="<?php echo $cantidad_15 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_15" value="<?php echo $valor_15 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                        </div>

                        <div class="row">

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">45K</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_45" value="<?php echo $cantidad_45 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>

                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_45" value="<?php echo $valor_45 ?>" maxlength="50">
                              </div>
                            </td>
                          </div>



                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">15HA</span>
                                </div>
                                <input type="number" class="form-control mt-2   " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_h15_aluminio" value="<?php echo $cantidad_h15_aluminio ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>

                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_h15_aluminio" value="<?php echo $valor_h15_aluminio ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                        </div>

                        <div class="row">

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">15HF</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_h15_fierro" value="<?php echo $cantidad_h15_fierro ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>

                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_h15_fierro" value="<?php echo $valor_h15_fierro ?>" maxlength="50">
                              </div>
                            </td>
                          </div>


                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">5KC</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_5_catalitico" value="<?php echo $cantidad_5_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_5_catalitico" value="<?php echo $valor_5_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                        </div>

                        <div class="row">

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">11KC</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_11_catalitico" value="<?php echo $cantidad_11_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>

                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_11_catalitico" value="<?php echo $valor_11_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">15KC</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_15_catalitico" value="<?php echo $cantidad_15_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>

                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_15_catalitico" value="<?php echo $valor_15_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                        </div>

                        <div class="row">

                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">45KC</span>
                                </div>
                                <input type="number" class="form-control mt-2  " min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="cantidad_45_catalitico" value="<?php echo $cantidad_45_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                          <div class="col-md-3 col-sm-12">
                            <td>
                              <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                  <span class="input-group-text mt-2">$</span>
                                </div>
                                <input type="number" class="form-control mt-2" min="0" step="1" aria-label="Small" id="comision_2" aria-describedby="inputGroup-sizing-sm" name="valor_45_catalitico" value="<?php echo $valor_45_catalitico ?>" maxlength="50">
                              </div>
                            </td>
                          </div>
                        </div>

                      </tr>

                    </div>

                    <hr>
                    <label for="nombre" class="mt-3">Impuestos</label>
                    <input type="number" min="0" step="1" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="impuestos" value="<?php echo $impuestos ?>" maxlength="50">

                    <label for="nombre" class="mt-3">Descuentos</label>
                    <input type="number" min="0" step="1" class="form-control w-25" id="nombre" aria-describedby="texto_nombre" name="descuentos" value="<?php echo $descuentos ?>" maxlength="50">


                  </div>
                  <button type="submit" class="btn btn-primary mb-3">Grabar</button>
                </div>
              </div>
          </div>
          </form>
          <hr>
          <table class="table table-hover mt-1">
            <thead class="thead-light">
              <tr>
                <th scope="col" class="text-center">
                  <span class="d-none d-md-block"><small>Edit</small></span>
                  <span class="d-block d-md-none"><small>Edit</small></span>
                </th>
                <th scope="col" class="text-center"><small>Anular</small></th>
                <th scope="col"><small>Marca</small></th>
                <th scope="col"><small>Fecha</small></th>
                <th scope="col"><small>N.</small></th>
                <th scope="col"><small>Fecha Ingreso</small></th>
                <th scope="col"><small>2K</small></th>
                <th scope="col"><small>5K</small></th>
                <th scope="col"><small>11K</small></th>
                <th scope="col"><small>15K</small></th>
                <th scope="col"><small>45K</small></th>
                <th scope="col"><small>15HA</small></th>
                <th scope="col"><small>15HF</small></th>
                <th scope="col"><small>5KC</small></th>
                <th scope="col"><small>11KC</small></th>
                <th scope="col"><small>15KC</small></th>
                <th scope="col"><small>45KC</small></th>
                <th scope="col"><small>Total</small></th>


            </thead>
            <tbody>
              <?
              $query = "SELECT  count(id_factura_compra) as total FROM factura_compra ";
              $result=mysqli_query($link,$query);
              if ($row = mysqli_fetch_assoc($result))
              {
                $total_registros=$row["total"];
              }

              // **********
              // NUMERO DE REGISTROS POR PAGINA
              $numero_registros=2;
              // **********

              if (trim($pagina_activa)==""){$pagina_activa=1;}
              $registro_inicio=($pagina_activa*$numero_registros)-$numero_registros;
              $total_paginas=ceil($total_registros/$numero_registros);
              if ($total_paginas<1){$total_paginas=1;}

              $numero_linea=$registro_inicio;
              $query = "SELECT  f.id_factura_compra ,m.nombre,  f.id_marca ,  f.fecha_hora_ingreso ,  f.fecha_documento ,  f.activo ,  f.numero_documento ,  f.observaciones ,  f.cantidad_2 ,  f.cantidad_5 ,  f.cantidad_5_catalitico ,  f.cantidad_11 ,  f.cantidad_11_catalitico ,  f.cantidad_15 ,  f.cantidad_15_catalitico ,  f.cantidad_45 ,  f.cantidad_45_catalitico ,  f.cantidad_h15_aluminio ,  f.cantidad_h15_fierro ,  f.valor_2 ,  f.valor_5 ,  f.valor_5_catalitico ,  f.valor_11 ,  f.valor_11_catalitico ,  f.valor_15 ,  f.valor_15_catalitico ,  f.valor_45 ,  f.valor_45_catalitico ,  f.valor_h15_aluminio ,  f.valor_h15_fierro ,  f.impuestos ,  f.descuentos  FROM factura_compra f INNER JOIN marca m ON f.id_marca = m.id_marca  ORDER BY f.activo desc, fecha_documento LIMIT $registro_inicio,$numero_registros ";
              $result = mysqli_query($link, $query);

              while ($row = mysqli_fetch_assoc($result)) {
                $id_ = $row["id_factura_compra"];
                $fecha_documento_ = $row["fecha_documento"];
                $nombre_ = $row["nombre"];
                $activo_ = $row["activo"];
                $fecha_hora_ingreso_ = $row["fecha_hora_ingreso"];
                $numero_documento_ = $row["numero_documento"];
                $cantidad_2_ = $row["cantidad_2"];
                $cantidad_5_ = $row["cantidad_5"];
                $cantidad_11_ = $row["cantidad_11"];
                $cantidad_15_ = $row["cantidad_15"];
                $cantidad_45_ = $row["cantidad_45"];
                $cantidad_h15_aluminio_ = $row["cantidad_h15_aluminio"];
                $cantidad_h15_fierro_ = $row["cantidad_h15_fierro"];
                $cantidad_5_catalitico_ = $row["cantidad_5_catalitico"];
                $cantidad_11_catalitico_ = $row["cantidad_11_catalitico"];
                $cantidad_15_catalitico_ = $row["cantidad_15_catalitico"];
                $cantidad_45_catalitico_ = $row["cantidad_45_catalitico"];

                $numero_linea += 1;

              ?>
                <? if ($activo_ == 1) { ?><tr> <? } else { ?>
                  <tr class="table-danger"> <? } ?>

                  <td class="text-center">
                    <button <?if($activo_ == 0){?> disabled <?}?> type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='factura_compra.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>&pagina_activa=<?php echo $pagina_activa?>';"><span class="d-block"><i class="far fa-edit" style="color:white;"></i></span></button>
                  </td>
                  <td class="text-center">
                    <? if ($activo_ == 0) { ?>

                 
                    <!-- Button modal REGISTRO -->
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal1<?php echo $id_ ?>"><span class="d-block">
                       <i class="far fa-times-circle" style="color:white;"></i></span>
                    </button>
                    <!-- Modal desactivar -->
                    <div class="modal fade" id="Modal1<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="ModalLabel">Activar Factura</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body" id="modal-body">
                            Esta seguro que desea activar esta factura
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success" onclick="javascript:window.location.href='factura_compra.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>&pagina_activa=<?php echo $pagina_activa?>';">Activar <i class="far fa-check-circle" style="color:white;"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Fin Modal -->
                  </td>

                <? } else if ($activo_ == 1) { ?>

                 
                    <!-- Button modal REGISTRO -->
                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Modal2<?php echo $id_ ?>"><span class="d-block">
                       <i class="far fa-check-circle" style="color:white;"></i></span>
                    </button>
                    <!-- Modal activar -->
                    <div class="modal fade" id="Modal2<?php echo $id_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="ModalLabel">Anular Factura</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body" id="modal-body">
                            Esta seguro que desea anular esta factura?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='factura_compra.php?id=<? echo $id_ ?>&desactivar=<?php echo 1 ?>&pagina_activa=<?php echo $pagina_activa?>';">Desactivar <i class="far fa-times-circle" style="color:white;"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Fin Modal -->
                  </td>
                <? } ?>
                <!-- Fin Modal -->
                </td>
                <td><small><?php echo $nombre_ ?></small> </td>
                <td><small><?php echo $fecha_documento_  ?></small></td>
                <td><small><?php echo $numero_documento_ ?></small></td>
                <td><small><?php echo $fecha_hora_ingreso_ ?></small></td>
                <td><small><?php echo number_format($cantidad_2_) ?></small></td>
                <td><small><?php echo number_format($cantidad_5_) ?></small></td>
                <td><small><?php echo number_format($cantidad_11_) ?></small></td>
                <td><small><?php echo number_format($cantidad_15_) ?></small></td>
                <td><small><?php echo number_format($cantidad_45_) ?></small></td>
                <td><small><?php echo number_format($cantidad_h15_aluminio_) ?></small></td>
                <td><small><?php echo number_format($cantidad_h15_fierro_) ?></small> </td>
                <td><small><?php echo number_format($cantidad_5_catalitico_) ?></small> </td>
                <td><small><?php echo number_format($cantidad_11_catalitico_) ?></small> </td>
                <td><small><?php echo number_format($cantidad_15_catalitico_) ?></small> </td>
                <td><small><?php echo number_format($cantidad_45_catalitico_) ?></small> </td>
                <td><small>0</small> </td>

                  </tr>
                <?
              }
                ?>
            </tbody>
          </table>

          <?if ($numero_linea>0){?>
            <!-- PAGINACION -->
            <nav aria-label="Paginacion">
              <ul class="pagination justify-content-end">
                <?if ($pagina_activa==1){?>
                  <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
                <?}else{?>
                  <li class="page-item"><a class="page-link" href="factura_compra.php?i=<?echo $identificador?>&u=<?echo $usuario?>&p=<?echo $p?>&id=<?echo $id_?>&pagina_activa=<?php echo $pagina_activa-1?>&nombre_busca=<?php echo $nombre_busca?>&id_categoria_busca=<?php echo $id_categoria_busca?>&id_formato_busca=<?php echo $id_formato_busca?>">Anterior</a></li>
                <?}?>
                <?
                $pagina_inicial=$pagina_activa-3;if ($pagina_inicial<1){$pagina_inicial=1;}
                $pagina_final=$pagina_activa+2;if ($pagina_final>$total_paginas){$pagina_final=$total_paginas;}
                ?>
                <?if ($pagina_inicial>2){?>
                  <li class="page-item"><a class="page-link" href="factura_compra.php?i=<?echo $identificador?>&u=<?echo $usuario?>&p=<?echo $p?>&id=<?echo $id_?>&pagina_activa=<?php echo 1?>&nombre_busca=<?php echo $nombre_busca?>&id_categoria_busca=<?php echo $id_categoria_busca?>&id_formato_busca=<?php echo $id_formato_busca?>">1</a></li>
                  <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                <?}?>
                <?for ($i = 1; $i <= $total_paginas; $i++) {?>
                  <?if ($i>=$pagina_inicial && $i<=$pagina_final){?>
                    <?if ($i==$pagina_activa){?>
                      <li class="page-item active"><a class="page-link" href="#paginacion"><?php echo $i?></a></li>
                    <?}else{?>
                      <li class="page-item"><a class="page-link" href="factura_compra.php?i=<?echo $identificador?>&u=<?echo $usuario?>&p=<?echo $p?>&id=<?echo $id_?>&pagina_activa=<?php echo $i?>&nombre_busca=<?php echo $nombre_busca?>&id_categoria_busca=<?php echo $id_categoria_busca?>&id_formato_busca=<?php echo $id_formato_busca?>"><?php echo $i?></a></li>
                    <?}?>
                  <?}?>
                <?}?>
                <?if ($total_paginas>$pagina_final){?>
                  <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                  <li class="page-item"><a class="page-link" href="factura_compra.php?i=<?echo $identificador?>&u=<?echo $usuario?>&p=<?echo $p?>&id=<?echo $id_?>&pagina_activa=<?php echo $total_paginas?>&nombre_busca=<?php echo $nombre_busca?>&id_categoria_busca=<?php echo $id_categoria_busca?>&id_formato_busca=<?php echo $id_formato_busca?>"><?php echo $total_paginas?></a></li>
                <?}?>
                <?if ($total_paginas==$pagina_activa){?>
                  <li class="page-item disabled"><a class="page-link" href="#">Siguiente</a></li>
                <?}else{?>
                  <li class="page-item"><a class="page-link" href="factura_compra.php?i=<?echo $identificador?>&u=<?echo $usuario?>&p=<?echo $p?>&id=<?echo $id_?>&pagina_activa=<?php echo $pagina_activa+1?>&nombre_busca=<?php echo $nombre_busca?>&id_categoria_busca=<?php echo $id_categoria_busca?>&id_formato_busca=<?php echo $id_formato_busca?>">Siguiente</a></li>
                <?}?>
              </ul>
            </nav>
            <a name="paginacion"></a>
            <!-- FIN PAGINACION -->
          <?}?>
          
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