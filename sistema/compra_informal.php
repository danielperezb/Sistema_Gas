<?php session_start(); ?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/fontello.css">
  <link rel="stylesheet" href="css/estilos.css">
  <title>SysPos - Sistema de Gesti&oacute;n para Puntos de Venta</title>
  <link rel="icon" href="img/favicon.svg" type="image/svg" />
</head>
<script src="https://kit.fontawesome.com/035c7ee9de.js" crossorigin="anonymous"></script>

<body>

  <?php
  include("library/abre_coneccion.php");
  $link = Conectarse($identificador);

  function nombre_producto($id_producto, $link)
  {
    $query2 = "SELECT nombre FROM producto WHERE id_producto='$id_producto' ";
    $result2 = mysqli_query($link, $query2);
    if ($row2 = mysqli_fetch_assoc($result2)) {
      $nombre_producto = $row2["nombre"];
    }
    return $nombre_producto;
  }

  function nulo($campo)
  {
    if (trim($campo) == "" || is_null($campo)) {
      $campo = "N" . "ULL";
    } else {
      $campo = chr(39) . $campo . chr(39);
    }
    return $campo;
  }

  function caracteres_html($texto)
  {
    $texto = str_replace("á", "&aacute;", $texto);
    $texto = str_replace("é", "&eacute;", $texto);
    $texto = str_replace("í", "&iacute;", $texto);
    $texto = str_replace("ó", "&oacute;", $texto);
    $texto = str_replace("ú", "&uacute;", $texto);
    $texto = str_replace("Á", "&Aacute;", $texto);
    $texto = str_replace("É", "&Eacute;", $texto);
    $texto = str_replace("Í", "&Iacute;", $texto);
    $texto = str_replace("Ó", "&Oacute;", $texto);
    $texto = str_replace("Ú", "&Uacute;", $texto);
    $texto = str_replace("'", "+", $texto);
    $texto = str_replace("Ñ", "&Ntilde;", $texto);
    $texto = str_replace("ñ", "&ntilde;", $texto);
    return $texto;
  }



  $id_compra_informal = $_GET["id_compra_informal"];
  if (trim($id_compra_informal) == "") {
    $_POST["id_compra_informal"];
  }
  $pestana = $_GET["pestana"];
  if (trim($pestana) == "") {
    $_POST["pestana"];
  }
  $busca = $_GET["busca"];
  if (trim($busca) == "") {
    $_POST["busca"];
  }
  $busca_documentos = $_GET["busca_documentos"];
  if (trim($busca_documentos) == "") {
    $_POST["busca_documentos"];
  }
  $graba = $_GET["graba"];
  if (trim($graba) == "") {
    $_POST["graba"];
  }
  $edita = $_GET["edita"];
  if (trim($edita) == "") {
    $_POST["edita"];
  }
  $desactiva = $_GET["desactiva"];
  if (trim($desactiva) == "") {
    $_POST["desactiva"];
  }
  $activa = $_GET["activa"];
  if (trim($activa) == "") {
    $_POST["activa"];
  }

  $pagina_activa = $_GET["pagina_activa"];
  if (trim($pagina_activa) == "") {
    $_POST["pagina_activa"];
  }

  // VARIABLES POST
  if ($busca_documentos == 1) {
    $fecha_desde_busca = $_GET["fecha_desde_busca"];
    $fecha_hasta_busca = $_GET["fecha_hasta_busca"];
  } else {
    $fecha_desde_busca = $_GET["fecha_desde_busca"];
    if (trim($fecha_desde_busca) == "") {
      $_POST["fecha_desde_busca"];
    }

    $fecha_hasta_busca = $_GET["fecha_hasta_busca"];
    if (trim($fecha_hasta_busca) == "") {
      $_POST["fecha_hasta_busca"];
    }
  }

  if (trim($pestana) == "") {
    $pestana = 1;
  }

  $cambio_item = $_GET["cambio_item"];
  if (trim($cambio_item) != "") {
    $_SESSION["session_item"] = $cambio_item;
  }
  if ($_SESSION["session_item"] == 1) {
    $variable_cantidad = "0.01";
  } else {
    $variable_cantidad = "1";
  }

  // ************************************************************************
  // LIMPIA VARIABLES SESSION
  $nuevo = $_GET["n"];
  if ($nuevo == 1) {
    session_unset();
    session_destroy();
    session_start();
  }
  // ************************************************************************

  $tipo_acceso = "accesar";
  if ($graba == 1) {
    $tipo_acceso = "grabar";
  }
  if ($edita == 1) {
    $tipo_acceso = "editar";
  }


  // ************************************************************************
  // ELIMINA PRODUCTO DEL LISTADO
  // ************************************************************************
  $posicion_elimina = $_GET["posicion_elimina"];
  if ($posicion_elimina != "") {
    // CONTROL DE ACCESO


    $id_marca = $_GET["id_marca"];
    $fecha_documento = $_GET["fecha_documento"];
    $numero_documento = $_GET["numero_documento"];
    $fecha_hora_ingreso = $_GET["fecha_ingreso"];
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . $_GET["hora_ingreso"];

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones = $_GET["observaciones"];
    $impuestos = $_GET["impuestos"];
    $descuentos = $_GET["descuentos"];

    if ($impuestos == "") {
      $impuestos = 0;
    }
    if ($descuentos == "") {
      $descuentos = 0;
    }

    $array_id_compra_informal_detalle = explode(",", $_SESSION["session_id_compra_informal_detalle"]);
    $array_id_item = explode(",", $_SESSION["session_id_item"]);
    $array_cantidad = explode(",", $_SESSION["session_cantidad"]);
    $array_precio_unitario = explode(",", $_SESSION["session_precio_unitario"]);
    $array_tipo_carga = explode(",", $_SESSION["session_tipo_carga"]);

    $total_registros = count($array_cantidad);

    for ($pos = 1; $pos < $total_registros; $pos++) {
      if ($pos != $posicion_elimina) {
        $id_compra_informal_detalle_list .= "," . $array_id_compra_informal_detalle[$pos];
        $id_item_list .= "," . $array_id_item[$pos];
        $cantidad_list .= "," . $array_cantidad[$pos];
        $precio_unitario_list .= "," . $array_precio_unitario[$pos];
        $tipo_carga_list .= "," . $array_tipo_carga[$pos];
      }
    }
    $_SESSION["session_id_compra_informal_detalle"] = $id_compra_informal_detalle_list;
    $_SESSION["session_id_item"] = $id_item_list;
    $_SESSION["session_cantidad"] = $cantidad_list;
    $_SESSION["session_precio_unitario"] = $precio_unitario_list;
    $_SESSION["session_tipo_carga"] = $tipo_carga_list;
  }
  // ************************************************************************

  // ************************************************************************
  // MODIFICA CANTIDAD PRODUCTO
  // ************************************************************************
  $posicion_suma = $_GET["posicion_suma"];
  $posicion_resta = $_GET["posicion_resta"];
  $posicion_actualiza = $_GET["posicion_actualiza"];

  if ($posicion_suma != "" || $posicion_resta != "" || $posicion_actualiza != "") {
    // CONTROL DE ACCESO

    $id_marca = $_GET["id_marca"];
    $fecha_documento = $_GET["fecha_documento"];
    $numero_documento = $_GET["numero_documento"];
    $fecha_hora_ingreso = $_GET["fecha_ingreso"];
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . $_GET["hora_ingreso"];

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones = $_GET["observaciones"];
    $impuestos = $_GET["impuestos"];
    $descuentos = $_GET["descuentos"];

    if ($impuestos == "") {
      $impuestos = 0;
    }
    if ($descuentos == "") {
      $descuentos = 0;
    }

    $array_cantidad = explode(",", $_SESSION["session_cantidad"]);
    $total_registros = count($array_cantidad);


    for ($pos = 1; $pos < $total_registros; $pos++) {
      $modifica_cantidad = 0;
      if ($pos == $posicion_suma) {
        $modifica_cantidad = $variable_cantidad;
      }
      if ($pos == $posicion_resta) {
        $modifica_cantidad = -$variable_cantidad;
      }

      $nuevo_valor_cantidad = ($array_cantidad[$pos] + $modifica_cantidad);

      if ($pos == $posicion_actualiza) {
        $cantidad = $_GET["cantidad"];

        $nuevo_valor_cantidad = $cantidad;
      }

      if ($nuevo_valor_cantidad < $variable_cantidad) {
        $nuevo_valor_cantidad = $variable_cantidad;
      }

      $cantidad_list .= "," . $nuevo_valor_cantidad;
    }
    $_SESSION["session_cantidad"] = $cantidad_list;
  }
  // ************************************************************************

  // ************************************************************************
  // MODIFICA PRECIO UNITARIO NETO
  // ************************************************************************
  if ($posicion_actualiza != "") {
    // CONTROL DE ACCESO


    $array_precio_unitario = explode(",", $_SESSION["session_precio_unitario"]);
    $array_tipo_carga = explode(",", $_SESSION["session_tipo_carga"]);

    $total_registros = count($array_precio_unitario);

    for ($pos = 1; $pos < $total_registros; $pos++) {
      $precio_unitario = $array_precio_unitario[$pos];
      $tipo_carga = $array_tipo_carga[$pos];

      if ($pos == $posicion_actualiza) {
        $precio_unitario = $_GET["precio_unitario"];
        $tipo_carga =$_GET["tipo_carga"];
      }
      $precio_unitario_list .= "," . $precio_unitario;
      $tipo_carga_list .= "," . $tipo_carga;
    }

    $_SESSION["session_precio_unitario"] = $precio_unitario_list;
    $_SESSION["session_tipo_carga"] = $tipo_carga_list;
  }
  // ************************************************************************

  // ************************************************************************
  //  BUSCA PRODUCTO
  // ************************************************************************
  $busca = $_GET["busca"];
  if (trim($busca) == "") {
    $_POST["busca"];
  }

  if ($busca == 1) {
    $error_producto = "";
    $item_busca = $_GET["item_busca"];

    $id_marca = $_GET["id_marca"];
    $fecha_documento = $_GET["fecha_documento"];
    $numero_documento = $_GET["numero_documento"];
    $fecha_hora_ingreso = $_GET["fecha_ingreso"];
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . $_GET["hora_ingreso"];

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones = $_GET["observaciones"];
    $impuestos = $_GET["impuestos"];
    $descuentos = $_GET["descuentos"];

    if ($impuestos == "") {
      $impuestos = 0;
    }
    if ($descuentos == "") {
      $descuentos = 0;
    }

    $query = "SELECT count(id_producto) as total FROM producto ";
    $query .= " WHERE  nombre like('%$item_busca%') AND activo = 1";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {
      $total_items = $row["total"];
    }

    if ($total_items == 1) {
      $query = "SELECT id_producto as id_item FROM producto ";
      $query .= " WHERE nombre like('%$item_busca%') AND activo = 1";

      $result = mysqli_query($link, $query);
      if ($row = mysqli_fetch_assoc($result)) {
        $id_item = $row["id_item"];
      }

      $array_id_item = explode(",", $_SESSION["session_id_item"]);
      $existe = array_search($id_item, $array_id_item);

      if ($existe == 0) {
        $_SESSION["session_id_item"] .= "," . $id_item;
        $_SESSION["session_cantidad"] .= ",1";
        $_SESSION["session_precio_unitario"] .= ",0";
        $_SESSION["session_tipo_carga"] .= ",1";
      } else {
        $error_producto = 1;
      }
    }
  }
  // ************************************************************************

  // ************************************************************************
  //  AGREGA PRODUCTO A VARIABLES SESSION
  // ************************************************************************
  $id_item_agrega = $_GET["id_item_agrega"];

  if (trim($id_item_agrega) != "") {
    // CONTROL DE ACCESO

    $id_marca = $_GET["id_marca"];
    $fecha_documento = $_GET["fecha_documento"];
    $numero_documento = $_GET["numero_documento"];
    $fecha_hora_ingreso = $_GET["fecha_ingreso"];
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . $_GET["hora_ingreso"];

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones = $_GET["observaciones"];
    $impuestos = $_GET["impuestos"];
    $descuentos = $_GET["descuentos"];

    if ($impuestos == "") {
      $impuestos = 0;
    }
    if ($descuentos == "") {
      $descuentos = 0;
    }


    $_SESSION["session_id_item"] .= "," . $id_item_agrega;
    $_SESSION["session_cantidad"] .= ",1";
    $_SESSION["session_precio_unitario"] .= ",0";
    $_SESSION["session_tipo_carga"] .= ",1";
  }
  // ************************************************************************

  // ************************************************************************
  //  MUESTRA/OCULTA REGISTROS DESACTIVADOS    
  // ************************************************************************

  // ************************************************************************

  // ************************************************************************
  //  GRABA DOCUMENTO
  // ************************************************************************
  if ($graba == 1) {
    // CONTROL DE ACCESO

    $id_marca = $_GET["id_marca"];
    $fecha_documento = $_GET["fecha_documento"];
    $numero_documento = $_GET["numero_documento"];
    $fecha_hora_ingreso = $_GET["fecha_ingreso"];
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . $_GET["hora_ingreso"];

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones = $_GET["observaciones"];
    $impuestos = $_GET["impuestos"];
    $descuentos = $_GET["descuentos"];

    if ($impuestos == "") {
      $impuestos = 0;
    }
    if ($descuentos == "") {
      $descuentos = 0;
    }

    $array_id_compra_informal_detalle = explode(",", $_SESSION["session_id_compra_informal_detalle"]);
    $array_id_item = explode(",", $_SESSION["session_id_item"]);
    $array_cantidad = explode(",", $_SESSION["session_cantidad"]);
    $array_precio_unitario = explode(",", $_SESSION["session_precio_unitario"]);
    $array_tipo_carga = explode(",", $_SESSION["session_tipo_carga"]);

    $total_registros_producto = count($array_id_item);

    date_default_timezone_set('America/Santiago');
    $fecha = date("Y-m-d");
    $hora = date("H:i");

    if (trim($_SESSION["id_compra_informal"]) == "") {
      // INSERTA REGISTRO CON DATOS DEL ENCABEZADO DE LA FACTURA


      $query =  mysqli_query($link, "SELECT numero_documento FROM compra_informal WHERE numero_documento = $numero_documento;");

      $rows = mysqli_num_rows($query);
      if ($rows == 1) {
        $repeated = 1;
      }

      if ($repeated != 1) {
        $query = "INSERT INTO  compra_informal (  id_marca ,  fecha_hora_ingreso ,  fecha_documento ,  numero_documento ,  observaciones ,  impuestos ,  descuentos )";
        $query .= " VALUES ($id_marca,'$fecha_hora_ingreso','$fecha_documento',$numero_documento,'$observaciones',$impuestos,$descuentos) ";
        $result = mysqli_query($link, $query);


        $query = "SELECT max(id_compra_informal) as id_compra_informal FROM compra_informal ";
        $result = mysqli_query($link, $query);
        if ($row = mysqli_fetch_assoc($result)) {
          $id_compra_informal = $row["id_compra_informal"];
        }
      }
    } else {
      // ACTUALIZA REGISTRO CON DATOS DEL ENCABEZADO DE LA FACTURA


      $query = mysqli_query($link, "SELECT numero_documento FROM compra_informal WHERE id_compra_informal!=$id_compra_informal AND numero_documento = $numero_documento;");
      $rows = mysqli_num_rows($query);
      if ($rows != 0) {
        $repeated = 1;
      }
      if ($repeated != 1) {

        $query = "UPDATE compra_informal SET `id_marca`= $id_marca,`fecha_hora_ingreso`='$fecha_hora_ingreso',`fecha_documento`='$fecha_documento',`numero_documento`=$numero_documento,`observaciones`='$observaciones',`impuestos`=$impuestos,`descuentos`=$descuentos WHERE id_compra_informal='" . $_SESSION["id_compra_informal"] . "' ";
        $result = mysqli_query($link, $query);

        $id_compra_informal = $_SESSION["id_compra_informal"];
      }
    }

    // GRABA DETALLE 
    if ($repeated != 1) {
      $query = "DELETE FROM compra_informal_detalle WHERE id_compra_informal='$id_compra_informal' ";
      $result = mysqli_query($link, $query);

      for ($pos = 1; $pos < $total_registros_producto; $pos++) {
        $nombre_item = nombre_producto($array_id_item[$pos], $link);

        $query = "INSERT INTO compra_informal_detalle ( id_compra_informal ,  id_producto ,  cantidad ,  valor, tipo_carga ) VALUES ($id_compra_informal, " . nulo($array_id_item[$pos]) . "," . nulo($array_cantidad[$pos]) . "," . nulo($array_precio_unitario[$pos]) . "," . nulo($array_tipo_carga[$pos]) .") ";

        $result = mysqli_query($link, $query);
      }
    }

    // LIMPIA VARIABLES SESSION
    if ($_SESSION["id_compra_informal"] == "") {
      session_unset();
      session_destroy();
      session_start();
      if ($repeated != 1) {
        $recorded = 1;
      }
    } else {
      if ($repeated != 1) {
        $edited = 1;
      }
      $pestana = 2;
    }
    $item_busca = "";

    $id_marca = "";
    $fecha_documento = "";
    $numero_documento = "";
    $fecha_hora_ingreso = "";
    $fecha_hora_ingreso = $fecha_hora_ingreso . " " . "";

    $fecha_hora = explode(" ", $fecha_hora_ingreso);

    $observaciones = "";
    $impuestos = "";
    $descuentos = "";
  }
  // ************************************************************************

  // ************************************************************************
  //  EDITA DOCUMENTO
  // ************************************************************************
  if ($edita == 1) {

    $_SESSION["id_compra_informal"] = $id_compra_informal;


    // ACA SE DEBEN AGREGAR LOS DATOS DEL ENCABEZADO DE LA FACTURA
    $query = "SELECT  id_marca ,  fecha_hora_ingreso ,  fecha_documento ,  activo ,  numero_documento ,  observaciones ,  impuestos ,  descuentos  FROM compra_informal WHERE id_compra_informal='" . $_SESSION["id_compra_informal"] . "' ";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {

      $id_marca =  $row["id_marca"];
      $fecha_documento =  $row["fecha_documento"];
      $numero_documento =  $row["numero_documento"];
      $fecha_hora_ingreso =  $row["fecha_hora_ingreso"];

      $fecha_hora = explode(" ", $fecha_hora_ingreso);
      $observaciones =  $row["observaciones"];
      $impuestos =  $row["impuestos"];
      $descuentos =  $row["descuentos"];
    }

    $query = "SELECT id_producto,cantidad,valor,tipo_carga FROM compra_informal_detalle WHERE id_compra_informal='" . $_SESSION["id_compra_informal"] . "' ";
    $result = mysqli_query($link, $query);
    while ($row = mysqli_fetch_assoc($result)) {
      $_SESSION["session_id_item"] .= "," . $row["id_producto"];
      $_SESSION["session_cantidad"] .= "," . $row["cantidad"];
      $_SESSION["session_precio_unitario"] .= "," . $row["valor"];
      $_SESSION["session_tipo_carga"] .= "," . $row["tipo_carga"];
    }
  }
  // ************************************************************************

  // ************************************************************************
  //  DESACTIVA REGISTRO  
  // ************************************************************************
  if ($desactiva == 1) {


    $query = "UPDATE compra_informal SET activo=0 WHERE id_compra_informal=$id_compra_informal";
    $result = mysqli_query($link, $query);
    $disable = 1;
    $id_compra_informal = "";
  }
  // ************************************************************************

  // ************************************************************************
  //  ACTIVA REGISTRO  
  // ************************************************************************
  if ($activa == 1) {


    $query = "UPDATE compra_informal SET activo=1 WHERE id_compra_informal=$id_compra_informal";
    $result = mysqli_query($link, $query);
    $enable = 1;
    $id_compra_informal = "";
  }
  // ************************************************************************
  ?>
  <div class="container-fluid_compra_informal">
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
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mt-3 py-0 my-0 bg-light">
            <li class="breadcrumb-item small">
              <a href="inicio.php" class="text-decoration-none text-success">Inicio</a>
            </li>
            <li class="breadcrumb-item small">
              Inventario
            </li>
            <li class="breadcrumb-item small">
              <a href="menu_documentos_inventario.php" class="text-decoration-none text-success">Documentos Inventario</a>
            </li>
            <li class="breadcrumb-item active small" aria-current="page">
              Compra Informal
            </li>
          </ol>
        </nav>
        <!-- FIN BARRA NAVEGACION -->

        <div>
          <div class="card mt-1 h-100">
            <div class="card-header">
              <div class="row form-inline">
                <div class="col-4">
                  <h6><i class="fas fa-file-invoice-dollar"></i> Compra Informal</h6>
                </div>
              </div>
            </div>

            <!-- ************ PESTAÑAS ************** -->
            <ul class="nav nav-tabs mt-2">
              <li class="nav-item">
                <a class="nav-link <? if ($pestana == 1) { ?>active<? } ?>" href="compra_informal.php?n=<? echo 1 ?>&pestana=<? echo 1 ?>">Nuevo Guia de Compra</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <? if ($pestana == 2) { ?>active<? } ?>" href="compra_informal.php?pestana=<? echo 2 ?>">Listado de Documentos</a>
              </li>
            </ul>

            <div class="card-body">
              <?
              // *****************************************************************************
              //                    PESTAÑA INGRESO DE DOCUMENTOS
              // *****************************************************************************
              if ($pestana == 1) {
              ?>
                <form name="encabezado" method="POST" class="">
                  <div class="row mb-3">

                    <?


                    $array_cantidad = explode(",", $_SESSION["session_cantidad"]);
                    $total_registros = count($array_cantidad);
                    ?>

                    <!-- ***************** AQUI VA EL ENCABEZADO DE LA FACTURA **********************-->

                    <div class="col-md-6">
                      <label for="nombre" class="mt-3">Marca :</label>
                      <br>
                      <select class="custom-select mr-sm-2 w-50" id="id_marca" name="id_marca" required>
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
                    </div>

                    <div class="col-md-6">
                      <label for="nombre" class="mt-3">Numero Compra Informal</label>
                      <input type="number" min="0" step="1" class="form-control w-50" id="numero_documento" aria-describedby="texto_nombre" name="numero_documento" value="<?php echo $numero_documento ?>" required>
                    </div>

                    <div class="col-md-6">
                      <label for="nombre" class="mt-3">Fecha Compra Informal</label>
                      <input type="date" class="form-control w-50" id="fecha_documento" aria-describedby="texto_nombre" name="fecha_documento" value="<?php echo $fecha_documento ?>" maxlength="50" required>
                    </div>

                    <div class="col-md-6">
                      <label for="nombre" class="mt-3">Fecha Ingreso Bodega</label>
                      <input type="date" class="form-control w-50" id="fecha_ingreso" aria-describedby="texto_nombre" name="fecha_ingreso" value="<?php echo $fecha_hora[0] ?>" maxlength="50" required>
                    </div>

                    <div class="col-md-6">
                      <label for="nombre" class="mt-3">Hora Ingreso Bodega</label>
                      <input type="time" class="form-control w-50" id="hora_ingreso" aria-describedby="texto_nombre" name="hora_ingreso" value="<?php echo $fecha_hora[1] ?>" maxlength="50" required>
                    </div>
                    <div class="col-md-12">
                      <label for="observaciones" class="mt-3">Observaciones</label>
                      <textarea class="form-control" type="text" id="observaciones" rows="3" name="observaciones" value="<?php echo $observaciones ?>"><?php echo $observaciones ?></textarea>

                    </div>

                    <div class="col-md-12">
                      <hr>
                    </div>

                    <div class="col-md-6">

                      <label for="nombre" class="mt-3">Impuestos</label>
                      <input type="number" min="0" step="1" class="form-control w-50" id="impuestos" aria-describedby="texto_nombre" name="impuestos" value="<?php echo $impuestos ?>" maxlength="50">
                    </div>

                    <div class="col-md-6">
                      <label for="nombre" class="mt-3">Descuentos</label>
                      <input type="number" min="0" step="1" class="form-control w-50" id="descuentos" aria-describedby="texto_nombre" name="descuentos" value="<?php echo $descuentos ?>" maxlength="50">
                    </div>

                    <!-- ***************** AQUI VA EL ENCABEZADO DE LA FACTURA **********************-->

                  </div>
                </form>
                <? if (trim($_SESSION["id_compra_informal"]) != "") { ?>
                  <div class="alert alert-sm alert-warning alert-dismissible fade show mt-2" role="alert">
                    <strong>Documento N&deg;: <? echo $_SESSION["id_compra_informal"] ?></strong> &nbsp;&nbsp;&nbsp; <small>(Modo Edici&oacute;n)</small>
                  </div>
                <? } ?>
                <!-- ********** FORM ********** -->
                <form name="datos" method="GET" action="compra_informal.php">
                  <input type="hidden" name="id_compra_informal" value="<?php echo $id_compra_informal; ?>">
                  <input type="hidden" name="busca" value="<?php echo 1; ?>">


                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="fas fa-barcode text-success"></i></span>
                    </div>
                    <input type="text" class="form-control" id="item_busca" name="item_busca" placeholder="Ingrese el C&oacute;digo de Barra o Nombre del Item..." required>
                    <div class="input-group-append">
                      <button class="btn btn-success" type="button" id="button-addon2" onclick="javascript:window.location.href='compra_informal.php?busca=<? echo 1; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&item_busca='+document.getElementById('item_busca').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                  <? if ($error_producto == 1) { ?>
                    <div class="alert alert-sm alert-warning alert-dismissible fade show mt-2" role="alert">
                      <small>El producto buscado ya se encuentra en el listado de productos de esta venta.</small>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  <? } ?>
                  <? if ($repeated == 1) { ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                      <strong>Registro Repetido</strong>
                      <p class="mt-2">El numero de documento no puede repetirse</strong></p>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  <? } ?>
                </form>
                <!-- ********** FIN FORM ********** -->
                <div>
                  <?php
                  // ******************************************************************
                  // TRABAJO CON SESSION PARA PASARLAS A ARRAY Y MOSTRAR SUS REGISTROS
                  // ******************************************************************
                  $array_id_item = explode(",", $_SESSION["session_id_item"]);
                  $array_cantidad = explode(",", $_SESSION["session_cantidad"]);
                  $array_precio_unitario = explode(",", $_SESSION["session_precio_unitario"]);
                 
                  $array_tipo_carga = explode(",", $_SESSION["session_tipo_carga"]);
                  // ******************************************************************

                  $total_registros = count($array_id_item);
                  ?>
                  <table class="table table-sm table-hover mt-2">
                    <thead class="thead-light">
                      <tr>
                        <th scope="col" class="text-center">
                          <span>Del</span>
                        </th>
                        <th scope="col">Producto</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Precio Unitario</th>
                        <th scope="col">Tipo Carga</th>
                        <th scope="col">Total</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      for ($pos = 1; $pos < $total_registros; $pos++) {
                        $nombre_item_ = "";
                        $porcentaje_ = "";
                        $monto_ = "";

                        $nombre_item_ = nombre_producto($array_id_item[$pos], $link);
                        $nombre_item_ = caracteres_html($nombre_item_);

                        // $stock_actual=stock_actual($array_id_item[$pos],$link);
                        $nuevo_stock = $stock_actual + $array_cantidad[$pos];

                        $subtotal = $array_cantidad[$pos] * $array_precio_unitario[$pos];
                        $total += $subtotal;
                        $id_compra_informal = $_GET["id_compra_informal"];
                      ?>
                        <tr>
                          <td class="text-center">
                            <!-- Button modal REGISTRO -->
                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal<?php echo $pos ?>">
                              <span><i class="far fa-trash-alt" style="color:white;"></i></span>
                            </button>
                            <!-- Modal -->
                            <div class="modal fade" id="Modal<?php echo $pos ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="ModalLabel">Elimina Registro!</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body" id="modal-body">
                                    <p class="text-info">Esta seguro que desea eliminar este producto de la lista?</p>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                    <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='compra_informal.php?posicion_elimina=<? echo $pos; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&id_marca='+document.getElementById('id_marca').value+'&tipo_carga='+document.getElementById('tipo_carga<?php echo $pos; ?>').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;">Eliminar <i class="far fa-trash-alt" style="color:white;"></i></button>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <!-- Fin Modal -->
                          </td>
                          <td>
                            <label class="font-weight-light"><strong><? echo $nombre_item_ ?></strong></label>
                          </td>
                          <form name="datos_cantidad" method="GET" action="compra_informal.php">
                            <input type="hidden" name="id_compra_informal" value="<?php echo $id_compra_informal; ?>">
                            <input type="hidden" name="posicion_actualiza" value="<?php echo $pos; ?>">
                            <td class="text-center">
                              <div class="input-group mb-3" style="width:140px;">
                                <div class="input-group-prepend">
                                  <button class="btn btn-outline-secondary" type="button" id="button-addon1" onclick="javascript:window.location.href='compra_informal.php?posicion_resta=<? echo $pos; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;" <? if ($array_cantidad[$pos] <= $variable_cantidad) { ?>disabled<? } ?>>-</button>
                                </div>
                                <input type="number" class="form-control" step="1" min="1" name="cantidad" id="cantidad<?php echo $pos; ?>" value="<?php echo $array_cantidad[$pos]; ?>">
                                <div class="input-group-append">
                                  <button class="btn btn-outline-secondary" type="button" id="button-addon2" onclick="javascript:window.location.href='compra_informal.php?posicion_suma=<? echo $pos; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;">+</button>
                                </div>
                              </div>
                            </td>
                            <td class="text-left">
                              <div class="input-group mb-3" style="width:140px;">
                                <input type="number" class="form-control" step="1" min="1" name="precio_unitario" id="precio_unitario<?php echo $pos; ?>" value="<?php echo $array_precio_unitario[$pos]; ?>">
                                <div class="input-group-append">
                                  <button class="btn btn-primary" type="button" id="button-addon3" onclick="javascript:window.location.href='compra_informal.php?posicion_actualiza=<? echo $pos; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&precio_unitario='+document.getElementById('precio_unitario<?php echo $pos; ?>').value+'&tipo_carga='+document.getElementById('tipo_carga<?php echo $pos; ?>').value+'&cantidad='+document.getElementById('cantidad<?php echo $pos; ?>').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;"><i class="fas fa-check"></i></button>
                                </div>
                              </div>
                            </td>
                          </form>
                          <td class="text-left">
                       
                      <select class="custom-select  w-75" id="tipo_carga<?php echo $pos; ?>" name="tipo_carga" required onchange="javascript:window.location.href='compra_informal.php?posicion_actualiza=<? echo $pos; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&precio_unitario='+document.getElementById('precio_unitario<?php echo $pos; ?>').value+'&tipo_carga='+document.getElementById('tipo_carga<?php echo $pos; ?>').value+'&cantidad='+document.getElementById('cantidad<?php echo $pos; ?>').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;">
                       
                        <option <? if ($array_tipo_carga[$pos] == 1) { ?>selected<? } ?> value=1>Carga</option>;
                        <option <? if ($array_tipo_carga[$pos] == 2) { ?>selected<? } ?> value=2>Envase</option>;
                        <option <? if ($array_tipo_carga[$pos] == 3) { ?>selected<? } ?> value=3>Envase+carga</option>;
                      </select>
                    
                          </td>
                         
                          <td class="text-center">
                            $<?php echo number_format($subtotal, 0); ?>
                          </td>
                        </tr>
                      <?
                      }
                      ?>
                      <tr>
                    
                    <td></td>
                        <td class="text-right" colspan="4"><strong>Total Neto:</strong>&nbsp;</td>
                        <td class="text-center"><strong>$<?php echo number_format($total, 0); ?></strong></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <hr>
                <div class="row">
                  <div class="col-12">
                    <button type="button" class="btn btn-success btn-block mt-3" onclick="javascript:window.location.href='compra_informal.php?graba=1&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;" <? if ($total_registros <= 1) { ?>disabled<? } ?>>Graba Documento </button>
                  </div>
                </div>
                <? if ($recorded == 1) { ?>
                  <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    <strong>Documento Grabado!</strong>
                    <p class="mt-2">Puede revisar los documentos ingresados en la pesta&ntilde;a <strong>Listado de Documentos</strong></p>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                <? } ?>
              <?
              }
              // *****************************************************************************
              //                    PESTAÑA LISTADO DE DOCUMENTOS
              // *****************************************************************************
              if ($pestana == 2) {
              ?>
                <!-- ********** FORM ********** -->
                <form class="form-inline" method="GET" name="busca" action="compra_informal.php">
                  <input type="hidden" name="busca_documentos" value="<?php echo 1; ?>">
                  <input type="hidden" name="pestana" value="<?php echo 2; ?>">
                  <div class="form-group">
                    Desde
                    <input type="date" class="form-control form-control-sm mx-2" name="fecha_desde_busca" value="<?php echo $fecha_desde_busca ?>">
                  </div>
                  <div class="form-group">
                    Hasta
                    <input type="date" class="form-control form-control-sm mx-2" name="fecha_hasta_busca" value="<?php echo $fecha_hasta_busca ?>">
                  </div>
                  <button type="submit" class="btn btn-primary btn-sm">Busca Documentos</button>
                </form>
                <? if ($edited == 1) { ?>
                  <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    <strong>Documento Actualizado!</strong>
                    <p class="mt-2">Este documento ya fue actualizado y los cambios reflejados en el Inventario del Sistema</strong></p>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                <? } ?>
                <? if ($repeated == 1) { ?>
                  <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                    <strong>Registro Repetido</strong>
                    <p class="mt-2">El numero de documento no puede repetirse</strong></p>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                <? } ?>
                <!-- ********** FIN FORM ********** -->
                <div class="messagealert mt-2" id="alert_container"></div>
                <hr>
                <!-- SWITCH PARA MOSTRAR REGISTROS DESACTIVADOS -->
                <div class="custom-control custom-switch mt-3">

                  <!-- LISTADO -->
                  <table class="table table-hover mt-1">
                    <thead class="thead-light">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">N&deg;</th>
                        <th scope="col" class="text-center">
                          <span class="d-none d-md-block">Ingresar</span>
                          <span class="d-block d-md-none">Input</span>
                        </th>
                        <th scope="col" class="text-center">
                          <span class="d-none d-md-block">Anular</span>
                          <span class="d-block d-md-none">Null</span>
                        </th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Numero Guia</th>
                        <th scope="col">Fecha</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?
                      $query = "SELECT count(id_compra_informal) as total FROM compra_informal WHERE id_compra_informal>0 ";

                      if (trim($fecha_desde_busca) != "") {
                        $query .= " AND fecha_documento>='$fecha_desde_busca' ";
                      }
                      if (trim($fecha_hasta_busca) != "") {
                        $query .= " AND fecha_documento<='$fecha_hasta_busca' ";
                      }
                      $result = mysqli_query($link, $query);
                      if ($row = mysqli_fetch_assoc($result)) {
                        $total_registros = $row["total"];
                      }

                      // ******************************
                      // NUMERO DE REGISTROS POR PAGINA
                      $numero_registros = 20;
                      // ******************************

                      if (trim($pagina_activa) == "") {
                        $pagina_activa = 1;
                      }
                      $registro_inicio = ($pagina_activa * $numero_registros) - $numero_registros;
                      $total_paginas = ceil($total_registros / $numero_registros);
                      if ($total_paginas < 1) {
                        $total_paginas = 1;
                      }

                      $numero_linea = $registro_inicio;
                      $query = "SELECT id_compra_informal,id_marca,numero_documento,fecha_documento,fecha_hora_ingreso,activo FROM compra_informal WHERE id_compra_informal>0 ";

                      if (trim($fecha_desde_busca) != "") {
                        $query .= " AND fecha_documento>='$fecha_desde_busca' ";
                      }
                      if (trim($fecha_hasta_busca) != "") {
                        $query .= " AND fecha_documento<='$fecha_hasta_busca' ";
                      }
                      $query .= " ORDER BY fecha_documento";

                      $result = mysqli_query($link, $query);
                      while ($row = mysqli_fetch_assoc($result)) {
                        $nombre_usuario_ = "";

                        $id_compra_informal_ = $row["id_compra_informal"];
                        $id_usuario_ = $row["id_usuario"];
                        $numero_documento_ = $row["numero_documento"];
                        $fecha_ = $row["fecha_documento"];
                        $activo = $row["activo"];
/*
                        $query2 = "SELECT nombre FROM usuarios WHERE id_usuario='$id_usuario_' ";
                        $result2 = mysqli_query($link, $query2);
                        if ($row2 = mysqli_fetch_assoc($result2)) {
                          $nombre_usuario_ = $row2["nombre"];
                        }*/

                        //  $fecha_=formato_fecha($fecha_,"sp")." ".substr($hora_,0,5);

                        $numero_linea += 1;
                      ?>
                        <tr <? if ($activo == 0) { ?> class="table-danger" <? } ?>>
                          <th scope="row">
                            <?php echo $numero_linea ?>
                          </th>
                          <td>
                            <?php echo $id_compra_informal_ ?>
                          </td>
                          <td class="text-center">
                            <button <? if ($activo == 0) { ?> disabled <? } ?> type="button" class="btn btn-sm btn-primary" style="width:80px;" onclick="javascript:window.location.href='compra_informal.php?edita=<? echo 1 ?>&id_compra_informal=<? echo $id_compra_informal_ ?>&n=<? echo 1 ?>';">
                              <span class="d-block d-md-none"><i class="far fa-edit" style="color:white;"></i></span>
                              <span class="d-none d-md-block">Edit <i class="far fa-edit" style="color:white;"></i></span>
                            </button>
                          </td>
                          <td class="text-center">
                            <? if ($activo == 1) { ?>
                              <!-- Button modal REGISTRO ACTIVO -->
                              <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_compra_informal_ ?>"><span class="d-block d-md-none">
                                  <i class="far fa-check-circle" style="color:white;"></i></span><span class="d-none d-md-block">
                                  Act <i class="far fa-check-circle" style="color:white;"></i></span>
                              </button>
                              <!-- Modal -->
                              <div class="modal fade" id="Modal<?php echo $id_compra_informal_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="ModalLabel">Desactiva Documento!</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body" id="modal-body">
                                      Esta seguro que desea desactivar este Documento?
                                      <small id="texto_nombre" class="form-text text-muted mt-2">Al desactivar un Documento este se oculta en el sistema pero no se elimina, mantiene su historial para futuras consultas o vuelta a la <strong>Activaci&oacute;n</strong></small>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                      <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='compra_informal.php?id_compra_informal=<? echo $id_compra_informal_ ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>&desactiva=<?php echo 1 ?>';">Desactivar <i class="far fa-times-circle" style="color:white;"></i></button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!-- Fin Modal -->
                            <? } else { ?>
                              <!-- Button modal REGISTRO DESACTIVO -->
                              <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_compra_informal_ ?>"><span class="d-block d-md-none">
                                  <i class="far fa-times-circle" style="color:white;"></i></span><span class="d-none d-md-block">
                                  Des <i class="far fa-times-circle" style="color:white;"></i></span>
                              </button>
                              <!-- Modal -->
                              <div class="modal fade" id="Modal<?php echo $id_compra_informal_ ?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="ModalLabel">Activa Documento!</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body" id="modal-body">
                                      Esta seguro que desea activar nuevamente este Documento?
                                      <small id="texto_nombre" class="form-text text-muted mt-2">Al activar un Documento este retoma las cantidades pero en el caso de que antes de Desativar este fue ajustado se deber&aacute; ajustar nuevamente si as&iacute; se requiere.</small>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                      <button type="button" class="btn btn-success" onclick="javascript:window.location.href='compra_informal.php?id_compra_informal=<? echo $id_compra_informal_ ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>&activa=<?php echo 1 ?>';">Activar <i class="far fa-check-circle" style="color:white;"></i></button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!-- Fin Modal -->
                            <? } ?>
                          </td>
                          <td><?php echo $nombre_usuario_ ?></td>
                          <td><?php echo $numero_documento_ ?></td>
                          <td><?php echo $fecha_ ?></td>
                        </tr>
                      <?
                      }
                      ?>
                    </tbody>
                  </table>
                  <? if ($numero_linea > 0) { ?>
                    <!-- PAGINACION -->
                    <nav aria-label="Paginacion">
                      <ul class="pagination justify-content-end">
                        <? if ($pagina_activa == 1) { ?>
                          <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
                        <? } else { ?>
                          <li class="page-item"><a class="page-link" href="compra_informal.php?id_compra_informal=<? echo $id_ ?>&pagina_activa=<?php echo $pagina_activa - 1 ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>">Anterior</a></li>
                        <? } ?>
                        <?
                        $pagina_inicial = $pagina_activa - 3;
                        if ($pagina_inicial < 1) {
                          $pagina_inicial = 1;
                        }
                        $pagina_final = $pagina_activa + 2;
                        if ($pagina_final > $total_paginas) {
                          $pagina_final = $total_paginas;
                        }
                        ?>
                        <? if ($pagina_inicial > 2) { ?>
                          <li class="page-item"><a class="page-link" href="compra_informal.php?id_compra_informal=<? echo $id_ ?>&pagina_activa=<?php echo 1 ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>">1</a></li>
                          <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                        <? } ?>
                        <? for ($i = 1; $i <= $total_paginas; $i++) { ?>
                          <? if ($i >= $pagina_inicial && $i <= $pagina_final) { ?>
                            <? if ($i == $pagina_activa) { ?>
                              <li class="page-item active"><a class="page-link" href="#paginacion"><?php echo $i ?></a></li>
                            <? } else { ?>
                              <li class="page-item"><a class="page-link" href="compra_informal.php?id_compra_informal=<? echo $id_ ?>&pagina_activa=<?php echo $i ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>"><?php echo $i ?></a></li>
                            <? } ?>
                          <? } ?>
                        <? } ?>
                        <? if ($total_paginas > $pagina_final) { ?>
                          <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                          <li class="page-item"><a class="page-link" href="compra_informal.php?id_compra_informal=<? echo $id_ ?>&pagina_activa=<?php echo $total_paginas ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>"><?php echo $total_paginas ?></a></li>
                        <? } ?>
                        <? if ($total_paginas == $pagina_activa) { ?>
                          <li class="page-item disabled"><a class="page-link" href="#">Siguiente</a></li>
                        <? } else { ?>
                          <li class="page-item"><a class="page-link" href="compra_informal.php?id_compra_informal=<? echo $id_ ?>&pagina_activa=<?php echo $pagina_activa + 1 ?>&fecha_desde_busca=<?php echo $fecha_desde_busca ?>&fecha_hasta_busca=<?php echo $fecha_hasta_busca ?>&pestana=<?php echo 2 ?>">Siguiente</a></li>
                        <? } ?>
                      </ul>
                    </nav>
                    <a name="paginacion"></a>
                    <!-- FIN PAGINACION -->
                  <? } ?>
                <?php
              }
              // *****************************************************************************
              //                            FIN PESTAÑAS
              // *****************************************************************************
                ?>
                </div>

            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <!-- ************************************** -->
    <!-- MODAL MENSAJE -->
    <div class="modal" tabindex="-1" id="mensaje">
      <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Productos</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <? if ($total_items > 1) {
              $array_id_item = explode(",", $_SESSION["session_id_item"]);
              $total_registros = count($array_id_item);
            ?>
              <p>La b&uacute;squeda arroj&oacute; m&aacute;s de una coincidencia. Seleccione de la siguiente lista el producto a agregar.</p>
              <?php
              $sw_pasa = 0;
              $query = "SELECT id_producto as id_item,nombre FROM producto ";
              $query .= " WHERE ( nombre like('%$item_busca%') AND activo = 1) ";

              for ($pos = 1; $pos < $total_registros; $pos++) {
                $query .= " AND id_producto<>'" . $array_id_item[$pos] . "' ";
              }
              $query .= " ORDER BY nombre ";

              $result = mysqli_query($link, $query);
              while ($row = mysqli_fetch_assoc($result)) {
                $sw_pasa = 1;
                $nombre_formato_ = "";

                $id_item_ = $row["id_item"];
                $nombre_item_ = $row["nombre"];


                $nombre_item_ = nombre_producto($id_item_, $link);
                $nombre_item_ = caracteres_html($nombre_item_);
              ?>
                <p><button type="button" class="btn btn-block btn-light text-left" onclick="javascript:window.location.href='compra_informal.php?id_item_agrega=<? echo $id_item_; ?>&id_compra_informal=<? echo $id_compra_informal; ?>&numero_documento='+document.getElementById('numero_documento').value+'&id_marca='+document.getElementById('id_marca').value+'&fecha_documento='+document.getElementById('fecha_documento').value+'&fecha_ingreso='+document.getElementById('fecha_ingreso').value+'&hora_ingreso='+document.getElementById('hora_ingreso').value+'&observaciones='+document.getElementById('observaciones').value+'&impuestos='+document.getElementById('impuestos').value+'&descuentos='+document.getElementById('descuentos').value;"><?php echo $nombre_item_ ?></button></p>
              <?php
              }
            }
            if ($total_items == 0 || $sw_pasa == 0) {
              ?>
              <p class="mb-4"><strong>Producto no encontrado!!!</strong></p>
              <p class="text-info">por favor verifique que el ingreso de la b&uacute;squeda o el c&oacute;digo de barra este registrado en el sistema.</p>
              <p class="mt-4 text-center text-secondary">No existen productos para mostrar...</p>
            <?php
            } ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    <!-- FIN MODAL MENSAJE -->
    <!-- ************************************** -->
    <?php if ($busca == 1 && ($total_items > 1 || $total_items == 0)) { ?>
      <script>
        $('#mensaje').modal('show');
      </script>
    <? } ?>


</body>

</html>