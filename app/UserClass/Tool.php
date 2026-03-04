<?php

namespace App\UserClass;

class Tool
{
    // utilities
    public static function year_generator($range, $selected = 0)
    {
        $html = '';
        $year = intval(date('Y'));

        for ($i = $year; $i > 2023; $i--) {
            $isSelected = ($i == $selected) ? 'selected' : '';
            $html .= '<option value="'.$i.'" '.$isSelected.'>'.$i.' - '.($i + 1).'</option>';
        }

        return $html;
    }
}
