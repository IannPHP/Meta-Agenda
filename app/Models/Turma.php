<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    protected $table = 'turmas';
    protected $fillable = ['nome', 'semestre', 'turno', 'curso_id'];

    /**
     * A coluna "nome" é obrigatória no banco, mas o formulário de turmas
     * não tem esse campo (só curso, semestre e turno). Antes isso gerava o
     * erro "Field 'nome' doesn't have a default value" ao criar turma.
     * Agora o nome é montado automaticamente: "Curso - Semestre - Turno".
     */
    protected static function booted(): void
    {
        static::saving(function (Turma $turma) {
            if (blank($turma->nome) || $turma->isDirty(['curso_id', 'semestre', 'turno'])) {
                $curso = Curso::find($turma->curso_id);
                $turma->nome = trim(($curso->nome ?? 'Turma') . " - {$turma->semestre} - {$turma->turno}");
            }
        });
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function alocacoes()
    {
        return $this->belongsToMany(Alocacao::class, 'alocacao_turma');
    }

    public function notificacoes()
    {
        return $this->hasMany(Notificacao::class);
    }

    public function getNomeCompletoAttribute(): string
    {
        $curso = $this->curso->nome ?? '';
        return "{$curso} - {$this->semestre} - {$this->turno}";
    }
}
