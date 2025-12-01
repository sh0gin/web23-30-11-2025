<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\DetailView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\modules\account\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Личный кабинет';
$this->params['breadcrumbs'][] = $this->title;
$model = User::findOne(Yii::$app->user->id);
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Мои документы', ['/account/passport'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'name',
            'surname',
            'patronymic',
            [
                'attribute' => 'email',
                'format' => 'html',
                'value' => "<div class='d-md-flex justify-content-between'><div>" 
                . $model->email
                . '</div>'
                . Html::a("Изменить", ['change', 'field' => 'email'], ['class' => 'btn btn-outline-primary'])
                . '</div>'
            ],
            [
                'attribute' => 'phone',
                'format' => 'html',
                'value' => "<div class='d-md-flex justify-content-between'><div>" 
                . $model->phone
                . '</div>'
                . Html::a("Изменить", ['change', 'field' => 'phone'], ['class' => 'btn btn-outline-primary'])
                . '</div>'
            ],
            'role',
        ],
    ]) ?>

</div>