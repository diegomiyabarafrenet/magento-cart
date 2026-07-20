# Miyabara_Cart

Adapta a estimativa de frete do carrinho (`checkout/cart`) do Magento 2 para lojas que atendem Brasil, México e Colômbia.

## O que o módulo faz

- Oculta o campo **Estado/Província** no formulário "Estimar Frete e Impostos" do carrinho. O estado é resolvido silenciosamente a partir do CEP digitado (via [ViaCEP](https://viacep.com.br/), para o Brasil) e enviado junto com a estimativa de frete, sem nunca ser exibido ao cliente.
- Permite exibir ou ocultar o campo **País** via configuração (`Stores > Configuration > General > Miyabara Cart`), com um país padrão configurável entre Brasil, México e Colômbia. Quando oculto, o país padrão é enviado silenciosamente; quando visível, o select mostra apenas esses 3 países, com o padrão pré-selecionado.

## Instalação

```bash
composer require miyabara/module-cart
bin/magento module:enable Miyabara_Cart
bin/magento setup:upgrade
```

## Configuração

`Stores > Configuration > General > Miyabara Cart > Estimativa de Frete no Carrinho`

| Campo | Descrição | Padrão |
|---|---|---|
| Exibir campo País | Mostra ou oculta o select de país no carrinho | Não |
| País padrão | País usado quando o campo está oculto, ou pré-selecionado quando visível (Brasil/México/Colômbia) | Brasil |

## Limitações conhecidas

A resolução automática de estado a partir do CEP cobre apenas o Brasil (via ViaCEP). Para México e Colômbia, o campo de estado permanece sem valor quando esses países são selecionados.

## Licença

OSL-3.0
