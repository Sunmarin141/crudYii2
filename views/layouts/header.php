<?php
use yii\helpers\Html;
use app\assets\AppAsset;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>

<!DOCTYPE html>
<html lang="<?= Yii::$app->language?>">
<head>
    <meta charset="<?= Yii::$app->charset?>">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<div class="page">
<header>
    <div id="header">
    <div>
        <h1><?= Html::a('Logo',['crud/create']) ?></h1>
    </div>
    <ul>
        <li><?= Html::a('Создание',['crud/create']) ?> </li>
        <li><?= Html::a('Все работниики',['crud/show']) ?></li>
    </ul>
    </div>
</header>

<main>
    <div class="container">
        <?= $content ?>
    </div>  
</main>

<footer>
    <div id="footer">
    <ul>
        <li>Контакты для связи</li>
        <li>@SUNFACED141</li>
        <li>sunfaced.xd@gmail.com</li>
    </ul>
    <ul>
        <li>Все права защищены &copy;</li>
    </ul>
    </div>
</footer>
</div>
<?php $this->endBody()?>
</body>
</html>
<?php $this->endPage() ?>