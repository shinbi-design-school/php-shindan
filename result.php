<?php
    require_once __DIR__ . '/questions.php';

    $answers = array();

    foreach ($QUESTIONS as $index => $q) {
        $key = 'q' . $index;
        if (isset($_POST[$key])) {
            $answer = $_POST[$key];
            array_push($answers, $answer);
        }
    }


    $scores = array();
    foreach ($answers as $type) {
        if (!isset($scores[$type])) {
            $scores[$type] = 0;
        }
        $scores[$type]++;
    }

    $bestType = null;
    $bestScore = -1;

    foreach ($scores as $type => $score) {
        if ($score > $bestScore) {
            $bestScore = $score;
            $bestType = $type;
        }
    }

    $result = $RESULTS[$bestType];
?>

<!doctype html>
<DOCTYPE lang="ja">
<head>
    <meta charset="utf-8">
    <title>診断結果 | <?php echo $TITLE; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?php echo $TITLE; ?></h1>

<div class="result-box">
    <h2>診断結果</h2>
    <h3><?php echo htmlspecialchars($result['title']); ?></h3>
    <p><?php echo htmlspecialchars($result['message']); ?></p>
</div>

<div class="back-link">
    <a href="index.php">もう一度診断する</a>
</div>

</body>
</html>
