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
$programa.="$link=Conectarse($identificador);\n";

$programa.="$id=receive_var(".chr(34)."id".chr(34).");\n";
$programa.="$graba=receive_var(".chr(34)."graba".chr(34).");\n";
$programa.="$edita=receive_var(".chr(34)."edita".chr(34).");\n";
$programa.="$elimina=receive_var(".chr(34)."elimina".chr(34).");\n";

$programa.="$pagina_activa=receive_var(".chr(34)."pagina_activa".chr(34).");\n";

$programa.="$tipo_acceso=".chr(34)."accesar".chr(34).";\n";
$programa.="if ($graba==1){$tipo_acceso=".chr(34)."grabar".chr(34).";}\n";
$programa.="if ($edita==1){$tipo_acceso=".chr(34)."editar".chr(34).";}\n";
$programa.="if ($elimina==1){$tipo_acceso=".chr(34)."eliminar".chr(34).";}\n";

$programa.="// ************************************************************************\n";
$programa.="// CONTROL DE ACCESO\n";
$programa.="// ************************************************************************\n";
$programa.="if (controla_acceso(37,".chr(34)."accesar".chr(34).",$id_usuario,$link)==0)\n";
$programa.="{?>\n";
$programa.="  <META HTTP-EQUIV=".chr(34)."REFRESH".chr(34)." CONTENT=".chr(34)."0;URL=acceso_negado.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>".chr(34).">  \n";
$programa.=" <?\n";
$programa.="  exit();\n";
$programa.="}\n";
$programa.="// ************************************************************************\n";

