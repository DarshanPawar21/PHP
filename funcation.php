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

    
    ?>