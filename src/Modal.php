<?php

namespace portalium\bootstrap5;

class Modal extends \yii\bootstrap5\Modal
{
    
    public function init(): void
    {
        // $this->headerOptions = ['class' => 'd-flex justify-content-end'];
        if (isset($this->headerOptions['class'])) {
            $this->headerOptions['class'] .= ' d-flex justify-content-end';
        } else {
            $this->headerOptions['class'] = 'd-flex justify-content-end';
        }
        parent::init();
    }
}
