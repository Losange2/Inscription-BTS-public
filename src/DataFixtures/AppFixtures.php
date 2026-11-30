<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        $class1 = new \App\Entity\Classe();
        $class1->setName('SIO');
        $manager->persist($class1);
        $class2 = new \App\Entity\Classe();
        $class2->setName('MCO');
        $manager->persist($class2);
        $class3 = new \App\Entity\Classe();
        $class3->setName('NDRC');
        $manager->persist($class3);
        $class4 = new \App\Entity\Classe();
        $class4->setName('CG');
        $manager->persist($class4);
        $regime1 = new \App\Entity\Regime();
        $regime1->setName('Externe');
        $manager->persist($regime1);
        $regime2 = new \App\Entity\Regime();
        $regime2->setName('Interne');
        $manager->persist($regime2);
        $regime3 = new \App\Entity\Regime();
        $regime3->setName('Demi-Pensionnaire');
        $manager->persist($regime3);
         $langue1 = new \App\Entity\Langue();
        $langue1->setName('Anglais');
        $manager->persist($langue1);
        $langue2 = new \App\Entity\Langue();
        $langue2->setName('Espagnol');
        $manager->persist($langue2);
        $langue3 = new \App\Entity\Langue();
        $langue3->setName('Allemand');
        $manager->persist($langue3);
        $manager->flush();
    }
}
