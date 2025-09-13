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
            <table class="table table-hover mt-1">
              <thead class="thead-light">
                <tr>
                  <th scope="col">ID</th>

                  <th scope="col">Nombre</th>
                  <th scope="col">Precio</th>

                </tr>
              </thead>

              <form name="datos" method="GET" class="was-validated" action="lista_precios.php">
                <input type="hidden" name="id_lista" value="<?php echo $id; ?>">
                <input type="hidden" name="graba_detalle" value="<?php echo 1; ?>">
                <?
                $num = 1;
                $query = "SELECT `id_producto`, `nombre` FROM `producto` ORDER BY nombre ";
                $result = mysqli_query($link, $query);
               
                while ($row = mysqli_fetch_assoc($result)) {
                  $id_ = $row["id_producto"];
                
                  $nombre_ = $row["nombre"];


                  $query3 ="SELECT `fecha`,id_producto FROM `lista_precios_detalle` WHERE id_lista_precios = $id ORDER BY fecha DESC LIMIT 0,1 ";
                  $result3 = mysqli_query($link, $query3);
                  $row3 = mysqli_fetch_assoc($result3);
                  $fecha_ = $row3["fecha"];

                  if ($fecha_ == ""){
                    $fecha_ = date("Y-m-d");
                  }
                  
                  $query2 = "SELECT precio FROM `lista_precios_detalle` WHERE id_lista_precios = $id and id_producto = $id_ and fecha = '$fecha_'";
                  $result2 = mysqli_query($link, $query2);
                  $row2 = mysqli_fetch_assoc($result2);
                  $precio_ = $row2["precio"];
                
                ?>


                  <input type="hidden" name="id_producto<?php echo $id_; ?>" value="<?php echo $id_; ?>">
                  <tr>

                    <th scope="row"><?php echo $id_ ?></th>


                    <td><?php echo $nombre_ ?></td>

                    <td>
                      <div style="text-align:center;">
                        <input type="number" class="form-control w-25" id="producto" aria-describedby="texto_nombre" name="precio<?php echo $id_; ?>" value="<?php echo $precio_; ?>" maxlength="50" min="0">
                      </div>
                    </td>

                  </tr>
                <?
                  $num++;
                }
                ?>


            </table>
          </div>
          <button type="submit" class="btn btn-primary mb-3">Grabar</button>
          </form>
        </div>
      </div>
      <!-- FIN CONFIGURACION -->
    </div>
    <!-- CONTENIDO  SELECT a.id_producto, a.nombre ,b.precio,b.fecha FROM producto a, lista_precios_detalle b where b.id_lista_precios = 42 ORDER BY nombre -->
  </div>



  <script src="js/jquery-3.2.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <? include("library/cierra_coneccion.php"); ?>
</body>

</html>