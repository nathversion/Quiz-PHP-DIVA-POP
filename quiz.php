<?php
// php/quiz.php
session_start();
require_once __DIR__ . '/perguntas.php';

// Inicialização do progresso
if (!isset($_SESSION['indice'])) $_SESSION['indice'] = 0;
if (!isset($_SESSION['pontuacao'])) $_SESSION['pontuacao'] = 0;
if (!isset($_SESSION['show_feedback'])) $_SESSION['show_feedback'] = false;
if (!isset($_SESSION['ultimo_correto'])) $_SESSION['ultimo_correto'] = null;

// Total de perguntas
$total = count($perguntas);

// Tratamento do fluxo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Envio de resposta
  if (isset($_POST['enviar']) && isset($_POST['resposta'])) {
    $indice = $_SESSION['indice'];
    $escolha = intval($_POST['resposta']);
    $correta = $perguntas[$indice]['correta'];
    $acertou = ($escolha === $correta);

    $_SESSION['ultimo_correto'] = $acertou;
    $_SESSION['resposta_dada'] = $escolha;
    $_SESSION['resposta_correta'] = $correta;
    $_SESSION['show_feedback'] = true;

    if ($acertou) {
      $_SESSION['pontuacao']++;
    }
  }

  // Próxima pergunta
  if (isset($_POST['proxima'])) {
    $_SESSION['indice']++;
    $_SESSION['show_feedback'] = false;
    unset($_SESSION['resposta_dada'], $_SESSION['resposta_correta'], $_SESSION['ultimo_correto']);
  }

  // Reinício do quiz via botão
  if (isset($_POST['reiniciar'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ../html/index.html');
    exit;
  }
}

// Se terminou, mostra a tela final
if ($_SESSION['indice'] >= $total) {
  $score = $_SESSION['pontuacao'];
  // Limpa a sessão mas mantém uma cópia local para exibir
  $_SESSION = [];
  session_destroy();
  echo '<!DOCTYPE html>
  <html lang="pt-BR">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado • Mini Quiz Backend</title>
    <link rel="stylesheet" href="../css/style.css">
  </head>
  <body class="bg">
    <main class="container card center">
      <h1>✅ Quiz finalizado!</h1>
      <p class="score">Sua pontuação: ' . $score . ' de ' . $total . '</p>
      <p class="small">Você pode tentar novamente para melhorar o resultado.</p>
      <form method="post">
        <button name="reiniciar" value="1" type="submit">🔄 Reiniciar</button>
        <a class="btn secondary" href="../html/index.html" style="margin-left:10px; display:inline-block;">⬅ Voltar</a>
      </form>
    </main>
  </body>
  </html>';
  exit;
}

// Caso contrário, mostra a pergunta atual
$indice = $_SESSION['indice'];
$perguntaAtual = $perguntas[$indice];
$numeroHumano = $indice + 1;
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pergunta <?php echo $numeroHumano; ?> • Mini Quiz Backend</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body class="bg">
  <main class="container card">
    <div class="quiz-header">
      <h1>Pergunta <?php echo $numeroHumano; ?> de <?php echo $total; ?></h1>
      <span class="badge">Pontuação: <?php echo $_SESSION['pontuacao']; ?></span>
    </div>

    <p style="font-size: clamp(18px, 2.6vw, 22px); font-weight: 700; margin: 10px 0 8px;">
      <?php echo htmlspecialchars($perguntaAtual['pergunta']); ?>
    </p>

    <?php if ($_SESSION['show_feedback'] && isset($_SESSION['ultimo_correto'])): ?>
      <div class="feedback <?php echo $_SESSION['ultimo_correto'] ? 'ok' : 'bad'; ?>">
        <?php if ($_SESSION['ultimo_correto']): ?>
          <strong>Boa! Você acertou.</strong>
        <?php else: ?>
          <strong>Ops! Resposta incorreta.</strong><br/>
          <span class="small">
            Sua resposta: <code><?php echo htmlspecialchars($perguntaAtual['opcoes'][$_SESSION['resposta_dada']]); ?></code>
            • Correta: <code><?php echo htmlspecialchars($perguntaAtual['opcoes'][$_SESSION['resposta_correta']]); ?></code>
          </span>
        <?php endif; ?>
      </div>

      <form method="post" class="form-actions">
        <button type="submit" name="proxima" value="1">➡ Próxima</button>
        <a class="btn secondary" href="../html/index.html">🏠 Página Inicial</a>
      </form>
    <?php else: ?>
      <form method="post">
        <div class="options">
          <?php foreach ($perguntaAtual['opcoes'] as $i => $txt): ?>
            <label class="option">
              <input type="radio" name="resposta" value="<?php echo $i; ?>" required />
              <span><?php echo htmlspecialchars($txt); ?></span>
            </label>
          <?php endforeach; ?>
        </div>
        <div class="form-actions">
          <button type="submit" name="enviar" value="1">Enviar Resposta</button>
          <a class="btn secondary" href="../html/index.html">Cancelar</a>
        </div>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
