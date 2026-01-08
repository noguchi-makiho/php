<?php
$people = array('Taro', 'Jiro', 'Saburo');

foreach ($people as $person) {
  echo $person;
  echo '<br />';
}

foreach ($people as $person => $name) {
  print $person . "は" . $name . "です" . '<br />';
}