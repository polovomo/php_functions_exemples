<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Atividades Práticas - Funções PHP</title>
</head>
<body>
    <div class="container">
        <h1>🎯 Atividades Práticas - Funções PHP</h1>

        <?php
        // =============================================
        // FUNÇÕES DE STRINGS
        // =============================================

        echo "<div class='exercicio'>";
        echo "<h3>1. strlen() - Contador de Caracteres</h3>";
        $texto = "Desenvolvimento Web";
        $tamanho = strlen($texto);
        echo "<p>Texto: $texto</p>";
        echo "<div class='resultado'>O texto possui <strong>$tamanho</strong> caracteres</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>2. str_replace() - Corretor de Texto</h3>";
        $frase = "Eu programo em Javascritp";
        $corrigido = str_replace("Javascritp", "JavaScript", $frase);
        echo "<p>Frase original: $frase</p>";
        echo "<div class='resultado'>Frase corrigida: <strong>$corrigido</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>3. substr() - Extrator de Domínio</h3>";
        $email = "usuario@empresa.com.br";
        $posicao_arroba = strpos($email, "@");
        $dominio = substr($email, $posicao_arroba + 1);
        echo "<p>Email: $email</p>";
        echo "<div class='resultado'>Domínio: <strong>$dominio</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>4. strtolower() - Normalizador de Texto</h3>";
        $texto_misturado = "EsTe TeXto eStá COM CaSaL eSTRanHo";
        $normalizado = strtolower($texto_misturado);
        echo "<p>Texto original: $texto_misturado</p>";
        echo "<div class='resultado'>Texto normalizado: <strong>$normalizado</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>5. strtoupper() - Gerador de Títulos</h3>";
        $titulo = "importante: reunião às 15h";
        $titulo_destaque = strtoupper($titulo);
        echo "<p>Título original: $titulo</p>";
        echo "<div class='resultado'>Título em destaque: <strong>$titulo_destaque</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>6. ucfirst() - Formatador de Nomes</h3>";
        $nome = "maria da silva";
        $nome_formatado = ucfirst($nome);
        echo "<p>Nome original: $nome</p>";
        echo "<div class='resultado'>Nome formatado: <strong>$nome_formatado</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>7. trim() - Limpador de Entradas</h3>";
        $entrada_usuario = "   texto com espaços   ";
        $limpo = trim($entrada_usuario);
        echo "<p>Entrada original: $entrada_usuario</p>";
        echo "<div class='resultado'>Texto limpo: <strong>$limpo</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>8. explode() - Separador de Listas</h3>";
        $lista_compras = "pão,leite,ovos,arroz,feijão";
        $itens = explode(",", $lista_compras);
        echo "<p>Lista original: $lista_compras</p>";
        echo "<div class='resultado'>Itens separados:";
        echo "<ul>";
        foreach($itens as $item) {
            echo "<li><strong>$item</strong></li>";
        }
        echo "</ul></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>9. implode() - Unificador de Arrays</h3>";
        $frutas = ["Maçã", "Banana", "Laranja", "Uva"];
        $lista_frutas = implode(" | ", $frutas);
        echo "<p>Array de frutas: " . implode(", ", $frutas) . "</p>";
        echo "<div class='resultado'>Lista unificada: <strong>$lista_frutas</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>10. strpos() - Localizador de Palavras</h3>";
        $texto_longo = "PHP é uma linguagem de programação muito poderosa";
        $palavra = "linguagem";
        $posicao = strpos($texto_longo, $palavra);
        echo "<p>Texto: $texto_longo</p>";
        echo "<p>Palavra buscada: $palavra</p>";
        if($posicao !== false) {
            echo "<div class='resultado'>A palavra foi encontrada na posição: <strong>$posicao</strong></div>";
        } else {
            echo "<div class='resultado'>Palavra não encontrada</div>";
        }
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>11. sprintf() - Gerador de Relatórios</h3>";
        $produto = "Notebook";
        $preco = 2599.99;
        $quantidade = 3;
        $relatorio = sprintf("Produto: %s | Preço: R$ %.2f | Quantidade: %d | Total: R$ %.2f", 
                            $produto, $preco, $quantidade, ($preco * $quantidade));
        echo "<p>Dados: Produto=$produto, Preço=$preco, Quantidade=$quantidade</p>";
        echo "<div class='resultado'>Relatório formatado: <strong>$relatorio</strong></div>";
        echo "</div>";

        // =============================================
        // FUNÇÕES NUMÉRICAS E MATEMÁTICAS
        // =============================================

        echo "<div class='exercicio'>";
        echo "<h3>12. number_format() - Formatador Monetário</h3>";
        $valor = 1234567.89;
        $formatado_br = number_format($valor, 2, ',', '.');
        $formatado_us = number_format($valor, 2, '.', ',');
        echo "<p>Valor original: $valor</p>";
        echo "<div class='resultado'>Formato BR: <strong>R$ $formatado_br</strong></div>";
        echo "<div class='resultado'>Formato US: <strong>$$formatado_us</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>13. round() - Arredondador de Valores</h3>";
        $valores = [4.3, 4.7, 2.3456];
        echo "<p>Valores originais: " . implode(", ", $valores) . "</p>";
        echo "<div class='resultado'>";
        foreach($valores as $valor) {
            $arredondado = round($valor);
            $arredondado_2 = round($valor, 2);
            echo "$valor → round() = <strong>$arredondado</strong> | round(,2) = <strong>$arredondado_2</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>14. ceil() e floor() - Arredondamento Direcional</h3>";
        $numeros = [4.3, 4.7, 4.0];
        echo "<p>Números: " . implode(", ", $numeros) . "</p>";
        echo "<div class='resultado'>";
        foreach($numeros as $num) {
            $ceil = ceil($num);
            $floor = floor($num);
            echo "$num → ceil() = <strong>$ceil</strong> | floor() = <strong>$floor</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>15. abs() - Calculadora de Distância</h3>";
        $temperaturas = [
            "ontem" => 25,
            "hoje" => 18
        ];
        $diferenca = $temperaturas["hoje"] - $temperaturas["ontem"];
        $absoluta = abs($diferenca);
        echo "<p>Temperatura ontem: {$temperaturas['ontem']}°C</p>";
        echo "<p>Temperatura hoje: {$temperaturas['hoje']}°C</p>";
        echo "<div class='resultado'>Diferença: $diferenca°C | Valor absoluto: <strong>$absoluta°C</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>16. rand() - Gerador de Números da Sorte</h3>";
        $sorteio = [];
        for($i = 0; $i < 5; $i++) {
            $sorteio[] = mt_rand(1, 60);
        }
        echo "<p>Gerando 5 números entre 1 e 60:</p>";
        echo "<div class='resultado'>Números sorteados: <strong>" . implode(" - ", $sorteio) . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>17. max() e min() - Analisador de Notas</h3>";
        $notas = [7.5, 8.0, 6.2, 9.1, 5.8];
        $maior = max($notas);
        $menor = min($notas);
        echo "<p>Notas da turma: " . implode(", ", $notas) . "</p>";
        echo "<div class='resultado'>Maior nota: <strong>$maior</strong> | Menor nota: <strong>$menor</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>18. pow() - Calculadora de Potências</h3>";
        $calculos = [
            [2, 3],
            [5, 2],
            [10, 3]
        ];
        echo "<div class='resultado'>";
        foreach($calculos as $calc) {
            $base = $calc[0];
            $expoente = $calc[1];
            $resultado = pow($base, $expoente);
            echo "$base<sup>$expoente</sup> = <strong>$resultado</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>19. sqrt() - Calculadora de Raízes</h3>";
        $numeros_raiz = [9, 16, 25, 100];
        echo "<p>Números: " . implode(", ", $numeros_raiz) . "</p>";
        echo "<div class='resultado'>";
        foreach($numeros_raiz as $num) {
            $raiz = sqrt($num);
            echo "√$num = <strong>$raiz</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        // =============================================
        // FUNÇÕES DE VERIFICAÇÃO DE TIPO
        // =============================================

        echo "<div class='exercicio'>";
        echo "<h3>20. is_numeric() - Validador de Entradas</h3>";
        $entradas = [123, "456", "789.99", "texto", "123abc"];
        echo "<p>Testando entradas: " . implode(", ", $entradas) . "</p>";
        echo "<div class='resultado'>";
        foreach($entradas as $entrada) {
            $resultado = is_numeric($entrada) ? "✓ VÁLIDO" : "✗ INVÁLIDO";
            echo "'$entrada' → <strong>$resultado</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>21. is_int() - Verificador de Inteiros</h3>";
        $testes = [100, 100.50, "100", "100.50"];
        echo "<div class='resultado'>";
        foreach($testes as $teste) {
            $tipo = gettype($teste);
            $eh_inteiro = is_int($teste) ? "✓ É INTEIRO" : "✗ NÃO É INTEIRO";
            echo "$teste ($tipo) → <strong>$eh_inteiro</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>22. is_float() - Verificador de Decimais</h3>";
        $testes_float = [100, 100.50, "100.50", 100.00];
        echo "<div class='resultado'>";
        foreach($testes_float as $teste) {
            $tipo = gettype($teste);
            $eh_float = is_float($teste) ? "✓ É FLOAT" : "✗ NÃO É FLOAT";
            echo "$teste ($tipo) → <strong>$eh_float</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        // =============================================
        // FUNÇÕES DE ARRAY
        // =============================================

        echo "<div class='exercicio'>";
        echo "<h3>23. count() - Contador de Elementos</h3>";
        $array_grande = range(1, 15);
        $total = count($array_grande);
        echo "<p>Array com números de 1 a 15</p>";
        echo "<div class='resultado'>Total de elementos: <strong>$total</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>24. array_push() - Adicionador de Itens</h3>";
        $carrinho = ["Camiseta", "Calça"];
        echo "<p>Carrinho inicial: " . implode(", ", $carrinho) . "</p>";
        array_push($carrinho, "Tênis", "Meias");
        echo "<div class='resultado'>Carrinho atualizado: <strong>" . implode(", ", $carrinho) . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>25. array_pop() - Removedor do Final</h3>";
        $pilha = ["Primeiro", "Segundo", "Terceiro", "Último"];
        echo "<p>Pilha original: " . implode(" → ", $pilha) . "</p>";
        $removido = array_pop($pilha);
        echo "<div class='resultado'>Item removido: <strong>$removido</strong></div>";
        echo "<div class='resultado'>Pilha restante: <strong>" . implode(" → ", $pilha) . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>26. array_shift() - Removedor do Início</h3>";
        $fila = ["Primeiro", "Segundo", "Terceiro"];
        echo "<p>Fila original: " . implode(" → ", $fila) . "</p>";
        $atendido = array_shift($fila);
        echo "<div class='resultado'>Atendido: <strong>$atendido</strong></div>";
        echo "<div class='resultado'>Fila restante: <strong>" . implode(" → ", $fila) . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>27. array_key_exists() - Verificador de Configurações</h3>";
        $config = [
            'host' => 'localhost',
            'port' => 3306,
            'debug' => true
        ];
        $chaves_testar = ['host', 'database', 'debug'];
        echo "<p>Configurações disponíveis: " . implode(", ", array_keys($config)) . "</p>";
        echo "<div class='resultado'>";
        foreach($chaves_testar as $chave) {
            $existe = array_key_exists($chave, $config) ? "✓ EXISTE" : "✗ NÃO EXISTE";
            echo "Chave '$chave' → <strong>$existe</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>28. in_array() - Buscador em Listas</h3>";
        $frutas = ["Maçã", "Banana", "Laranja", "Uva"];
        $buscar = ["Banana", "Morango", "Uva"];
        echo "<p>Lista de frutas: " . implode(", ", $frutas) . "</p>";
        echo "<div class='resultado'>";
        foreach($buscar as $fruta) {
            $encontrou = in_array($fruta, $frutas) ? "✓ ENCONTRADA" : "✗ NÃO ENCONTRADA";
            echo "'$fruta' → <strong>$encontrou</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>29. array_merge() - Unificador de Dados</h3>";
        $time_a = ["João", "Maria", "Pedro"];
        $time_b = ["Ana", "Carlos", "Luiza"];
        echo "<p>Time A: " . implode(", ", $time_a) . "</p>";
        echo "<p>Time B: " . implode(", ", $time_b) . "</p>";
        $time_completo = array_merge($time_a, $time_b);
        echo "<div class='resultado'>Time unificado: <strong>" . implode(", ", $time_completo) . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>30. array_keys() e array_values() - Extrator de Dados</h3>";
        $produto = [
            'nome' => 'Smartphone',
            'preco' => 1599.99,
            'marca' => 'TechBrand',
            'estoque' => 50
        ];
        $chaves = array_keys($produto);
        $valores = array_values($produto);
        echo "<p>Array associativo original:</p>";
        echo "<div class='resultado'><pre>" . print_r($produto, true) . "</pre></div>";
        echo "<div class='resultado'>Chaves: <strong>" . implode(", ", $chaves) . "</strong></div>";
        echo "<div class='resultado'>Valores: <strong>" . implode(", ", $valores) . "</strong></div>";
        echo "</div>";

        // =============================================
        // FUNÇÕES DE DATA E HORA
        // =============================================

        echo "<div class='exercicio'>";
        echo "<h3>31. DateTime() - Data e Hora Atual</h3>";
        $agora = new DateTime();
        echo "<div class='resultado'>Data/hora atual: <strong>" . $agora->format('d/m/Y H:i:s') . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>32. format() - Formatador de Datas</h3>";
        $data = new DateTime('2025-12-25 20:30:00');
        $formatos = [
            'BR' => 'd/m/Y H:i:s',
            'US' => 'Y-m-d h:i A',
            'Extenso' => 'l, d \\d\\e F \\d\\e Y'
        ];
        echo "<p>Data base: 2025-12-25 20:30:00</p>";
        echo "<div class='resultado'>";
        foreach($formatos as $nome => $formato) {
            echo "$nome: <strong>" . $data->format($formato) . "</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>33. modify() - Calculadora de Datas</h3>";
        $hoje = new DateTime();
        echo "<p>Data de hoje: <strong>" . $hoje->format('d/m/Y') . "</strong></p>";
        
        $futuro = clone $hoje;
        $futuro->modify('+15 days');
        
        $passado = clone $hoje;
        $passado->modify('-1 month');
        
        echo "<div class='resultado'>Daqui a 15 dias: <strong>" . $futuro->format('d/m/Y') . "</strong></div>";
        echo "<div class='resultado'>1 mês atrás: <strong>" . $passado->format('d/m/Y') . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>34. diff() - Calculadora de Idade</h3>";
        $nascimento = new DateTime('1995-08-15');
        $hoje = new DateTime();
        $idade = $hoje->diff($nascimento);
        
        echo "<p>Data de nascimento: 15/08/1995</p>";
        echo "<div class='resultado'>Idade: <strong>{$idade->y} anos, {$idade->m} meses e {$idade->d} dias</strong></div>";
        echo "<div class='resultado'>Total de dias vividos: <strong>{$idade->days} dias</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>35. createFromFormat() - Conversor de Datas</h3>";
        $data_br = "25/12/2025";
        $data_obj = DateTime::createFromFormat('d/m/Y', $data_br);
        
        echo "<p>Data em formato BR: $data_br</p>";
        echo "<div class='resultado'>Convertido para objeto: <strong>" . $data_obj->format('Y-m-d') . "</strong></div>";
        echo "<div class='resultado'>Ano: <strong>" . $data_obj->format('Y') . "</strong></div>";
        echo "<div class='resultado'>Mês por extenso: <strong>" . $data_obj->format('F') . "</strong></div>";
        echo "</div>";

        // =============================================
        // EXEMPLO PRÁTICO COMPLETO
        // =============================================

        echo "<div class='exercicio'>";
        echo "<h3> EXEMPLO PRÁTICO: Sistema de Relatório de Vendas</h3>";
        
        // Dados simulados
        $vendas_brutas = [
            'cliente' => '  CARLOS EDUARDO  ',
            'email'   => 'CARLOS@EMAIL.COM',
            'data'    => '15/03/2025',
            'produtos'=> '199.99, 89.90, 25.50, 450.00, 75.25'
        ];

        echo "<p><strong>Dados brutos recebidos:</strong></p>";
        echo "<div class='resultado'><pre>" . print_r($vendas_brutas, true) . "</pre></div>";

        // Processamento
        $cliente_limpo = ucwords(strtolower(trim($vendas_brutas['cliente'])));
        $email_limpo = strtolower($vendas_brutas['email']);
        $produtos_array = explode(',', $vendas_brutas['produtos']);
        
        $data_venda = DateTime::createFromFormat('d/m/Y', $vendas_brutas['data']);
        $hoje = new DateTime();
        $dias_desde_venda = $hoje->diff($data_venda)->days;
        
        $total_vendas = array_sum($produtos_array);
        $quantidade_produtos = count($produtos_array);
        $media_venda = round($total_vendas / $quantidade_produtos, 2);
        $maior_venda = max($produtos_array);
        $menor_venda = min($produtos_array);

        // Relatório final
        echo "<p><strong>Relatório Processado:</strong></p>";
        echo "<div class='resultado'>";
        echo " <strong>RELATÓRIO DE VENDAS</strong><br><br>";
        echo " Cliente: <strong>$cliente_limpo</strong><br>";
        echo " Email: <strong>$email_limpo</strong><br>";
        echo " Data da venda: <strong>" . $data_venda->format('d/m/Y') . "</strong><br>";
        echo " Dias desde a venda: <strong>$dias_desde_venda dias</strong><br><br>";
        
        echo " Estatísticas de Vendas:<br>";
        echo "Total de produtos: <strong>$quantidade_produtos</strong><br>";
        echo "Valor total: <strong>R$ " . number_format($total_vendas, 2, ',', '.') . "</strong><br>";
        echo "Média por produto: <strong>R$ " . number_format($media_venda, 2, ',', '.') . "</strong><br>";
        echo "Maior venda: <strong>R$ " . number_format($maior_venda, 2, ',', '.') . "</strong><br>";
        echo "Menor venda: <strong>R$ " . number_format($menor_venda, 2, ',', '.') . "</strong><br>";
        echo "</div>";
        echo "</div>";

        ?>
    </div>
</body>
</html>