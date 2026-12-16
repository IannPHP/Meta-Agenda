<?php

namespace Database\Seeders;

use App\Models\Alocacao;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Notificacao;
use App\Models\Professor;
use App\Models\Sala;
use App\Models\Turma;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Preenche o sistema com dados FICTÍCIOS baseados nos cursos já cadastrados.
 *
 * Rodar (Docker):
 *   docker compose exec app php artisan db:seed --class=DadosFicticiosSeeder
 *
 * - Não apaga nada. Pode rodar mais de uma vez: o que já existe é reaproveitado.
 * - Para cada curso: turmas (1º, 2º, 3º e 4º semestre), disciplinas
 *   de acordo com o nome do curso, aulas de segunda a sexta e avisos.
 * - Os horários são montados sem conflito de professor, sala ou turma.
 */
class DadosFicticiosSeeder extends Seeder
{
    /** Disciplinas por área. A chave é procurada no nome do curso. */
    private array $disciplinasPorArea = [
        'sistemas|software|computa|informa|análise|analise|desenvolvimento|ads|tsi|programa|dados|ciência da comp' => [
            'Algoritmos e Lógica de Programação', 'Banco de Dados', 'Programação Web', 'Engenharia de Software',
            'Estrutura de Dados', 'Redes de Computadores', 'Programação Orientada a Objetos', 'Sistemas Operacionais',
            'Desenvolvimento Mobile', 'Interface e Experiência do Usuário', 'Segurança da Informação', 'Projeto Integrador',
        ],
        'redes|telecom|infraestrutura' => [
            'Fundamentos de Redes', 'Cabeamento Estruturado', 'Roteamento e Comutação', 'Sistemas Operacionais de Rede',
            'Segurança de Redes', 'Computação em Nuvem', 'Administração de Servidores Linux', 'Redes sem Fio',
        ],
        'civil' => [
            'Cálculo I', 'Desenho Técnico', 'Mecânica dos Solos', 'Resistência dos Materiais',
            'Topografia', 'Materiais de Construção', 'Estruturas de Concreto', 'Hidráulica',
        ],
        'engenharia' => [
            'Cálculo I', 'Física I', 'Álgebra Linear', 'Desenho Técnico',
            'Química Geral', 'Cálculo II', 'Física II', 'Fenômenos de Transporte',
        ],
        'direito' => [
            'Introdução ao Estudo do Direito', 'Direito Constitucional', 'Direito Civil I', 'Direito Penal I',
            'Teoria Geral do Processo', 'Direito Administrativo', 'Direito do Trabalho', 'Ciência Política',
        ],
        'administra|gestão|gestao|negócio|negocio|marketing|logística|logistica|recursos humanos|rh' => [
            'Teoria Geral da Administração', 'Matemática Financeira', 'Gestão de Pessoas', 'Marketing',
            'Contabilidade Geral', 'Logística', 'Empreendedorismo', 'Planejamento Estratégico',
        ],
        'contáb|contab' => [
            'Contabilidade Introdutória', 'Contabilidade de Custos', 'Matemática Financeira', 'Direito Tributário',
            'Auditoria', 'Análise das Demonstrações Contábeis', 'Contabilidade Pública', 'Perícia Contábil',
        ],
        'enfermagem|saúde|saude|biomedicina|farmácia|farmacia|fisioterapia|nutrição|nutricao|odonto|medicina' => [
            'Anatomia Humana', 'Fisiologia', 'Bioquímica', 'Microbiologia',
            'Saúde Coletiva', 'Farmacologia', 'Semiologia', 'Ética e Bioética',
        ],
        'psicologia' => [
            'Psicologia do Desenvolvimento', 'Teorias da Personalidade', 'Psicologia Social', 'Neurociências',
            'Psicopatologia', 'Métodos de Pesquisa em Psicologia', 'Psicologia Organizacional', 'Ética Profissional',
        ],
        'pedagogia|licenciatura|letras|história|historia|geografia|educação|educacao' => [
            'Didática', 'Psicologia da Educação', 'Políticas Educacionais', 'Alfabetização e Letramento',
            'Avaliação da Aprendizagem', 'Educação Inclusiva', 'Metodologia do Ensino', 'Estágio Supervisionado',
        ],
        'arquitetura|design' => [
            'Desenho Arquitetônico', 'História da Arte', 'Plástica', 'Projeto de Arquitetura I',
            'Teoria da Cor', 'Computação Gráfica', 'Conforto Ambiental', 'Paisagismo',
        ],
    ];

