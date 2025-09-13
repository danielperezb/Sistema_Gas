<!DOCTYPE html>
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
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
</head>

<body>
  <?php

  $fechalimite = date("Y-m-d");

  $fecha1 = $_POST["fecha1"];
  if (trim($fecha1) == "") {
    $fecha1 = $_GET["fecha1"];
  }

  if (trim($fecha1) == "") {
    $fecha1 = date("Y-m-d");
  }

  $fecha2 = $_POST["fecha2"];
  if (trim($fecha2) == "") {
    $fecha2 = $_GET["fecha2"];
  }

  include("library/abre_coneccion.php");

  function total_kilos_usuario_historico($id_lista_precios, $fecha_inicio_busca, $link)
  {
    $query = "SELECT  b.cantidad_2,b.cantidad_5,b.cantidad_11,b.cantidad_15,b.cantidad_45,b.cantidad_h15_aluminio,b.cantidad_h15_fierro FROM pedido_historico a, pedido_detalle_historico b WHERE a.id_pedido=b.id_pedido AND a.estado=3 AND a.id_lista_precios='$id_lista_precios' ";
    if (trim($fecha_inicio_busca) != "--") {
      $query = $query . " AND fecha_hora_crea>='$fecha_inicio_busca 00:00:01' ";
    }
    $result = mysqli_query($link, $query);
    while ($row = mysqli_fetch_assoc($result)) {
      $cantidad_2            = $row["cantidad_2"];
      $cantidad_5            = $row["cantidad_5"];
      $cantidad_11           = $row["cantidad_11"];
      $cantidad_15           = $row["cantidad_15"];
      $cantidad_45           = $row["cantidad_45"];
      $cantidad_h15_aluminio = $row["cantidad_h15_aluminio"];
      $cantidad_h15_fierro   = $row["cantidad_h15_fierro"];

      $cantidad_2            = $cantidad_2 * 2;
      $cantidad_5            = $cantidad_5 * 5;
      $cantidad_11           = $cantidad_11 * 11;
      $cantidad_15           = $cantidad_15 * 15;
      $cantidad_45           = $cantidad_45 * 45;
      $cantidad_h15_aluminio = $cantidad_h15_aluminio * 15;
      $cantidad_h15_fierro   = $cantidad_h15_fierro * 15;


      $suma_kilos += $cantidad_2 + $cantidad_5 + $cantidad_11 + $cantidad_15 + $cantidad_45 + $cantidad_h15_fierro + $cantidad_h15_aluminio;
    }


    return $suma_kilos;
  }
  function total_pedidos_anulados_usuario_historico($id_usuario, $fecha_inicio_busca,  $link)
  {
    $query2 = "SELECT count(id_pedido) as total_pedidos FROM pedido_historico WHERE estado=5 AND id_usuario='$id_usuario' ";
    if (trim($fecha_inicio_busca) != "--") {
      $query2 = $query2 . " AND fecha_hora_crea>='$fecha_inicio_busca 00:00:01' ";
    }

    $result2 = mysqli_query($link, $query2);
    if ($row2 = mysqli_fetch_object($result2)) {
      $total_pedidos_anulados = $row2->total_pedidos;
    }
    return $total_pedidos_anulados;
  }

  function total_pedidos_usuario_historico($id_usuario, $fecha_inicio_busca,  $link)
  {
    $query2 = "SELECT count(id_pedido) as total_pedidos FROM pedido_historico WHERE estado=3 AND id_usuario='$id_usuario' ";
    if (trim($fecha_inicio_busca) != "--") {
      $query2 = $query2 . " AND fecha_hora_crea>='$fecha_inicio_busca 00:00:01' ";
    }
    $result2 = mysqli_query($link, $query2);
    if ($row2 = mysqli_fetch_object($result2)) {
      $total_pedidos_entregados = $row2->total_pedidos;
    }
    return $total_pedidos_entregados;
  }

  // PEDIDOS ENTREGADOS
  //$total_pedidos_entregados=total_pedidos_usuario_historico($id_usuario,$fecha_inicio_busca,$fecha_termino_busca,$link);
  //$suma_pedidos_entregados=$suma_pedidos_entregados+$total_pedidos_entregados;

  // PEDIDOS KILOS
  //$total_kilos_entregados=total_kilos_usuario_historico($id_usuario,$fecha_inicio_busca,$fecha_termino_busca,$link);
  //$suma_kilos_entregados=$suma_kilos_entregados+$total_kilos_entregados;

  // PEDIDOS ANULADOS
  //$total_pedidos_anulados=total_pedidos_anulados_usuario_historico($id_usuario,$fecha_inicio_busca,$fecha_termino_busca,$link);
  // $suma_pedidos_anulados=$suma_pedidos_anulados+$total_pedidos_anulados;

  //$total_usuario=$total_pedidos_entregados+$total_pedidos_anulados;



  // SEGURIDAD
  $link = Conectarse();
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
      <div class="col-lg-9 col-xl-10 pb-5 mb-2">

        <!-- BARRA NAVEGACION -->
        <!-- FIN BARRA NAVEGACION -->

        <!-- CONFIGURACION -->
        <div class="card mt-3">
          <div class="card-header">
            <h6><i class="fa-solid fa-file-lines"></i> INFORMES DEL SISTEMA - DIARIO LINEA 800</h6>
          </div>
          <div class="card-body">
            <hr>
            <div class="text-center">
              <form name="fecha" action="grafico_linea_800.php" method="POST">
                <div class="form-group row">
                  <label class="form-check-label">Fecha inicio</label>
                  <div class="col-sm-3">
                    <input type="date" class="form-control" id="fecha1" name="fecha1" value="<?php echo $fecha1; ?>" max="<?php echo $fechalimite; ?>">
                  </div>
                  <button type="submit" class="btn btn-primary mb-2" name="">Filtrar</button>
                </div>
              </form>
            </div>

            <!-- INSERTAR GRAFICO DE COLUMNA PARA LA BUSQUEDA DE RANGO DE FECHAS -->


            <?php

            $query2 = "SELECT d.nombre as nombre ,SUM(a.cantidad_2 + a.cantidad_5 + a.cantidad_5_catalitico  + a.cantidad_11 + a.cantidad_11_catalitico + a.cantidad_15 + a.cantidad_15_catalitico + a.cantidad_45 + a.cantidad_45_catalitico + a.cantidad_h15_aluminio + a.cantidad_h15_fierro) as total_vendidos, SUM(a.cantidad_2) as cantidad_2 ,SUM(a.cantidad_5)as cantidad_5 ,SUM(a.cantidad_5_catalitico)as cantidad_5c ,SUM(a.cantidad_11)as cantidad_11  ,SUM(a.cantidad_11_catalitico)as cantidad_11c  ,SUM(a.cantidad_15) as cantidad_15 ,SUM(a.cantidad_15_catalitico) as cantidad_15c ,SUM(a.cantidad_45)as cantidad_45  ,SUM(a.cantidad_45_catalitico)as cantidad_45c  ,SUM(a.cantidad_h15_aluminio)as cantidad_h15a ,SUM(a.cantidad_h15_fierro)as cantidad_h15f from pedido_detalle_historico a, pedido_historico b, lista_precios c, chofer d WHERE c.id_lista_precios = b.id_lista_precios and estado = 3 and b.id_chofer = d.id_chofer and b.id_pedido = a.id_pedido and c.linea_800 = 1";

            if (trim($fecha1) != "--") {
              $query2 = $query2 . " AND b.fecha_hora_crea>='$fecha1 00:00:01' AND fecha_hora_crea<='$fecha1 23:59:59'";
            }
            $query2 = $query2 . "GROUP by d.nombre order by d.nombre asc";

            //echo "Query dimensional: $query2.<br>";
           
            $res2 = $link->query($query2);
            ?>
            <script type="text/javascript">
              google.charts.load('current', {
                packages: ['corechart']
              });
              google.charts.setOnLoadCallback(drawStuff);

              function drawStuff() {
                var data = new google.visualization.DataTable();
                data.addColumn('string', 'Usuario');
                data.addColumn('number', 'Cilindros entregados');
                data.addRows([
                  <?php
                  while ($fila2 = $res2->fetch_assoc()) {
                    echo "['" . $fila2["nombre"] . "', " . $fila2["total_vendidos"] . "],";
                  }
                  //['Work',     11]
                  ?>
                ]);

                var options = {
                  title: 'GRAFICO DE BARRA QUE INDICA EL TOTAL DE PEDIDOS DE CONDUCTORES HECHOS POR LINEA 800',

                  height: 500,
                  legend: 'none',
                  bar: {
                    groupWidth: '25%'
                  },
                  vAxis: {
                    gridlines: {
                      count: 5
                    },
                    textStyle: {
                      color: 'black'
                    }
                  },
                  titleTextStyle: {
                    color: '#004bd6'
                  },
                  colors: ['#0e61e4'],
                  is3D: true,
                  hAxis: {
                    textStyle: {
                      color: '#00159c',
                      fontFamily: 'arial'
                    },
                    style: {
                      fontFamily: 'century gothic'
                    }
                  }
                };

                var chart = new google.visualization.ColumnChart(document.getElementById('number_format_chart'));
                chart.draw(data, options);

                document.getElementById('format-select').onchange = function() {
                  options['vAxis']['format'] = this.value;
                  chart.draw(data, options);
                };
              };
            </script>


            <div id="number_format_chart" class="justify-content-center align-content-center"></div>
            <table class="table table-hover mt-1 col-12 justify-content-center table table-bordered" id="tabla">
              <thead class="bg-info">
                <p class="text-center"><strong>CUADRO RESUMEN CON TOTAL DE CILINDROS ENTREGADOS</strong></p>

                <tr class="table-primary">

                  <th> <small>Nombre</small></th>
                  <th colspan='2' class="text-center"><small>2N</small> </th>
                  <th colspan='2' class="text-center"><small>5N</small></th>
                  <th colspan='2' class="text-center"><small>5C</small></th>
                  <th colspan='2' class="text-center"><small>11N</small></th>
                  <th colspan='2' class="text-center"><small>11C</small></th>
                  <th colspan='2' class="text-center"><small>15N</small></th>
                  <th colspan='2' class="text-center"><small>15C</small></th>
                  <th colspan='2' class="text-center"><small>45N</small></th>
                  <th colspan='2' class="text-center"><small>45C</small></th>
                  <th colspan='2' class="text-center"><small>H15A</small></th>
                  <th colspan='2' class="text-center"><small>H15F</small></th>
                  <th><small>Total UN</small></th>
                  <th><small>Total KG</small></th>
                </tr>
              </thead>
              <tbody class="justify-content-center">
                <?

                
                $result = mysqli_query($link, $query2);
                while ($row = mysqli_fetch_assoc($result)) {
                  $nombre = $row["nombre"];
               
                  $id_usuario = $row["id_lista_precios"];
                  $cantidad_2 =  $row["cantidad_2"];
                  $cantidad_5 =  $row["cantidad_5"];
                  $cantidad_5c =  $row["cantidad_5c"];

                  $cantidad_11 =  $row["cantidad_11"];
                  $cantidad_11c =  $row["cantidad_11c"];

                  $cantidad_15 =  $row["cantidad_15"];
                  $cantidad_15c =  $row["cantidad_15c"];

                  $cantidad_45 =  $row["cantidad_45"];
                  $cantidad_45c =  $row["cantidad_45c"];

                  $cantidad_h15a =  $row["cantidad_h15a"];
                  $cantidad_h15f =  $row["cantidad_h15f"];

                  $total_cantidad = $cantidad_2 +$cantidad_5 +$cantidad_5c +$cantidad_11 +$cantidad_11c +$cantidad_15 +$cantidad_15c +$cantidad_45 +$cantidad_45c +$cantidad_h15a +$cantidad_h15f;
              
                  
                  $kilos_2    =  $cantidad_2*2;
                  $kilos_5    =  $cantidad_5*5;
                  $kilos_5c   =  $cantidad_5c*5;

                  $kilos_11   =  $cantidad_11*11;
                  $kilos_11c  =  $cantidad_11c*11;
 
                  $kilos_15   =  $cantidad_15*15;
                  $kilos_15c  =  $cantidad_15c*15;

                  $kilos_45   =  $cantidad_45*45;
                  $kilos_45c  =  $cantidad_45c*45;

                  $kilos_h15a =  $cantidad_h15a*15;
                  $kilos_h15f =  $cantidad_h15f*15;

                  $total_kilos = $kilos_2 +$kilos_5 +$kilos_5c +$kilos_11 +$kilos_11c +$kilos_15 +$kilos_15c +$kilos_45 +$kilos_45c +$kilos_h15a +$kilos_h15f;

                  $total_cantidad_2    +=  $cantidad_2 ;

                  $total_cantidad_5    +=  $cantidad_5;
                  $total_cantidad_5c   +=  $cantidad_5c;

                  $total_cantidad_11   +=  $cantidad_11;
                  $total_cantidad_11c  +=  $cantidad_11c;
 
                  $total_cantidad_15   +=  $cantidad_15;
                  $total_cantidad_15c  +=  $cantidad_15c;

                  $total_cantidad_45   +=  $cantidad_45;
                  $total_cantidad_45c  +=  $cantidad_45c;

                  $total_cantidad_h15a +=  $cantidad_h15a;
                  $total_cantidad_h15f +=  $cantidad_h15f;


                  $total_kilos_2    +=  $kilos_2 ;

                  $total_kilos_5    +=  $kilos_5;
                  $total_kilos_5c   +=  $kilos_5c;

                  $total_kilos_11   +=  $kilos_11;
                  $total_kilos_11c  +=  $kilos_11c;
 
                  $total_kilos_15   +=  $kilos_15;
                  $total_kilos_15c  +=  $kilos_15c;

                  $total_kilos_45   +=  $kilos_45;
                  $total_kilos_45c  +=  $kilos_45c;

                  $total_kilos_h15a +=  $kilos_h15a;
                  $total_kilos_h15f +=  $cantidad_h15f;


                  $total_total_cantidad +=  $total_cantidad;

                  $total_total_kilos +=  $total_kilos;


                  //while para mostrar cantidades de cilindros anulados

                  $queryAnulados = "SELECT c.nombre as nombre ,SUM(a.cantidad_2 + a.cantidad_5 + a.cantidad_5_catalitico + a.cantidad_11 + a.cantidad_11_catalitico + a.cantidad_15 + a.cantidad_15_catalitico + a.cantidad_45 + a.cantidad_45_catalitico + a.cantidad_h15_aluminio + a.cantidad_h15_fierro) as anulados from pedido_detalle_historico a, pedido_historico b, usuarios c WHERE c.id_usuario = b.id_usuario and estado = 5 and b.id_pedido = a.id_pedido  and nombre = '$nombre' ";
                  if (trim($fecha1) != "--") {
                    $queryAnulados = $queryAnulados . " AND b.fecha_hora_crea>='$fecha1 00:00:01' ";
                  }
                  $queryAnulados = $queryAnulados . "GROUP by c.nombre order by c.nombre asc";
                  //echo "pedidos Anulados - ".$queryAnulados;

                  $resultAnulados = mysqli_query($link, $queryAnulados);
                  if ($rowAnulados = mysqli_fetch_assoc($resultAnulados)) {
                    $anulados = $rowAnulados["anulados"];
                  }
                 
                ?>
                  <td><small> <?php echo $nombre; ?></small></td>

                  <td><small><?php echo number_format($cantidad_2 ); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_2 ); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_5); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_5 ); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_5c); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_5c); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_11); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_11); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_11c); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_11c); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_15); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_15); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_15c); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_15c); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_45); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_45); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_45c); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_45c); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_h15a); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_h15a); ?> KG.</small> </td>

                  <td><small><?php echo number_format($cantidad_h15f); ?> Un.</small> </td>

                  <td class="table-secondary"><small><?php echo number_format($kilos_h15f); ?> KG.</small> </td>

                  <td><small><?php echo number_format($total_cantidad); ?> Un.</small> </td>
                  <td><small><?php echo number_format($total_kilos); ?> KG.</small> </td>


                  </tr>
                <?php }  ?>
                </tr>
                <tr class="table-primary">
                  <td><small>Totales</small> </td>
                  <td><small><?php echo number_format($total_cantidad_2 ); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_2); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_5); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_5); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_5c); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_5c); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_11); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_11); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_11c); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_11c); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_15); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_15); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_15c); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_15c); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_45); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_45); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_45c); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_45c); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_h15a); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_h15a); ?></small> </td>
                  <td><small><?php echo number_format($total_cantidad_h15f); ?></small> </td>
                  <td><small><?php echo number_format( $total_kilos_h15f); ?></small> </td>
                  <td><small><?php echo number_format($total_total_cantidad); ?></small> </td>
                  <td><small><?php echo number_format($total_total_kilos); ?></small> </td>
                </tr>
              </tbody>
            </table>
          </div>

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