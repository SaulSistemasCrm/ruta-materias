<?php

// Ruta: backend/tests/Feature/KardexBuapTest.php

namespace Tests\Feature;

use App\Modulos\Kardex\Servicios\LectorKardexServicio;
use Database\Factories\UsuarioFabricaFactory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KardexBuapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withHeaders(['Origin' => 'http://localhost:5173', 'Referer' => 'http://localhost:5173/']);
        $this->seed(DatabaseSeeder::class);
        Storage::fake('private');
    }

    public function test_columnas_periodos_recursadas_ac_y_carga_en_progreso(): void
    {
        $lector = app(LectorKardexServicio::class);
        $texto = $lector->extraerTexto(base_path('tests/Datos/kardex_buap_anonimo.pdf'));
        $this->assertSame('BUAP-LCC', $lector->detectarFormato($texto));
        $filas = $lector->parsearFilas($texto);
        $this->assertCount(7, $filas);
        $porNrc = collect($filas)->keyBy('nrc_detectado');
        $this->assertSame('Primavera 2024', $porNrc['11001']['periodo_detectado']);
        $this->assertSame('Otoño 2024', $porNrc['21001']['periodo_detectado']);
        $this->assertSame('Otoño 2025', $porNrc['31001']['periodo_detectado']);
        $this->assertSame('R2', $porNrc['31001']['recursamiento_detectado']);
        $this->assertSame('ACREDITADA', $porNrc['11002']['estado_detectado']);
        $this->assertSame('AC', $porNrc['11002']['calificacion_detectada']);
        $this->assertSame('EN CURSO', $porNrc['41001']['estado_detectado']);
        $this->assertNull($porNrc['41001']['calificacion_detectada']);
    }

    public function test_importacion_buap_separada_del_ejemplo_y_plan_parcial(): void
    {
        $this->actingAs(UsuarioFabricaFactory::new()->create());
        $demo = $this->getJson('/api/historial')->assertOk()->json('datos');
        $archivo = new UploadedFile(base_path('tests/Datos/kardex_buap_anonimo.pdf'), 'kardex.pdf', 'application/pdf', null, true);
        $respuesta = $this->postJson('/api/kardex', ['archivo' => $archivo])->assertCreated();
        $respuesta->assertJsonPath('documento.formato', 'BUAP-LCC')->assertJsonPath('mapa.escala_maxima', 10);
        $datos = $respuesta->json();
        $this->assertCount(7, $datos['registros']);
        $this->assertCount(4, $datos['catalogo']);
        $this->assertFalse($datos['mapa']['prerrequisitos_verificados']);
        $this->assertDatabaseCount('materias_aprobadas', 0);
        $this->getJson('/api/historial')->assertOk()->assertJsonPath('datos.id', $demo['id']);
        $this->getJson('/api/materias')->assertOk()->assertJsonCount(12, 'datos');
        $registros = array_map(fn (array $fila): array => [
            'id' => $fila['id'], 'materia_id' => $fila['materia_id'],
            'estado_importacion' => $fila['estado_importacion'], 'excluida' => false,
        ], $datos['registros']);
        $id = $datos['documento']['id'];
        $this->putJson("/api/kardex/{$id}/registros", compact('registros'))->assertOk();
        $resultado = $this->postJson("/api/kardex/{$id}/confirmar")->assertOk()->json('resultado');
        $this->assertEqualsCanonicalizing(['CCOS260', 'SSCO100', 'CCOS258'], $resultado['aprobadas']);
        $this->assertSame(3, $resultado['total_aprobadas']);
        $historial = $this->getJson('/api/historial')->assertOk()->json('datos');
        $this->assertSame($resultado['historial_id'], $historial['id']);
        $this->assertEquals(22, $historial['creditos_aprobados']);
        $this->assertSame('por_verificar', collect($historial['estados'])->firstWhere('codigo', 'CCOS262')['estado']);
        $this->assertSame('aprobada', collect($historial['estados'])->firstWhere('codigo', 'CCOS260')['estado']);
        $this->getJson('/api/materias?mapa_curricular_id='.$datos['mapa']['id'])->assertOk()->assertJsonCount(4, 'datos');
        $this->postJson('/api/historiales/'.$historial['id'].'/simulaciones', ['seleccionadas' => ['CCOS262']])->assertUnprocessable();
        $objetivos = $this->getJson('/api/objetivos-profesionales')->assertOk()->json('datos');
        $plan = $this->postJson('/api/planes', ['historial_id' => $historial['id'], 'objetivo_id' => $objetivos[0]['id'], 'limite' => 3])
            ->assertCreated()->assertJsonPath('datos.parcial', true)->assertJsonPath('datos.etapas', [])->json('datos');
        $this->assertSame('CCOS262', $plan['pendientes_historial'][0]['codigo']);
        $this->assertDatabaseCount('materias_aprobadas', 3);
        $this->postJson("/api/kardex/{$id}/confirmar")->assertOk()->assertJsonPath('resultado.total_aprobadas', 3);
    }

    public function test_kardex_real_cuando_se_proporciona_localmente(): void
    {
        $ruta = getenv('KARDEX_PDF_REAL');
        if (! $ruta || ! is_file($ruta)) {
            $this->markTestSkipped('Proporciona KARDEX_PDF_REAL para comprobar un documento local sin incorporarlo al repositorio.');
        }
        $lector = app(LectorKardexServicio::class);
        $filas = collect($lector->parsearFilas($lector->extraerTexto($ruta)));
        $this->assertCount(67, $filas);
        $this->assertCount(47, $filas->unique('clave_detectada'));
        $aprobadas = $filas->whereIn('estado_detectado', ['APROBADA', 'ACREDITADA'])->unique('clave_detectada');
        $this->assertCount(46, $aprobadas);
        $this->assertEquals(264, $aprobadas->sum(fn (array $fila): float => (float) $fila['creditos_detectados']));
        $porNrc = $filas->keyBy('nrc_detectado');
        $this->assertSame('Otoño 2022', $porNrc['62940']['periodo_detectado']);
        $this->assertSame('Verano 2024', $porNrc['40937']['periodo_detectado']);
        $this->assertSame('Primavera 2025', $porNrc['42177']['periodo_detectado']);
        $this->assertSame('EN CURSO', $porNrc['24745']['estado_detectado']);
        $this->assertNull($porNrc['24745']['calificacion_detectada']);
    }
}
