    <?php

    echo "Simple Funcation !" . "<br> <br>";
        function haywolrd(){
            echo "hay wolrd !!" . "<br>";
        }
    haywolrd();
    haywolrd();

    echo  "<br>"."Parameters Funcation !" . "<br> <br>";
    function sum(int $num1 ,int $num2){
        $sum = $num1 + $num2;
        echo $sum;
    }
    sum(1,2);

    echo  "<br><br>"."Return type Funcation !" . "<br> <br>";
    function mul(int $num1 , int $num2){
        return $num1 + $num2;
    };
    $result = mul(1,5);
    echo $result;

    echo "<br><br>" . "Passing by value VS. Passing by reference." . "<br><br>";
        function Addfive($num){
            return $num = $num + 5;
        }
        $val = 10;
        Addfive($val);
        echo $val;

        echo "<br><br>"."Passing by reference !" . "<br><br>";
        function addfiveref(&$num){
            return $num = $num + 5; 
        }
        $ans = 10;
        addfiveref($ans);
        echo $ans;

        echo "<br><br>" . "variable scope" . "<br><br><hr>";
        $globar = "I am globar vari";
        function global_variable(){
            global $globar;
            echo $globar;
        }
        global_variable();

        echo "<br><br>" . "The Calculate Function !" . "<br><br>";
    function calculateDis(float $price , float $dis = 10){
        return $price = $price - ($price /  $dis); 
    }
    $total = calculateDis(200);
    echo $total;

    ?>