<?php
function exam($score1, $score2, $score3)
{
  $value = $score1 + $score2 + $score3;
  if ($value > 210) {
    echo $value . "点なので合格です";
  } else {
    echo $total . "点なので不合格です";
  }
}
echo (exam(80, 60, 90));