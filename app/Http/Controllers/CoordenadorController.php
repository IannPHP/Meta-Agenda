<?php

namespace App\Http\Controllers;

use App\Models\Alocacao;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Notificacao;
use App\Models\Professor;
use App\Models\Sala;
use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoordenadorController extends Controller
{
    private function coordenador()
    {
        return Auth::guard('coordenador')->user();
    }

    /**
     * Cursos que o usuário logado pode gerenciar.
     * - Coordenação (is_admin): todos os cursos, inclusive os recém-criados.
     * - Coordenador de curso: apenas os cursos vinculados a ele.
     */
    private function cursosPermitidos()
    {
        $user = $this->coordenador();

        if ($user->is_admin) {
            return Curso::orderBy('nome')->get();
        }

        return $user->cursos;
    }

    private function cursosIds()
    {
        return $this->cursosPermitidos()->pluck('id');
    }

    // DASHBOARD
    public function dashboard()
    {
        $coordenador = $this->coordenador()->load('cursos');
        $cursosIds   = $this->cursosIds();
        if ($coordenador->is_admin) {
            $coordenador->setRelation('cursos', $this->cursosPermitidos());
        }

        $totalAlocacoes   = Alocacao::whereHas('turmas', fn($q) => $q->whereIn('curso_id', $cursosIds))->count();
        $totalTurmas      = Turma::whereIn('curso_id', $cursosIds)->count();
        $totalProfessores = Professor::count();

        $alocacoesRecentes = Alocacao::with(['disciplina', 'professor', 'sala', 'turmas'])
            ->whereHas('turmas', fn($q) => $q->whereIn('curso_id', $cursosIds))
            ->latest()->limit(5)->get();

        $notificacoesRecentes = Notificacao::with('turma')
            ->whereHas('turma', fn($q) => $q->whereIn('curso_id', $cursosIds))
            ->latest()->limit(5)->get();

        return view('coordenador.dashboard', compact(
            'coordenador', 'totalAlocacoes', 'totalTurmas',
            'totalProfessores', 'alocacoesRecentes', 'notificacoesRecentes'
        ));
    }

    // TURMAS
    public function turmas()
    {
        $cursosIds = $this->cursosIds();
        $turmas    = Turma::with('curso')->whereIn('curso_id', $cursosIds)->get();
        $cursos    = $this->cursosPermitidos();
        return view('coordenador.turmas', compact('turmas', 'cursos'));
    }

    public function storeTurma(Request $request)
    {
        $request->validate([
            'semestre' => 'required|string|max:50',
            'turno'    => 'required|string',
            'curso_id' => 'required|exists:cursos,id',
        ]);
        if (!$this->cursosIds()->contains((int) $request->curso_id)) {
            return back()->with('error', 'Sem permissão para este curso.');
        }
        $existe = Turma::where($request->only('curso_id', 'semestre', 'turno'))->exists();
        if ($existe) {
            return back()->with('error', 'Já existe uma turma com esse curso, semestre e turno.');
        }
        Turma::create($request->only('semestre', 'turno', 'curso_id'));
        return back()->with('success', 'Turma criada com sucesso!');
    }

    public function updateTurma(Request $request, $id)
    {
        $turma = Turma::whereIn('curso_id', $this->cursosIds())->findOrFail($id);
        $request->validate([
            'semestre' => 'required|string|max:50',
            'turno'    => 'required|string',
            'curso_id' => 'required|exists:cursos,id',
        ]);
        if (!$this->cursosIds()->contains((int) $request->curso_id)) {
            return back()->with('error', 'Sem permissão para este curso.');
        }
        $turma->update($request->only('semestre', 'turno', 'curso_id'));
        return back()->with('success', 'Turma atualizada!');
    }

    public function deleteTurma($id)
    {
        Turma::whereIn('curso_id', $this->cursosIds())->findOrFail($id)->delete();
        return back()->with('success', 'Turma removida!');
    }

    // PROFESSORES
    public function professores()
    {
        $professores = Professor::withCount('alocacoes')->get();
        return view('coordenador.professores', compact('professores'));
    }

    public function storeProfessor(Request $request)
    {
        $request->merge(['cpf' => preg_replace('/\D/', '', (string) $request->cpf)]);
        $request->validate([
            'nome' => 'required|string|max:150',
            'cpf'  => 'required|string|size:11|unique:professores,cpf',
        ]);
        Professor::create($request->only('nome', 'cpf'));
        return back()->with('success', 'Professor cadastrado!');
    }

    public function updateProfessor(Request $request, $id)
    {
        $prof = Professor::findOrFail($id);
        $request->merge(['cpf' => preg_replace('/\D/', '', (string) $request->cpf)]);
        $request->validate([
            'nome' => 'required|string|max:150',
            'cpf'  => 'required|string|size:11|unique:professores,cpf,' . $id,
        ]);
        $prof->update($request->only('nome', 'cpf'));
        return back()->with('success', 'Professor atualizado!');
    }

    public function deleteProfessor($id)
    {
        Professor::findOrFail($id)->delete();
        return back()->with('success', 'Professor removido!');
    }

    // DISCIPLINAS
    public function disciplinas()
    {
        $cursosIds   = $this->cursosIds();
        $disciplinas = Disciplina::with('curso')->whereIn('curso_id', $cursosIds)->get();
        $cursos      = $this->cursosPermitidos();
        return view('coordenador.disciplinas', compact('disciplinas', 'cursos'));
    }

    public function storeDisciplina(Request $request)
    {
        $request->validate([
            'nome'     => 'required|string|max:150',
            'curso_id' => 'required|exists:cursos,id',
        ]);
        if (!$this->cursosIds()->contains((int) $request->curso_id)) {
            return back()->with('error', 'Sem permissão para este curso.');
        }
        Disciplina::create($request->only('nome', 'curso_id'));
        return back()->with('success', 'Disciplina criada!');
    }

    public function updateDisciplina(Request $request, $id)
    {
        $disc = Disciplina::whereIn('curso_id', $this->cursosIds())->findOrFail($id);
        $request->validate([
            'nome'     => 'required|string|max:150',
            'curso_id' => 'required|exists:cursos,id',
        ]);
        if (!$this->cursosIds()->contains((int) $request->curso_id)) {
            return back()->with('error', 'Sem permissão para este curso.');
        }
        $disc->update($request->only('nome', 'curso_id'));
        return back()->with('success', 'Disciplina atualizada!');
    }

    public function deleteDisciplina($id)
    {
        Disciplina::whereIn('curso_id', $this->cursosIds())->findOrFail($id)->delete();
        return back()->with('success', 'Disciplina removida!');
    }

    // SALAS
    public function salas()
    {
        $salas = Sala::all();
        return view('coordenador.salas', compact('salas'));
    }

    public function storeSala(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:100']);
        Sala::create($request->only('nome', 'capacidade', 'tipo'));
        return back()->with('success', 'Sala criada!');
    }

    public function updateSala(Request $request, $id)
    {
        Sala::findOrFail($id)->update($request->only('nome', 'capacidade', 'tipo'));
        return back()->with('success', 'Sala atualizada!');
    }

    public function deleteSala($id)
    {
        Sala::findOrFail($id)->delete();
        return back()->with('success', 'Sala removida!');
    }

    // ALOCAÇÕES
    public function alocacoes()
    {
        $cursosIds   = $this->cursosIds();
        $alocacoes   = Alocacao::with(['disciplina', 'professor', 'sala', 'turmas.curso'])
            ->whereHas('turmas', fn($q) => $q->whereIn('curso_id', $cursosIds))
            ->get();
        $disciplinas = Disciplina::whereIn('curso_id', $cursosIds)->get();
        $professores = Professor::orderBy('nome')->get();
        $salas       = Sala::orderBy('nome')->get();
        $turmas      = Turma::with('curso')->whereIn('curso_id', $cursosIds)->get();
        return view('coordenador.alocacoes', compact('alocacoes', 'disciplinas', 'professores', 'salas', 'turmas'));
    }

    public function storeAlocacao(Request $request)
    {
        $request->validate([
            'disciplina_id' => 'required|exists:disciplinas,id',
            'professor_id'  => 'required|exists:professores,id',
            'sala_id'       => 'required|exists:salas,id',
            'dia_semana'    => 'required|string',
            'hora_inicio'   => 'required',
            'hora_fim'      => 'required|after:hora_inicio',
            'turmas'        => 'required|array|min:1',
        ]);

        $conflito = $this->verificarConflito(
            $request->professor_id, $request->sala_id,
            $request->turmas, $request->dia_semana,
            $request->hora_inicio, $request->hora_fim
        );
        if ($conflito) return back()->with('error', $conflito)->withInput();

        $alocacao = Alocacao::create($request->only(
            'disciplina_id', 'professor_id', 'sala_id',
            'dia_semana', 'hora_inicio', 'hora_fim', 'observacao'
        ));
        $alocacao->turmas()->sync($request->turmas);
        return back()->with('success', 'Alocação criada com sucesso!');
    }

    public function updateAlocacao(Request $request, $id)
    {
        $alocacao = Alocacao::findOrFail($id);
        $request->validate([
            'disciplina_id' => 'required|exists:disciplinas,id',
            'professor_id'  => 'required|exists:professores,id',
            'sala_id'       => 'required|exists:salas,id',
            'dia_semana'    => 'required|string',
            'hora_inicio'   => 'required',
            'hora_fim'      => 'required|after:hora_inicio',
            'turmas'        => 'required|array|min:1',
        ]);
        $conflito = $this->verificarConflito(
            $request->professor_id, $request->sala_id,
            $request->turmas ?? [], $request->dia_semana,
            $request->hora_inicio, $request->hora_fim, $id
        );
        if ($conflito) return back()->with('error', $conflito);

        $alocacao->update($request->only(
            'disciplina_id', 'professor_id', 'sala_id',
            'dia_semana', 'hora_inicio', 'hora_fim', 'observacao'
        ));
        $alocacao->turmas()->sync($request->turmas ?? []);
        return back()->with('success', 'Alocação atualizada!');
    }

    public function deleteAlocacao($id)
    {
        $a = Alocacao::findOrFail($id);
        $a->turmas()->detach();
        $a->delete();
        return back()->with('success', 'Alocação removida!');
    }

    // NOTIFICAÇÕES
    public function notificacoes()
    {
        $cursosIds    = $this->cursosIds();
        $notificacoes = Notificacao::with('turma')
            ->whereHas('turma', fn($q) => $q->whereIn('curso_id', $cursosIds))
            ->latest()->get();
        $turmas = Turma::with('curso')->whereIn('curso_id', $cursosIds)->get();
        return view('coordenador.notificacoes', compact('notificacoes', 'turmas'));
    }

    public function storeNotificacao(Request $request)
    {
        $request->validate([
            'turma_id' => 'required|exists:turmas,id',
            'titulo'   => 'required|string|max:200',
            'mensagem' => 'required|string',
        ]);
        Notificacao::create($request->only('turma_id', 'titulo', 'mensagem', 'tipo'));
        return back()->with('success', 'Notificação enviada!');
    }

    public function deleteNotificacao($id)
    {
        Notificacao::findOrFail($id)->delete();
        return back()->with('success', 'Notificação removida!');
    }

    // VERIFICAÇÃO DE CONFLITOS
    private function verificarConflito($professorId, $salaId, $turmasIds, $dia, $inicio, $fim, $ignorarId = null)
    {
        $query = Alocacao::where('dia_semana', $dia)
            ->where(fn($q) => $q->where('hora_inicio', '<', $fim)->where('hora_fim', '>', $inicio));

        if ($ignorarId) $query->where('id', '!=', $ignorarId);

        if ($query->clone()->where('professor_id', $professorId)->exists())
            return 'Conflito: este professor já tem aula neste horário.';

        if ($query->clone()->where('sala_id', $salaId)->exists())
            return 'Conflito: esta sala já está ocupada neste horário.';

        if (!empty($turmasIds) && $query->clone()->whereHas('turmas', fn($q) => $q->whereIn('turmas.id', $turmasIds))->exists())
            return 'Conflito: uma ou mais turmas já têm aula neste horário.';

        return null;
    }
}
