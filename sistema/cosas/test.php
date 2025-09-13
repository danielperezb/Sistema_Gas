<!DOCTYPE html>
<html>


<head>
  <meta charset="UTF-8" />
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/fontello.css">
  <link rel="stylesheet" href="css/estilos.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
  <title>titulo</title>
</head>


<body>
  <?
  $num = 1;

  ?>

  <div class="container-fluid">
    <h1>Ejemplo</h1>

    <table class="table">
      <thead class="thead-dark">
        <tr>
          <th colspan="10">
            <p class="text-center">Tabla</p>
          </th>
        </tr>
      </thead>
      <? while ($num != 101) { ?>

        <tr>

          <? for ($i = 1; $i <= 10; $i++) { ?>

            <td>
              <p class="text-center"><?php echo $num;
                                      $num++; ?></p>
              </th>
            </td>

          <? } ?>
        </tr>
      <? } ?>

  </div>
  </table>

</body>

</html>