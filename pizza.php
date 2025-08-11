<?php
abstract class Pizza
{
    protected function MakeDough()
    {
        echo "Makeing " . $this->getname() . " dough" . '<br>';
    }
    private function AddToppings()
    {
        echo "Adding " . $this->getname() . " Toppings" . "<br>";
    }
    private function Bakeing()
    {
        echo "Bakeing " . $this->getname() . " Pizza" . "<br>";
    }

    abstract protected function getname();

    public function MakePizza()
    {
        $this->MakeDough();
        $this->AddToppings();
        $this->Bakeing();
        echo $this->getname() . " Pizza is ready" . "<br>";
    }
}

class Chicken extends Pizza
{
    protected function getname()
    {
        return "chicken";
    }
    protected function MakeDough()
    {
        echo "Makeing " . $this->getname() . " dough and chiez" . '<br>';
    }
}

class Cheese extends Pizza
{
    protected function getname()
    {
        return "cheese";
    }
}

class Beef extends Pizza
{
    protected function getname()
    {
        return "beef";
    }
}

function make($p)
{
    $p->MakePizza();
}
$choise = $_POST['choise'];
$p = null;
switch($choise)
{
    case 1:
        $p = new Chicken();
        break;
    
    case 2:
        $p = new Cheese();
        break;
    
    case 3:
        $p = new beef();
        break;
    default:
        echo "incorrect choise" . "<br>";
}

make($p);