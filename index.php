<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文字列加工アプリ</title>

    <?php
    require 'StringProcessor.php';

    $result = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $text = $_POST['text'] ?? '';
        $actions = $_POST['action'] ?? [];

        $stringProcessor = new StringProcessor($text);

        foreach ($actions as $action) {
            switch ($action) {
                case 'reverse':
                    $result = $stringProcessor->reverse();
                    break;
                case 'upper':
                    $result = $stringProcessor->toUpper();
                    break;
                case 'lower':
                    $result = $stringProcessor->toLower();
                    break;
                case 'length':
                    $result = $stringProcessor->length();
                    break;
            }
        }
    }
    ?>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .wrap {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .result {
            margin-top: 20px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <h1>文字列加工アプリ</h1>

        <form action="" method="post">
            <p>加工したい文字を入力して下さい</p>
            <div class="txt_box">
                <input type="text" name="text">
            </div>
            <div class="buttons">
                <label><input type="checkbox" name="action[]" value="reverse">反転</label>
                <label><input type="checkbox" name="action[]" value="upper">大文字</label>
                <label><input type="checkbox" name="action[]" value="lower">小文字</label>
                <label><input type="checkbox" name="action[]" value="length">文字数</label>
            </div>

            <button type="submit">加工する</button>
        </form>

        <?php if (!empty($result)): ?>
            <div class="result">
                <p>結果：<?php echo htmlspecialchars($result ?? ''); ?></p>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>