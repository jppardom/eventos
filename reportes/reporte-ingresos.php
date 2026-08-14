<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../controladores/ctrlIngresos.php';
require_once __DIR__ . '/../modelos/mdlIngreso.php';

class reporte_ingreso extends FPDF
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

    // Tabla coloreada centrada
    function FancyTable($header, $data)
    {
        // Anchos de las columnas
        $w = array(30, 80, 50, 80); // Suma total: 240 mm

        // CÁLCULO PARA CENTRAR LA TABLA
        $anchoTabla = array_sum($w);
        $anchoPagina = $this->GetPageWidth();
        $posX = ($anchoPagina - $anchoTabla) / 2; // Posición X inicial centrada

        // Título centrado
        $this->SetY(20);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, utf8_decode("REPORTE DE INGRESOS"), 0, 1, 'C');

        $this->SetY(35);

        // Colores, ancho de línea y fuente en negrita
        $this->SetFillColor(255, 0, 0);
        $this->SetTextColor(255);
        $this->SetDrawColor(128, 0, 0);
        $this->SetLineWidth(.3);
        $this->SetFont('Arial', 'B', 12);

        // Cabecera centrada
        $this->SetX($posX); // <--- Establece la posición X inicial centrada
        for ($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        }
        $this->Ln();

        // Restauración de colores y fuentes
        $this->SetFillColor(224, 235, 255);
        $this->SetTextColor(0);
        $this->SetFont('Arial', '', 12);

        // Datos
        $fill = false;
        foreach ($data as $row) {
            $this->SetX($posX); // <--- Mueve cada fila a la posición centramente calculada
            $this->Cell($w[0], 6, utf8_decode($row['id_ingreso']), 'LR', 0, 'C', $fill);
            $this->Cell($w[1], 6, utf8_decode($row["id_invitado"]), 'LR', 0, 'L', $fill);
            $this->Cell($w[2], 6, utf8_decode($row["cantidad_personas"]), 'LR', 0, 'R', $fill);
            $this->Cell($w[3], 6, utf8_decode($row["fecha"]), 'LR', 0, 'C', $fill);
            $this->Ln();
            $fill = !$fill;
        }

        // Línea de cierre centrada
        $this->SetX($posX);
        $this->Cell($anchoTabla, 0, '', 'T');
    }
}

$pdf = new reporte_ingreso();
$objIngresos  = new ControladorIngreso();
$dataIngresos = $objIngresos->ctrlCargarDatosIngresos(true, 0);

// Títulos de las columnas
$header = array(utf8_decode('Id'), utf8_decode('ID Invitado'), utf8_decode('Cantidad Personas'), utf8_decode('Fecha'));

$pdf->AddPage('L'); // Horizontal
$pdf->FancyTable($header, $dataIngresos);
$pdf->Output();
