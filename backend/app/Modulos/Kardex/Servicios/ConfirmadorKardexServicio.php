<?php

// Ruta: backend/app/Modulos/Kardex/Servicios/ConfirmadorKardexServicio.php

namespace App\Modulos\Kardex\Servicios;

use App\Modulos\Autenticacion\Modelos\Usuario;
use App\Modulos\Historiales\Modelos\Historial;
use App\Modulos\Kardex\Modelos\DocumentoKardex;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConfirmadorKardexServicio
{
    public function confirmar(DocumentoKardex $documento): array
    {
        return DB::transaction(function () use ($documento): array {
            $documento = DocumentoKardex::whereKey($documento->id)->lockForUpdate()->firstOrFail();
            if ($documento->estado === 'confirmado') {
                return $documento->resultado_confirmacion;
            }
            if ($documento->estado !== 'extraido') {
                throw ValidationException::withMessages(['documento' => 'Solo puedes confirmar un documento leído correctamente.']);
            }
            $registros = $documento->registros()->where('excluida', false)->get();
            foreach ($registros as $registro) {
                if (! $registro->materia_id || $registro->estado_importacion === 'pendiente'
                    || ! in_array($registro->estado_conciliacion, ['reconocida', 'revisada'], true)) {
                    throw ValidationException::withMessages(['registros' => 'Resuelve o excluye todas las filas pendientes antes de confirmar.']);
                }
            }
            Usuario::whereKey($documento->usuario_id)->lockForUpdate()->firstOrFail();
            $historial = Historial::firstOrCreate(
                ['usuario_id' => $documento->usuario_id, 'mapa_curricular_id' => $documento->mapa_curricular_id],
                ['nombre' => 'Historial principal', 'descripcion' => 'Historial confirmado desde kardex']
            );
            $nuevas = 0;
            foreach ($registros->where('estado_importacion', 'aprobada') as $registro) {
                $nuevas += DB::table('materias_aprobadas')->insertOrIgnore([
                    'historial_id' => $historial->id, 'materia_id' => $registro->materia_id, 'aprobado_en' => now(),
                ]);
            }
            $resultado = ['historial_id' => $historial->id, 'materias_nuevas' => $nuevas,
                'aprobadas' => $historial->materiasAprobadas()->orderBy('codigo')->pluck('codigo')->all(),
                'total_aprobadas' => $historial->materiasAprobadas()->count()];
            $documento->update(['estado' => 'confirmado', 'confirmado_en' => now(), 'resultado_confirmacion' => $resultado]);

            return $resultado;
        });
    }
}
