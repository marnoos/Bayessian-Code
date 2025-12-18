<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Naive Bayes MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Naïve Bayes – Play Golf</div>
            <div class="card-body">
                <form method="post">
                    <?php
                    $fields = [
                        'Outlook' => ['Sunny', 'Rainy', 'Overcast'],
                        'Temperature' => ['Hot', 'Mild', 'Cool'],
                        'Humidity' => ['High', 'Normal'],
                        'Windy' => ['false', 'true']
                    ];
                    foreach ($fields as $name => $opts): ?>
                        <label class="form-label mt-2"><?= $name ?></label>
                        <select name="<?= $name ?>" class="form-select">
                            <?php foreach ($opts as $o): ?>
                                <option value="<?= $o ?>"><?= ucfirst($o) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button class="btn btn-success mt-3 w-50">Prediksi</button>
                        <a href="index.php" class="btn btn-secondary mt-3 w-50">Reset</a>

                    </div>

                </form>


                <?php if (isset($output)): ?>
                    <div class="alert alert-info mt-4">
                        <strong>Hasil:</strong> <?= $output['result'] ?><br>
                        P(Yes)=<?= number_format($output['pYes'], 6) ?> | P(No)=<?= number_format($output['pNo'], 6) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>