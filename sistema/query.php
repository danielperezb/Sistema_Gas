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

  $fechalimite = date("Y-m-d");



 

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



  $graba = $_POST["graba"];
  if (trim($graba) == "") {
    $_POST["graba"];
  }


 
  // ************************************************************************
  if ($graba == 1) {

  $bases=$_POST["bases"];

  $total_registros = count($bases);
  for ($pos = 0; $pos < $total_registros; $pos++) {
  
  $link=mysqli_connect("localhost","sysga_admin","erp110972",$bases[$pos]);

  $query = $_POST["query"];
  $result = mysqli_query($link, $query);


  include("library/cierra_coneccion.php"); 
  }
  }
  // ************************************************************************

  // ************************************************************************
  //  EDITA DOCUMENTO
  // ************************************************************************

  // ************************************************************************


  // ************************************************************************
  ?>
  <div class="container-fluid_factura_compra">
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


        <div>
          <div class="card mt-1 h-100">
            <div class="card-header">
              <div class="row form-inline">
                <div class="col-4">
                  <h6><i class="fas fa-file-invoice-dollar"></i> Factura de Compra</h6>
                </div>
              </div>
            </div>

            <!-- ************ PESTAÑAS ************** -->


            <div class="card-body">
              <?
              // *****************************************************************************
              //                    PESTAÑA INGRESO DE DOCUMENTOS
              // *****************************************************************************

              ?>
              <form name="encabezado" method="POST" class="">
                <div class="row mb-3">

                 
                  <!-- ***************** AQUI VA EL ENCABEZADO DE LA FACTURA **********************-->


                  <!-- ***************** AQUI VA EL ENCABEZADO DE LA FACTURA **********************-->

                </div>
              </form>
            
              <!-- ********** FORM ********** -->
              <form name="datos" method="POST" action="query.php">
                <input type="hidden" name="id_factura_compra" value="<?php echo $id_factura_compra; ?>">
                <input type="hidden" name="graba" value="<?php echo 1; ?>">



                <div>
                  <select multiple class="form-control" id="bases" name="bases[]">
                    <?
                    $link=mysqli_connect("localhost","sysga_admin","erp110972","sysga_demo");

                    $consu = "SELECT id_base_dato,nombre FROM base_dato;";
                    $resu = mysqli_query($link, $consu);
                    while ($row = mysqli_fetch_array($resu)) {
                      $id_base_dato_ = $row['id_base_dato'];
                      $nombre_ = $row['nombre'];
                    ?>
                      <option <? if ($id_marca == $id_base_dato_) { ?>selected<? } ?> value=<? echo $nombre_; ?>> <? echo $nombre_; ?></option>;
                    <?
                    }
                    ?>
                  </select>

                  
                </div>
                <div >
                      <label class="mt-3">Query</label>
                      <textarea class="form-control" type="text" id="query" rows="5" name="query" ><?php echo $query ?></textarea>

                    </div>
                <!-- ********** FIN FORM ********** -->

                <hr>
                <div class="row">
                  <div class="col-12">
                    <button type="submit" class="btn btn-success btn-block mt-3" >Graba Documento</button>
                  </div>
                </div>
               
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="js/jquery-3.2.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <? include("library/cierra_coneccion.php"); ?>
</body>

</html>