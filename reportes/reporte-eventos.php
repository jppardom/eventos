<?php
/*=============================================
REPORTE PDF DE EVENTOS - Usa la carpeta fpdf local
=============================================*/

require_once __DIR__ . '/../vendor/autoload.php';
require_once "../modelos/mdlEventos.php";

class PDFEventos extends FPDF {

    function Header() {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Reporte de Eventos', 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 6, 'Generado el: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $this->Ln(4);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function TablaEventos($eventos) {
        $anchos = array(12, 70, 35, 63);
        $titulos = array('#', 'Nombre del Evento', 'Fecha', 'Ubicacion');

        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(52, 73, 94);
        $this->SetTextColor(255, 255, 255);
        for ($i = 0; $i < count($titulos); $i++) {
            $this->Cell($anchos[$i], 8, $titulos[$i], 1, 0, 'C', true);
        }
        $this->Ln();

        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(0, 0, 0);
        $fill = false;
        $n = 1;

        foreach ($eventos as $evento) {
            $this->SetFillColor(240, 240, 240);
            $this->Cell($anchos[0], 7, $n, 1, 0, 'C', $fill);
            $this->Cell($anchos[1], 7, utf8_decode($evento['nombre']), 1, 0, 'L', $fill);
            $this->Cell($anchos[2], 7, $evento['fecha'], 1, 0, 'C', $fill);
            $this->Cell($anchos[3], 7, utf8_decode($evento['ubicacion']), 1, 0, 'L', $fill);
            $this->Ln();
            $fill = !$fill;
            $n++;
        }

        $this->Ln(4);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 8, 'Total de eventos registrados: ' . (count($eventos)), 0, 1, 'L');
    }
}

$eventos = ModeloEventos::mdlMostrarEventos("eventos");

$pdf = new PDFEventos('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->TablaEventos($eventos);
$pdf->Output('I', 'reporte_eventos.pdf');