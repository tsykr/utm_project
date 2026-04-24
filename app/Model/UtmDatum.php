<?php

class UtmDatum extends AppModel {
    public $useTable = 'utm_data';

    public $validate = [
        'source'   => ['rule' => 'notBlank', 'message' => 'Source is required'],
        'medium'   => ['rule' => 'notBlank', 'message' => 'Medium is required'],
        'campaign' => ['rule' => 'notBlank', 'message' => 'Campaign is required'],
    ];
}
