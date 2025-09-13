<?php
$link=mysqli_connect("localhost","sysga_admin","erp110972","sysga_demo");

$query  = "SELECT * FROM parametros";
$result = mysqli_query($link,$query);
if ($row = mysqli_fetch_assoc($result)) 
{
$impresion_horario_linea1 =$row["impresion_horario_linea1"];
$impresion_horario_linea2 =$row["impresion_horario_linea2"];
$impresion_horario_linea3 =$row["impresion_horario_linea3"];
$impresion_publicidad_linea1 = $row["impresion_publicidad_linea1"];
$impresion_publicidad_linea2 = $row["impresion_publicidad_linea2"];
$impresion_publicidad_linea3 = $row["impresion_publicidad_linea3"];
$impresion_publicidad_linea4 = $row["impresion_publicidad_linea4"];
$p_imprime_ticket_entrega = $row["p_imprime_ticket_entrega"];
$p_imprime_lista_precios = $row["p_imprime_lista_precios"];
$p_imprime_lista_precios_distribuidor = $row["p_imprime_lista_precios_distribuidor"];
$p_imprime_nueva_boleta_distribuidor = $row["p_imprime_nueva_boleta_distribuidor"];
$p_imprime_descuento_promocion = $row["p_imprime_descuento_promocion"];
$p_numero_copias_venta_local = $row["p_numero_copias_venta_local"];
$p_numero_copias_rendicion_chofer = $row["p_numero_copias_rendicion_chofer"];
$p_numero_copias_rendicion_distribuidora = $row["p_numero_copias_rendicion_distribuidora"];
$p_imprime_boleta_al_grabar = $row["p_imprime_boleta_al_grabar"];

}
?>