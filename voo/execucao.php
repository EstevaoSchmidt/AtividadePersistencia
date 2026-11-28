<?php

/*
require_once("util/Conexao.php");

$conexao = Conexao::getConexao();
print_r($conexao);
exit;
*/


require_once("dao/PessoaDAO.php");


$pessoaDAO = new PessoaDAO();


do {

echo("\n***Voo Maneiro-Airlines***\n");
echo("(1)Inserir Pessoa\n");
echo("(2)Excluir Pessoa\n");
echo("(3)Listar Pessoas\n");
echo("(4)Buscar Pessoa\n");
echo("(5)Listar Pessoas de um Voo\n");
echo("(6)Totalizar Salario dos Funcionarios de uma compania\n");
echo("(7)Listar Aviões Permitidos de um piloto\n");
echo("(0)Sair\n\n");
$opcao = readline("Informe uma Opção: ");

switch($opcao){

    case 1:

        echo("\n(1)Inserir Piloto\n");
        echo("(2)Inserir Passageiro\n");
        echo("(3)Inserir Comissario\n");
        echo("(0)Sair\n\n");
        $opcao = readline("Informe uma Opção: ");

        switch($opcao){

            case 1:

                $piloto = new Piloto();
                $piloto->setTipo("Piloto");
                $piloto->setIdade(readline("Informe a Idade: "));
                $piloto->setCpf(readline("Informe o CPF: "));
                $piloto->setNome(readline("Informe o Nome: "));
                $piloto->setNumVoo(readline("Informe o Número do Voo: "));
                $piloto->setHorarioDeEmbarque(readline("Informe o horário de embarque: "));
                $piloto->setTempoDeVoo(readline("Informe a duração do voo: "));
                $piloto->setNomeCompania(readline("Informe o nome da Compania: "));
                $piloto->setSalario(readline("Informe o seu salario: "));
                $piloto->setTipoDeLicenca(readline("Informe o tipo da Licença(Piloto Privado(PP) ou Piloto de Linha Aérea(PLA): "));
                
                $pessoaDAO->inserir($piloto);

                break;
            
            case 2:

                $passageiro = new Passageiro();
                $passageiro->setTipo("Passageiro");
                $passageiro->setIdade(readline("Informe a Idade: "));
                $passageiro->setCpf(readline("Informe o CPF: "));
                $passageiro->setNome(readline("Informe o Nome: "));
                $passageiro->setNumVoo(readline("Informe o Número do Voo: "));
                $passageiro->setHorarioDeEmbarque(readline("Informe o Horário de Embarque: "));
                $passageiro->setDestino(readline("Informe o destino: "));
                $passageiro->setNomeAssento(readline("Informe o seu Assento: "));
                $passageiro->setClasse(readline("Informe qual é a sua classe: "));
                $passageiro->setCliente(readline("Informe o tipo de cliente(vip, normal, diamante , etc): "));

                $pessoaDAO->inserir($passageiro);
                

                break;

            case 3:

                $comissario = new Comissario();
                $comissario->setTipo("Comissario");
                $comissario->setIdade(readline("Informe a Idade: "));
                $comissario->setCpf(readline("Informe o CPF: "));
                $comissario->setNome(readline("Informe o Nome: "));
                $comissario->setNumVoo(readline("Informe o Número do Voo: "));
                $comissario->setHorarioDeEmbarque(readline("Informe o Horário de Embarque: "));
                $comissario->setTempoDeVoo(readline("Informe qual é a duração voo: "));
                $comissario->setNomeCompania(readline("Informe o nome da Compania: "));
                $comissario->setSalario(readline("Informe o seu salario: "));
                $comissario->setServico(readline("Informe o tipo de serviço: "));
                $comissario->setAvaliacao(readline("Informe a avaliação do Comissario: "));
                $comissario->setTipoVoo(readline("Informe se o voo é nacional ou internacional:"));

                $pessoaDAO->inserir($comissario);

                break;
            
            default:
                break;

        }

        break;
        

        case 2:

            $id = readline("Informe o ID da pessoa a excluir: ");
            $pessoa = $pessoaDAO->buscar($id);

            if($pessoa != null){

                $pessoaDAO->excluir($id);
                echo "\nPessoa Excluida Com Sucesso.\n";

            }  

            echo "\nID não encontrado. \n";

            break;
        
        case 3:

            $pessoas = $pessoaDAO->listar();
            foreach($pessoas as $p){

                echo $p . "\n";

            }

            break;
        
        case 4:

            $id = readline("Informe o id da Pessoa que você quer buscar: ");
            $pessoa = $pessoaDAO->buscar($id);

            if($pessoa != null){

                echo $pessoa . "\n";

            }

            echo "\nCliente Não Encontrado.\n";

            break;
        
        case 5:

            $numVoo = readline("Informe o número do Voo: ");

            $pessoas = $pessoaDAO->listarPessoasVoo($numVoo);

            foreach($pessoas as $p){

                echo $p . "\n";

            }

            break;

        case 6:

            $compania = readline("Informe a compania dos funcionários: ");

            $totalSalario = $pessoaDAO->totalizarSalario($compania);

            echo "\nA soma dos salários dos funcionário da compania " . $compania . " é " . $totalSalario . "R$.\n";

            break;
        
        case 7:

            $id = readline("Informe o id do Piloto: ");

            $piloto = $pessoaDAO->buscar($id);

            if($piloto instanceof Piloto){

                echo $piloto->getAvioesPermitidos();

            } else {

                echo "\nNão existe esse Piloto. \n";

            }

            break;

            /*
        case 5:

            $cpfPiloto = readline("Informe o cpf do piloto: ");

            foreach($pessoas as $p){

                if($p instanceof Piloto && $p->getCpf() == $cpfPiloto){

                    echo "\nO piloto " . $p->getNome() . " pode voar " . $p->getAvioesPermitidos() . "\n";

                }

            }

            break;
            */

}

} while($opcao != 0);
