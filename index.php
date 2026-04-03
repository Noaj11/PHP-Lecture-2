<?php



echo "10" + 10

$userName = "Shourab"


echo 'I am $userName'



$user = [
 'userName =>   'karim' , 
  'age' =>  26 , 
    'prof' => 'web developer , 
 'addr' =>  'address1' , 
  'zip' =>  4000]

echo "<pre>"
print_r(value: $user[])


for($i = 1; $i <= 10; $i++){}
echo "$i <br>"
?>

<select>
    <option>1805</option>
    <?php
for($i = 1805; $i <= 2025; $i++){
    echo "<option>$i</option>"
}
?>
</select>

<?php
$i = 1


    while($i <= 10){
    echo "$i <br>"
        $i++
        }

<?php
        $i = 1
        do{
        echo "$i <br>"
            $i++
        }

        while($i <= 10)


        <?php

        $hobbies = ['palying football']
        //echo $hobbies[0]. "<br>"

        foreach($hobbies as $hobby ){
        echo "$hobby <br>"
        }


<?php

    $products = [
            [
            'title' => ''
            'img' => ''
            'price' =>
            ]
    ]

    <!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width">
  <title></title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container">
            <div class="row">

<?php
    foreach($products as $product){
            //echo "$product"
  ?>     
            
            <div class="col-lg-4">
            <div class="card" style="width: 18rem;">
  <img src="<?= echo $product['img'] ?>" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Card title</h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
            </div>
            </div>
            </div>
<?php
                }
            ?>
</body>
</html>