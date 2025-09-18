<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // Créer un utilisateur admin
        $admin = new User();
        $admin->setEmail('admin@symfony.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('Symfony');
        $admin->setRoles(['ROLE_ADMIN']);

        // Hash du mot de passe "admin123"
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);

        $manager->persist($admin);

        // Créer un utilisateur normal
        $user = new User();
        $user->setEmail('user@symfony.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setRoles(['ROLE_USER']);

        // Hash du mot de passe "user123"
        $hashedPassword = $this->passwordHasher->hashPassword($user, 'user123');
        $user->setPassword($hashedPassword);

        $manager->persist($user);

        // Créer 5 utilisateurs avec une boucle
        $firstNames = ['Alice', 'Bob', 'Charlie', 'Diana', 'Eric'];
        $lastNames = ['Smith', 'Johnson', 'Brown', 'Davis', 'Miller'];

        for ($i = 1; $i <= 5; $i++) {
            $user = new User();

            // Générer email unique
            $email = 'user' . $i . '@symfony.com';
            $user->setEmail($email);

            // Assigner nom et prénom de manière cyclique
            $firstName = $firstNames[($i - 1) % count($firstNames)];
            $lastName = $lastNames[($i - 1) % count($lastNames)];
            $user->setFirstName($firstName);
            $user->setLastName($lastName);

            // Définir les rôles
            $user->setRoles(['ROLE_USER']);

            // Créer un mot de passe unique pour chaque utilisateur
            $plainPassword = 'password' . $i;
            $hashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($hashedPassword);

            $manager->persist($user);
        }

        $manager->flush();
    }
}