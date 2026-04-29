<?php

namespace App\Service;

use App\Entity\Account;
use Doctrine\ORM\EntityManagerInterface;

class AccountAuthorization 
{
    private Account $account; 

    public function __construct(
        private EntityManagerInterface $em,
        private string $email, 
        private string $password, 
        private string $host)
    { }

    public function is_authorized(): bool
    {
        $repo = $this->em->getRepository(Account::class);
        $this->account = $repo->findOneBy([
            'email' => $this->email,
            'password' => $this->password,
            'host' => $this->host,
            'deleted' => null
        ]);

        return ($this->account?->getId() > 0);
    }

    /**
     * Get the value of account
     */
    public function getAccount(): Account
    {
        return $this->account;
    }
}