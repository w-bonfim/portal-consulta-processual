<?php

namespace App\DataFixtures;

use App\Entity\Assunto;
use App\Entity\Classe;
use App\Entity\Movimentacao;
use App\Entity\Parte;
use App\Entity\Polo;
use App\Entity\Processo;
use App\Entity\ProcessoParte;
use App\Entity\Situacao;
use App\Entity\TipoMovimento;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProcessoFixtures extends Fixture
{
    private const SITUACOES = [
        'em-andamento' => 'Em andamento',
        'aguardando-ato' => 'Aguardando ato',
        'baixado' => 'Baixado',
        'suspenso' => 'Suspenso',
    ];

    private const POLOS = ['Autor', 'Réu', 'Terceiro', 'Interessado'];

    private const TIPOS_MOVIMENTO = [
        'Distribuição', 'Despacho', 'Decisão', 'Sentença', 'Juntada de petição',
        'Juntada de documento', 'Conclusão ao juiz', 'Arquivamento', 'Expedição de intimação',
        'Expedição de mandado', 'Audiência designada', 'Trânsito em julgado', 'Citação',
    ];

    private const PJ = '/Ltda|S\.A\.|Município|Estado|Fazenda|Instituto|Banco|Operadora|Transportes|Seguradora|Construtora|Condomínio|Ministério|Empresa/u';

    private ObjectManager $manager;
    private array $situacoes = [];
    private array $polos = [];
    private array $tipos = [];
    private array $classes = [];
    private array $assuntos = [];
    private array $partes = [];

    public function load(ObjectManager $manager): void
    {
        $this->manager = $manager;

        foreach (self::SITUACOES as $slug => $descricao) {
            $situacao = (new Situacao())->setDescricao($descricao)->setSlug($slug);
            $manager->persist($this->situacoes[$slug] = $situacao);
        }

        foreach (self::POLOS as $descricao) {
            $manager->persist($this->polos[$descricao] = (new Polo())->setDescricao($descricao));
        }

        foreach (self::TIPOS_MOVIMENTO as $descricao) {
            $manager->persist($this->tipos[$descricao] = (new TipoMovimento())->setDescricao($descricao));
        }

        foreach ($this->dados() as $item) {
            $processo = (new Processo())
                ->setNumeroProcesso($item['numero'])
                ->setClasse($this->classe($item['classe']))
                ->setAssunto($this->assunto($item['assunto']))
                ->setSituacao($this->situacoes[$item['situacao']])
                ->setDataDistribuicao(new \DateTimeImmutable($item['distribuicao']))
                ->setDescricao($item['descricao']);

            $processo->addParte($this->vinculo($item['autor'], 'Autor'));
            $processo->addParte($this->vinculo($item['reu'], 'Réu'));

            foreach ($this->movimentacoes($item) as [$tipo, $data, $descricao]) {
                $processo->addMovimentacao(
                    (new Movimentacao())
                        ->setTipoMovimento($this->tipos[$tipo])
                        ->setDataMovimentacao(new \DateTimeImmutable($data))
                        ->setDescricao($descricao)
                );
            }

            $manager->persist($processo);
        }

        $manager->flush();
    }

    private function movimentacoes(array $item): array
    {
        if (isset($item['movimentacoes'])) {
            return $item['movimentacoes'];
        }

        $inicio = new \DateTimeImmutable($item['distribuicao'].' 09:00');
        [$tipo, $data, $descricao] = $item['ultima'];
        $fim = new \DateTimeImmutable($data);

        return [
            ['Distribuição', $inicio->format('Y-m-d H:i'), 'Processo distribuído.'],
            ['Citação', $inicio->modify('+15 days 14:20')->format('Y-m-d H:i'), 'Parte ré citada.'],
            ['Juntada de petição', $fim->modify('-6 days 10:30')->format('Y-m-d H:i'), 'Petição juntada aos autos.'],
            [$tipo, $data, $descricao],
        ];
    }

    private function classe(string $descricao): Classe
    {
        if (!isset($this->classes[$descricao])) {
            $this->manager->persist($this->classes[$descricao] = (new Classe())->setDescricao($descricao));
        }

        return $this->classes[$descricao];
    }

    private function assunto(string $descricao): Assunto
    {
        if (!isset($this->assuntos[$descricao])) {
            $this->manager->persist($this->assuntos[$descricao] = (new Assunto())->setDescricao($descricao));
        }

        return $this->assuntos[$descricao];
    }

    private function vinculo(string $nome, string $polo): ProcessoParte
    {
        if (!isset($this->partes[$nome])) {
            $parte = (new Parte())
                ->setNome($nome)
                ->setTipo(preg_match(self::PJ, $nome) ? 'PJ' : 'PF')
                ->setAdvogado('N');
            $this->manager->persist($this->partes[$nome] = $parte);
        }

        return (new ProcessoParte())->setParte($this->partes[$nome])->setPolo($this->polos[$polo]);
    }

    private function dados(): array
    {
        return [
            [
                'numero' => '0001234-56.2024.8.19.0001',
                'autor' => 'João da Silva', 'reu' => 'Município de Vila Nova',
                'classe' => 'Ação Civil Pública', 'assunto' => 'Responsabilidade Civil',
                'situacao' => 'em-andamento', 'distribuicao' => '2024-01-10',
                'descricao' => 'Ação sobre manutenção de via pública.',
                'movimentacoes' => [
                    ['Distribuição', '2024-01-10 09:00', 'Processo distribuído.'],
                    ['Juntada de petição', '2026-11-10 16:48', 'Petição da parte autora.'],
                    ['Conclusão ao juiz', '2026-11-14 09:15', 'Conclusos para decisão.'],
                    ['Despacho', '2026-11-17 14:32', 'Proferido despacho.'],
                ],
            ],
            [
                'numero' => '0009876-11.2023.8.19.0001',
                'autor' => 'Maria Santos', 'reu' => 'Estado do Rio Claro',
                'classe' => 'Mandado de Segurança', 'assunto' => 'Concurso Público',
                'situacao' => 'aguardando-ato', 'distribuicao' => '2023-03-22',
                'descricao' => 'Mandado de segurança sobre nomeação em concurso.',
                'ultima' => ['Conclusão ao juiz', '2026-11-16 10:21', 'Conclusos para decisão.'],
            ],
            [
                'numero' => '0012345-77.2022.8.19.0001',
                'autor' => 'Empresa Alfa Ltda.', 'reu' => 'Fazenda Estadual',
                'classe' => 'Execução Fiscal', 'assunto' => 'Dívida Ativa',
                'situacao' => 'em-andamento', 'distribuicao' => '2022-06-05',
                'descricao' => 'Execução de crédito tributário estadual.',
                'ultima' => ['Juntada de petição', '2026-11-14 18:05', 'Petição de parcelamento juntada.'],
            ],
            [
                'numero' => '0011111-22.2021.8.19.0001',
                'autor' => 'Carlos Pereira', 'reu' => 'Instituto de Previdência',
                'classe' => 'Ação Previdenciária', 'assunto' => 'Aposentadoria',
                'situacao' => 'baixado', 'distribuicao' => '2021-02-18',
                'descricao' => 'Revisão de benefício previdenciário.',
                'ultima' => ['Arquivamento', '2026-11-10 09:03', 'Autos arquivados definitivamente.'],
            ],
            [
                'numero' => '0020456-39.2024.8.19.0001',
                'autor' => 'Ana Ribeiro', 'reu' => 'Banco Horizonte S.A.',
                'classe' => 'Procedimento Comum Cível', 'assunto' => 'Contratos Bancários',
                'situacao' => 'aguardando-ato', 'distribuicao' => '2024-04-02',
                'descricao' => 'Revisão de cláusulas contratuais.',
                'ultima' => ['Expedição de intimação', '2026-11-09 15:40', 'Intimação expedida à parte ré.'],
            ],
            [
                'numero' => '0031678-05.2023.8.19.0001',
                'autor' => 'Condomínio Solar', 'reu' => 'Pedro Almeida',
                'classe' => 'Cobrança', 'assunto' => 'Despesas Condominiais',
                'situacao' => 'em-andamento', 'distribuicao' => '2023-08-14',
                'descricao' => 'Cobrança de taxas condominiais em atraso.',
                'ultima' => ['Audiência designada', '2026-11-08 11:12', 'Audiência de conciliação designada.'],
            ],
            [
                'numero' => '0044890-61.2022.8.19.0001',
                'autor' => 'Luciana Costa', 'reu' => 'Construtora Pilar Ltda.',
                'classe' => 'Indenização por Danos Morais', 'assunto' => 'Vícios de Construção',
                'situacao' => 'baixado', 'distribuicao' => '2022-09-30',
                'descricao' => 'Indenização por defeitos em imóvel.',
                'ultima' => ['Trânsito em julgado', '2026-11-05 17:25', 'Certificado o trânsito em julgado.'],
            ],
            [
                'numero' => '0052013-84.2024.8.19.0001',
                'autor' => 'Ministério Público', 'reu' => 'Rafael Moura',
                'classe' => 'Ação Penal', 'assunto' => 'Crimes contra o Patrimônio',
                'situacao' => 'em-andamento', 'distribuicao' => '2024-05-20',
                'descricao' => 'Ação penal pública.',
                'ultima' => ['Decisão', '2026-11-04 13:50', 'Recebida a denúncia.'],
            ],
            [
                'numero' => '0067234-18.2023.8.19.0001',
                'autor' => 'Beatriz Lima', 'reu' => 'Operadora Saúde Mais',
                'classe' => 'Obrigação de Fazer', 'assunto' => 'Planos de Saúde',
                'situacao' => 'aguardando-ato', 'distribuicao' => '2023-11-07',
                'descricao' => 'Cobertura de procedimento médico.',
                'ultima' => ['Conclusão ao juiz', '2026-11-01 08:44', 'Conclusos para sentença.'],
            ],
            [
                'numero' => '0078345-50.2021.8.19.0001',
                'autor' => 'Marcos Vieira', 'reu' => 'Transportes Rota Sul',
                'classe' => 'Ação de Despejo', 'assunto' => 'Locação de Imóvel',
                'situacao' => 'baixado', 'distribuicao' => '2021-07-12',
                'descricao' => 'Despejo por falta de pagamento.',
                'ultima' => ['Arquivamento', '2026-10-29 16:10', 'Autos arquivados.'],
            ],
            [
                'numero' => '0089456-93.2024.8.19.0001',
                'autor' => 'Fernanda Rocha', 'reu' => 'Município de Vila Nova',
                'classe' => 'Mandado de Segurança', 'assunto' => 'Licença Ambiental',
                'situacao' => 'em-andamento', 'distribuicao' => '2024-08-26',
                'descricao' => 'Mandado de segurança sobre licença de funcionamento.',
                'ultima' => ['Juntada de documento', '2026-10-27 10:05', 'Documento juntado pela impetrante.'],
            ],
            [
                'numero' => '0090567-26.2022.8.19.0001',
                'autor' => 'Paulo Martins', 'reu' => 'Seguradora Atlântica',
                'classe' => 'Procedimento Comum Cível', 'assunto' => 'Seguro',
                'situacao' => 'aguardando-ato', 'distribuicao' => '2022-12-01',
                'descricao' => 'Cobrança de indenização securitária.',
                'ultima' => ['Expedição de mandado', '2026-10-24 14:18', 'Mandado de citação expedido.'],
            ],
        ];
    }
}
