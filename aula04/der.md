```mermaid
classDiagram

Funcionario <|-- FuncionarioPJ
Funcionario <|-- FuncionarioCLT

class Funcionario{
    # nome
    # data de nascimento
    # sexo
    # estado civil
    # endereço
    # telefone
    # data de emissão
    # cargo

    #getDados()
    #calculaPagamento()
}

class FuncionarioPJ{
    - cnpj
    - porte_empresa
    - situacao_cadastral
    - capital
    - objetivo_social

    #getDados()
    #calculaPagamento()
}

class FuncionarioCLT{
    - carga_horaria
    - tipo_contrato
    - cpf

    #getDados()
    #calculaPagamento()
}

```