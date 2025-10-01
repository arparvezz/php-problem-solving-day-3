
<?php
echo "\n=== PHP Coding Test (Set 5 – Fresh but Familiar) ===\n";

/*
Q1. String Compression
Write a function compress($str) that replaces sequences of the same
character with the character followed by count.
Example: "aaabbc" → "a3b2c1"
*/

function compress($str){
    $strArr = str_split($str);
    sort($strArr);
    $temp = [];
    $result = "";
    for($i=0;$i < count($strArr); $i++){
        if(in_array($strArr[$i], $temp)){
            $temp[$strArr[$i]] = 1 ;
        }else{
           $temp[$strArr[$i]] += 1 ; 
        }
    }

    foreach($temp as $key => $val){
        $result .= $key . $val;
    }


    return $result;

}

// echo compress('aaabbc');

/*
Q2. Array Rotation
Write a function rotateArray($arr, $steps) that rotates the array
to the right by $steps.
Example: [1,2,3,4,5], 2 → [4,5,1,2,3]
*/

// =======================
// Have some problems here
// =======================
function rotateArray($arr,$steps){
    $lenth = count($arr) - 2;
    $slicedArr = array_slice($arr, $steps + 1, $lenth);
    $slicedArr2 = array_slice($arr, 0, $steps + 1);
    return array_merge($slicedArr, $slicedArr2);
}

print_r(rotateArray([1,2,3,4,5], 2));

/*
Q3. Remove Vowels
Write a function removeVowels($str) that removes all vowels
from a string.
Example: "Programming" → "Prgrmmng"
*/
function removeVowels($str){
    $strArr = str_split($str);
    $vowelsArr = ['a','e','i','o','u'];
    $result = "";
    for($i=0;$i < count($strArr); $i++){
        if(!in_array(strtolower($strArr[$i]), $vowelsArr)){
            $result .= $strArr[$i];
        }
    }

    return $result;
}

// echo removeVowels("Programming");

/*
Q4. Sum of Digits (Recursive)
Write a recursive function digitSum($n) that returns the sum of digits
until a single digit is obtained.
Example: 9875 → 9+8+7+5 = 29 → 2+9 = 11 → 1+1 = 2
*/
function digitSum($n){
    
}

/*
Q5. Second Largest Number
Write a function secondLargest($arr) that finds the second largest
number in an array.
Example: [12, 35, 1, 10, 34, 1] → 34
*/

function secondLargest($arr){
    sort($arr);
    $ind = count($arr) - 2;
    return $arr["$ind"];
}

echo secondLargest([12, 35, 1, 10, 34, 1]);

/*
Q6. Fibonacci Sequence
Write a function fibonacci($n) that returns the first $n numbers
of the Fibonacci sequence.
Example: 5 → [0,1,1,2,3]
*/

/*
Q7. Class Product
Create a class Product with properties name and price.
Add a method discount($percent) that reduces the price by that percent.
*/
class Product {
    public function __construct(public $name, public $price){}
    public function discount($percent){
        $discountedMoney = ($this->price / 100) * $percent;
        $this->price -= $discountedMoney;
    }
}

$fish = new Product("Hilsha",300);
$fish->discount(20);
// echo $fish->price;

/*
Q8. Find Missing Number
Write a function findMissing($arr, $n) where $arr contains numbers
from 1 to $n except one missing.
Example: [1,2,4,5], n=5 → 3
*/
function findMissing($arr,$n){
    $completeArr = range(1,$n);
    return join("",array_diff($completeArr,$arr));
}

// echo findMissing([1,2,4,5], 5);

/*
Q9. Reverse Integer
Write a function reverseInt($n) that reverses the digits of a number.
Example: 1234 → 4321
*/
function reverseInt($n){
    $numArr = str_split($n);
    $result = "";
    for($i = count($numArr) - 1; $i >= 0; $i-- ){
        $result .= $numArr[$i];
    }
    return $result;
}


// echo reverseInt(1234);

/*
Q10. Anagram Checker
Write a function isAnagram($str1, $str2) that returns true if the two
strings are anagrams (contain the same letters).
Example: "listen", "silent" → true
*/
function isAnagram($str1, $str2){
    $strArr = str_split($str1);
    $strArr2 = str_split($str2);
    sort($strArr);
    sort($strArr2);
    if($strArr == $strArr2){
        return 'true';
    }else{
        return 'false';
    }
    
}

// echo isAnagram("listen","silent");

echo "\n=== End of Test ===\n";
?>
