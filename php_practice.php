<!-- Hello World!!!

<h1>Hello World!</h1>

<style>
    h1 {
        color: blue;
    }
</style>

<script>
    alert("Hello World")
</script> -->

<?php
    // echo "Hello World";
    # echo "Hello World";
    #
    /* echo "Hello World";
     echo "Hello World";
     echo "Hello World";*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <h1>This is my first PHP page</h1> -->
    <?php
        //echo "Hello World";
        //echo "Hello World"

        //variable

        // $a = 5;
        // var_dump($a);

        // var_dump("JOHN");
        // var_dump(3.14);
        // var_dump(true);
        // var_dump([1, 2, 3]);
        // var_dump(null);

        //variable scope
        // global can be use if declared or implemented

        // $a = 5;

        // // echo $a;

        // //local variable

        // function test()
        // {
        //    static $a = 6;
        //     echo $a;
        //     echo "<br>";
        //     $a++;
        // }
        // // test(); //6
        // // test(); //6
        //  test(); //6
        //  test(); //7
        // //echo $a;

        // echo & print statement

        // echo ("Hello! <br>"), ("Hello! <br>");
        // echo "Hello! <br>", "World! <br>";
        // print ("Hello! <br>");
        // print "Hello! <br>";
        // echo print ("Hi!"); //THIS ADDS A VALUE OF A

        // DATA TYPES

        // $a = "Jade"; //string        
        // $b = 5; //int
        // $c = 0.5; //float
        // $d = true; //bool
        // $e = [1, 2 ,3]; //array
        // $f = new stdClass(); //object
        // $g = null; //null
        // $h = fopen("php_practice.php", "r"); //resources

        // var_dump($a);
        // echo "<br>";
        // var_dump($b);
        // echo "<br>";
        // var_dump($c);
        // echo "<br>";
        // var_dump($d);
        // echo "<br>";
        // var_dump($e);
        // echo "<br>";
        // var_dump($f);
        // echo "<br>";
        // var_dump($g);
        // echo "<br>";
        // var_dump($h);
        // echo "<br>";


        //strings

        // $a = "blue";
        // $name = "<h1 style =\"color:$a\">Haring Manggi Miguelito Malakas";

       // $name = "joshua agatep";
       // echo strlen($name), "<br>";
       // echo str_word_count($name), "<br>";
       // echo strpos($name, "joshua"), "<br>";
       // echo strtoupper($name), "<br>";
       // echo strtolower($name), "<br>";
        //echo str_replace("joshua", "Malakas", $name), "<br>";
        //echo strrev($name), "<br>";
       // echo trim($name), "<br>";
        //echo print_r (explode(" " , $name), "<br>");

  //  $x = "hello";
  //   $y = "world";
   //  echo $x ."". $y ."<br>";
    // echo "$x $y <br>";
     //echo '$x $y <br>';

      //slicing
    //  $x = "Hello";
    //echo substr($x,0,5), "<br>";
    //echo substr($x, 1), "<br>";
    //echo substr($x,-5,2), "<br>";

    // Escape Char
  //  $x = "John \"POGI\" Marquez";
  //  echo $x;


    // // Numbers
    // $a = -1;  //INT     
    // $b = 1.0; // FLOAT
    // $c = "5"; // STRING

    // echo  PHP_INT_MIN,  "<br>";
    // echo  PHP_INT_MAX,  "<br>";
    // echo  PHP_INT_SIZE, "<br>";
    // echo is_int($c);

    // echo PHP_FLOAT_MAX, "<br>";
    // echo PHP_FLOAT_MIN, "<br>";
    // echo PHP_FLOAT_DIG, "<br>";
    // echo PHP_FLOAT_EPSILON, "<br>";
    // echo is_float($b), "<br>";

    // echo is_numeric($c), "<br>";

    //  $a = "Jade"; //string        
    //     $b = 5; //int
    //     $c = 3.1; //float
    //     $d = true; //bool
    //     $e = [1, 2 ,3]; //array
    //     $f = new stdClass(); //object
    //     $g = null; //null
    //     $h = fopen("php_practice.php", "r"); //resources
    //     //int
    //      $a =  (int) $a;
    //      $b = (int)$b;
    //      $c = (int)$c;
    //      $d =(int) $d;
    //     $e = (int)$e;
    //     $f = $f;
    //     $g =(int) $g;
    //    $h =(int) $h;

        //string
        // $a = (string) $a;
        // $b = (string) $b;
        // $c = (string) $c;
        // $d = (string) $d;
        // $e = $e;
        // $f = $f;
        // $g = (string) $g;
        // $h = (string) $h;


        //float
        // $a =  (float)   $a;
        // $b =  (float)   $b;
        // $c =  (float)   $c;
        // $d =  (float)   $d;
        // $e =  (float)   $e;
        // $f =     $f;
        // $g =  (float)   $g;
        // $h =  (float)   $h;

        //bool
        //  $a =  (bool)   $a;
        // $b =  (bool)   $b;
        // $c =  (bool)   $c;
        // $d =  (bool)   $d;
        // $e =  (bool)   $e;
        // $f =   (bool)   $f;
        // $g =  (bool)   $g;
        // $h =  (bool)   $h;

            //array
        // $a =  (array)   $a;
        // $b =  (array)   $b;
        // $c =  (array)   $c;
        // $d =  (array)   $d;
        // $e =  (array)   $e;
        // $f =   (array)   $f;
        // $g =  (array)   $g;
        // $h =  (array)   $h;

       

        //  var_dump($a);
        // echo "<br>";
        // var_dump($b);
        // echo "<br>";
        // var_dump($c);
        // echo "<br>";
        // var_dump($d);
        // echo "<br>";
        // var_dump($e);
        // echo "<br>";
        // var_dump($f);
        // echo "<br>";
        // var_dump($g);
        // echo "<br>";
        // var_dump($h);
        // echo "<br>";


        //php math------------------------------------------------------


    // echo pi(), "<br>";

    // $minNumbuner = min(2,5,10,15,20);
    // echo $minNumbuner, "<br>";
    // $maxNumbuner = max(2,5,10,15,20);;
    // echo $maxNumbuner,"<br>";

    // $num = 5;
    // echo abs($num),"<br>";

    // $sqrt = sqrt(9);
    // echo $sqrt,"<br>";

    // $rounded = round(3.49,1);   
    // echo $rounded, "<br>";    

    // echo PHP_INT_MAX, "<br>";
    // echo PHP_INT_MIN, "<br>";
    // echo rand();

    // echo rand(5, 30),"<br>";

     // php constant
        // define("Num9", 20);
        // $x = 5;

        // function test(){

        //  echo Num9;
        // }

        // test();


        //php operator
        //arithmitic

        //addition + sum
        // echo 6 + 5 + 90, "<br>";

        // //subtract - difference
        //  echo 7 - 7 - 10, "<br>";

        //  echo 7 - 2 + 90 , "<br>";

        //  // multiplication * product
        //   echo 6 * 8 * 9 , "<br>";

        //   //division / quotient
        //    echo 6 / 8  , "<br>";

        //     echo 6 / 2 * 2 , "<br>";

        //     echo 13 + 6 / 2 * 2 , "<br>";

        // //modulus
        // echo 5 % 2, "<br>";

        // //exponent
        // echo 6 ** 2;

        //assignment
        // $x = 5;

        // +=
        // -=
        // /=
        // *=
        // %=

        //$x = $x + 10;
        // $x += 10;

        // echo $x;

        //comparison

        //==
        // var_dump(6 == "6");

        // // === identical
        // var_dump(6 === "6");

        //    // === identical
        // var_dump(100 != 99);


        //    // !==
        // var_dump(100 !== 100);

        // // >
        // // >=
        // var_dump(6 >= 4);

        // // <
        // // <=
        // var_dump(6 <= 7);

        // // <=>
        // echo 1  <=> 1;


        //++ increment
        //  $x = 5;
        // //PRE - increment
   
        // echo ++ $x, "<br>";


        //  $y = 5;
        // //POST - increment
        // echo  $y++, "<br>";
        // echo  $y, "<br>";

        // // -- decrement

        //   $x = 5;
        // //PRE - decrement
   
        // echo -- $x, "<br>";


        //  $y = 5;
        // //POST - decrement
        // echo  $y--, "<br>";
        // echo  $y, "<br>";

   
        // logical

        // and &&
        // var_dump(true and true); //true
        //  echo  "<br>";
        // var_dump(6 == "6" && 6 > 9); //false
        //  echo  "<br>";

        // // or ||
        // var_dump(false or false); //false
        // echo  "<br>";
        // var_dump(6 == "6" || 6 > 9); //true
        //  echo  "<br>";


        //  // xor
        //   var_dump(true xor false); //true
        // echo  "<br>";
        //  var_dump(6 == "6" xor 6 > 9); //true
        //  echo  "<br>";

        //  // !
        //   var_dump(!false); //true
        // echo  "<br>";
        //  var_dump(!(6 == "6") ); //false
        //  echo  "<br>";


        // string operator
        echo "Hello " . "World!";

        $x = "Hello";
        $x = $x . "World!";
       
        $x .= "World!";

    
    ?>

</body>
</html>