function inicializarDataTable(selector, contenedorBotones) {
  var $tabla = $(selector);
  // Corregido: no reinicializar si la tabla ya es DataTable (evita error tn/3)
  if ($tabla.length && !$.fn.DataTable.isDataTable($tabla)) {
    $tabla
      .DataTable({
        responsive: true,
        lengthChange: false,
        autoWidth: false,
        buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
      })
      .buttons()
      .container()
      .appendTo(contenedorBotones);
  }
}

$(function () {
  inicializarDataTable("#tableInvitados", "#tableInvitados_wrapper .col-md-6:eq(0)");
  // Tabla de estudiantes dentro de la modal "Consultar estudiantes"
  inicializarDataTable("#tableEstudiantes", "#tableEstudiantes_wrapper .col-md-6:eq(0)");
});

$(".editarInvitadoTabla").click(function () {
  var id_invitados = $(this).attr("id_invitados");
  var datos = new FormData();
  datos.append("id_invitados", id_invitados);
  datos.append("operacion", "editar");
  $.ajax({
    url: "ajax/ajaxInvitado.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {

      console.log("Respuesta del servidor:", respuesta); 

    $("#editarIdInvitado").val(respuesta["id_invitado"]);
    $("#editarEstudiante").val(respuesta["id_estudiante"]);
    $("#editarEvento").val(respuesta["id_evento"]);
    $("#editarCupo").val(respuesta["cupo"]);
    $("#editarqr").val(respuesta["codigo_qr"]);

    },
    error: function (xhr, status, error) {
      console.error("Error crítico en la petición AJAX:", error);
      console.log("Detalles del servidor:", xhr.responseText);
    },
  });
});

$(".eliminarInvitadoTabla").click(function () {
  var id_invitados = $(this).attr("id_invitados");
  var datos = new FormData();
  datos.append("id_invitados", id_invitados);
  datos.append("operacion", "eliminar");
  Swal.fire({
    title: "Está seguro que desea eliminar los datos del invitado?",
    text: "No podrá recuperar los datos!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, eliminarlo!",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.value) {
      $.ajax({
        url: "ajax/ajaxInvitado.php",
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
                window.location = "invitados";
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

$(".capturarEstudiantes").click(function () {
  var id_estudiante = $(this).attr("id_estudiante");
  var cedula = $(this).attr("cedula");
  var nombres = $(this).attr("nombres");
  var apellidos = $(this).attr("apellidos");
  

   $("#codigoEstudiante").val(id_estudiante);
   $("#txtCedula").val(cedula);
   $("#txtNombres").val(apellidos + " " + nombres);

})

// Construcción automática del código QR al elegir evento
$(document).ready(function () {
  $("#crearEvento").change(function () {
    const id_invitado = $("#id_invitado").val();
    const cedula = $("#txtCedula").val();
    const cupo = $("#crearCupo").val();
    const evento = $("#crearEvento option:selected").text().replace(/\s/g, "").trim();
    const codigoqr = "QR_" + id_invitado + "_" + evento + "_" + cupo + "_" + cedula;
    $("#crearqr").val(codigoqr);
  });
});
