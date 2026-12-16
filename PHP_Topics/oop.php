<!DOCTYPE html>
<html>

<body>
    <?php
    class Car
    {
        public $brand = "Toyota";

        public function show()
        {
            echo "Car Brand: " . $this->brand;
        }
    }

    $myCar = new Car();
    $myCar->show(); // Output: Car Brand: Toyota
    ?>

</body>

</html>