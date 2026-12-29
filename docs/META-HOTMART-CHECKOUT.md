# Checkout Meta → Hotmart (Reggaeroots)

A rota proposta é `https://reggaeroots.com.br/checkout.php`, **após publicação independente e validação**. O exemplo Java da Meta foi adaptado para PHP 8+. O catálogo contém o curso ID `1` e um item de outro negócio ID `2`; este endpoint aceita somente uma matrícula do curso. Não aplicar como URL geral de um catálogo misto sem separar os itens e validar os requisitos de carrinho e quantidade com a Meta.

- Exemplo: `/checkout.php?products=1%3A1` redireciona para a oferta oficial Hotmart R100577930F (off=yd6e5mh0).
- `coupon` opcional é traduzido para `offDiscount`; a Hotmart decide se o cupom é válido.
- O pagamento, valor final e confirmação são responsabilidade da Hotmart. Nenhum pedido, evento Purchase, cookie ou dado pessoal é registrado por esta rota. O código ignora fbclid e demais parâmetros não necessários.
- A página `obrigado.php` é preexistente e não comprova uma transação. Não disparar Purchase simplesmente por acessá-la.
- Pixel Reggaeroots: 1541327394360089. O site publicado já apresenta o código base. Não duplicar a instalação; revisar o consentimento antes de disparar eventos de marketing. Usar integração nativa Hotmart para eventos reais de curso/aula e venda confirmada. Se habilitar API de conversões, manter credenciais fora do repositório, respeitar consentimento e verificar deduplicação web/API.
- A cópia publicada de index.php não coincide com a versão antiga deste repositório. Não publicar o repositório inteiro sobre o site atual. Verificar se checkout.php já existe na hospedagem, publicar apenas o arquivo novo se não existir, testar os redirecionamentos sem seguir o destino e validar no Gerenciador de Comércio. Nenhuma campanha deve ser criada.
- Verificação local: `php -l checkout.php` e `php tests/checkout-test.php`. O workflow adicional não realiza compras nem chama a Hotmart.
