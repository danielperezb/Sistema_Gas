<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontello.css">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Mantenedor</title>
    <link rel="icon" href="img/favicon.svg" type="image/svg"/>
    <script src="https://kit.fontawesome.com/035c7ee9de.js" crossorigin="anonymous"></script>    
  </head>
  <body>
<?php
include("library/abre_coneccion.php");
include ("library/seguridad.php");
$link=Conectarse($identificador);
$id=receive_var("id");
$graba=receive_var("graba");
$edita=receive_var("edita");
$elimina=receive_var("elimina");
$pagina_activa=receive_var("pagina_activa");
$tipo_acceso="accesar";
if ($graba==1){ $tipo_acceso ="grabar";}
if ($edita==1){ $tipo_acceso ="editar";}
if ($elimina==1){ $tipo_acceso ="eliminar";}
// ************************************************************************
// CONTROL DE ACCESO
// ************************************************************************
if (controla_acceso(37,"accesar",$id_usuario,$link)==0)
{?>
  <META HTTP-EQUIV="REFRESH" CONTENT="0;URL=acceso_negado.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>">  
 <?
  exit();
}
// ************************************************************************
// ************************************************************************
//  GRABA REGISTRO
// ************************************************************************
if ($graba==1)
{
 // Variables POST 
$nombre=$_POST["nombre"]; 
$direccion=$_POST["direccion"]; 
$localidad=$_POST["localidad"]; 
$poblacion=$_POST["poblacion"]; 
 if (trim($id) == "")
{ 
$query="INSERT INTO ciudad (nombre,direccion,localidad,poblacion) VALUES ('$nombre','$direccion','$localidad','$poblacion')";
$result=mysqli_query($link,$query);
}
else
{
$query="UPDATE ciudad SET nombre ='$nombre' ,direccion ='$direccion' ,localidad ='$localidad' ,poblacion ='$poblacion' WHERE id_ciudad=$id";
$result=mysqli_query($link,$query);
 }
// Limpia Variables
$recorded=1;
$nombre="";
$direccion="";
$localidad="";
$poblacion="";
}
// ************************************************************************
// ************************************************************************
//  ELIMINA REGISTRO  
// ************************************************************************
if ($elimina==1)
{
$query="DELETE FROM ciudad WHERE id_ciudad =$id";
$result=mysqli_query($link,$query);
$delete=1;
$id="";
}
// ************************************************************************
// ************************************************************************
//  RECUPERA DATOS SEGUN ID
// ************************************************************************
$query="SELECT id_ciudadnombre,direccion,localidad,poblacion FROM ciudad WHERE id_ciudad='$id'";
$result=mysqli_query($link,$query);
if ($row = mysqli_fetch_assoc($result))
{
$id_ciudad = $row["id_ciudad"];
$nombre = $row["nombre"];
$direccion = $row["direccion"];
$localidad = $row["localidad"];
$poblacion = $row["poblacion"];
}
// ************************************************************************
?>
 <div class="container-fluid">
   <!-- ENCABEZADO -->
  <?php include("encabezado.php");?>
 <!-- ENCABEZADO -->
 <!-- div para espaciado que se oculta en lg -->
 <div class="row">
   <div class="col bg-success d-lg-none" style="height: 50px;">&nbsp;</div>
  </div>
  <!-- div para espaciado que se oculta en lg -->
  <div class="row">
    <!-- MENU -->
    <?php $active_menu=82;include("menu.php");?>
   <!-- MENU -->
   <!-- CONTENIDO -->
   <div class="col-lg-9 col-xl-10">
       <!-- BARRA NAVEGACION -->
       <nav aria-label="breadcrumb">
         <ol class="breadcrumb mt-3 py-0 my-0 bg-light">
          <li class="breadcrumb-item small">
            <a href="inicio.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p);?>" class="text-decoration-none text-success">Inicio</a>
         </li>
           <li class="breadcrumb-item small">
             Configuraciones
          </li>
          <li class="breadcrumb-item active small" aria-current="page">
            <a href="menu_maestros.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p);?>" class="text-decoration-none text-success">Maestros del Sistema</a>
           </li>
           <li class="breadcrumb-item active small" aria-current="page">
             Cliente Final
           </li>
         </ol>
       </nav> 
       <!-- FIN BARRA NAVEGACION -->
     <!-- CONFIGURACION -->
      <div class="card mt-3">
        <div class="card-header">
         <h6><i class="fas fa-users"></i> Cliente Final</h6>
       </div>
       <div class="card-body">
         <div class="messagealert" id="alert_container"></div>
         <hr>
         <!-- ********** FORM ********** -->
         <form name="datos" method="POST" action="cliente.php">
           <input type="hidden" name="i" value="<?php echo send_var($identificador);?>"> 
           <input type="hidden" name="u" value="<?php echo send_var($usuario);?>"> 
           <input type="hidden" name="c" value="<?php echo send_var($clave);?>"> 
           <input type="hidden" name="p" value="<?php echo send_var($p);?>"> 
           <input type="hidden" name="id" value="<?php echo send_var($id);?>"> 
           <input type="hidden" name="graba" value="<?php echo send_var(1);?>"> 
           <input type="hidden" name="pagina_activa" value="<?php echo send_var($pagina_activa);?>"> 
           <?if ($edita==1){?>
             <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Modo Edici&oacute;n!</strong>
               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                 <span aria-hidden="true">&times;</span>
                </button>
             </div>
            <?}?> 
              <?if ($recorded==1){?> 
               <div class="alert alert-success alert-dismissible fade show" role="alert"> 
                <strong>Registro Grabado!</strong> 
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close"> 
                    <span aria-hidden="true">&times;</span> 
                  </button> 
                </div> 
              <?}?>   
               <?if ($delete==1){?> 
                <div class="alert alert-danger alert-dismissible fade show" role="alert"> 
                  <strong>Registro Eliminado!</strong> 
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close"> 
                   <span aria-hidden="true">&times;</span> 
                  </button> 
                </div> 
              <?}?>  
              <button class="btn btn-success btn-sm" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample" <?if ($edita==1){?>style="display:none"<?}?>>
                  Crea nuevo registro 
               </button> 
              <div class="collapse <?if ($edita==1){?>show<?}?>" id="collapseExample"> 
                 <div class="card card-body"> 
                <div class="form-group">
                  <label for="nombre">nombre</label>
                  <input type="text" class="form-control form-control-sm" id="nombre" name="nombre" style="width:200px;" value="<?php echo $nombre?>" maxlength="50" required>
                </div>
                <div class="form-group">
     <label for= "direccion" class= "mt-3 ">direccion</label>
     <textarea class= "form-control " type= "text " id= "direccion" rows= "3 " name= "direccion" value="<?php echo $direccion?> "><?php echo $direccion ?></textarea>
    </div>
                  <div class="form-group">
                    <label for="localidad">localidad</label>
                    <select  class="form-control form-control-sm" id="localidad"  name="localidad">
                      <option value="" <?if (trim($id_localidad)==""){?> selected <?}?>>Seleccione...</option>
                     <?
                    $query="SELECT id_localidad,nombre FROM  localidad ORDER BY nombre ";
                     $result=mysqli_query($link,$query);
                     while ($row = mysqli_fetch_assoc($result))
                     {
                    $id_localidad_=$row["id_localidad"];
                      $nombre_=$row["nombre"];
                      ?>
                       <option value="<?echo $id_localidad_?>" <?if ($id_localidad_== $localidad){?> selected <?}?>><?echo $nombre_?></option>
                      <?
                    } 
                    ?>
                </select>
               </div>
                <div class="form-group">
                     <input type= "number " min= "0 " step= "1 " class= "form-control w-50 " id= "poblacion" aria-describedby= "texto_nombre " name= "poblacion" value= "<?php echo $poblacion?> " maxlength= "50 ">
                </div>
        <button type="submit" class="btn btn-primary mb-3">Grabar</button>
       </div>
      </div>
    </form>
      <!-- ********** FIN FORM ********** -->
        <hr>
         <table class="table table-hover mt-1">
          <thead class="thead-light">
          <tr>
            <th scope="col">#</th>
            <th scope="col" class="text-center">
             <span class="d-none d-xl-block">Editar</span>
              <span class="d-block d-xl-none">Edit</span>
            </th>
            <th scope="col" class="text-center">
              <span class="d-none d-xl-block">Eliminar</span>
              <span class="d-block d-xl-none">Del</span>
             </th>
            <th scope="col">nombre</th>
            <th scope="col">direccion</th>
            <th scope="col">localidad</th>
            <th scope="col">poblacion</th>
               </tr>
             </thead>
            <tbody>
    <?
    $query="SELECT count(id_ciudad) as total FROM ciudad ";
    $result=mysqli_query($link,$query);
   if ($row = mysqli_fetch_assoc($result))
   {
     $total_registros=$row["total"];
   }
   // ******************************
   // NUMERO DE REGISTROS POR PAGINA
   $numero_registros=10;
   // ******************************
   if (trim($pagina_activa)== "") { $pagina_activa = 1;} 
   $registro_inicio=($pagina_activa*$numero_registros)-$numero_registros;
   $total_paginas=ceil($total_registros/$numero_registros);
   if ($total_paginas<1){ $total_paginas=1;}
  $numero_linea=$registro_inicio;
    $query="SELECT * FROM ciudad LIMIT $registro_inicio,$numero_registros ";
   $result=mysqli_query($link,$query);
   while ($row = mysqli_fetch_assoc($result))
   {
$id_=$row["id_ciudad"];
$nombre_=$row["nombre"];
$direccion_=$row["direccion"];
$localidad_=$row["localidad"];
$poblacion_=$row["poblacion"];
  $numero_linea+=1;
   ?>
  <tr>
   <th scope="row"><?php echo $numero_linea?></th>
  <td class="text-center">
     <button type="button" class="btn btn-sm btn-primary" onclick="javascript:window.location.href='cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p);?>&id=<?echo send_var($id_)?>&edita=<?php echo send_var(1)?>&pagina_activa=<?php echo send_var($pagina_activa)?>';" <?if (controla_acceso(1,"accesar",$id_usuario,$link)==0){?> title="No posee permisos para ejecutar esta acci&oacute;n" disabled <?}?> ><span class="d-block d-xl-none"><i class="far fa-edit" style="color:white;"></i></span><span class="d-none d-xl-block" style="width:44px;">Edit <i class="far fa-edit" style="color:white;"></i></span></button>
     </td>
    <td class="text-center">
    <!-- Button modal REGISTRO -->
     <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Modal<?php echo $id_?>" <?if (controla_acceso(1,"accesar",$id_usuario,$link)==0){?> title="No posee permisos para ejecutar esta acci&oacute;n" disabled <?}?> ><span class="d-block d-xl-none">
        <i class="far fa-trash-alt" style="color:white;"></i></span><span class="d-none d-xl-block">
      Del <i class="far fa-trash-alt" style="color:white;"></i></span>
    </button>
    <!-- Modal -->
     <div class="modal fade" id="Modal<?php echo $id_?>" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="ModalLabel">Elimina Registro!</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
             </div>
           <div class="modal-body" id="modal-body">
             Esta seguro que desea eliminar <strong><?php echo $nombre?></strong> del listado?
             <small id="texto_nombre" class="form-text text-muted mt-2">Al eliminar un registro se pierde tambien la informaci&oacute;n asociada a su hist&oacute;rico</small>
            </div>
           <div class="modal-footer">
             <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
             <button type="button" class="btn btn-danger" onclick="javascript:window.location.href='cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&elimina=<?php echo send_var(1)?>&pagina_activa=<?php echo send_var($pagina_activa)?>';">Eliminar <i class="far fa-trash-alt" style="color:white;"></i></button>
         </div>
         </div>
       </div>
    </div>
    <!-- Fin Modal -->
  </td>
    <td><?php echo $nombre?></td>
    <td><?php echo $direccion?></td>
    <td><?php echo $localidad?></td>
    <td><?php echo $poblacion?></td>
 </tr>
  <?
   }
  ?>
 </tbody>
 </tbody>
       </table>
           <?if ($numero_linea>0){?>
         <!-- PAGINACION -->
          <nav aria-label="Paginacion">
            <ul class="pagination justify-content-end">
               <?if ($pagina_activa==1){?>
               <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
            <?}else{?>
                 <li class="page-item"><a class="page-link" href="cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var()?>&pagina_activa=<?php echo send_var($pagina_activa-1)?>">Anterior</a></li>
                 <?}?>
                <?
               $pagina_inicial=$pagina_activa-3;if ($pagina_inicial<1){ $pagina_inicial=1;}
             $pagina_final=$pagina_activa+2;if ($pagina_final>$total_paginas){ $pagina_final=$total_paginas;}
               ?>
             <?if ($pagina_inicial>2){?>
               <li class="page-item"><a class="page-link" href="cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var(1)?>">1</a></li>
               <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
               <?}?>
               <?for ($i = 1; $i <= $total_paginas; $i++) {?>
            <?if ($i>=$pagina_inicial && $i<=$pagina_final){?>
                   <?if ($i==$pagina_activa){?>
                      <li class="page-item active"><a class="page-link" href="#paginacion"><?php echo $i?></a></li>
                     <?}else{?>
                     <li class="page-item"><a class="page-link" href="cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($i)?>"><?php echo $i?></a></li>
                    <?}?>
                 <?}?>
               <?}?>
                <?if ($total_paginas>$pagina_final){?>
                  <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                    <li class="page-item"><a class="page-link" href="cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($total_paginas)?>"><?php echo $total_paginas?></a></li>
                <?}?>
                <?if ($total_paginas==$pagina_activa){?>
                <li class="page-item disabled"><a class="page-link" href="#">Siguiente</a></li>
                <?}else{?>
                   <li class="page-item"><a class="page-link" href="cliente.php?i=<?echo send_var($identificador)?>&u=<?echo send_var($usuario)?>&p=<?echo send_var($p)?>&id=<?echo send_var($id_)?>&pagina_activa=<?php echo send_var($pagina_activa+1)?>">Siguiente</a></li>
                 <?}?>
              </ul>
            </nav>
            <a name="paginacion"></a>
            <!-- FIN PAGINACION -->
            <?}?>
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
 <?include("library/cierra_coneccion.php");?>
 </body>
</html>
