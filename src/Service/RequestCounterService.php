<?php
namespace App\Service;

use Symfony\Contracts\Service\ResetInterface;

/**
 * A simple stateful service to demonstrate ResetInterface.
 * It counts how many times the increment() method is called within a single request.
 * The reset() method is called by Symfony between requests to clear the state.
 */
class RequestCounterService implements ResetInterface
{
    public int $count = 0 {
        get {
            return $this->count;
        }
    }

    public function increment(): void
    {
        $this->count++;
    }

    public function reset(): void
    {
        $this->count = 0;
    }
}
