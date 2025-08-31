<!doctype html>
<html lang="es">
  <head>
    <title>Empleados</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS v5.0.2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
  </head>
  <body>
    <div class="container mt-4">
      <h1 class="mb-4">Formulario Empleados</h1>

      <!-- BOTÓN NUEVO EMPLEADO -->
      <button type="button" class="btn btn-primary mb-3" onclick="limpiar()">
        Nuevo Empleado
      </button>

      <!-- TABLA DE EMPLEADOS -->
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>Código</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Puesto</th>
            <th>Nacimiento</th>
          </tr>
        </thead>
        <tbody id="tbl_empleados">
          <?php 
          include("datos_conexion.php");
          $db_conexion = mysqli_connect($db_host,$db_usr,$db_pass,$db_nombre);
          $db_conexion -> real_query ("SELECT e.id_empleado as id,e.codigo,e.nombres,e.apellidos,e.direccion,e.telefono,p.puesto,e.fecha_nacimiento,p.id_puesto 
                                      FROM empleados as e inner join puestos as p on e.id_puesto = p.id_puesto;");
          $resultado = $db_conexion -> use_result();
          while ($fila = $resultado ->fetch_assoc()){
            echo "<tr data-id='". $fila['id']."' data-idp='". $fila['id_puesto']."'>";
            echo "<td>". $fila['codigo']."</td>";
            echo "<td>". $fila['nombres']."</td>";
            echo "<td>". $fila['apellidos']."</td>";
            echo "<td>". $fila['direccion']."</td>";
            echo "<td>". $fila['telefono']."</td>";
            echo "<td>". $fila['puesto']."</td>";
            echo "<td>". $fila['fecha_nacimiento']."</td>";
            echo "</tr>";
          }
          $db_conexion ->close();
          ?>
        </tbody>
      </table>
    </div>

    <!-- MODAL EMPLEADOS -->
    <div class="modal fade" id="modal_empleados" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLabel">Empleado</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <form id="form_empleados" action="crud_empleado.php" method="post">
              <input type="hidden" name="txt_id" id="txt_id" value="0">

              <div class="mb-3">
                <label class="form-label"><b>Código</b></label>
                <input type="text" class="form-control" id="txt_codigo" name="txt_codigo" required>
              </div>
              <div class="mb-3">
                <label class="form-label"><b>Nombres</b></label>
                <input type="text" class="form-control" id="txt_nombres" name="txt_nombres" required>
              </div>
              <div class="mb-3">
                <label class="form-label"><b>Apellidos</b></label>
                <input type="text" class="form-control" id="txt_apellidos" name="txt_apellidos" required>
              </div>
              <div class="mb-3">
                <label class="form-label"><b>Dirección</b></label>
                <input type="text" class="form-control" id="txt_direccion" name="txt_direccion" required>
              </div>
              <div class="mb-3">
                <label class="form-label"><b>Teléfono</b></label>
                <input type="text" class="form-control" id="txt_telefono" name="txt_telefono" required>
              </div>
              <div class="mb-3">
                <label class="form-label"><b>Puesto</b></label>
                <select class="form-select" name="drop_puesto" id="drop_puesto">
                  <option value="0">---- Puesto ----</option>
                  <?php 
                   include("datos_conexion.php");
                   $db_conexion = mysqli_connect($db_host,$db_usr,$db_pass,$db_nombre);
                   $db_conexion -> real_query ("SELECT id_puesto as id,puesto FROM puestos;");
                   $resultado = $db_conexion -> use_result();
                   while ($fila = $resultado ->fetch_assoc()){
                     echo "<option value=". $fila['id'].">". $fila['puesto']."</option>";
                   }
                   $db_conexion ->close();
                  ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label"><b>Fecha Nacimiento</b></label>
                <input type="date" class="form-control" id="txt_fn" name="txt_fn" required>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <!-- Botón Agregar (solo NUEVO) -->
            <button type="submit" form="form_empleados" name="btn_agregar" id="btn_agregar" class="btn btn-primary">Agregar</button>
            <!-- Botón Modificar (solo EDITAR) -->
            <button type="submit" form="form_empleados" name="btn_modificar" id="btn_modificar" class="btn btn-success">Modificar</button>
            <!-- Botón Eliminar (solo EDITAR) -->
            <button type="submit" form="form_empleados" name="btn_eliminar" id="btn_eliminar" onclick="return confirm('¿Desea eliminar este empleado?')" class="btn btn-danger">Eliminar</button>
            <!-- Botón Cerrar (siempre visible) -->
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
    <script>
      // Abrir modal en modo NUEVO
      function limpiar(){
        $("#txt_id").val(0);
        $("#txt_codigo").val('');
        $("#txt_nombres").val('');
        $("#txt_apellidos").val('');
        $("#txt_direccion").val('');
        $("#txt_telefono").val('');
        $("#txt_fn").val('');
        $("#drop_puesto").val(0);

        // Mostrar solo Agregar
        $("#btn_agregar").show();
        $("#btn_modificar").hide();
        $("#btn_eliminar").hide();

        $("#modal_empleados").modal('show');
      }

      // Abrir modal en modo EDITAR
      $('#tbl_empleados').on('click','tr td',function(event){
        let fila = $(this).closest('tr');
        $("#txt_id").val(fila.data('id'));
        $("#drop_puesto").val(fila.data('idp'));
        $("#txt_codigo").val(fila.find("td").eq(0).html());
        $("#txt_nombres").val(fila.find("td").eq(1).html());
        $("#txt_apellidos").val(fila.find("td").eq(2).html());
        $("#txt_direccion").val(fila.find("td").eq(3).html());
        $("#txt_telefono").val(fila.find("td").eq(4).html());
        $("#txt_fn").val(fila.find("td").eq(6).html());

        // Mostrar solo Modificar y Eliminar
        $("#btn_agregar").hide();
        $("#btn_modificar").show();
        $("#btn_eliminar").show();

        $("#modal_empleados").modal('show');
      });
    </script>
  </body>
</html>
