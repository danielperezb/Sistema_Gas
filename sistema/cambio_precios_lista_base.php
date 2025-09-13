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



  function operar($tipo_movimiento, $pesos_kilo, $valor, $operador)
  {
    if ($tipo_movimiento == "+") {
      $resultado = ($pesos_kilo * $operador) + $valor;
    } else if ($tipo_movimiento == "-") {
      $resultado = $valor - ($pesos_kilo * $operador);
    }
    return $resultado;
  }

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

  // ************************************************************************
  // CONTROL DE ACCESO
  // ************************************************************************
  // ************************************************************************

  //  GRABA REGISTRO
  // ************************************************************************
  if ($graba == 1) {


    $tipo_movimiento_2 = $_POST["tipo_movimiento_2"];
    $tipo_movimiento_5 = $_POST["tipo_movimiento_5"];
    $tipo_movimiento_11 = $_POST["tipo_movimiento_11"];
    $tipo_movimiento_15 = $_POST["tipo_movimiento_15"];
    $tipo_movimiento_45 = $_POST["tipo_movimiento_45"];
    $tipo_movimiento_h15_aluminio = $_POST["tipo_movimiento_h15_aluminio"];
    $tipo_movimiento_h15_fierro = $_POST["tipo_movimiento_h15_fierro"];
    $tipo_movimiento_5_catalitico  = $_POST["tipo_movimiento_5_catalitico"];
    $tipo_movimiento_11_catalitico  = $_POST["tipo_movimiento_11_catalitico"];
    $tipo_movimiento_15_catalitico  = $_POST["tipo_movimiento_15_catalitico"];
    $tipo_movimiento_45_catalitico  = $_POST["tipo_movimiento_45_catalitico"];

    $pesos_kilo_2 = $_POST["pesos_kilo_2"];
    $pesos_kilo_5 = $_POST["pesos_kilo_5"];
    $pesos_kilo_11 = $_POST["pesos_kilo_11"];
    $pesos_kilo_15 = $_POST["pesos_kilo_15"];
    $pesos_kilo_45 = $_POST["pesos_kilo_45"];
    $pesos_kilo_h15_aluminio = $_POST["pesos_kilo_h15_aluminio"];
    $pesos_kilo_h15_fierro = $_POST["pesos_kilo_h15_fierro"];
    $pesos_kilo_5_catalitico = $_POST["pesos_kilo_5_catalitico"];
    $pesos_kilo_11_catalitico = $_POST["pesos_kilo_11_catalitico"];
    $pesos_kilo_15_catalitico = $_POST["pesos_kilo_15_catalitico"];
    $pesos_kilo_45_catalitico = $_POST["pesos_kilo_45_catalitico"];

    $query = "SELECT  valor_2 ,  valor_5 ,  valor_5_catalitico ,  valor_11 ,  valor_11_catalitico ,  valor_15 ,  valor_15_catalitico ,  valor_45 ,  valor_45_catalitico ,  valor_h15_aluminio ,  valor_h15_fierro  FROM  precio_cilindros  WHERE precio_base = 1";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $valor_2_b = $row["valor_2"];
    $valor_5_b = $row["valor_5"];
    $valor_11_b = $row["valor_11"];
    $valor_15_b = $row["valor_15"];
    $valor_45_b = $row["valor_45"];
    $valor_h15_aluminio_b = $row["valor_h15_aluminio"];
    $valor_h15_fierro_b = $row["valor_h15_fierro"];
    $valor_5_catalitico_b = $row["valor_5_catalitico"];
    $valor_11_catalitico_b = $row["valor_11_catalitico"];
    $valor_15_catalitico_b = $row["valor_15_catalitico"];
    $valor_45_catalitico_b = $row["valor_45_catalitico"];
  }

    $resultado2k = operar($tipo_movimiento_2, $pesos_kilo_2, $valor_2_b, 2);
    $resultado5k = operar($tipo_movimiento_5, $pesos_kilo_5, $valor_5_b, 5);
    $resultado11k = operar($tipo_movimiento_11, $pesos_kilo_11, $valor_11_b, 11);
    $resultado15k = operar($tipo_movimiento_15, $pesos_kilo_15, $valor_15_b, 15);
    $resultado45k = operar($tipo_movimiento_45, $pesos_kilo_45, $valor_45_b, 45);
    $resultadoh15A = operar($tipo_movimiento_h15_aluminio, $pesos_kilo_h15_aluminio, $valor_h15_aluminio_b, 15);
    $resultadoh15F = operar($tipo_movimiento_h15_fierro, $pesos_kilo_h15_fierro, $valor_h15_fierro_b, 15);
    $resultado5kc = operar($tipo_movimiento_5_catalitico, $pesos_kilo_5_catalitico, $valor_5_catalitico_b, 5);
    $resultado11kc = operar($tipo_movimiento_11_catalitico, $pesos_kilo_11_catalitico, $valor_11_catalitico_b, 11);
    $resultado15kc = operar($tipo_movimiento_15_catalitico, $pesos_kilo_15_catalitico, $valor_15_catalitico_b, 15);
    $resultado45kc = operar($tipo_movimiento_45_catalitico, $pesos_kilo_45_catalitico, $valor_45_catalitico_b, 45);
    


    $query = "UPDATE `lista_precios` SET `tipo_movimiento_2`='$tipo_movimiento_2' ,`pesos_kilo_2`= $pesos_kilo_2,`tipo_movimiento_5`='$tipo_movimiento_5',`pesos_kilo_5`= $pesos_kilo_5,`tipo_movimiento_11`='$tipo_movimiento_11',`pesos_kilo_11`= $pesos_kilo_11,`tipo_movimiento_15`='$tipo_movimiento_15',`pesos_kilo_15`= $pesos_kilo_15,`tipo_movimiento_45`='$tipo_movimiento_45',`pesos_kilo_45`= $pesos_kilo_45,`tipo_movimiento_h15_aluminio`='$tipo_movimiento_h15_aluminio',`pesos_kilo_h15_aluminio`=$pesos_kilo_h15_aluminio,`tipo_movimiento_h15_fierro`='$tipo_movimiento_h15_fierro',`pesos_kilo_h15_fierro`=$pesos_kilo_h15_fierro,`tipo_movimiento_5_catalitico`='$tipo_movimiento_5_catalitico',`pesos_kilo_5_catalitico`=$pesos_kilo_5_catalitico ,`tipo_movimiento_11_catalitico`='$tipo_movimiento_11_catalitico',`pesos_kilo_11_catalitico`=$pesos_kilo_11_catalitico ,`tipo_movimiento_15_catalitico`='$tipo_movimiento_15_catalitico',`pesos_kilo_15_catalitico`=$pesos_kilo_15_catalitico ,`tipo_movimiento_45_catalitico`='$tipo_movimiento_45_catalitico',`pesos_kilo_45_catalitico`=$pesos_kilo_45_catalitico  WHERE id_lista_precios = $id";

    $result = mysqli_query($link, $query);

    $query = "UPDATE `precio_cilindros` SET `valor_2`= $resultado2k,`valor_5`= $resultado5k,`valor_5_catalitico`=$resultado5kc,`valor_11`= $resultado11k,`valor_11_catalitico`=$resultado11kc,`valor_15`= $resultado15k,`valor_15_catalitico`=$resultado15kc,`valor_45`= $resultado45k,`valor_45_catalitico`=$resultado45kc,`valor_h15_aluminio`=$resultadoh15A,`valor_h15_fierro`=$resultadoh15F  WHERE id_lista_precios = $id";
    $result = mysqli_query($link, $query);
  
  
    $tipo_movimiento_2 = "";
    $tipo_movimiento_5 = "";
    $tipo_movimiento_11 = "";
    $tipo_movimiento_15 = "";
    $tipo_movimiento_45 = "";
    $tipo_movimiento_h15_aluminio = "";
    $tipo_movimiento_h15_fierro = "";
    $tipo_movimiento_5_catalitico  = "";;
    $tipo_movimiento_11_catalitico  = "";
    $tipo_movimiento_15_catalitico  = "";
    $tipo_movimiento_45_catalitico  = "";

    $pesos_kilo_2 = "";
    $pesos_kilo_5 = "";
    $pesos_kilo_11 = "";
    $pesos_kilo_15 = "";
    $pesos_kilo_45 = "";
    $pesos_kilo_h15_aluminio = "";
    $pesos_kilo_h15_fierro = "";
    $pesos_kilo_5_catalitico = "";
    $pesos_kilo_11_catalitico = "";
    $pesos_kilo_15_catalitico = "";
    $pesos_kilo_45_catalitico = "";

    $valor_2_b = "";
    $valor_5_b = "";
    $valor_11_b = "";
    $valor_15_b = "";
    $valor_45_b = "";
    $valor_h15_aluminio_b = "";
    $valor_h15_fierro_b = "";
    $valor_5_catalitico_b = "";
    $valor_11_catalitico_b = "";
    $valor_15_catalitico_b = "";
    $valor_45_catalitico_b = "";

    $resultado2k = "";
    $resultado5k = "";
    $resultado11k = "";
    $resultado15k = "";
    $resultado45k = "";
    $resultadoh15A = "";
    $resultadoh15F = "";
    $resultado5kc = "";
    $resultado11kc = "";
    $resultado15kc = "";
    $resultado45kc = "";

  }
  // ************************************************************************


  // ************************************************************************
  //  RECUPERA DATOS SEGUN ID
  // ************************************************************************

  $query = "SELECT  id_lista_precios ,  nombre ,  tipo_movimiento_2 ,  pesos_kilo_2 ,  tipo_movimiento_5 ,  pesos_kilo_5 ,  tipo_movimiento_11 ,  pesos_kilo_11 ,  tipo_movimiento_15 ,  pesos_kilo_15 ,  tipo_movimiento_45 ,  pesos_kilo_45 ,  tipo_movimiento_h15_aluminio ,  pesos_kilo_h15_aluminio ,  tipo_movimiento_h15_fierro ,  pesos_kilo_h15_fierro ,  tipo_movimiento_5_catalitico ,  pesos_kilo_5_catalitico ,  tipo_movimiento_11_catalitico ,  pesos_kilo_11_catalitico ,  tipo_movimiento_15_catalitico ,  pesos_kilo_15_catalitico ,  tipo_movimiento_45_catalitico ,  pesos_kilo_45_catalitico  FROM  lista_precios  where id_lista_precios='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $id = $row["id_lista_precios"];
    $nombre = $row["nombre"];
    $pesos_kilo_2 = $row["pesos_kilo_2"];
    $pesos_kilo_5 = $row["pesos_kilo_5"];
    $pesos_kilo_11 = $row["pesos_kilo_11"];
    $pesos_kilo_15 = $row["pesos_kilo_15"];
    $pesos_kilo_45 = $row["pesos_kilo_45"];
    $pesos_kilo_h15_aluminio = $row["pesos_kilo_h15_aluminio"];
    $pesos_kilo_h15_fierro = $row["pesos_kilo_h15_fierro"];
    $pesos_kilo_5_catalitico = $row["pesos_kilo_5_catalitico"];
    $pesos_kilo_11_catalitico = $row["pesos_kilo_11_catalitico"];
    $pesos_kilo_15_catalitico = $row["pesos_kilo_15_catalitico"];
    $pesos_kilo_45_catalitico = $row["pesos_kilo_45_catalitico"];

    $tipo_movimiento_2  = $row["tipo_movimiento_2"];
    $tipo_movimiento_5 = $row["tipo_movimiento_5"];
    $tipo_movimiento_11 = $row["tipo_movimiento_2"];
    $tipo_movimiento_15 = $row["tipo_movimiento_15"];
    $tipo_movimiento_45 = $row["tipo_movimiento_45"];
    $tipo_movimiento_h15_aluminio = $row["tipo_movimiento_h15_aluminio"];
    $tipo_movimiento_h15_fierro = $row["tipo_movimiento_h15_fierro"];
    $tipo_movimiento_5_catalitico = $row["tipo_movimiento_5_catalitico"];
    $tipo_movimiento_11_catalitico = $row["tipo_movimiento_11_catalitico"];
    $tipo_movimiento_15_catalitico = $row["tipo_movimiento_15_catalitico"];
    $tipo_movimiento_45_catalitico = $row["tipo_movimiento_45_catalitico"];
  }

  $query = "SELECT  valor_2 ,  valor_5 ,  valor_5_catalitico ,  valor_11 ,  valor_11_catalitico ,  valor_15 ,  valor_15_catalitico ,  valor_45 ,  valor_45_catalitico ,  valor_h15_aluminio ,  valor_h15_fierro  FROM  precio_cilindros where id_lista_precios='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $valor_2 = $row["valor_2"];
    $valor_5 = $row["valor_5"];
    $valor_11 = $row["valor_11"];
    $valor_15 = $row["valor_15"];
    $valor_45 = $row["valor_45"];
    $valor_h15_aluminio = $row["valor_h15_aluminio"];
    $valor_h15_fierro = $row["valor_h15_fierro"];
    $valor_5_catalitico = $row["valor_5_catalitico"];
    $valor_11_catalitico = $row["valor_11_catalitico"];
    $valor_15_catalitico = $row["valor_15_catalitico"];
    $valor_45_catalitico = $row["valor_45_catalitico"];
  }


  $query = "SELECT  valor_2 ,  valor_5 ,  valor_5_catalitico ,  valor_11 ,  valor_11_catalitico ,  valor_15 ,  valor_15_catalitico ,  valor_45 ,  valor_45_catalitico ,  valor_h15_aluminio ,  valor_h15_fierro  FROM  precio_cilindros  WHERE precio_base = 1";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $valor_2_b = $row["valor_2"];
    $valor_5_b = $row["valor_5"];
    $valor_11_b = $row["valor_11"];
    $valor_15_b = $row["valor_15"];
    $valor_45_b = $row["valor_45"];
    $valor_h15_aluminio_b = $row["valor_h15_aluminio"];
    $valor_h15_fierro_b = $row["valor_h15_fierro"];
    $valor_5_catalitico_b = $row["valor_5_catalitico"];
    $valor_11_catalitico_b = $row["valor_11_catalitico"];
    $valor_15_catalitico_b = $row["valor_15_catalitico"];
    $valor_45_catalitico_b = $row["valor_45_catalitico"];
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
            <h6><i class="fa-solid fa-file-invoice-dollar"></i> Cambio Precios Lista Base
            </h6>
          </div>
          <div class="card-body">
            <form name="datos" method="POST" action="cambio_precios_lista_base.php" class="was-validated">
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

              <div class="collapse <? if ($edita == 1) { ?>show<? } ?>" id="collapseExample">
                <div class="card card-body">
                  <div class="form-group">

                    <label for="nombre">Lista de precios :</label>
                    <br>


                    <input type="text" class="form-control w-50" id="exampleInputEmail1" value="<? echo $nombre; ?>" disabled>


                    <hr>

                    <table summary="" width="100%" height="100%" style="border-spacing: 30px;" class="table table-hover mt-1">


                      <tr>
                        <td>
                        </td>

                        <td>
                          <b>Precio Base</b>
                        </td>

                        <td colspan="2">
                        </td>

                        <td>
                          <b>Precio Final</b>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO DE 2 KILOS :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_2_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_2" value="+" <?php if ($tipo_movimiento_2 == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_2" value="-" <?php if ($tipo_movimiento_2 == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_2" value="<?php echo $pesos_kilo_2 ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_2) ?> </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO DE 5 KILOS :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_5_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_5" value="+" <?php if ($tipo_movimiento_5 == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_5" value="-" <?php if ($tipo_movimiento_5 == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_5" value="<?php echo $pesos_kilo_5 ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_5) ?> </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO DE 11 KILOS :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_11_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_11" value="+" <?php if ($tipo_movimiento_11 == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_11" value="-" <?php if ($tipo_movimiento_11 == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_11" value="<?php echo $pesos_kilo_11 ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_11) ?> </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO DE 15 KILOS :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_15_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_15" value="+" <?php if ($tipo_movimiento_15 == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_15" value="-" <?php if ($tipo_movimiento_15 == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1"  name="pesos_kilo_15" value="<?php echo $pesos_kilo_15 ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_15) ?> </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO DE 45 KILOS :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_45_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_45" value="+" <?php if ($tipo_movimiento_45 == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_45" value="-" <?php if ($tipo_movimiento_45 == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number"min="0" max="999" step="1" name="pesos_kilo_45" value="<?php echo $pesos_kilo_45 ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_45) ?> </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO H15 ALUMINIO :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_h15_aluminio_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_h15_aluminio" value="+" <?php if ($tipo_movimiento_h15_aluminio == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_h15_aluminio" value="-" <?php if ($tipo_movimiento_h15_aluminio == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_h15_aluminio" value="<?php echo $pesos_kilo_h15_aluminio ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_h15_aluminio) ?> </td>
                      </tr>
                      <tr>
                        <td>
                          <b>CILINDRO H15 FIERRO :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_h15_fierro_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_h15_fierro" value="+" <?php if ($tipo_movimiento_h15_fierro == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_h15_fierro" value="-" <?php if ($tipo_movimiento_h15_fierro == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_h15_fierro" value="<?php echo $pesos_kilo_h15_fierro ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_h15_fierro) ?> </td>
                      </tr>
                      <tr>
                        <td style="color: #336633;">
                          <b>CILINDRO DE 5 KILOS CATALITICO :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_5_catalitico_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_5_catalitico" value="+" <?php if ($tipo_movimiento_5_catalitico == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_5_catalitico" value="-" <?php if ($tipo_movimiento_5_catalitico == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_5_catalitico" value="<?php echo $pesos_kilo_5_catalitico ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_5_catalitico) ?> </td>
                      </tr>
                      <tr>
                        <td style="color: #336633;">
                          <b>CILINDRO DE 11 KILOS CATALITICO :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_11_catalitico_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_11_catalitico" value="+" <?php if ($tipo_movimiento_11_catalitico == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_11_catalitico" value="-" <?php if ($tipo_movimiento_11_catalitico == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_11_catalitico" value="<?php echo $pesos_kilo_11_catalitico ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_11_catalitico) ?> </td>
                      </tr>
                      <tr>
                        <td style="color: #336633;">
                          <b>CILINDRO DE 15 KILOS CATALITICO :</b>
                        </td>
                        <td>
                          $ <?php echo number_format($valor_15_catalitico_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_15_catalitico" value="+" <?php if ($tipo_movimiento_15_catalitico == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_15_catalitico" value="-" <?php if ($tipo_movimiento_15_catalitico == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_15_catalitico" value="<?php echo $pesos_kilo_15_catalitico ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_15_catalitico) ?> </td>
                      </tr>
                      <tr>
                        <td style="color: #336633;">
                          <b>CILINDRO DE 45 KILOS CATALITICO :</b>
                        </td>
                        <td>
                          $ <?php echo  number_format($valor_45_catalitico_b) ?> </td>
                        <td>
                          <input type="radio" name="tipo_movimiento_45_catalitico" value="+" <?php if ($tipo_movimiento_45_catalitico == "+") { ?>checked="" <? } ?>> Sube
                          <input type="radio" name="tipo_movimiento_45_catalitico" value="-" <?php if ($tipo_movimiento_45_catalitico == "-") { ?>checked="" <? } ?>> Baja
                        </td>
                        <td>
                          Pesos x Kilo <input type="number" min="0" max="999" step="1" name="pesos_kilo_45_catalitico" value="<?php echo $pesos_kilo_45_catalitico ?>" size="2" maxlength="3">
                        </td>
                        <td>
                          $ <?php echo number_format($valor_45_catalitico) ?> </td>
                      </tr>

                    </table>

                  </div>
                  <button type="submit" class="btn btn-primary mb-3">Actualizar</button>
                </div>
              </div>
            </form>
            <hr>
            <table class="table table-hover mt-1">
              <thead class="thead-light">
                <tr>
                  <th scope="col center"><small>Edit</small></th>
                  <th scope="col"><small>Canal Ventas</small></th>
                  <th scope="col"><small>2K</small></th>

                  <th scope="col"><small>5K</small></th>

                  <th scope="col"><small>11K</small></th>

                  <th scope="col"><small>15K</small></th>

                  <th scope="col"><small>45K</small></th>

                  <th scope="col"><small>H15A</small></th>

                  <th scope="col"><small>H15F</small></th>

                  <th scope="col"><small>5KC</small></th>

                  <th scope="col"><small>11KC</small></th>

                  <th scope="col"><small>15KC</small></th>

                  <th scope="col"><small>45KC</small></th>


              </thead>
              <tbody>
                <?

                $numero_linea = 0;
                $query = "SELECT a.id_lista_precios, a.nombre , a.tipo_movimiento_2 ,  a.pesos_kilo_2 ,  a.tipo_movimiento_5 ,  a.pesos_kilo_5 ,  a.tipo_movimiento_11 ,  a.pesos_kilo_11 ,  a.tipo_movimiento_15 ,  a.pesos_kilo_15 ,  a.tipo_movimiento_45 ,  a.pesos_kilo_45 , a.tipo_movimiento_h15_aluminio , a.pesos_kilo_h15_aluminio , a.tipo_movimiento_h15_fierro ,  a.pesos_kilo_h15_fierro ,  a.tipo_movimiento_5_catalitico ,  a.pesos_kilo_5_catalitico ,  a.tipo_movimiento_11_catalitico , a.pesos_kilo_11_catalitico , a.tipo_movimiento_15_catalitico , a.pesos_kilo_15_catalitico ,  a.tipo_movimiento_45_catalitico , a.pesos_kilo_45_catalitico  FROM  lista_precios a,precio_cilindros b where a.id_lista_precios = b.id_lista_precios and b.precio_base = 0 ";
                $result = mysqli_query($link, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  $id_ = $row["id_lista_precios"];
                  $nombre_ = $row["nombre"];
                  $activo_ = $row["activo"];
                  $pesos_kilo_2_ = $row["pesos_kilo_2"];
                  $tipo_movimiento_2_ = $row["tipo_movimiento_2"];
                  $pesos_kilo_5_ = $row["pesos_kilo_5"];
                  $tipo_movimiento_5_ = $row["tipo_movimiento_5"];
                  $pesos_kilo_11_ = $row["pesos_kilo_11"];
                  $tipo_movimiento_11_ = $row["tipo_movimiento_11"];
                  $pesos_kilo_15_ = $row["pesos_kilo_15"];
                  $tipo_movimiento_15_ = $row["tipo_movimiento_15"];
                  $pesos_kilo_45_ = $row["pesos_kilo_45"];
                  $tipo_movimiento_45_ = $row["tipo_movimiento_45"];
                  $pesos_kilo_h15_aluminio_ = $row["pesos_kilo_h15_aluminio"];
                  $tipo_movimiento_h15_aluminio_ = $row["tipo_movimiento_h15_aluminio"];
                  $pesos_kilo_h15_fierro_ = $row["pesos_kilo_h15_fierro"];
                  $tipo_movimiento_h15_fierro_ = $row["tipo_movimiento_h15_fierro"];

                  $pesos_kilo_5_catalitico_ = $row["pesos_kilo_5_catalitico"];
                  $tipo_movimiento_5_catalitico_ = $row["tipo_movimiento_5_catalitico"];
                  $pesos_kilo_11_catalitico_ = $row["pesos_kilo_11_catalitico"];
                  $tipo_movimiento_11_catalitico_ = $row["tipo_movimiento_11_catalitico"];
                  $pesos_kilo_15_catalitico_ = $row["pesos_kilo_15_catalitico"];
                  $tipo_movimiento_15_catalitico_ = $row["tipo_movimiento_15_catalitico"];
                  $pesos_kilo_45_catalitico_ = $row["pesos_kilo_45_catalitico"];
                  $tipo_movimiento_45_catalitico_ = $row["tipo_movimiento_45_catalitico"];

                  $numero_linea += 1;

                ?>
                  <tr>

                    <td class="text-center">
                      <button type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='cambio_precios_lista_base.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>';"><span class="d-block"><i class="far fa-edit" style="color:white;"></i></span></button>
                    </td>

                    <td><small><?php echo $nombre_ ?></small> </td>

                    <td><small><?php if ($pesos_kilo_2_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_2_ . " " . number_format($pesos_kilo_2_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_5_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_5_  . " " . number_format($pesos_kilo_5_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_11_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_11_  . " " . number_format($pesos_kilo_11_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_15_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_15_  . " " . number_format($pesos_kilo_15_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_45_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_45_  . " " . number_format($pesos_kilo_45_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_h15_aluminio_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_h15_aluminio_   . " " . number_format($pesos_kilo_h15_aluminio_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_h15_fierro_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_h15_fierro_  . " " . number_format($pesos_kilo_h15_fierro_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_5_catalitico_ == 0) {
                                  echo "- -";
                                } else {
                                  echo  $tipo_movimiento_5_catalitico_  . " " .  number_format($pesos_kilo_5_catalitico_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_11_catalitico_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_11_catalitico_  . " " . number_format($pesos_kilo_11_catalitico_);
                                } ?></small> </td>

                    <td><small><?php if ($pesos_kilo_15_catalitico_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_15_catalitico_  . " " . number_format($pesos_kilo_15_catalitico_);
                                }  ?></small> </td>

                    <td><small><?php if ($pesos_kilo_45_catalitico_ == 0) {
                                  echo "- -";
                                } else {
                                  echo $tipo_movimiento_45_catalitico_   . " " . number_format($pesos_kilo_45_catalitico_);
                                }  ?></small> </td>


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