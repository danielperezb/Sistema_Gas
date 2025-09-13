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

  // ************************************************************************
  // CONTROL DE ACCESO
  // ************************************************************************
  // ************************************************************************

    //  GRABA REGISTRO
  // ************************************************************************
  if ($graba == 1) {
    // Variables POST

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

    $muestra_ingreso_pedidos= $_POST["muestra_ingreso_pedidos"];
    $precio_base= $_POST["precio_base"];



    if ($precio_base == "") {
      $precio_base = 0;
    }

    if ($muestra_ingreso_pedidos == "") {
      $muestra_ingreso_pedidos = 0;
    }

        if($precio_base == "1") {
          $query = " UPDATE `precio_cilindros` SET `precio_base`= 0  WHERE precio_base = 1";
          $result = mysqli_query($link, $query);
        }

        $query = " UPDATE `precio_cilindros` SET `precio_base`=$precio_base,`muestra_ingreso_pedidos`=$muestra_ingreso_pedidos,`valor_2`=$valor_2,`valor_5`=$valor_5,`valor_5_catalitico`=$valor_5_catalitico,`valor_11`=$valor_11,`valor_11_catalitico`=$valor_11_catalitico,`valor_15`=$valor_15,`valor_15_catalitico`=$valor_15_catalitico,`valor_45`=$valor_45,`valor_45_catalitico`=$valor_45_catalitico,`valor_h15_aluminio`=$valor_h15_aluminio,`valor_h15_fierro`=$valor_h15_fierro WHERE id_lista_precios=$id";
        $result = mysqli_query($link, $query);
       
        $updated = 1;

    // Limpia Variables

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

    $muestra_ingreso_pedidos= "";
    $precio_base= "";


  }
  // ************************************************************************


  // ************************************************************************
  //  RECUPERA DATOS SEGUN ID
  // ************************************************************************

  $query = "SELECT `id_precio_cilindros`, `id_cliente`, `id_localidad`, `id_lista_precios`, `precio_base`, `muestra_ingreso_pedidos`, `valor_2`, `valor_5`, `valor_5_catalitico`, `valor_11`, `valor_11_catalitico`, `valor_15`, `valor_15_catalitico`, `valor_45`, `valor_45_catalitico`, `valor_h15_aluminio`, `valor_h15_fierro`  FROM  precio_cilindros where id_lista_precios='$id'";
  $result = mysqli_query($link, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $id = $row["id_lista_precios"];
    $muestra_ingreso_pedidos= $row["muestra_ingreso_pedidos"];
    $precio_base= $row["precio_base"];
  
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

    $query = "SELECT nombre FROM lista_precios WHERE id_lista_precios='$id'";
    $result = mysqli_query($link, $query);
    if ($row = mysqli_fetch_assoc($result)) {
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
            <h6><i class="fa-solid fa-file-invoice-dollar"></i> Precios Cilindros
            </h6>
          </div>
          <div class="card-body">
            <form name="datos" method="POST" action="actualiza_precios.php" class="was-validated">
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
                    <!-- <select class="custom-select mr-sm-2 w-25" id="inlineFormCustomSelect" name="opcion_venta">
                      <option>seleccione...</option>
                      <?
                      /*$consu = "SELECT id_lista_precios, nombre FROM lista_precios;";
                      $resu = mysqli_query($link, $consu);
                      while ($row = mysqli_fetch_array($resu)) {
                        $id_lista_precios_ = $row['id_lista_precios'];
                        $nombre_ = $row['nombre'];
                      ?>
                        <option <? if ($id == $id_lista_precios_) { ?>selected<? } ?> value=<? echo $id_lista_precios_; ?>> <? echo $nombre_; ?></option>;
                      <?
                      }
                      */?>
                    </select> -->

                    <input type="text" class="form-control w-50" id="exampleInputEmail1" value="<?echo $nombre; ?>"  disabled>

                    <div class="form-check mt-3">
                      <input class="form-check-input" type="checkbox" name="precio_base" id="precio_base" value="1" id="defaultCheck1" <? if ($precio_base == "1") { ?>checked<? } ?>>
                      <label class="form-check-label" for="defaultCheck1">
                      Establece como Lista de Precios Base 
                      </label>
                    </div>

                    <div class="form-check mt-3 mb-3">
                      <input class="form-check-input" type="checkbox" name="muestra_ingreso_pedidos"	muestra_ingreso_pedidos" id="	muestra_ingreso_pedidos" value="1" id="defaultCheck1" <? if ($muestra_ingreso_pedidos == "1") { ?>checked<? } ?>>
                      <label class="form-check-label" for="defaultCheck1">
                      Muestra los Precios en la toma de pedidos.
                      </label>
                    </div>


                    <div class="container">
                      <div class="row">
                      <div class="col-md-6 col-sm-12">
                        <label for="nombre">CILINDRO DE 2 KILOS :</label>
                        <input type="number" class="form-control w-50" step="1" id="comision2" aria-describedby="texto_nombre" name="valor_2" value="<?php echo $valor_2 ?>" maxlength="50">

                        <label for="nombre">CILINDRO DE 5 KILOS :</label>
                        <input type="number" class="form-control w-50" step="1" id="comision5" aria-describedby="texto_nombre" name="valor_5" value="<?php echo $valor_5 ?>" maxlength="50">

                        <label for="nombre">CILINDRO DE 11 KILOS :</label>
                        <input type="number" class="form-control w-50" step="1" id="comision11" aria-describedby="texto_nombre" name="valor_11" value="<?php echo $valor_11 ?>" maxlength="50">
                        </div>
                        <div class="col-md-6 col-sm-12">
                        <label for="nombre">CILINDRO DE 15 KILOS :</label>
                        <input type="number" class="form-control w-50" step="1" id="comision15" aria-describedby="texto_nombre" name="valor_15" value="<?php echo $valor_15 ?>" maxlength="50">

                        <label for="nombre">CILINDRO DE 45 KILOS :</label>
                        <input type="number" class="form-control w-50" step="1" id="comision45" aria-describedby="texto_nombre" name="valor_45" value="<?php echo $valor_45 ?>" maxlength="50">

                        <label for="nombre">CILINDRO H15 ALUMINIO :</label>
                        <input type="number" class="form-control w-50" step="1" id="comisionH12" aria-describedby="texto_nombre" name="valor_h15_aluminio" value="<?php echo $valor_h15_aluminio ?>" maxlength="50">
                        </div>
                        <div class="col-md-6 col-sm-12">
                        <label for="nombre">CILINDRO H15 FIERRO :</label>
                        <input type="number" class="form-control w-50" step="1" id="comisionH12" aria-describedby="texto_nombre" name="valor_h15_fierro" value="<?php echo $valor_h15_fierro ?>" maxlength="50">

                        <label for="nombre">CILINDRO DE 5 KILOS CATALITICO :</label>
                        <input type="number" class="form-control w-50" step="1" id="comisionH12" aria-describedby="texto_nombre" name="valor_5_catalitico" value="<?php echo  $valor_5_catalitico ?>" maxlength="50">

                        <label for="nombre">CILINDRO DE 11 KILOS CATALITICO :</label>
                        <input type="number" class="form-control w-50" step="1" id="comisionH12" aria-describedby="texto_nombre" name="valor_11_catalitico" value="<?php echo  $valor_11_catalitico ?>" maxlength="50">

                        </div>
                        <div class="col-md-6 col-sm-12">
                        <label for="nombre">CILINDRO DE 15 KILOS CATALITICO :</label>
                        <input type="number" class="form-control w-50" step="1" id="comisionH12" aria-describedby="texto_nombre" name="valor_15_catalitico" value="<?php echo $valor_15_catalitico ?>" maxlength="50">

                        <label for="nombre">CILINDRO DE 45 KILOS CATALITICO :</label>
                        <input type="number" class="form-control w-50" step="1" id="comisionH12" aria-describedby="texto_nombre" name="valor_45_catalitico" value="<?php echo  $valor_45_catalitico ?>" maxlength="50">

                          </div>
                        </div>
                      </div>
                   

                  </div>
                  <button type="submit" class="btn btn-primary mb-3">Actualizar</button>
                </div>
              </div>
            </form>
            <hr>
            <table class="table table-hover mt-1">
              <thead class="thead-light">
                <tr>
                  <th scope="col" ><small>Edit</small></th>
                  <th scope="col"><small>Canal Ventas</small></th>
                  <th scope="col"><small>2 KILOS</small></th>
                  <th scope="col"><small>5 KILOS</small></th>
                  <th scope="col"><small>11 KILOS</small></th>
                  <th scope="col"><small>15 KILOS</small></th>
                  <th scope="col"><small>45 KILOS</small></th>
                  <th scope="col"><small>H15 ALUMINIO</small></th>
                  <th scope="col"><small>H15 FIERRO</small></th>
                  <th scope="col"><small>5 KILOS 
                    CATALITICO</small></th>
                    <th scope="col"><small>11 KILOS 
                    CATALITICO</small></th>
                    <th scope="col"><small>15 KILOS 
                    CATALITICO</small></th>
                    <th scope="col"><small>45 KILOS 
                    CATALITICO</small></th>

              </thead>
              <tbody>
                <?

                $numero_linea = 0;

                $query = "SELECT  p.id_precio_cilindros ,  p.id_cliente ,  p.id_localidad ,  p.id_lista_precios ,  p.precio_base ,  p.muestra_ingreso_pedidos ,  p.valor_2 ,  p.valor_5 ,  p.valor_5_catalitico ,  p.valor_11 ,  p.valor_11_catalitico ,  p.valor_15 ,  p.valor_15_catalitico ,  p.valor_45 ,  p.valor_45_catalitico ,  p.valor_h15_aluminio ,  p.valor_h15_fierro ,l.nombre  FROM  precio_cilindros p INNER JOIN lista_precios l ON p.id_lista_precios = l.id_lista_precios;";

                $result = mysqli_query($link, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                  $nombre_ = $row["nombre"];
                  $id_ = $row["id_lista_precios"];
                  $valor_2_ = $row["valor_2"];
                  $valor_5_ = $row["valor_5"];
                  $valor_11_ = $row["valor_11"];
                  $valor_15_ = $row["valor_15"];
                  $valor_45_ = $row["valor_45"];
                  $valor_h15_aluminio_ = $row["valor_h15_aluminio"];
                  $valor_h15_fierro_ = $row["valor_h15_fierro"];
                  $valor_5_catalitico_ = $row["valor_5_catalitico"];
                  $valor_11_catalitico_ = $row["valor_11_catalitico"];
                  $valor_15_catalitico_ = $row["valor_15_catalitico"];
                  $valor_45_catalitico_ = $row["valor_45_catalitico"];

              
                  $numero_linea += 1;

                ?>
                  <tr>

                    <td class="text-center">
                      <button type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='actualiza_precios.php?id=<? echo $id_ ?>&edita=<?php echo 1 ?>';"><span class="d-block"><i class="far fa-edit" style="color:white;"></i></span></button>
                    </td>
                    
                
                    <td><small><?php echo $nombre_?></small> </td>
                    <td><small><?php echo number_format($valor_2_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_5_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_11_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_15_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_45_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_h15_aluminio_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_h15_fierro_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_5_catalitico_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_11_catalitico_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_15_catalitico_)  ?></small> </td>
                    <td><small><?php echo number_format($valor_45_catalitico_)  ?></small> </td>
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