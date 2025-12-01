<?php
    require_once __DIR__ . '/questions.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title><?php echo $TITLE; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?php echo $TITLE; ?></h1>

<form method="post" action="result.php">
    <?php foreach ($QUESTIONS as $index => $q): ?>
        <?php
            $shuffled_answers = $q['answers'];
            $keys = array_keys($shuffled_answers);
            shuffle($keys);

            $first_key = $keys[0];
        ?>

        <div class="question-box">
            <div class="question-title">
                質問 <?php echo htmlspecialchars($index + 1); ?>.
                <?php echo htmlspecialchars($q['question']); ?>
            </div>

            <div class="answers">
                <?php foreach ($keys as $key): ?>
                    <label>
                        <input
                            type="radio"
                            name="q<?php echo htmlspecialchars($index); ?>"
                            value="<?php echo htmlspecialchars($key); ?>"
                            <?php if ($key === $first_key) echo 'checked'; ?>
                        >
                        <?php echo htmlspecialchars($shuffled_answers[$key]); ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="submit-row">
        <button type="submit">診断する</button>
    </div>
</form>

</body>
</html>
