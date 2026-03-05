<?php
class EnLetras
{
    var $Void = "";
    var $SP = " ";
    var $Dot = ".";
    var $Zero = "0";
    var $Neg = "Menos";

    /**
     * ValorEnLetras
     * Convierte un número (puede venir como string o número) a su representación en letras.
     * $x puede ser "7220000.00" o 7220000, etc.
     * $Moneda es texto (ej: "PESOS")
     */
    function ValorEnLetras($x, $Moneda)
    {
        // Normalizar entrada
        $raw = trim((string)$x);
        $raw = str_replace(',', '.', $raw); // aceptar comas como separador decimal
        $num = floatval($raw);

        $Signo = ($num < 0) ? ($this->Neg . $this->SP) : $this->Void;
        $num = abs($num);

        // Parte entera y fracción (centavos)
        $entero = (int) floor($num);
        $fraccion = (int) round(($num - $entero) * 100);

        // Si el redondeo produjo 100 centavos, ajustar
        if ($fraccion === 100) {
            $entero += 1;
            $fraccion = 0;
        }

        // Construir la parte entera en letras
        if ($entero === 0) {
            $s = "Cero";
        } else {
            if (strlen((string)$entero) > 7) {
                // Millones o más
                $millonesParte = (int) substr((string)$entero, 0, strlen((string)$entero) - 6);
                $resto = (int) substr((string)$entero, -6);
                $s = $this->SubValLetra($millonesParte) . " Millones " . $this->SubValLetra($resto);
            } else {
                $s = $this->SubValLetra($entero);
            }
        }

        // Si termina en "Millones " o "Millón " agregar "de"
        if (substr($s, -9) === "Millones " || substr($s, -7) === "Millón ") {
            $s .= "de";
        }

        $s = trim($s) . " " . trim($Moneda);

        // Añadir fracción como centavos (formato "NN/100")
        if ($fraccion !== 0) {
            $s .= " " . str_pad($fraccion, 2, "0", STR_PAD_LEFT) . "/100";
        } else {
            $s .= " 00/100";
        }

        // Devolver con signo si corresponde, y la palabra CENTIMOS al final (como en tu versión)
        $resultado = $Signo . $s . " CENTIMOS";
        return strtoupper($resultado);
    }

    /**
     * SubValLetra
     * Convierte hasta 6 dígitos (0..999999) a letras, usando la función Parte para cada posición
     */
    function SubValLetra($numero)
    {
        $Rtn = "";
        $x = (string) intval($numero);
        $n = strlen($x);

        // Recorremos de izquierda a derecha, tomando cada posición en su valor posicional
        for ($i = 0; $i < $n; $i++) {
            $slice = intval(substr($x, $i, 1) . str_repeat($this->Zero, $n - $i - 1));
            $Tem = $this->Parte($slice);
            if ($Tem !== "Cero") {
                $Rtn .= $Tem . $this->SP;
            }
        }

        // Filtro: evitar "Mil Mil" -> "Un Mil"
        $Rtn = str_replace(" Mil Mil", " Un Mil", $Rtn);
        // Compactar múltiples "Mil " seguidos
        while (($pos = strpos($Rtn, "Mil ")) !== false) {
            if (strpos($Rtn, "Mil ", $pos + 1) !== false) {
                $Rtn = substr_replace($Rtn, "", $pos, 4); // quitar la primera "Mil "
            } else {
                break;
            }
        }

        // Filtro Cien -> Ciento donde corresponda
        $offset = 0;
        while (($ptr = strpos($Rtn, "Cien ", $offset)) !== false) {
            $tem = substr($Rtn, $ptr + 5, 1);
            if ($tem === "M" || $tem === $this->Void || $tem === false) {
                // mantener "Cien"
            } else {
                $Rtn = substr_replace($Rtn, "Ciento", $ptr, 4);
                $offset = $ptr + 6;
            }
            $offset = $ptr + 1;
        }

        // Filtros especiales (Once, Doce, ... Veintiuno, etc.)
        $map = [
            "Diez Un" => "Once", "Diez Dos" => "Doce", "Diez Tres" => "Trece",
            "Diez Cuatro" => "Catorce", "Diez Cinco" => "Quince", "Diez Seis" => "Dieciseis",
            "Diez Siete" => "Diecisiete", "Diez Ocho" => "Dieciocho", "Diez Nueve" => "Diecinueve",
            "Veinte Un" => "Veintiun", "Veinte Dos" => "Veintidos", "Veinte Tres" => "Veintitres",
            "Veinte Cuatro" => "Veinticuatro", "Veinte Cinco" => "Veinticinco", "Veinte Seis" => "Veintiseis",
            "Veinte Siete" => "Veintisiete", "Veinte Ocho" => "Veintiocho", "Veinte Nueve" => "Veintinueve"
        ];
        $Rtn = str_replace(array_keys($map), array_values($map), $Rtn);

        // Filtro Un al principio: si comienza con M -> "Un "
        if (substr($Rtn, 0, 1) === "M") {
            $Rtn = "Un " . $Rtn;
        }

        // Agregar " y " correctamente (solo entre decenas y unidades cuando aplique)
        // El algoritmo original usaba un loop por códigos ASCII; mantenemos compatibilidad simple:
        // Reemplazamos "a X" por "a y X" para letras mayúsculas A..X (excepto M)
        for ($i = ord('A'); $i <= ord('X'); $i++) {
            if ($i == ord('M')) continue;
            $chr = chr($i);
            $Rtn = str_replace("a " . $chr, "* y " . $chr, $Rtn);
        }
        $Rtn = str_replace("*", "a", $Rtn);

        return trim($Rtn);
    }

