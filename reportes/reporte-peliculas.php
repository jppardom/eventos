<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../controladores/ctrlPersona.php';
require_once __DIR__ . '/../modelos/mdlPersona.php';
class reporte_peliculas extends FPDF
{
// Cargar los datos
function LoadData($file)
{
    // Leer las líneas del fichero
    $lines = file($file);
    $data = array();
    foreach($lines as $line)
        $data[] = explode(';',trim($line));
    return $data;
}


// Tabla coloreada
function FancyTable($header, $data)
{
    $this->Text(105 - $this->GetStringWidth(utf8_decode("REPORTE DE PELÍCULAS")) / 2, 25, utf8_decode("REPORTE DE PELÍCULAS"));
    $this->SetY(35);
    // Colores, ancho de línea y fuente en negrita
    $this->SetFillColor(255,0,0);
    $this->SetTextColor(255);
    $this->SetDrawColor(128,0,0);
    $this->SetLineWidth(.3);
    $this->SetFont('','B');
    // Cabecera
    $w = array(20, 35, 40, 40, 40, 20, 20);
    for($i=0;$i<count($header);$i++)
        $this->Cell($w[$i],7,$header[$i],1,0,'C',true);
    $this->Ln();
    // Restauración de colores y fuentes
    $this->SetFillColor(224,235,255);
    $this->SetTextColor(0);
    $this->SetFont('');
    // Datos
    $fill = false;
    foreach($data as $row)
    {
        $this->Cell($w[0],6,utf8_decode($row['id_pelicula']),'LR',0,'L',$fill);
        $this->Cell($w[1],6,utf8_decode($row["nombre"]),'LR',0,'L',$fill);
        $this->Cell($w[2],6,utf8_decode($row["genero"]),'LR',0,'R',$fill);
        $this->Cell($w[3],6,utf8_decode($row["lenguaje"]),'LR',0,'R',$fill);
        $this->Cell($w[4],6,utf8_decode($row["actor"]),'LR',0,'R',$fill);
        $this->Cell($w[5],6,utf8_decode($row["anio"]),'LR',0,'R',$fill);
        $this->Cell($w[6],6,utf8_decode($row["doblada"]),'LR',0,'R',$fill);
        $this->Ln();
        $fill = !$fill;
    }
    // Línea de cierre
    $this->Cell(array_sum($w),0,'','T');
}
}

$pdf = new reporte_peliculas();
$objPeliculas  = new ControladorPersona();
$dataPeliculas = $objPeliculas->ctrlCargarDatos(true,0);

// Títulos de las columnas
$header = array(utf8_decode('Id'), utf8_decode('Nombre'), utf8_decode('Genero'), utf8_decode('Lenguaje'), utf8_decode('Actor'), utf8_decode('Año'), utf8_decode('Doblada'));
$pdf->SetFont('Arial','',14);
$pdf->AddPage('L');
$pdf->FancyTable($header,$dataPeliculas);
$pdf->Output();