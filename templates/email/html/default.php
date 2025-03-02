<?php
/**
 * Default email html template
 * 
 * @var \Cake\View\View $this
 * @var string $content
 */

$lines = explode("\n", $content);

foreach ($lines as $line) {
    echo '<p> ', $line, "</p>\n";
}
