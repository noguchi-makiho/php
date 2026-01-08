<?php
$people = "Saburo";

switch ($people) {
    case "Taro":
        echo "太郎です";
        // 条件1が真の時に実行される処理
        break;
    case "Jiro":
        echo "次郎です";
        // 条件2が真の時に実行される処理
        break;
    case "Saburo":
        echo "三郎です";
        // どの条件にも当てはまらない時に実行される処理
        break;
}
