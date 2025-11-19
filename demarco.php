<?php
$title  = "Another One";
$singer = "Mac Demarco";

$verse1 = [
    "Feelin' so confused",
    "You don't know what to do",
    "Afraid she might not love you anymore",
    "And though she says she does",
    "And hasn't lost your trust",
    "Who could that be knockin' at her door?"
];

$chorus = [
    "Must be another one",
    "Must be another one she loves",
    "Must be another one",
    "Must be another one she loves"
];

$verse2 = [
    "The feelin' never stops",
    "And neither does the clock",
    "Wishin' for tomorrow today",
    "She still says she's true",
    "So you start comin' to",
    "Just as that old knockin' comes to stay"
];
;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title . " — " . $singer) ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { 
        font-family: Arial, Helvetica, sans-serif; 
        line-height: 1.6; 
        padding: 28px; 
        max-width: 761px; 
        margin: auto; 
        color:#000; 
        background: #FFF687; 
    }
    header {
        border-bottom: 2px solid #ddd; 
        margin-bottom: 18px; 
        padding-bottom: 10px; 
    }
    h1 { 
        margin: 0 0 6px 0; 
        font-size: 1.6rem;
    }
    .meta {
        color:#678; 
        font-size:0.95rem;
    }
    .info {
        color:#123; 
        font-size:0.92rem; 
        margin-top:4px;
    }
    .section {
        margin-bottom: 18px;
    }
    .verse, .chorus { 
        background:#FFFAB8; 
        padding:12px; 
        border-radius:6px; 
        box-shadow: 0 1px 0 #fff;
    }
    .chorus { 
        border-left: 4px solid #c33;
    }
  </style>
</head>
<body>
  <header>
    <h1><?= htmlspecialchars($title) ?></h1>
    <div class="meta"><?= htmlspecialchars($singer) ?></div>
    <div class="info">
    </div>
  </header>

  <div class="section">
    <h2>Verse 1</h2>
    <div class="verse">
      <?php foreach ($verse1 as $line) : ?>
        <p><?= htmlspecialchars($line) ?></p>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="section">
    <h2>Chorus</h2>
      <div class="chorus">
        <?php foreach ($chorus as $line) : ?>
          <p><?= htmlspecialchars($line) ?></p>
        <?php endforeach; ?>
      </div>
  </div>

  <div class="section">
    <h2>Verse 2</h2>
    <div class="verse">
      <?php foreach ($verse2 as $line) : ?>
        <p><?= htmlspecialchars($line) ?></p>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="section">
    <h2>Final Chorus</h2>
    <div class="chorus">
      <?php foreach ($chorus as $line) : ?>
        <p><?= htmlspecialchars($line) ?></p>
      <?php endforeach; ?>
    </div>
  </div>

  <footer>
    <div>Cabrera, Kurt John M. WD203</div>
  </footer>
</body>
</html>
