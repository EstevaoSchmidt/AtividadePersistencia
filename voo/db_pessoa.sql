CREATE TABLE pessoas(

    id INT AUTO_INCREMENT NOT NULL,

    tipo VARCHAR(30) NOT NULL,

    idade INT NOT NULL,
    cpf VARCHAR(30) NOT NULL,
    nome VARCHAR(70) NOT NULL,
    numVoo VARCHAR(30) NOT NULL,
    horarioDeEmbarque VARCHAR(30) NOT NULL,

    servico VARCHAR(50),
    avaliacao VARCHAR(70),
    tipoVoo VARCHAR(30),

    tempoDeVoo VARCHAR(30),
    nomeCompania VARCHAR(50),
    salario VARCHAR(30),

    destino VARCHAR(30),
    nomeAssento VARCHAR(30),
    classe VARCHAR(30),
    cliente VARCHAR(30),

    tipoDeLicenca VARCHAR(30),

    CONSTRAINT pk_pessoas PRIMARY KEY (id)

)