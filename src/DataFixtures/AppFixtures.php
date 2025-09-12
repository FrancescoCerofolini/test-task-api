<?php

namespace App\DataFixtures;

use App\Factory\TaskFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{

    public function load(ObjectManager $manager): void
    {

        $user = UserFactory::createOne([
            'email' => 'demo@example.com'
        ]);


        TaskFactory::createMany(100, ['user' => $user]);

        $manager->flush();
    }
}
