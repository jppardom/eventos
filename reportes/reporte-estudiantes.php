<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../controladores/ctrlEstudiantes.php';
require_once __DIR__ . '/../modelos/mdlEstudiantes.php';

class reporte_estudiantes extends FPDF
{
    // Cargar los datos
    function LoadData($file)
    {
        $lines = file($file);
        $data = array();
        foreach ($lines as $line)
            $data[] = explode(';', trim($line));
        return $data;
    }


    // Tabla coloreada
    function FancyTable($header, $data)
    {
        // Anchos: Cédula ampliada para evitar cortes
        $w = array(12, 28, 35, 35, 55, 45, 30); // Suma total: 240 mm
        $posX = 28.5; // Posición inicial para centrar la tabla

        // Título de la página
        $this->Text(148 - $this->GetStringWidth(utf8_decode("REPORTE DE ESTUDIANTES")) / 2, 25, utf8_decode("REPORTE DE ESTUDIANTES"));
        $this->SetY(35);

        // Desactivamos el salto automático para controlar la altura manualmente
        $this->SetAutoPageBreak(false);

        // Colores, ancho de línea y fuente para la cabecera
        $this->SetFillColor(255, 0, 0);
        $this->SetTextColor(255);
        $this->SetDrawColor(128, 0, 0);
        $this->SetLineWidth(.3);
        $this->SetFont('', 'B');

        // Función interna para imprimir la cabecera
        $imprimirCabecera = function () use ($header, $w, $posX) {
            $this->SetX($posX);
            for ($i = 0; $i < count($header); $i++) {
                $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
            }
            $this->Ln();
        };

        // Imprimir cabecera inicial
        $imprimirCabecera();

        // Restauración de colores y fuentes
        $this->SetFillColor(224, 235, 255);
        $this->SetTextColor(0);
        $this->SetFont('');

        // Datos
        $fill = false;
        $limitePaginaY = 190; // Límite en mm para una hoja horizontal (Landscape)

        foreach ($data as $row) {
            $campos = array(
                utf8_decode($row['id_estudiante']),
                utf8_decode($row['cedula']),
                utf8_decode($row['nombres']),
                utf8_decode($row['apellido']),
                utf8_decode($row['correo']),
                utf8_decode($row['especialidad']),
                utf8_decode($row['periodo'])
            );

            // 1. Calcular el número de líneas que requiere la fila
            $maxLineas = 1;
            for ($i = 2; $i < count($campos); $i++) {
                $lineas = ceil($this->GetStringWidth($campos[$i]) / ($w[$i] - 1));
                if ($lineas > $maxLineas) {
                    $maxLineas = $lineas;
                }
            }

            $altoFila = $maxLineas * 5;
            if ($altoFila < 7) $altoFila = 7;

            // 2. VERIFICAR SI LA FILA CABE EN LA PÁGINA ACTUAL
            // Si la posición Y + el alto de la fila supera el límite, creamos nueva página
            if (($this->GetY() + $altoFila) > $limitePaginaY) {
                // Dibujar línea inferior antes de cambiar de página
                $this->SetX($posX);
                $this->Cell(array_sum($w), 0, '', 'T');

                // Nueva página y restablecer estilos
                $this->AddPage('L');
                $this->SetY(20);

                // Reimprimir colores y cabecera en la nueva página
                $this->SetFillColor(255, 0, 0);
                $this->SetTextColor(255);
                $this->SetDrawColor(128, 0, 0);
                $this->SetFont('', 'B');
                $imprimirCabecera();

                // Volver a configurar fuentes para los datos
                $this->SetFillColor(224, 235, 255);
                $this->SetTextColor(0);
                $this->SetFont('');
            }

            $xInicial = $posX;
            $yInicial = $this->GetY();

            // 3. Imprimir las celdas de la fila en la misma posición Y
            $xActual = $xInicial;
            for ($i = 0; $i < count($campos); $i++) {
                $this->SetXY($xActual, $yInicial);

                if ($i == 0 || $i == 1) {
                    $this->Cell($w[$i], $altoFila, $campos[$i], 'LR', 0, 'C', $fill);
                } else {
                    $this->MultiCell($w[$i], 5, $campos[$i], 'LR', 'L', $fill);
                }

                $xActual += $w[$i];
            }

            // 4. Dibujar el marco unificado de la fila
            $xActual = $xInicial;
            for ($i = 0; $i < count($w); $i++) {
                $this->SetXY($xActual, $yInicial);
                $this->Cell($w[$i], $altoFila, '', 'LR', 0, 'L');
                $xActual += $w[$i];
            }

            $this->SetY($yInicial + $altoFila);
            $fill = !$fill;
        }

        // Línea de cierre inferior al terminar todos los registros
        $this->SetX($posX);
        $this->Cell(array_sum($w), 0, '', 'T');
    }
}

$pdf = new reporte_estudiantes();
$objEstudiantes  = new ControladorEstudiante();
$dataEstudiantes = $objEstudiantes->ctrlCargarDatosEstudiante(true, 0);

// Títulos de las columnas
$header = array(utf8_decode('Id'), utf8_decode('Cédula'), utf8_decode('Nombres'), utf8_decode('Apellido'), utf8_decode('Correo'), utf8_decode('Especialidad'), utf8_decode('Periodo'));
$pdf->SetFont('Arial', '', 14);
$pdf->AddPage('L');
$pdf->FancyTable($header, $dataEstudiantes);
$pdf->Output();
