<?php
namespace App\DataFixtures;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Create 100 products
        $products = [];
        for ($i = 0; $i < 100; $i++) {
            $product = new Product('Product '.$i, rand(10, 1000));
            $manager->persist($product);
            $products[] = $product;
        }
        $manager->flush();

        // Create 50 orders
        for ($i = 0; $i < 50; $i++) {
            $order = new Order();
            
            // Add 1 to 5 items to each order
            for ($j = 0; $j < rand(1, 5); $j++) {
                $item = new OrderItem();
                $item->product = $products[array_rand($products)];
                $item->quantity = rand(1, 10);
                $order->addItem($item);
                $manager->persist($item);
            }
            
            $manager->persist($order);
        }

        $manager->flush();
    }
}
