<?php

require_once("Funcionario.php");

class Piloto extends Funcionario {

    private string $tipoDeLicenca;

    public function __toString()
    {
        $dados = sprintf("\nPiloto %s do voo %d e tem a licença %s.", $this->nome, $this->numVoo, $this->tipoDeLicenca);
        return $dados;
        
    }

    /**
     * Get the value of avioesPermitidos
     */
    public function getAvioesPermitidos()
    {

        if ($this->tipoDeLicenca == "PP") {

            $dados = "\nEle pode voar Embraer e Cessna.\n";

            return $dados;


        } 

        $dados = "\nEle pode voar Airbus e Boeing.\n";

        return $dados;
        
    }

    /**
     * Get the value of tipoDeLicenca
     */
    public function getTipoDeLicenca(): string
    {
        return $this->tipoDeLicenca;
    }

    /**
     * Set the value of tipoDeLicenca
     */
    public function setTipoDeLicenca(string $tipoDeLicenca): self
    {
        $this->tipoDeLicenca = $tipoDeLicenca;

        return $this;
    }

}