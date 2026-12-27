<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // practice Assosiative array & display & choose
        $countries = Array(
            "usa" => "washington",
            "japan" => "kyoto",
            "netherlands" => "amsterdam");


    $list_of_keys = array_keys($countries);
    $list_of_values_capitals = array_values($countries);

    if (isset($_GET["position"])){
        $position = $_GET["position"];
    }
    else{
        $position = 0;
    }


    if(isset($_GET["capital"])){
                $capital_user_guess = $_GET["capital"];

                if ($list_of_values_capitals[$_GET["position"]] == $capital_user_guess){
                    echo "Thats right! :)";
                    $position +=1;
                }
                else {
                    echo "wrong, try again.";
                }
            }
            else{
                $capital_user_guess = "defult";
            }

    ?>


    <form action="index.php" method="get">

        <input type="hidden" name="position" value="<?php echo $position;?>">
        <label >Country Name: </label>
        <label>
            <?php 
                if (isset($_GET["position"])){
                    $country_choosen = $list_of_keys[$position];
                    echo $country_choosen;
                }
                else{
                    $country_choosen = 0;
                    echo $list_of_keys[0];
                }
            ?>
        </label><br>

        <br>
        
        <label>Guess the Capital: </label><br>
        <input type="text" name="capital"><br>

        <label>Capital Name: </label>
        <label>
            <?php 
            
            
            ?>
        </label><br>
        <br>

        <input type="submit" value="Check"><br>

    </form>

</body>
</html>


<?php

    // function check_user_answer(string $user_answer, Array $list_of_keys, Array $assosiative_array ){
    //     if($user_answer == )

    // }


    // practice defensive coding and cheks
    $json = '{"nane": "John", "age": 30, "city": "New York"}';
    $data = json_decode($json);


    //strtolower() makes string lower case
    // $capital = $countries[strtolower($country)];

    // ucfirst() makes the first letter upper case
    // echo ucfirst($capital);

    // going over list showing value, not keys. changing the name to "$key" is not effecting that.
    // how to show list of keys? using array_keys()
    // line break is not working here wihout nl2br method. it should be handled in HTML probably

    function country_picker_no_loop(Array $array, Int $value){
        if(!isset($value)){
            $value = 0;
        }
        else{
            // $value = $value + 1;
        }
    }

    // function country_picker(Array $countries){
        
    //     foreach(array_keys($countries) as $value){
    //         if()
    //         echo nl2br ("$value \n");
    //     }
    // }
    

?>