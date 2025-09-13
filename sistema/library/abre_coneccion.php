<?php 
function Conectarse() 
{    
  if (!($link=mysqli_connect("localhost","root","","sysga_demo")))    
	{       
    ?>
    <script>
      alert("Error conexion Base de Datos!!!.\n\nPor favor verifique que los datos ingresados sean los correctos e intente nuevamente...\n\nSi los datos estan correctos entonces el servicio podría haber sido Suspendido, para más información contácte a su Administrador.");
      window.location.href="index.php";
    </script>
		<?php 
		exit();    
	}	
  return $link; 
} 
?>