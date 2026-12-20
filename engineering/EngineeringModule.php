<?php

namespace app\modules\engineering;

use Yii;

class EngineeringModule extends \yii\base\Module {

    public $controllerNamespace = 'app\modules\engineering\controllers';
    public $defaultRoute = 'engineering';

    public function init() {
        parent::init();
    }

}