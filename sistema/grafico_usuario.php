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

  if (trim($fecha2) == "") {
    $fecha2 = date("Y-m-d");
  }

  include("library/abre_coneccion.php");

  function total_kilos_usuario_historico($id_usuario, $fecha_inicio_busca, $fecha_termino_busca, $link)
{
    $query = "SELECT  b.cantidad_2,b.cantidad_5,b.cantidad_11,b.cantidad_15,b.cantidad_45,b.cantidad_h15_aluminio,b.cantidad_h15_fierro FROM pedido_historico a, pedido_detalle_historico b WHERE a.id_pedido=b.id_pedido AND a.estado=3 AND a.id_usuario='$id_usuario' ";
    if (trim( $fecha_inicio_busca) != "--") {
      $query = $query . " AND fecha_hora_crea>='$fecha_inicio_busca 00:00:01' ";
    }
    if (trim($fecha_termino_busca) != "--") {
      $query = $query . " AND fecha_hora_crea<='$fecha_termino_busca 23:59:59' ";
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
function total_pedidos_anulados_usuario_historico($id_usuario, $fecha_inicio_busca, $fecha_termino_busca, $link)
{
    $query2 = "SELECT count(id_pedido) as total_pedidos FROM pedido_historico WHERE estado=5 AND id_usuario='$id_usuario' ";
    if (trim($fecha_inicio_busca) != "--") {
        $query2 = $query2 . " AND fecha_hora_crea>='$fecha_inicio_busca 00:00:01' ";
    }
    if (trim($fecha_termino_busca) != "--") {
        $query2 = $query2 . " AND fecha_hora_crea<='$fecha_termino_busca 23:59:59' ";
    }
    $result2 = mysqli_query($link, $query2);
    if ($row2 = mysqli_fetch_object($result2)) {
        $total_pedidos_anulados = $row2->total_pedidos;
    }
    return $total_pedidos_anulados;
}

  function total_pedidos_usuario_historico($id_usuario, $fecha_inicio_busca, $fecha_termino_busca, $link)
{
    $query2 = "SELECT count(id_pedido) as total_pedidos FROM pedido_historico WHERE estado=3 AND id_usuario='$id_usuario' ";
    if (trim($fecha_inicio_busca) != "--") {
        $query2 = $query2 . " AND fecha_hora_crea>='$fecha_inicio_busca 00:00:01' ";
    }
    if (trim($fecha_termino_busca) != "--") {
        $query2 = $query2 . " AND fecha_hora_crea<='$fecha_termino_busca 23:59:59' ";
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
            <h6><i class="fa-solid fa-file-lines"></i> INFORMES DEL SISTEMA - PEDIDOS POR USUARIO</h6>
          </div>
          <div class="card-body">
            <hr>
            <div class="text-center">
              <form name="fecha" action="grafico_usuario.php" method="POST">
                <div class="form-group row">
                  <label class="form-check-label">Fecha inicio</label>
                  <div class="col-sm-3">
                    <input type="date" class="form-control" id="fecha1" name="fecha1" value="<?php echo $fecha1; ?>" max="<?php echo $fechalimite; ?>">
                  </div>
                  <label class="form-check-label">Fecha Fin</label>
                  <div class="col-sm-3">
                    <input type="date" class="form-control" id="fecha2" name="fecha2" value="<?php echo $fecha2; ?>" max="<?php echo $fechalimite; ?>">
                  </div>
                  <button type="submit" class="btn btn-primary mb-2" name="">Filtrar</button>
                </div>
              </form>
            </div>

            <!-- INSERTAR GRAFICO DE COLUMNA PARA LA BUSQUEDA DE RANGO DE FECHAS -->


            <?php

            $query2 = "SELECT c.nombre as nombre ,c.id_usuario,SUM(a.cantidad_2 + a.cantidad_5 + a.cantidad_5_catalitico  + a.cantidad_11 + a.cantidad_11_catalitico + a.cantidad_15 + a.cantidad_15_catalitico + a.cantidad_45 + a.cantidad_45_catalitico + a.cantidad_h15_aluminio + a.cantidad_h15_fierro) as total_vendidos from pedido_detalle_historico a, pedido_historico b, usuarios c WHERE c.id_usuario = b.id_usuario and estado = 3 and b.id_pedido = a.id_pedido ";

            if (trim($fecha1) != "--") {
              $query2 = $query2 . " AND b.fecha_hora_crea>='$fecha1 00:00:01' ";
            }
            if (trim($fecha2) != "--") {
              $query2 = $query2 . " AND b.fecha_hora_crea<='$fecha2 23:59:59' ";
            }
            $query2 = $query2 . "GROUP by c.nombre,c.id_usuario order by c.nombre asc";
            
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
                  title: 'GRAFICO DE BARRA QUE INDICA EL TOTAL DE PEDIDOS HECHOS POR USUARIOS',
                 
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
            <table class="table table-hover mt-1 col-12 justify-content-center" id="tabla">
              <thead class="bg-info">
              <p class="text-center"><strong >CUADRO RESUMEN CON TOTAL DE CILINDROS ENTREGADOS MAS CILINDROS DE PEDIDOS ANULADOS</strong></p>
            
                <tr class="table-primary">
                  <th scope="col">Movil</th>
                  <th scope="col">Entregados</th>
                  <th scope="col">Kilos</th>
                  <th scope="col">Anulados</th>
                  <th scope="col">Total</th>
                </tr>
              </thead>
              <tbody class="justify-content-center">
                <?

                

                $result = mysqli_query($link, $query2);
                while ($row = mysqli_fetch_assoc($result)) {
                  $nombre = $row["nombre"];
                  $entregados = $row["total_vendidos"];
                  $valores = $row["total_valores"];
                  $id_usuario= $row["id_usuario"];

                  $kilos_entregados=total_kilos_usuario_historico($id_usuario,$fecha1,$fecha2,$link);

                  //while para mostrar cantidades de cilindros anulados

                  $queryAnulados = "SELECT c.nombre as nombre ,SUM(a.cantidad_2 + a.cantidad_5 + a.cantidad_5_catalitico + a.cantidad_11 + a.cantidad_11_catalitico + a.cantidad_15 + a.cantidad_15_catalitico + a.cantidad_45 + a.cantidad_45_catalitico + a.cantidad_h15_aluminio + a.cantidad_h15_fierro) as anulados from pedido_detalle_historico a, pedido_historico b, usuarios c WHERE c.id_usuario = b.id_usuario and estado = 5 and b.id_pedido = a.id_pedido  and nombre = '$nombre' ";
                  if (trim($fecha1) != "--") {
                    $queryAnulados = $queryAnulados . " AND b.fecha_hora_crea>='$fecha1 00:00:01' ";
                  }
                  if (trim($fecha2) != "--") {
                    $queryAnulados = $queryAnulados . " AND b.fecha_hora_crea<='$fecha2 23:59:59' ";
                  }
                  $queryAnulados = $queryAnulados . "GROUP by c.nombre order by c.nombre asc";
                  //echo "pedidos Anulados - ".$queryAnulados;
                
                  $resultAnulados = mysqli_query($link, $queryAnulados);
                  if ($rowAnulados = mysqli_fetch_assoc($resultAnulados)) {
                    $anulados = $rowAnulados["anulados"];
                  }
                  $total = $entregados + $anulados;
                  $porcentaje = (($anulados * 100) / $total);
                  $totalEntregados = $entregados + $totalEntregados;
                  $total_kilos_entregados = $kilos_entregados + $total_kilos_entregados;
                  $totalAnulados = $anulados + $totalAnulados;
                  $totalPorcentaje = $porcentaje + $totalPorcentaje;
                  $totalTotales = $total + $totalTotales;
                ?>
                  <td><?php echo $nombre; ?></td>
                  <td><?php echo number_format($entregados); ?></td>
                  <td><?php echo number_format($kilos_entregados); ?></td>
                  <td><?php echo number_format($anulados)  . " - " . round($porcentaje) . "%"; ?></td>
                  <td><?php echo number_format($total) ; ?></td>
                  </tr>
                <?php }  ?>
                </tr>
                <tr class="table-primary">
                  <td>Totales</td>
                  <td><?php echo number_format($totalEntregados) ; ?></td>
                  <td><?php echo number_format($total_kilos_entregados) ; ?></td>
                  <td><?php echo number_format($totalAnulados)  . " - " . round($totalPorcentaje) . "%"; ?></td>
                  <td><?php echo number_format($totalTotales) ; ?></td>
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