$programa.="// ************************************************************************\n";
$programa.="//  GRABA REGISTRO\n";
$programa.="// ************************************************************************\n";
$programa.="if ($graba==1)\n";
$programa.="{\n";
  $programa.=" // Variables POST \n";
  $programa.=" $"."id_ciudad=$"."_POST[".chr(34)."id_ciudad".chr(34)."] \n";

  $programa.=" if (trim($id)==".chr(34)."".chr(34).")\n";
  $programa.="{ \n";
    $programa.="  $query=".chr(34)."INSERT INTO cliente (id_ciudad) VALUES ('$rut')".chr(34).";\n";
    $result=mysqli_query($link,$query);
    $programa.="}\n";
    $programa.="else\n";
  $programa.="{\n";
    $programa.=" $query=".chr(34)."UPDATE cliente SET telefono='$telefono' WHERE id_cliente=$id".chr(34).";\n";
    $programa.=" $result=mysqli_query($link,$query);\n";
    $programa.=" }\n";

    $programa.="// Limpia Variables\n";
    $programa.="$recorded=1;\n";
    $programa.="$id=".chr(34)."".chr(34).";\n";

    $programa.="}\n";
    $programa.="// ************************************************************************\n";

    $programa.="// ************************************************************************\n";
    $programa.="//  ELIMINA REGISTRO  \n";
    $programa.="// ************************************************************************\n";
    $programa.="if ($elimina==1)\n";
    $programa.="{\n";
      $programa.=" $query=".chr(34)."DELETE FROM cliente WHERE id_cliente=$id".chr(34).";\n";
      $programa.=" $result=mysqli_query($link,$query);\n";
      $programa.=" $delete=1;\n";
      $programa.=" $id=".chr(34)."".chr(34).";\n";
      $programa.="}\n";
      $programa.="// ************************************************************************\n";

      $programa.="// ************************************************************************\n";
      $programa.="//  RECUPERA DATOS SEGUN ID\n";
      $programa.="// ************************************************************************\n";

      $programa.=" $query=".chr(34)."SELECT id_ciudad FROM cliente WHERE id_cliente='$id'".chr(34).";\n";
      $programa.="$result=mysqli_query($link,$query);\n";
      $programa.="if ($row = mysqli_fetch_assoc($result))\n";
      $programa.="{\n";
        $programa.="$id_ciudad=$row[".chr(34)."id_ciudad".chr(34)."];\n";
 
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
   $programa.="    <?php $active_menu=82;include(".chr(34)."menu.php".chr(34).");?>\n";
   $programa.="   <!-- MENU -->\n";

   $programa.="   <!-- CONTENIDO -->\n";
   $programa.="   <div class=".chr(34)."col-lg-9 col-xl-10".chr(34).">\n";
   ?>
   $programa.="       <!-- BARRA NAVEGACION -->\n";
   $programa.="       <nav aria-label=".chr(34)."breadcrumb".chr(34).">\n";
   $programa.="         <ol class=".chr(34)."breadcrumb mt-3 py-0 my-0 bg-light".chr(34).">\n";
   $programa.="          <li class=".chr(34)."breadcrumb-item small".chr(34).">\n";
   $programa.="            <a href=".chr(34)."inicio.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p);?>".chr(34)." class=".chr(34)."text-decoration-none text-success".chr(34).">Inicio</a>\n";
   $programa.="         </li>\n";
   $programa.="           <li class=".chr(34)."breadcrumb-item small".chr(34).">\n";
   $programa.="             Configuraciones\n";
   $programa.="          </li>\n";
   $programa.="          <li class=".chr(34)."breadcrumb-item active small".chr(34)." aria-current=".chr(34)."page".chr(34).">\n";
   $programa.="            <a href=".chr(34)."menu_maestros.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p);?>".chr(34)." class=".chr(34)."text-decoration-none text-success".chr(34).">Maestros del Sistema</a>\n";
   $programa.="           </li>\n";
   $programa.="           <li class=".chr(34)."breadcrumb-item active small".chr(34)." aria-current=".chr(34)."page".chr(34).">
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
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."i".chr(34)." value=".chr(34)."<?php echo send_var($identificador);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."u".chr(34)." value=".chr(34)."<?php echo send_var($usuario);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."c".chr(34)." value=".chr(34)."<?php echo send_var($clave);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."p".chr(34)." value=".chr(34)."<?php echo send_var($p);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."id".chr(34)." value=".chr(34)."<?php echo send_var($id);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."graba".chr(34)." value=".chr(34)."<?php echo send_var(1);?>".chr(34)."> \n";
   $programa.="           <input type=".chr(34)."hidden".chr(34)." name=".chr(34)."pagina_activa".chr(34)." value=".chr(34)."<?php echo send_var($pagina_activa);?>".chr(34)."> \n";
   $programa.="           <?if ($edita==1){?>\n";
  $programa.="             <div class=".chr(34)."alert alert-warning alert-dismissible fade show".chr(34)." role=".chr(34)."alert".chr(34).">\n";
  $programa.="                <strong>Modo Edici&oacute;n!</strong>\n";
  $programa.="               <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."alert".chr(34)." aria-label=".chr(34)."Close".chr(34).">\n";
  $programa.="                 <span aria-hidden=".chr(34)."true".chr(34).">&times;</span>\n";
  $programa.="                </button>\n";
  $programa.="             </div>\n";
  $programa.="            <?}?> \n";   
  $programa.="              <?if ($recorded==1){?> \n";
  $programa.="               <div class=".chr(34)."alert alert-success alert-dismissible fade show".chr(34)." role=".chr(34)."alert".chr(34)."> \n";
  $programa.="                <strong>Registro Grabado!</strong> \n";
  $programa.="                   <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."alert".chr(34)." aria-label=".chr(34)."Close".chr(34)."> \n";
  $programa.="                    <span aria-hidden=".chr(34)."true".chr(34).">&times;</span> \n";
  $programa.="                  </button> \n";
  $programa.="                </div> \n";
  $programa.="              <?}?>   \n";
  $programa.="               <?if ($delete==1){?> \n";
  $programa.="                <div class=".chr(34)."alert alert-danger alert-dismissible fade show".chr(34)." role=".chr(34)."alert".chr(34)."> \n";
  $programa.="                  <strong>Registro Eliminado!</strong> \n";
  $programa.="                   <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."alert".chr(34)." aria-label=".chr(34)."Close".chr(34)."> \n";
  $programa.="                   <span aria-hidden=".chr(34)."true".chr(34).">&times;</span> \n";
  $programa.="                  </button> \n";
  $programa.="                </div> \n";
  $programa.="              <?}?>  \n"; 
  $programa.="              <button class=".chr(34)."btn btn-success btn-sm".chr(34)." type=".chr(34)."button".chr(34)." data-toggle=".chr(34)."collapse".chr(34)." data-target=".chr(34)."#collapseExample".chr(34)." aria-expanded=".chr(34)."false".chr(34)." aria-controls=".chr(34)."collapseExample".chr(34)." <?if ($edita==1){?>style=".chr(34)."display:none".chr(34)."<?}?> \n";
  $programa.="                  Crea nuevo registro \n";
  $programa.="               </button> \n";
  $programa.="              <div class=".chr(34)."collapse <?if ($edita==1){?>show<?}?>".chr(34)." id=".chr(34)."collapseExample".chr(34)."> \n";
  $programa.="                 <div class=".chr(34)."card card-body".chr(34)."> \n";
  $programa.="                  <div class=".chr(34)."form-group".chr(34).">\n";
  $programa.="                    <label for=".chr(34)."id_formato".chr(34).">Formato</label>\n";
  $programa.="                    <select  class=".chr(34)."form-control form-control-sm".chr(34)." id=".chr(34)."id_formato".chr(34)."  name=".chr(34)."id_formato".chr(34).">\n";
  $programa.="                      <option value=".chr(34).chr(34)." <?if (trim($id_formato)==".chr(34)."".chr(34)."){?> selected <?}?>>Formato de Producto...</option>\n";
  $programa.="                     <?\n";
  $programa.="                    $query=".chr(34)."SELECT id_formato,nombre FROM formato ORDER BY nombre ".chr(34).";\n";
  $programa.="                     $result=mysqli_query($link,$query);\n";
  $programa.="                     while ($row = mysqli_fetch_assoc($result))\n";
  $programa.="                     {\n";
  $programa.="                      $id_formato_=$row[".chr(34)."id_formato".chr(34)."];\n";
  $programa.="                      $nombre_=$row[".chr(34)."nombre".chr(34)."];\n";
  $programa.="                      ?>\n";
  $programa.="                       <option value=".chr(34)."<?echo $id_formato_?>".chr(34)." <?if ($id_formato_==$id_formato){?> selected <?}?>><?echo $nombre_?></option>\n";
  $programa.="                      <?\n";
  $programa.="                    } \n";
  $programa.="                    ?>\n";
  $programa.="                </select>\n";
  $programa.="               </div>\n";
  $programa.="                <div class=".chr(34)."form-group".chr(34).">\n";
  $programa.="                  <label for=".chr(34)."rut".chr(34).">Rut</label>\n";
  $programa.="                  <input type=".chr(34)."text".chr(34)." class=".chr(34)."form-control form-control-sm".chr(34)." id=".chr(34)."rut".chr(34)." name=".chr(34)."rut".chr(34)." style=".chr(34)."width:200px;".chr(34)." value=".chr(34)."<?php echo $rut?>".chr(34)." maxlength=".chr(34)."12".chr(34)." required>\n";
  $programa.="                </div>\n";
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
  $programa.="            <th scope=".chr(34)."col".chr(34).">Nombre</th>\n";

              
                  $programa.="               </tr>\n";
                  $programa.="             </thead>\n";
                  $programa.="            <tbody>\n";

                  $programa.="    <?\n";
           $programa.="    $query=".chr(34)."SELECT count(id_cliente) as total FROM cliente ".chr(34).";\n";

           $programa.="    $result=mysqli_query($link,$query);\n";
           $programa.="   if ($row = mysqli_fetch_assoc($result))\n";
           $programa.="   {\n";
            $programa.="     $total_registros=$row[".chr(34)."total".chr(34)."];\n";
            $programa.="   }\n";

            $programa.="   // ******************************\n";
            $programa.="   // NUMERO DE REGISTROS POR PAGINA\n";
            $programa.="   $numero_registros=10;\n";
            $programa.="   // ******************************\n";

            $programa.="   if (trim($pagina_activa)==".chr(34)."".chr(34)."){$pagina_activa=1;}\n";
            $programa.="   $registro_inicio=($pagina_activa*$numero_registros)-$numero_registros;\n";
            $programa.="   $total_paginas=ceil($total_registros/$numero_registros);\n";
            $programa.="   if ($total_paginas<1){$total_paginas=1;}\n";

            $programa.="  $numero_linea=$registro_inicio;\n";

            $programa.="    $query=".chr(34)."SELECT * FROM cliente LIMIT $registro_inicio,$numero_registros ".chr(34).";\n";
            $programa.="   $result=mysqli_query($link,$query);\n";
            $programa.="   while ($row = mysqli_fetch_assoc($result))\n";
            $programa.="   {\n";
              

              $programa.=" $id_=$row[".chr(34)."id_cliente".chr(34)."];\n";
                
              $programa.="  $numero_linea+=1;\n";
              $programa.="   ?>\n";
               $programa.="  <tr>\n";
               $programa.="   <th scope=".chr(34)."row".chr(34)."><?php echo $numero_linea?></th>\n";
               $programa.="  <td class=".chr(34)."text-center".chr(34).">\n";
               $programa.="     <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-sm btn-primary".chr(34)." onclick=".chr(34)."javascript:window.location.href='cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p);?>&id=<?echo send_var($id_)?>&edita=<?php echo send_var(1)?>&pagina_activa=<?php echo send_var($pagina_activa)?>';".chr(34)." <?if (controla_acceso(1,".chr(34)."accesar".chr(34).",$id_usuario,$link)==0){?> title=".chr(34)."No posee permisos para ejecutar esta acci&oacute;n".chr(34)." disabled <?}?> ><span class=".chr(34)."d-block d-xl-none".chr(34)."><i class=".chr(34)."far fa-edit".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span><span class=".chr(34)."d-none d-xl-block".chr(34)." style=".chr(34)."width:44px;".chr(34).">Edit <i class=".chr(34)."far fa-edit".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span></button>\n";
               $programa.="     </td>\n";
               $programa.="    <td class=".chr(34)."text-center".chr(34).">\n";
               $programa.="    <!-- Button modal REGISTRO -->\n";
               $programa.="     <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-danger btn-sm".chr(34)." data-toggle=".chr(34)."modal".chr(34)." data-target=".chr(34)."#Modal<?php echo $id_?>".chr(34)." <?if (controla_acceso(1,".chr(34)."accesar".chr(34).",$id_usuario,$link)==0){?> title=".chr(34)."No posee permisos para ejecutar esta acci&oacute;n".chr(34)." disabled <?}?> ><span class=".chr(34)."d-block d-xl-none".chr(34).">\n";
               $programa.="        <i class=".chr(34)."far fa-trash-alt".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span><span class=".chr(34)."d-none d-xl-block".chr(34).">\n";
               $programa.="      Del <i class=".chr(34)."far fa-trash-alt".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></span>\n";
               $programa.="    </button>\n";
               $programa.="    <!-- Modal -->\n";


               $programa.="     <div class=".chr(34)."modal fade".chr(34)." id=".chr(34)."Modal<?php echo $id_?>".chr(34)." tabindex=".chr(34)."-1".chr(34)." aria-labelledby=".chr(34)."ModalLabel".chr(34)." aria-hidden=".chr(34)."true".chr(34).">\n";
               $programa.="        <div class=".chr(34)."modal-dialog".chr(34).">\n";
               $programa.="          <div class=".chr(34)."modal-content".chr(34).">\n";
               $programa.="            <div class=".chr(34)."modal-header".chr(34).">\n";
               $programa.="              <h5 class=".chr(34)."modal-title".chr(34)." id=".chr(34)."ModalLabel".chr(34).">Elimina Registro!</h5>\n";
               $programa.="              <button type=".chr(34)."button".chr(34)." class=".chr(34)."close".chr(34)." data-dismiss=".chr(34)."modal".chr(34)." aria-label=".chr(34)."Close".chr(34).">\n";
               $programa.="                <span aria-hidden=".chr(34)."true".chr(34).">&times;</span>\n";
               $programa.="              </button>\n";
               $programa.="             </div>\n";
               $programa.="           <div class=".chr(34)."modal-body".chr(34)." id=".chr(34)."modal-body".chr(34).">\n";
               $programa.="             Esta seguro que desea eliminar <strong><?php echo $nombre?></strong> del listado?\n";
               $programa.="             <small id=".chr(34)."texto_nombre".chr(34)." class=".chr(34)."form-text text-muted mt-2".chr(34).">Al eliminar un registro se pierde tambien la informaci&oacute;n asociada a su hist&oacute;rico</small>\n";
               $programa.="            </div>\n";
               $programa.="           <div class=".chr(34)."modal-footer".chr(34).">\n";
               $programa.="             <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-secondary".chr(34)." data-dismiss=".chr(34)."modal".chr(34).">Cerrar</button>\n";
               $programa.="             <button type=".chr(34)."button".chr(34)." class=".chr(34)."btn btn-danger".chr(34)." onclick=".chr(34)."javascript:window.location.href='cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&elimina=<?php echo send_var(1)?>&pagina_activa=<?php echo send_var($pagina_activa)?>';".chr(34).">Eliminar <i class=".chr(34)."far fa-trash-alt".chr(34)." style=".chr(34)."color:white;".chr(34)."></i></button>\n";
               $programa.="         </div>\n";
               $programa.="         </div>\n";
               $programa.="       </div>\n";
               $programa.="    </div>\n";
               $programa.="    <!-- Fin Modal -->\n";
               $programa.="  </td>\n";
               $programa.="    <td><?php echo $nombre?></td>\n";
                 
               $programa.=" </tr>\n";
               $programa.="  <?\n";
               $programa.="   }\n";
               $programa.="  ?>\n";

               
               $programa.=" </tbody>\n";
               $programa.="       </table>\n";
               $programa.="           <?if ($numero_linea>0){?>\n";
                $programa.="         <!-- PAGINACION -->\n";
                $programa.="          <nav aria-label=".chr(34)."Paginacion".chr(34).">\n";
                $programa.="            <ul class=".chr(34)."pagination justify-content-end".chr(34).">\n";
                $programa.="               <?if ($pagina_activa==1){?>\n";
                $programa.="               <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">Anterior</a></li>\n";
                $programa.="            <?}else{?>\n";
                $programa.="                 <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($pagina_activa-1)?>".chr(34).">Anterior</a></li>\n";
                $programa.="                 <?}?>\n";
                $programa.="                <?\n";
                $programa.="               $pagina_inicial=$pagina_activa-3;if ($pagina_inicial<1){$pagina_inicial=1;}\n";
                $programa.="             $pagina_final=$pagina_activa+2;if ($pagina_final>$total_paginas){$pagina_final=$total_paginas;}\n";
                $programa.="               ?>\n";
                $programa.="             <?if ($pagina_inicial>2){?>\n";
               $programa.="               <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var(1)?>".chr(34).">1</a></li>\n";
                $programa.="               <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">...</a></li>\n";
                $programa.="               <?}?>\n";
                $programa.="               <?for ($i = 1; $i <= $total_paginas; $i++) {?>\n";
                $programa.="            <?if ($i>=$pagina_inicial && $i<=$pagina_final){?>\n";
                $programa.="                   <?if ($i==$pagina_activa){?>\n";
                $programa.="                      <li class=".chr(34)."page-item active".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#paginacion".chr(34)."><?php echo $i?></a></li>\n";
                $programa.="                     <?}else{?>\n";
                $programa.="                     <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($i)?>".chr(34)."><?php echo $i?></a></li>\n";
                $programa.="                    <?}?>\n";
                $programa.="                 <?}?>\n";
                    $programa.="               <?}?>\n";
                    $programa.="                <?if ($total_paginas>$pagina_final){?>\n";
                      $programa.="                  <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">...</a></li>\n";
                      $programa.="                    <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($total_paginas)?>".chr(34)."><?php echo $total_paginas?></a></li>\n";
                      $programa.="                <?}?>\n";
                      $programa.="                <?if ($total_paginas==$pagina_activa){?>\n";
                    $programa.="                <li class=".chr(34)."page-item disabled".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."#".chr(34).">Siguiente</a></li>\n";
                    $programa.="                <?}else{?>\n";
                      $programa.="                   <li class=".chr(34)."page-item".chr(34)."><a class=".chr(34)."page-link".chr(34)." href=".chr(34)."cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($pagina_activa+1)?>".chr(34).">Siguiente</a></li>\n";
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