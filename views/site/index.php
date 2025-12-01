<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4 main-text"></h1>

        <p class="lead">Монголия и Бурятия - сестры, который схожи природой, религией и культурой.</p>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4 mb-3 cycrle text-center">
                <h2>Религия</h2>

                <img src="/web/img/1.jpg" alt="кружоку">
            </div>
            <div class="col-lg-4 mb-3 cycrle text-center">
                <h2>Природа</h2>

                <img src="/web/img/2.jpg" alt="кружоку">

            </div>
            <div class="col-lg-4 cycrle text-center">
                <h2>Культура</h2>

                <img src="/web/img/3.jpg" alt="кружоку">

            </div>
        </div>

    </div>
</div>

<div class="slider-style">
    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="10000">
                <img src="/web/img/1s.jpg" class="d-block w-100" alt="слайд 1">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="/web/img/2s.jpg" class="d-block w-100" alt="слайд 2">
            </div>
            <div class="carousel-item">
                <img src="/web/img/3s.jpg" class="d-block w-100" alt="слайд 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<?php
$this->registerJsFile(
    'js/stroke.js',
    ['depends' => [yii\web\JqueryAsset::class]],
);
