<?php

function calculateGrade($marks){

    if($marks >= 80){
        return "A";
    }
    elseif($marks >= 70){
        return "B";
    }
    elseif($marks >= 60){
        return "C";
    }
    elseif($marks >= 50){
        return "D";
    }
    else{
        return "E";
    }
}

function gradePoints($grade){

    switch($grade){

        case "A":
            return 12;

        case "B":
            return 10;

        case "C":
            return 8;

        case "D":
            return 6;

        default:
            return 4;
    }
}
?>