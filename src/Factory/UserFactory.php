<?php

namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<User>
 */
final class UserFactory extends PersistentProxyObjectFactory
{
    private UserPasswordHasherInterface $passwordHasher;


    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public static function class(): string
    {
        return User::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'email' => self::faker()->unique()->safeEmail(),
            'password' => 'password',
            'roles' => ["ROLE_USER"],
        ];
    }

    protected function initialize(): static
    {
        return $this->afterInstantiate(function(User $user) {
            if ($user->getPassword()) {
                $hashed = $this->passwordHasher->hashPassword($user, $user->getPassword());
                $user->setPassword($hashed);
            }
        });
    }
}
