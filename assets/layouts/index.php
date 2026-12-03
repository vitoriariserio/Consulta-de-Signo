<?php include('header.php'); ?>
<body>
    <main class="container-fluid main-container d-flex align-items-center justify-content-center">
        <div class="content-wrapper text-center" style="max-width: 460px;">

            <div class="brand-mark" aria-hidden="true">✦</div>

            <p class="eyebrow">Astrologia</p>
            <h1 class="title">Consulta de Signo</h1>
            <p class="subtitle">Informe a sua data de nascimento e descubra o que o seu signo tem a revelar.</p>

            <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="mt-4 text-start">
                <div class="mb-4">
                    <label for="data_nascimento" class="form-label">Data de nascimento</label>
                    <input
                        type="date"
                        class="form-control"
                        id="data_nascimento"
                        name="data_nascimento"
                        max="<?= date('Y-m-d') ?>"
                        required
                    >
                </div>
                <button type="submit" class="btn btn-primary w-100">Consultar meu signo</button>
            </form>

            <div class="zodiac-band" aria-hidden="true">
                <span>♈</span><span>♉</span><span>♊</span><span>♋</span><span>♌</span><span>♍</span>
                <span>♎</span><span>♏</span><span>♐</span><span>♑</span><span>♒</span><span>♓</span>
            </div>

            <footer class="footer">
                <p>Desenvolvido por Vitória Risério</p>
            </footer>

        </div>
    </main>
</body>
</html>
