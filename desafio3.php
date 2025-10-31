
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; /* Para conter o box-shadow */
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
        ul, ol {
            padding-left: 20px;
        }
    </style>
</head>










<body>


    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>


        <?php
        echo "<div class='exercicio'>";
echo "<h3>strlen()</h3>";
$texto = "Olá, mundo!";
echo "<p>Texto: <code>$texto</code></p>";
$quantidade = strlen($texto);
echo "<div class='resultado'>Número de caracteres: <strong>$quantidade</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 2. str_replace()
echo "<div class='exercicio'>";
echo "<h3>str_replace()</h3>";
$frase = "Eu gosto de maçã.";
$nova_frase = str_replace("maçã", "banana", $frase);
echo "<p>Frase original: <code>$frase</code></p>";
echo "<div class='resultado'>Nova frase: <strong>$nova_frase</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 3. substr()
echo "<div class='exercicio'>";
echo "<h3>substr()</h3>";
$email = "contato@exemplo.com";
$dominio = substr($email, 8);
$usuario = substr($email, 0, 7);
echo "<p>Email: <code>$email</code></p>";
echo "<div class='resultado'>";
echo "Domínio: <strong>$dominio</strong><br>";
echo "Usuário: <strong>$usuario</strong>";
echo "</div>";
echo "</div>";

// ----------------------------------------------------
// 4. strtolower()
echo "<div class='exercicio'>";
echo "<h3>strtolower()</h3>";
$texto = "Isso É Um TESTE";
$minusculo = strtolower($texto);
echo "<p>Texto original: <code>$texto</code></p>";
echo "<div class='resultado'>Em minúsculas: <strong>$minusculo</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 5. strtoupper()
echo "<div class='exercicio'>";
echo "<h3>strtoupper()</h3>";
$texto = "Isso É Um TESTE";
$maiusculo = strtoupper($texto);
echo "<p>Texto original: <code>$texto</code></p>";
echo "<div class='resultado'>Em maiúsculas: <strong>$maiusculo</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 6. ucfirst()
echo "<div class='exercicio'>";
echo "<h3>ucfirst()</h3>";
$nome = "joão";
$nome_formatado = ucfirst($nome);
echo "<p>Nome original: <code>$nome</code></p>";
echo "<div class='resultado'>Após ucfirst: <strong>$nome_formatado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 7. trim()
echo "<div class='exercicio'>";
echo "<h3>trim()</h3>";
$entrada = "   olá   ";
$limpo = trim($entrada);
echo "<p>Entrada original: <code>'$entrada'</code></p>";
echo "<div class='resultado'>Após trim: <strong>'$limpo'</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 8. explode()
echo "<div class='exercicio'>";
echo "<h3>explode()</h3>";
$data = "29-10-2025";
$partes = explode("-", $data);
echo "<p>Data: <code>$data</code></p>";
echo "<div class='resultado'>";
echo "Dia: <strong>$partes[0]</strong><br>";
echo "Mês: <strong>$partes[1]</strong><br>";
echo "Ano: <strong>$partes[2]</strong>";
echo "</div>";
echo "</div>";

// ----------------------------------------------------
// 9. implode()
echo "<div class='exercicio'>";
echo "<h3>implode()</h3>";
$array = ["Maçã", "Banana", "Laranja"];
$lista_compras = implode(", ", $array);
echo "<p>Array: <code>" . implode(' | ', $array) . "</code></p>";
echo "<div class='resultado'>Lista: <strong>$lista_compras</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 10. strpos()
echo "<div class='exercicio'>";
echo "<h3>strpos()</h3>";
$frase = "O gato subiu no telhado.";
$posicao = strpos($frase, "gato");
echo "<p>Frase: <code>$frase</code></p>";
if ($posicao !== false) {
    $msg = "A palavra 'gato' foi encontrada na posição: $posicao";
} else {
    $msg = "A palavra 'gato' não foi encontrada.";
}
echo "<div class='resultado'>$msg</div>";
echo "</div>";

// ----------------------------------------------------
// 11. sprintf()
echo "<div class='exercicio'>";
echo "<h3>sprintf()</h3>";
$nome = "Maria";
$idade = 30;
$texto = sprintf("O nome dela é %s e ela tem %d anos.", $nome, $idade);
echo "<p>Nome: <code>$nome</code> | Idade: <code>$idade</code></p>";
echo "<div class='resultado'>$texto</div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>number_format()</h3>";
$preco = 1250.75;
echo "<p>Preço original: <code>$preco</code></p>";
echo "<div class='resultado'>";
echo "Formato BR: <strong>" . number_format($preco, 2, ',', '.') . "</strong><br>";
echo "Formato arredondado: <strong>" . number_format($preco) . "</strong>";
echo "</div></div>";