    /** Usadas quando o nome do curso não bate com nenhuma área acima. */
    private array $disciplinasGerais = [
        'Metodologia Científica', 'Comunicação e Expressão', 'Estatística Aplicada', 'Ética e Cidadania',
        'Matemática Básica', 'Gestão de Projetos', 'Empreendedorismo', 'Tópicos Especiais',
    ];

    private array $professores = [
        ['Ana Paula Ribeiro', '40123456701'],   ['Carlos Eduardo Lima', '40123456702'],
        ['Fernanda Oliveira', '40123456703'],   ['Rafael Santos', '40123456704'],
        ['Juliana Martins', '40123456705'],     ['Bruno Carvalho', '40123456706'],
        ['Patrícia Gomes', '40123456707'],      ['Thiago Pereira', '40123456708'],
        ['Camila Rocha', '40123456709'],        ['Leonardo Araújo', '40123456710'],
        ['Mariana Barbosa', '40123456711'],     ['Gustavo Nascimento', '40123456712'],
        ['Larissa Mendes', '40123456713'],      ['Felipe Cardoso', '40123456714'],
        ['Beatriz Teixeira', '40123456715'],    ['Diego Moreira', '40123456716'],
    ];

    private array $salas = [
        ['Sala 101', 40, null],          ['Sala 102', 40, null],
        ['Sala 103', 45, null],          ['Sala 201', 50, null],
        ['Sala 202', 50, null],          ['Sala 203', 35, null],
        ['Laboratório de Informática 1', 30, 'Laboratório'],
        ['Laboratório de Informática 2', 30, 'Laboratório'],
        ['Laboratório Multidisciplinar', 25, 'Laboratório'],
        ['Auditório Central', 150, 'Auditório'],
    ];

    /** Dois horários de aula por turno. */
    private array $horarios = [
        'Manhã' => [['07:30', '09:10'], ['09:20', '11:00']],
        'Tarde' => [['13:30', '15:10'], ['15:20', '17:00']],
        'Noite' => [['19:00', '20:40'], ['20:50', '22:30']],
    ];

    private array $dias = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta'];

