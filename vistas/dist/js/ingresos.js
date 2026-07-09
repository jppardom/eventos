$(function () {
  // Corregido: evita inicializar dos veces la misma tabla (error DataTables tn/3)
  var $tablaIngresos = $("#tableIngresos");
  if ($tablaIngresos.length && !$.fn.DataTable.isDataTable($tablaIngresos)) {
    $tablaIngresos.DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tableIngresos_wrapper .col-md-6:eq(0)');
  }
});


  $(".editarIngresoTabla").click(function(){
    var id_ingreso = $(this).attr("id_ingreso");
    var datos  = new FormData();
    datos.append('id_ingreso', id_ingreso)
    datos.append('operacion', 'editar')
    $.ajax({
      url:'ajax/ajaxIngresos.php',
      method:'POST',
      data: datos,
      cache: false,
      contentType:false,
      processData: false,
      dataType: 'json',

      success: function (respuesta){
        
        $("#editarIdIngreso").val(respuesta.id_ingreso);
        $("#editarInvitado").val(respuesta.id_invitado);
        $("#editarCantidad").val(respuesta.cantidad_personas);
        
        let fecha = respuesta.fecha.replace(" ", "T");
        $("#editarFecha").val(fecha);
        
        console.log("Datos desde PHP", respuesta)
      },
      error: function(xhr, status, error) {
              console.error("Error crítico en la petición AJAX:", error);
              console.log("Detalles del servidor:", xhr.responseText);
          }
    })
    
  });

  $(".eliminarIngresoTabla").click(function () {

    var id_ingreso = $(this).attr("id_ingreso");
  
    var datos = new FormData();
    datos.append("id_ingreso", id_ingreso);
    datos.append("operacion", "eliminar");
  
    Swal.fire({
      title: "Está seguro que desea eliminar los datos del ingreso?",
      text: "No podrá recuperar los datos!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Sí, eliminar!",
      cancelButtonText: "Cancelar",
    }).then((result) => {
  
      if (result.value) {
  
        $.ajax({
          url: "ajax/ajaxIngresos.php",
          method: "POST",
          data: datos,
          cache: false,
          contentType: false,
          processData: false,
          dataType: "json",
  
          success: function (respuesta) {
  
            if (respuesta == 1) {
  
              Swal.fire({
                icon: "success",
                title: "Eliminado",
                text: "Datos eliminados con éxito!",
                showConfirmButton: true,
                confirmButtonText: "Cerrar",
              }).then(function (result) {
  
                if (result.value) {
                  window.location = "ingresos";
                }
  
              });
  
            } else {
  
              Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "No se pudo eliminar los datos!",
              });
  
            }
  
          },
  
        });
  
      }
  
    });
  
  });
