<?php

namespace portalium\bootstrap5;

class Tabs extends \yii\bootstrap5\Tabs
{
    public function init(): void
    {
        foreach ($this->items as $key => $item) {
            if (!isset($item['linkOptions'])) {
                $this->items[$key]['linkOptions'] = ['style' => 'color: var(--nv-tab-text, #333); border-bottom: 1px solid var(--nv-line, #ddd);'];
            }
        }

        $this->options['style'] = 'margin-bottom: 30px;';
        parent::init();
    }
}
