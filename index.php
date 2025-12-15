<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Bingo do Churrasco</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <div class="wrap">
    <h1>Bingo do Churrasco</h1>
    <div id="enter">
      <input id="player_name" placeholder="Seu nome (opcional)"/>
      <button id="btn_join">Entrar e pegar minha cartela</button>
    </div>

    <div id="card_area" style="display:none;">
      <h2>Sua cartela</h2>
      <div id="card_grid"></div>
      <div id="draws"></div>
      <button id="btn_claim">BINGO!</button>
      <div id="claim_status"></div>
    </div>
  </div>
<script src="js/player.js"></script>
</body>
</html>