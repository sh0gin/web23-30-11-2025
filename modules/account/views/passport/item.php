<?php

use app\models\DocType;
?>
<div class='border p-1 m-2 bg-white'>
    <?php if ($model->passport_another) { ?>
        <div>
            Тип документа: <?= DocType::getTitleId($model->passport_type_id) ?>
        </div>
    <?php } else { ?>
        <div>
            Тип документа: <?= $model->passport_another ?>
        </div>
    <?php } ?>
    <div>
        Номер документа: <?= $model->passport_number ?>
    </div>
    <div>
        Действует до: <?= $model->passport_expire ?>
    </div>
    <div>
        Статус документа: <span class="<?=  $model->passport_expire > date('Y-m-d') ? "bg-success" : "bg-danger"?>"><?= $model->passport_expire > date('Y-m-d') &&  DocType::getIsRu($model->passport_type_id) == 'ru' ? "Дейстует" : "Просрочен" ?></span>
    </div>
</div>