echo "<div class='exercicio'>";
echo "<h3>round()</h3>";
echo "<p>Exemplo de arredondamento:</p>";
echo "<div class='resultado'>";
echo "round(4.3) = <strong>" . round(4.3) . "</strong><br>";
echo "round(4.7) = <strong>" . round(4.7) . "</strong><br>";
echo "round(2.3456, 2) = <strong>" . round(2.3456, 2) . "</strong>";
echo "</div></div>";

echo "<div class='exercicio'>";
echo "<h3>ceil()</h3>";
echo "<p>Arredonda para cima:</p>";
echo "<div class='resultado'>ceil(4.3) = <strong>" . ceil(4.3) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>floor()</h3>";
echo "<p>Arredonda para baixo:</p>";
echo "<div class='resultado'>floor(4.7) = <strong>" . floor(4.7) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>abs()</h3>";
$diferenca = 10 - 25;
echo "<p>Diferença: <code>$diferenca</code></p>";
echo "<div class='resultado'>Valor absoluto: <strong>" . abs($diferenca) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>mt_rand()</h3>";
$aleatorio = mt_rand(1, 10);
echo "<p>Número aleatório entre 1 e 10:</p>";
echo "<div class='resultado'><strong>$aleatorio</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>max()</h3>";
$valores = [5, 10, 2, 8];
$notas = [7.5, 9.0, 6.2];
echo "<p>Valores: <code>" . implode(', ', $valores) . "</code></p>";
echo "<div class='resultado'>Maior número: <strong>" . max($valores) . "</strong><br>Maior nota: <strong>" . max($notas) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>min()</h3>";
$precos = [19.99, 15.50, 22.00];
echo "<p>Preços: <code>" . implode(', ', $precos) . "</code></p>";
echo "<div class='resultado'>Menor preço: <strong>" . min($precos) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>pow()</h3>";
echo "<p>2 elevado à 3ª potência:</p>";
echo "<div class='resultado'><strong>" . pow(2, 3) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>sqrt()</h3>";
echo "<p>Raiz quadrada:</p>";
echo "<div class='resultado'>sqrt(9) = <strong>" . sqrt(9) . "</strong><br>sqrt(100) = <strong>" . sqrt(100) . "</strong></div>";
echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>is_numeric()</h3>";
echo "<p>Verifica se é numérico:</p>";
echo "<div class='resultado'>";
var_dump(is_numeric(123));
var_dump(is_numeric('123.45'));
var_dump(is_numeric('Olá'));
echo "</div></div>";

echo "<div class='exercicio'>";
echo "<h3>is_int()</h3>";
echo "<p>Verifica se é inteiro:</p>";
echo "<div class='resultado'>";
var_dump(is_int(123));
var_dump(is_int(123.45));
var_dump(is_int('123'));
echo "</div></div>";

echo "<div class='exercicio'>";
echo "<h3>is_float()</h3>";
echo "<p>Verifica se é float:</p>";
echo "<div class='resultado'>";
var_dump(is_float(123.45));
var_dump(is_float(123));
echo "</div></div>";

echo "<div class='exercicio'>";
echo "<h3>count()</h3>";
$frutas = ["Maçã", "Banana", "Laranja"];
$qtd = count($frutas);
echo "<p>Array: <code>" . implode(', ', $frutas) . "</code></p>";
echo "<div class='resultado'>Número de elementos: <strong>$qtd</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 2. array_push()
echo "<div class='exercicio'>";
echo "<h3>array_push()</h3>";
$lista = ["Arroz", "Feijão"];
array_push($lista, "Macarrão", "Óleo");
echo "<p>Após adicionar elementos: <code>" . implode(', ', $lista) . "</code></p>";
echo "<div class='resultado'>Array atualizado: <strong>" . implode(', ', $lista) . "</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 3. array_pop()
echo "<div class='exercicio'>";
echo "<h3>array_pop()</h3>";
$lista = ["Arroz", "Feijão", "Macarrão"];
$ultimo_item = array_pop($lista);
echo "<p>Array original: <code>Arroz, Feijão, Macarrão</code></p>";
echo "<div class='resultado'>Removido: <strong>$ultimo_item</strong><br>Array atual: <strong>" . implode(', ', $lista) . "</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 4. array_shift()
echo "<div class='exercicio'>";
echo "<h3>array_shift()</h3>";
$lista = ["Arroz", "Feijão", "Macarrão"];
$primeiro_item = array_shift($lista);
echo "<p>Array original: <code>Arroz, Feijão, Macarrão</code></p>";
echo "<div class='resultado'>Removido: <strong>$primeiro_item</strong><br>Array atual: <strong>" . implode(', ', $lista) . "</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 5. array_key_exists()
echo "<div class='exercicio'>";
echo "<h3>array_key_exists()</h3>";
$config = [
    'usuario' => 'admin',
    'senha' => '123'
];
$existe = array_key_exists('usuario', $config);
echo "<p>Array: <code>['usuario' => 'admin', 'senha' => '123']</code></p>";
echo "<div class='resultado'>";
if ($existe) {
    echo "A chave <strong>'usuario'</strong> existe no array.";
} else {
    echo "A chave <strong>'usuario'</strong> não foi encontrada.";
}
echo "</div>";
echo "</div>";

