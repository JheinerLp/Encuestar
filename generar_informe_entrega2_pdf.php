<?php
/**
 * Generador Oficial del Informe Técnico y Metodológico - ENTREGA 2 (PDF)
 * Asignatura: Desarrollo de Software II
 * Docente: John Robert Causimanse
 * Universidad del Valle - 1 de Diciembre de 2026
 * Proyecto: SIRCE Cali (Sistema Integrado de Radicación, Ruteo y Calidad de Encuestas)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/fpdf/fpdf.php';

function t2(string $str): string {
    $remplazos = [
        '–' => '-',
        '—' => '-',
        '“' => '"',
        '”' => '"',
        '‘' => "'",
        '’' => "'",
        '•' => chr(149),
        '…' => '...',
        '≥' => '>=',
        '≤' => '<=',
        '→' => '->',
        '◄' => '<-',
        '►' => '->'
    ];
    $str = str_replace(array_keys($remplazos), array_values($remplazos), $str);
    return mb_convert_encoding($str, 'windows-1252', 'UTF-8');
}

class InformeEntrega2PDF extends FPDF {
    private bool $enPortada = true;

    public function setEnPortada(bool $val): void {
        $this->enPortada = $val;
    }

    public function Header(): void {
        if ($this->enPortada) {
            return;
        }
        $this->SetFillColor(14, 42, 71);
        $this->Rect(0, 0, 216, 14, 'F');
        $this->SetFillColor(37, 99, 235);
        $this->Rect(0, 14, 216, 1.5, 'F');

        $this->SetFont('Arial', 'B', 8);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(15, 3.5);
        $this->Cell(100, 4, t2('UNIVERSIDAD DEL VALLE | ESCUELA DE INGENIERÍA'), 0, 0, 'L');
        $this->SetFont('Arial', '', 8);
        $this->Cell(86, 4, t2('SIRCE CALI — DESARROLLO DE SOFTWARE II'), 0, 1, 'R');

        $this->SetY(18);
        $this->SetFont('Arial', 'I', 7.5);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(186, 4, t2('Entrega 2 (Final) | Docente: John Robert Causimanse | 1 de Diciembre de 2026'), 0, 1, 'R');
        $this->Ln(3);
    }

    public function Footer(): void {
        if ($this->enPortada) {
            return;
        }
        $this->SetY(-15);
        $this->SetDrawColor(226, 232, 240);
        $this->Line(15, $this->GetY(), 201, $this->GetY());
        $this->Ln(1.5);

        $this->SetFont('Arial', '', 7.5);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(100, 4, t2('Sistema Integrado de Radicación, Ruteo y Calidad de Encuestas (SIRCE Cali)'), 0, 0, 'L');
        $this->Cell(86, 4, t2('Página ' . $this->PageNo() . ' de {nb}'), 0, 0, 'R');
    }

    public function RoundedRect($x, $y, $w, $h, $r, $style = ''): void {
        $k = $this->k;
        $hp = $this->h;
        $op = ($style === 'F') ? 'f' : (($style === 'FD' || $style === 'DF') ? 'B' : 'S');
        $MyArc = 4 / 3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m', ($x + $r) * $k, ($hp - $y) * $k));
        $xc = $x + $w - $r;
        $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', $xc * $k, ($hp - $y) * $k));
        $this->_Arc($xc + $r * $MyArc, $yc - $r, $xc + $r, $yc - $r * $MyArc, $xc + $r, $yc);
        $xc = $x + $w - $r;
        $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', ($x + $w) * $k, ($hp - $yc) * $k));
        $this->_Arc($xc + $r, $yc + $r * $MyArc, $xc + $r * $MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x + $r;
        $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', $xc * $k, ($hp - ($y + $h)) * $k));
        $this->_Arc($xc - $r * $MyArc, $yc + $r, $xc - $r, $yc + $r * $MyArc, $xc - $r, $yc);
        $xc = $x + $r;
        $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', $x * $k, ($hp - $yc) * $k));
        $this->_Arc($xc - $r, $yc - $r * $MyArc, $xc - $r * $MyArc, $yc - $r, $xc, $yc);
        $this->_out($op);
    }

    public function _Arc($x1, $y1, $x2, $y2, $x3, $y3): void {
        $h = $this->h;
        $this->_out(sprintf(
            '%.2F %.2F %.2F %.2F %.2F %.2F c ',
            $x1 * $this->k, ($h - $y1) * $this->k,
            $x2 * $this->k, ($h - $y2) * $this->k,
            $x3 * $this->k, ($h - $y3) * $this->k
        ));
    }

    public function Portada(): void {
        $this->AddPage();
        $this->setEnPortada(true);

        $this->SetFillColor(14, 42, 71);
        $this->Rect(0, 0, 216, 32, 'F');
        $this->SetFillColor(37, 99, 235);
        $this->Rect(0, 32, 216, 3, 'F');

        $this->SetXY(15, 8);
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(186, 7, t2('UNIVERSIDAD DEL VALLE'), 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(203, 213, 225);
        $this->Cell(186, 6, t2('FACULTAD DE INGENIERÍA • ESCUELA DE INGENIERÍA DE SISTEMAS Y COMPUTACIÓN'), 0, 1, 'C');

        $this->SetY(50);
        $this->SetFont('Arial', 'B', 9);
        $this->SetTextColor(37, 99, 235);
        $this->Cell(186, 5, t2('DESARROLLO DE SOFTWARE II — PROYECTO ACADÉMICO FINAL'), 0, 1, 'C');

        $this->Ln(4);
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(14, 42, 71);
        $this->MultiCell(186, 9, t2('SISTEMA INTEGRADO DE RADICACIÓN, RUTEO Y CONTROL DE CALIDAD DE ENCUESTAS'), 0, 'C');

        $this->Ln(2);
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(51, 65, 85);
        $this->Cell(186, 7, t2('SIRCE CALI (DISTRITO DE SANTIAGO DE CALI)'), 0, 1, 'C');

        $this->Ln(5);
        $this->SetDrawColor(37, 99, 235);
        $this->SetLineWidth(0.8);
        $this->Line(60, $this->GetY(), 156, $this->GetY());
        $this->SetLineWidth(0.2);

        $this->Ln(8);
        $this->SetFillColor(248, 250, 252);
        $this->SetDrawColor(203, 213, 225);
        $this->RoundedRect(20, $this->GetY(), 176, 42, 3, 'DF');

        $yCuadro = $this->GetY() + 4;
        $this->SetXY(25, $yCuadro);
        $this->SetFont('Arial', 'B', 11);
        $this->SetTextColor(14, 42, 71);
        $this->Cell(166, 6, t2('DOCUMENTO DE DESARROLLO TÉCNICO: ENTREGA 2 (FINAL)'), 0, 1, 'C');

        $this->SetFont('Arial', '', 9.5);
        $this->SetTextColor(71, 85, 105);
        $this->SetX(25);
        $this->Cell(166, 5, t2('Requerimientos 5, 6, 7, 8 y 9 • Consolidación Integral del Sistema'), 0, 1, 'C');
        $this->SetX(25);
        $this->Cell(166, 5, t2('Metodología Scrum (Sprint 2) • Historias de Usuario HU-05 a HU-09 • Modelo 3FN'), 0, 1, 'C');
        $this->SetX(25);
        $this->Cell(166, 5, t2('DevOps IC / EC / DC (Git, GitHub Actions, Docker, Jira) • Bitácoras & Pruebas'), 0, 1, 'C');

        $this->SetY(145);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(14, 42, 71);
        $this->Cell(186, 6, t2('DOCENTE TITULAR:'), 0, 1, 'C');
        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(30, 41, 59);
        $this->Cell(186, 6, t2('Ing. John Robert Causimanse'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(186, 5, t2('Ingeniero Desarrollador y Máster en Administración de Proyectos de Innovación'), 0, 1, 'C');

        $this->SetY(180);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(14, 42, 71);
        $this->Cell(186, 6, t2('EQUIPO DE DESARROLLO (GRUPO SCRUM):'), 0, 1, 'C');
        $this->SetFont('Arial', '', 10.5);
        $this->SetTextColor(30, 41, 59);
        $this->Cell(186, 5.5, t2('Equipo de Ingeniería de Software II - Subgrupo de Proyecto'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(71, 85, 105);
        $this->Cell(186, 5, t2('Estudiantes del Programa Académico de Ingeniería de Sistemas'), 0, 1, 'C');

        $this->SetY(240);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(14, 42, 71);
        $this->Cell(186, 5, t2('SANTIAGO DE CALI, VALLE DEL CAUCA'), 0, 1, 'C');
        $this->SetFont('Arial', '', 9.5);
        $this->SetTextColor(71, 85, 105);
        $this->Cell(186, 5, t2('Fecha Oficial de Entrega 2: 1 de Diciembre de 2026'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 8.5);
        $this->SetTextColor(148, 163, 184);
        $this->Cell(186, 4.5, t2('Versión del Incremento: v2.0.0 (Release Final Entrega 2)'), 0, 1, 'C');

        $this->SetFillColor(14, 42, 71);
        $this->Rect(0, 274, 216, 6, 'F');

        $this->setEnPortada(false);
    }

    public function Capitulo(string $numero, string $titulo): void {
        if ($this->GetY() > 220) {
            $this->AddPage();
        } else {
            $this->Ln(6);
        }
        $this->SetFillColor(14, 42, 71);
        $this->Rect(15, $this->GetY(), 186, 8, 'F');
        $this->SetFillColor(37, 99, 235);
        $this->Rect(15, $this->GetY(), 3, 8, 'F');

        $this->SetFont('Arial', 'B', 10.5);
        $this->SetTextColor(255, 255, 255);
        $this->SetX(21);
        $this->Cell(180, 8, t2($numero . '. ' . strtoupper($titulo)), 0, 1, 'L');
        $this->Ln(3);
    }

    public function Subcapitulo(string $numero, string $titulo): void {
        if ($this->GetY() > 240) {
            $this->AddPage();
        } else {
            $this->Ln(3);
        }
        $this->SetFont('Arial', 'B', 9.5);
        $this->SetTextColor(14, 42, 71);
        $this->Cell(186, 6, t2($numero . ' ' . $titulo), 0, 1, 'L');

        $this->SetDrawColor(37, 99, 235);
        $this->SetLineWidth(0.4);
        $this->Line(15, $this->GetY(), 85, $this->GetY());
        $this->SetLineWidth(0.2);
        $this->Ln(2);
    }

    public function SubSubcapitulo(string $titulo): void {
        if ($this->GetY() > 245) {
            $this->AddPage();
        } else {
            $this->Ln(2);
        }
        $this->SetFont('Arial', 'B', 8.5);
        $this->SetTextColor(37, 99, 235);
        $this->Cell(186, 5, t2($titulo), 0, 1, 'L');
        $this->Ln(1);
    }

    public function Parrafo(string $texto, float $indent = 0, float $espacio = 2.5): void {
        $this->SetFont('Arial', '', 8.5);
        $this->SetTextColor(30, 41, 59);
        if ($indent > 0) {
            $this->SetX(15 + $indent);
            $this->MultiCell(186 - $indent, 4.4, t2($texto), 0, 'J');
        } else {
            $this->SetX(15);
            $this->MultiCell(186, 4.4, t2($texto), 0, 'J');
        }
        $this->Ln($espacio);
    }

    public function Vina(string $titulo, string $texto, float $indent = 4): void {
        $this->SetX(15 + $indent);
        $this->SetFont('Arial', 'B', 8.5);
        $this->SetTextColor(14, 42, 71);
        $this->Cell(3, 4.4, t2(chr(149)), 0, 0, 'L');
        $anchoTit = $this->GetStringWidth(t2($titulo . ': ')) + 1;
        $this->Cell($anchoTit, 4.4, t2($titulo . ': '), 0, 0, 'L');

        $this->SetFont('Arial', '', 8.5);
        $this->SetTextColor(51, 65, 85);
        $anchoRestante = 186 - $indent - 3 - $anchoTit;
        $this->MultiCell($anchoRestante, 4.4, t2($texto), 0, 'J');
        $this->Ln(1);
    }

    public function FilaTabla(array $anchos, array $datos, array $alineaciones = [], bool $esCabecera = false, bool $fondoAlterno = false): void {
        $nbLines = 1;
        $this->SetFont('Arial', $esCabecera ? 'B' : '', 7.5);
        foreach ($datos as $i => $texto) {
            $w = $anchos[$i] - 2;
            $lines = $this->NbLines($w, t2((string)$texto));
            if ($lines > $nbLines) {
                $nbLines = $lines;
            }
        }
        $h = 4.2 * $nbLines + 2;

        if ($this->GetY() + $h > 255) {
            $this->AddPage();
        }

        $x = 15;
        $y = $this->GetY();

        foreach ($datos as $i => $texto) {
            $w = $anchos[$i];
            $align = $alineaciones[$i] ?? 'L';

            if ($esCabecera) {
                $this->SetFillColor(14, 42, 71);
                $this->SetTextColor(255, 255, 255);
                $this->SetDrawColor(14, 42, 71);
            } elseif ($fondoAlterno) {
                $this->SetFillColor(248, 250, 252);
                $this->SetTextColor(30, 41, 59);
                $this->SetDrawColor(203, 213, 225);
            } else {
                $this->SetFillColor(255, 255, 255);
                $this->SetTextColor(30, 41, 59);
                $this->SetDrawColor(203, 213, 225);
            }

            $this->Rect($x, $y, $w, $h, 'DF');
            $this->SetXY($x + 1, $y + 1);
            $this->MultiCell($w - 2, 4.2, t2((string)$texto), 0, $align);
            $x += $w;
        }
        $this->SetXY(15, $y + $h);
    }

    private function NbLines(float $w, string $txt): int {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0) {
            $w = $this->w - $this->rMargin - $this->x;
        }
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n") {
            $nb--;
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ') {
                $sep = $i;
            }
            $l += $cw[$c] ?? 500;
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j) {
                        $i++;
                    }
                } else {
                    $i = $sep + 1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else {
                $i++;
            }
        }
        return $nl;
    }
}

$pdf = new InformeEntrega2PDF('P', 'mm', 'Letter');
$pdf->SetMargins(15, 25, 15);
$pdf->SetAutoPageBreak(true, 20);
$pdf->AliasNbPages();

// PORTADA
$pdf->Portada();

// CAPÍTULO 1: OBJETIVO DE LA ENTREGA 2
$pdf->AddPage();
$pdf->Capitulo('1', 'Objetivo y Alcance de la Entrega 2');
$pdf->Parrafo('En la Entrega 2 (Sprint 2) se completaron los requerimientos operativos, logísticos, de aseguramiento de calidad, reportería oficial en PDF y analítica gerencial del sistema SIRCE Cali, cerrando el ciclo integral de la operación institucional:');
$pdf->Vina('Requerimiento 5 (0.44 pts)', 'Visualización estática en toda la ciudad de los 8 puntos de atención (Comunas 1, 6, 7, 13, 14, 20, 21 y Comuna 17 como Oficina Principal).');
$pdf->Vina('Requerimiento 6 (0.44 pts)', 'Generación de Hoja de Ruta con carga de hasta 20 encuestas para cada encuestador y datos de control del proceso (vehículo van, punto de encuentro, horario de 7:00 a.m. a 12:30 p.m.).');
$pdf->Vina('Requerimiento 7 (0.44 pts)', 'Entrega matutina de la hoja de ruta por parte del usuario de ventanilla al encuestador, registro obligatorio de llamada previa (1 día antes) y diligenciamiento digital en campo eliminando los errores del formato impreso.');
$pdf->Vina('Requerimiento 8 (0.44 pts)', 'Módulo de generación de informes oficiales en PDF desde el Administrador (Informe Gerencial de SLA y Hojas de Ruta imprimibles).');
$pdf->Vina('Requerimiento 9 (0.44 pts)', 'Dashboard gerencial analítico con KPIs, gráficos interactivos en Chart.js y alertas tempranas del plazo institucional de 15 días calendario.');

// CAPÍTULO 2: METODOLOGÍA SCRUM (SPRINT 2)
$pdf->Capitulo('2', 'Metodología Scrum y Fases en la Entrega 2');
$pdf->Vina('Refinamiento del Backlog', 'Se incorporaron las observaciones de la Entrega 1: eliminación total de accesos rápidos o ayudas de prueba en producción, fortalecimiento de validaciones de entrada (celulares de 10 dígitos exactos iniciando en 3, cédulas numéricas) y captura precisa de veredas en zona rural.');
$pdf->Vina('Sprint Planning (Sprint 2)', 'Meta del Sprint 2: "Automatizar la programación de rutas de hasta 20 encuestas, la entrega en ventanilla, la captura digital libre de errores en campo, la auditoría de calidad (Apto/No Apto), la reportería PDF y el Dashboard gerencial".');
$pdf->Vina('Daily Scrum', 'Seguimiento diario a la integración de la librería FPDF 1.86, la implementación de Chart.js en el dashboard y las validaciones cruzadas de edad de menores vs. fecha de nacimiento en el formulario de campo.');
$pdf->Vina('Sprint Review', 'Demostración integral extremo a extremo (end-to-end): radicación georreferenciada en Ventanilla, bitácora y hoja de ruta en Enrutador, entrega matutina, llamada previa y encuesta digital, dictamen de Calidad, Dashboard y descarga de PDFs.');
$pdf->Vina('Sprint Retrospective', 'Se comprobó que la automatización digital elimina la acumulación manual de 5 días y los 4 errores críticos del papel (barrios erróneos, edades inconsistentes de menores, preguntas sin responder y encuestas sin nombre del encuestador).');

// CAPÍTULO 3: HISTORIAS DE USUARIO Y REQUERIMIENTOS NO FUNCIONALES
$pdf->Capitulo('3', 'Historias de Usuario (Sprint 2 - Puntos 5 al 9)');

$pdf->Subcapitulo('3.1', 'Requerimientos Funcionales (HU-05 a HU-09)');
$anchosHU = [18, 36, 66, 66];
$pdf->FilaTabla($anchosHU, ['ID', 'Historia de Usuario', 'Descripción / Rol', 'Criterios de Aceptación Verificados'], ['C', 'L', 'L', 'L'], true);
$hus = [
    ['HU-05', 'Puntos de Atención Estáticos (Req. 5)', 'Administrador y Enrutador visualizan los 8 puntos fijos en las comunas 1, 6, 7, 13, 14, 20, 21 y 17 (Principal).', 'Los 8 puntos aparecen fijos en puntos_atencion.php y en el mapa de radicar.php; Comuna 17 se distingue como Oficina Principal.'],
    ['HU-06', 'Hoja de Ruta Carga 20 (Req. 6)', 'Enrutador arma hojas de ruta asignando hasta 20 encuestas a un encuestador, definiendo van, punto de encuentro y horario.', 'Impide generar hojas con 0 o >20 solicitudes; al guardar, las solicitudes cambian automáticamente de radicada a enrutada.'],
    ['HU-07', 'Entrega Matutina, Llamada y Campo (Req. 7)', 'Ventanilla entrega hoja a primera hora; Encuestador confirma llamada previa y diligencia encuesta; Calidad emite dictamen.', 'entrega_hojas.php pasa a en_campo; diligenciar.php valida edad de menores (<18), exige respuestas y fija al encuestador; evaluar.php publica Apto/No Apto.'],
    ['HU-08', 'Informes Oficiales en PDF (Req. 8)', 'Administrador genera y descarga informes oficiales en PDF mediante FPDF 1.86.', 'reportes_pdf.php genera Informe Gerencial de SLA (15 días) y formato oficial imprimible de Hoja de Ruta.'],
    ['HU-09', 'Dashboard Gerencial Analítico (Req. 9)', 'Administrador consulta KPIs, gráficos estadísticos y alertas tempranas de vencimiento SLA.', 'KPIs de cumplimiento 15 días, 3 gráficos Chart.js (Embudo, Comunas, Sedes) y tabla de alertas críticas (>= 10 días).'],
];
foreach ($hus as $idx => $fila) {
    $pdf->FilaTabla($anchosHU, $fila, ['C', 'L', 'L', 'L'], false, $idx % 2 === 1);
}

$pdf->Subcapitulo('3.2', 'Requerimientos No Funcionales (Sprint 2)');
$pdf->Vina('RNF-04 (Portabilidad de Documentos)', 'Generación de PDFs 100% en PHP nativo (FPDF 1.86) sin requerir binarios externos instalados en el servidor.');
$pdf->Vina('RNF-05 (Validación Estricta de Datos)', 'Bloqueo de entradas fuera de rango: celulares restringidos estrictamente a 10 dígitos numéricos iniciando en 3, cédulas numéricas de 6 a 12 dígitos, carga máxima de 20 visitas por ruta.');
$pdf->Vina('RNF-06 (Seguridad en Producción)', 'Eliminación de accesos directos o botones de inicio rápido de pruebas; autenticación obligatoria por credenciales cifradas con BCRYPT y RBAC.');

// CAPÍTULO 4: TECNOLOGÍAS UTILIZADAS
$pdf->Capitulo('4', 'Definición de Tecnologías Utilizadas (Consolidado)');
$anchosTec = [30, 38, 44, 38, 36];
$pdf->FilaTabla($anchosTec, ['Tecnología', '¿En qué se utilizó?', '¿Cómo se utilizó?', '¿Por qué se eligió?', 'Resultados'], ['L', 'L', 'L', 'L', 'L'], true);
$tecs = [
    ['PHP 8.2 + PDO', 'Backend completo y APIs de los 5 perfiles.', 'Programación modular con consultas preparadas y transacciones SQL.', 'Estándar solicitado, seguro frente a SQL Injection y de alto desempeño.', 'Cero inconsistencias entre tablas al crear rutas o dictámenes.'],
    ['MySQL / MariaDB', 'Almacenamiento relacional de la operación.', '8 tablas normalizadas en 3FN con llaves foráneas e índices.', 'Cumple especificación del proyecto (MySQL/PostgreSQL/Oracle).', 'Integridad total de trazabilidad desde radicación hasta calidad.'],
    ['HTML5 / CSS3 / Bootstrap 5', 'Interfaz web RIA institucional y responsiva.', 'Estilos sobrios en assets/css/styles.css y componentes Bootstrap.', 'Experiencia clara y profesional sin sobrecarga visual.', 'Navegación intuitiva para los 5 roles operativos.'],
    ['Leaflet.js + OSM', 'Georreferenciación de predios y sedes.', 'Mapas interactivos en Ventanilla y Administración.', 'Solución cartográfica libre, ligera y precisa para Cali.', 'Ubicación exacta de las 8 sedes y cada domicilio.'],
    ['Chart.js 4.4', 'Analítica visual en el Dashboard.', 'Renderizado Canvas HTML5 de gráficos doughnut y barras.', 'Ligero, reactivo y compatible con navegadores modernos.', 'Lectura inmediata de cuellos de botella por comuna.'],
    ['FPDF 1.86', 'Generación de informes oficiales PDF.', 'Clase extendida con encabezados, tablas y firmas.', 'Librería madura en PHP puro sin dependencias externas.', 'Informes SLA y hojas de ruta listos para archivo jurídico.'],
];
foreach ($tecs as $idx => $fila) {
    $pdf->FilaTabla($anchosTec, $fila, ['L', 'L', 'L', 'L', 'L'], false, $idx % 2 === 1);
}

// CAPÍTULO 5: MODELO DE BASE DE DATOS 3FN
$pdf->Capitulo('5', 'Diseño y Modelo de la Base de Datos (3FN)');
$pdf->Parrafo('La base de datos encuesta_db implementa un modelo relacional normalizado en Tercera Forma Normal (3FN) con 8 tablas interconectadas mediante llaves foráneas con integridad referencial:');
$anchosBD = [38, 148];
$pdf->FilaTabla($anchosBD, ['Tabla', 'Propósito y Columnas Principales'], ['L', 'L'], true);
$tablas = [
    ['puntos_atencion', '8 sedes estáticas oficiales en las comunas 1, 6, 7, 13, 14, 20, 21 y 17 (Oficina Principal).'],
    ['usuarios', 'Personal del sistema con los 5 perfiles RBAC (administrador, ventanilla, enrutador, encuestador, calidad), cédula, teléfono y sede.'],
    ['solicitudes', 'Radicaciones ciudadanas con barrio oficial, comuna/corregimiento, dirección, celular (10 dígitos), GPS, fecha_limite_15dias y estado.'],
    ['hojas_ruta', 'Programación logística de campo: código, encuestador, sede de entrega, van, punto de encuentro, horario 7:00 a.m.-12:30 p.m., total (<= 20).'],
    ['hoja_ruta_items', 'Detalle ordenado de visitas dentro de una hoja de ruta, confirmación de llamada previa (1 día antes) y estado de visita.'],
    ['encuestas', 'Captura digital en campo con composición del hogar, cálculo matemático de edad de menores, ingresos, vivienda, firma y encuestador.'],
    ['revisiones_calidad', 'Evaluación del equipo de 5 revisores sobre los 4 criterios de consistencia y dictamen oficial (apto / no_apto) con justificación.'],
    ['bitacora_eventos', 'Trazabilidad forense de todas las operaciones realizadas por los usuarios con módulo, acción, detalle e IP.'],
];
foreach ($tablas as $idx => $fila) {
    $pdf->FilaTabla($anchosBD, $fila, ['L', 'L'], false, $idx % 2 === 1);
}

// CAPÍTULO 6: HERRAMIENTAS DEVOPS (IC, EC Y DC)
$pdf->Capitulo('6', 'Informe de Herramientas DevOps (IC, EC y DC)');
$pdf->Parrafo('El flujo DevOps del proyecto cubre Integración Continua (IC), Entrega Continua (EC) y Despliegue Continuo (DC):');
$anchosDev = [28, 36, 48, 38, 36];
$pdf->FilaTabla($anchosDev, ['Herramienta', '¿En qué se utilizó?', '¿Cómo se utilizó?', '¿Por qué se eligió?', 'Resultados'], ['L', 'L', 'L', 'L', 'L'], true);
$devs = [
    ['Git', 'Control de versiones distribuido.', 'Flujo GitFlow con ramas main, develop y feature/*; fusión verificada.', 'Garantiza historial auditable y colaboración segura.', 'Código versionado y limpio (working tree clean).'],
    ['GitHub Actions', 'Pipeline automatizado de IC / EC.', 'Workflow .github/workflows/ci.yml en push/PR a main y develop.', 'Automatiza lint PHP, carga SQL y pruebas de integración.', 'Detección temprana de fallos antes de integrar a main.'],
    ['Docker', 'Empaquetamiento y DC.', 'docs/Dockerfile (php:8.2-apache) + docker-compose.yml (App + MySQL 8).', 'Elimina inconsistencias entre XAMPP local y producción.', 'Imagen sirce-cali:latest y stack reproducible.'],
    ['Jira', 'Gestión ágil Scrum.', 'Tablero Scrum con Backlog HU-01 a HU-09 y velocidad de Sprint 2.', 'Centraliza planificación y cumplimiento de fechas.', 'Trazabilidad del 100% de historias cerradas.'],
];
foreach ($devs as $idx => $fila) {
    $pdf->FilaTabla($anchosDev, $fila, ['L', 'L', 'L', 'L', 'L'], false, $idx % 2 === 1);
}

// CAPÍTULO 7: BITÁCORAS DEVOPS
$pdf->Capitulo('7', 'Bitácoras de Herramientas DevOps (Entrega 2)');
$pdf->Subcapitulo('7.1', 'Bitácora 1: Control de Versiones con Git (Sprint 2 y Cierre)');
$anchosBit1 = [34, 46, 106];
$pdf->FilaTabla($anchosBit1, ['Etapa', 'Acción / Rama', 'Detalle de Integración'], ['L', 'L', 'L'], true);
$bit1 = [
    ['HU-05 / HU-06', 'Commits en develop', 'Implementación de sedes estáticas y armado de hojas de ruta (carga máxima 20).'],
    ['HU-07', 'Commits en develop', 'Entrega matutina en ventanilla, llamada previa, encuesta digital y mesa de calidad.'],
    ['HU-08 / HU-09', 'Commits en develop', 'Reportes PDF con FPDF 1.86 y Dashboard gerencial analítico con Chart.js.'],
    ['Endurecimiento', 'Commits en main', 'Eliminación de accesos demo, validación estricta de celular (10 dígitos) y cierre de Entrega 2.'],
];
foreach ($bit1 as $idx => $fila) {
    $pdf->FilaTabla($anchosBit1, $fila, ['L', 'L', 'L'], false, $idx % 2 === 1);
}

$pdf->Subcapitulo('7.2', 'Bitácora 2: Pipeline CI/CD en GitHub Actions y Docker');
$anchosBit2 = [42, 34, 82, 28];
$pdf->FilaTabla($anchosBit2, ['Job / Paso', 'Herramienta', 'Acción Verificada', 'Estado'], ['L', 'L', 'L', 'C'], true);
$bit2 = [
    ['build-and-test / Lint', 'PHP 8.2 CLI', 'Verificación de sintaxis (php -l) en todos los módulos PHP.', 'EXITOSO'],
    ['build-and-test / BD', 'MySQL 8.0 Service', 'Importación limpia de database/schema.sql y database/seed.sql.', 'EXITOSO'],
    ['build-and-test / Pruebas', 'PHP Integration Suite', 'Ejecución de tests/test_integracion.php (PDO, RBAC, Geodata, PDF).', 'EXITOSO'],
    ['docker-build', 'Docker Buildx', 'Construcción de imagen sirce-cali:latest desde docs/Dockerfile.', 'EXITOSO'],
];
foreach ($bit2 as $idx => $fila) {
    $pdf->FilaTabla($anchosBit2, $fila, ['L', 'L', 'L', 'C'], false, $idx % 2 === 1);
}

// CAPÍTULO 8: INFORME DE PRUEBAS REALIZADAS
$pdf->Capitulo('8', 'Informe de Pruebas Realizadas (Entrega 2 y Sistema Integral)');
$anchosPr = [18, 36, 50, 54, 28];
$pdf->FilaTabla($anchosPr, ['ID', 'Módulo / Escenario', 'Acción Realizada', 'Resultado Esperado', 'Estado'], ['C', 'L', 'L', 'L', 'C'], true);
$pruebas = [
    ['CP-07', 'Seguridad y Login', 'Acceso a login.php sin botones demo.', 'Solo permite ingreso con credenciales válidas.', 'APROBADO'],
    ['CP-08', 'Validación Celular', 'Envío de celular de 12 dígitos en radicar.php.', 'Rechazo exigiendo 10 dígitos iniciando en 3.', 'APROBADO'],
    ['CP-09', 'Carga Máxima Ruta', 'Selección de solicitudes en crear_hoja_ruta.php.', 'Permite hasta 20 y bloquea 0 o > 20.', 'APROBADO'],
    ['CP-10', 'Entrega Matutina', 'Registro de entrega en entrega_hojas.php.', 'Hoja pasa a entregada y solicitudes a en_campo.', 'APROBADO'],
    ['CP-11', 'Edad de Menores', 'Fecha de nacimiento en diligenciar.php.', 'Calcula edad exacta y bloquea >= 18 o futuras.', 'APROBADO'],
    ['CP-12', 'Dictamen Calidad', 'Evaluación de 4 criterios en evaluar.php.', 'Solicitud pasa a aprobada_apto con auditor.', 'APROBADO'],
    ['CP-13', 'Reportes PDF', 'Descarga de sla_gerencial y hoja_ruta&id=1.', 'HTTP 200 con application/pdf válido.', 'APROBADO'],
    ['CP-14', 'Dashboard Gerencial', 'Carga de modules/admin/dashboard.php.', 'KPIs, 3 gráficos Chart.js y tabla alertas SLA.', 'APROBADO'],
];
foreach ($pruebas as $idx => $fila) {
    $pdf->FilaTabla($anchosPr, $fila, ['C', 'L', 'L', 'L', 'C'], false, $idx % 2 === 1);
}

// CAPÍTULO 9: CONCLUSIONES
$pdf->Capitulo('9', 'Conclusiones del Proyecto');
$pdf->Vina('Cumplimiento Normativo (SLA 15 Días)', 'La digitalización completa desde la ventanilla hasta la mesa de calidad elimina la acumulación semanal manual y reduce los tiempos de asignación a menos de 24 horas.');
$pdf->Vina('Calidad de Datos y Cero Errores de Papel', 'El catálogo cerrado de comunas/barrios de Cali, la georreferenciación obligatoria, la validación estricta de celulares, el cálculo de edad de menores y la vinculación del encuestador erradican los errores documentados.');
$pdf->Vina('Sistema Listo para Producción', 'Autenticación real con BCRYPT, control de acceso por roles (RBAC), trazabilidad en bitácora, pipeline CI/CD y empaquetamiento Docker listos para sustentación.');

$pdf->Ln(6);
$pdf->SetDrawColor(203, 213, 225);
$pdf->Line(15, $pdf->GetY(), 201, $pdf->GetY());
$pdf->Ln(4);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(186, 4, t2('Documento compilado automáticamente por el motor SIRCE Cali Report Engine el 01/12/2026.'), 0, 1, 'C');
$pdf->Cell(186, 4, t2('Universidad del Valle • Facultad de Ingeniería • Docente: John Robert Causimanse'), 0, 1, 'C');

$rutaDestino = __DIR__ . '/docs/INFORME_ENTREGA_2_SIRCE_CALI.pdf';
$pdf->Output('F', $rutaDestino);

echo "INFORME ENTREGA 2 PDF GENERADO EXITOSAMENTE EN: " . $rutaDestino . "\n";
echo "PAGINAS TOTALES: " . $pdf->PageNo() . "\n";
