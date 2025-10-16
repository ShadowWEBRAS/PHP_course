<?php
$ar = [
    'level1' => [
        'level2' => [
            'level3' => []
        ]
    ]
];

$ar['level1']['level2']['level3'] = 'test info';
var_dump($ar);