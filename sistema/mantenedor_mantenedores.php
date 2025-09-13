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
  include("library/abre_coneccion.php");
  $link = Conectarse($identificador);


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



  $id_factura_compra = $_GET["id_factura_compra"];
  if (trim($id_factura_compra) == "") {
    $_POST["id_factura_compra"];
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

    $nombre_tabla = $_GET["nombre_tabla"];
    $primary_key = $_GET["primary_key"];


    $array_nombre_campo = explode(",", $_SESSION["session_nombre_campo"]);
    $array_tipo = explode(",", $_SESSION["session_tipo"]);
    $array_tabla = explode(",", $_SESSION["tabla"]);
    $array_listado = explode(",", $_SESSION["listado"]);



    $total_registros = count($array_tipo);

    for ($pos = 1; $pos < $total_registros; $pos++) {
      if ($pos != $posicion_elimina) {
        $id_item_list .= "," . $array_nombre_campo[$pos];
        $tipo_list .= "," . $array_tipo[$pos];
        $tabla_list .= "," . $array_tabla[$pos];
        $listado_list .= "," . $array_listado[$pos];
      }
    }

    $_SESSION["session_nombre_campo"] = $id_item_list;
    $_SESSION["session_tipo"] = $tipo_list;
    $_SESSION["tabla"] =  $tabla_list;
    $_SESSION["listado"] = $listado_list;
  }
  // ************************************************************************

  // ************************************************************************
  // MODIFICA CANTIDAD PRODUCTO
  // ************************************************************************

  $posicion_actualiza = $_GET["posicion_actualiza"];

  if ($posicion_actualiza != "") {
    // CONTROL DE ACCESO

    $array_tabla = explode(",", $_SESSION["tabla"]);
    $array_listado = explode(",", $_SESSION["listado"]);
    $array_tipo = explode(",", $_SESSION["session_tipo"]);
    $total_registros = count($array_tipo);


    for ($pos = 1; $pos < $total_registros; $pos++) {
      $modifica_cantidad = 0;

      $nuevo_tipo = ($array_tipo[$pos]);
      $nuevo_tabla = ($array_tabla[$pos]);
      $nuevo_listado = ($array_listado[$pos]);

      if ($pos == $posicion_actualiza) {

        $nombre_tabla = $_GET["nombre_tabla"];
        $primary_key = $_GET["primary_key"];
        $tipo = $_GET["tipo"];
        $tabla = $_GET["tabla"];
        $listado = $_GET["listado"];

        $nuevo_tipo = $tipo;
        $nuevo_tabla = $tabla;
        $nuevo_listado = $listado;
      }

      $tipo_list .= "," . $nuevo_tipo;
      $tabla_list .= "," . $nuevo_tabla;
      $listado_list .= "," . $nuevo_listado;
    }
    $_SESSION["session_tipo"] = $tipo_list;
    $_SESSION["listado"] = $listado_list;
    $_SESSION["tabla"] = $tabla_list;
  }
  // ************************************************************************

  // ************************************************************************
  // MODIFICA PRECIO UNITARIO NETO
  // ************************************************************************
  // ************************************************************************

  // ************************************************************************
  //  BUSCA PRODUCTO
  // ************************************************************************
  $busca = $_GET["busca"];
  if (trim($busca) == "") {
    $_POST["busca"];
  }

  if ($busca == 1) {

    $nombre_tabla = $_GET["nombre_tabla"];
    $primary_key = $_GET["primary_key"];

    $error_producto = "";
    $nombre_campo = $_GET["nombre_campo"];

    $array_nombre_campo = explode(",", $_SESSION["session_nombre_campo"]);
    $existe = array_search($nombre_campo, $array_nombre_campo);

    if ($existe == 0) {
      $_SESSION["session_nombre_campo"] .= "," . $nombre_campo;
      $_SESSION["session_tipo"] .= ",texto";
      $_SESSION["tabla"] .= ", ";
      $_SESSION["listado"] .= ", ";
    } else {
      $error_producto = 1;
    }
  }
  // ************************************************************************
  // ************************************************************************
  //  GRABA DOCUMENTO
  // ************************************************************************
  if ($graba == 1) {

    $nombre_tabla = $_GET["nombre_tabla"];
    $primary_key = $_GET["primary_key"];

    $array_nombre_campo = explode(",", $_SESSION["session_nombre_campo"]);
    $array_tabla = explode(",", $_SESSION["tabla"]);
    $array_listado = explode(",", $_SESSION["listado"]);
    $array_tipo = explode(",", $_SESSION["session_tipo"]);
    $total_registros = count($array_nombre_campo);

    $query1 = "DROP TABLE IF EXISTS $nombre_tabla ; \r\n \r\n";

    $query1 .="CREATE TABLE IF NOT EXISTS $nombre_tabla (`$primary_key` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, ";

    for ($pos = 1; $pos < $total_registros; $pos++) {

      $nombre = $array_nombre_campo[$pos];
      $tabla = $array_tabla[$pos];  
      $listado = $array_listado[$pos]; 
      $tipo = $array_tipo[$pos]; 
      
      switch ($array_tipo[$pos]) {
        case "tabla":

    $query1 .= " `$nombre` varchar(50) DEFAULT NULL ";

            break;
  
        case "texto":
  
  $query1 .= " `$nombre` TEXT DEFAULT NULL ";

            break;
  
        case "numero":

          $query1 .= " `$nombre` int($tabla) DEFAULT NULL ";
  
            break;
            
        case "cajatexto":
          $query1 .= " `$nombre` varchar($tabla) DEFAULT NULL ";

            break;
  
       }

       if($array_nombre_campo[$pos+1] != ""){
        $query1.= ",";
       }

     }
  
     $query1.= ") ENGINE=MyISAM DEFAULT CHARSET=latin1;";




    if (file_exists("mantenedores/" . $nombre_tabla . ".php")) {
      unlink("mantenedores/" . $nombre_tabla . ".php");
    }

    $arch = fopen("mantenedores/" . $nombre_tabla . ".php", "a+");

    $programa="<!doctype html>\n";
    $programa.="<html lang=".chr(34)."es".chr(34).">\n";
    $programa.="  <head>\n";
    $programa.="    <meta charset=".chr(34)."utf-8".chr(34).">\n";
    $programa.="    <meta name=".chr(34)."viewport".chr(34)." content=".chr(34)."width=device-width, initial-scale=1, shrink-to-fit=no".chr(34).">\n";
    $programa.="    <link rel=".chr(34)."stylesheet".chr(34)." href=".chr(34)."css/bootstrap.min.css".chr(34).">\n";
    $programa.="    <link rel=".chr(34)."stylesheet".chr(34)." href=".chr(34)."css/fontello.css".chr(34).">\n";
    $programa.="    <link rel=".chr(34)."stylesheet".chr(34)." href=".chr(34)."css/estilos.css".chr(34).">\n";
    $programa.="    <title>Mantenedor</title>\n";
    $programa.="    <link rel=".chr(34)."icon".chr(34)." href=".chr(34)."img/favicon.svg".chr(34)." type=".chr(34)."image/svg".chr(34)."/>\n";
    $programa.="    <script src=".chr(34)."https://kit.fontawesome.com/035c7ee9de.js".chr(34)." crossorigin=".chr(34)."anonymous".chr(34)."></script>    \n";
    $programa.="  </head>\n";
    $programa.="  <body>\n";
    $programa.="<?php\n";
    $programa.="include(".chr(34)."library/abre_coneccion.php".chr(34).");\n";
    $programa.="include (".chr(34)."library/seguridad.php".chr(34).");\n";
    $programa.="$"."link=Conectarse($"."identificador);\n";
    
    $programa.="$"."id=receive_var(".chr(34)."id".chr(34).");\n";
    $programa.="$"."graba=receive_var(".chr(34)."graba".chr(34).");\n";
    $programa.="$"."edita=receive_var(".chr(34)."edita".chr(34).");\n";
    $programa.="$"."elimina=receive_var(".chr(34)."elimina".chr(34).");\n";
    
    $programa.="$"."pagina_activa=receive_var(".chr(34)."pagina_activa".chr(34).");\n";
    
    $programa.="$"."tipo_acceso=".chr(34)."accesar".chr(34).";\n";
    $programa.="if ($"."graba==1){ $"."tipo_acceso =".chr(34)."grabar".chr(34).";}\n";
    $programa.="if ($"."edita==1){ $"."tipo_acceso =".chr(34)."editar".chr(34).";}\n";
    $programa.="if ($"."elimina==1){ $"."tipo_acceso =".chr(34)."eliminar".chr(34).";}\n";
    
    $programa.="// ************************************************************************\n";
    $programa.="// CONTROL DE ACCESO\n";
    $programa.="// ************************************************************************\n";
    $programa.="if (controla_acceso(37,".chr(34)."accesar".chr(34).",$"."id_usuario,$"."link)==0)\n";
    $programa.="{?>\n";
    $programa.="  <META HTTP-EQUIV=".chr(34)."REFRESH".chr(34)." CONTENT=".chr(34)."0;URL=acceso_negado.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>".chr(34).">  \n";
    $programa.=" <?\n";
    $programa.="  exit();\n";
    $programa.="}\n";
    $programa.="// ************************************************************************\n";
    
    $programa.="// ************************************************************************\n";
    $programa.="//  GRABA REGISTRO\n";
    $programa.="// ************************************************************************\n";

    $programa.="if ($"."graba==1)\n";
    $programa.="{\n";
    $programa.=" // Variables POST \n";


 


  for ($pos = 1; $pos < $total_registros; $pos++) {
    
    $nombre_campo = ($array_nombre_campo[$pos]);
    
   $programa.="$"."$nombre_campo=$"."_POST[".chr(34)."$nombre_campo".chr(34)."]; \n"; 
   
  }
  $programa.=" if (trim($"."id) == ".chr(34)."".chr(34).")\n";
  $programa.="{ \n";
  $programa.="$"."query=".chr(34)."INSERT INTO $nombre_tabla (";

  for ($pos = 1; $pos < $total_registros; $pos++) {
    
    $nombre_campo = ($array_nombre_campo[$pos]);
    
   $programa.="$nombre_campo";
   if($array_nombre_campo[$pos+1] != ""){
    $programa.=",";
   }
   
  }
  $programa.=") VALUES (";

  for ($pos = 1; $pos < $total_registros; $pos++) {
   
  $nombre_campo = ($array_nombre_campo[$pos]);
    
   $programa.="'$"."$nombre_campo'";

   if($array_nombre_campo[$pos+1] != ""){
    $programa.=",";
   }
   
  }

  $programa.=")".chr(34).";\n";
  $programa.="$"."result=mysqli_query($"."link,$"."query);\n";
  $programa.="}\n";
  $programa.="else\n";
  $programa.="{\n";
    
  $programa.="$"."query=".chr(34)."UPDATE $nombre_tabla SET ";
 
  for ($pos = 1; $pos < $total_registros; $pos++) {
   
  $nombre_campo = ($array_nombre_campo[$pos]);
    
   $programa.="$nombre_campo ='$"."$nombre_campo' ";

   if($array_nombre_campo[$pos+1] != ""){
    $programa.=",";
   }
   
  }

  $programa.="WHERE $primary_key=$"."id".chr(34).";\n";

  $programa.="$"."result=mysqli_query($"."link,$"."query);\n";
  $programa.=" }\n";

  $programa.="// Limpia Variables\n";
  $programa.="$"."recorded=1;\n";

  for ($pos = 1; $pos < $total_registros; $pos++) {
   
    $nombre_campo = ($array_nombre_campo[$pos]);
      
    $programa.="$"."$nombre_campo=".chr(34)."".chr(34).";\n";
  
    }

    $programa.="}\n";
    $programa.="// ************************************************************************\n";

    $programa.="// ************************************************************************\n";
    $programa.="//  ELIMINA REGISTRO  \n";
    $programa.="// ************************************************************************\n";
    $programa.="if ($"."elimina==1)\n";
    $programa.="{\n";

      $programa.="$"."query=".chr(34)."DELETE FROM $nombre_tabla WHERE $primary_key =$"."id".chr(34).";\n";
      $programa.="$"."result=mysqli_query($"."link,$"."query);\n";
      $programa.="$"."delete=1;\n";
      $programa.="$"."id=".chr(34)."".chr(34).";\n";
      $programa.="}\n";
      $programa.="// ************************************************************************\n";

      $programa.="// ************************************************************************\n";
      $programa.="//  RECUPERA DATOS SEGUN ID\n";
      $programa.="// ************************************************************************\n";

      $programa.="$"."query=".chr(34)."SELECT $primary_key";

      for ($pos = 1; $pos < $total_registros; $pos++) {
    
        $nombre_campo = ($array_nombre_campo[$pos]);
        
       $programa.="$nombre_campo";
       
       if($array_nombre_campo[$pos+1] != ""){
        $programa.=",";
       }
       
      }
     
      $programa.=" FROM $nombre_tabla WHERE $primary_key='$"."id'".chr(34).";\n";

      $programa.="$"."result=mysqli_query($"."link,$"."query);\n";
      $programa.="if ($"."row = mysqli_fetch_assoc($"."result))\n";
      $programa.="{\n";
        $programa.="$"."$primary_key = $"."row[".chr(34)."$primary_key".chr(34)."];\n";
       for ($pos = 1; $pos < $total_registros; $pos++) {
    
        $nombre_campo = ($array_nombre_campo[$pos]);
        
        $programa.="$"."$nombre_campo = $"."row[".chr(34)."$nombre_campo".chr(34)."];\n";
      
      }
 
        $programa.="}\n";
        $programa.="// ************************************************************************\n";
        $programa.="?>\n";
   $programa.=" <div class=".chr(34)."container-fluid".chr(34).">\n";
   $programa.="   <!-- ENCABEZADO -->\n";
   $programa.="  <?php include(".chr(34)."encabezado.php".chr(34).");?>\n";
   $programa.=" <!-- ENCABEZADO -->\n";
   
   $programa.=" <!-- div para espaciado que se oculta en lg -->\n";
   $programa.=" <div class=".chr(34)."row".chr(34).">\n";
   $programa.="   <div class=".chr(34)."col bg-success d-lg-none".chr(34)." style=".chr(34)."height: 50px;".chr(34).">&nbsp;</div>\n";
   $programa.="  </div>\n";
   $programa.="  <!-- div para espaciado que se oculta en lg -->\n";

   $programa.="  <div class=".chr(34)."row".chr(34).">\n";
   $programa.="    <!-- MENU -->\n";
   $programa.="    <?php $"."active_menu=82;include(".chr(34)."menu.php".chr(34).");?>\n";
   $programa.="   <!-- MENU -->\n";

   $programa.="   <!-- CONTENIDO -->\n";
   $programa.="   <div class=".chr(34)."col-lg-9 col-xl-10".chr(34).">\n";

   $programa.="       <!-- BARRA NAVEGACION -->\n";
   $programa.="       <nav aria-label=".chr(34)."breadcrumb".chr(34).">\n";
   $programa.="         <ol class=".chr(34)."breadcrumb mt-3 py-0 my-0 bg-light".chr(34).">\n";
   $programa.="          <li class=".chr(34)."breadcrumb-item small".chr(34).">\n";
   $programa.="            <a href=".chr(34)."inicio.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p);?>".chr(34)." class=".chr(34)."text-decoration-none text-success".chr(34).">Inicio</a>\n";
   $programa.="         </li>\n";
   $programa.="           <li class=".chr(34)."breadcrumb-item small".chr(34).">\n";
   $programa.="             Configuraciones\n";
   $programa.="          </li>\n";
   $programa.="          <li class=".chr(34)."breadcrumb-item active small".chr(34)." aria-current=".chr(34)."page".chr(34).">\n";
   $programa.="            <a href=".chr(34)."menu_maestros.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p);?>".chr(34)." class=".chr(34)."text-decoration-none text-success".chr(34).">Maestros del Sistema</a>\n";
   $programa.="           </li>\n";
   $programa.="           <li class=".chr(34)."breadcrumb-item active small".chr(34)." aria-current=".chr(34)."page".chr(34).">\n";
   $programa.="             Cliente Final\n";
   $programa.="           </li>\n";
   $programa.="         </ol>\n";
   $programa.="       </nav> \n";         
   $programa.="       <!-- FIN BARRA NAVEGACION -->\n";

   $programa.="     <!-- CONFIGURACION -->\n";
   $programa.="      <div class=".chr(34)."card mt-3".chr(34).">\n";
   $programa.="        <div class=".chr(34)."card-header".chr(34).">\n";
   $programa.="         <h6><i class=".chr(34)."fas fa-users".chr(34)."></i> Cliente Final</h6>\n";
   $programa.="       </div>\n";
   $programa.="       <div class=".chr(34)."card-body".chr(34).">\n";
   $programa.="         <div class=".chr(34)."messagealert".chr(34)." id=".chr(34)."alert_container".chr(34)."></div>\n";
   $programa.="         <hr>\n";
   $programa.="         <!-- ********** FORM ********** -->\n";
   $programa.="         <form name=".chr(34)."datos".chr(34)." method=".chr(34)."POST".chr(34)." action=".chr(34)."cliente.php".chr(34).">\n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."i".chr(34)." value=".chr(34)."<?php echo send_var($"."identificador);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."u".chr(34)." value=".chr(34)."<?php echo send_var($"."usuario);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."c".chr(34)." value=".chr(34)."<?php echo send_var($"."clave);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."p".chr(34)." value=".chr(34)."<?php echo send_var($"."p);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."id".chr(34)." value=".chr(34)."<?php echo send_var($"."id);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."graba".chr(34)." value=".chr(34)."<?php echo send_var(1);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."pagina_activa".chr(34)." value=".chr(34)."<?php echo send_var($"."pagina_activa);?>".chr(34)."> \n";
   $programa.="           <?if ($"."edita==1){?>\n";
  $programa.="             <div class=".chr(34)."alert alert-warning alert-dismissible fade show".chr(34)." role=".chr(34)."alert".chr(34).">\n";
  $programa.="                <strong>Modo Edici&oacute;n!</strong>\n";
  $programa.="               <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."alert".chr(34)." aria-label=".chr(34)."Close".chr(34).">\n";
  $programa.="                 <span aria-hidden=".chr(34)."true".chr(34).">&times;</span>\n";
  $programa.="                </button>\n";
  $programa.="             </div>\n";
  $programa.="            <?}?> \n";   
  $programa.="              <?if ($"."recorded==1){?> \n";
  $programa.="               <div class=".chr(34)."alert alert-success alert-dismissible fade show".chr(34)." role=".chr(34)."alert".chr(34)."> \n";
  $programa.="                <strong>Registro Grabado!</strong> \n";
  $programa.="                   <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."alert".chr(34)." aria-label=".chr(34)."Close".chr(34)."> \n";
  $programa.="                    <span aria-hidden=".chr(34)."true".chr(34).">&times;</span> \n";
  $programa.="                  </button> \n";
  $programa.="                </div> \n";
  $programa.="              <?}?>   \n";
  $programa.="               <?if ($"."delete==1){?> \n";
  $programa.="                <div class=".chr(34)."alert alert-danger alert-dismissible fade show".chr(34)." role=".chr(34)."alert".chr(34)."> \n";
  $programa.="                  <strong>Registro Eliminado!</strong> \n";
  $programa.="                   <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."alert".chr(34)." aria-label=".chr(34)."Close".chr(34)."> \n";
  $programa.="                   <span aria-hidden=".chr(34)."true".chr(34).">&times;</span> \n";
  $programa.="                  </button> \n";
  $programa.="                </div> \n";
  $programa.="              <?}?>  \n"; 
  $programa.="              <button class=".chr(34)."btn btn-success btn-sm".chr(34)." type=".chr(34)."button".chr(34)." data-toggle=".chr(34)."collapse".chr(34)." data-target=".chr(34)."#collapseExample".chr(34)." aria-expanded=".chr(34)."false".chr(34)." aria-controls=".chr(34)."collapseExample".chr(34)." <?if ($"."edita==1){?>style=".chr(34)."display:none".chr(34)."<?}?>>\n";
  $programa.="                  Crea nuevo registro \n";
  $programa.="               </button> \n";
  $programa.="              <div class=".chr(34)."collapse <?if ($"."edita==1){?>show<?}?>".chr(34)." id=".chr(34)."collapseExample".chr(34)."> \n";
  $programa.="                 <div class=".chr(34)."card card-body".chr(34)."> \n";


  for ($pos = 1; $pos < $total_registros; $pos++) {

    $array_nombre_campo = explode(",", $_SESSION["session_nombre_campo"]);
    $array_tabla = explode(",", $_SESSION["tabla"]);
    $array_listado = explode(",", $_SESSION["listado"]);
    $array_tipo = explode(",", $_SESSION["session_tipo"]);

    $nombre = $array_nombre_campo[$pos];
    $tabla = $array_tabla[$pos];  
    $listado = $array_listado[$pos]; 
    $tipo = $array_tipo[$pos]; 
    
    switch ($array_tipo[$pos]) {
      case "tabla":

 $programa.="                  <div class=".chr(34)."form-group".chr(34).">\n";
  $programa.="                    <label for=".chr(34)."$nombre".chr(34).">$nombre</label>\n";
  $programa.="                    <select  class=".chr(34)."form-control form-control-sm".chr(34)." id=".chr(34)."$nombre".chr(34)."  name=".chr(34)."$nombre".chr(34).">\n";
  $programa.="                      <option value=".chr(34).chr(34)." <?if (trim($"."$listado)==".chr(34)."".chr(34)."){?> selected <?}?>>Seleccione...</option>\n";
  $programa.="                     <?\n";
  $programa.="                    $"."query=".chr(34)."SELECT $listado,nombre FROM $tabla ORDER BY nombre ".chr(34).";\n";
  $programa.="                     $"."result=mysqli_query($"."link,$"."query);\n";
  $programa.="                     while ($"."row = mysqli_fetch_assoc($"."result))\n";
  $programa.="                     {\n";
  $programa.="                    $"."$listado"."_=$"."row[".chr(34)."$listado".chr(34)."];\n";
  $programa.="                      $"."nombre_=$"."row[".chr(34)."nombre".chr(34)."];\n";
  $programa.="                      ?>\n";
  $programa.="                       <option value=".chr(34)."<?echo $".$listado."_?>".chr(34)." <?if ($".$listado."_== $"."$nombre){?> selected <?}?>><?echo $"."nombre_?></option>\n";
  $programa.="                      <?\n";
  $programa.="                    } \n";
  $programa.="                    ?>\n";
  $programa.="                </select>\n";
  $programa.="               </div>\n";
         
          break;

      case "texto":

  $programa.="                <div class=".chr(34)."form-group".chr(34).">\n";
  $programa.="                  <label for=".chr(34)."$nombre".chr(34).">$nombre</label>\n";
  $programa.="                  <input type=".chr(34)."text".chr(34)." class=".chr(34)."form-control form-control-sm".chr(34)." id=".chr(34)."$nombre".chr(34)." name=".chr(34)."$nombre".chr(34)." style=".chr(34)."width:200px;".chr(34)." value=".chr(34)."<?php echo $"."$nombre?>".chr(34)." maxlength=".chr(34)."50".chr(34)." required>\n";
  $programa.="                </div>\n";
         
          break;

      case "numero":

  $programa.="                <div class=".chr(34)."form-group".chr(34).">\n";
  $programa.="                     <input type= ".chr(34)."number ".chr(34)." min= ".chr(34)."0 ".chr(34)." step= ".chr(34)."1 ".chr(34)." class= ".chr(34)."form-control w-50 ".chr(34)." id= ".chr(34)."$nombre".chr(34)." aria-describedby= ".chr(34)."texto_nombre ".chr(34)." name= ".chr(34)."$nombre".chr(34)." value= ".chr(34)."<?php echo $"."$nombre?> ".chr(34)." maxlength= ".chr(34)."50 ".chr(34).">\n";
  $programa.="                </div>\n";

          break;
          
      case "cajatexto":

  $programa.="                <div class=".chr(34)."form-group".chr(34).">\n";
  $programa.="     <label for= ".chr(34)."$nombre".chr(34)." class= ".chr(34)."mt-3 ".chr(34).">$nombre</label>\n";
  $programa.="     <textarea class= ".chr(34)."form-control ".chr(34)." type= ".chr(34)."text ".chr(34)." id= ".chr(34)."$nombre".chr(34)." rows= ".chr(34)."3 ".chr(34)." name= ".chr(34)."$nombre".chr(34)." value=".chr(34)."<?php echo $"."$nombre?> ".chr(34)."><?php echo $"."$nombre ?></textarea>\n";

  $programa.="    </div>\n";
          break;

     }
   }

   $programa.="        <button type=".chr(34)."submit".chr(34)." class=".chr(34)."btn btn-primary mb-3".chr(34).">Grabar</button>\n";
   $programa.="       </div>\n";
   $programa.="      </div>\n";
   $programa.="    </form>\n";
   $programa.="      <!-- ********** FIN FORM ********** -->\n";
   $programa.="        <hr>\n";
   $programa.="         <table class=".chr(34)."table table-hover mt-1".chr(34).">\n";
   $programa.="          <thead class=".chr(34)."thead-light".chr(34).">\n";
   $programa.="          <tr>\n";
   $programa.="            <th scope=".chr(34)."col".chr(34).">#</th>\n";
   $programa.="            <th scope=".chr(34)."col".chr(34)." class=".chr(34)."text-center".chr(34).">\n";
   $programa.="             <span class=".chr(34)."d-none d-xl-block".chr(34).">Editar</span>\n";
   $programa.="              <span class=".chr(34)."d-block d-xl-none".chr(34).">Edit</span>\n";
   $programa.="            </th>\n";
   $programa.="            <th scope=".chr(34)."col".chr(34)." class=".chr(34)."text-center".chr(34).">\n";
   $programa.="              <span class=".chr(34)."d-none d-xl-block".chr(34).">Eliminar</span>\n";
   $programa.="              <span class=".chr(34)."d-block d-xl-none".chr(34).">Del</span>\n";
   $programa.="             </th>\n";

   for ($pos = 1; $pos < $total_registros; $pos++) {
    
    $nombre_campo = ($array_nombre_campo[$pos]);
    $programa.="            <th scope=".chr(34)."col".chr(34).">$nombre_campo</th>\n";
  }
       
   $programa.="               </tr>\n";
   $programa.="             </thead>\n";
   $programa.="            <tbody>\n";

   $programa.="    <?\n";
   $programa.="    $"."query=".chr(34)."SELECT count($primary_key) as total FROM $nombre_tabla ".chr(34).";\n";
        
   $programa.="    $"."result=mysqli_query($"."link,$"."query);\n";
   $programa.="   if ($"."row = mysqli_fetch_assoc($"."result))\n";
   $programa.="   {\n";
   $programa.="     $"."total_registros=$"."row[".chr(34)."total".chr(34)."];\n";
   $programa.="   }\n";
        
   $programa.="   // ******************************\n";
   $programa.="   // NUMERO DE REGISTROS POR PAGINA\n";
   $programa.="   $"."numero_registros=10;\n";
   $programa.="   // ******************************\n";

   $programa.="   if (trim($"."pagina_activa)== ".chr(34)."".chr(34).") { $"."pagina_activa = 1;} \n";
   $programa.="   $"."registro_inicio=($"."pagina_activa*$"."numero_registros)-$"."numero_registros;\n";
   $programa.="   $"."total_paginas=ceil($"."total_registros/$"."numero_registros);\n";
   $programa.="   if ($"."total_paginas<1){ $"."total_paginas=1;}\n";

   $programa.="  $"."numero_linea=$"."registro_inicio;\n";

   $programa.="    $"."query=".chr(34)."SELECT * FROM $nombre_tabla LIMIT $"."registro_inicio,$"."numero_registros ".chr(34).";\n";
   $programa.="   $"."result=mysqli_query($"."link,$"."query);\n";
   $programa.="   while ($"."row = mysqli_fetch_assoc($"."result))\n";
   $programa.="   {\n";
    $programa.="$"."id_=$"."row[".chr(34)."$primary_key".chr(34)."];\n";
    for ($pos = 1; $pos < $total_registros; $pos++) {
    
      $nombre_campo = ($array_nombre_campo[$pos]);

      $programa.="$"."$nombre_campo"."_=$"."row[".chr(34)."$nombre_campo".chr(34)."];\n";

    }

    $programa.="  $"."numero_linea+=1;\n";
    $programa.="   ?>\n";
     $programa.="  <tr>\n";
     $programa.="   <th scope=".chr(34)."row".chr(34)."><?php echo $"."numero_linea?></th>\n";
     $programa.="  <td class=".chr(34)."text-center".chr(34).">\n";
     $programa.="     <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-sm btn-primary".chr(34)." onclick=".chr(34)."javascript:window.location.href='cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p);?>&id=<?echo send_var($"."id_)?>&edita=<?php echo send_var(1)?>&pagina_activa=<?php echo send_var($"."pagina_activa)?>';".chr(34)." <?if (controla_acceso(1,".chr(34)."accesar".chr(34).",$"."id_usuario,$"."link)==0){?> title=".chr(34)."No posee permisos para ejecutar esta acci&oacute;n".chr(34)." disabled <?}?> ><span class=".chr(34)."d-block d-xl-none".chr(34)."><i class=".chr(34)."far fa-edit".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span><span class=".chr(34)."d-none d-xl-block".chr(34)." style=".chr(34)."width:44px;".chr(34).">Edit <i class=".chr(34)."far fa-edit".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span></button>\n";
     $programa.="     </td>\n";
     $programa.="    <td class=".chr(34)."text-center".chr(34).">\n";
     $programa.="    <!-- Button modal REGISTRO -->\n";
     $programa.="     <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-danger btn-sm".chr(34)." data-toggle=".chr(34)."modal".chr(34)." data-target=".chr(34)."#Modal<?php echo $"."id_?>".chr(34)." <?if (controla_acceso(1,".chr(34)."accesar".chr(34).",$"."id_usuario,$"."link)==0){?> title=".chr(34)."No posee permisos para ejecutar esta acci&oacute;n".chr(34)." disabled <?}?> ><span class=".chr(34)."d-block d-xl-none".chr(34).">\n";
     $programa.="        <i class=".chr(34)."far fa-trash-alt".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span><span class=".chr(34)."d-none d-xl-block".chr(34).">\n";
     $programa.="      Del <i class=".chr(34)."far fa-trash-alt".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span>\n";
     $programa.="    </button>\n";
     $programa.="    <!-- Modal -->\n";

     $programa.="     <div class=".chr(34)."modal fade".chr(34)." id=".chr(34)."Modal<?php echo $"."id_?>".chr(34)." tabindex=".chr(34)."-1".chr(34)." aria-labelledby=".chr(34)."ModalLabel".chr(34)." aria-hidden=".chr(34)."true".chr(34).">\n";
     $programa.="        <div class=".chr(34)."modal-dialog".chr(34).">\n";
     $programa.="          <div class=".chr(34)."modal-content".chr(34).">\n";
     $programa.="            <div class=".chr(34)."modal-header".chr(34).">\n";
     $programa.="              <h5 class=".chr(34)."modal-title".chr(34)." id=".chr(34)."ModalLabel".chr(34).">Elimina Registro!</h5>\n";
     $programa.="              <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."modal".chr(34)." aria-label=".chr(34)."Close".chr(34).">\n";
     $programa.="                <span aria-hidden=".chr(34)."true".chr(34).">&times;</span>\n";
     $programa.="              </button>\n";
     $programa.="             </div>\n";
     $programa.="           <div class=".chr(34)."modal-body".chr(34)." id=".chr(34)."modal-body".chr(34).">\n";
     $programa.="             Esta seguro que desea eliminar <strong><?php echo $"."nombre?></strong> del listado?\n";
     $programa.="             <small id=".chr(34)."texto_nombre".chr(34)." class=".chr(34)."form-text text-muted mt-2".chr(34).">Al eliminar un registro se pierde tambien la informaci&oacute;n asociada a su hist&oacute;rico</small>\n";
     $programa.="            </div>\n";
     $programa.="           <div class=".chr(34)."modal-footer".chr(34).">\n";
     $programa.="             <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-secondary".chr(34)." data-dismiss=".chr(34)."modal".chr(34).">Cerrar</button>\n";
     $programa.="             <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-danger".chr(34)." onclick=".chr(34)."javascript:window.location.href='cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>&id=<?echo send_var($"."id_)?>&elimina=<?php echo send_var(1)?>&pagina_activa=<?php echo send_var($"."pagina_activa)?>';".chr(34).">Eliminar <i class=".chr(34)."far fa-trash-alt".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></button>\n";
         

     $programa.="         </div>\n";
$programa.="         </div>\n";
$programa.="       </div>\n";
$programa.="    </div>\n";
$programa.="    <!-- Fin Modal -->\n";
$programa.="  </td>\n";

   for ($pos = 1; $pos < $total_registros; $pos++) {
    
$nombre_campo = ($array_nombre_campo[$pos]);
          
$programa.="    <td><?php echo $"."$nombre_campo"."?></td>\n";
          
 }
$programa.=" </tr>\n";
 $programa.="  <?\n";
 $programa.="   }\n";
$programa.="  ?>\n";
$programa.=" </tbody>\n";

                
$programa.=" </tbody>\n";
$programa.="       </table>\n";
$programa.="           <?if ($"."numero_linea>0){?>\n";
$programa.="         <!-- PAGINACION -->\n";
$programa.="          <nav aria-label=".chr(34)."Paginacion".chr(34).">\n";
$programa.="            <ul class=".chr(34)."pagination justify-content-end".chr(34).">\n";
$programa.="               <?if ($"."pagina_activa==1){?>\n";
$programa.="               <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">Anterior</a></li>\n";
$programa.="            <?}else{?>\n";
$programa.="                 <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($"."pagina_activa-1)?>".chr(34).">Anterior</a></li>\n";
$programa.="                 <?}?>\n";
$programa.="                <?\n";
$programa.="               $"."pagina_inicial=$"."pagina_activa-3;if ($"."pagina_inicial<1){ $"."pagina_inicial=1;}\n";
$programa.="             $"."pagina_final=$"."pagina_activa+2;if ($"."pagina_final>$"."total_paginas){ $"."pagina_final=$"."total_paginas;}\n";
$programa.="               ?>\n";
$programa.="             <?if ($"."pagina_inicial>2){?>\n";
$programa.="               <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>&id=<?echo send_var($"."id_)?>&pagina_activa=<?php echo send_var(1)?>".chr(34).">1</a></li>\n";
$programa.="               <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">...</a></li>\n";
$programa.="               <?}?>\n";
$programa.="               <?for ($"."i = 1; $"."i <= $"."total_paginas; $"."i++) {?>\n";
$programa.="            <?if ($"."i>=$"."pagina_inicial && $"."i<=$"."pagina_final){?>\n";
$programa.="                   <?if ($"."i==$"."pagina_activa){?>\n";
$programa.="                      <li class=".chr(34)."page-item active".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#paginacion".chr(34)."><?php echo $"."i?></a></li>\n";
$programa.="                     <?}else{?>\n";
$programa.="                     <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>&id=<?echo send_var($"."id_)?>&pagina_activa=<?php echo send_var($"."i)?>".chr(34)."><?php echo $"."i?></a></li>\n";
$programa.="                    <?}?>\n";
$programa.="                 <?}?>\n";
 $programa.="               <?}?>\n";
$programa.="                <?if ($"."total_paginas>$"."pagina_final){?>\n";
$programa.="                  <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">...</a></li>\n";
$programa.="                    <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>&id=<?echo send_var($"."id_)?>&pagina_activa=<?php echo send_var($"."total_paginas)?>".chr(34)."><?php echo $"."total_paginas?></a></li>\n";
$programa.="                <?}?>\n";
$programa.="                <?if ($"."total_paginas==$"."pagina_activa){?>\n";
$programa.="                <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">Siguiente</a></li>\n";
$programa.="                <?}else{?>\n";
$programa.="                   <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($"."identificador)?>&u=<?echo send_var($"."usuario)?>&p=<?echo send_var($"."p)?>&id=<?echo send_var($"."id_)?>&pagina_activa=<?php echo send_var($"."pagina_activa+1)?>".chr(34).">Siguiente</a></li>\n";
$programa.="                 <?}?>\n";
$programa.="              </ul>\n";
$programa.="            </nav>\n";
$programa.="            <a name=".chr(34)."paginacion".chr(34)."></a>\n";
$programa.="            <!-- FIN PAGINACION -->\n";
$programa.="            <?}?>\n";
$programa.="          </div>\n";
$programa.="        </div>\n";
$programa.="      <!-- FIN CONFIGURACION -->\n";
$programa.="      </div>\n";
$programa.="      <!-- CONTENIDO -->\n";
$programa.="    </div>\n";
$programa.="  </div>\n";

$programa.=" <script src=".chr(34)."js/jquery-3.2.1.min.js".chr(34)."></script>\n";
$programa.=" <script src=".chr(34)."js/popper.min.js".chr(34)."></script>\n";
$programa.=" <script src=".chr(34)."js/bootstrap.min.js".chr(34)."></script>\n";
$programa.=" <?include(".chr(34)."library/cierra_coneccion.php".chr(34).");?>\n";
$programa.=" </body>\n";
$programa.="</html>\n";
  
    fwrite($arch, $programa);
    fclose($arch);
  }

  // ************************************************************************ WHERE id_cliente=$id".chr(34).";\n";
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

        <!-- BARRA NAVEGACION -->

        <!-- FIN BARRA NAVEGACION -->

        <div>
          <div class="card mt-1 h-100">
            <div class="card-header">
              <div class="row form-inline">
                <div class="col-4">
                  <h6><i class="fas fa-file-invoice-dollar"></i> Creador de Mantenedores</h6>
                </div>
              </div>
            </div>

            <!-- ************ PESTAÑAS ************** -->


            <div class="card-body">

              <!-- // *****************************************************************************
             //                    PESTAÑA INGRESO DE DOCUMENTOS
            // *****************************************************************************-->

              <form name="encabezado" method="POST" class="">
                <div class="row mb-3">

                  <?


                  $array_tipo = explode(",", $_SESSION["session_tipo"]);
                  $total_registros = count($array_tipo);
                  ?>

                  <!-- ***************** AQUI VA EL ENCABEZADO DE LA FACTURA **********************-->

                  <!--  <div class="col-md-6">
                      <label for="nombre" class="mt-3">Marca :</label>
                      <br>
                      <select class="custom-select mr-sm-2 w-50" id="id_marca" name="id_marca" required>
                        <option value="">seleccione...</option>
                        <?/*
                        $consu = "SELECT id_marca,nombre FROM marca where activo = 1;";
                        $resu = mysqli_query($link, $consu);
                        while ($row = mysqli_fetch_array($resu)) {
                          $id_marca_ = $row['id_marca'];
                          $nombre_ = $row['nombre'];
                        ?>
                          <option <? if ($id_marca == $id_marca_) { ?>selected<? } ?> value=<? echo $id_marca_; ?>> <? echo $nombre_; ?></option>;
                        <?
                        }
                        */ ?>
                      </select>
                    </div>-->

                  <div class="col-md-12">
                    <label for="nombre" class="mt-3">Nombre Tabla</label>
                    <input type="Text" class="form-control w-50" id="nombre_tabla" aria-describedby="texto_nombre" name="nombre_tabla" value="<?php echo $nombre_tabla ?>" required>
                  </div>


                  <div class="col-md-12">
                    <hr>
                  </div>

                  <div class="col-md-12">
                    <label for="nombre" class="">Primary key</label>
                    <input type="Text" class="form-control w-50" id="primary_key" aria-describedby="texto_nombre" name="primary_key" value="<?php echo $primary_key ?>" required>
                  </div>


                  <!-- ***************** AQUI VA EL ENCABEZADO DE LA FACTURA **********************-->

                </div>
              </form>
              <? if (trim($_SESSION["id_factura_compra"]) != "") { ?>
                <div class="alert alert-sm alert-warning alert-dismissible fade show mt-2" role="alert">
                  <strong>Documento N&deg;: <? echo $_SESSION["id_factura_compra"] ?></strong> &nbsp;&nbsp;&nbsp; <small>(Modo Edici&oacute;n)</small>
                </div>
              <? } ?>
              <!-- ********** FORM ********** -->
              <form name="datos" method="GET" action="mantenedor_mantenedores.php" onkeypress="return event.keyCode != 13;">
                <input type="hidden" name="id_factura_compra" value="<?php echo $id_factura_compra; ?>">
                <input type="hidden" name="busca" value="<?php echo 1; ?>">


                <div class="input-group">

                  <input type="text" class="form-control" id="nombre_campo" name="nombre_campo" placeholder="Ingrese el nombre del campo" required>
                  <div class="input-group-append">
                    <button class="btn btn-success" type="button" id="button-addon2" onclick="javascript:window.location.href='mantenedor_mantenedores.php?busca=<? echo 1; ?>&nombre_campo='+document.getElementById('nombre_campo').value+'&nombre_tabla='+document.getElementById('nombre_tabla').value+'&primary_key='+document.getElementById('primary_key').value">Agrega Campo</button>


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
                $array_nombre_campo = explode(",", $_SESSION["session_nombre_campo"]);
                $array_tipo = explode(",", $_SESSION["session_tipo"]);
                 $array_tabla = explode(",", $_SESSION["tabla"]);
                 $array_listado = explode(",", $_SESSION["listado"]);

                // ******************************************************************

                $total_registros = count($array_nombre_campo);
                ?>
                <table class="table table-sm table-hover mt-2">
                  <thead class="thead-light">
                    <tr>
                      <th scope="col" class="text-center">
                        <span>Del</span>
                      </th>
                      <th scope="col" class="text-center">Nombre Campo</th>
                      <th scope="col" class="text-center">Tipo</th>
                      <th scope="col">nombre tabla / longitud</th>
                      <th scope="col">nombre listado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    for ($pos = 1; $pos < $total_registros; $pos++) {
                      $nombre_item_ = "";
                    

                      $nombre_item_ = $array_nombre_campo[$pos];
                      $nombre_item_ = caracteres_html($nombre_item_);

                      $tipo_tabla = $array_tipo[$pos];
                      $tabla = $array_tabla[$pos];
                      $listado= $array_listado[$pos];

                   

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
                                  <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='mantenedor_mantenedores.php?posicion_elimina=<? echo $pos; ?>&nombre_campo='+document.getElementById('nombre_campo').value+'&nombre_tabla='+document.getElementById('nombre_tabla').value+'&primary_key='+document.getElementById('primary_key').value">Eliminar <i class="far fa-trash-alt" style="color:white;"></i></button>

                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- Fin Modal -->
                        </td>
                        <td class="text-center">
                          <label class="font-weight-light"><strong><? echo $nombre_item_ ?></strong></label>
                        </td>
                        <form name="datos_cantidad" method="GET" action="mantenedor_mantenedores.php">
                          <input type="hidden" name="id_factura_compra" value="<?php echo $id_factura_compra; ?>">
                          <input type="hidden" name="posicion_actualiza" value="<?php echo $pos; ?>">

                          <td class="text-center" >
                            <div>
                              <select class="custom-select" id="tipo<?php echo $pos; ?>" name="tipo" onchange="javascript:window.location.href='mantenedor_mantenedores.php?posicion_actualiza=<? echo $pos; ?>&tipo='+document.getElementById('tipo<?php echo $pos; ?>').value+'&nombre_tabla='+document.getElementById('nombre_tabla').value+'&primary_key='+document.getElementById('primary_key').value+'&tabla='+document.getElementById('tabla<?php echo $pos; ?>').value+'&listado='+document.getElementById('listado<?php echo $pos; ?>').value">
                                <option value="">seleccione...</option>
                                <option value="texto" <? if ($tipo_tabla == "texto") { ?>selected<? } ?>>texto</option>
                                <option value="numero" <? if ($tipo_tabla == "numero") { ?>selected<? } ?>>numero</option>
                                <option value="cajatexto" <? if ($tipo_tabla == "cajatexto") { ?>selected<? } ?>>caja texto</option>
                                <option value="tabla" <? if ($tipo_tabla == "tabla") { ?>selected<? } ?>>tabla</option>
                              </select>
                            </div>
                          </td>

                          <td class="text-left" style="width:20%;">
                      <input  type="text"class="form-control" id="tabla<?php echo $pos; ?>" aria-describedby="texto_nombre" name="tabla" value="<?php echo $tabla ?>"onchange="javascript:window.location.href='mantenedor_mantenedores.php?posicion_actualiza=<? echo $pos; ?>&tipo='+document.getElementById('tipo<?php echo $pos; ?>').value+'&nombre_tabla='+document.getElementById('nombre_tabla').value+'&primary_key='+document.getElementById('primary_key').value+'&tabla='+document.getElementById('tabla<?php echo $pos; ?>').value+'&listado='+document.getElementById('listado<?php echo $pos; ?>').value" >
                          </td>

                          <td class="text-left" style="width:20%;">
                      <input <? if ($tipo_tabla != "tabla") { ?>disabled<? } ?> type="text" class="form-control" id="listado<?php echo $pos; ?>" aria-describedby="texto_nombre" name="listado" value="<?php echo $listado ?>" onchange="javascript:window.location.href='mantenedor_mantenedores.php?posicion_actualiza=<? echo $pos; ?>&tipo='+document.getElementById('tipo<?php echo $pos; ?>').value+'&nombre_tabla='+document.getElementById('nombre_tabla').value+'&primary_key='+document.getElementById('primary_key').value+'&tabla='+document.getElementById('tabla<?php echo $pos; ?>').value+'&listado='+document.getElementById('listado<?php echo $pos; ?>').value">
                          </td>

                        </form>

                      </tr>
                    <?
                    
                    }
                    ?>
                  </tbody>
                </table>
              </div>
              <hr>
              <div class="row">
                <div class="col-12">
                  <button type="button" class="btn btn-success btn-block mt-3" onclick="javascript:window.location.href='mantenedor_mantenedores.php?graba=1&nombre_tabla='+document.getElementById('nombre_tabla').value+'&primary_key='+document.getElementById('primary_key').value" <? if ($total_registros <= 1) { ?>disabled<? } ?>>Graba Documento</button>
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
              
                      <textarea class="form-control mt-3 bg-gradient-info" type="text" id="query" rows="5" name="query"><?php echo $query1 ?></textarea>


            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="js/jquery-3.2.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>


  <?php if ($busca == 1 && ($total_items > 1 || $total_items == 0)) { ?>
    <script>
      $('#mensaje').modal('show');
    </script>
  <? } ?>


</body>

</html>