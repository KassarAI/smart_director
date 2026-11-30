<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \Cake\View\View $this
 * @var string $content
 */


 
$lines = is_string($content) ? explode("\n", (string)$content) : $content;

foreach ((array)$lines as $k=>$line) :
    echo "<p> <b>$k : </b>" . is_array($line) ? debug($line) : $line . "</p>\n";
endforeach;
echo "<p>".json_encode( $lines )."</p>";
