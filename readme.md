# Padrões de projetos

Com a intenção de auxiliar qualquer um que esteja na empreitada de aprender sobre padrões de projetos, compilei aqui alguns exemplos de padrões de projetos, com o intuito de facilitar o entendimento e a aplicação dos mesmos em projetos reais.

**Cada padrão possui uma pasta com o nome do padrão, e dentro dela possui uma pasta com um exemplo de uma implementação incorrta e uma implementação correta.**

## Strategy

Iremos começar com o padrão Strategy, que é um padrão de projeto comportamental. Com ele é possível definir uma família de algoritmos, encapsular cada um deles e torná-los intercambiáveis. O Strategy permite que o algoritmo varie independentemente dos clientes que o utilizam. E com ele tambem cumprimos uma das regras mais importantes do **SOLID**, o **Principio Aberto/Fechado** onde toda classe deve estar aberta para extensão, mas fechada para modificação. Essa prática aumenta a manutenibilidade do código e facilita a adição de novos algoritmos sem mexer no que já está funcionando.

## Template Method

O Template Method é um padrão de projeto comportamental que define o esqueleto de um algoritmo em uma classe base, permitindo que subclasses sobrescrevam etapas específicas do algoritmo sem alterar sua estrutura geral. Ele é amplamente utilizado para padronizar processos que compartilham etapas comuns, mas variam em detalhes de implementação, ou seja, ele é muito, muito, muito últil.
