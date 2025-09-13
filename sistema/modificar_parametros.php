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

  <script>
    function checkRut(rut) {
      // Despejar Puntos
      var valor = rut.value.replace('.', '');
      // Despejar Guión
      valor = valor.replace('-', '');

      // Aislar Cuerpo y Dígito Verificador
      cuerpo = valor.slice(0, -1);
      dv = valor.slice(-1).toUpperCase();

      // Formatear RUN
      rut.value = cuerpo + '-' + dv

      // Si no cumple con el mínimo ej. (n.nnn.nnn)
      if (cuerpo.length < 7) {
        rut.setCustomValidity("RUT Incompleto");
        return false;
      }

      // Calcular Dígito Verificador
      suma = 0;
      multiplo = 2;

      // Para cada dígito del Cuerpo
      for (i = 1; i <= cuerpo.length; i++) {

        // Obtener su Producto con el Múltiplo Correspondiente
        index = multiplo * valor.charAt(cuerpo.length - i);

        // Sumar al Contador General
        suma = suma + index;

        // Consolidar Múltiplo dentro del rango [2,7]
        if (multiplo < 7) {
          multiplo = multiplo + 1;
        } else {
          multiplo = 2;
        }

      }

      // Calcular Dígito Verificador en base al Módulo 11
      dvEsperado = 11 - (suma % 11);

      // Casos Especiales (0 y K)
      dv = (dv == 'K') ? 10 : dv;
      dv = (dv == 0) ? 11 : dv;

      // Validar que el Cuerpo coincide con su Dígito Verificador
      if (dvEsperado != dv) {
        rut.setCustomValidity("RUT Inválido");
        return false;
      }

      // Si todo sale bien, eliminar errores (decretar que es válido)
      rut.setCustomValidity('');
    }
  </script>

  <?php
  include("library/abre_coneccion.php");
  include("library/funciones_sistema.php");
  include("library/parametros.php");
  $link = Conectarse();

  $graba = $_POST["graba"];

  $tipo_acceso = "accesar";
  if ($graba == 1) {
    $tipo_acceso = "grabar";
  }

  // ************************
  //  ACTUALIZA FACTOR CALCULO VOLUMETRICO
  // ************************
  if ($graba == 1) {
    // Variables POST
    $impresion_horario_linea1 = $_POST["impresion_horario_linea1"];
    $impresion_horario_linea2 = $_POST["impresion_horario_linea2"];
    $impresion_horario_linea3 = $_POST["impresion_horario_linea3"];
    if ($impresion_horario_linea1 == "") {
      $impresion_horario_linea1 = null;
    }
    if ($impresion_horario_linea2 == "") {
      $impresion_horario_linea2 = null;
    }
    if ($impresion_horario_linea3 == "") {
      $impresion_horario_linea3 = null;
    }

    $impresion_publicidad_linea1 = $_POST["impresion_publicidad_linea1"];
    $impresion_publicidad_linea2 = $_POST["impresion_publicidad_linea2"];
    $impresion_publicidad_linea3 = $_POST["impresion_publicidad_linea3"];
    $impresion_publicidad_linea4 = $_POST["impresion_publicidad_linea4"];

    if ($impresion_publicidad_linea1  == "") {
      $impresion_publicidad_linea1  = null;
    }
    if ($impresion_publicidad_linea2 == "") {
      $impresion_publicidad_linea2  = null;
    }
    if ($impresion_publicidad_linea3  == "") {
      $impresion_publicidad_linea3  = null;
    }
    if ($impresion_publicidad_linea4  == "") {
      $impresion_publicidad_linea4  = null;
    }
  

    $p_imprime_ticket_entrega  = $_POST["p_imprime_ticket_entrega"];
    $p_imprime_lista_precios = $_POST["p_imprime_lista_precios"];
    $p_imprime_lista_precios_distribuidor = $_POST["p_imprime_lista_precios_distribuidor"];
    $p_imprime_nueva_boleta_distribuidor = $_POST["p_imprime_nueva_boleta_distribuidor"];
    $p_imprime_descuento_promocion = $_POST["p_imprime_descuento_promocion"];


    if ($p_imprime_ticket_entrega == "") {
      $p_imprime_ticket_entrega = 0;
    }
    if ($p_imprime_lista_precios == "") {
      $p_imprime_lista_precios = 0;
    }
    if ($p_imprime_lista_precios_distribuidor  == "") {
      $p_imprime_lista_precios_distribuidor = 0;
    }
    if (  $p_imprime_nueva_boleta_distribuidor== "") {
      $p_imprime_nueva_boleta_distribuidor = 0;
    }
    if ( $p_imprime_descuento_promocion== "") {
      $p_imprime_descuento_promocion= 0;
    }

    $p_numero_copias_venta_local= $_POST["p_numero_copias_venta_local"];
    $p_numero_copias_rendicion_chofer= $_POST["p_numero_copias_rendicion_chofer"];
    $p_numero_copias_rendicion_distribuidora= $_POST["p_numero_copias_rendicion_distribuidora"];

    $p_imprime_boleta_al_grabar =$_POST["p_imprime_boleta_al_grabar"];
    if ( $p_imprime_boleta_al_grabar== "") {
      $p_imprime_boleta_al_grabar= 0;
    }


    $query = "UPDATE parametros SET impresion_horario_linea1 = $impresion_horario_linea1 ,impresion_horario_linea2 = $impresion_horario_linea2 , impresion_horario_linea3 = $impresion_horario_linea3 , impresion_publicidad_linea1 = $impresion_publicidad_linea1 ,  impresion_publicidad_linea2 = $impresion_publicidad_linea2 , impresion_publicidad_linea3 = $impresion_publicidad_linea3 , impresion_publicidad_linea4 = $impresion_publicidad_linea4 , p_imprime_ticket_entrega =  $p_imprime_ticket_entrega, p_imprime_lista_precios = $p_imprime_lista_precios , p_imprime_lista_precios_distribuidor = $p_imprime_lista_precios_distribuidor , p_imprime_nueva_boleta_distribuidor = $p_imprime_nueva_boleta_distribuidor , p_imprime_descuento_promocion = $p_imprime_descuento_promocion ,p_numero_copias_venta_local = $p_numero_copias_venta_local ,
    p_numero_copias_rendicion_chofer = $p_numero_copias_rendicion_chofer , p_numero_copias_rendicion_distribuidora = $p_numero_copias_rendicion_distribuidora , p_imprime_boleta_al_grabar = $p_imprime_boleta_al_grabar ";
    $result = mysqli_query($link, $query);
  
    $recorded = 1;

    $img = $_FILES['imagen']['name'];
    $imagen = $_FILES['imagen']['tmp_name'];

    if (trim($img) != "") {
      $extencion = strtolower(strrchr($img, "."));
      if ($extencion != ".jpg" && $extencion != ".gif" && $extencion != ".jpeg" && $extencion != ".png" ) {
        $error = 1;
        $recorded = 0;
      }
     else {
        $calidad = 100;
        $destino = "../logotipo.jpg";
        image_createThumb($imagen, $destino, 800, 600, $calidad);
      }
    }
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

        <!-- CARD -->
        <div class="card mt-2 mb-2">
          <div class="card-header">
            <h6><i class="far fa-building"></i> Datos Empresa</h6>
          </div>
          <div class="card-body">
            <!-- **** FORM DATOS EMPRESA ***** -->
            <form name="datos" method="POST" action="modificar_parametros.php" ENCTYPE="multipart/form-data">
              <input type="hidden" name="graba" value="1">
              <? if ($recorded == 1) { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Registro Grabado!</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <? if ($error == 1) { ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong>Error! la imagen a subir debe ser de tipo jpg, gif o png</strong>
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              <? } ?>
              <div class="custom-file">
                <input type="file" name="imagen" class="custom-file-input" id="customFile">
                <label class="custom-file-label" for="customFile">Ingrese logotipo</label>
              </div>
              <?php
              $imagen = "../logotipo.jpg";
              clearstatcache(true, $imagen);
              if (file_exists($imagen)) {
              ?>
                <div class="card" style="width: 18rem;">
                  <img class="card-img-top" src="<?php echo $imagen ?>" alt="Logotipo">
                </div>
              <?
              }
              ?>
              <div class="mt-2">
              
                <hr>
             

                <b>Horarios de Atenci&oacute;n</b> - Impresi&oacute;n Boleta Local<br>
                <input type="text" class="form-control mt-3" size="40" maxlength="40" name="impresion_horario_linea1" value="<? echo $impresion_horario_linea1?>"><br>
                <input type="text" class="form-control" size="40" maxlength="40" name="impresion_horario_linea2" value="<? echo $impresion_horario_linea2?>"><br>
                <input type="text" class="form-control" size="40" maxlength="40" name="impresion_horario_linea3" value="<? echo $impresion_horario_linea3?>">
              </div>

          
              <hr>
            



              <div class="form-group mt-2">

                <b>Publicidad</b> - Impresi&oacute;n Boleta Local<br>
                <input type="text" class="form-control" size="40" maxlength="40" name="impresion_publicidad_linea1" value="<? echo $impresion_publicidad_linea1?>"><br>
                <input type="text" class="form-control" size="40" maxlength="40" name="impresion_publicidad_linea2" value="<? echo $impresion_publicidad_linea2?>"><br>
                <input type="text" class="form-control" size="40" maxlength="40" name="impresion_publicidad_linea3" value="<? echo $impresion_publicidad_linea3?>"><br>
                <input type="text" class="form-control" size="40" maxlength="40" name="impresion_publicidad_linea4" value="<? echo $impresion_publicidad_linea4?>">
                

                <hr>
              

                <div class="form-group form-inline mt-5 mb-5">

                  <div class="col-11">
                    <b>Imprime Ticket de Entrega</b> (Bodega)<br>
                    Imprime un resumen de la venta realizada en el local desp&uacute;es de imprimir la boleta al cliente.
                  </div>
                  <div class="col-1">
                   
                    <div class="custom-control custom-switch  form-check-inline">
                      <input type="checkbox" name ="p_imprime_ticket_entrega"
                      value="1" class="custom-control-input" id="option1" <? if ($p_imprime_ticket_entrega  == 1) { ?>checked<? } ?>>
                      <label class="custom-control-label" 
                      for="option1"></label>
                    </div>
                  </div>
                </div>

                <div class="form-group form-inline mt-5 mb-5">

                  <div class="col-11">
                    <b>Imprime Lista de Precios</b> (Boleta VENTA LOCAL)<br>
                    Imprime la lista de precios a continuaci&oacute;n de la venta en la boleta que se entrega al cliente en la venta local.

                  </div>
                  <div class="col-1">
                    <div class="custom-control custom-switch  form-check-inline">
                      <input type="checkbox" name ="p_imprime_lista_precios"
                      value="1" class="custom-control-input" id="option2" <? if ($p_imprime_lista_precios == 1) { ?>checked<? } ?>>
                      <label class="custom-control-label" 
                      for="option2"></label>
                    </div>
                  </div>

                </div>
                <div class="form-group form-inline mt-5 mb-5" >

                  <div class="col-11">
                    <b>Imprime Lista de Precios</b> (Comprobante CLIENTE MAYORISTA)<br>
                    <b>IMPORTANTE:</b> Solo toma efecto al utilizar la impresi&oacute;n del nuevo dise&ntilde;o<br>
                    Imprime la lista de precios a continuaci&oacute;n del detalle en la venta a Clientes Mayoristas.


                  </div>
                  <div class="col-1">
                    <div class="custom-control custom-switch  form-check-inline">
                      <input type="checkbox" name ="p_imprime_lista_precios_distribuidor"class="custom-control-input" value="1" id="option3"  <? if ($p_imprime_lista_precios_distribuidor == 1) { ?>checked<? } ?>>
                      <label class="custom-control-label" for="option3"></label>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline mt-5 mb-5">

                  <div class="col-11">
                    <b>NUEVO DISE&Ntilde;O DE IMPRESI&Oacute;N CLIENTE MAYORISTA</b><br>
                    Utiliza un nuevo dise&ntilde;o de impresi&oacute;n parecido a la boleta de venta de Local.
                  </div>
                  <div class="col-1">
                    <div class="custom-control custom-switch  form-check-inline">
                      <input type="checkbox" class="custom-control-input"
                      name="p_imprime_nueva_boleta_distribuidor" value="1" id="option4" <? if ($p_imprime_nueva_boleta_distribuidor == 1) { ?>checked<? } ?>>
                      <label class="custom-control-label" for="option4"></label>
                    </div>
                  </div>
                </div>

                <div class="form-group form-inline mt-5 mb-5">

                  <div class="col-11">
                    <b>Imprime Descuento Promoci&oacute;n</b> (Descuento Cliente Mayorista)<br>
                    Incluye el descuento de promoci&oacute;n que es la diferencia entre la lista de precios asignada al cliente mayorista y el precio base de la compa&ntilde;&iacute;a.
                  </div>
                  <div class="col-1">
                    <div class="custom-control custom-switch  form-check-inline">
                      <input type="checkbox" value="1" name="p_imprime_descuento_promocion" class="custom-control-input " id="option5" <? if ($p_imprime_descuento_promocion == 1) { ?>checked<? } ?>>
                      <label class="custom-control-label" for="option5"></label>
                    </div>
                  </div>
                </div>

                <hr>

                <div class="form-group mt-5 mb-5">

                  <div class="col-12 mb-5">
                    <b><b>N&uacute;mero de Copias de Impresi&oacute;n</b><br>
                      Ajusta el n&uacute;mero de copias en la impresi&oacute;n seg&uacute;n tipo de documento.
                  </div>


                  <div class="row ">
                    <div class="col-4 ">
                      <b><small>Comprobante Venta Local</small> </b>
                      <select class="custom-select w-25" id="inlineFormCustomSelect" name="p_numero_copias_venta_local">
                        <option <? if ($p_numero_copias_venta_local == 1) { ?>selected<? } ?> value="1">1</option>
                        <option <? if ($p_numero_copias_venta_local == 2) { ?>selected<? } ?> value="2">2</option>
                      </select>
                    </div>
                    <div class="col-4 ">
                      <b> <small>Comprobante Rendici&oacute;n Choferes </small></b>
                      <select class="custom-select w-25" id="inlineFormCustomSelect" name="p_numero_copias_rendicion_chofer">
                        <option <? if ($p_numero_copias_rendicion_chofer == 1) { ?>selected<? } ?>  value="1">1</option>
                        <option <? if ($p_numero_copias_rendicion_chofer == 2) { ?>selected<? } ?>  value="2">2</option>
                      </select>
                    </div>
                    <div class="col-4 ">
                      <b><small> Comprobante Rendici&oacute;n Distribuidoras </small></b>
                      <select class="custom-select w-25" id="inlineFormCustomSelect" name="p_numero_copias_rendicion_distribuidora">
                        <option <? if ($p_numero_copias_rendicion_chofer == 1) { ?>selected<? } ?>  value="1">1</option>
                        <option <? if ($p_numero_copias_rendicion_chofer == 2) { ?>selected<? } ?>  value="2">2</option>
                      </select>
                      
                    </div>
                  </div>

                  <hr>

                  <div class="form-group form-inline mt-5 mb-5">

                    <div class="col-11">
                    <b>Imprime Boleta de Venta al momento de Grabar</b><br>
							 (Debe tener la impresora t&eacute;rmica ya instalada)
                    </div>
                    <div class="col-1">
                      <div class="custom-control custom-switch  form-check-inline">
                        <input type="checkbox" 
                        name ="p_imprime_boleta_al_grabar" 
                        value="1" class="custom-control-input " id="option6"  <? if ($p_imprime_boleta_al_grabar == 1) { ?>checked<? } ?>>
                        <label class="custom-control-label" 
                    
                        for="option6"></label>
                      </div>
                    </div>
                  </div>



                </div>
              </div>
              
              <button type="submit" type="button" class="btn btn-primary mb-3 btn-lg btn-block">Actualizar Datos</button>
          
            </form>
            
            <!-- ***** FIN FORM ******* -->
          </div>
        </div>
        <!-- FIN CARD -->
      </div>
      <!-- CONTENIDO -->
    </div>
  </div>

  <script src="js/jquery-3.2.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>

</body>

</html>