<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Edicao extends Model
{
    use HasFactory;

    /**
     * Nome da tabela na base de dados.
     *
     * @var string
     */
    protected $table = 'edicoes';

    /**
     * Atributos atribuíveis em massa (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'titulo',
        'curso',
        'descricao',
        'palavras_chave',
        'tipo_documento',
        'orientador',
        'coautores',
        'ano_academico',
        'capa',
        'ficheiro_pdf',
        'status',
        'motivo_rejeicao',
        'views',
        'downloads',
        'similaridade_porcentagem',
        'similaridade_revista_id',
    ];

    /**
     * Casting de tipos de dados.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'coautores'                => 'array',
        'views'                    => 'integer',
        'downloads'                => 'integer',
        'similaridade_porcentagem' => 'float',
    ];

    /**
     * Relação: A edição pertence a um Utilizador (Autor principal do artigo).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relação: A edição possui muitos Comentários.
     */
    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class, 'edicao_id')->latest();
    }

    /**
     * Relação: A edição possui muitas Avaliações.
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'edicao_id')->latest();
    }

    /**
     * Calcula a média de classificações (estrelas de 1 a 5).
     */
    public function mediaEstrelas(): float
    {
        if (!Schema::hasTable('avaliacoes')) {
            return 0.0;
        }

        $coluna = Schema::hasColumn('avaliacoes', 'estrelas') ? 'estrelas' : 'nota';

        if (!Schema::hasColumn('avaliacoes', $coluna)) {
            return 0.0;
        }

        $media = $this->avaliacoes()->avg($coluna);

        return round((float) ($media ?? 0), 1);
    }

    /**
     * Retorna o total de avaliações submetidas.
     */
    public function totalAvaliacoes(): int
    {
        if (!Schema::hasTable('avaliacoes')) {
            return 0;
        }

        return $this->avaliacoes()->count();
    }

    /**
     * Accessor para obter o caminho do PDF.
     */
    public function getCaminhoPdfAttribute(): ?string
    {
        return $this->ficheiro_pdf;
    }
}