// ----------------------------------------------------
// 6. in_array()
echo "<div class='exercicio'>";
echo "<h3>in_array()</h3>";
$permissoes = ['ler', 'escrever', 'executar'];
echo "<p>Permissões: <code>" . implode(', ', $permissoes) . "</code></p>";
if (in_array('escrever', $permissoes)) {
    $msg = "O usuário pode <strong>escrever</strong>.";
} else {
    $msg = "O usuário <strong>não</strong> pode escrever.";
}
echo "<div class='resultado'>$msg</div>";
echo "</div>";

// ----------------------------------------------------
// 7. array_merge()
echo "<div class='exercicio'>";
echo "<h3>array_merge()</h3>";
$array1 = ["a", "b"];
$array2 = ["c", "d"];
$resultado = array_merge($array1, $array2);
echo "<p>Arrays originais: <code>['a','b']</code> + <code>['c','d']</code></p>";
echo "<div class='resultado'>Array mesclado: <strong>" . implode(', ', $resultado) . "</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 8. array_keys()
echo "<div class='exercicio'>";
echo "<h3>array_keys()</h3>";
$capitais = [
    'Brasil' => 'Brasília',
    'Portugal' => 'Lisboa'
];
$paises = array_keys($capitais);
echo "<p>Array: <code>['Brasil' => 'Brasília', 'Portugal' => 'Lisboa']</code></p>";
echo "<div class='resultado'>Chaves retornadas: <strong>" . implode(', ', $paises) . "</strong></div>";
echo "</div>";

// ----------------------------------------------------
// 9. array_values()
echo "<div class='exercicio'>";
echo "<h3>array_values()</h3>";
$cidades = array_values($capitais);
echo "<p>Array original: <code>['Brasil' => 'Brasília', 'Portugal' => 'Lisboa']</code></p>";
echo "<div class='resultado'>Valores retornados: <strong>" . implode(', ', $cidades) . "</strong></div>";
echo "</div>";

echo "Olá Mundo!";
echo "<br><br>";

/* =====================================================
2. Cálculo de Média
Define três notas, calcula a média e exibe o resultado.
===================================================== */
$nota1 = 8;
$nota2 = 7;
$nota3 = 9;
$media = ($nota1 + $nota2 + $nota3) / 3;
echo "A média das notas é: " . $media;
echo "<br><br>";

/* =====================================================
3. Exemplo Real: Processamento e Relatório de Cliente
Este script pega dados brutos de um usuário, limpa-os,
faz cálculos (idade, estatísticas de compras) e exibe
um relatório formatado.
===================================================== */

// --- 1. DADOS BRUTOS (Simulando um formulário ou banco de dados) ---
$dados_brutos = [
    'nome' => ' josé da silva ',
    'email' => 'JOSE.SILVA@EMAIL.COM',
    'nasc' => '15/05/1990',
    'compras' => '120.50, 80.00, 15.75, 250.00, 99.90'
];

echo "--- DADOS BRUTOS --- <br>";
echo "<pre>";
print_r($dados_brutos);
echo "</pre><br>";
echo "--- INICIANDO PROCESSAMENTO --- <br><br>";

// --- 2. PROCESSAMENTO COM FUNÇÕES DE STRING ---
// trim(): Remove espaços do início e fim
$nome_limpo = trim($dados_brutos['nome']);
// strtolower(): Converte tudo para minúsculo
$nome_lower = strtolower($nome_limpo);
$email_limpo = strtolower($dados_brutos['email']);
// ucwords(): Converte a primeira letra de cada palavra para maiúsculo
$nome_formatado = ucwords($nome_lower);
// explode(): Transforma a string de compras em um array
$compras_array = explode(',', $dados_brutos['compras']);

// --- 3. PROCESSAMENTO COM FUNÇÕES DE DATA E HORA (DateTime) ---
// Data e hora atuais
$hoje = new DateTime();
// Converte a data de nascimento (em formato BR) para um objeto DateTime
$data_nascimento = DateTime::createFromFormat('d/m/Y', $dados_brutos['nasc']);
// Calcula a diferença entre hoje e a data de nascimento
$intervalo = $hoje->diff($data_nascimento);
// Extrai a idade (em anos)
$idade = $intervalo->y;

