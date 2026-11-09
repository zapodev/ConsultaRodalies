<?php

class ArrayHelper {

    public static function sortArrayByColumn($array, $column) {
        $newArray = $array;
        $columnArray = array_column($newArray, $column);
        array_multisort($columnArray, $newArray);
        return $newArray;
    }

}

?>
