<?php
include('header.php');

/** Escapa um valor para exibição segura em HTML. */
function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/**
 * Verifica se a data informada está dentro do intervalo de um signo.
 * O intervalo é montado com o mesmo ano da data consultada; quando ele
 * atravessa o ano (Capricórnio), o início ou o fim é ajustado.
 */
function verificar_signos(DateTime $data, $inicio, $fim)
{
    $ano = $data->format('Y');
    $data_inicio = DateTime::createFromFormat('!d/m/Y', "$inicio/$ano");
    $data_fim = DateTime::createFromFormat('!d/m/Y', "$fim/$ano");

    if ($data_inicio > $data_fim) {
        $data->format('m') === '01'
            ? $data_inicio->modify('-1 year')
            : $data_fim->modify('+1 year');
    }

    return $data >= $data_inicio && $data <= $data_fim;
}

$erro = null;
$signo_encontrado = null;
$entrada = isset($_POST['data_nascimento']) ? trim($_POST['data_nascimento']) : '';

if ($entrada === '') {
    $erro = 'Nenhuma data foi enviada. Volte e selecione a sua data de nascimento.';
} else {
    $data_nascimento = DateTime::createFromFormat('!Y-m-d', $entrada);
    $erros = DateTime::getLastErrors();
    $data_invalida = !$data_nascimento
        || ($erros && ($erros['warning_count'] > 0 || $erros['error_count'] > 0));

    if ($data_invalida) {
        $erro = 'A data informada é inválida. Volte e tente novamente.';
    } else {
        $signos = @simplexml_load_file(__DIR__ . '/signos.xml');

        if ($signos === false) {
            $erro = 'Não foi possível carregar a lista de signos no momento.';
        } else {
            foreach ($signos->signo as $signo) {
                if (verificar_signos($data_nascimento, (string) $signo->dataInicio, (string) $signo->dataFim)) {
                    $signo_encontrado = $signo;
                    break;
                }
            }

            if ($signo_encontrado === null) {
                $erro = 'Não foi possível identificar um signo para a data informada.';
            }
        }
    }
}
?>
<body>
    <main class="container-fluid main-container d-flex align-items-center justify-content-center">
        <div class="content-wrapper text-center" style="max-width: 520px;">

            <?php if ($signo_encontrado): ?>

                <p class="eyebrow">Seu signo é</p>
                <div class="sign-symbol" aria-hidden="true"><?= e($signo_encontrado->simbolo) ?></div>
                <h1 class="sign-name"><?= e($signo_encontrado->signoNome) ?></h1>

                <div class="rule" aria-hidden="true"><span class="glyph">✦</span></div>

                <p class="sign-desc"><?= e($signo_encontrado->descricao) ?></p>

                <dl class="sign-meta">
                    <div class="meta-item">
                        <dt>Elemento</dt>
                        <dd><?= e($signo_encontrado->elemento) ?></dd>
                    </div>
                    <div class="meta-item">
                        <dt>Qualidade</dt>
                        <dd><?= e($signo_encontrado->qualidade) ?></dd>
                    </div>
                    <div class="meta-item">
                        <dt>Regente</dt>
                        <dd><?= e($signo_encontrado->planetaRegente) ?></dd>
                    </div>
                    <div class="meta-item">
                        <dt>Cor</dt>
                        <dd><?= e($signo_encontrado->cor) ?></dd>
                    </div>
                    <div class="meta-item">
                        <dt>Pedra</dt>
                        <dd><?= e($signo_encontrado->pedra) ?></dd>
                    </div>
                </dl>

            <?php else: ?>

                <div class="state-icon" aria-hidden="true">✧</div>
                <p class="eyebrow">Consulta indisponível</p>
                <h1 class="sign-name">Nada por aqui</h1>
                <p class="state-text"><?= e($erro) ?></p>

            <?php endif; ?>

            <a href="index.php" class="btn btn-secondary">Voltar</a>

        </div>
    </main>
</body>
</html>
