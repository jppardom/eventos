<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../controladores/ctrlInvitados.php';
require_once __DIR__ . '/../modelos/mdlInvitado.php';

class reporte_invitados extends FPDF
{
    // Tabla de invitados
    function FancyTable($header, $data)
    {
        // Título
        $this->Text(
            148 - ($this->GetStringWidth(utf8_decode("REPORTE DE INVITADOS")) / 2),
            20,
            utf8_decode("REPORTE DE INVITADOS")
        );

        $this->SetY(30);

        // Colores de la cabecera
        $this->SetFillColor(255, 0, 0);
        $this->SetTextColor(255);
        $this->SetDrawColor(128, 0, 0);
        $this->SetLineWidth(.3);
        $this->SetFont('', 'B');

        // Ancho de las columnas
        $w = array(25, 60, 60, 30, 50);

        // Cabecera
        for ($i = 0; $i < count($header); $i++) {
            $this->Cell(
                $w[$i],
                7,
                $header[$i],
                1,
                0,
                'C',
                true
            );
        }

        $this->Ln();

        // Restaurar colores
        $this->SetFillColor(224, 235, 255);
        $this->SetTextColor(0);
        $this->SetFont('');

        // Datos
        $fill = false;

        foreach ($data as $row) {

            $this->Cell(
                $w[0],
                8,
                utf8_decode($row['id_invitado']),
                'LR',
                0,
                'C',
                $fill
            );

            $this->Cell(
                $w[1],
                8,
                utf8_decode($row['estudiantes']),
                'LR',
                0,
                'L',
                $fill
            );

            $this->Cell(
                $w[2],
                8,
                utf8_decode($row['eventos']),
                'LR',
                0,
                'L',
                $fill
            );

            $this->Cell(
                $w[3],
                8,
                utf8_decode($row['cupo']),
                'LR',
                0,
                'C',
                $fill
            );

// Columna QR
$x = $this->GetX();
$y = $this->GetY();

$this->Cell(
    $w[4],
    16,
    '',
    1,
    0,
    'C',
    $fill
);

if (!empty($row['qr'])) {

    $rutaQR = __DIR__ . '/../' . $row['qr'];

    if (file_exists($rutaQR)) {

        $this->Image(
            $rutaQR,
            $x + 2,
            $y + 1.5,
            9,
            9
        );

    } else {

        $this->SetFont('Arial', '', 7);
        $this->Text(
            $x + 4,
            $y + 7,
            'Sin QR'
        );
    }

} else {

    $this->SetFont('Arial', '', 7);
    $this->Text(
        $x + 4,
        $y + 7,
        'Sin QR'
    );
}

            $this->Ln();

            $fill = !$fill;
        }

        // Línea final
        $this->Cell(
            array_sum($w),
            0,
            '',
            'T'
        );
    }
}


// Crear PDF
$pdf = new reporte_invitados();

// Obtener datos de invitados
$objInvitado = new ControladorInvitado();
$dataInvitados = $objInvitado->ctrlCargarDatosI(true, 0);


// Encabezados de las columnas
$header = array(
    utf8_decode('Id Invitado'),
    utf8_decode('Estudiante'),
    utf8_decode('Evento'),
    utf8_decode('Cupo'),
    utf8_decode('Código QR')
);


// Configuración del PDF
$pdf->SetFont('Arial', '', 12);

// Página horizontal
$pdf->AddPage('L');

// Generar tabla
$pdf->FancyTable($header, $dataInvitados);

// Mostrar PDF
$pdf->Output();

?>