    public function run(): void
    {
        $cursos = Curso::orderBy('id')->get();

        if ($cursos->isEmpty()) {
            $this->command?->warn('Nenhum curso cadastrado. Crie os cursos no Painel Admin e rode de novo.');
            return;
        }

        // Professores e salas são compartilhados por todos os cursos
        foreach ($this->professores as [$nome, $cpf]) {
            Professor::firstOrCreate(['cpf' => $cpf], ['nome' => $nome]);
        }
        foreach ($this->salas as [$nome, $capacidade, $tipo]) {
            Sala::firstOrCreate(['nome' => $nome], ['capacidade' => $capacidade, 'tipo' => $tipo]);
        }

        $professores = Professor::orderBy('id')->get();
        $salas       = Sala::orderBy('id')->get();
        $iProf = 0;
        $iSala = 0;

        foreach ($cursos as $curso) {
            $nomesDisc = $this->disciplinasDoCurso($curso->nome);

            $disciplinas = collect($nomesDisc)->map(
                fn ($nome) => Disciplina::firstOrCreate(['nome' => $nome, 'curso_id' => $curso->id])
            )->values();

            $turmasDef = [
                ['1º Semestre', 'Noite'], ['2º Semestre', 'Noite'],
                ['3º Semestre', 'Noite'], ['4º Semestre', 'Noite'],
                ['1º Semestre', 'Manhã'],
            ];

            foreach ($turmasDef as $t => [$semestre, $turno]) {
                $turma = Turma::firstOrCreate([
                    'curso_id' => $curso->id,
                    'semestre' => $semestre,
                    'turno'    => $turno,
                ]);

                // turma que já tem aulas não recebe mais nada
                if ($turma->alocacoes()->exists()) {
                    continue;
                }

                // 5 aulas por semana (uma por dia), alternando os dois horários do turno
                foreach ($this->dias as $d => $dia) {
                    $disciplina = $disciplinas[($t * 2 + $d) % $disciplinas->count()];
                    [$inicio, $fim] = $this->horarios[$turno][$d % 2];

                    // procura um professor e uma sala livres nesse horário
                    $professor = $this->livre($professores, $iProf, fn ($p) => !$this->ocupado('professor_id', $p->id, $dia, $inicio, $fim));
                    $sala      = $this->livre($salas, $iSala, fn ($s) => !$this->ocupado('sala_id', $s->id, $dia, $inicio, $fim));

                    if (!$professor || !$sala) {
                        continue;
                    }

                    $alocacao = Alocacao::create([
                        'professor_id'  => $professor->id,
                        'disciplina_id' => $disciplina->id,
                        'sala_id'       => $sala->id,
                        'dia_semana'    => $dia,
                        'hora_inicio'   => $inicio,
                        'hora_fim'      => $fim,
                        'observacao'    => null,
                    ]);
                    $alocacao->turmas()->attach($turma->id);
                }

                $this->avisos($turma, $curso->nome);
            }

            $this->command?->info("✔ {$curso->nome}: " . count($nomesDisc) . ' disciplinas, ' . count($turmasDef) . ' turmas');
        }

        $this->command?->info('Pronto! Professores para testar a consulta: CPF 40123456701 até 40123456716.');
    }

    private function disciplinasDoCurso(string $nomeCurso): array
    {
        $nome = Str::lower($nomeCurso);

        foreach ($this->disciplinasPorArea as $chaves => $lista) {
            foreach (explode('|', $chaves) as $chave) {
                if (Str::contains($nome, $chave)) {
                    return $lista;
                }
            }
        }

        return $this->disciplinasGerais;
    }

    /** Percorre a lista em rodízio e devolve o primeiro item que passa no teste. */
    private function livre($lista, int &$indice, callable $teste)
    {
        for ($i = 0; $i < $lista->count(); $i++) {
            $item = $lista[($indice + $i) % $lista->count()];
            if ($teste($item)) {
                $indice = ($indice + $i + 1) % $lista->count();
                return $item;
            }
        }
        return null;
    }

    private function ocupado(string $coluna, int $id, string $dia, string $inicio, string $fim): bool
    {
        return Alocacao::where($coluna, $id)
            ->where('dia_semana', $dia)
            ->where('hora_inicio', '<', $fim)
            ->where('hora_fim', '>', $inicio)
            ->exists();
    }

    private function avisos(Turma $turma, string $curso): void
    {
        if ($turma->notificacoes()->exists()) {
            return;
        }

        $modelos = [
            ['Boas-vindas ao semestre', "Sejam bem-vindos ao {$turma->semestre} de {$curso}! Confiram o horário de aulas no MetaAgenda.", 'institucional'],
            ['Alteração de sala', 'A aula de quarta-feira desta semana será no Laboratório Multidisciplinar.', 'alteração de sala'],
            ['Aula cancelada', 'Não haverá aula na próxima sexta-feira por conta de reunião pedagógica.', 'cancelamento'],
            ['Prazo de rematrícula', 'A rematrícula encerra nesta sexta-feira. Procure a secretaria em caso de dúvidas.', 'urgente'],
        ];

        foreach (array_slice($modelos, 0, 2 + ($turma->id % 2)) as [$titulo, $mensagem, $tipo]) {
            Notificacao::create([
                'turma_id' => $turma->id,
                'titulo'   => $titulo,
                'mensagem' => $mensagem,
                'tipo'     => $tipo,
            ]);
        }
    }
}