    /**
     * Reemplaza un segmento del string (similar a la función original)
     */
    function ReplaceStringFrom(&$x, $OldWrd, $NewWrd, $Ptr)
    {
        $x = substr($x, 0, $Ptr) . $NewWrd . substr($x, strlen($OldWrd) + $Ptr);
    }

    /**
     * Parte
     * Devuelve la representación en letras de una cifra redondeada a centenas/miles/etc.
     * Acepta un entero (e.g. 100, 200, 300... 1000, 1000000)
     */
    function Parte($x)
    {
        $x = intval($x);
        $Rtn = '';
        $t = $this->Void;
        $i = 0;

        // Map básico de valores exactos
        $map = [
            0 => "Cero", 1 => "Un", 2 => "Dos", 3 => "Tres", 4 => "Cuatro",
            5 => "Cinco", 6 => "Seis", 7 => "Siete", 8 => "Ocho", 9 => "Nueve",
            10 => "Diez", 20 => "Veinte", 30 => "Treinta", 40 => "Cuarenta",
            50 => "Cincuenta", 60 => "Sesenta", 70 => "Setenta", 80 => "Ochenta",
            90 => "Noventa", 100 => "Cien", 200 => "Doscientos", 300 => "Trescientos",
            400 => "Cuatrocientos", 500 => "Quinientos", 600 => "Seiscientos",
            700 => "Setecientos", 800 => "Ochocientos", 900 => "Novecientos",
            1000 => "Mil", 1000000 => "Millón"
        ];

        // Si existe mapeo directo, devolverlo
        if (isset($map[$x])) {
            $t = $map[$x];
            $Rtn = $t;
            // Determinar sufijo por magnitud
            $i = 0;
            if ($x >= 1000 && $x < 1000000) $i = 1; // mil
            if ($x >= 1000000) $i = 2; // millones
        } else {
            // Si no es mapeo directo, calculamos por rangos:
            if ($x < 10) {
                $t = $map[$x] ?? $this->Void;
                $Rtn = $t;
            } elseif ($x < 100) {
                $dec = intval($x / 10) * 10;
                $uni = $x % 10;
                if ($uni === 0) {
                    $Rtn = $map[$dec] ?? $this->Void;
                } else {
                    $Rtn = ($map[$dec] ?? $this->Void) . $this->SP . ($map[$uni] ?? $this->Void);
                }
            } elseif ($x < 1000) {
                $cent = intval($x / 100) * 100;
                $resto = $x % 100;
                // Cien vs Ciento
                if ($cent === 100 && $resto > 0) {
                    $pref = "Ciento";
                } else {
                    $pref = $map[$cent] ?? $this->Void;
                }
                if ($resto === 0) {
                    $Rtn = $pref;
                } else {
                    // llamado recursivo para restar
                    $Rtn = $pref . $this->SP . $this->Parte($resto);
                }
            } elseif ($x < 1000000) {
                // miles
                $miles = intval($x / 1000);
                $resto = $x % 1000;
                if ($miles === 1) {
                    $pref = "Mil";
                } else {
                    $pref = $this->Parte($miles) . $this->SP . "Mil";
                }
                if ($resto === 0) {
                    $Rtn = $pref;
                } else {
                    $Rtn = $pref . $this->SP . $this->Parte($resto);
                }
            } else {
                // millones y más: delegar recursivamente
                $millones = intval($x / 1000000);
                $resto = $x % 1000000;
                if ($millones === 1) {
                    $pref = "Millón";
                } else {
                    $pref = $this->Parte($millones) . $this->SP . "Millones";
                }
                if ($resto === 0) {
                    $Rtn = $pref;
                } else {
                    $Rtn = $pref . $this->SP . $this->Parte($resto);
                }
            }
            // Determinar sufijo (i)
            if ($x >= 1000000) $i = 2;
            elseif ($x >= 1000) $i = 1;
            else $i = 0;
        }

        // Sufijo por magnitud
        switch ($i) {
            case 0: $suf = $this->Void; break;
            case 1: $suf = " Mil"; break;
            case 2: $suf = " Millones"; break;
            case 3: $suf = " Billones"; break;
            default: $suf = $this->Void; break;
        }

        return trim($Rtn . $suf);
    }
}
?>
