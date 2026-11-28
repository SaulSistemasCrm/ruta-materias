<?php

// Ruta: backend/tests/Feature/RecorridoAcademicoTest.php

namespace Tests\Feature;

use App\Modulos\Kardex\Servicios\ConciliadorKardexServicio;
use App\Modulos\Materias\Modelos\Materia;
use Database\Factories\UsuarioFabricaFactory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecorridoAcademicoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withHeaders(['Origin' => 'http://localhost:5173', 'Referer' => 'http://localhost:5173/']);
        $this->seed(DatabaseSeeder::class);
        Storage::fake('private');
    }

    private function iniciarUsuario(): array
    {
        $usuario = UsuarioFabricaFactory::new()->create();
        $this->actingAs($usuario);
        $historial = $this->getJson('/api/historial')->assertOk()->json('datos');

        return [$usuario, $historial];
    }

    private function cargarDocumento(): array
    {
        $archivo = new UploadedFile(base_path('tests/Datos/kardex_ficticio_ruta_de_materias.pdf'), 'kardex.pdf', 'application/pdf', null, true);

        return $this->postJson('/api/kardex', ['archivo' => $archivo])->assertCreated()->json();
    }

    public function test_recorrido_de_pdf_a_historial_y_planes(): void
    {
        [, $historial] = $this->iniciarUsuario();
        $carga = $this->cargarDocumento();
        $this->assertCount(12, $carga['registros']);
        $porClave = collect($carga['registros'])->keyBy('clave_detectada');
        $this->assertSame('90', $porClave['P1']['calificacion_detectada']);
        $this->assertSame('NP', $porClave['MD']['calificacion_detectada']);
        $this->assertSame('NO PRESENTÓ', $porClave['MD']['estado_detectado']);
        $this->assertNull($porClave['EST']['calificacion_detectada']);
        $this->assertSame('no_acreditada', $porClave['PF']['estado_importacion']);
        $this->assertDatabaseCount('materias_aprobadas', 0);
        $this->assertArrayNotHasKey('ruta_almacenamiento', $carga['documento']);
        $registros = collect($carga['registros'])->map(fn ($fila) => [
            'id' => $fila['id'], 'estado_importacion' => $fila['estado_importacion'],
            'materia_id' => $fila['materia_id'], 'excluida' => false,
        ])->all();
        $id = $carga['documento']['id'];
        $this->putJson("/api/kardex/{$id}/registros", compact('registros'))->assertOk();
        $resultado = $this->postJson("/api/kardex/{$id}/confirmar")->assertOk()->json('resultado');
        $this->assertSame(['COM', 'M1', 'P1'], $resultado['aprobadas']);
        $this->assertSame(3, $resultado['materias_nuevas']);
        $this->assertSame($resultado, $this->postJson("/api/kardex/{$id}/confirmar")->assertOk()->json('resultado'));
        $objetivos = $this->getJson('/api/objetivos-profesionales')->assertOk()->json('datos');
        $this->assertCount(3, $objetivos);
        $planes = [];
        foreach ($objetivos as $objetivo) {
            $plan = $this->postJson('/api/planes', ['historial_id' => $historial['id'], 'objetivo_id' => $objetivo['id'], 'limite' => 2])->assertCreated()->json('datos');
            $aprobadas = ['P1', 'M1', 'COM'];
            $incluidas = [];
            foreach ($plan['etapas'] as $etapa) {
                $this->assertLessThanOrEqual(2, count($etapa['materias']));
                foreach ($etapa['materias'] as $materia) {
                    $this->assertEmpty(array_diff($materia['prerrequisitos'], $aprobadas));
                    $this->assertNotContains($materia['codigo'], $aprobadas);
                    $this->assertNotEmpty($materia['explicacion']);
                    $incluidas[] = $materia['codigo'];
                }
                $aprobadas = array_merge($aprobadas, array_column($etapa['materias'], 'codigo'));
            }
            $planes[$objetivo['clave']] = $incluidas;
            $this->getJson('/api/planes/'.$plan['id'])->assertOk()->assertJsonPath('datos.total_materias', count($incluidas));
        }
        $this->assertEqualsCanonicalizing(['P2', 'BD', 'IS', 'PW'], $planes['desarrollo-web']);
        $this->assertEqualsCanonicalizing(['P2', 'MD', 'EST', 'ED', 'BD', 'IA'], $planes['datos-ia']);
        $this->assertDatabaseCount('materias_aprobadas', 3);
    }

    public function test_simulaciones_no_propagan_aprobaciones_ni_guardan_cambios(): void
    {
        [, $historial] = $this->iniciarUsuario();
        $this->putJson('/api/historiales/'.$historial['id'], ['aprobadas' => ['P1', 'M1', 'COM']])->assertOk();
        $ruta = '/api/historiales/'.$historial['id'].'/simulaciones';
        $this->postJson($ruta, ['seleccionadas' => ['P2']])->assertOk()->assertJsonPath('datos.totalNuevas', 2);
        $resultado = $this->postJson($ruta, ['seleccionadas' => ['P2', 'MD']])->assertOk()->json('datos');
        $this->assertEqualsCanonicalizing(['BD', 'ED', 'IS'], array_column($resultado['nuevasHabilitadas'], 'codigo'));
        $this->assertSame('bloqueada', collect($resultado['estadosDespues'])->firstWhere('codigo', 'IA')['estado']);
        $this->postJson($ruta, ['seleccionadas' => ['PF']])->assertUnprocessable();
        $this->postJson($ruta, ['seleccionadas' => ['P2', 'P2']])->assertUnprocessable();
        $this->assertDatabaseCount('materias_aprobadas', 3);
        $this->putJson('/api/historiales/'.$historial['id'], ['aprobadas' => []])->assertOk()->assertJsonPath('datos.aprobadas', []);
    }

    public function test_aislamiento_de_documentos_historiales_y_planes(): void
    {
        [, $historial] = $this->iniciarUsuario();
        $carga = $this->cargarDocumento();
        $objetivo = DB::table('objetivos_profesionales')->first();
        $plan = $this->postJson('/api/planes', ['historial_id' => $historial['id'], 'objetivo_id' => $objetivo->id, 'limite' => 3])->assertCreated()->json('datos');
        $this->actingAs(UsuarioFabricaFactory::new()->create());
        $this->getJson('/api/kardex/'.$carga['documento']['id'])->assertNotFound();
        $this->postJson('/api/kardex/'.$carga['documento']['id'].'/confirmar')->assertNotFound();
        $this->getJson('/api/historiales/'.$historial['id'])->assertNotFound();
        $this->putJson('/api/historiales/'.$historial['id'], ['aprobadas' => []])->assertNotFound();
        $this->postJson('/api/historiales/'.$historial['id'].'/simulaciones', ['seleccionadas' => ['M1']])->assertNotFound();
        $this->getJson('/api/planes/'.$plan['id'])->assertNotFound();
    }

    public function test_filas_pendientes_bloquean_confirmacion_y_se_pueden_excluir(): void
    {
        $this->iniciarUsuario();
        $carga = $this->cargarDocumento();
        $id = $carga['documento']['id'];
        $filaId = $carga['registros'][0]['id'];
        DB::table('registros_kardex')->where('id', $filaId)->update(['estado_conciliacion' => 'sin_correspondencia', 'materia_id' => null, 'estado_importacion' => 'pendiente']);
        $this->postJson("/api/kardex/{$id}/confirmar")->assertUnprocessable();
        $this->putJson("/api/kardex/{$id}/registros", ['registros' => [['id' => $filaId, 'materia_id' => null, 'estado_importacion' => 'pendiente', 'excluida' => true]]])->assertOk();
        $this->postJson("/api/kardex/{$id}/confirmar")->assertOk()->assertJsonPath('resultado.total_aprobadas', 2);
    }

    public function test_nueva_importacion_preserva_historial_y_rechaza_aprobacion_invalida(): void
    {
        [, $historial] = $this->iniciarUsuario();
        $this->putJson('/api/historiales/'.$historial['id'], ['aprobadas' => ['EST']])->assertOk();
        $carga = $this->cargarDocumento();
        $reprobada = collect($carga['registros'])->firstWhere('clave_detectada', 'P2');
        $this->putJson('/api/kardex/'.$carga['documento']['id'].'/registros', ['registros' => [[
            'id' => $reprobada['id'], 'materia_id' => $reprobada['materia_id'], 'estado_importacion' => 'aprobada', 'excluida' => false,
        ]]])->assertUnprocessable();
        $this->postJson('/api/kardex/'.$carga['documento']['id'].'/confirmar')->assertOk()->assertJsonPath('resultado.total_aprobadas', 4);
        $segunda = $this->cargarDocumento();
        $this->postJson('/api/kardex/'.$segunda['documento']['id'].'/confirmar')->assertOk()->assertJsonPath('resultado.materias_nuevas', 0);
        $this->assertDatabaseCount('materias_aprobadas', 4);
    }

    public function test_documentos_invalidos_no_modifican_historial(): void
    {
        $this->iniciarUsuario();
        $this->postJson('/api/kardex', ['archivo' => UploadedFile::fake()->create('texto.txt', 10, 'text/plain')])->assertUnprocessable();
        $this->postJson('/api/kardex', ['archivo' => UploadedFile::fake()->create('grande.pdf', 5121, 'application/pdf')])->assertUnprocessable();
        $this->postJson('/api/kardex', ['archivo' => UploadedFile::fake()->createWithContent('danado.pdf', '%PDF-1.4 inválido')])->assertUnprocessable();
        $this->assertDatabaseCount('materias_aprobadas', 0);
    }

    public function test_catalogo_con_ciclo_y_calificacion_contradictoria(): void
    {
        [, $historial] = $this->iniciarUsuario();
        $p1 = Materia::where('codigo', 'P1')->firstOrFail();
        $p2 = Materia::where('codigo', 'P2')->firstOrFail();
        $filas = app(ConciliadorKardexServicio::class)->conciliar([[
            'clave_detectada' => 'P1', 'nombre_detectado' => 'Programación I', 'estado_detectado' => 'APROBADA', 'calificacion_detectada' => '58',
        ]], $p1->mapa_curricular_id);
        $this->assertSame('pendiente', $filas[0]['estado_importacion']);
        $p1->prerrequisitos()->attach($p2->id);
        $this->postJson('/api/historiales/'.$historial['id'].'/simulaciones', ['seleccionadas' => ['M1']])->assertUnprocessable();
        $objetivo = DB::table('objetivos_profesionales')->first();
        $this->postJson('/api/planes', ['historial_id' => $historial['id'], 'objetivo_id' => $objetivo->id, 'limite' => 3])->assertUnprocessable();
    }

    public function test_registro_sesion_limite_de_intentos_y_cierre(): void
    {
        $this->getJson('/api/historial')->assertUnauthorized();
        $this->postJson('/api/registro', ['nombre' => 'Estudiante de prueba', 'correo' => 'registro@ejemplo.test', 'contrasena' => 'PruebaSegura2026!', 'contrasena_confirmation' => 'PruebaSegura2026!'])->assertCreated();
        $this->getJson('/api/usuario')->assertOk()->assertJsonPath('usuario.correo', 'registro@ejemplo.test');
        $this->postJson('/api/cerrar-sesion')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/usuario')->assertUnauthorized();
        for ($intento = 0; $intento < 5; $intento++) {
            $this->postJson('/api/iniciar-sesion', ['correo' => 'registro@ejemplo.test', 'contrasena' => 'Incorrecta2026!'])->assertUnprocessable();
        }
        $this->postJson('/api/iniciar-sesion', ['correo' => 'registro@ejemplo.test', 'contrasena' => 'PruebaSegura2026!'])->assertUnprocessable()->assertSee('Demasiados intentos');
    }
}
