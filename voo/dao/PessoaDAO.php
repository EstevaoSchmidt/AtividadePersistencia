<?php

require_once("util/Conexao.php");
require_once("modelo/Comissario.php");
require_once("modelo/Funcionario.php");
require_once("modelo/Passageiro.php");
require_once("modelo/Pessoa.php");
require_once("modelo/Piloto.php");

class PessoaDAO
{

    public function inserir(Pessoa $pessoa)
    {

        $sql = "INSERT INTO pessoas
                (tipo, idade, cpf, nome, numVoo, horarioDeEmbarque,
                servico, avaliacao, tipoVoo, tempoDeVoo, nomeCompania,
                salario, destino, nomeAssento, classe, cliente, tipoDeLicenca)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        if ($pessoa instanceof Comissario) {

            $stm->execute(array(
                $pessoa->getTipo(),
                $pessoa->getIdade(),
                $pessoa->getCpf(),
                $pessoa->getNome(),
                $pessoa->getNumVoo(),
                $pessoa->getHorarioDeEmbarque(),
                $pessoa->getServico(),
                $pessoa->getAvaliacao(),
                $pessoa->getTipoVoo(),
                $pessoa->getTempoDeVoo(),
                $pessoa->getNomeCompania(),
                $pessoa->getSalario(),
                null,
                null,
                null,
                null,
                null
            ));
        } else if ($pessoa instanceof Passageiro) {

            $stm->execute(array(
                $pessoa->getTipo(),
                $pessoa->getIdade(),
                $pessoa->getCpf(),
                $pessoa->getNome(),
                $pessoa->getNumVoo(),
                $pessoa->getHorarioDeEmbarque(),
                null,
                null,
                null,
                null,
                null,
                null,
                $pessoa->getDestino(),
                $pessoa->getNomeAssento(),
                $pessoa->getClasse(),
                $pessoa->getCliente(),
                null

            ));
        } else if ($pessoa instanceof Piloto) {

            $stm->execute(array(
                $pessoa->getTipo(),
                $pessoa->getIdade(),
                $pessoa->getCpf(),
                $pessoa->getNome(),
                $pessoa->getNumVoo(),
                $pessoa->getHorarioDeEmbarque(),
                null,
                null,
                null,
                $pessoa->getTempoDeVoo(),
                $pessoa->getNomeCompania(),
                $pessoa->getSalario(),
                null,
                null,
                null,
                null,
                $pessoa->getTipoDeLicenca()
            ));
        }
    }

    public function excluir($id)
    {

        $sql = "DELETE FROM pessoas WHERE id = " . $id;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute();
    }

    public function listar()
    {

        $sql = "SELECT * FROM pessoas";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $pessoas = $this->mapear($dados);

        return $pessoas;
    }

    private function mapear($dados)
    {

        $pessoas = array();

        foreach ($dados as $d) {

            $tipo = $d['tipo'];

            if ($tipo == "Piloto") {

                $piloto = new Piloto();
                $piloto->setTipo("Piloto");
                $piloto->setIdade($d['idade']);
                $piloto->setCpf($d['cpf']);
                $piloto->setNome($d['nome']);
                $piloto->setNumVoo($d['numVoo']);
                $piloto->setHorarioDeEmbarque($d['horarioDeEmbarque']);
                $piloto->setTempoDeVoo($d['tempoDeVoo']);
                $piloto->setNomeCompania($d['nomeCompania']);
                $piloto->setSalario($d['salario']);
                $piloto->setTipoDeLicenca($d['tipoDeLicenca']);

                array_push($pessoas, $piloto);
            } else if ($tipo == "Passageiro") {

                $passageiro = new Passageiro();
                $passageiro->setTipo("Passageiro");
                $passageiro->setIdade($d['idade']);
                $passageiro->setCpf($d['cpf']);
                $passageiro->setNome($d['nome']);
                $passageiro->setNumVoo($d['numVoo']);
                $passageiro->setHorarioDeEmbarque($d['horarioDeEmbarque']);
                $passageiro->setDestino($d['destino']);
                $passageiro->setNomeAssento($d['nomeAssento']);
                $passageiro->setClasse($d['classe']);
                $passageiro->setCliente($d['cliente']);

                array_push($pessoas, $passageiro);
            } else if ($tipo == "Comissario") {

                $comissario = new Comissario();
                $comissario->setTipo("Comissario");
                $comissario->setIdade($d['idade']);
                $comissario->setCpf($d['cpf']);
                $comissario->setNome($d['nome']);
                $comissario->setNumVoo($d['numVoo']);
                $comissario->setHorarioDeEmbarque($d['horarioDeEmbarque']);
                $comissario->setTempoDeVoo($d['tempoDeVoo']);
                $comissario->setNomeCompania($d['nomeCompania']);
                $comissario->setSalario($d['salario']);
                $comissario->setServico($d['servico']);
                $comissario->setAvaliacao($d['avaliacao']);
                $comissario->setTipoVoo($d['tipoVoo']);

                array_push($pessoas, $comissario);
            }
        }

        return $pessoas;
    }

    public function buscar($id)
    {

        $sql = "SELECT * FROM pessoas WHERE id = " . $id;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        if (count($dados) == 0) {

            return null;
        }

        $pessoas = $this->mapear($dados);
        return $pessoas[0];
    }

    public function listarPessoasVoo($numVoo)
    {

        $sql = "SELECT * FROM pessoas WHERE numVoo =" . $numVoo;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $pessoas = $this->mapear($dados);
        return $pessoas;
    }

    public function totalizarSalario($compania)
    {

        $sql = "SELECT SUM(salario) FROM pessoas WHERE nomeCompania = ?";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute([$compania]);

        return $stm->fetchColumn();
    }
}
