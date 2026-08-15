<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../controladores/ctrlUsurios.php';
require_once __DIR__ . '/../modelos/mdlUsuario.php';

class reporte_usuarios extends FPDF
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
        $w = array(25, 55, 55, 50, 55); // Suma total: 240 mm

        // CÁLCULO PARA CENTRAR LA TABLA
        $anchoTabla = array_sum($w);
        $anchoPagina = $this->GetPageWidth();
        $posX = ($anchoPagina - $anchoTabla) / 2;

        // Título centrado
        $this->SetY(20);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, utf8_decode("REPORTE DE USUARIOS"), 0, 1, 'C');

        $this->SetY(35);

        // Colores, ancho de línea y fuente en negrita
        $this->SetFillColor(255, 0, 0);
        $this->SetTextColor(255);
        $this->SetDrawColor(128, 0, 0);
        $this->SetLineWidth(.3);
        $this->SetFont('Arial', 'B', 12);

        // Cabecera centrada
        $this->SetX($posX);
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
            $this->SetX($posX);
            $this->Cell($w[0], 6, utf8_decode($row['id_usuario']), 'LR', 0, 'C', $fill);
            $this->Cell($w[1], 6, utf8_decode($row['nombres']), 'LR', 0, 'L', $fill);
            $this->Cell($w[2], 6, utf8_decode($row['apellidos']), 'LR', 0, 'L', $fill);
            $this->Cell($w[3], 6, utf8_decode($row['usuario']), 'LR', 0, 'L', $fill);
            $this->Cell($w[4], 6, '********', 'LR', 0, 'C', $fill);
            $this->Ln();
            $fill = !$fill;
        }

        // Línea de cierre centrada
        $this->SetX($posX);
        $this->Cell($anchoTabla, 0, '', 'T');
    }
}

$pdf = new reporte_usuarios();
$objUsuarios = new contraladorUsuario();
$dataUsuarios = $objUsuarios->ctrlCargarDatos(true, 0);

// Títulos de las columnas
$header = array(
    utf8_decode('Id'),
    utf8_decode('Nombres'),
    utf8_decode('Apellidos'),
    utf8_decode('Usuario'),
    utf8_decode('Contraseña')
);

$pdf->AddPage('L'); // Horizontal
$pdf->FancyTable($header, $dataUsuarios);
$pdf->Output();
