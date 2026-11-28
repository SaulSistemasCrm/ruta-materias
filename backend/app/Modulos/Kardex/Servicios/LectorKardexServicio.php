<?php

// Ruta: backend/app/Modulos/Kardex/Servicios/LectorKardexServicio.php

namespace App\Modulos\Kardex\Servicios;

use Illuminate\Http\UploadedFile;
use Smalot\PdfParser\Parser;

class LectorKardexServicio
{
    private array $columnasNrc = [];

    public function validar(UploadedFile $archivo): void
    {
        if (! $archivo->isValid() || $archivo->getSize() > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('Carga un archivo válido de hasta 5 MB.');
        }
        if (strtolower($archivo->getClientOriginalExtension()) !== 'pdf'
            || ! in_array($archivo->getMimeType(), ['application/pdf', 'application/x-pdf'], true)) {
            throw new \InvalidArgumentException('Solo se aceptan archivos PDF.');
        }
    }

    public function extraerTexto(string $rutaAbsoluta): string
    {
        try {
            $pdf = (new Parser)->parseFile($rutaAbsoluta);
            if (count($pdf->getPages()) > 25) {
                throw new \RuntimeException('El documento supera el límite de 25 páginas.');
            }

            $texto = $pdf->getText();
            $this->columnasNrc = [];
            if (str_contains($texto, 'UNIVERSIDAD AUTÓNOMA DE PUEBLA')) {
                $posiciones = [];
                foreach ($pdf->getPages() as $pagina) {
                    foreach ($pagina->getDataTm() as [$matriz, $fragmento]) {
                        if (preg_match('/^\d{5}$/', trim($fragmento))) {
                            $posiciones[] = ['nrc' => trim($fragmento), 'x' => (float) $matriz[4]];
                        }
                    }
                }
                if ($posiciones !== []) {
                    $coordenadas = array_column($posiciones, 'x');
                    $centro = (min($coordenadas) + max($coordenadas)) / 2;
                    foreach ($posiciones as $posicion) {
                        $this->columnasNrc[$posicion['nrc']][] = $posicion['x'] <= $centro ? 0 : 1;
                    }
                }
            }
        } catch (\Throwable $error) {
            throw new \RuntimeException('No se pudo leer el PDF. Utiliza un documento sin protección y con texto seleccionable.', 0, $error);
        }
        if (mb_strlen(trim($texto)) < 10) {
            throw new \RuntimeException('El PDF no contiene texto seleccionable. Los documentos escaneados requieren captura manual.');
        }

        return $texto;
    }

    public function detectarFormato(string $texto): string
    {
        if (str_contains($texto, 'KARDEX-DEMO-01') && str_contains($texto, 'SIS-DEMO-01')) {
            return 'KARDEX-DEMO-01';
        }
        if (str_contains($texto, 'UNIVERSIDAD AUTÓNOMA DE PUEBLA')
            && preg_match('/CCO\s+Lic\. en Cs\. de la Computaci/u', $texto)) {
            return 'BUAP-LCC';
        }
        throw new \RuntimeException('Formato no soportado. Esta versión admite el kardex simple BUAP de Ciencias de la Computación y KARDEX-DEMO-01.');
    }

    public function parsearFilas(string $texto): array
    {
        if ($this->detectarFormato($texto) === 'BUAP-LCC') {
            return (new LectorBuapServicio)->parsear($texto, $this->columnasNrc);
        }
        if (! str_contains($texto, 'KARDEX-DEMO-01') || ! str_contains($texto, 'SIS-DEMO-01')) {
            throw new \RuntimeException('Formato no soportado. Esta versión lee KARDEX-DEMO-01 del plan SIS-DEMO-01. Puedes capturar el historial manualmente.');
        }
        $filas = [];
        $enTabla = false;
        foreach (preg_split('/\R/u', $texto) as $indice => $linea) {
            $linea = trim($linea);
            if (str_contains($linea, 'Clave') && str_contains($linea, 'Materia') && str_contains($linea, 'Estado')) {
                $enTabla = true;

                continue;
            }
            if (! $enTabla || $linea === '') {
                continue;
            }
            if (str_starts_with($linea, 'REGLAS DEL FORMATO')) {
                break;
            }
            $columnas = preg_split('/\t+| {2,}/u', $linea);
            if (count($columnas) !== 7 || ! preg_match('/^[A-Z0-9-]{1,10}$/', $columnas[0])
                || ! ctype_digit($columnas[2]) || ! is_numeric($columnas[3])) {
                throw new \RuntimeException('La tabla contiene una fila incompleta. Revisa el documento antes de importarlo.');
            }
            $filas[] = [
                'numero_fila' => $indice + 1,
                'clave_detectada' => $columnas[0],
                'nombre_detectado' => $columnas[1],
                'creditos_detectados' => $columnas[3],
                'calificacion_detectada' => $columnas[4] === '-' ? null : $columnas[4],
                'periodo_detectado' => $columnas[5] === '-' ? null : $columnas[5],
                'estado_detectado' => $columnas[6],
                'texto_origen' => $linea,
            ];
        }
        if ($filas === []) {
            throw new \RuntimeException('No se encontró una tabla de materias legible.');
        }

        return $filas;
    }
}
