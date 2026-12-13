<?php
/* 
< Less than
> Greater than
<= Less than or equal to
>= Greater than or equal to
== equal to
=== identical to
!= Not equal to
!== Not identical to
*/
// -------------if statements ---------------
/*  (if condition){
// code to be executed if condition is true
}
*/
// $age = 17;
// if($age >= 18){
//     echo 'You are old enough to vote';
// }else{
//     echo 'Sorry, you are not old enough to vote';
// }
 $t = date("H");
// echo $t;
// if($t < 12){
//     echo 'Good morning';
// }else if($t < 17){
//     echo ' Good Afternoon';
// }else{
//     echo 'Good Evening';
// }
 $posts = ['First Post'];
// if(!empty($posts)){
//     echo $posts[0];
// }else{
//     echo 'No posts';
// }
// --------ternary operator-----------
echo !empty($posts) ? $posts[0]: 'No posts';
//$firstPost = !empty($posts) ? $posts[0]: 'No posts';
// --------coalescing operator
 $firstPost = $posts[0] ?? null;

//echo $firstPost;
//----------switch case---------------
$favcolor = 'yellow';
switch($favcolor){
    case 'red':
        echo 'Your favorite color is red';
        break;
    case 'blue':
        echo 'Your favorite color is blue';
        break;
    case 'green':
        echo 'your favorite color is green';
        break;
    default:
    echo 'Your favorite color is not red , green or blue';

    
}

?>