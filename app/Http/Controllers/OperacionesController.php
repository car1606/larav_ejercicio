<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{

    public function cuadratica($a, $b, $c)
    {

        if ($a == 0){
            return "El valor de a no puede ser 0";
        }

        $discriminante = ($b ** 2) - (4 * $a * $c);

        
        if ($discriminante < 0) {

            return "La ecuación no tiene soluciones reales (raíz negativa).";
        }
        
        $x1 = (-$b + sqrt($discriminante))/(2*$a);
        $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
        
        $x1 = round($x1, 2);
        $x2 = round($x2, 2);

        return "Soluciones: x1 = $x1, x2 = $x2";
    }

    public function sumar($num1,$num2)
    {
    $resultado = $num1 + $num2;
    return "La suma de $num1 y $num2 es: $resultado";
    }

    public function restar ($num1,$num2)
    {
    $resultado = $num1 - $num2;
    return "La resta de $num1 y $num2 es: $resultado";
    }

    public function multiplicar($num1, $num2)
    {
    $resultado = $num1 * $num2;
    return "La multiplicacion de  $num1 x $num2 es:
     $resultado";
    }

    public function dividir($num1, $num2) 
    {
    if ($num2 == 0) {
        return "Error no se puede dividir por cero";
    }
    $resultado = $num1 / $num2;
    return "La división de $num1 entre $num2 es:
     $resultado";
    }

    
    public function areaCuadrado($lado)
    {
    $area = $lado * $lado;
    return "El area del cuadrado con lado $lado es:
     $area";
    }

    public function areaRectangulo($base, $altura)
    {
    $area = $base * $altura;
    return "El area del rectangulo con base $base, y altura $altura es:
    $area";
    }

    public function areaTriangulo($base, $altura)
    {
    $area = ($base * $altura)/2;
    return "El area del triangulo con base $base y altura $altura es:
    $area";
    }

    public function areaParalelogramo($base, $altura)
    {
    $area = $base * $altura;
    return "El area del Paralelogramo con base $base, y altura $altura es: $area";
    }


    public function areaCirculo($radio)
    {
    $area = pi() * pow($radio,2);

    $areaFormateada = round($area, 2);

    return "El area del circulo con radio $radio es: $areaFormateada";
    }

    public function areaTrapecio ($baseMayor, $baseMenor, $altura)
    {
    $area = ($baseMayor + $baseMenor) * $altura / 2;

    return "El area del trapecio y sus bases son $baseMayor $baseMenor y altura $altura es: $area";
    }
}