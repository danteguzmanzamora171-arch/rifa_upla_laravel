<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Auth::provider('demo', fn() => new class implements UserProvider {

            public function retrieveById($identifier)
            {
                return $identifier == 1 ? new GenericUser([
                    'id' => 1,
                    'name' => config('rifa.user'),
                    'password' => config('rifa.password_hash'),
                    'remember_token' => null
                ]) : null;
            }

            public function retrieveByToken($identifier, $token)
            {
                return null;
            }

            public function updateRememberToken(Authenticatable $user, $token)
            {
            }

            public function retrieveByCredentials(array $credentials)
            {
                return ($credentials['name'] ?? null) === config('rifa.user')
                    ? $this->retrieveById(1) : null;
            }

            public function validateCredentials(Authenticatable $user, array $credentials)
            {
                return password_verify(
                    $credentials['password'] ?? '',
                    $user->getAuthPassword()
                );
            }

            public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
            {
            }
        });
    }
}