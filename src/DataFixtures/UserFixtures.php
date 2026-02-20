<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setUsername('Amil');
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'Amil123');
        $admin->setPassword($hashedPassword);

        $staff = new User();
        $staff->setUsername('john');
        $hashedPassword = $this->passwordHasher->hashPassword($staff, 'john123');
        $staff->setPassword($hashedPassword);

        $manager->flush();
    }
}