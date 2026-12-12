<?php

namespace Tests\Feature;

use App\Models\Edicao;
use App\Models\StatusEdicao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EdicaoFluxoTest extends TestCase
{
    use RefreshDatabase;

    private function criarUsuarioComPapel(string $papel): User
    {
        return User::factory()->create([
            'role' => $papel,
        ]);
    }

    private function estadoPendente(): string
    {
        return defined(StatusEdicao::class . '::PENDENTE') ? StatusEdicao::PENDENTE : 'pendente';
    }

    private function estadoAprovado(): string
    {
        return defined(StatusEdicao::class . '::APROVADO') ? StatusEdicao::APROVADO : 'aprovado';
    }

    public function test_autor_consegue_submeter_edicao_com_arquivos_no_disco_configurado(): void
    {
        $disco = config('filesystems.default', 'public');
        Storage::fake($disco);
        Storage::fake('public');

        $autor = $this->criarUsuarioComPapel('estudante');
        $pdf = UploadedFile::fake()->create('artigo-fct.pdf', 200, 'application/pdf');
        $capa = UploadedFile::fake()->create('capa-edicao.jpg', 150, 'image/jpeg');

        $response = $this->actingAs($autor)->post('/revistas', [
            'titulo' => 'Estudo sobre Sistemas de Informação em Dondo',
            'curso' => 'Lic. em Informática',
            'descricao' => 'Resumo detalhado de teste automatizado do portal académico.',
            'ficheiro_pdf' => $pdf,
            'capa' => $capa,
        ]);

        $response->assertStatus(302);

        $edicao = Edicao::first();
        $this->assertNotNull($edicao);
        $this->assertSame($this->estadoPendente(), $edicao->status);
        $this->assertSame($disco, $edicao->storage_disk);
        $this->assertNotNull($edicao->ficheiro_pdf);
        Storage::disk($disco)->assertExists($edicao->ficheiro_pdf);
    }

    public function test_usuario_sem_permissao_nao_consegue_acessar_painel_avaliador(): void
    {
        $estudante = $this->criarUsuarioComPapel('estudante');

        $response = $this->actingAs($estudante)->get('/professor/dashboard');

        $response->assertForbidden();
    }

    public function test_download_funciona_para_edicao_aprovada(): void
    {
        $disco = config('filesystems.default', 'public');
        Storage::fake($disco);
        Storage::fake('public');

        $caminhoPdf = 'pdfs/teste-aprovado.pdf';
        Storage::disk($disco)->put($caminhoPdf, '%PDF-1.4 conteudo de teste');

        $autor = $this->criarUsuarioComPapel('estudante');

        $edicao = Edicao::create([
            'user_id' => $autor->id,
            'titulo' => 'Artigo Aprovado em Dondo',
            'curso' => 'Lic. em Informática',
            'descricao' => 'Trabalho académico aprovado para leitura e download.',
            'ficheiro_pdf' => $caminhoPdf,
            'storage_disk' => $disco,
            'status' => $this->estadoAprovado(),
            'views' => 0,
            'downloads' => 0,
        ]);

        $downloadResp = $this->actingAs($autor)->get("/revistas/{$edicao->id}/download");

        $downloadResp->assertOk();
        $this->assertSame(1, $edicao->fresh()->downloads);
    }
}