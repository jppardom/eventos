<?php
require_once __DIR__ . '/../vendor/autoload.php';
class ControladorInvitado
{
    #Función para preparar los datos para guardar
    public function ctrlGuardarInvitado()
    {




        if (
            isset($_POST["codigoEstudiante"]) &&
            isset($_POST["crearEvento"]) &&
            isset($_POST["crearCupo"]) &&
            isset($_POST["crearqr"])
        ) {
            $ruta_qrs = "public/qrs";
            if (!file_exists($ruta_qrs)) {
                mkdir($ruta_qrs, 0755, true);
            }
            $archivo_nombre = $ruta_qrs ."/". $_POST["id_invitado"] . '.png';
            $texto_qr = $_POST["id_invitado"];
            QRcode::png($texto_qr, $archivo_nombre, 'M', 5, 4);


            $data = array(
                'id_invitado' =>  $_POST['id_invitado'],

                "crearEstudiante" => $_POST["codigoEstudiante"],

                "crearEvento" => $_POST["crearEvento"],

                "crearCupo" => $_POST["crearCupo"],

                "crearqr" => $_POST["crearqr"], 

                "qr" => $archivo_nombre

            );
            

            $inv = ModeloInvitado::guardarInvitado($data);
            echo $inv;

            if ($inv == "OK") {
                echo '<script>
                        Swal.fire({
                            icon:"success",
                            title: "¡Datos de Invitados Guardados Correctamente...!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "invitados";
                            }
                        })
                      </script>
                    ';
            } else {
                echo '<script>
                        Swal.fire({
                            icon:"error",
                            title: "¡Datos de Invitados no se pueden guardar!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "invitados";
                            }
                        })
                      </script>
                ';
            }
        }
    }

    #Función para preparar datos la una consulta
    public static function ctrlCargarDatosI($parametro, $id)
    {
        $res = ModeloInvitado::traerDatos($parametro, $id);
        return $res;
    }


    #Función para actualizar datos
    public function ctrlActualizarDatosI()
    {
        if (isset($_POST['editarEstudiante']) && isset($_POST['editarEvento']) && isset($_POST['editarCupo']) && isset($_POST['editarqr'])) {
            $data = array(
                'id_invitado' => (int) $_POST['id_invitado'],
                'id_estudiante' => (int) $_POST['editarEstudiante'],
                'id_evento' => (int) $_POST['editarEvento'],
                'cupo' => (int) $_POST['editarCupo'],
                'codigo_qr' => $_POST['editarqr']
            );
            $res = ModeloInvitado::editarDatosI($data);
            echo $res;
            if ($res == "OK") {
                echo '<script>
                        Swal.fire({
                            icon:"success",
                            title: "¡Datos de Invitados Actualizados Correctamente...!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "invitados";
                            }
                        })
                      </script>
                    ';
            } else {
                echo '<script>
                        Swal.fire({
                            icon:"error",
                            title: "¡Datos de Invitados no se pueden actualizar!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "invitados";
                            }
                        })
                      </script>
                ';
            }
        }
    }
    #Función para eliminar datos
    public static function ctrlEliminarI($id)
    {
        $res = ModeloInvitado::EliminarDatosI((int)$id);
        return $res;
    }
    #Función para contar los registros
    public static function ctrlContarInvitados()
    {
        $res = ModeloInvitado::contarInvitados();
        return $res;
    }

    #Función para generar el id_invitados
    public static function ctrlGenerarId()
    {
        // Combinación de números, letras minúsculas y mayúsculas
        $caracteres = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codigo = '';
        $max = strlen($caracteres) - 1;
        do {

            for ($i = 0; $i < 10; $i++) {
                // random_int es criptográficamente seguro y mejor que rand()
                $codigo .= $caracteres[random_int(0, $max)];
            }
            $res = ModeloInvitado::existeCodigo($codigo);
            echo $res;
        } while ($res);
        return $codigo;
    }
}