// --- 4. PROCESSAMENTO COM FUNÇÕES DE ARRAY E MATEMÁTICA ---
// count(): Conta quantos itens existem no array
$total_de_compras = count($compras_array);
// array_sum(): Soma todos os valores do array
$valor_total_gasto = array_sum($compras_array);
// max() e min(): Encontram o maior e o menor valor
$maior_compra = max($compras_array);
$menor_compra = min($compras_array);
// round(): Arredonda o valor médio de gastos
$media_gasto = 0;
if ($total_de_compras > 0) {
    $media_gasto = round($valor_total_gasto / $total_de_compras, 2);
}

// --- 5. GERAÇÃO DO RELATÓRIO (Strings e Números) ---
echo "--- RELATÓRIO DO CLIENTE GERADO EM " . $hoje->format('d/m/Y H:i:s') . " ---<br><br>";
// sprintf(): Monta uma string formatada
$relatorio_pessoal = sprintf(
    "Nome: %s<br>E-mail: %s<br>Idade: %d anos<br><br>",
    $nome_formatado,
    $email_limpo,
    $idade
);
echo $relatorio_pessoal;

echo "--- ESTATÍSTICAS DE COMPRAS ---<br>";
// number_format(): Formata os números no padrão brasileiro
echo "Total de pedidos: " . $total_de_compras . "<br>";
echo "Valor total gasto: R$ " . number_format($valor_total_gasto, 2, ',', '.') . "<br>";
echo "Média por pedido: R$ " . number_format($media_gasto, 2, ',', '.') . "<br>";
echo "Maior compra: R$ " . number_format($maior_compra, 2, ',', '.') . "<br>";
echo "Menor compra: R$ " . number_format($menor_compra, 2, ',', '.') . "<br>";

echo "<div class='exercicio'>";
        echo "<h3>count()</h3>";
        $frutas = ["Maçã", "Banana", "Laranja"];
        echo "<div class='resultado'>Total de frutas: <strong>" . count($frutas) . "</strong></div>";
        echo "</div>";

        echo "<div class='exercicio'>";
        echo "<h3>array_push(), array_pop(), array_shift()</h3>";
        $lista = ["Arroz", "Feijão"];
        array_push($lista, "Macarrão");
        $removido = array_pop($lista);
        $primeiro = array_shift($lista);
        echo "<div class='resultado'>";
        echo "Após push/pop/shift: <strong>" . implode(', ', $lista) . "</strong>";
        echo "</div></div>";

        echo "<div class='exercicio'>";
        echo "<h3>array_key_exists() e in_array()</h3>";
        $config = ['usuario' => 'admin', 'senha' => '123'];
        echo "<div class='resultado'>";
        echo (array_key_exists('usuario', $config))
            ? "A chave 'usuario' existe.<br>"
            : "A chave 'usuario' não existe.<br>";
        echo (in_array('admin', $config))
            ? "O valor 'admin' está no array."
            : "O valor 'admin' não está no array.";
        echo "</div></div>";

        echo "<div class='exercicio'>";
        echo "<h3>array_merge(), array_keys(), array_values()</h3>";
        $array1 = ["a", "b"];
        $array2 = ["c", "d"];
        $mesclado = array_merge($array1, $array2);
        $capitais = ['Brasil' => 'Brasília', 'Portugal' => 'Lisboa'];
        echo "<div class='resultado'>";
        echo "Mesclado: " . implode(', ', $mesclado) . "<br>";
        echo "Chaves: " . implode(', ', array_keys($capitais)) . "<br>";
        echo "Valores: " . implode(', ', array_values($capitais));
        echo "</div></div>";

        // ----------------------------------------------------
        // SCRIPT FINAL: RELATÓRIO DE CLIENTE
        // ----------------------------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Relatório de Cliente</h3>";

        $dados = [
            'nome' => ' josé da silva ',
            'email' => 'JOSE.SILVA@EMAIL.COM',
            'nasc' => '15/05/1990',
            'compras' => '120.50, 80.00, 15.75, 250.00, 99.90'
        ];

        $nome = ucwords(strtolower(trim($dados['nome'])));
        $email = strtolower($dados['email']);
        $data_nasc = DateTime::createFromFormat('d/m/Y', $dados['nasc']);
        $idade = (new DateTime())->diff($data_nasc)->y;
        $compras = explode(',', $dados['compras']);
        $media = round(array_sum($compras) / count($compras), 2);

        echo "<div class='resultado'>";
        echo "Nome: <strong>$nome</strong><br>";
        echo "Email: <strong>$email</strong><br>";
        echo "Idade: <strong>$idade anos</strong><br>";
        echo "Total gasto: R$ <strong>" . number_format(array_sum($compras), 2, ',', '.') . "</strong><br>";
        echo "Média por compra: R$ <strong>" . number_format($media, 2, ',', '.') . "</strong>";
        echo "</div></div>";

?>
    </div>
</body>
</html>